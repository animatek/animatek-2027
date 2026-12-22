// El rack de la portada: ATEK303 (modelo «circuito») -> FILTERTEK (paso bajo, 12 dB, como marca el dibujo), con un secuenciador de 16 pasos.
// El sonido sale del código de los módulos (repo UZZ-VCV-RACK), sin copiarlo; aquí solo van sus ajustes por defecto,
// tomados de Atek303::updateParams() y FilterTek::process(). Se compila con ./compilar.sh.
#include "rosic_Open303.h"
#include "AtekOsc.hpp"
#include "AtekFilter.hpp"
#include "FilterTekTables.hpp"
#include <algorithm>
#include <cmath>

#define API extern "C" __attribute__((used, visibility("default")))

static float lim(float v, float a, float b) { return std::min(std::max(v, a), b); }

struct Seccion {
	float lp = 0.f, bp = 0.f;
	float paso(float x, float f, float q) {
		lp = lim(lp + f * bp, -1.f, 1.f);
		const float hp = lim(x - lp - q * bp, -1.f, 1.f);
		bp = lim(bp + f * hp, -1.f, 1.f);
		return lp;
	}
};

static float tabla(const float* t, float s, bool log) {
	const int i = std::min((int) s, 126);
	const float r = s - i;
	return log ? t[i] * std::pow(t[i + 1] / t[i], r) : t[i] + (t[i + 1] - t[i]) * r;
}

enum { CUTOFF, RESO, ENVMOD, DECAY, ACENTO, AFINA, FT_CUTOFF, FT_RES, MANDOS };

static rosic::Open303 core;
static AtekOsc osc;
static AtekFilter ladder;
static Seccion sec;
static float bloque[128];
static double sr = 48000.0;
static float mando[MANDOS] = {.3f, .82f, .8f, .4f, .7f, .5f, .85f, .2f}, suave[MANDOS];
static signed char nota[16];          // 0 = silencio
static unsigned char marca[16];       // 1 = acento, 2 = slide
static double bpm = 130.0, cuenta = 0.0;
static int actual = -1;
static bool suena = false, ligada = false;
static float acRapido = 0.f, acLento = 0.f;

static void ajustar() {
	for (int i = 0; i < MANDOS; i++) suave[i] += (mando[i] - suave[i]) * .02f;
	const double loT = 200.0 / 2.302585, hiT = 2500.0 / 2.302585;
	core.setTuning(400.0 + 80.0 * suave[AFINA]);
	core.setCutoff(314.0 * std::pow(2394.0 / 314.0, (double) suave[CUTOFF]));
	core.setResonance(100.0 * -std::log(1.0 - suave[RESO] * (1.0 - std::exp(-3.0))) / 3.0);
	core.setEnvMod(100.0 * suave[ENVMOD] * suave[ENVMOD] * suave[ENVMOD]);
	core.setDecay(loT * std::pow(hiT / loT, (double) suave[DECAY]));
}

API float* memoria() { return bloque; }
API void poner(int i, float v) { if (i >= 0 && i < MANDOS) mando[i] = lim(v, 0.f, 1.f); }
API void paso(int i, int n, int m) { nota[i & 15] = n; marca[i & 15] = m; }
API int pasoActual() { return actual; }

API void iniciar(double frecuencia) {
	sr = frecuencia;
	core.setSampleRate(sr);
	for (int i = 0; i < MANDOS; i++) suave[i] = mando[i];
	osc.setWaveform(0.0);
	osc.setShape(.44, 60.0);
	osc.setSawShape(20.0, 15.0);
	core.setWaveform(0.0);
	core.externalOscillator = &osc;
	ladder.setDrive(2.0);
	core.externalFilter = &ladder;
	ladder.setSampleRate(4.0 * sr);
	ladder.reset();
	core.otaHeadroom = .6;
	core.setVolume(-6.0);
	core.setAccentDecay(200.0 / 2.302585);
	core.setSlideInPitchDomain(true);
	core.setSlideTimeConstant(60.0);
	ajustar();
}

API void rodar(int si) {
	suena = si;
	cuenta = 0.0;
	actual = -1;
	ligada = false;
	core.allNotesOff();
}

API void render(int n) {
	const double largo = sr * 60.0 / bpm / 4.0;
	const int over = std::max(1, (int) std::lround(96000.0 / sr));
	for (int i = 0; i < n; i++) {
		if (!(i & 15)) ajustar();
		acRapido -= acRapido / (.10 * sr);
		acLento -= acLento / (.45 * sr);
		if (suena) {
			if (cuenta <= 0.0) {
				cuenta += largo;
				actual = (actual + 1) & 15;
				if (nota[actual]) {
					const bool ac = marca[actual] & 1;
					if (!ligada) core.allNotesOff();
					if (ac) {
						core.setAccent(std::min(100.0, 100.0 * suave[ACENTO] * (1.0 + .8 * .5 * (acRapido + acLento))));
						acRapido = std::min(1.f, acRapido + .55f);
						acLento = std::min(1.f, acLento + .55f);
					}
					core.noteOn(nota[actual], ac ? 127 : 64);
					ligada = marca[actual] & 2;
				} else {
					core.allNotesOff();
					ligada = false;
				}
			}
			cuenta -= 1.0;
			if (!ligada && cuenta < largo * .45 && cuenta >= largo * .45 - 1.0) core.allNotesOff();
		}
		const float v = 7.f * std::tanh((float) core.getSample() * 5.f / 7.f);
		const float s = lim(suave[FT_CUTOFF], 0.f, 1.f) * 127.f, r = lim(suave[FT_RES], 0.f, 1.f) * 127.f;
		static float f = 1.f, q = 1.f, g = 1.f;
		if (!(i & 15)) {
			const float rate = sr * over;
			f = 2.f * std::sin((float) M_PI * std::min(330.f * std::pow(2.f, (s - 60.f) / 12.f) * .99876f, .45f * rate) / rate);
			q = tabla(filtertek::Q12, r, true) * (1.f - .5f * f);
			g = std::pow(10.f, tabla(filtertek::GAIN_CONTROL_DB, r, false) / 20.f);
		}
		float ac = 0.f;
		for (int k = 0; k < over; k++) ac += sec.paso(v / 20.f * g, f, q);
		bloque[i] = ac / over * 2.f;   // 10 V = 1,0
	}
}

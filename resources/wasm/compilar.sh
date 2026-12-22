#!/usr/bin/env bash
# Compila audio/rack.wasm. Uso: WASI_SDK=/ruta/a/wasi-sdk ./compilar.sh   (https://github.com/WebAssembly/wasi-sdk)
set -euo pipefail
cd "$(dirname "$0")"
M=${MODULOS:?Pon en MODULOS la ruta de UZZ-VCV-RACK}
"$WASI_SDK/bin/clang++" --target=wasm32-wasip1 -mexec-model=reactor -O3 -ffast-math -fno-exceptions -fno-rtti -w \
  -I"$M/src" -I"$M/thirdparty/open303" rack.cpp "$M"/thirdparty/open303/rosic_*.cpp "$M"/thirdparty/open303/GlobalFunctions.cpp \
  -x c "$M/thirdparty/open303/fft4g.c" -Wl,--gc-sections,--strip-all,--export=memoria,--export=poner,--export=paso,--export=pasoActual,--export=iniciar,--export=rodar,--export=render -o ../../audio/rack.wasm
cp "$M/thirdparty/open303/LICENSE-open303.txt" ../../audio/
ls -l ../../audio/rack.wasm

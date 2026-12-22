/** Motor del rack de la portada en el hilo de audio. rack.wasm sale de resources/wasm/. */
class Rack extends AudioWorkletProcessor {
  constructor({ processorOptions }) {
    super();
    const modulo = new WebAssembly.Module(processorOptions.wasm);
    const huecos = {};
    WebAssembly.Module.imports(modulo).forEach(({ module, name }) => { (huecos[module] ||= {})[name] = () => 0; });
    this.m = new WebAssembly.Instance(modulo, huecos).exports;
    this.m._initialize?.();
    this.paso = -1;
    this.port.onmessage = ({ data }) => {
      if (data.mando) this.m.poner(...data.mando);
      if (data.linea) data.linea.forEach(([nota, marca], i) => this.m.paso(i, nota, marca));
      if ('rodar' in data) this.m.rodar(data.rodar);
    };
    processorOptions.mandos.forEach((v, i) => this.m.poner(i, v));
    this.m.iniciar(sampleRate);
  }
  process(_, [salida]) {
    const n = salida[0].length;
    this.m.render(n);
    const bloque = new Float32Array(this.m.memory.buffer, this.m.memoria(), n);
    salida.forEach(canal => canal.set(bloque));
    const paso = this.m.pasoActual();
    if (paso !== this.paso) this.port.postMessage(this.paso = paso);
    return true;
  }
}
registerProcessor('animatek-rack', Rack);

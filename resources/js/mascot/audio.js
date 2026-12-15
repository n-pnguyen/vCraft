let context;
export function unlockAudio() {
    if (!window.AudioContext) return;
    context ??= new AudioContext();
    if (context.state === 'suspended') context.resume().catch(() => {});
}
function tone(frequency, delay, duration, volume) {
    if (context?.state !== 'running' || document.hidden) return;
    const oscillator = context.createOscillator();
    const gain = context.createGain();
    const start = context.currentTime + delay;
    oscillator.frequency.value = frequency;
    gain.gain.setValueAtTime(.0001, start);
    gain.gain.exponentialRampToValueAtTime(volume, start + .012);
    gain.gain.exponentialRampToValueAtTime(.0001, start + duration);
    oscillator.connect(gain).connect(context.destination);
    oscillator.start(start);
    oscillator.stop(start + duration);
    oscillator.onended = () => { oscillator.disconnect(); gain.disconnect(); };
}
export function playFeedback(correct) {
    (correct ? [523,659,784] : [392,330]).forEach((note, i) => tone(note, i * .12, .32, .09));
}
export function startMusic() {
    const melody = [262,330,392,330,294,349,440,349];
    let beat = 0;
    const play = () => tone(melody[beat++ % melody.length], 0, .65, .028);
    play();
    const timer = setInterval(play, 800);
    return () => clearInterval(timer);
}

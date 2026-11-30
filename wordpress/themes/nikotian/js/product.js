// Nikotian — page of an instrument (WordPress). The markup is rendered by single-instrument.php
// (same as the demo's js/product.js); this file keeps only the gallery behaviour of the demo:
// thumbnails (click, ←/→/Home/End) and swipe on the stage. Reveal: main.js ([data-reveal]).
(() => {
  const root = document.getElementById('pd');
  if (!root) return;
  const stage = root.querySelector('.pd-gallery__stage');
  const btns = [...root.querySelectorAll('.pd-thumbs__btn')];
  if (!stage || btns.length < 2) return;
  const slides = [...stage.querySelectorAll('.pd-gallery__slide')];
  let current = 0;
  const show = (i, focus) => {
    i = (i + slides.length) % slides.length;
    if (i === current) { if (focus) btns[i].focus(); return; }
    slides[current].classList.remove('is-active'); slides[current].setAttribute('aria-hidden', 'true');
    slides[i].classList.add('is-active'); slides[i].removeAttribute('aria-hidden');
    btns.forEach((b, j) => {
      if (j === i) b.setAttribute('aria-current', 'true'); else b.removeAttribute('aria-current');
      b.tabIndex = j === i ? 0 : -1;
    });
    current = i;
    if (focus) btns[i].focus();
  };
  btns.forEach((b, i) => b.addEventListener('click', () => show(i)));
  root.querySelector('.pd-thumbs').addEventListener('keydown', (e) => {
    const map = { ArrowRight: current + 1, ArrowLeft: current - 1, Home: 0, End: slides.length - 1 };
    if (!(e.key in map)) return;
    e.preventDefault();
    show(map[e.key], true);
  });
  let x0 = null; let y0 = null;
  stage.addEventListener('pointerdown', (e) => { if (e.pointerType !== 'mouse') { x0 = e.clientX; y0 = e.clientY; } });
  stage.addEventListener('pointerup', (e) => {
    if (x0 === null) return;
    const dx = e.clientX - x0; const dy = e.clientY - y0;
    x0 = null;
    if (Math.abs(dx) > 40 && Math.abs(dx) > Math.abs(dy) * 1.5) show(current + (dx < 0 ? 1 : -1));
  });
  stage.addEventListener('pointercancel', () => { x0 = null; });
})();

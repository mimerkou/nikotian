// Nikotian — Privacy policy: highlights, in the sticky table of contents, the section being read.
// The links themselves are ordinary #links (the shared glide in main.js scrolls to them).
(() => {
  const links = [...document.querySelectorAll('.legal__toc a[href^="#"]')];
  const heads = links.map((a) => document.getElementById(a.getAttribute('href').slice(1))).filter(Boolean);
  if (!heads.length) return;
  let current = null;
  const update = () => {
    // the last heading whose top has passed a line a third of the way down the window
    const line = window.innerHeight / 3;
    let i = 0;
    heads.forEach((h, k) => { if (h.getBoundingClientRect().top <= line) i = k; });
    // at the very bottom of the page, the last section is the one being read
    if (window.innerHeight + window.scrollY >= document.documentElement.scrollHeight - 2) i = heads.length - 1;
    if (i === current) return;
    current = i;
    links.forEach((a, k) => (k === i ? a.setAttribute('aria-current', 'true') : a.removeAttribute('aria-current')));
  };
  let ticking = false;
  const onScroll = () => {
    if (ticking) return;
    ticking = true;
    requestAnimationFrame(() => { ticking = false; update(); });
  };
  window.addEventListener('scroll', onScroll, { passive: true });
  window.addEventListener('resize', onScroll);
  update();
})();

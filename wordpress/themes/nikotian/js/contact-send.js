// Nikotian — contact form sent without leaving the page.
// The form keeps working without JavaScript (it posts to admin-post.php and the page comes back with the
// message). With JavaScript: the button shows that the message is being sent, the answer appears right under
// it, the fields are cleared only when the message has gone; on an error everything typed stays in place.
(() => {
  const form = document.getElementById('contact-form');
  if (!form || !window.fetch || !window.FormData) return;
  const button = form.querySelector('button[type="submit"]');
  const EN = document.documentElement.lang === 'en';
  const label = button ? button.textContent : '';
  const FAIL = EN
    ? 'Your message could not be sent. Please check your connection and try again.'
    : 'Το μήνυμα δεν στάλθηκε. Ελέγξτε τη σύνδεσή σας και δοκιμάστε ξανά.';

  // A message shown after a page reload (form sent without JavaScript): keep it in view and announce it.
  const shown = document.getElementById('cf-status');
  if (shown) {
    addEventListener('load', () => shown.scrollIntoView({ block: 'center' }), { once: true });
    setTimeout(() => shown.focus({ preventScroll: true }), 900);
  }

  const status = (ok, text) => {
    let p = document.getElementById('cf-status');
    if (!p) {
      p = document.createElement('p');
      p.id = 'cf-status';
      p.tabIndex = -1;
      button.insertAdjacentElement('afterend', p);
    }
    p.className = `t-body cf__status cf__status--${ok ? 'ok' : 'error'}`;
    p.setAttribute('role', ok ? 'status' : 'alert');
    p.textContent = text;
    const r = p.getBoundingClientRect();
    if (r.bottom > innerHeight || r.top < 0) p.scrollIntoView({ block: 'center', behavior: 'smooth' });
    p.focus({ preventScroll: true });
  };

  form.addEventListener('submit', async (e) => {
    e.preventDefault();
    if (form.getAttribute('aria-busy') === 'true') return;
    const data = new FormData(form);
    data.append('nk_ajax', '1');
    form.setAttribute('aria-busy', 'true');
    button.disabled = true;
    button.textContent = EN ? 'Sending…' : 'Αποστολή…';
    try {
      // getAttribute: the hidden field named «action» hides the form's own .action property
      const res = await fetch(form.getAttribute('action'), { method: 'POST', body: data, credentials: 'same-origin' });
      const json = await res.json();
      status(Boolean(json.ok), json.message || FAIL);
      if (json.ok) {
        ['name', 'email', 'phone', 'message'].forEach((n) => { if (form.elements[n]) form.elements[n].value = ''; });
      }
    } catch (err) {
      status(false, FAIL);
    } finally {
      form.removeAttribute('aria-busy');
      button.disabled = false;
      button.textContent = label;
    }
  });
})();

// Runs only in the static preview: swaps pages in place and stands in for the server.
(() => {
  const files = fetch('pages.json').then(r => r.json()).then(l => new Map(l.map(p => [p.key, p.html])));
  let query = '', shown = '';
  const load = async k => { const h = (await files).get(k); if (!h) throw new Error('missing page'); return h; };
  const say = t => { document.querySelector('.pv-say')?.remove(); const d = document.createElement('p'); d.className = 'pv-say'; d.setAttribute('role', 'status'); d.textContent = t; document.body.append(d); setTimeout(() => d.remove(), 4500); };
  const bar = k => {
    if (!HAS_ADMIN) return;
    const adm = k.startsWith('admin'), d = document.createElement('nav'); d.className = 'pv'; d.setAttribute('aria-label', 'Preview');
    d.innerHTML = `<a href="#home"${adm ? '' : ' class="on"'}>Website</a><a href="#admin"${adm ? ' class="on"' : ''}>Admin panel</a>`; document.body.prepend(d);
  };
  const fill = p => p.forEach((v, n) => document.querySelectorAll(`[data-book] [name="${CSS.escape(n)}"]`).forEach(i => { if (/radio|checkbox/.test(i.type)) { if (i.value === v) i.checked = true; } else if (i.type !== 'hidden') i.value = v; }));
  async function show(k, q = '') {
    const p = new URLSearchParams(q);
    let file = k;
    if (k === 'book') file = 'book-' + (TYPES[p.get('package')] || p.get('kind') || 'tour');
    let html;
    try { html = await load(file); } catch { say(k.startsWith('admin') ? 'This part of the admin panel is not in the preview.' : 'This page is not in the preview.'); return; }
    const doc = new DOMParser().parseFromString(html, 'text/html');
    const swap = () => {
      document.documentElement.style.overflow = ''; document.title = doc.title; document.body.className = doc.body.className;
      document.getElementById('admin-css').media = k.startsWith('admin') ? 'all' : 'not all';
      document.body.replaceChildren(...doc.body.childNodes); bar(k); scrollTo({ top: 0, behavior: 'instant' }); fill(p); kalpak.header(); kalpak.init(document, p);
    };
    shown = k;
    if (document.startViewTransition && !matchMedia('(prefers-reduced-motion: reduce)').matches) await document.startViewTransition(swap).updateCallbackDone; else swap();
  }
  const go = (k, q) => { query = q || ''; if (location.hash.slice(1) === k) show(k, query); else location.hash = k; };
  addEventListener('hashchange', () => { const k = location.hash.slice(1) || 'home'; if (k === 'main') return; show(k, query); query = ''; });
  document.addEventListener('click', e => { const a = e.target.closest('a[href^="#"]'); if (!a || a.classList.contains('skip')) return; e.preventDefault(); go(a.getAttribute('href').slice(1), a.dataset.q); });
  document.addEventListener('submit', e => {
    e.preventDefault(); e.stopImmediatePropagation();
    const f = e.target, to = f.dataset.to || shown, data = new URLSearchParams(new FormData(f));
    if ((f.getAttribute('method') || 'get') === 'get') return go(to.startsWith('admin') || !f.dataset.to ? shown : to, data.toString());
    if (!f.matches('[data-send]')) return say('This is a preview, so nothing is saved.');
    const need = [['name', 'your name'], ['phone', 'a phone number']].find(([n]) => !data.get(n));
    if (need) { f.elements[need[0]].focus(); return say('Enter ' + need[1] + '.'); }
    const rows = [...document.querySelectorAll('[data-summary] dl > div')].map(d => d.cloneNode(true));
    const s = document.createElement('section'); s.className = 'thanks';
    s.innerHTML = '<div class="wrap"><svg class="tick-k" viewBox="0 0 120 120" aria-hidden="true"><path d="M28 64L52 88L94 34" pathLength="1"/></svg><h1>We have your request</h1><p class="lead">On the live site the traveller gets a reference here, the team gets an email, and the request appears in the admin panel. In this preview nothing was sent.</p><dl class="recap"></dl><p class="btns"><a class="btn" href="#home">Back to the website</a></p></div>';
    s.querySelector('dl').append(...rows); document.getElementById('main').replaceChildren(s); scrollTo({ top: 0, behavior: 'instant' });
  }, true);
  bar('home'); shown = 'home';
  const first = location.hash.slice(1); if (first && first !== 'home') show(first);
})();

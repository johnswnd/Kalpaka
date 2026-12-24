(() => {
  const $ = (s, r = document) => r.querySelector(s), $$ = (s, r = document) => [...r.querySelectorAll(s)];
  const calm = matchMedia('(prefers-reduced-motion: reduce)').matches;
  const store = { get: () => { try { return JSON.parse(localStorage.getItem('kalpak-saved')) || []; } catch { return []; } }, set: v => { try { localStorage.setItem('kalpak-saved', JSON.stringify(v)); } catch { /* private mode */ } } };

  /* Header */
  function header() {
    const head = $('[data-head]'), nav = $('#nav'), b = $('.burger');
    if (!head) return;
    const stuck = () => head.classList.toggle('stuck', scrollY > 8);
    addEventListener('scroll', stuck, { passive: true }); stuck();
    const open = on => { nav.classList.toggle('open', on); b.setAttribute('aria-expanded', on); document.documentElement.style.overflow = on ? 'hidden' : ''; };
    b.addEventListener('click', () => open(!nav.classList.contains('open')));
    nav.addEventListener('click', e => e.target.closest('a') && open(false));
    addEventListener('keydown', e => { if (e.key === 'Escape' && nav.classList.contains('open')) { open(false); b.focus(); } });
  }

  /* Home: a package or a cab. The choice changes the photo and the form. */
  function hero(root) {
    const tabs = $$('[role=tab]', root), est = $('[data-est]', root), f = $('[data-quick]', root), P = places(document);
    const show = i => { tabs.forEach((t, n) => { const on = n === i; t.setAttribute('aria-selected', on); t.tabIndex = on ? 0 : -1; document.getElementById(t.getAttribute('aria-controls')).hidden = !on; }); root.dataset.on = i ? 'cab' : 'tour'; };
    tabs.forEach((t, i) => { t.addEventListener('click', () => show(i)); t.addEventListener('keydown', e => { if (/^Arrow/.test(e.key)) { e.preventDefault(); show(1 - i); tabs[1 - i].focus(); } }); });
    f.addEventListener('input', () => { const A = P?.[f.pickup.value.trim()], B = P?.[f.drop.value.trim()]; est.textContent = A && B && A !== B ? (t => `About ${t.km} km, ${hoursText(t.hours)}`)(trip(A, B)) : ''; });
    slides(root);
  }

  /* Home: the picture slider. The bar above a name is the clock: when it is full, the next picture comes. */
  function slides(root) {
    const bg = $('.bg-tour', root), strip = $('.slides', root), rest = $('template', bg);
    if (!strip || !rest) return;
    const start = () => {
      rest.replaceWith(rest.content); strip.hidden = false;
      const pics = $$('img', bg), tabs = $$('[data-slide]', strip), hold = $('.hold', strip);
      let n = 0, want = 0;
      const to = async (i, back = false) => {
        want = i = (i + pics.length) % pics.length; if (i === n) return;
        try { await pics[i].decode(); } catch { /* show it anyway */ }
        if (want !== i || i === n) return;
        pics.forEach((p, k) => { p.classList.toggle('was', k === n); p.classList.toggle('on', k === i); });
        bg.dataset.dir = back ? 'back' : 'next'; n = i;
        tabs.forEach((t, k) => k === i ? t.setAttribute('aria-current', 'true') : t.removeAttribute('aria-current'));
      };
      tabs.forEach((t, i) => { t.addEventListener('click', () => to(i, i < n)); $('i', t).addEventListener('animationend', () => to(n + 1)); });
      const held = on => { strip.classList.toggle('held', on); hold.setAttribute('aria-pressed', on); hold.setAttribute('aria-label', on ? 'Play the pictures' : 'Stop the pictures'); };
      hold.addEventListener('click', () => held(!strip.classList.contains('held')));
      if (calm) hold.hidden = true;
      new IntersectionObserver(e => strip.classList.toggle('away', !e[0].isIntersecting)).observe(root);
      let x = null, y;
      root.addEventListener('touchstart', e => { x = e.target.closest('.ask-bar') || root.dataset.on !== 'tour' ? null : e.touches[0].clientX; y = e.touches[0].clientY; }, { passive: true });
      root.addEventListener('touchend', e => { if (x === null) return; const dx = e.changedTouches[0].clientX - x, dy = e.changedTouches[0].clientY - y; if (Math.abs(dx) > 45 && Math.abs(dx) > Math.abs(dy) * 1.5) to(n + (dx < 0 ? 1 : -1), dx > 0); }, { passive: true });
    };
    // The first picture is on screen before the others start to load.
    document.readyState === 'complete' ? start() : addEventListener('load', start, { once: true });
  }

  /* Home: scroll from the hills down to the sea */
  function fall(root) {
    if (calm) return;
    const st = $$('.stage', root), alt = st.map(s => +s.dataset.alt), now = $('[data-alt-now]', root), unit = $('[data-alt-unit]', root), road = $('.profile', root), names = $$('[data-go]', road), last = st.length - 1;
    root.classList.add('pinned');
    let busy = false;
    const draw = () => {
      busy = false; if (!root.isConnected) return removeEventListener('scroll', ask);
      const r = root.getBoundingClientRect(), vh = $('.fall-pin', root).offsetHeight; if (r.top > vh || r.bottom < 0) return;
      const x = Math.min(1, Math.max(0, -r.top / (r.height - vh))) * last, at = Math.min(last, Math.floor(x)), move = Math.min(1, Math.max(0, (x - at - .3) / .7)), ease = move * move * (3 - 2 * move);
      st.forEach((s, i) => {
        const p = i <= at ? 1 : i === at + 1 ? ease : 0, gone = i < at ? 1 : i === at ? ease : 0;
        s.style.clipPath = `inset(${(1 - p) * 100}% 0 0 0)`; s.style.setProperty('--y', `${(1 - p) * 26 - gone * 14}%`); s.style.setProperty('--t', `${gone * -90}px`); s.style.setProperty('--o', i > at + 1 ? 0 : 1 - gone * 1.6);
        s.style.pointerEvents = i === Math.round(at + ease) ? 'auto' : 'none';
      });
      const m = at < last ? alt[at] + (alt[at + 1] - alt[at]) * ease : alt[last], y = Math.round(m / 10) * 10;
      now.textContent = y ? y.toLocaleString('en-IN') : 'Sea'; unit.textContent = y ? 'metres up' : 'level'; road.style.setProperty('--p', (at + (at < last ? move : 0)) / last); road.style.setProperty('--h', 1 - m / alt[0]); names.forEach((b, i) => i === Math.round(at + ease) ? b.setAttribute('aria-current', 'step') : b.removeAttribute('aria-current'));
    };
    names.forEach((b, i) => b.addEventListener('click', () => scrollTo({ top: scrollY + root.getBoundingClientRect().top + (root.offsetHeight - $('.fall-pin', root).offsetHeight) * i / last + 2, behavior: 'smooth' })));
    const ask = () => { if (!busy) { busy = true; requestAnimationFrame(draw); } };
    addEventListener('scroll', ask, { passive: true }); addEventListener('resize', ask); draw();
  }

  /* Home: the year chart */
  function year(root) {
    const all = $$('[data-m]', root), rows = $$('.yr', root), note = $('[data-note]', root), rain = $('[data-rain]', root), pic = $('.peek img', root), name = $('[data-peek-name]', root), grid = $('.year-grid', root), first = note.textContent;
    const good = (r, m) => !r.dataset.best || r.dataset.best.split(',').includes(m);
    const pick = b => {
      const same = b.getAttribute('aria-pressed') === 'true', m = same ? '' : b.dataset.m, n = rows.filter(r => good(r, m)).length, word = b.dataset.name;
      all.forEach(x => x.setAttribute('aria-pressed', x === b && !same)); rows.forEach(r => r.classList.toggle('off', !!m && !good(r, m)));
      grid.style.setProperty('--m', m ? m - 1 : -1); grid.classList.toggle('has', !!m); rain.hidden = !m || n > 0;
      note.textContent = !m ? first : !n ? `${word} is monsoon: rain on most days, very green hills and fewer visitors. Many people come for Ayurveda now.` : n === rows.length ? `${word} is good everywhere.` : `${n} ${n === 1 ? 'place is at its' : 'places are at their'} best in ${word}.`;
    };
    all.forEach(b => b.addEventListener('click', () => pick(b)));
    const peek = r => { if (name.textContent === $('b', r).textContent) return; pic.removeAttribute('srcset'); pic.src = r.dataset.peek; name.textContent = $('b', r).textContent; if (!calm) pic.animate([{ clipPath: 'inset(0 0 100% 0)', scale: 1.15 }, { clipPath: 'inset(0)', scale: 1 }], { duration: 550, easing: 'cubic-bezier(.16,1,.3,1)' }); };
    rows.forEach(r => { r.addEventListener('pointerenter', () => peek(r)); r.addEventListener('focus', () => peek(r)); });
    pick(all[new Date().getMonth()]);
  }

  /* Drag a rail sideways with the mouse */
  function rail(r) {
    let x, from, moved;
    r.addEventListener('pointerdown', e => { if (e.pointerType === 'mouse' && e.button === 0) { x = e.clientX; from = r.scrollLeft; moved = 0; } });
    addEventListener('pointermove', e => { if (x != null) { const d = e.clientX - x; if (Math.abs(d) > 6) moved = 1; if (moved) r.scrollLeft = from - d; } });
    addEventListener('pointerup', () => { x = null; });
    r.addEventListener('dragstart', e => e.preventDefault());
    r.addEventListener('click', e => { if (moved) { e.preventDefault(); e.stopPropagation(); moved = 0; } }, true);
  }

  /* Hearts */
  function hearts(root) {
    $$('[data-save]', root).forEach(b => {
      const id = b.dataset.save, draw = () => { const on = store.get().includes(id); b.setAttribute('aria-pressed', on); const s = $('span', b); if (s) s.textContent = on ? 'Saved' : 'Save'; };
      b.addEventListener('click', () => { const l = store.get(); store.set(l.includes(id) ? l.filter(x => x !== id) : [...l, id]); draw(); document.dispatchEvent(new Event('saved')); });
      draw();
    });
  }

  /* Package and destination filters */
  function filter(root, params) {
    const cards = $$('.card,.poster', root), f = Object.fromEntries($$('[data-f]', root).map(i => [i.dataset.f, i])), chips = $$('[data-chip]', root), empty = $('[data-empty]', root);
    let chip = '';
    for (const k in f) if (params.get(k)) f[k].value = params.get(k);
    const run = () => {
      let n = 0; const words = (f.text?.value || '').toLowerCase().split(/\s+/).filter(Boolean), [lo, hi] = (f.nights?.value || '0-999').split('-').map(Number), saved = store.get();
      cards.forEach(c => {
        const d = c.dataset, ok = (!chip || (chip === '__saved' ? saved.includes(d.slug) : (d.theme || d.cat) === chip)) && (!d.slug || (words.every(w => (d.text + ' ' + d.theme.toLowerCase()).includes(w)) && +d.nights >= lo && +d.nights <= hi && (!f.place?.value || d.places.split(',').includes(f.place.value))));
        c.hidden = !ok; n += ok;
      });
      if (empty) empty.hidden = n > 0;
      chips.forEach(b => b.setAttribute('aria-pressed', b.dataset.chip === chip));
    };
    const go = () => document.startViewTransition && !calm ? document.startViewTransition(run) : run();
    Object.values(f).forEach(i => i.addEventListener('input', i.type === 'search' ? run : go));
    chips.forEach(b => b.addEventListener('click', () => { chip = b.dataset.chip; go(); }));
    $('[data-clear]', root)?.addEventListener('click', () => { chip = ''; Object.values(f).forEach(i => { i.value = ''; }); go(); });
    document.addEventListener('saved', () => { if (chip === '__saved') run(); });
    run();
  }

  /* Cab route: map, distance and time */
  const places = root => { const s = $('script[data-places]', root); return s ? JSON.parse(s.textContent) : null; };
  function trip(a, b) {
    const r = Math.PI / 180, h = Math.sin((b[2] - a[2]) * r / 2) ** 2 + Math.cos(a[2] * r) * Math.cos(b[2] * r) * Math.sin((b[3] - a[3]) * r / 2) ** 2, hill = a[4] || b[4];
    const km = 12742 * Math.asin(Math.sqrt(h)) * (hill ? 1.55 : 1.23), hours = km / (hill ? 33 : 42);
    return { km: km < 25 ? Math.max(1, Math.round(km)) : Math.round(km / 5) * 5, hours: Math.max(.5, Math.round(hours * 2) / 2) };
  }
  const hoursText = h => h < 1 ? 'about half an hour by road' : `around ${String(h).replace('.5', '½').replace(/^0/, '')} ${h === 1 ? 'hour' : 'hours'} by road`;
  function route(form) {
    const map = $('[data-map]', form.closest('section')), P = places(map), [a, b] = $$('select', form), line = $('.route', map), bg = $('.route-bg', map), car = $('[data-car]', map);
    let raf;
    const draw = () => {
      const A = P[a.value], B = P[b.value], same = a.value === b.value;
      $$('[data-pt]', map).forEach(p => p.classList.toggle('on', p.dataset.pt === a.value || p.dataset.pt === b.value));
      const t = trip(A, B); $('[data-km]', form).textContent = same ? 'Local trip' : `About ${t.km} km`; $('[data-hrs]', form).textContent = same ? 'hire the cab by the day' : hoursText(t.hours);
      const dx = B[0] - A[0], dy = B[1] - A[1], k = dy >= 0 ? -.16 : .16, d = `M${A[0]} ${A[1]}Q${A[0] + dx / 2 - dy * k} ${A[1] + dy / 2 + dx * k} ${B[0]} ${B[1]}`;
      line.setAttribute('d', d); bg.setAttribute('d', d);
      const L = line.getTotalLength(); line.style.strokeDasharray = L; cancelAnimationFrame(raf);
      const at = q => { const p = line.getPointAtLength(L * q); line.style.strokeDashoffset = L * (1 - q); car.setAttribute('transform', `translate(${p.x} ${p.y}) scale(1.5)`); };
      if (calm) return at(1);
      let t0; const step = t1 => { t0 ??= t1; const x = Math.min(1, (t1 - t0) / 1500); at(1 - (1 - x) ** 3); if (x < 1) raf = requestAnimationFrame(step); }; raf = requestAnimationFrame(step);
    };
    [a, b].forEach(s => s.addEventListener('change', draw));
    $('[data-swap]', form).addEventListener('click', () => { [a.value, b.value] = [b.value, a.value]; draw(); });
    draw();
    const seen = new IntersectionObserver(e => { if (e[0].isIntersecting) { draw(); seen.disconnect(); } }, { threshold: .4 }); seen.observe(map);
  }

  /* Booking form */
  function booking(form) {
    const sum = $('[data-summary] dl'), P = places(document), nice = v => new Date(v + 'T00:00').toLocaleDateString('en-IN', { day: 'numeric', month: 'short', year: 'numeric' });
    const draw = () => {
      const type = $('[name=trip]:checked', form)?.value;
      $$('[data-only]', form).forEach(x => { x.hidden = x.dataset.only !== type; }); $$('[data-hide]', form).forEach(x => { x.hidden = x.dataset.hide === type; });
      const r = []; if (type) r.push(['Trip', $('[name=trip]:checked+span', form).textContent]);
      $$('[data-sum]', form).forEach(i => { if (i.closest('[hidden]') || !i.value) return; let v = i.tagName === 'SELECT' ? i.selectedOptions[0].textContent : i.value; if (i.type === 'date') v = nice(v); if (i.dataset.sum === 'Children' && v === '0') return; r.push([i.dataset.sum, v]); });
      const picks = $$('[name="places[]"]:checked', form).map(i => i.dataset.name); if (picks.length) r.unshift(['Places', picks.join(', ')]);
      const car = $('[name=vehicle]:checked', form); if (car) r.push(['Vehicle', car.dataset.name]);
      const n = +$('[name=passengers]', form)?.value; $$('[name=vehicle]', form).forEach(v => v.closest('label').classList.toggle('few', n > +v.dataset.seats));
      const A = P?.[$('[name=pickup]', form)?.value.trim()], B = P?.[$('[name=drop]', form)?.value.trim()];
      if (A && B && A !== B && type !== 'local') { const t = trip(A, B), km = t.km * (type === 'round' ? 2 : 1); r.push(['Distance', `About ${km} km, ${hoursText(t.hours)}${type === 'round' ? ' each way' : ''}`]); if (+car?.dataset.rate) r.push(['Rough fare', `₹${(km * +car.dataset.rate).toLocaleString('en-IN')}, before toll and parking`]); }
      sum.replaceChildren(...r.map(([k, v]) => { const d = document.createElement('div'), a = document.createElement('dt'), b = document.createElement('dd'); a.textContent = k; b.textContent = v; d.append(a, b); return d; }));
      const go = $('[name=date]', form), back = $('[name=return]', form); if (go?.value && back) back.min = go.value;
    };
    form.addEventListener('input', draw);
    form.addEventListener('click', e => { const b = e.target.closest('[data-step]'); if (!b) return; const i = $('input', b.parentNode); i.value = Math.min(+i.max, Math.max(+i.min, (+i.value || 0) + +b.dataset.step)); i.dispatchEvent(new Event('input', { bubbles: true })); });
    draw();
    $('[aria-invalid]', form)?.focus();
  }

  function init(root = document, params = new URLSearchParams(location.search)) {
    $$('[data-hero]', root).forEach(hero); $$('[data-fall]', root).forEach(fall); $$('[data-year]', root).forEach(year); $$('[data-rail]', root).forEach(rail); hearts(root);
    $$('[data-filter]', root).forEach(f => filter(f, params)); $$('[data-route]', root).forEach(route); $$('[data-book]', root).forEach(booking);
    $$('[data-send]', root).forEach(f => f.addEventListener('submit', () => { const b = $('.btn:last-of-type', f); setTimeout(() => { b.disabled = true; b.textContent = 'Sending'; }); }));
    $$('[data-share]', root).forEach(b => b.addEventListener('click', async () => { try { if (navigator.share) return await navigator.share({ title: document.title, url: location.href }); await navigator.clipboard.writeText(location.href); $('span', b).textContent = 'Link copied'; } catch { /* closed by the visitor */ } }));
    $$('[data-copy]', root).forEach(b => b.addEventListener('click', async () => { try { await navigator.clipboard.writeText(b.dataset.copy); b.textContent = 'Copied'; } catch { b.textContent = 'Copy it by hand'; } }));
    $$('[data-zoom]', root).forEach(b => b.addEventListener('click', () => { const d = document.createElement('dialog'), i = new Image(); i.src = b.dataset.zoom; i.alt = $('img', b).alt; d.append(i); if (b.dataset.by) { const c = document.createElement('p'); c.textContent = `${i.alt}. ${b.dataset.by}`; d.append(c); } d.addEventListener('click', () => d.close()); d.addEventListener('close', () => { d.remove(); b.focus(); }); document.body.append(d); d.showModal(); }));
  }
  window.kalpak = { init, header };
  header(); init();
  // Coming back with the browser's Back button must not leave the send button switched off.
  addEventListener('pageshow', e => { if (e.persisted) location.reload(); });
})();

// Remembers the order in which places are ticked, since that is the order of the route.
document.querySelectorAll('[data-places-pick]').forEach(box => {
  const out = box.querySelector('[name=places_order]');
  let list = out.value.split(',').filter(Boolean);
  box.addEventListener('change', e => { const v = e.target.value; list = list.filter(x => x !== v); if (e.target.checked) list.push(v); out.value = list.join(','); });
});

// Makes a click-through copy of the site as static files, for showing to people before hosting.
// Forms do not send in this copy. Usage, with the site running: node tools/export_preview.mjs http://127.0.0.1:8099 preview [admin session cookie]
import fs from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';
const [, , base, out, cookie] = process.argv;
const root = path.join(path.dirname(fileURLToPath(import.meta.url)), '..');
const get = async p => { const r = await fetch(base + p, { headers: cookie ? { cookie: 'kalpak=' + cookie } : {} }); if (!r.ok) throw new Error(`${p}: ${r.status}`); return r.text(); };
const key = p => p.replace(/^\/|\/$/g, '').replace(/\//g, '-') || 'home';
const paths = ['/', ...[...(await get('/sitemap.xml')).matchAll(/<loc>https?:\/\/[^/]+(.*?)<\/loc>/g)].map(m => m[1]).filter(p => p !== '/' && p !== '/book'), '/track'];
if (cookie) paths.push('/admin', '/admin/bookings', '/admin/enquiries', '/admin/packages', '/admin/destinations', '/admin/cabs', '/admin/reviews', '/admin/content', ...[1, 2, 3, 4].map(n => '/admin/bookings/' + n), '/admin/packages/1', '/admin/packages/2', '/admin/destinations/1', '/admin/cabs/1');
const kinds = ['tour', 'cab', 'group', 'ayurveda', 'custom'];
const clean = h => h
  .replace(/<input type="hidden" name="_csrf"[^>]*>/g, '')
  .replace(/(["\s,(])\/((?:assets|uploads)\/[^"\s?)]+)(\?v=\w+)?/g, '$1$2').replace(/(["\s])\/favicon/g, '$1favicon')
  .replace(/<a ([^>]*?)href="\/([^"?]*)(?:\?([^"]*))?"/g, (m, a, p, q) => `<a ${a}href="#${key('/' + p)}"${q ? ` data-q="${q}"` : ''}`)
  .replace(/action="\/([^"]*)"/g, (m, p) => `data-to="${key('/' + p)}"`);
const page = h => { const b = h.match(/<body([^>]*)>([\s\S]*)<\/body>/); return { title: h.match(/<title>(.*?)<\/title>/)[1], cls: b[1].match(/class="([^"]*)"/)?.[1] || '', body: clean(b[2]).trim() }; };
fs.rmSync(out, { recursive: true, force: true });
fs.mkdirSync(out, { recursive: true });
const pages = [];
fs.cpSync(root + '/public/assets', out + '/assets', { recursive: true });
fs.copyFileSync(root + '/public/favicon.svg', out + '/favicon.svg');
const save = (k, p) => pages.push({ key: k, html: `<!DOCTYPE html><html lang="en"><head><meta charset="utf-8"><title>${p.title}</title></head><body class="${p.cls}">${p.body}</body></html>` });
for (const p of paths) save(key(p), page(await get(p)));
for (const k of kinds) save('book-' + k, page(await get('/book?kind=' + k)));
fs.writeFileSync(out + '/pages.json', '[\n' + pages.map(p => JSON.stringify(p)).join(',\n') + '\n]\n');
const home = page(await get('/')), types = {};
for (const [t, p] of [['tour', '/packages'], ['ayurveda', '/ayurveda'], ['group', '/group-tours']]) for (const m of (await get(p)).matchAll(/data-slug="([^"]+)"/g)) types[m[1]] = t;
fs.writeFileSync(out + '/preview.js', `const TYPES=${JSON.stringify(types)}, HAS_ADMIN=${!!cookie};\n` + fs.readFileSync(root + '/tools/preview.js', 'utf8'));
fs.writeFileSync(out + '/index.html', `<!DOCTYPE html>
<html lang="en"><head><meta charset="utf-8"><title>Kalpak Holidays website</title>
<meta name="claude:search" content="A click-through preview of the Kalpak Holidays travel website: Kerala tour packages, destinations, cabs with a route map, Ayurveda stays, group tours, booking forms and a sample admin panel. Full-screen Kerala photos, green for trips and blue for cabs from the logo; it opens with a choice between a tour package and a cab. Forms do not send in this preview.">
<meta name="viewport" content="width=device-width, initial-scale=1"><link rel="icon" href="favicon.svg"><link rel="stylesheet" href="assets/site.css"><link rel="stylesheet" href="assets/admin.css" id="admin-css" media="not all">
<style>.pv{display:flex;justify-content:center;gap:6px;padding:7px;background:#1c2422;grid-column:1/-1;font:600 15px var(--head)}.pv a{padding:7px 16px;border-radius:3px;color:#fff;text-decoration:none}.pv .on{background:#1e8310}.pv-say{position:fixed;left:50%;translate:-50% 0;top:90px;z-index:70;background:#1c2422;color:#fff;padding:14px 24px;border-radius:3px;font-weight:500;width:max-content;max-width:92vw}.adm{grid-template-rows:auto 1fr}</style>
</head><body class="${home.cls}">${home.body}<script src="assets/site.js"></script><script src="preview.js"></script></body></html>`);
console.log(paths.length + kinds.length, 'pages in', out);

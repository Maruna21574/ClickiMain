// Obrázky pre zdieľanie (1200×630) pre každú stránku a jazyk: node tools/make-og.mjs [adresa webu]
// Stránky berie zo sitemapy, nadpis z <h1>. Po pridaní projektu alebo článku stačí spustiť znova.
import { spawn } from 'child_process';
import fs from 'fs';
import os from 'os';
import path from 'path';

const base = (process.argv[2] || 'http://clicki.test').replace(/\/$/, '');
const root = path.resolve(import.meta.dirname, '..');
const edgePath = process.env.EDGE || 'C:/Program Files (x86)/Microsoft/Edge/Application/msedge.exe';
const data = (file, mime) => `data:${mime};base64,` + fs.readFileSync(path.join(root, file)).toString('base64');
const logo = data('assets/img/clicki_logo_white.png', 'image/png');
const mark = data('assets/img/clicki-mark.png', 'image/png');

const xml = await (await fetch(base + '/sitemap.xml')).text();
const urls = [...xml.matchAll(/<loc>([^<]+)<\/loc>/g)].map((m) => m[1].replace(/&amp;/g, '&'));
const decode = (s) => s.replace(/<[^>]+alt="([^"]*)"[^>]*>/g, '$1').replace(/<[^>]+>/g, ' ').replace(/&#0?39;|&apos;/g, "'").replace(/&quot;/g, '"').replace(/&lt;/g, '<').replace(/&gt;/g, '>').replace(/&amp;/g, '&').replace(/\s+/g, ' ').trim();
const KICK = { sk: { projekt: 'Portfólio', clanok: 'Blog', '': 'Digitálne kreatívne štúdio' }, cs: { projekt: 'Portfolio', clanok: 'Blog', '': 'Digitální kreativní studio' }, en: { projekt: 'Portfolio', clanok: 'Blog', '': 'Digital creative studio' } };

const pages = [];
for (const url of urls) {
  const u = new URL(url);
  const lang = (u.pathname.match(/^\/(cs|en)(\/|$)/) || [])[1] || 'sk';
  const rest = u.pathname.replace(/^\/(cs|en)(?=\/|$)/, '').replace(/^\/|\/$/g, '');
  const slug = u.searchParams.get('slug');
  const key = ((rest || 'home') + (slug && (rest === 'projekt' || rest === 'clanok') ? '-' + slug : '')).replace(/[^a-z0-9-]+/gi, '-');
  const html = await (await fetch(base + u.pathname + u.search)).text();
  let title = decode((html.match(/<h1[^>]*>([\s\S]*?)<\/h1>/) || [])[1] || (html.match(/<title>([^<]*)/) || [])[1] || 'Clicki');
  let photo = '';
  if (rest === 'projekt' || rest === 'clanok') {
    const img = (html.match(/class="post-hero__img" src="([^"]+)"/) || html.match(/class="pd-[^"]*"[^>]*>\s*<img[^>]+src="([^"]+)"/) || html.match(/<meta property="og:image" content="([^"]+)"/) || [])[1];
    const src = img && !img.includes('/assets/img/og') && !img.includes('placeholder') ? new URL(decode(img), base).href : '';
    if (src) photo = src;
  }
  pages.push({ lang, key, title, kicker: KICK[lang][rest] ?? '', photo, home: !rest });
}

const port = 9444, tmp = fs.mkdtempSync(path.join(os.tmpdir(), 'og-'));
const edge = spawn(edgePath, ['--headless=new', '--hide-scrollbars', `--remote-debugging-port=${port}`, `--user-data-dir=${tmp}`, 'about:blank']);
const sleep = (t) => new Promise((r) => setTimeout(r, t));
let tab;
for (let i = 0; i < 60 && !tab; i++) { await sleep(300); try { tab = (await (await fetch(`http://127.0.0.1:${port}/json`)).json()).find((t) => t.type === 'page'); } catch {} }
const ws = new WebSocket(tab.webSocketDebuggerUrl);
await new Promise((r) => (ws.onopen = r));
let id = 0; const wait = new Map();
ws.onmessage = (e) => { const m = JSON.parse(e.data); wait.get(m.id)?.(m.result); };
const send = (method, params = {}) => new Promise((r) => { wait.set(++id, r); ws.send(JSON.stringify({ id, method, params })); });
const run = async (expression) => { const r = await send('Runtime.evaluate', { expression, returnByValue: true, awaitPromise: true }); if (r.exceptionDetails) throw new Error(r.exceptionDetails.exception?.description || r.exceptionDetails.text); return r.result.value; };
await send('Emulation.setDeviceMetricsOverride', { width: 1200, height: 630, deviceScaleFactor: 1, mobile: false });
await send('Page.navigate', { url: base + '/robots.txt' }); await sleep(800);

const template = `<!DOCTYPE html><meta charset="utf-8">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@500&family=Space+Grotesk:wght@700&display=swap" rel="stylesheet">
<style>
*{margin:0;padding:0;box-sizing:border-box}
body{width:1200px;height:630px;overflow:hidden;color:#fff;font-family:Inter,sans-serif;background:radial-gradient(700px 520px at 88% 30%,rgba(244,49,130,.34),transparent 70%),radial-gradient(520px 420px at 0% 110%,rgba(244,49,130,.2),transparent 70%),#0B0B0D}
body:before{content:"";position:absolute;inset:0;background-image:linear-gradient(rgba(255,255,255,.045) 1px,transparent 1px),linear-gradient(90deg,rgba(255,255,255,.045) 1px,transparent 1px);background-size:60px 60px;-webkit-mask-image:linear-gradient(90deg,transparent 30%,#000)}
#logo{position:absolute;left:76px;top:64px;height:54px}
.text{position:absolute;left:76px;bottom:70px;width:700px}
.kicker{font-size:21px;letter-spacing:.2em;text-transform:uppercase;color:#f43182;margin-bottom:20px}
h1{font-family:'Space Grotesk',sans-serif;line-height:1.08;letter-spacing:-.01em}
.url{position:absolute;right:56px;bottom:40px;font-size:22px;color:rgba(255,255,255,.55)}
canvas{position:absolute;right:66px;top:95px}
.photo{position:absolute;right:-30px;top:110px;width:400px;height:410px;border-radius:26px;object-fit:cover;object-position:top;transform:rotate(3deg);box-shadow:0 40px 90px -20px #000;border:1px solid rgba(255,255,255,.14)}
</style>
<img id="logo"><div class="text"><p class="kicker"></p><h1></h1></div><span class="url">clicki.sk</span><canvas width="340" height="400"></canvas>`;
const frame = (await send('Page.getFrameTree')).frameTree.frame.id;
await send('Page.setDocumentContent', { frameId: frame, html: template }); await sleep(1500);
await run(`(async () => { document.querySelector('#logo').src = ${JSON.stringify(logo)};
  await document.fonts.load("700 60px 'Space Grotesk'"); await document.fonts.load("500 20px Inter");
  const img = new Image(); img.src = ${JSON.stringify(mark)}; await img.decode();
  // znak poskladaný z guličiek
  const c = document.querySelector('canvas'), x = c.getContext('2d'), off = document.createElement('canvas'), o = off.getContext('2d');
  off.width = c.width; off.height = c.height;
  const h = 380, w = h * img.width / img.height; o.drawImage(img, (c.width - w) / 2, 10, w, h);
  const px = o.getImageData(0, 0, c.width, c.height).data;
  for (let y = 5; y < c.height; y += 11) for (let i = 5; i < c.width; i += 11) {
    if (px[(y * c.width + i) * 4 + 3] < 120) continue;
    x.fillStyle = 'rgba(244,49,130,' + (1 - y / c.height * 0.35) + ')'; x.beginPath(); x.arc(i, y, 4, 0, 6.3); x.fill();
  }
  return 1; })()`);

let n = 0;
for (const p of pages) {
  await run(`(async () => {
    document.querySelector('.photo')?.remove();
    const canvas = document.querySelector('canvas'); canvas.style.display = ${p.photo ? "'none'" : "''"};
    if (${JSON.stringify(p.photo)}) { const i = new Image(); i.className = 'photo'; i.src = ${JSON.stringify(p.photo)}; try { await i.decode(); document.body.appendChild(i); } catch { canvas.style.display = ''; } }
    document.querySelector('.kicker').textContent = ${JSON.stringify(p.kicker)};
    const h = document.querySelector('h1'); h.textContent = ${JSON.stringify(p.title)};
    let size = ${p.title.length > 70 ? 46 : p.title.length > 44 ? 56 : 68}; h.style.fontSize = size + 'px';
    while (h.offsetHeight > 330 && size > 30) h.style.fontSize = (--size) + 'px';
    return 1; })()`);
  const shot = await send('Page.captureScreenshot', { format: 'jpeg', quality: 84 });
  const dir = path.join(root, 'assets/img/og', p.lang);
  fs.mkdirSync(dir, { recursive: true });
  const buf = Buffer.from(shot.data, 'base64');
  fs.writeFileSync(path.join(dir, p.key + '.jpg'), buf);
  if (p.home && p.lang === 'sk') fs.writeFileSync(path.join(root, 'assets/img/og-clicki.jpg'), buf);
  n++;
}
console.log('vytvorených', n, 'obrázkov');
ws.close(); edge.kill();

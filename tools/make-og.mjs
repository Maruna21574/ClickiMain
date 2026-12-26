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
  let photo = '', phone = '';
  if (rest === 'projekt' || rest === 'clanok') {
    const img = (html.match(/class="post-hero__img" src="([^"]+)"/) || html.match(/class="pd-[^"]*"[^>]*>\s*<img[^>]+src="([^"]+)"/) || html.match(/<meta property="og:image" content="([^"]+)"/) || [])[1];
    const src = img && !img.includes('/assets/img/og') && !img.includes('placeholder') ? new URL(decode(img), base).href : '';
    if (src) photo = src;
    const mob = (html.match(/class="pd-phone__screen"><img src="([^"]+)"/) || [])[1];
    if (mob) phone = new URL(decode(mob), base).href;
  }
  pages.push({ lang, key, title, kicker: KICK[lang][rest] ?? KICK[lang][''], photo, phone, home: !rest });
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

const CHIPS = { sk: ['Weby', 'E-shopy', 'SEO', 'Fotografia'], cs: ['Weby', 'E-shopy', 'SEO', 'Fotografie'], en: ['Websites', 'E-shops', 'SEO', 'Photography'] };
const template = `<!DOCTYPE html><meta charset="utf-8">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@500;600&family=Space+Grotesk:wght@700&display=swap" rel="stylesheet">
<style>
*{margin:0;padding:0;box-sizing:border-box}
body{width:1200px;height:630px;overflow:hidden;position:relative;color:#fff;font-family:Inter,sans-serif;background:radial-gradient(620px 520px at 78% 48%,rgba(244,49,130,.36),transparent 70%),radial-gradient(520px 420px at -4% 112%,rgba(244,49,130,.24),transparent 70%),radial-gradient(420px 260px at 40% -12%,rgba(244,49,130,.12),transparent 70%),#0B0B0D}
body:before{content:"";position:absolute;inset:0;background-image:radial-gradient(rgba(255,255,255,.13) 1.2px,transparent 1.6px);background-size:30px 30px;-webkit-mask-image:radial-gradient(760px 520px at 78% 45%,#000,transparent 75%)}
canvas{position:absolute;left:0;top:0;width:1200px;height:630px}
#logo{position:absolute;left:72px;top:60px;height:50px}
.text{position:absolute;left:72px;bottom:136px;width:640px}
.kicker{display:inline-flex;align-items:center;gap:12px;padding:9px 18px 9px 15px;border-radius:99px;border:1px solid rgba(244,49,130,.45);background:rgba(244,49,130,.1);font-size:16px;font-weight:600;letter-spacing:.18em;text-transform:uppercase;color:#ff8fbe;margin-bottom:24px}
.kicker:before{content:"";width:9px;height:9px;border-radius:50%;background:#f43182;box-shadow:0 0 14px 3px rgba(244,49,130,.8)}
h1{font-family:'Space Grotesk',sans-serif;line-height:1.05;letter-spacing:-.02em;text-wrap:balance}
h1 em{font-style:normal;background:linear-gradient(100deg,#ff9cc6,#f43182 70%);-webkit-background-clip:text;color:transparent}
.sub{font-family:'Space Grotesk',sans-serif;font-size:30px;line-height:1.25;color:#ff8fbe;margin-top:14px}
.foot{position:absolute;left:72px;bottom:54px;display:flex;align-items:center;gap:26px;font-size:20px;color:rgba(255,255,255,.62)}
.url{padding:11px 22px;border-radius:99px;background:#f43182;color:#fff;font-weight:600;box-shadow:0 12px 34px -8px rgba(244,49,130,.75)}
.chips{display:flex;gap:12px;align-items:center}.chips i{width:4px;height:4px;border-radius:50%;background:#f43182}
.win{position:absolute;left:752px;top:104px;width:560px;border-radius:20px;overflow:hidden;background:#1b1b1f;border:1px solid rgba(255,255,255,.14);box-shadow:0 50px 100px -24px #000,0 0 90px -20px rgba(244,49,130,.55);transform:perspective(1600px) rotateY(-11deg) rotate(2deg)}
.win b{display:flex;gap:8px;padding:14px 18px}.win b i{width:11px;height:11px;border-radius:50%;background:#4b4c52}.win b i:first-child{background:#f43182}
.win img{display:block;width:100%;height:372px;object-fit:cover;object-position:top left}
.mob{position:absolute;left:706px;top:258px;width:158px;height:336px;border-radius:30px;padding:6px;background:linear-gradient(145deg,#56565f,#141418 30%,#141418 70%,#44444c);box-shadow:0 40px 70px -12px #000,0 0 0 1px rgba(255,255,255,.1);transform:rotate(-6deg)}
.mob span{display:block;position:relative;width:100%;height:100%;border-radius:24px;overflow:hidden;background:#000}
.mob img{position:absolute;width:346.15%;left:-123.08%;top:-10%}
.card{position:absolute;left:772px;top:92px;width:352px;height:446px;border-radius:26px;transform:rotate(4deg)}
.card img{width:100%;height:100%;object-fit:cover;border-radius:26px;border:1px solid rgba(255,255,255,.16);box-shadow:0 40px 90px -20px #000}
.card:before{content:"";position:absolute;inset:0;border-radius:26px;background:linear-gradient(140deg,#f43182,#7a1740);transform:rotate(-9deg) translate(-14px,6px);z-index:-1;opacity:.75}
</style>
<canvas width="1200" height="630"></canvas><img id="logo"><div class="stage"></div><div class="text"><p class="kicker"></p><h1></h1><p class="sub"></p></div><div class="foot"><span class="url">clicki.sk</span><span class="chips"></span></div>`;
const frame = (await send('Page.getFrameTree')).frameTree.frame.id;
await send('Page.setDocumentContent', { frameId: frame, html: template }); await sleep(1500);
await run(`(async () => { document.querySelector('#logo').src = ${JSON.stringify(logo)};
  await document.fonts.load("700 60px 'Space Grotesk'"); await document.fonts.load("500 20px Inter"); await document.fonts.load("600 20px Inter");
  const img = new Image(); img.src = ${JSON.stringify(mark)}; await img.decode();
  // znak "Li" z guličiek; spodný oblúk medzi písmenami zhrubíme smerom hore (rovnako ako na webe), inak by sa rozpojili
  const H = 410, W = Math.round(H * img.width / img.height), gap = 12.6;
  const off = document.createElement('canvas'), o = off.getContext('2d', { willReadFrequently: true });
  off.width = W; off.height = H;
  for (let up = 0; up <= gap; up++) for (const dx of [-1.5, 0, 1.5]) o.drawImage(img, dx, -up, W, H);
  const px = o.getImageData(0, 0, W, H).data, dots = [];
  for (let y = (H - gap / 2) % gap; y < H; y += gap) for (let x = gap / 2; x < W; x += gap) if (px[(Math.floor(y) * W + Math.floor(x)) * 4 + 3] >= 120) dots.push([x, y]);
  window.paint = (withMark) => {
    const c = document.querySelector('canvas').getContext('2d');
    c.clearRect(0, 0, 1200, 630);
    let seed = 11; const rnd = () => (seed = (seed * 16807) % 2147483647) / 2147483647;
    const dot = (x, y, r, fill, glow = 0) => { c.shadowBlur = glow; c.shadowColor = '#f43182'; c.fillStyle = fill; c.beginPath(); c.arc(x, y, r, 0, 6.3); c.fill(); c.shadowBlur = 0; };
    // obežné dráhy so svietiacimi bodmi
    const cx = 935, cy = 312;
    for (const [rx, ry, tilt, a, dots2] of [[300, 128, -0.34, 0.2, [0.5, 3.6]], [252, 240, 0.5, 0.12, [5.4]], [372, 176, -0.12, 0.08, [2.5]]]) {
      c.strokeStyle = 'rgba(255,140,190,' + a + ')'; c.lineWidth = 1.2; c.beginPath(); c.ellipse(cx, cy, rx, ry, tilt, 0, 6.3); c.stroke();
      for (const t of dots2) { const X = rx * Math.cos(t), Y = ry * Math.sin(t); dot(cx + X * Math.cos(tilt) - Y * Math.sin(tilt), cy + X * Math.sin(tilt) + Y * Math.cos(tilt), 5, '#fff', 18); }
    }
    // rozletené guličky okolo
    for (let i = 0; i < 150; i++) { const a = rnd() * 6.283, d = 190 + rnd() * 230; dot(cx + Math.cos(a) * d * 1.05, cy + Math.sin(a) * d * 0.72, 0.8 + rnd() * 2.6, 'rgba(244,' + Math.round(49 + rnd() * 120) + ',' + Math.round(130 + rnd() * 70) + ',' + (0.15 + rnd() * 0.55) + ')'); }
    if (!withMark) return;
    // hrúbka písmen: vrstvy guličiek za sebou
    const ox = cx - W / 2 - 8, oy = cy - H / 2 - 2;
    for (let l = 7; l >= 0; l--) for (const [x, y] of dots) {
      const k = 1 - l / 9;
      const t = x / W;
      const fill = l ? 'rgb(' + Math.round(214 * k) + ',' + Math.round(36 * k) + ',' + Math.round(112 * k) + ')' : 'rgb(255,' + Math.round(232 - 165 * (t * 0.55 + y / H * 0.45)) + ',' + Math.round(243 - 96 * (t * 0.55 + y / H * 0.45)) + ')';
      dot(ox + x + l * 3.1, oy + y + l * 1.7, gap * 0.39, fill, l === 0 ? 9 : 0);
    }
  };
  return 1; })()`);

let n = 0;
for (const p of pages) {
  await run(`(async () => {
    const p = ${JSON.stringify(p)}, chips = ${JSON.stringify(CHIPS[p.lang])};
    const stage = document.querySelector('.stage'); stage.innerHTML = '';
    const load = async (src) => { const i = new Image(); i.src = src; await i.decode(); return i; };
    let visual = false;
    try {
      if (p.photo && p.phone) { // web: okno prehliadača a telefón
        const [a, b] = await Promise.all([load(p.photo), load(p.phone)]);
        stage.innerHTML = '<div class="win"><b><i></i><i></i><i></i></b></div><div class="mob"><span></span></div>';
        stage.querySelector('.win').append(a); stage.querySelector('.mob span').append(b); visual = true;
      } else if (p.photo) { const a = await load(p.photo); stage.innerHTML = '<div class="card"></div>'; stage.firstChild.append(a); visual = true; }
    } catch {}
    window.paint(!visual);
    document.querySelector('.kicker').textContent = p.kicker;
    document.querySelector('.chips').innerHTML = chips.join('<i></i>');
    const [name, rest] = p.phone ? p.title.split(/\\s+[—–]\\s+/) : [p.title];
    const sub = document.querySelector('.sub'); sub.textContent = rest || ''; sub.style.display = rest ? '' : 'none';
    const h = document.querySelector('h1'); h.textContent = '';
    const words = name.split(' '), tail = !rest && words.length > 2 ? words.splice(-2).join(' ') : '';
    h.append(words.join(' ') + (tail ? ' ' : ''));
    if (tail) { const em = document.createElement('em'); em.textContent = tail; h.append(em); }
    const box = document.querySelector('.text'); box.style.width = visual ? '590px' : '620px';
    let size = rest ? 78 : p.title.length > 70 ? 48 : p.title.length > 44 ? 58 : 72; h.style.fontSize = size + 'px';
    while ((box.offsetHeight > 355 || h.scrollWidth > h.clientWidth) && size > 30) h.style.fontSize = (--size) + 'px';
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

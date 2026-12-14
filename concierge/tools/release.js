#!/usr/bin/env node
/*
 * Release packager and verifier for the Experiences page + concierge (SAFE configuration: live AI off).
 * Never uploads anything. It only (a) stages a package in a local folder and (b) makes read-only GET requests
 * to compare the live site with that package.
 *
 *   node concierge/tools/release.js build   [--out <dir>] [--base https://www.grottaresort.rw]
 *   node concierge/tools/release.js compare [--out <dir>] [--base https://www.grottaresort.rw]
 *
 * build:   discovers every local asset the page needs, stages public_html/ and private/, applies the two deploy-time
 *          edits, scans for secrets and forbidden paths, writes MANIFEST.json and SHA256SUMS.
 * compare: GETs each public file from the live site and reports MATCH / DIFFERS / MISSING (404). It also reports the
 *          shared files the page depends on but this release does NOT replace (so you can see if the live copy is older).
 */
const fs = require('fs'), path = require('path'), crypto = require('crypto');
const ROOT = path.resolve(__dirname, '..', '..');
const argv = process.argv.slice(2), cmd = argv[0];
const opt = (k, d) => { const i = argv.indexOf('--' + k); return i > 0 && argv[i + 1] ? argv[i + 1] : d; };
const OUT = path.resolve(opt('out', path.join(ROOT, 'release-staging')));
const BASE = opt('base', 'https://www.grottaresort.rw').replace(/\/$/, '');
const sha = b => crypto.createHash('sha256').update(b).digest('hex');
const rd = p => fs.readFileSync(path.join(ROOT, p));
const exists = p => fs.existsSync(path.join(ROOT, p));

// ---- 1. what the page needs -------------------------------------------------------------------------------
const PAGE = 'experiences.html';
const OWN = ['css/experiences.css', 'css/concierge.css', 'js/experiences-data.js', 'js/experiences.js', 'js/concierge.js'];   // replaced by this release
const SHARED = ['css/style.css', 'js/components.js', 'js/main.js'];                                                   // NOT replaced; compared only
const SCAN = [PAGE, ...OWN, ...SHARED];
const EXT = 'jpg|jpeg|png|webp|avif|gif|svg|mp4|webm|woff2?|ttf|ico|css|js';
function discover() {
  const found = new Set();
  for (const f of SCAN) {
    if (!exists(f)) continue;
    let t = rd(f).toString('utf8'); if (/\.js$/.test(f)) t = t.replace(/\/\*[\s\S]*?\*\//g, ' '); 
    for (const m of t.matchAll(new RegExp('(?:["\'(=\\s])((?:images|assets|css|js|fonts)/[A-Za-z0-9_./%() +-]+?\\.(?:' + EXT + '))(?=["\')\\s?#,;])', 'gi'))) {
      let p = m[1].replace(/\+/g, ' '); try { p = decodeURIComponent(p); } catch (e) {}
      found.add(p);
    }
  }
  return [...found].sort();
}

// ---- 2. build ---------------------------------------------------------------------------------------------
const FORBID = [/(^|\/)tests?\//, /(^|\/)eval\//, /(^|\/)tools\//, /(^|\/)var\//, /(^|\/)docs\//, /(^|\/)\.claude/, /config\/config\.php$/, /\.key$/, /node_modules/, /\.map$/];
const SECRET = [/sk-ant-[A-Za-z0-9_-]{10,}/, /sk-[A-Za-z0-9]{32,}/, /AIza[0-9A-Za-z_-]{30,}/, /-----BEGIN [A-Z ]*PRIVATE KEY-----/, /(api[_-]?key|secret|password)\s*[:=]\s*['"][A-Za-z0-9_\-]{20,}['"]/i];
function put(files, rel, buf) { files.set(rel, buf); }
function build() {
  const problems = [], notes = [];
  const files = new Map();      // staged path -> Buffer
  // public site
  const deps = discover();
  const missingLocal = [];
  const publicList = new Set([PAGE, ...OWN]);
  for (const d of deps) { if (SHARED.includes(d) || OWN.includes(d)) continue; if (/^(images|assets|fonts)\//.test(d)) { if (exists(d)) publicList.add(d); else missingLocal.push(d); } }
  for (const p of publicList) {
    let buf = rd(p);
    if (p === PAGE) {
      const t = buf.toString('utf8'), from = 'data-endpoint="concierge/public/concierge.php"';
      if (!t.includes(from)) problems.push('experiences.html: expected endpoint attribute not found'); else buf = Buffer.from(t.replace(from, 'data-endpoint="api/concierge.php"'), 'utf8');
    }
    put(files, 'public_html/' + p, buf);
  }
  // entry point with the private base path as a clearly-marked placeholder to be set on the host
  let entry = rd('concierge/public/concierge.php').toString('utf8');
  const needle = "getenv('GROTTA_CONCIERGE_BASE') ?: dirname(__DIR__)";
  if (!entry.includes(needle)) problems.push('concierge.php: private-base line not found');
  else entry = entry.replace(needle, "getenv('GROTTA_CONCIERGE_BASE') ?: '/home/ACCOUNT/grotta-private/concierge'");
  put(files, 'public_html/api/concierge.php', Buffer.from(entry));
  put(files, 'public_html/api/.htaccess', rd('concierge/public/.htaccess'));
  // private area (gateway, KB, sample config; the real config is created ON the host)
  const walk = (dir, base) => { for (const e of fs.readdirSync(path.join(ROOT, dir), { withFileTypes: true })) { const rel = dir + '/' + e.name; if (e.isDirectory()) walk(rel, base); else put(files, base + rel.slice('concierge/'.length), rd(rel)); } };
  walk('concierge/src', 'private/concierge/');
  walk('concierge/kb', 'private/concierge/');
  put(files, 'private/concierge/config/config.sample.php', rd('concierge/config/config.sample.php'));
  put(files, 'private/concierge/tools/aos-hostcheck.php', rd('concierge/tools/aos-hostcheck.php'));   // run once by CLI, then delete
  // safety scans
  for (const [p, b] of files) {
    if (p !== 'private/concierge/tools/aos-hostcheck.php' && FORBID.some(r => r.test(p))) problems.push('forbidden path staged: ' + p);
    if (/\.(php|js|json|html|css|htaccess)$/.test(p) || p.endsWith('.htaccess')) { const t = b.toString('utf8'); for (const r of SECRET) if (r.test(t)) problems.push('possible secret in ' + p); }
  }
  // evaluate the sample with PHP (not a regex) and assert it is the safe, AI-off configuration
  try {
    const php = process.env.PHP || (fs.existsSync('C:/xampp/php/php.exe') ? 'C:/xampp/php/php.exe' : 'php');
    const out = require('child_process').execFileSync(php, ['-r', 'echo json_encode(include $argv[1]);', path.join(ROOT, 'concierge/config/config.sample.php')], { encoding: 'utf8' });
    const c = JSON.parse(out), a = (c.live && c.live.approvals) || {};
    if (c.provider !== 'none' || !c.live || c.live.enabled !== false || Object.values(a).some(v => v !== false) || c.environment !== 'production' || c.require_https !== true || c.kb_manifest_required !== true || (c.live.api_key_file || '') !== '') problems.push('config.sample.php is not the safe (AI-off, production, HTTPS) configuration');
  } catch (e) { problems.push('could not evaluate config.sample.php: ' + e.message.split('\n')[0]); }
  // KB seal: manifest must exist, and match, before live AI; in the safe form the page works without it
  const KBN = ['catalogue.snapshot.json', 'journeys.json', 'facts.json', 'rules.json', 'register.json'];
  if (exists('concierge/kb/manifest.json')) {
    const mm = JSON.parse(rd('concierge/kb/manifest.json').toString('utf8'));
    notes.push('KB manifest present in source: approved=' + mm.approved + ' (sealed_by: ' + mm.sealed_by + ')');
  } else {
    // Integrity-only seal, generated in the STAGING copy only. It is NOT a content approval (approved:false), so the
    // gateway keeps live AI shut; it just lets the AI-off deployment start and detects partial or edited uploads.
    const kbFiles = {}; for (const n of KBN) kbFiles[n] = sha(files.get('private/concierge/kb/' + n) || Buffer.alloc(0));
    const meta = JSON.parse(rd('concierge/kb/catalogue.snapshot.json').toString('utf8')).meta;
    put(files, 'private/concierge/kb/manifest.json', Buffer.from(JSON.stringify({ sealed_at: new Date().toISOString(), kb_version: meta.kb_version, approved: false, sealed_by: 'INTEGRITY SEAL ONLY: content NOT approved by management', files: kbFiles }, null, 1)));
    notes.push('KB integrity seal generated in staging (approved:false). Content approval is a separate step: tools/seal-kb.js --approved --by "Name, role".');
  }
  if (missingLocal.length) problems.push('assets referenced but missing locally: ' + missingLocal.join(', '));
  // write
  fs.rmSync(OUT, { recursive: true, force: true });
  const manifest = [];
  for (const [p, b] of [...files].sort((a, b) => a[0].localeCompare(b[0]))) { const full = path.join(OUT, p); fs.mkdirSync(path.dirname(full), { recursive: true }); fs.writeFileSync(full, b); manifest.push({ path: p, bytes: b.length, sha256: sha(b) }); }
  fs.writeFileSync(path.join(OUT, 'MANIFEST.json'), JSON.stringify({ generated: new Date().toISOString(), shared_not_replaced: SHARED, files: manifest }, null, 1));
  fs.writeFileSync(path.join(OUT, 'SHA256SUMS'), manifest.map(m => m.sha256 + '  ' + m.path).join('\n') + '\n');
  // verify staged copy equals source (except the two documented edits)
  let verified = 0;
  for (const m of manifest) { const staged = sha(fs.readFileSync(path.join(OUT, m.path))); if (staged !== m.sha256) problems.push('staged file differs from manifest: ' + m.path); else verified++; }
  const pub = manifest.filter(m => m.path.startsWith('public_html/')).length, priv = manifest.length - pub;
  console.log(`Staged ${manifest.length} files (${pub} public, ${priv} private) in ${OUT}`);
  console.log(`Page dependencies discovered: ${deps.length}; own files replaced: ${OWN.length + 1}; images/assets included: ${publicList.size - OWN.length - 1}`);
  notes.forEach(n => console.log('note: ' + n));
  if (problems.length) { console.log('PROBLEMS:'); problems.forEach(p => console.log(' - ' + p)); process.exitCode = 1; } else console.log('Safety scans: no forbidden paths, no secrets, safe sample configuration, manifest verified (' + verified + ' files).');
}

// ---- 3. compare with live ---------------------------------------------------------------------------------
async function get(rel) {
  const u = BASE + '/' + rel.split('/').map(encodeURIComponent).join('/');
  try { const r = await fetch(u, { redirect: 'manual', signal: AbortSignal.timeout(30000) }); if (r.status !== 200) return { status: r.status }; return { status: 200, hash: sha(Buffer.from(await r.arrayBuffer())) }; }
  catch (e) { return { status: 'ERR ' + e.message }; }
}
async function compare() {
  const mf = path.join(OUT, 'MANIFEST.json');
  if (!fs.existsSync(mf)) { console.error('Run build first.'); process.exit(2); }
  const m = JSON.parse(fs.readFileSync(mf, 'utf8'));
  const tally = { MATCH: 0, DIFFERS: 0, MISSING: 0, ERROR: 0 }, rows = [];
  const pubs = m.files.filter(f => f.path.startsWith('public_html/'));
  for (const f of pubs) {
    const rel = f.path.slice('public_html/'.length), r = await get(rel);
    let s = r.status === 200 ? (r.hash === f.sha256 ? 'MATCH' : 'DIFFERS') : (r.status === 404 ? 'MISSING' : 'ERROR');
    if (rel === 'api/concierge.php' || rel === 'api/.htaccess') s = r.status === 200 ? s : (r.status === 404 ? 'MISSING' : 'ERROR');
    tally[s]++; rows.push([s, rel, r.status]);
  }
  console.log('Live comparison against ' + BASE + ' (read-only GET):'); console.log(JSON.stringify(tally));
  rows.filter(r => r[0] !== 'MATCH').forEach(r => console.log('  ' + r[0].padEnd(8) + r[1] + (r[0] === 'ERROR' ? ' (' + r[2] + ')' : '')));
  console.log('\nShared files this release does NOT replace (live vs local):');
  for (const s of m.shared_not_replaced) { const r = await get(s); const local = sha(rd(s)); console.log('  ' + (r.status === 200 ? (r.hash === local ? 'SAME   ' : 'DIFFERS') : String(r.status).padEnd(7)) + ' ' + s); }
}
(async () => { if (cmd === 'build') build(); else if (cmd === 'compare') await compare(); else { console.log('usage: release.js build|compare [--out dir] [--base url]'); process.exit(2); } })();

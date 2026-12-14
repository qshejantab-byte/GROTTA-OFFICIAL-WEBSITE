// Local build tool (Node is used ONLY on a developer machine; the host needs only PHP).
// Regenerates kb/catalogue.snapshot.json and kb/journeys.json from js/experiences-data.js.
// Never edit the generated files by hand. Usage: node concierge/tools/build-kb.js
'use strict';
const fs = require('fs'), path = require('path'), crypto = require('crypto');
const root = path.resolve(__dirname, '..', '..');
const file = path.join(root, 'js', 'experiences-data.js');
const out = path.resolve(__dirname, '..', 'kb');
const raw = fs.readFileSync(file);
const src = raw.toString('utf8');
global.window = {};
eval(src);
const E = window.GROTTA_EXPERIENCES, J = window.GROTTA_JOURNEYS, C = window.GROTTA_CATEGORIES;
const lines = src.split(/\r?\n/);
const lineOf = id => lines.findIndex(l => l.includes("id:'" + id + "'")) + 1;
const sha = crypto.createHash('sha256').update(raw).digest('hex');
const KB_VERSION = '0.2.0-draft';

const has = (e, codes) => (e.issues || []).some(q => codes.includes(q));
const PRICE_PENDING = ['Q-CARD-PRICES-BLANK', 'Q-GORILLA-PRICE', 'Q-GM-PRICE', 'Q-BONFIRE-PRICE', 'Q-PETANQUE'];
const INCL_PENDING = ['Q-INHOUSE-WORDING', 'Q-SELECT-ROOMS', 'Q-PETANQUE', 'Q-CAVE-PRICE'];
const DUR_PENDING = ['Q-SAUNA-DURATION', 'Q-HERITAGE-HOURS'];
const LOC_PENDING = ['Q-PHOTO-LOCATION', 'Q-PERFORMANCE-LOCATION'];
const NAME_PENDING = ['Q-UBUTE-SPELLING', 'Q-BIGOGWE-NAME'];

function fieldStatus(e) {
  const hasPrice = e.price && e.price.display && e.price.type !== 'none';
  return {
    name: has(e, NAME_PENDING) ? 'pending' : 'verified',
    price: !hasPrice ? 'unavailable' : (has(e, PRICE_PENDING) ? 'pending' : 'verified'),
    price_amount: (e.price && typeof e.price.amount === 'number' && e.price.type !== 'included') ? (has(e, PRICE_PENDING) ? 'pending' : 'verified') : 'unavailable',
    price_basis: e.priceBasis ? 'verified' : 'unavailable',
    duration: e.duration ? (has(e, DUR_PENDING) ? 'pending' : 'verified') : 'unavailable',
    inclusion: e.inclusion === 'unconfirmed' ? 'unavailable' : (has(e, INCL_PENDING) ? 'pending' : 'verified'),
    location: e.location ? (has(e, LOC_PENDING) ? 'pending' : 'verified') : 'unavailable',
    conditions: (e.conditions && e.conditions.length) ? 'verified' : 'unavailable',
    journeys: has(e, ['Q-CAVE-PKG', 'Q-ULTIMATE-GENERIC']) ? 'pending' : 'verified'
  };
}

const records = E.map(e => ({
  id: e.id, name: e.name, scope: e.scope, category: e.category, status: e.status,
  location: e.location, summary: e.description, highlights: e.highlights || [],
  price: { type: e.price.type, amount: e.price.amount, currency: e.price.currency, display: e.price.display },
  price_basis: e.priceBasis, duration: e.duration, inclusion: e.inclusion, booking: e.booking,
  conditions: e.conditions || [], journeys: e.journeys || [], planner: !!e.planner,
  field_status: fieldStatus(e), open_questions: e.issues || [],
  source: { file: 'js/experiences-data.js', line: lineOf(e.id), record: e.id }
}));

const meta = {
  kb_version: KB_VERSION,
  review_status: 'DRAFT: NOT management approved. Generated from the catalogue; no human has signed off.',
  generated_at: new Date().toISOString(),
  authoritative_source: 'js/experiences-data.js',
  source_sha256: sha, source_bytes: raw.length, record_count: records.length,
  last_reviewed: null, owner: 'TO BE NAMED BY MANAGEMENT', currency: 'USD'
};

fs.mkdirSync(out, { recursive: true });
fs.writeFileSync(path.join(out, 'catalogue.snapshot.json'), JSON.stringify({ meta, categories: C.map(c => ({ key: c.key, scope: c.scope, title: c.title, sub: c.sub })), experiences: records }, null, 1));

const journeys = Object.entries(J).map(([id, j]) => ({
  id, name: j.name, short: j.short, label: j.label, nights: j.nights, price_display: j.price,
  permit_excluded: !!j.permit, note: j.note || null, description: j.desc,
  inclusions: j.inclusions.map(i => ({
    text: i.text, kind: i.kind, catalogue_ids: i.experiences || [],
    status: i.kind === 'not-in-catalogue' ? 'UNVERIFIED' : 'pending',
    unverified_parts: i.kind === 'partly-catalogued' ? (/game room/.test(i.text) ? ['game room'] : ['cultural immersion']) : []
  })),
  source: { file: 'js/experiences-data.js', line: lines.findIndex(l => l.includes("'" + id + "':")) + 1 }
}));
fs.writeFileSync(path.join(out, 'journeys.json'), JSON.stringify({ meta: { kb_version: KB_VERSION, source_sha256: sha }, journeys }, null, 1));
console.log('kb built:', records.length, 'experiences,', journeys.length, 'journeys, sha256', sha.slice(0, 12) + '...');

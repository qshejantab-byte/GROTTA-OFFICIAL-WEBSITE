/* ==========================================================================
   GROTTA EXPERIENCES — enhancement script (runs after the page's original script).
   Adds accessibility, planner refinements and journey navigation. It uses the
   catalogue in js/experiences-data.js and never redefines prices or statuses.
   ========================================================================== */
(function(){
'use strict';
const XP = window.GROTTA_EXPERIENCES, BY_ID = window.GROTTA_EXPERIENCE_BY_ID, JOURNEYS = window.GROTTA_JOURNEYS;
if(!XP || typeof selected === 'undefined') return;
const reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
const esc = s => String(s).replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));

/* 1. The sticky chapter navigation becomes keyboard operable */
document.querySelectorAll('.ch-node').forEach(n => {
  n.setAttribute('role', 'link'); n.setAttribute('tabindex', '0');
  const target = (n.getAttribute('onclick') || '').match(/goTo\('([^']+)'\)/);
  n.setAttribute('aria-label', (n.querySelector('.ch-node-l') || n).textContent.trim());
  n.addEventListener('keydown', e => { if((e.key === 'Enter' || e.key === ' ') && target){ e.preventDefault(); goTo(target[1]); } });
});

/* 2. Anchors for experiences that live in the editorial spreads, so journeys can link to them */
const ANCHORS = {'cave-exploration':'panel-caves','pool-jacuzzi':'panel-pool','infrared-sauna':'panel-sauna','gym':'panel-gym','sport-active':'panel-sport','ebike-tour':'panel-ebike','volcano-hiking':'panel-hiking','gorilla-trekking':'panel-gorilla','musanze-nature-walk':'panel-nature'};
const gor = document.querySelector('.ch-gorilla'); if(gor && !gor.id) gor.id = 'panel-gorilla';
const nat = document.querySelector('.ch-group-panel'); if(nat && !nat.id) nat.id = 'panel-nature';
const anchorFor = id => { for(const a of [ANCHORS[id], 'xp-' + id]) if(a && document.getElementById(a)) return a; return null; };
function scrollToId(id){
  const el = document.getElementById(id); if(!el) return;
  const nav = document.getElementById('ch-nav'); const off = (nav ? nav.offsetHeight : 0) + 80;
  window.scrollTo({top: el.getBoundingClientRect().top + window.scrollY - off, behavior: reduce ? 'auto' : 'smooth'});
}
document.addEventListener('click', e => { const a = e.target.closest('a[data-goto]'); if(a){ e.preventDefault(); scrollToId(a.dataset.goto); } });

/* 3. Journeys: "connected experiences" from the verified inclusion lines, plus arrows and keyboard scrolling */
Object.entries(JOURNEYS).forEach(([jid, j]) => {
  const card = document.getElementById('journey-' + jid); if(!card) return;
  const ids = Array.from(new Set((j.inclusions || []).flatMap(x => x.experiences || [])));
  const links = ids.map(id => ({id, a: anchorFor(id)})).filter(x => x.a);
  const body = card.querySelector('.ch-journey-body'), footer = card.querySelector('.ch-journey-footer');
  if(links.length && body && footer && !card.querySelector('.ch-journey-links')){
    const p = document.createElement('p'); p.className = 'ch-journey-links';
    p.innerHTML = 'Experiences connected to this journey: ' + links.map(x => `<a href="#${x.a}" data-goto="${x.a}">${esc(BY_ID[x.id].name)}</a>`).join(', ');
    body.insertBefore(p, footer);
  }
});
const scroller = document.querySelector('.ch-journeys-scroll');
if(scroller){
  scroller.setAttribute('tabindex', '0'); scroller.setAttribute('role', 'region'); scroller.setAttribute('aria-label', 'The six featured journeys. Use the arrow keys to scroll.');
  const nav = document.createElement('div'); nav.className = 'ch-journeys-nav';
  nav.innerHTML = '<button type="button" aria-label="Previous journeys">←</button><button type="button" aria-label="Next journeys">→</button>';
  scroller.parentNode.insertBefore(nav, scroller);
  const step = () => { const c = scroller.querySelector('.ch-journey-card'); return c ? c.getBoundingClientRect().width + 24 : 380; };
  nav.children[0].addEventListener('click', () => scroller.scrollBy({left: -step(), behavior: reduce ? 'auto' : 'smooth'}));
  nav.children[1].addEventListener('click', () => scroller.scrollBy({left: step(), behavior: reduce ? 'auto' : 'smooth'}));
  scroller.addEventListener('keydown', e => { if(e.key === 'ArrowRight') scroller.scrollBy({left: step(), behavior: reduce ? 'auto' : 'smooth'}); if(e.key === 'ArrowLeft') scroller.scrollBy({left: -step(), behavior: reduce ? 'auto' : 'smooth'}); });
}

/* 4. Planner summary: count, per-item status, remove buttons (replaces only the summary renderer) */
function statusText(e){
  if(e.inclusion === 'in-house') return 'Included for in-house guests';
  if(e.inclusion === 'select-rooms') return 'Included with select rooms';
  const t = [];
  if(e.booking === 'on-request') t.push('On request');
  if(e.booking === 'by-arrangement') t.push('Advance arrangement');
  if(e.conditions.some(c => /permit/i.test(c))) t.push('Permit not included');
  return t.join(' · ');
}
window.updateSummary = function(){
  const ids = Array.from(selected);
  const empty = document.getElementById('ch-summary-empty'), list = document.getElementById('ch-summary-list'),
        total = document.getElementById('ch-summary-total'), note = document.getElementById('ch-summary-note'), num = document.getElementById('ch-total-num');
  const label = document.querySelector('.ch-summary-label');
  if(label){ let c = label.querySelector('.ch-summary-count'); if(!c){ c = document.createElement('span'); c.className = 'ch-summary-count'; c.setAttribute('aria-label', 'selected'); label.appendChild(c); } c.textContent = ids.length; }
  if(!ids.length){ empty.style.display = 'flex'; list.style.display = 'none'; total.style.display = 'none'; if(note) note.style.display = 'none'; return; }
  empty.style.display = 'none'; list.style.display = 'flex'; total.style.display = 'flex'; if(note) note.style.display = 'block';
  list.innerHTML = ids.map(id => { const e = BY_ID[id], st = statusText(e);
    return `<div class="ch-summary-item"><span class="ch-summary-item-name">${esc(e.name)}${st ? `<br><span class="ch-exp-item-meta">${esc(st)}</span>` : ''}</span><span class="ch-summary-item-price">${esc(e.price.display)}</span><button type="button" class="ch-summary-x" data-remove="${id}" aria-label="Remove ${esc(e.name)}">×</button></div>`; }).join('');
  let sum = 0, open = false;
  ids.forEach(id => { const p = BY_ID[id].price; if(p.amount && (p.type === 'fixed' || p.type === 'from' || p.type === 'plus')){ sum += p.amount; if(p.type !== 'fixed') open = true; } });
  num.textContent = sum ? '$' + sum + (open ? '+' : '') : '—';
};
document.addEventListener('click', e => { const b = e.target.closest('.ch-summary-x'); if(b) toggleExp(b.dataset.remove); });
window.updateSummary();

/* 5. Parallax is skipped for reduced motion (the original handler keeps running, so neutralise its output) */
if(reduce){
  const clear = () => document.querySelectorAll('.ch-hero-bg,.ch-banner-bg,.ch-divider-bg,.ch-gorilla-bg,.ch-final-bg').forEach(b => b.style.transform = 'none');
  clear(); window.addEventListener('scroll', clear, {passive:true});
}

/* ══ 6. Conversion layer ═══════════════════════════════════ */
(function(){
const anchorFor2 = id => { for(const a of [ANCHORS[id], 'xp-' + id]) if(a && document.getElementById(a)) return a; return null; };
const elFor = id => { const a = anchorFor2(id); const el = a && document.getElementById(a); return el && el.classList.contains('ch-group-panel') ? el.closest('.ch-group') : el; };
const groupsOf = e => { const g = []; if(e.inclusion === 'in-house') g.push('included');
  if(['fixed','from','plus'].includes(e.price.type)) g.push('paid');
  if(e.booking === 'on-request' || e.booking === 'by-arrangement' || e.price.type === 'on-request') g.push('request'); return g; };
const listed = XP.filter(e => e.status === 'operating' && e.feature !== 'planner-only');
const items = listed.map(e => ({e, el: elFor(e.id), g: groupsOf(e)})).filter(x => x.el);
const inclN = document.getElementById('ch-incl-count'); if(inclN) inclN.textContent = listed.filter(e => e.inclusion === 'in-house').length;

/* filter */
const NOTES = {all:'Included means free for in-house guests. “From” prices start at the amount shown; the team confirms the final price. Park permits are separate.',
  included:'Free for every in-house guest. Some need to be arranged with the team in advance.',
  paid:'Published prices in US dollars. “From” means the price starts there; the team confirms the final amount.',
  request:'Arranged with our team and subject to availability. Not instantly bookable.'};
function applyFilter(f){
  document.querySelectorAll('.ch-filter-btn').forEach(b => { const on = b.dataset.filter === f; b.classList.toggle('is-on', on); b.setAttribute('aria-pressed', String(on)); });
  items.forEach(x => x.el.classList.toggle('is-filtered-out', !(f === 'all' || x.g.includes(f))));
  document.querySelectorAll('[data-exp-id="cave-spa"]').forEach(c => c.classList.toggle('is-filtered-out', f !== 'all'));
  document.querySelectorAll('.ch-cat-section').forEach(s => s.classList.toggle('is-filtered-out', f !== 'all' && !s.querySelector('.ch-mini-card:not(.is-filtered-out)')));
  document.querySelectorAll('.ch-collapsible').forEach(g => g.classList.toggle('is-collapsed', f === 'all' && g.dataset.wasCollapsed !== 'open'));
  document.querySelectorAll('.ch-more').forEach(b => b.classList.toggle('is-hidden', f !== 'all'));
  const n = document.getElementById('ch-filter-note'); if(n) n.textContent = NOTES[f];
  const lv = document.getElementById('ch-live'); if(lv) lv.textContent = f === 'all' ? 'Showing every experience.' : 'Showing ' + items.filter(x => x.g.includes(f)).length + ' experiences.';
}
document.querySelectorAll('.ch-filter-btn').forEach(b => b.addEventListener('click', () => applyFilter(b.dataset.filter)));
document.addEventListener('click', e => { const a = e.target.closest('[data-filter-go]'); if(a){ e.preventDefault(); applyFilter(a.dataset.filterGo); goTo('ch-at'); } });

/* long lists collapse on small screens (CSS only applies at <=768px) */
document.querySelectorAll('.ch-mini-grid').forEach(g => {
  const n = g.children.length; if(n <= 3) return;
  g.classList.add('ch-collapsible', 'is-collapsed');
  const b = document.createElement('button'); b.type = 'button'; b.className = 'ch-more'; b.textContent = 'Show all ' + n; b.setAttribute('aria-expanded', 'false');
  b.addEventListener('click', () => { const c = g.classList.toggle('is-collapsed'); g.dataset.wasCollapsed = c ? '' : 'open'; b.textContent = c ? 'Show all ' + n : 'Show fewer'; b.setAttribute('aria-expanded', String(!c)); });
  g.after(b);
});

/* adding happens in place: no scroll jump, clear state, spoken feedback */
const speak = msg => { const el = document.getElementById('ch-live'); if(el){ el.textContent = ''; setTimeout(() => el.textContent = msg, 40); } };
const baseToggle = window.toggleExp;
window.toggleExp = function(id){
  const was = selected.has(id); baseToggle(id); const now = selected.has(id);
  if(now !== was && BY_ID[id]) speak(BY_ID[id].name + (now ? ' added to your plan. ' : ' removed from your plan. ') + selected.size + ' in your plan.');
};
window.addExp = id => window.toggleExp(id);
const bar = document.getElementById('ch-planbar'), barCount = document.getElementById('ch-planbar-count');
function syncPlan(){
  const n = selected.size;
  document.querySelectorAll('[onclick^="addExp("]').forEach(b => {
    const id = (b.getAttribute('onclick').match(/addExp\('([^']+)'\)/) || [])[1]; if(!id || !BY_ID[id]) return;
    const on = selected.has(id), mini = b.classList.contains('ch-mini-add');
    b.classList.toggle('is-added', on); b.setAttribute('aria-pressed', String(on));
    if(mini) b.setAttribute('aria-label', (on ? 'Remove ' : 'Add ') + BY_ID[id].name + (on ? ' from my plan' : ' to my plan'));
    const t = on ? (mini ? '✓ Added' : '✓ In my plan') : 'Add to my plan'; const sp = b.querySelector('span'); (sp || b).textContent = t;
  });
  if(bar){ bar.hidden = false; bar.classList.toggle('is-on', n > 0 && !bar.dataset.off); barCount.textContent = n; }
}
const prevUpdate = window.updateSummary;
window.updateSummary = function(){ prevUpdate(); syncPlan(); };
const builder = document.getElementById('ch-builder');
if(builder && 'IntersectionObserver' in window && bar){
  new IntersectionObserver(es => { bar.dataset.off = es[0].isIntersecting ? '1' : ''; syncPlan(); }, {threshold:0.15}).observe(builder);
}

/* planner: At / Beyond switch so the list is never overwhelming */
const list = document.getElementById('ch-selector-list');
if(list){
  const seg = document.createElement('div'); seg.className = 'ch-seg'; seg.setAttribute('role', 'group'); seg.setAttribute('aria-label', 'Show experiences');
  seg.innerHTML = '<button type="button" class="is-on" aria-pressed="true" data-s="At Grotta">At Grotta Resort</button><button type="button" aria-pressed="false" data-s="Beyond">Beyond Grotta Resort</button>';
  list.parentNode.insertBefore(seg, list);
  const labels = Array.from(list.querySelectorAll('.ch-exp-cat-lbl'));
  const show = s => labels.forEach(l => { const on = l.textContent.trim().startsWith(s); l.hidden = !on; if(l.nextElementSibling) l.nextElementSibling.hidden = !on; });
  show('At Grotta');
  seg.addEventListener('click', e => { const b = e.target.closest('button'); if(!b) return; seg.querySelectorAll('button').forEach(x => { x.classList.toggle('is-on', x === b); x.setAttribute('aria-pressed', String(x === b)); }); show(b.dataset.s); });
}
syncPlan();
})();


/* ══ 7. Inquiry: review the message, then continue to WhatsApp ══
   The website never sends anything. It builds a pre-filled message and opens WhatsApp; the guest must
   press Send there. No "sent" or "confirmed" wording is ever shown, and no response time is promised.
   The destination number comes only from GROTTA_INQUIRY_CHANNELS in js/experiences-data.js. */
(function(){
const WA = (window.GROTTA_INQUIRY_CHANNELS || {}).whatsapp || {};
const WA_NUMBER = (WA.enabled === true && /^\d{8,15}$/.test(String(WA.number || ''))) ? String(WA.number) : null;   // digits only
const WA_DISPLAY = WA.display || '';
const $ = id => document.getElementById(id);
const val = id => ($(id) || {value:''}).value.trim();
const FIELD_IDS = {name:'ch-name', dates:'ch-dates', adults:'ch-adults', children:'ch-children', notes:'ch-notes'};
const LIMITS = {name:80, dates:100, notes:600};
let journeyId = null;

const BAD_CHARS = new RegExp('[' + [[0, 8], [11, 12], [14, 31], [127, 127], [0x200B, 0x200F], [0x2028, 0x202E]].map(r => String.fromCharCode(r[0]) + '-' + String.fromCharCode(r[1])).join('') + ']', 'g');
/* user text going into the message: control characters out, bounded length */
const clean = (s, max, multiline) => {
  s = String(s || '').replace(/\r\n?/g, '\n').replace(BAD_CHARS, '');
  s = multiline ? s.replace(/\n{3,}/g, '\n\n') : s.replace(/\s+/g, ' ');
  return s.trim().slice(0, max);
};
function readForm(){
  return {name: clean(val('ch-name'), LIMITS.name), dates: clean(val('ch-dates'), LIMITS.dates),
          adults: val('ch-adults'), children: val('ch-children'), notes: clean($('ch-notes') ? $('ch-notes').value : '', LIMITS.notes, true)};
}
function partyText(f){
  const p = [];
  if(f.adults) p.push(f.adults + (f.adults === '1' ? ' adult' : ' adults'));
  if(f.children && f.children !== '0') p.push(f.children + (f.children === '1' ? ' child' : ' children'));
  return p.join(', ');
}

/* ── the message ── */
const group = e => e.inclusion === 'in-house' ? 'inc' : (['fixed','from','plus'].includes(e.price.type) ? 'paid' : 'req');
function itemLines(e){
  let price = e.price.display;
  if(e.priceBasis && ['fixed','from','plus'].includes(e.price.type)) price += ' ' + e.priceBasis;
  const parts = [price];
  if(e.duration && e.duration.toLowerCase() !== String(e.priceBasis || '').toLowerCase()) parts.push(e.duration);
  if(e.booking === 'on-request' && !/on request/i.test(price)) parts.push('On request');
  if(e.booking === 'by-arrangement' && !/arrangement/i.test(price)) parts.push('Advance arrangement');
  const lines = ['• ' + e.name + ': ' + parts.join(' · ')];
  e.conditions.forEach(c => lines.push('   Note: ' + c));
  return lines;
}
function buildMessage(f){
  const rows = Array.from(selected).map(id => BY_ID[id]).filter(Boolean);
  const j = journeyId && JOURNEYS[journeyId];
  const m = [];
  if(rows.length || j) m.push('Hello Grotta Resort, ' + (f.name ? 'my name is ' + f.name + '. ' : '') + 'I would like to ask about the following.');
  else m.push('Hello Grotta Resort, ' + (f.name ? 'my name is ' + f.name + '. ' : '') + 'I have a question about experiences at Grotta.');
  const d = [];
  if(f.dates) d.push('Preferred dates: ' + f.dates);
  if(partyText(f)) d.push('Guests: ' + partyText(f));
  if(d.length) m.push(d.join('\n'));
  if(j) m.push('JOURNEY OF INTEREST\n' + j.name + ' (' + j.nights + '): ' + j.price + (j.permit ? '\nNote: Gorilla trekking permit is not included.' : ''));
  const G = {inc: [], paid: [], req: []};
  rows.forEach(e => G[group(e)].push(e));
  const T = {inc: 'INCLUDED FOR IN-HOUSE GUESTS', paid: 'PAID (published prices in USD, to be confirmed by the team)', req: 'BY REQUEST OR ARRANGEMENT (price confirmed by the team)'};
  ['inc', 'paid', 'req'].forEach(k => { if(G[k].length) m.push(T[k] + '\n' + G[k].map(e => itemLines(e).join('\n')).join('\n')); });
  if(rows.length) m.push('Prices are the published indicative prices. Final prices, permits and availability are for the Grotta team to confirm.');
  if(f.notes) m.push('Notes:\n' + f.notes);
  return m.join('\n\n');
}
/* fixed destination + encoded text only: user input can never change the number, path or other parameters */
function whatsappUrl(text){ return WA_NUMBER ? 'https://wa.me/' + WA_NUMBER + '?text=' + encodeURIComponent(text) : null; }
window.GROTTA_BUILD_WHATSAPP = () => { const f = readForm(); const t = buildMessage(f); return {url: whatsappUrl(t), text: t}; };   // used by tests only

/* ── review panel (grouped, honest about what is priced) ── */
function planHTML(){
  const rows = Array.from(selected).map(id => BY_ID[id]).filter(Boolean);
  if(!rows.length) return '';
  const G = {inc: [], paid: [], req: []};
  rows.forEach(e => G[group(e)].push(e));
  const sec = (t, a) => a.length ? `<p class="ch-review-h">${t}</p><ul class="ch-review-list">${a.map(e => `<li><span>${esc(e.name)}</span><span>${esc(e.price.display)}</span></li>`).join('')}</ul>` : '';
  return sec('Included for in-house guests', G.inc) + sec('Paid, with a published price', G.paid) + sec('By request or arrangement: price confirmed by the team', G.req);
}

/* journey of interest: a structured choice, shown (and removable) in the form */
function syncJourneyChip(){
  let c = $('ch-journey-chip'); const j = journeyId && JOURNEYS[journeyId];
  if(!j){ if(c) c.remove(); return; }
  if(!c){ c = document.createElement('p'); c.id = 'ch-journey-chip'; c.className = 'ch-chip-note'; $('ch-form-wrap').insertBefore(c, $('ch-form-wrap').firstChild); }
  c.innerHTML = 'Journey of interest: <b>' + esc(j.name) + '</b> (' + esc(j.nights) + ', ' + esc(j.price) + ') <button type="button" class="ch-chip-x" aria-label="Remove this journey from my message">Remove</button>';
  c.querySelector('button').addEventListener('click', () => { journeyId = null; syncJourneyChip(); save(); });
}
window.inquireJourney = function(id){
  journeyId = id; syncJourneyChip(); save();
  goTo('ch-builder'); setTimeout(() => { const n = $('ch-name'); if(n) n.focus({preventScroll:true}); }, 600);
};

function fieldErrors(errs){
  Object.values(FIELD_IDS).forEach(i => $(i) && $(i).setAttribute('aria-invalid', 'false'));
  const keys = Object.keys(errs); let first = null;
  keys.forEach(k => { if(FIELD_IDS[k]){ $(FIELD_IDS[k]).setAttribute('aria-invalid', 'true'); if(!first) first = $(FIELD_IDS[k]); } });
  const e = $('ch-form-error'); e.textContent = keys.map(k => errs[k]).join(' '); e.hidden = !keys.length;
  if(first) first.focus();
}
function check(f){
  const er = {};
  if($('ch-name') && val('ch-name').length > LIMITS.name) er.name = 'Please keep your name under ' + LIMITS.name + ' characters.';
  if(f.adults && !(/^\d+$/.test(f.adults) && +f.adults >= 1 && +f.adults <= 30)) er.adults = 'Adults: a whole number from 1 to 30.';
  if(f.children && !(/^\d+$/.test(f.children) && +f.children <= 30)) er.children = 'Children: a whole number from 0 to 30.';
  if($('ch-notes') && $('ch-notes').value.trim().length > LIMITS.notes) er.notes = 'Please keep your notes under ' + LIMITS.notes + ' characters so the message stays easy to read.';
  return er;
}

window.submitBuild = function(){
  const f = readForm(); const er = check(f);
  if(Object.keys(er).length) return fieldErrors(er);
  fieldErrors({});
  showReview(f);
};

function showReview(f){
  const c = $('ch-confirm'); const j = journeyId && JOURNEYS[journeyId];
  const empty = !selected.size && !j;
  const text = buildMessage(f); const url = whatsappUrl(text);
  const meta = [f.name && '<b>' + esc(f.name) + '</b>', f.dates && esc(f.dates), partyText(f) && esc(partyText(f))].filter(Boolean).join(' · ');
  c.innerHTML = `<h3 class="ch-review-title">Review your message</h3>
    ${meta ? `<p class="ch-review-meta">${meta}</p>` : ''}
    ${j ? `<p class="ch-review-meta">Journey of interest: <b>${esc(j.name)}</b> (${esc(j.nights)}, ${esc(j.price)})</p>` : ''}
    ${empty ? `<div class="ch-review-emptybox"><b>You have not selected any experiences yet.</b> You can choose some first, or continue to WhatsApp with a general question.</div>` : planHTML()}
    ${f.notes ? `<p class="ch-review-h">Your notes</p><p class="ch-review-notes">${esc(f.notes)}</p>` : ''}
    <p class="ch-review-note">Continue to WhatsApp${WA_DISPLAY ? ' (' + esc(WA_DISPLAY) + ')' : ''} to open this message, ready to go. <b>You must press Send in WhatsApp</b> for the Grotta team to receive it. Prices are the published indicative prices; final prices, permits and availability are confirmed by the team.</p>
    <div class="ch-review-actions">
      ${url ? `<a class="ch-submit ch-review-mail" id="ch-wa-go" href="${url}" target="_blank" rel="noopener noreferrer"><span>Continue to WhatsApp</span></a>` : `<p class="ch-review-fail">WhatsApp is not available on this page right now.</p>`}
      ${empty ? `<button type="button" class="ch-review-btn" id="ch-choose">Choose experiences first</button>` : ''}
      <button type="button" class="ch-review-btn" id="ch-copy">Copy my message</button>
      <button type="button" class="ch-review-btn" id="ch-edit">Edit my details</button>
    </div>
    <p class="ch-review-status" id="ch-review-status" role="status" aria-live="polite"></p>`;
  $('ch-form-wrap').style.display = 'none'; c.classList.add('show'); c.setAttribute('tabindex', '-1'); c.focus();
  const st = $('ch-review-status');
  if($('ch-wa-go')) $('ch-wa-go').addEventListener('click', () => {
    st.textContent = 'WhatsApp should now open with your message ready. Press Send there to submit your inquiry. The Grotta team has not received anything until you do. If WhatsApp did not open, use “Copy my message” and paste it into a chat with ' + (WA_DISPLAY || 'the Grotta team') + '.';
  });
  if($('ch-choose')) $('ch-choose').addEventListener('click', () => { c.classList.remove('show'); c.innerHTML = ''; $('ch-form-wrap').style.display = ''; goTo('ch-at'); });
  $('ch-copy').addEventListener('click', () => {
    const done = ok => { st.textContent = ok ? 'Copied. Paste it into a WhatsApp chat with ' + (WA_DISPLAY || 'the Grotta team') + ' and press Send. The Grotta team has not received anything yet.' : 'Copy was blocked by your browser. Use “Continue to WhatsApp” instead.'; };
    if(navigator.clipboard && navigator.clipboard.writeText) navigator.clipboard.writeText(text).then(() => done(true), () => done(false));
    else { const t = document.createElement('textarea'); t.value = text; document.body.appendChild(t); t.select(); let ok = false; try{ ok = document.execCommand('copy'); }catch(e){} t.remove(); done(ok); }
  });
  $('ch-edit').addEventListener('click', () => { c.classList.remove('show'); c.innerHTML = ''; $('ch-form-wrap').style.display = ''; $('ch-name').focus(); });
}

/* ── the plan and the details survive reloads and navigation (this browser session only) ── */
const KEY = 'grotta-experiences-plan';
const store = { get(){ try{ return JSON.parse(sessionStorage.getItem(KEY) || 'null'); }catch(e){ return null; } }, set(v){ try{ sessionStorage.setItem(KEY, JSON.stringify(v)); }catch(e){} } };
function save(){
  store.set({ids: Array.from(selected), journey: journeyId, form: {name: val('ch-name'), dates: val('ch-dates'), adults: val('ch-adults'), children: val('ch-children'), notes: $('ch-notes') ? $('ch-notes').value : ''}});
}
const savedUpdate = window.updateSummary;
window.updateSummary = function(){ savedUpdate(); save(); };
Object.values(FIELD_IDS).forEach(i => { const el = $(i); if(el) el.addEventListener('input', save); });
const saved = store.get();
if(saved){
  (saved.ids || []).forEach(id => { const e = BY_ID[id]; if(e && e.planner && e.status === 'operating' && !selected.has(id)) selected.add(id); });
  if(saved.journey && JOURNEYS[saved.journey]) journeyId = saved.journey;
  const fm = saved.form || {};
  Object.keys(FIELD_IDS).forEach(k => { const el = $(FIELD_IDS[k]); if(el && fm[k] && !el.value) el.value = fm[k]; });
  syncJourneyChip(); syncRows(); window.updateSummary();
}
})();

/* ══ 8. Cave Spa: a cinematic "coming soon" feature (still clearly not bookable) ══ */
(function(){
  const card = document.querySelector('.ch-mini-card[data-exp-id="cave-spa"]');
  const sec = card && card.closest('.ch-cat-section'); const e = BY_ID['cave-spa'];
  if(!sec || !e) return;
  sec.className = 'ch-cat-section ch-soon-sec'; sec.removeAttribute('style'); sec.removeAttribute('id');
  sec.innerHTML = '<div class="cs rv" id="xp-cave-spa" data-exp-id="cave-spa">' +
    '<div class="cs-bg"><img src="images/experiences/cave-spa-wide.webp" alt="The mouth of the volcanic cave at Grotta Resort" width="1620" height="1080" loading="lazy" decoding="async"></div>' +
    '<div class="cs-glow" aria-hidden="true"></div><div class="cs-ov"></div>' +
    '<div class="cs-body"><span class="cs-tag">Coming soon</span>' +
    '<h3 class="cs-h"><span class="wl-w"><span>Cave</span></span> <span class="wl-w"><span><em>Spa</em></span></span></h3>' +
    '<p class="cs-p">' + esc(e.description) + '</p>' +
    '<p class="cs-n">Not open. Not available to book.</p>' +
    '<button type="button" class="cs-btn" onclick="registerInterest(\'cave-spa\')"><span>Register interest</span></button>' +
    '<p class="cs-fine">Registering interest adds a note to your plan. It does not book anything.</p></div></div>';
  if('IntersectionObserver' in window){ const o = new IntersectionObserver(es => es.forEach(x => { if(x.isIntersecting){ x.target.classList.add('on'); o.unobserve(x.target); } }), {threshold:0.12}); o.observe(sec.querySelector('.cs')); }
  else sec.querySelector('.cs').classList.add('on');
})();

})();

/* ==========================================================================
   GROTTA EXPERIENCES — AI concierge interface.
   Talks only to the same-origin PHP gateway (concierge/). The gateway returns a structured reply; every price,
   status, duration and condition shown here is text the gateway rendered from the catalogue. This script never
   writes, calculates or infers commercial facts, never builds a WhatsApp link, and never says anything was sent:
   plan changes go through the page's existing planner, and the hand-off goes through its existing review step.
   ========================================================================== */
(function () {
'use strict';
const BY_ID = window.GROTTA_EXPERIENCE_BY_ID, JOURNEYS = window.GROTTA_JOURNEYS;
if (!BY_ID || !JOURNEYS || typeof selected === 'undefined' || typeof window.toggleExp !== 'function') return;

const SCRIPT = document.currentScript;
const ENDPOINT = (SCRIPT && SCRIPT.dataset.endpoint) || 'concierge/public/concierge.php';
const KEY = 'grotta-concierge-v1';
const MAX_CHARS = 1000, MAX_HISTORY = 12, MAX_SESSION_TURNS = 30, TIMEOUT_MS = 20000, MAX_LOG = 40, EXPIRY_MS = 2 * 60 * 60 * 1000;
const reduceMq = window.matchMedia('(prefers-reduced-motion: reduce)');
const mobileMq = window.matchMedia('(max-width: 768px)');
const MODES = ['ai', 'rules', 'fallback'];
const ACTIONS = ['offer_add_to_plan', 'add_to_plan', 'remove_from_plan', 'open_whatsapp_review', 'choose_experiences_first'];

const S = { open: false, busy: false, history: [], log: [], state: null, privacy: '', userTurns: 0, started: false, retry: null, returnFocus: null, engine: '', savedAt: 0 };

const h = (tag, cls, text) => { const e = document.createElement(tag); if (cls) e.className = cls; if (text != null) e.textContent = text; return e; };
const ICON = {
  chat: '<svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true" focusable="false"><path fill="none" stroke="currentColor" stroke-width="1.4" stroke-linejoin="round" d="M4 5.5A2.5 2.5 0 0 1 6.5 3h11A2.5 2.5 0 0 1 20 5.5v8a2.5 2.5 0 0 1-2.5 2.5H11l-4.2 3.6a.5.5 0 0 1-.8-.4V16h-.5A2.5 2.5 0 0 1 4 13.5z"/><path fill="currentColor" d="M12 6.6l1 2.4 2.4 1-2.4 1-1 2.4-1-2.4-2.4-1 2.4-1z"/></svg>',
  close: '<svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true" focusable="false"><path fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" d="M6 6l12 12M18 6L6 18"/></svg>',
  reset: '<svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true" focusable="false"><path fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" d="M4.5 12a7.5 7.5 0 1 0 2.4-5.5M4.5 4.5v4h4"/></svg>',
  send: '<svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true" focusable="false"><path fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" d="M5 12h13M13 6l6 6-6 6"/></svg>'
};
const svg = (cls, html) => { const s = h('span', cls); s.innerHTML = html; return s; };   // static, in-file markup only

/* ── session persistence (this tab only; nothing leaves the browser except the gateway request) ── */
function save() {
  try { S.savedAt = Date.now(); sessionStorage.setItem(KEY, JSON.stringify({ history: S.history, log: S.log.slice(-MAX_LOG), state: S.state, privacy: S.privacy, userTurns: S.userTurns, started: S.started, engine: S.engine, savedAt: S.savedAt })); } catch (e) { /* storage may be blocked */ }
}
function restore() {
  try {
    const d = JSON.parse(sessionStorage.getItem(KEY) || 'null');
    if (!d || !Array.isArray(d.history) || !Array.isArray(d.log)) return;
    if (!Number.isFinite(d.savedAt) || Date.now() - d.savedAt > EXPIRY_MS) { sessionStorage.removeItem(KEY); return; }   // a conversation expires after two idle hours
    S.savedAt = d.savedAt; S.engine = typeof d.engine === 'string' ? d.engine : '';
    S.history = d.history.filter(m => m && (m.role === 'user' || m.role === 'assistant') && typeof m.text === 'string').slice(-MAX_HISTORY);
    S.log = d.log.filter(e => e && (e.type === 'user' ? typeof e.text === 'string' : e.type === 'assistant' && valid(e.body))).slice(-MAX_LOG);
    S.state = d.state && typeof d.state === 'object' ? d.state : null;
    S.privacy = typeof d.privacy === 'string' ? d.privacy : '';
    S.userTurns = Number.isInteger(d.userTurns) ? d.userTurns : 0;
    S.started = !!d.started && S.log.length > 0;
  } catch (e) { S.history = []; S.log = []; }
}

/* ── response validation: the page trusts nothing it cannot check against its own catalogue ── */
const isStr = (v, max) => typeof v === 'string' && v.length <= max;
function valid(b) {
  return !!b && b.ok === true && MODES.includes(b.mode) && b.reply && isStr(b.reply.text, 1500) && b.reply.text.length > 0
    && Array.isArray(b.reply.notes) && b.reply.notes.every(n => isStr(n, 600))
    && Array.isArray(b.cards) && Array.isArray(b.actions) && Array.isArray(b.suggested_replies);
}
const planIds = () => Array.from(selected).filter(id => BY_ID[id] && BY_ID[id].planner);
const addable = id => !!(BY_ID[id] && BY_ID[id].planner && BY_ID[id].status === 'operating');

/* ── gateway ── */
async function callGateway(action, messages, attempt) {
  const ctl = new AbortController(); const timer = setTimeout(() => ctl.abort(), TIMEOUT_MS);
  const payload = { v: 1, action, messages, state: Object.assign({}, S.state || {}, { plan_ids: planIds() }), plan_ids: planIds(), attempt: attempt || 0 };   // a deliberate retry differs from a double-submit
  let res;
  try {
    res = await fetch(ENDPOINT, { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(payload), credentials: 'same-origin', signal: ctl.signal });
  } catch (e) { throw { kind: e && e.name === 'AbortError' ? 'timeout' : 'network' }; }
  finally { clearTimeout(timer); }
  let body = null;
  try { body = await res.json(); } catch (e) { throw { kind: 'invalid' }; }
  if (res.status === 429 || res.status === 409) throw { kind: 'busy' };
  if (!res.ok || !valid(body)) throw { kind: res.ok ? 'invalid' : 'http' };
  return body;
}

/* ── DOM ── */
const root = h('div', 'ac'); root.id = 'ac-root';
const launcher = h('button', 'ac-launcher'); launcher.type = 'button'; launcher.id = 'ac-launcher';
launcher.setAttribute('aria-haspopup', 'dialog'); launcher.setAttribute('aria-expanded', 'false'); launcher.setAttribute('aria-controls', 'ac-panel');
launcher.setAttribute('aria-label', 'Ask our concierge');
const lIcon = svg('ac-launcher-icon', ICON.chat); lIcon.appendChild(h('span', 'ac-pulse'));
const lText = h('span', 'ac-launcher-text'); const lLabel = h('span', 'ac-launcher-label', 'Ask our concierge'); lText.append(lLabel);
launcher.append(lIcon, lText);

const panel = h('div', 'ac-panel'); panel.id = 'ac-panel'; panel.hidden = true;
panel.setAttribute('role', 'dialog'); panel.setAttribute('aria-modal', 'false'); panel.setAttribute('aria-labelledby', 'ac-title');
const head = h('div', 'ac-head');
const seal = h('span', 'ac-seal', 'G'); seal.setAttribute('aria-hidden', 'true');
const hTitle = h('div', 'ac-head-text'); const title = h('h2', 'ac-title', 'Grotta Concierge'); title.id = 'ac-title';
const subline = h('p', 'ac-sub', 'Experiences at Grotta & beyond');
hTitle.append(title, subline);
/* The subtitle always says what is answering: a test-mode engine is never presented as live AI. */
function showEngine() { const demo = S.engine === 'mock'; subline.textContent = demo ? 'Demo mode · not live AI' : 'Experiences at Grotta & beyond'; subline.classList.toggle('ac-demo', demo); }
const btnReset = h('button', 'ac-iconbtn'); btnReset.type = 'button'; btnReset.setAttribute('aria-label', 'Start a new conversation'); btnReset.title = 'New conversation'; btnReset.append(svg('', ICON.reset));
const btnClose = h('button', 'ac-iconbtn'); btnClose.type = 'button'; btnClose.setAttribute('aria-label', 'Close the concierge'); btnClose.title = 'Close'; btnClose.append(svg('', ICON.close));
head.append(seal, hTitle, btnReset, btnClose);

const log = h('div', 'ac-log'); log.setAttribute('role', 'log'); log.setAttribute('aria-live', 'off'); log.setAttribute('aria-label', 'Conversation'); log.tabIndex = 0;
const planStrip = h('div', 'ac-plan'); planStrip.hidden = true;
const form = h('form', 'ac-form'); form.noValidate = true;
const label = h('label', 'ac-sr', 'Ask the concierge about experiences'); label.htmlFor = 'ac-input';
const input = h('textarea', 'ac-input'); input.id = 'ac-input'; input.rows = 1; input.maxLength = MAX_CHARS; input.placeholder = 'Ask about experiences or journeys…'; input.autocomplete = 'off'; input.enterKeyHint = 'send';
const btnSend = h('button', 'ac-send'); btnSend.type = 'submit'; btnSend.setAttribute('aria-label', 'Send message'); btnSend.append(svg('', ICON.send));
const counter = h('span', 'ac-count'); counter.hidden = true;
const note = h('p', 'ac-foot');
const live = h('div', 'ac-sr'); live.setAttribute('role', 'status'); live.setAttribute('aria-live', 'polite');
form.append(label, input, btnSend, counter);
const dock = h('div', 'ac-dock'); dock.append(planStrip, form, note);
const grab = h('span', 'ac-grab'); grab.setAttribute('aria-hidden', 'true');
panel.append(grab, head, log, dock, live);
root.append(launcher, panel);

const say = t => { live.textContent = ''; setTimeout(() => { live.textContent = t; }, 40); };
const scrollEnd = () => { log.scrollTop = (S.log.length <= 1 && !log.querySelector('.ac-typing')) ? 0 : log.scrollHeight; };   // the welcome is read from its first line

/* ── rendering (textContent only: nothing from the gateway is ever parsed as HTML) ── */
function factText(f) { const t = String(f.text || ''); return /^[A-Za-z ]+:/.test(t) ? t : (f.label ? f.label + ': ' + t : t); }

function planButton(id) {
  const b = h('button', 'ac-btn ac-planbtn'); b.type = 'button'; b.dataset.id = id;
  const name = BY_ID[id].name; const inPlan = selected.has(id);
  b.classList.toggle('is-in', inPlan); b.setAttribute('aria-pressed', String(inPlan));
  b.textContent = inPlan ? 'In your plan · Remove' : 'Add to my plan';
  b.setAttribute('aria-label', (inPlan ? 'Remove ' : 'Add ') + name + (inPlan ? ' from my plan' : ' to my plan'));
  return b;
}
function renderCard(c) {
  const art = h('article', 'ac-card'); art.dataset.id = c.id;
  const top = h('div', 'ac-card-top'); top.append(h('h3', 'ac-card-name', BY_ID[c.id].name), h('span', 'ac-tag', c.scope === 'resort' ? 'At Grotta' : 'Beyond Grotta'));
  art.append(top);
  const facts = Array.isArray(c.facts) ? c.facts.filter(f => f && isStr(f.text, 400)) : [];
  if (facts[0]) art.append(h('p', 'ac-status' + (/^Included/.test(facts[0].text) ? ' ac-s-included' : ''), facts[0].text));
  if (isStr(c.summary, 600) && c.summary) art.append(h('p', 'ac-summary', c.summary));
  if (facts.length > 1) {
    const d = h('details', 'ac-more'); d.append(h('summary', '', 'Details'));
    const ul = h('ul'); facts.slice(1).forEach(f => ul.append(h('li', '', factText(f)))); d.append(ul); art.append(d);
  }
  if (isStr(c.caveat, 300) && c.caveat) art.append(h('p', 'ac-caveat', c.caveat));
  if (c.can_add_to_plan === true && addable(c.id)) art.append(planButton(c.id));
  else art.append(h('p', 'ac-caveat', 'This one can’t be added to the plan on its own.'));
  return art;
}
function renderJourney(j) {
  const art = h('article', 'ac-card ac-journey'); art.dataset.journey = j.id;
  const top = h('div', 'ac-card-top'); top.append(h('h3', 'ac-card-name', JOURNEYS[j.id].name), h('span', 'ac-tag', String(j.nights || '')));
  art.append(top, h('p', 'ac-status', String(j.price_line || '')));
  if (isStr(j.permit_note, 300) && j.permit_note) art.append(h('p', 'ac-caveat', j.permit_note));
  if (Array.isArray(j.lines) && j.lines.length) {
    const ul = h('ul', 'ac-lines');
    j.lines.filter(l => l && isStr(l.text, 200)).forEach(l => { const li = h('li', l.flag === 'unverified' ? 'is-unconfirmed' : '', l.text); if (l.flag === 'unverified' && isStr(l.note, 200)) li.append(h('span', 'ac-line-note', l.note)); ul.append(li); });
    art.append(ul);
  }
  if (isStr(j.footnote, 300)) art.append(h('p', 'ac-caveat', j.footnote));
  const b = h('button', 'ac-btn'); b.type = 'button'; b.dataset.journey = j.id; b.textContent = 'Ask about this journey';
  b.setAttribute('aria-label', 'Ask about ' + JOURNEYS[j.id].name + ' in my inquiry');
  art.append(b);
  return art;
}
function renderAssistant(entry, isLast, isFirst, fresh) {
  const b = entry.body, wrap = h('div', 'ac-msg ac-assistant' + (isFirst && b.stage === 'discover' ? ' ac-welcome' : '') + (fresh ? ' ac-is-new' : ''));
  const lead = wrap.classList.contains('ac-welcome') ? b.reply.text.match(/^(.+?[.!?])\s+([\s\S]+)$/) : null;   // editorial opening: first sentence set larger, text unchanged
  if (lead) wrap.append(h('p', 'ac-text ac-lead', lead[1]), h('p', 'ac-text', lead[2])); else wrap.append(h('p', 'ac-text', b.reply.text));
  b.reply.notes.forEach(n => wrap.append(h('p', 'ac-notetext', n)));
  if (entry.done && entry.done.length) wrap.append(h('p', 'ac-done', entry.done.join(' ')));
  b.cards.filter(c => c && BY_ID[c.id]).forEach(c => wrap.append(renderCard(c)));
  if (b.journey && JOURNEYS[b.journey.id]) wrap.append(renderJourney(b.journey));
  if (Array.isArray(b.common_notes) && b.common_notes.length) wrap.append(h('p', 'ac-caveat', b.common_notes.filter(n => isStr(n, 300)).join(' ')));
  if (b.mode === 'fallback') {
    const row = h('div', 'ac-actions');
    row.append(actionBtn('Browse the experiences', 'browse'), actionBtn('See the journeys', 'journeys'));
    wrap.append(row);
  }
  const acts = b.actions.filter(a => a && ACTIONS.includes(a.type));
  if (acts.some(a => a.type === 'open_whatsapp_review')) { const r = h('div', 'ac-actions'); r.append(actionBtn('Review my WhatsApp message', 'review', true)); wrap.append(r); }
  if (acts.some(a => a.type === 'choose_experiences_first')) { const r = h('div', 'ac-actions'); r.append(actionBtn('Choose experiences', 'choose')); wrap.append(r); }
  if (isLast && b.suggested_replies.length) {
    const chips = h('div', 'ac-chips' + (isFirst ? ' is-list' : '')); chips.setAttribute('role', 'group'); chips.setAttribute('aria-label', 'Suggested questions');
    b.suggested_replies.filter(t => isStr(t, 80)).slice(0, 4).forEach(t => { const c = h('button', 'ac-chip', t); c.type = 'button'; c.dataset.chip = t; chips.append(c); });
    wrap.append(chips);
  }
  return wrap;
}
function actionBtn(text, act, primary) { const b = h('button', 'ac-btn' + (primary ? ' ac-primary' : '')); b.type = 'button'; b.dataset.act = act; b.textContent = text; return b; }

function renderAll() {
  log.replaceChildren();
  const last = S.log.map(e => e.type).lastIndexOf('assistant');
  S.log.forEach((e, i) => {
    if (e.type === 'user') { const m = h('div', 'ac-msg ac-guest'); m.append(h('p', 'ac-text', e.text)); log.append(m); }
    else log.append(renderAssistant(e, i === last, i === 0, false));
  });
  note.textContent = (S.privacy ? S.privacy + ' ' : '') + 'You review any WhatsApp message and press Send yourself.';
  syncPlanUi(); scrollEnd();
}
function appendEntry(e) {
  S.log.push(e); if (S.log.length > MAX_LOG) S.log.shift();
  log.querySelectorAll('.ac-chips').forEach(c => c.remove());
  if (e.type === 'user') { const m = h('div', 'ac-msg ac-guest ac-is-new'); m.append(h('p', 'ac-text', e.text)); log.append(m); }
  else log.append(renderAssistant(e, true, S.log.length === 1, true));
  scrollEnd(); save();
}
function showTyping() { hideTyping(); const t = h('div', 'ac-msg ac-assistant ac-typing'); t.setAttribute('aria-hidden', 'true'); t.append(h('span', 'ac-dot'), h('span', 'ac-dot'), h('span', 'ac-dot')); log.append(t); scrollEnd(); say('The concierge is replying.'); }
function hideTyping() { const t = log.querySelector('.ac-typing'); if (t) t.remove(); }
function showError(kind) {
  hideTyping(); log.querySelectorAll('.ac-error').forEach(e => e.remove());
  const msg = kind === 'timeout' ? 'That is taking longer than expected.' : kind === 'busy' ? 'There are a lot of questions at once. Please try again in a moment.' : 'I couldn’t reach the concierge just now.';
  const box = h('div', 'ac-msg ac-assistant ac-error'); box.setAttribute('role', 'alert');
  const mark = h('span', 'ac-erricon', '!'); mark.setAttribute('aria-hidden', 'true');
  box.append(mark, h('p', 'ac-text', msg));
  const row = h('div', 'ac-actions'); row.append(actionBtn('Try again', 'retry', true), actionBtn('Browse the experiences', 'browse'), actionBtn('Prepare my WhatsApp message', 'review'));
  box.append(row); log.append(box); scrollEnd(); setBusy(false);
}
function setBusy(b) { S.busy = b; btnSend.disabled = b || !input.value.trim(); form.classList.toggle('is-busy', b); log.setAttribute('aria-busy', String(b)); }

/* ── plan integration: only the page's existing planner changes the plan ── */
function syncPlanUi() {
  const n = planIds().length;
  planStrip.hidden = n === 0;
  if (n) { planStrip.replaceChildren(); const b = h('button', 'ac-planlink'); b.type = 'button'; b.dataset.act = 'plan'; b.append(h('span', 'ac-plan-count', 'Your plan · ' + n), h('span', 'ac-plan-go', 'Review →')); b.setAttribute('aria-label', 'Review my plan, ' + n + ' selected'); planStrip.append(b); }
  panel.querySelectorAll('.ac-planbtn').forEach(old => { const nb = planButton(old.dataset.id); old.replaceWith(nb); if (old === document.activeElement) nb.focus({ preventScroll: true }); });
}
function togglePlan(id, want) {
  if (!addable(id)) return false;
  const has = selected.has(id);
  if (want === 'add' && has) return false;
  if (want === 'remove' && !has) return false;
  window.toggleExp(id);
  return selected.has(id) !== has;
}
const wrapUpdate = window.updateSummary;
window.updateSummary = function () { const r = wrapUpdate.apply(this, arguments); syncPlanUi(); layout(); return r; };

function runActions(b) {
  const done = [];
  b.actions.forEach(a => {
    if (!a || !Array.isArray(a.ids)) return;
    if (a.type === 'add_to_plan') { const ok = a.ids.filter(id => togglePlan(id, 'add')).map(id => BY_ID[id].name); if (ok.length) done.push('Added to your plan: ' + ok.join(', ') + '.'); }
    if (a.type === 'remove_from_plan') { const ok = a.ids.filter(id => togglePlan(id, 'remove')).map(id => BY_ID[id].name); if (ok.length) done.push('Removed from your plan: ' + ok.join(', ') + '.'); }
  });
  return done;
}
function goReview(journeyId) {
  closePanel({ restoreFocus: false });
  const wait = reduceMq.matches ? 0 : 750;
  if (journeyId && JOURNEYS[journeyId] && typeof window.inquireJourney === 'function') window.inquireJourney(journeyId); else goTo('ch-builder');
  setTimeout(() => { if (typeof window.submitBuild === 'function') window.submitBuild(); }, wait + 100);
}
function goTo2(id) { closePanel({ restoreFocus: false }); goTo(id); }

/* ── conversation ── */
async function converse(action, attempt) {
  if (S.busy) return;
  setBusy(true); showTyping();
  const sending = S.history.slice(-MAX_HISTORY);
  S.retry = () => converse(action, (attempt || 0) + 1);
  try {
    const b = await callGateway(action, action === 'message' ? sending : [], attempt);
    hideTyping(); S.state = b.state && typeof b.state === 'object' ? b.state : S.state;
    if (typeof b.ai_engine === 'string') { S.engine = b.ai_engine; showEngine(); }
    if (action !== 'message' && isStr(b.privacy_notice, 300)) S.privacy = b.privacy_notice;
    const done = runActions(b);
    S.history.push({ role: 'assistant', text: b.reply.text }); S.history = S.history.slice(-MAX_HISTORY);
    appendEntry({ type: 'assistant', body: b, done });
    note.textContent = (S.privacy ? S.privacy + ' ' : '') + 'You review any WhatsApp message and press Send yourself.';
    say('Concierge: ' + b.reply.text + (done.length ? ' ' + done.join(' ') : '') + (b.cards.length ? ' ' + b.cards.length + ' suggestions shown.' : ''));
    S.retry = null; S.started = true; setBusy(false); save();
  } catch (e) {
    showError(e && e.kind ? e.kind : 'network');
  }
}
function send(text) {
  text = String(text || '').replace(/\s+/g, ' ').trim();
  if (!text || S.busy) return;
  if (text.length > MAX_CHARS) { say('That message is too long. Please keep it under ' + MAX_CHARS + ' characters.'); counter.hidden = false; counter.textContent = 'Too long'; return; }
  if (S.userTurns >= MAX_SESSION_TURNS) { appendEntry({ type: 'assistant', body: { ok: true, mode: 'rules', reply: { text: 'This conversation has gone on a while. You can start a new conversation, or review your plan and prepare a WhatsApp message.', notes: [] }, cards: [], actions: [{ type: 'open_whatsapp_review' }], suggested_replies: [] }, done: [] }); return; }
  S.userTurns++; S.history.push({ role: 'user', text }); S.history = S.history.slice(-MAX_HISTORY);
  appendEntry({ type: 'user', text });
  input.value = ''; autosize();
  converse('message');
}
function resetConversation() {
  if (S.busy) return;
  S.history = []; S.log = []; S.userTurns = 0; S.state = null; S.started = false; S.privacy = ''; S.engine = '';
  showEngine(); log.replaceChildren(); save();
  setBusy(false); converse('reset').then(() => { say('New conversation started. Your plan is unchanged.'); input.focus({ preventScroll: true }); });
}

/* ── open / close / focus ── */
function openPanel() {
  if (S.open) return;
  if (S.started && Date.now() - S.savedAt > EXPIRY_MS) { S.history = []; S.log = []; S.userTurns = 0; S.state = null; S.started = false; S.privacy = ''; S.engine = ''; try { sessionStorage.removeItem(KEY); } catch (e) { /* ignore */ } }
  S.open = true; S.returnFocus = document.activeElement && document.activeElement !== document.body ? document.activeElement : launcher;
  panel.hidden = false; panel.setAttribute('aria-modal', mobileMq.matches ? 'true' : 'false'); launcher.setAttribute('aria-expanded', 'true'); root.classList.add('is-open');
  lLabel.textContent = 'Close concierge'; launcher.setAttribute('aria-label', 'Close the concierge');
  layout();
  void panel.offsetWidth;                       // flush layout so the entrance transition runs
  panel.classList.add('is-open');
  if (!S.started) { renderAll(); converse('start'); } else renderAll();
  input.focus({ preventScroll: true });
}
function closePanel(opts) {
  if (!S.open) return;
  S.open = false; panel.classList.remove('is-open'); root.classList.remove('is-open'); launcher.setAttribute('aria-expanded', 'false');
  lLabel.textContent = 'Ask our concierge'; launcher.setAttribute('aria-label', 'Ask our concierge');
  const finish = () => { if (!S.open) panel.hidden = true; };
  if (reduceMq.matches) finish(); else setTimeout(finish, 220);
  if (!opts || opts.restoreFocus !== false) { (S.returnFocus && document.contains(S.returnFocus) ? S.returnFocus : launcher).focus({ preventScroll: true }); }
}

/* ── geometry: one launcher, always clear of the plan bar ── */
const bar = document.getElementById('ch-planbar'), builder = document.getElementById('ch-builder');
let awayFromBuilder = false;
function layout() {
  const w = window.innerWidth, vh = window.innerHeight;
  const barOn = !!bar && !bar.hidden && bar.classList.contains('is-on');
  const barTop = barOn ? bar.offsetHeight + (parseFloat(getComputedStyle(bar).bottom) || 0) : 0;      // px from the viewport bottom to the bar's top edge
  const base = w <= 768 ? 17.6 : 32;
  const lift = (w <= 1100 && barOn) ? barTop + 12 : base;
  root.style.setProperty('--ac-launch-b', Math.max(base, lift) + 'px');
  root.style.setProperty('--ac-panel-b', (w <= 768 ? Math.max(10, barOn ? barTop + 10 : 10) : Math.max(base, lift) + (launcher.offsetHeight || 64) + 14) + 'px');
  const vv = window.visualViewport; const kb = vv && w <= 768 ? Math.max(0, vh - vv.height - vv.offsetTop) : 0;
  root.style.setProperty('--ac-kb', kb + 'px');
  root.classList.toggle('is-away', w <= 768 && awayFromBuilder);
}
if (bar) new MutationObserver(layout).observe(bar, { attributes: true, attributeFilter: ['class', 'hidden', 'style'] });
if (builder && 'IntersectionObserver' in window) new IntersectionObserver(es => { awayFromBuilder = es[0].isIntersecting; layout(); }, { threshold: 0.1 }).observe(builder);
window.addEventListener('resize', layout);
if (window.visualViewport) window.visualViewport.addEventListener('resize', layout);

/* ── events (one set, attached once) ── */
launcher.addEventListener('click', () => (S.open ? closePanel() : openPanel()));
btnClose.addEventListener('click', () => closePanel());
btnReset.addEventListener('click', resetConversation);
document.addEventListener('keydown', e => { if (e.key === 'Escape' && S.open) { e.preventDefault(); closePanel(); } });
/* On small screens the panel is a full-width sheet, so keyboard focus stays inside it until it is closed. */
panel.addEventListener('keydown', e => {
  if (e.key !== 'Tab' || !mobileMq.matches) return;
  const f = Array.from(panel.querySelectorAll('button,textarea,[tabindex="0"],summary,a[href]')).filter(x => !x.disabled && x.offsetParent !== null);
  if (!f.length) return;
  const first = f[0], last = f[f.length - 1];
  if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
  else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
});
form.addEventListener('submit', e => { e.preventDefault(); send(input.value); });
function autosize() { input.style.height = 'auto'; input.style.height = Math.min(input.scrollHeight, 120) + 'px'; input.style.overflowY = input.scrollHeight > 120 ? 'auto' : 'hidden'; counter.hidden = input.value.length < 800; counter.textContent = (MAX_CHARS - input.value.length) + ' left'; btnSend.disabled = S.busy || !input.value.trim(); }
input.addEventListener('input', autosize);
input.addEventListener('keydown', e => { if (e.key === 'Enter' && !e.shiftKey && !e.isComposing) { e.preventDefault(); send(input.value); } });
log.addEventListener('click', e => {
  const chip = e.target.closest('.ac-chip'); if (chip) { chip.dataset.chip === 'Start over' ? resetConversation() : send(chip.dataset.chip); return; }
  const pb = e.target.closest('.ac-planbtn'); if (pb) { const id = pb.dataset.id; const was = selected.has(id); togglePlan(id, was ? 'remove' : 'add'); say(BY_ID[id].name + (was ? ' removed from' : ' added to') + ' your plan.'); syncPlanUi(); const nb = log.querySelector('.ac-planbtn[data-id="' + id + '"]'); if (nb) nb.focus({ preventScroll: true }); return; }
  const jb = e.target.closest('[data-journey]'); if (jb && jb.tagName === 'BUTTON') { closePanel({ restoreFocus: false }); window.inquireJourney(jb.dataset.journey); return; }
  const a = e.target.closest('[data-act]'); if (!a) return;
  const act = a.dataset.act;
  if (act === 'retry' && S.retry) { log.querySelectorAll('.ac-error').forEach(x => x.remove()); S.retry(); }
  else if (act === 'review') goReview(S.state && S.state.journey_id);
  else if (act === 'choose' || act === 'browse') goTo2('ch-at');
  else if (act === 'journeys') goTo2('ch-journeys');
});
planStrip.addEventListener('click', e => { if (e.target.closest('[data-act="plan"]')) goTo2('ch-builder'); });

restore(); showEngine();
document.body.appendChild(root);
setTimeout(() => root.classList.add('is-ready'), reduceMq.matches ? 0 : 600);
layout(); autosize();
})();

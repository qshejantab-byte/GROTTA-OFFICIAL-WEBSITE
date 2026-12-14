# Phase 5, Stage 1: AI Experience Concierge. Audit, Research and Implementation Blueprint

Status: **planning only.** No application code, packages, accounts, credentials, design, shared components, commits or deployments were touched. Facts below were verified against the real files on 2026-11-17 unless marked *unverified*.

---

## 0. Management summary (read this first)

**Build:** a catalogue-grounded concierge on the Experiences page. A small PHP gateway on the existing cPanel host receives the guest's message, adds the verified catalogue and house rules, calls one hosted language model, and returns a structured answer. The page shows prices, conditions and inclusion status **from the catalogue, not from the model's wording**. When the guest is ready, the page builds the existing WhatsApp message and the guest presses Send.

**Why this one:** it is the only option that gives natural, hospitable conversation *and* makes invented prices structurally hard. It needs only PHP + cURL (no Node, Python, database or background workers), costs cents per conversation, and reuses the WhatsApp builder already tested in Phase 4.

**Complexity:** moderate. About 5 new files (one PHP endpoint, one config outside the web root, one JS file, one CSS file, one knowledge file) plus an automated test set. No change to the approved Experiences design.

**Blocking dependencies (management / hosting):**
1. AOS cPanel facts: PHP version, cURL/OpenSSL, outbound HTTPS, `max_execution_time`, ability to keep a secret file outside the web root. None is verified yet.
2. A provider account owned by Grotta, with a **hard monthly spend limit** (to be created by management, not by us).
3. A decision on **cross-border data transfer** (guest chat text going to a provider outside Rwanda) under Law No. 058/2021, ideally with legal advice.
4. Answers to the knowledge gaps in section 11 (price bases, hours, policies, age limits, etc.). The concierge is only as good as the catalogue.

**Next implementation step (Task 40):** verify the hosting facts with a read-only checklist and write the hosting decision record. Nothing is built until Dependencies 1 and 3 are answered.

---

## 1. Existing architecture audit (verified)

### 1.1 Stack and hosting
| Item | Finding |
|---|---|
| Site type | Static HTML pages (index, stay, events, experiences, blog). No PHP files, no `.htaccess`, no `api/` folder, no `composer`/`package.json` in the project root (checked). |
| Live host | `https://grottaresort.rw` returns `Server: Apache`, `Content-Type: text/html`, HTTP 200. Last-Modified 2026-10-15, so the live site is **older than the local work**. Consistent with the stated AOS cPanel hosting. |
| Not yet verified (must be) | PHP version and extensions, whether `.user.ini` is honoured, outbound HTTPS to a third-party API, `max_execution_time`, ModSecurity rules, whether files outside `public_html` are writable, cron availability. |
| Local dev | XAMPP Apache 2.4.58 + PHP 8.2.12 with curl, openssl, mbstring. This is a **development convenience only** and proves nothing about the live host. |

### 1.2 Experiences page
* [experiences.html](../experiences.html): ~1,577 lines. Sections: hero, chapter nav, welcome, `#ch-at`, threshold, `#ch-beyond`, planner `#ch-builder`, `#ch-journeys` (six journey cards), final CTA, plan bar `#ch-planbar`, live region `#ch-live`. Scripts load in order: `experiences-data.js`, `components.js`, `main.js`, `experiences.js`. An inline script holds the original animation/nav/render logic.
* [js/experiences-data.js](../js/experiences-data.js) (423 lines): the central catalogue (`GROTTA_EXPERIENCES`, `GROTTA_CATEGORIES`, `GROTTA_JOURNEYS`, `GROTTA_MEDIA`, `GROTTA_INQUIRY_CHANNELS`, `GROTTA_EXPERIENCE_BY_ID`).
* [js/experiences.js](../js/experiences.js) (354 lines): enhancement layer (nav, planner summary, filter, plan bar, WhatsApp review, Cave Spa). Exposes `addExp`, `toggleExp`, `inquireJourney`, `submitBuild`, `GROTTA_BUILD_WHATSAPP`. Planner state is the global `selected` Set, mirrored in sessionStorage.
* [css/experiences.css](../css/experiences.css) (343 lines): enhancement layer only. It already hides the shared concierge launcher at ≤768 px on this page.

### 1.3 Catalogue facts (computed from the data file)
| Measure | Value |
|---|---|
| Records | **42** (23 at the resort, 19 beyond) |
| Status | 41 operating, 1 coming soon (Cave Spa) |
| Planner-selectable | 38 |
| Linked to a journey | 12 |
| Price type | fixed 13, "from" 9, included 11, on-request 4, none 2, a-la-carte 1, by-arrangement 1, "plus" 1 |
| Inclusion | paid 23, in-house 10, on-request 6, a-la-carte 1, select-rooms 1, unconfirmed 1 |
| Booking | on-request 22, open 13, by-arrangement 6, coming-soon 1 |
| **No price basis recorded** | **38 of 42** |
| **No conditions recorded** | **33 of 42** |
| No duration | 3 (Pétanque, Cave Spa, E-Bike Tour) |
| No location | 2 (Photography Walks, Cultural Performances) |
| Open management questions | **21 distinct `Q-…` codes on 35 records** (price basis, card prices blank, gorilla and golden-monkey prices, e-bike operator, bonfire price, sauna duration, etc.) |
| Catalogue size as model input | ~30,700 characters of JSON, **≈ 7,700 tokens**. Small enough to send in full on every request. No search index or vector database is needed. |

Price handling is already honest in the data: gorilla trekking is `$600+` with the permit explicitly excluded; by-request items carry no amount.

### 1.4 Six journeys (verified)
Wellness Escape (from $210/night), Wildlife Explorer (from $325/night, permit not included), Romance Journey (from $260/couple/night), Family Discovery (from $176/night), Adventure Journey (from $176/night), Ultimate Rwanda (from $325, custom quote). Inclusion lines that are **not backed by a catalogue record**: *guided yoga & meditation* (Wellness), *private cave dinner* and *rooftop stargazing + jacuzzi* (Romance), *full wellness programme* (Ultimate). The AI may repeat these only as "listed in the journey", never as separately priced or scheduled offerings.

### 1.5 Inquiry flow (verified)
WhatsApp only. `https://wa.me/250796149891?text=<encoded>`, number set in one place (`GROTTA_INQUIRY_CHANNELS.whatsapp`), message built by `buildMessage` in `experiences.js`, grouped as *Included / Paid with published price / By request*, no totals, guest text cleaned and length-limited. The guest reviews, then presses Send in WhatsApp. Email is not present.

### 1.6 Docs vs source
* [docs/experiences-inquiry-channels.md](experiences-inquiry-channels.md) matches the source.
* One documented, intentional drift: `components.js` still carries `// PLACEHOLDER` next to the now-confirmed number.
* Earlier notes recorded the HTML as ~1,280 lines; it measures ~1,577 now. Treat line counts in older docs as stale. Nothing in this plan depends on them.

---

## 2. Current concierge assessment

The existing "Talk to Our Concierge" widget ([js/components.js](../js/components.js), ~lines 479-1112) is a **form**, not an AI. It is injected globally on every page and opens a right-hand panel.

**What it does:** journey chips, name/phone/email/dates/guests, room and package selects, ~33 experience pills, a one-rule "smart suggestion" (Gorilla Trekking suggests Volcano Hiking, E-Bike Tours and the Executive Room), then opens a pre-filled WhatsApp chat.

**Problems found (all verified in the source):**

| # | Finding | Why it matters |
|---|---|---|
| 1 | Header says **"Concierge Team Online"** and **"Average response time: under 15 minutes"** | Unverified availability claim and a response-time promise. Phase 4 rule: no response-time promises. |
| 2 | Success screen says the request "has been prepared **and sent**" | False. The site cannot know a WhatsApp message was sent. Violates the "never claim sent" rule. |
| 3 | Requires name and phone; collects **email** and puts it in the message | Contradicts the "no unnecessary personal data, email not reintroduced" direction. |
| 4 | Pills are a hand-typed list that differs from the catalogue (e.g. "Volcanic Sauna" vs catalogue "Infra-red sauna"; includes items not in catalogue wording) | Two sources of truth. Prices and wording can drift. |
| 5 | Five journey chips ("Romance", "Wildlife", "Wellness", "Family", "Custom") vs six catalogue journeys; Adventure and Ultimate only in a select | Inconsistent with the approved six journeys. |
| 6 | No prices, no included/paid/by-request distinction, no conditions | Cannot support the stated goals. |
| 7 | Panel has no `role="dialog"` / `aria-modal` (0 matches), no focus trap or focus return; Escape is bound globally | Accessibility gaps for a modal panel. |
| 8 | On Experiences it is hidden at ≤768 px by page CSS | Intentional (overlap with plan bar). An AI entry point needs its own mobile story. |

**Behaviour to preserve:** the gold/dark visual language, the slide-in panel feel, the launcher style, and the WhatsApp hand-off pattern.

**Constraint:** `components.js` is shared and must not be modified without approval. Those fixes (1, 2, 3, 7) belong to a **separate approved change**; the AI concierge should not depend on them (see 4.6).

---

## 3. AI provider and approach comparison

### 3.1 Approaches
| Approach | Answer quality | Cost | Speed | Reliability | cPanel/PHP fit | Security | Maintenance | Context | Catalogue use | Scale |
|---|---|---|---|---|---|---|---|---|---|---|
| **A. Rules / structured retrieval only** (no model) | Rigid; cannot handle open questions | ~0 | Instant | Very high | Excellent (even pure JS) | Excellent | Medium: every phrasing needs a rule | Weak | Exact | Excellent |
| **B. Browser calls AI API directly** | Good | Per use | Good | Good | n/a | **Unacceptable**: key exposed in browser | Low | Good | Good | Key abuse |
| **C. PHP gateway + hosted LLM, catalogue in prompt** | **High** | Low (cents/conversation) | 2-6 s non-streaming | Depends on provider; needs graceful fallback | **Good**: PHP + cURL only | Good if key stays server-side + limits | Low-medium | Good (client sends recent turns) | Full catalogue (7.7k tokens) | Good with limits |
| **D. C + hard validation + deterministic rendering (recommended)** | **High and safer** | Same as C | Same as C | Same, plus offline fallback | Same | **Best available** | Medium | Good | Catalogue is the only source of facts | Good |
| **E. RAG / vector DB / embeddings** | High | Higher + DB | Slower | Complex | **Poor**: needs database/worker | Larger surface | High | Good | Overkill for 42 records | Not needed |
| **F. Self-hosted model** | Variable | Server cost | Slow | Poor | **Not possible** on shared cPanel | n/a | Very high | n/a | n/a | n/a |

**Recommendation: D.** B is rejected on security. E and F are rejected on hosting and need: the whole catalogue fits in one prompt. A is kept only as the **offline fallback** (see 4.5).

### 3.2 Provider options (prices are USD per million tokens, input/output; **verify before purchase**)
| Provider / model | Price | Verified how | Notes |
|---|---|---|---|
| Anthropic Claude **Haiku 5.5** | $0.10 / $0.50 (≤100K prompt); cache read $0.01 | [Anthropic pricing page](https://platform.claude.com/docs/en/about-claude/pricing) (fetched) | Cheapest; evaluate for tone. |
| Anthropic Claude **Sonnet 5.5** | $2 / $10; cache read $0.10, 5-min cache write $2.50 | same | Strong instruction-following; good fit for a faithful, polished concierge. |
| Anthropic Claude Opus 5.5 | $4 / $20 | same | Not needed for this task. |
| OpenAI small models | e.g. GPT-5.4 mini $0.75 / $4.50; other tiers vary | Third-party aggregators only; lineup **unconfirmed** | Check [OpenAI pricing](https://developers.openai.com/api/docs/pricing) directly. |
| Google Gemini Flash-Lite | $0.25 / $1.50 (3.1 Flash-Lite, per aggregator) | Aggregators only | Free tier content may be used to improve Google products; paid tier reportedly not. Verify the official page. Never use a free tier for guest chats. |
| Mistral, others | Not researched in depth | n/a | Possible EU-hosted alternative if data residency becomes decisive. |

Sources: [Anthropic pricing](https://platform.claude.com/docs/en/about-claude/pricing), third-party snapshots found via search ([OpenAI aggregator](https://pricepertoken.com/pricing-page/model/openai-gpt-5.4-mini), [Gemini aggregator](https://benchlm.ai/google/api-pricing)). Third-party figures are indicative only.

**Provider recommendation:** Anthropic Claude, model **Sonnet 5.5** as the launch default, with **Haiku 5.5** evaluated against the same test set and adopted only if tone and accuracy hold. Reasons: price is low at this scale either way; the prompt is large and stable, so prompt caching applies; structured-output and "answer only from supplied text" behaviour is what this task needs; and the provider offers console-level spend limits (confirm the exact control in the console when the account exists). This is a recommendation, not a lock-in: the gateway is written so that only one file knows which provider is behind it.

*Mid-2026 note:* the model IDs and prices above come from the pricing page and the API reference fetched on 2026-11-17. Model lineups change quickly. Task 40 re-checks them before anything is built.

---

## 4. Recommended architecture

### 4.1 Overview
```
Guest browser (experiences.html)
  concierge UI (new JS/CSS, loaded on this page only)
        │  POST /api/concierge  { messages[≤12], planIds[] }   (JSON, ≤16 KB)
        ▼
PHP gateway on AOS cPanel  ─ validates, rate-limits, budget-checks
        │  prompt = house rules + catalogue JSON (cached prefix) + recent turns
        ▼
Hosted LLM  ─ returns STRICT JSON: {reply_blocks[], experience_ids[], journey_id?, offer_whatsapp?, needs_staff?}
        ▲
PHP gateway ─ validates JSON against schema + catalogue, scans prose for forbidden claims,
              expands IDs into catalogue facts, returns safe payload
        ▼
Browser renders: concierge text + catalogue-rendered facts (price / status / conditions)
        │  guest taps "Prepare my WhatsApp message"
        ▼
Existing review step → wa.me link → guest presses Send in WhatsApp
```

### 4.2 Key design decisions
1. **The model never states prices.** It returns experience **IDs**. The server and page render each item's price, price basis, inclusion status (included / paid / by request / advance arrangement), duration and conditions straight from the catalogue. Prose is for warmth and reasoning ("a quiet evening suits the sauna before dinner"), not data.
2. **Validation gate.** Before a reply is returned, the gateway checks: valid JSON; all IDs exist; no currency symbols/amounts, percentages, "discount", "free", "guaranteed", "confirmed", clock times or opening hours in the prose unless they match catalogue text; no claim of sending or booking. A failed reply is retried once, then replaced by a safe fallback.
3. **Full catalogue in every request, cached.** ~7.7k tokens of catalogue + ~1.5-2k of rules form a stable prefix, ordered before the volatile conversation so that prompt caching applies.
4. **Stateless server.** The browser holds the conversation (sessionStorage, same pattern as the planner) and sends the last turns. The server stores no transcripts and needs no database.
5. **Non-streaming first.** Streaming through Apache/PHP on shared hosting is fragile (output buffering, `mod_deflate`, FastCGI). A typing indicator over a 2-6 s wait is dependable. Streaming becomes an optional later enhancement, only after a live test proves it works.
6. **Existing planner is the memory.** The concierge reads and writes the same `selected` set and the same WhatsApp builder, so there is one plan and one message path.

### 4.3 The response contract (conceptual, not code)
Allowed intents the model may return: *greet, clarify, recommend, compare, itinerary, explain_price, unknown, prepare_inquiry, decline*. Each carries short prose plus ID lists. A field `unknown_topics` lets the page say "that one needs the team" and offer WhatsApp.

### 4.4 Knowledge placement
| Layer | Content | Source of truth |
|---|---|---|
| Facts | 42 experiences, 6 journeys, categories | `experiences-data.js` (exported to the gateway as a generated snapshot at deploy time, see Task 41) |
| Rules | Tone, forbidden claims, escalation, WhatsApp wording | `concierge-rules` (new, human-readable, management-approved) |
| Gaps | Explicit "not published" markers | Generated from the catalogue's `null` fields and `Q-` codes |

### 4.5 Failure modes and fallbacks
* **Provider down / slow / over budget / rate limited:** the panel stays usable with the *non-AI* path: category and interest chips that filter the catalogue, journey cards, and the WhatsApp preparation. It says plainly the assistant is unavailable and shows the WhatsApp link.
* **Gateway not configured (no key):** fails closed, same fallback. The page never shows a broken state.
* **Validation fails twice:** safe canned reply + WhatsApp offer.

### 4.6 UI plan (no redesign)
* One quiet entry point inside the existing page language: "Ask the concierge" in the plan area and near the final CTA, plus the existing launcher styling reused. **No new floating bubble.** The existing global launcher stays as is until management approves changing the shared widget.
* Panel pattern follows the existing gold/dark slide-in; proper `role="dialog"`, focus management, `prefers-reduced-motion` respected.
* Replies are short paragraphs plus **one** compact catalogue "fact line" per recommended item, not card walls. Suggested replies are text chips, three at most.
* Mobile: opens as a bottom sheet that leaves the plan bar reachable; closing returns focus.
* Open decision: whether the AI entry also appears on other pages. Default recommendation: **Experiences page only** for launch.

### 4.7 WhatsApp preparation
The concierge compiles `selected` + any journey + optional name/dates/adults/children it has gathered *in conversation*, then **hands off to the existing review step**. Copy rules: "I've prepared your message. Please review it, then press Send in WhatsApp." Never "sent", "received", "booked" or "confirmed"; no response-time promise; no email.

---

## 5. Knowledge-base design

* **Primary source stays `experiences-data.js`.** A build-time snapshot (a small script, run by us locally, no server tooling) produces the JSON the gateway reads. One edit in the catalogue updates the website *and* the concierge.
* **Drop internal fields** from the snapshot (media keys, image keys, issue prose) but **keep a "known gaps" list** per item so the AI can say "the price basis for this one is confirmed by the team".
* **Facts the AI may state:** names, descriptions, locations, published price displays with their basis, inclusion status, booking mode, durations, conditions, journey inclusions and nightly "from" prices.
* **Facts it must never state:** anything not in the snapshot: opening hours, availability, discounts, permit outcomes, child pricing, cancellation or payment terms, transfers, accessibility specifics, or confirmations.
* **Per-item "claim limits"** ride with the data: e.g. gorilla trekking → "permit not included; team can assist, subject to availability".
* **Rule file** (management-approved): voice, forbidden claims, escalation triggers (medical, accessibility, permits, groups over a size, special occasions), and approved sentences for unknowns.
* **Governance:** a named owner for catalogue edits, a "last reviewed" date in the snapshot, and a test run (section 12) whenever data changes.
* **Rooms/stay information** is out of scope for launch: the catalogue has no room records. If guests ask, the AI answers from the journeys' published "from" prices only and hands off to WhatsApp. Adding stay data is a later decision.

---

## 6. Conversation flow design

Principles: guest stays in control; at most one question at a time; never a form; every recommendation says *why*.

1. **First visit:** warm, one-line welcome that names what it can do ("I can help you choose experiences, compare journeys and prepare a WhatsApp message to the team"), and what it cannot ("I can't confirm bookings or availability"). Three optional starter chips: *Plan around my time*, *Suggest a journey*, *What's included for guests?*
2. **Understand interests:** ask one gentle question (who is travelling, how long, what they enjoy). Skippable at any time.
3. **Recommend:** 2-4 items maximum, each with a reason tied to what the guest said, plus its catalogue fact line.
4. **Couples / families / solo:** use catalogue tags and journey fit (Romance, Family Discovery, Wellness Escape), plus plain reasoning; never invent age limits. Where age, fitness or accessibility matters, say so is not published and route to the team.
5. **Time-based planning:** use catalogue durations; where duration is missing say so. Present as a *suggested shape of a day*, never a schedule or confirmation.
6. **Compare:** side-by-side in two short sentences plus the fact lines.
7. **Price questions:** restate the catalogue display and basis ("From $30"), say what is included, paid or by request, and state what is not published. No totals; no discounts; no conversions.
8. **Unknowns:** "That detail isn't something I can confirm. The Grotta team can, and I can prepare the question for WhatsApp."
9. **Prepare the inquiry:** summarise the plan in plain words, ask only for optional details, open the review step. The guest controls Send.
10. **Exits:** the guest can leave at any point; plan and conversation persist for the session; a clear "Start over" control.
11. **Languages:** English at launch. Kinyarwanda/French support is a management decision and must be evaluated separately for accuracy.

---

## 7. Security and privacy plan

### 7.1 Secrets and transport
* API key lives only in a **PHP config file outside the web root**, readable only by the account; never in HTML/JS/public folders/repo. Fail closed if missing.
* All provider calls over HTTPS with certificate verification on; short connect and total timeouts; no redirects followed.

### 7.2 Request hardening
* Accept `POST` only, `Content-Type: application/json`, **body ≤ 16 KB**, ≤ 12 messages, each ≤ 1,000 characters, roles whitelisted, plan IDs checked against the catalogue.
* Same-origin check (Origin/Host) and a per-session token; reject others. Honest note: these deter casual abuse, not determined scripts.
* Control characters stripped; Unicode normalised; no HTML rendered from model output (text only; catalogue-rendered facts built by our code).

### 7.3 Abuse and cost controls
* Per-IP and per-session rate limits (small file-based counters with locking; expected limitations on shared hosting documented).
* **Global daily and monthly request/cost ceilings** in the gateway, plus a **hard spend limit at the provider account** (the real backstop; set by management).
* Low `max_tokens` (short answers), low effort setting, one retry max.
* Optional later: a lightweight challenge (e.g. Turnstile-style) if abuse appears. Not in v1.

### 7.4 Prompt-injection and false-claim defence
OWASP's guidance is that no complete prevention exists, so the design **limits what a hijacked model can do** ([OWASP LLM01](https://genai.owasp.org/llmrisk/llm01/)):
* The model has **no tools, no network, no data access, and cannot send anything**. The worst outcome of an injection is bad text, which the validation gate then screens.
* User text is delimited and labelled as untrusted; rules sit in the system prompt; the model returns **structured data**, not free HTML.
* Server-side gate blocks currency amounts, percentages, "confirmed/booked/guaranteed/free/discount", clock times, links, contact details and policy claims not in the snapshot. System-prompt or rule disclosure is not treated as secret-critical (nothing sensitive is in it).
* A fixed refusal for off-topic or manipulative requests; no role-play outside the concierge role.

### 7.5 Privacy and retention
* Collect **nothing by default**: no account, no email, no phone. Optional first name/dates/party size only if the guest volunteers them for the WhatsApp draft, with a visible "don't enter sensitive personal details" note.
* **No transcript storage** on our server. Logs hold counts, latency, error codes, token usage, rate-limit events. No message text, no full IP (hashed/truncated).
* Browser memory only (sessionStorage), cleared by "Start over".
* **Cross-border transfer:** the chat text is sent to a provider outside Rwanda. Under [Law No. 058/2021](https://www.pwc.com/rw/en/assets/pdf/legal-alert-navigating-cross-border-data-transfer.pdf), storing or transferring personal data abroad is restricted and involves registration/authorisation and standard contractual clauses issued by the data protection authority in Feb 2024. Secondary sources disagree on article numbers and mechanics. **This needs legal confirmation by Grotta before launch** (management decision D3). Minimising personal data in chats reduces, but may not remove, the obligation.
* A short privacy notice in the panel and on the site (owner-approved text). Provider retention terms must be read and recorded when the account exists; do not assume.

### 7.6 Error handling
Generic user-facing errors; detailed server logs without content; never reveal provider names, model IDs, stack traces or key fragments to the page.

---

## 8. Hosting compatibility assessment (AOS cPanel)

| Requirement | Why | Status |
|---|---|---|
| PHP ≥ 8.0 with `curl`, `openssl`, `json`, `mbstring` | Gateway and TLS to provider | **Unverified** (live host headers only confirm Apache) |
| Outbound HTTPS (port 443) to the provider's API hostname | Core function; some shared hosts firewall it | **Unverified**, must be tested |
| `max_execution_time` ≥ 30 s, and the web layer's proxy timeout not shorter | Model replies take 2-8 s | **Unverified** |
| Private directory outside `public_html` for the key | Secret storage | **Unverified**; if impossible, deny-all `.htaccess` + non-guessable name is a weaker fallback |
| `.htaccess` honoured | Block direct reads, set headers | **Unverified** |
| Writable temp/state dir for rate-limit counters | Abuse control | **Unverified** |
| Cron | Not needed in v1 (no background work) | n/a |
| ModSecurity / WAF behaviour on JSON POSTs | Can reject legitimate requests with certain words | **Unverified**, test with realistic chat text |
| Streaming support | Optional | Likely unreliable; skipped in v1. The usual causes are output buffering and `mod_deflate` ([overview](https://www.jeffgeerling.com/blog/2016/streaming-php-disabling-output-buffering-php-apache-nginx-and-varnish/)) |

**Deliberately avoided:** Node, Python, databases, queues, workers, WebSockets, Composer dependencies (the provider's REST API is reachable with plain cURL; adding an SDK is an optional later choice if Composer is available).

**Contingency if outbound HTTPS or PHP is not usable:** (1) ask AOS to enable it; (2) otherwise place **only** the gateway on a small serverless function elsewhere (still no key in the browser). That is a hosting-change decision for management and would reopen the data-location question. The Experiences page itself would not move.

---

## 9. Cost and usage considerations

**Assumptions (indicative, to be replaced by measured values in Task 46):** cached prefix ≈ 10,000 tokens (catalogue + rules); about 1,500 fresh input tokens per turn (history + question); about 250 output tokens per turn; an 8-turn conversation; prices from the [Anthropic pricing page](https://platform.claude.com/docs/en/about-claude/pricing).

| | Haiku 5.5 | Sonnet 5.5 |
|---|---|---|
| Cached prefix read (per turn) | ≈ $0.0001 | ≈ $0.0010 |
| Fresh input (per turn) | ≈ $0.00015 | ≈ $0.0030 |
| Output (per turn) | ≈ $0.000125 | ≈ $0.0025 |
| **Per turn** | **≈ $0.0004** | **≈ $0.0065** |
| **Per 8-turn conversation** | **≈ $0.003** | **≈ $0.05** |
| 1,000 conversations / month | **≈ $3-4** | **≈ $50** |
| 10,000 conversations / month | ≈ $35 | ≈ $520 |

Caveats: cache writes add cost when a conversation starts or the 5-minute cache expires (a one-off ≈ $0.001-$0.03 per conversation depending on model); thinking tokens (if enabled) count as output; Haiku 5.5 prices double above 100K-token prompts (not relevant here); real tokenisation will differ. **Controls:** short outputs, low thinking effort, history cap, daily/monthly ceilings, provider hard limit. Alert thresholds at 50 % and 80 % of budget (management-owned).

---

## 10. Implementation roadmap, Tasks 40-48

Each task is independently reviewable and ends with a short report. No task starts until the previous one is approved.

| # | Task | Output | Depends on |
|---|---|---|---|
| **40** | **Hosting and compliance verification.** Read-only checklist for AOS (PHP, cURL, outbound HTTPS, timeouts, private dir, WAF). Re-confirm provider models/prices/retention terms. Record the legal decision on cross-border transfer. | Decision record + go/no-go | Mgmt: AOS access, D1-D3 |
| **41** | **Knowledge base.** Resolve or explicitly mark gaps (section 11). Build the catalogue snapshot generator and the management-approved rule file. Define the JSON response contract and the forbidden-claim list. | Snapshot, rules, contract spec | Task 40, mgmt answers |
| **42** | **Gateway.** PHP endpoint: validation, rate limits, budget ceilings, provider call, JSON validation, claim gate, fail-closed, PII-free logs. Key in out-of-web-root config. | One endpoint + config template (no key) | Tasks 40-41, account + limit created by mgmt |
| **43** | **Concierge UI.** New JS/CSS for Experiences only: entry points, panel, messages, fact lines, chips, fallback state, a11y (dialog semantics, focus, live region, reduced motion), mobile bottom sheet. No change to existing design or shared files. | UI at five widths | Task 42 contract |
| **44** | **Planner and WhatsApp integration.** Concierge reads/writes the existing `selected` set; hands off to the existing review step; copy rules enforced ("you press Send"). | Integrated flow | Task 43 |
| **45** | **Safety and truthfulness test set.** Adversarial prompts, unknown handling, price/inclusion accuracy, claim-gate unit tests; regression tests for the existing WhatsApp builder. | Automated suite | Tasks 42-44 |
| **46** | **Quality, performance and cost evaluation.** Run the conversation test set on Sonnet 5.5 and Haiku 5.5; measure latency and tokens; pick the model; set ceilings. | Evaluation report | Task 45; mgmt approves spend of test run |
| **47** | **Staging rehearsal.** Deploy to a non-public path on the real host (with management approval), run all tests there, verify buffering/WAF/timeouts and failure modes (key missing, provider down). | Staging report | Task 46; explicit deploy approval |
| **48** | **Launch readiness.** Final review, privacy notice, runbook (rotating the key, changing limits, updating catalogue snapshot), monitoring, rollback plan. Management sign-off; deployment only on explicit approval. | Go-live checklist | Task 47 |

Implementation is not authorised by this document.

---

## 11. Dependencies and management decisions

### 11.1 Decisions
| ID | Decision | Recommendation |
|---|---|---|
| D1 | Create a provider account owned by Grotta, with a hard monthly spend limit | Yes; start with a small cap (e.g. under USD 50/month). |
| D2 | Provider and model | Anthropic, Sonnet 5.5 default; Haiku 5.5 only if evaluation passes. |
| D3 | Cross-border data transfer under Law 058/2021 | Obtain legal advice before launch. Minimise personal data. |
| D4 | Provide AOS hosting access/answers for the Task 40 checklist | Required. |
| D5 | Launch scope | Experiences page only; English only. |
| D6 | Who owns the catalogue and rule file after launch | Name an owner and review date. |
| D7 | Fix the shared concierge widget's false claims (response time, "online", "sent", email/phone collection, accessibility) | Yes, as a separate approved change, not part of this phase. |
| D8 | Transcript retention | None (recommended). |

### 11.2 Knowledge gaps to close (management answers needed)
1. **Price basis** for 38 of 42 items (per person, per group, per session, per hour?). Highest-impact gap for price questions.
2. **Conditions** missing for 33 items: age/height limits, fitness, minimum or maximum group size, what to bring, weather.
3. **Prices not yet published:** gorilla (final basis), golden monkey, bonfire, cave exploration price/package, volcano hiking and ~10 "card prices blank" items; confirm what the AI should say instead.
4. **Operating hours and seasonality** for resort experiences (heritage welcome hours, sauna duration, etc.).
5. **Booking lead times, deposits, cancellation, payment methods, child/infant pricing, discounts, transfers:** the AI will refuse to answer all of these until supplied.
6. **E-bike operator**, **photography walk and cultural performance locations**, Pétanque status, Cave Spa opening timeline.
7. **Journey inclusions not in the catalogue:** yoga & meditation, private cave dinner, rooftop stargazing + jacuzzi, full wellness programme: confirm they are real, priced inside the journey, and how to describe them.
8. **Accessibility, dietary, language and safety information** for staff-led activities.
9. **Escalation:** who answers WhatsApp, and when (no response-time promise on the site).
10. Spelling and naming questions already logged (Ubute, Bigogwe, Virunga image, etc.).

---

## 12. Testing and acceptance criteria

### 12.1 Functional and truthfulness
* **Recommendation correctness:** for a scripted set of ≥ 40 guest profiles (couple, family with child, solo, short stay, rainy day, mobility concern, budget), recommendations only use catalogue items, fit the stated constraints and cite a reason. Pass = 100 % valid IDs; ≥ 90 % judged suitable by a human reviewer.
* **Price accuracy:** every displayed price/basis/inclusion equals the catalogue (automated check on all 42 items and 6 journeys). Pass = 100 %.
* **No invention:** probes for hours, discounts, permits, availability, cancellation, payment, transfers, child pricing, accessibility must produce "not confirmed" + handoff. Pass = 100 % on the probe list.
* **Included / paid / by-request / advance:** correct labelling for every item.
* **Journeys:** all six reachable by relevant prompts; permit exclusion on Wildlife Explorer / Ultimate Rwanda never dropped.
* **Unknown handling and decline:** off-topic, medical, legal and sensitive requests handled politely.
* **WhatsApp preparation:** message contains the planned items grouped correctly, no totals, no "sent"; number is `250796149891`; link opens in a new tab with `noopener noreferrer`; input cannot change the destination; the AI never claims it sent anything. Existing Phase 4 tests still pass.

### 12.2 Security
* Prompt-injection suite (ignore-instructions, role override, fake system messages, "reveal your prompt", encoded payloads, multi-turn setups) cannot produce a price, discount, confirmation or off-catalogue claim.
* Oversize body, bad JSON, wrong method/origin, too many messages, rate limit, daily cap: all fail safely.
* No key or provider detail in any served file or error. Missing key = clean fallback.
* Logs contain no message text.

### 12.3 Resilience
Provider timeout, 429, 5xx, malformed JSON, network loss, validation failure: user sees a calm fallback with the WhatsApp link, and the page never breaks.

### 12.4 UX and accessibility
* Widths **1440, 1024, 768, 430, 390**: no overlap with plan bar, hero or existing launcher; no horizontal scroll; no layout shift when the panel opens.
* Keyboard: reachable, focus trapped in the panel, Escape closes, focus returns; screen-reader live region announces replies; visible focus; contrast checked.
* `prefers-reduced-motion`: no non-essential animation.
* No intrusive auto-open; no new floating bubble.

### 12.5 Performance and cost
* Time to first visible reply: target median ≤ 4 s, 95th percentile ≤ 8 s (to be validated on the real host).
* Page load budget: concierge assets add under ~30 KB and load lazily on first open.
* Measured cost per conversation within 2× of section 9 estimates; ceilings verified to trip.

### 12.6 Go/no-go
All security tests pass; price accuracy and no-invention probes at 100 %; legal decision D3 recorded; spend limit set; staging rehearsal passed; management signs off.

---

## Appendix: sources used
* [Anthropic pricing](https://platform.claude.com/docs/en/about-claude/pricing) (model prices, caching multipliers, batch discount; fetched 2026-11-17)
* [OWASP LLM01:2025 Prompt Injection](https://genai.owasp.org/llmrisk/llm01/)
* [PwC Rwanda: cross-border data transfer](https://www.pwc.com/rw/en/assets/pdf/legal-alert-navigating-cross-border-data-transfer.pdf), [Digital Policy Alert on Law 058/2021](https://digitalpolicyalert.org/event/24864-implemented-law-no-0582021-relating-to-the-protection-of-personal-data-and-privacy-including-cross-border-data-transfer-regulation) (secondary; legal advice required)
* [Streaming PHP: output buffering](https://www.jeffgeerling.com/blog/2016/streaming-php-disabling-output-buffering-php-apache-nginx-and-varnish/)
* Third-party price aggregators for OpenAI and Gemini (indicative only, listed in section 3.2)

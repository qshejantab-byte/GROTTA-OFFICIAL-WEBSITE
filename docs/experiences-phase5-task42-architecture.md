# Phase 5, Task 42: AI Gateway and Conversation Architecture

Date: 2026-11-19. **Status: local foundation built and tested with a mock provider. Nothing is deployed, nothing is connected to a provider, nothing is integrated into the Experiences page.** All content is DRAFT; no knowledge-base text is management-approved ([Task 41.1](experiences-phase5-task41-1-reconciliation.md)). Nothing here claims legal compliance.

**Result:** 47 tests, 721 assertions, 0 failures (`php concierge/tests/run.php`), also passing with PHP started without mbstring, cURL or OpenSSL. Verified on local XAMPP PHP 8.2.12 only; **not** verified on the AOS host.

---

## 1. Final proposed architecture

```
Browser (Experiences page, Task 43)            Shared PHP hosting (AOS cPanel)
┌──────────────────────────────┐   POST JSON   ┌─────────────────────────────────────────────────────────────┐
│ Concierge UI                 │ ────────────► │ public_html/api/concierge.php   (thin entry, no logic)      │
│  - conversation + state in   │  same origin  │   └─ EntryPoint: method, HTTPS, content type, Origin, size  │
│    sessionStorage            │               │        └─ Gateway (conversation engine)                     │
│  - plan = existing planner   │ ◄──────────── │             ├─ RequestValidator   (shape, limits)          │
│  - renders cards from the    │  JSON reply   │             ├─ RateLimiter + Budget (file counters)         │
│    server's rendered facts   │               │             ├─ KnowledgeBase      (L1-L5, hash check)       │
│  - WhatsApp via the existing │               │             ├─ InputGuard         (injection, booking asks, │
│    builder + review step     │               │             │                      register topics)         │
└──────────────────────────────┘               │             ├─ PromptBuilder → ProviderInterface           │
                                               │             │        └─ MockProvider (now) / live (Task 44) │
                                               │             ├─ ResponseValidator  (schema + claim gate +    │
                                               │             │                      grounding)               │
                                               │             ├─ FactRenderer       (all commercial wording)  │
                                               │             └─ Logger             (content-free)            │
                                               │  private folder above public_html: src/, kb/, config/, var/ │
                                               └─────────────────────────────────────────────────────────────┘
```

Principles: **the model suggests, the application decides and renders.** Prices, price bases, inclusion status, durations, conditions, journey price lines and permit notes come from the catalogue through `FactRenderer`. The model only chooses which catalogue ids to talk about and writes a short, number-free sentence or two.

Nothing assumed: no Node, Python, Composer, database, queue or background process. Required at runtime: PHP 8.1+ core features only (`json`, `hash`, `pcre` with UTF-8, `flock`). mbstring is optional (a fallback exists). cURL and OpenSSL are needed **only** by the future live adapter (Task 44).

---

## 2. Component responsibilities

| Component (file in `concierge/src/`) | Responsibility |
|---|---|
| `EntryPoint.php` | HTTP rules: POST only, HTTPS-only (configurable for local tests), `application/json`, same-origin `Origin` check, body-size cap, safe JSON decode, security headers (`no-store`, `nosniff`, `no-referrer`), salted-hash visitor key, wires the engine. Pure function of `(config, server vars, body)` so it is testable without a web server |
| `public/concierge.php` | Thin wiring of PHP globals; reads at most `max_body_bytes + 1` bytes |
| `Gateway.php` | The conversation engine and the only place stages and fallbacks are decided |
| `RequestValidator.php` | Strict request shape, UTF-8, per-message and total length, message count, role whitelist |
| `ConversationState.php` | Untrusted client state: re-validated field by field; invalid values dropped, never trusted |
| `KnowledgeBase.php` | Loads and validates L1 to L5; fails closed; stale-hash check; the model's compact view; ID lookups; aliases |
| `FactRenderer.php` | Deterministic wording of every commercial fact; unknown id throws |
| `InputGuard.php` | Deterministic checks before any model call: prompt-injection patterns, booking-confirmation requests, register topic triggers |
| `PromptBuilder.php` | Provider-neutral request: rules, approved context, wrapped untrusted messages, schema |
| `ResponseSchema.php` | The structured reply contract (portable JSON-schema subset) |
| `ResponseValidator.php` | Schema, id validation, claim gate, grounding (numbers and names) |
| `Provider/*` | `ProviderInterface`, request/response objects, `MockProvider`, `ProviderFactory` |
| `RateLimiter.php`, `Budget.php` | File-based per-visitor limits; daily request and token caps |
| `Logger.php` | Content-free, allow-listed, size-capped log |
| `Config.php` | Settings; missing config means "not configured" (fail closed); mock refused in production |

---

## 3. Request and response flow

**Request** (`POST /api/concierge.php`, JSON, at most 16 KB):
```
{ "v":1, "action":"start|message|reset",
  "messages":[{"role":"user|assistant","text":"..."}],      // at most 12, each at most 1000 chars, total at most 6000
  "state":{ stage, interests[], adults, children, time, plan_ids[], journey_id, turns },
  "plan_ids":["..."] }                                       // from the existing planner
```

**Server steps for `action: message`:**
1. HTTP checks → reject by code (405, 403, 415, 413, 400).
2. Shape and size validation (`RequestValidator`) → 4xx by code.
3. Load the knowledge base; fail closed to a calm fallback if missing, invalid or stale.
4. Rate limit (per visitor key) → 429 with `Retry-After`.
5. Re-validate client state; take the plan from `plan_ids` (only planner-addable catalogue ids).
6. Turn limit → "start over or prepare a WhatsApp message".
7. **Injection patterns** → rule reply, **no model call**.
8. **Booking-confirmation requests** → rule reply ("I can't confirm bookings…"), **no model call**.
9. Detect register topics (hours, payment, cancellation, …) from the guest's text.
10. Daily budget reservation (fail closed if the counter is unavailable).
11. Provider call (timeout and transport errors → calm fallback, no retry).
12. Decode and **validate** the reply; on failure **one** retry with a corrective instruction, then a safe reply.
13. **Compose:** render cards and journey from the catalogue; attach safe-topic notes; fixed wording for the WhatsApp hand-off; merge state codes; compute the stage; offer (never make) plan additions.

**Response (always JSON):**
```
{ ok, mode: "ai|rules|fallback", reason, stage,
  reply:{ text, notes[] },                       // text: validated model prose, or fixed wording; notes: approved safe replies
  cards:[{ id, name, scope, category, summary,
           facts:[{label,text,status}], caveat, can_add_to_plan }],   // 100% catalogue-rendered
  journey:{ id, name, nights, price_line, permit_note, lines[{text,flag,note}], footnote } | null,
  common_notes[], suggested_replies[],
  actions:[ {type:"offer_add_to_plan", ids[]} | {type:"open_whatsapp_review", plan_ids[], journey_id} | {type:"choose_experiences_first"} ],
  state:{...}, kb_version, browse?:{categories[],journeys[]}, privacy_notice? }
```
Errors: `{ok:false, error:"<code>"}` with 4xx. The response **never** contains a link, phone number, WhatsApp destination or provider detail.

---

## 4. Conversation state design

Stages: **Discover → Understand → Recommend → Plan → Review → WhatsApp.**

| Stage | Entered when | Behaviour |
|---|---|---|
| Discover | `start` or `reset` | Fixed greeting; says what it can and cannot do; three optional chips; privacy notice |
| Understand | The guest has spoken but nothing concrete is known | At most one simple question, skippable |
| Recommend | The reply names catalogue items or a journey | Two to four cards, each with a reason |
| Plan | Recommendations exist **and** the guest's planner has items or a journey | Offers to add; never adds |
| Review | The guest wants to prepare a message and has a plan | Fixed hand-off wording; action `open_whatsapp_review` |
| WhatsApp | Set by the **page** when the guest opens the existing review link | The server cannot know; "sent" is never claimed |

* State lives in the browser (sessionStorage) and is re-sent each time. It holds **codes and ids only**: stage, interest codes from an allow-list, party-size integers, a time-band code, plan ids, journey id, a turn count. **No free text, no names, no personal data.** The server stores nothing.
* The guest can change their mind (state is simply replaced), start over (`reset`: clears the conversation, **keeps the planner**), or skip any question.
* The model may propose interests, party size and time band; they are validated against allow-lists and bounded. The model can never change the plan: it can only **offer** additions, which the guest accepts in the page, using the existing planner.
* No second planner exists: `plan_ids` come from the page's `selected` set; recommendations are catalogue ids; additions go through the existing `addExp`.

---

## 5. Provider adapter design

`ProviderInterface` has two methods: `name()` and `complete(ProviderRequest): ProviderResponse`. A `ProviderRequest` carries only `system`, `context` (approved catalogue view), `messages` (wrapped, sanitised), `state` (codes), `schema`, `maxOutputTokens`, `timeoutSeconds`, `isRetry`. A `ProviderResponse` is raw text plus token counts. Adapter rules (in the interface docblock): timeouts throw `ProviderTimeoutException`; other failures throw `ProviderException` with **no body or secret in the message**; no IP, device data, WhatsApp number or links are ever received; no message content is logged; the adapter is **never trusted**: its text is validated like any other.

Replacing a provider = one new class plus one line in `ProviderFactory`. A test proves an arbitrary anonymous class implementing the interface runs the whole engine unchanged. `ProviderFactory` refuses `mock` in production and does not yet know any live provider.

The schema (`ResponseSchema`) is the portable subset of JSON Schema: no length or numeric constraints (those are enforced by the validator), `additionalProperties:false`, nullable via `anyOf`. This matches what the provider documents I read support (below).

### Provider comparison (official documentation, read 2026-11-19; **no provider is approved**)

| | Anthropic (Claude) | OpenAI | Google (Gemini) |
|---|---|---|---|
| Cheap tier, per million tokens in/out | **Haiku 5.5** $0.10 / $0.50 (prompts up to 100K); **Sonnet 5.5** $2 / $10 | **gpt-5-nano** $0.05 / $0.40; **gpt-6-luna** $0.10 / $0.50 | **gemini-3.5-flash-lite** $0.30 / $2.50; **3.1-flash-lite** $0.25 / $1.50 |
| Cached input | Haiku 5.5 $0.01; Sonnet 5.5 $0.10 (cache write $0.125 / $2.50) | gpt-5-nano $0.005; gpt-6-luna $0.01 | $0.03 (3.5 Flash-Lite) plus $1.00 per million tokens per hour storage |
| Structured JSON output | `output_config.format` with `json_schema`; supported on Haiku 5.5 and Sonnet 5.5; **extra latency the first time a schema is used** (compiled, then cached 24 h); no recursive schemas, no `minLength`/`maximum` | **Not verified in this task** (the pricing page I fetched does not cover it) | **Not verified in this task** |
| Data retention / training | Docs: prompts and outputs "not retained by default" except Covered Models (Fable and Mythos families), which need 30-day retention; "retained data is never used for model training without your express permission"; ordinary retention policy article **not read** | Abuse-monitoring logs "retained for up to 30 days" by default; API data "not used to train or improve OpenAI models" by default; Zero Data Retention is approval-based | Free tier: content **used to improve products**; paid tier: not (pricing table) |
| Regional processing | **Unconfirmed**; not covered in the pages read | "Regional options exist" (separate guide, not read) | **Unconfirmed** |
| Spend controls | Per-workspace monthly spend limits and alerts (Console); one search result disputed per-workspace rate limits, so verify | **Not verified** | **Not verified** |
| Notes | Fable and Mythos models require 30-day retention (not relevant to Haiku/Sonnet 5.5 as documented) | Lineup varies by source; third-party sites disagree, use the official page | 2.5 models are deprecated and re-routed on 2026-12-01; **never use the free tier for guest chat** |

Sources: [Anthropic pricing](https://platform.claude.com/docs/en/about-claude/pricing), [Anthropic structured outputs](https://platform.claude.com/docs/en/build-with-claude/structured-outputs), [Anthropic data retention](https://platform.claude.com/docs/en/manage-claude/api-and-data-retention), [OpenAI pricing](https://developers.openai.com/api/docs/pricing), [OpenAI your data](https://developers.openai.com/api/docs/guides/your-data), [Google AI Studio pricing](https://aistudio.google.com/docs/pricing).

**What this does and does not conclude.** All three are technically callable from PHP with cURL. Price differences at this volume are cents, so the choice should rest on measured answer quality and tone, **data terms and where processing happens** (the legal question from Task 40), reliability, and spend controls. I do **not** recommend locking one in: the adapter makes that a later, evidence-based decision (Task 46 runs the same conversation set against two or three candidates). If a recommendation is needed today for planning only: evaluate **Claude Haiku 5.5 and Sonnet 5.5** first, plus one OpenAI small model, because their retention and training terms are the clearest in the documentation I could read.

---

## 6. Security and privacy controls (implemented and tested)

| Control | Implementation | Test |
|---|---|---|
| Credentials server-side only | No credential exists in the repository; the sample config has none; the live key goes into the **private** config in Task 44. A test scans shipped files for credential-like text | `No secrets…` |
| HTTPS only | `EntryPoint` refuses non-HTTPS unless the (local-only) flag is off | `HTTP layer` |
| Strict validation and limits | Method, content type, Origin, body 16 KB, 12 messages, 1000 chars each, 6000 total, UTF-8, roles, plan ids | `Oversized…`, `Malformed…` |
| Turn limit | 10 user turns, then a calm stop | `Excessive conversation turns` |
| Rate limiting | Per visitor per minute and per hour; **429 + Retry-After**; different visitors independent | `Rate limiting` |
| Cost limits | Daily request cap and token cap; counter unavailable means no model call; `max_output_tokens` 400; at most 2 provider calls per guest message | `Cost control` |
| Provider timeouts | Configured per request; timeout or error means a fallback, no retry | `Provider timeout…` |
| Untrusted input | Injection patterns blocked **before** any model call; guest and history text wrapped in tags with angle brackets stripped; rules tell the model to treat both as data | `Prompt-injection…`, `Prompt building…` |
| Output validation | Schema, ids, claim gate, grounding; failures give one retry, then a safe reply | many |
| No model-generated links, numbers, WhatsApp destinations | Claim gate blocks them; the response never includes any; the page builds the link | `Model-generated links…`, `WhatsApp hand-off` |
| No transcript storage | The server stores no messages. The only files written are rate and budget counters and a content-free log | `Logs contain codes…` |
| No guest content in logs | Allow-listed keys, values must match a short code pattern | `Logs contain codes…` |
| No identity to the provider | IP and headers are used only for a salted hash; never put in a `ProviderRequest`; test serialises every provider call and searches for the IP and user agent | `The IP address never reaches…` |
| No sensitive questions | System rules forbid asking for medical, family, payment, ID or contact details; the greeting carries a privacy notice | rules + `Start` |
| Stale or broken knowledge base | Hash check against the catalogue file; any invalid file fails closed | `KB:` tests |

**Honest limits.** The Origin check and per-IP limits deter casual misuse, not a determined script. File counters can race under heavy parallel load; behind a proxy `REMOTE_ADDR` may be the proxy (all guests would share one limit; to check on AOS). The claim gate is **deliberately strict**: it will reject some legitimate model phrasing (for example the word "available"), which becomes a fallback rather than a risk; the rejection rate must be measured with a real model (Task 46). These controls reduce risk; they do **not** make the system legally compliant. The Rwanda data-protection and cross-border questions in [Task 40](experiences-phase5-task40-verification.md) remain open and need a qualified Rwandan professional.

---

## 7. Knowledge-base integration

Files in `concierge/kb/` (copied logic from Task 41):

| File | Source | Used for |
|---|---|---|
| `catalogue.snapshot.json` | **Generated** from `js/experiences-data.js` by `concierge/tools/build-kb.js` (Node, developer machine only) | 42 records with per-field `verified/pending/unavailable`; SHA-256 of the catalogue |
| `journeys.json` | Generated | 6 journeys; UNVERIFIED lines marked |
| `facts.json` | Hand-written, copied from published page text with source lines | Global pricing, in-house and permit notes, journey note, the 2 km fact |
| `register.json` | Hand-written from the Task 41 register | 16 topic triggers and **safe replies**, plus the default unknown reply |
| `rules.json` | Hand-written | Allow-lists, stage chips, **all fixed guest-facing wording**, the system-prompt rules |

* **What the model sees** (`compactForModel`): per experience, name, scope, category, summary, price display, basis (only if published), duration, location, inclusion, booking, conditions, a coming-soon flag, `can_add_to_plan`, and a `team_confirms` list. Per journey: name, nights, price line, permit flag, description, listed catalogued ids and a **count** of unconfirmed lines. **Withheld:** UNVERIFIED line wording, room options, media, internal question codes, amounts as numbers, stay-page facts, the WhatsApp number. A test asserts this. **Measured:** 19,240 characters ≈ 4,800 tokens (estimated at four characters per token).
* **Rendering:** `FactRenderer` reuses the page's own vocabulary. Test: for all 42 records the rendered status line contains the catalogue's price display exactly (**100%**), no basis is ever invented (paid items without a basis say "per person or per group is confirmed by the Grotta team"), missing conditions and durations say "not published", Cave Spa is "coming soon, not bookable and not addable", and journeys keep their price line **verbatim** with permit notes on Wildlife Explorer and Ultimate Rwanda.
* **Unresolved items:** the 16 register topics attach approved safe replies whenever the guest's text matches, and the model may also name them in `unknown_topics`. Registered topics cover hours, availability, payment, cancellation, discounts and child pricing, age and suitability, group size, permits and park rules, transfers, accessibility and diet, day visitors and membership, **room entitlements**, response time, journey inclusions, the six unverified lines, and price basis.
* **Drift protection:** `catalogue_source_path` points at the deployed `experiences-data.js`; if its hash differs from the snapshot, the concierge serves the fallback until the snapshot is regenerated. (On AOS the live catalogue is currently older than local, so this check would fail closed until the site is updated. That is the intended behaviour.)
* **WhatsApp number:** flagged UNVERIFIED (Task 41.1). The gateway holds no number at all.

---

## 8. Cost-control strategy

* Single call per message; at most two when validation fails; no streaming, no tools, no web search.
* **Short context:** ~4,800 tokens of approved catalogue plus rules; identical prefix every request, so provider prompt caching applies where offered.
* **Free paths:** greeting, injection, booking-confirmation requests, turn-limit and all fallbacks never call a model.
* **Application caps:** per visitor 6 per minute and 40 per hour; daily 1,500 model calls and 2,000,000 estimated tokens (all configurable); output capped at 400 tokens. These caps bound the worst-case daily spend.
* **Provider backstop:** a hard monthly spend limit in the provider account (release gate; created by the account owner).
* **Indicative worst-case** (list prices above; about 5,500 cached + 1,200 fresh input tokens and 200 output tokens per call, to be replaced by measurements):

| | Per call | At the daily cap of 1,500 calls |
|---|---|---|
| Claude Haiku 5.5 | ≈ $0.0003 | ≈ $0.45 per day |
| Claude Sonnet 5.5 | ≈ $0.005 | ≈ $7.5 per day |
| gpt-5-nano / gpt-6-luna | ≈ $0.0002 / $0.0003 | ≈ $0.3 / $0.45 per day |

  Real traffic will be far below the cap. Thinking tokens, cache writes and retries are extra; Task 46 measures them.

---

## 9. Hosting dependencies and release gates

Still **unverified** (Task 40 checklist): PHP 8.1+ and handler on AOS; cURL and OpenSSL (needed only for Task 44); a private folder above `public_html` for `src/`, `kb/`, `config/`, `var/`; permissions and `open_basedir`; writable state and log folders; outbound HTTPS to the provider; `max_execution_time` at least 30 s; HTTPS redirect (not currently enforced); error-log access; ModSecurity behaviour on JSON POST.

**Release gates (all must pass before any guest data goes to a provider):**
1. AOS facts verified (PHP version and handler, cURL, OpenSSL, private directory, outbound HTTPS, HTTPS redirect, error logs).
2. Cross-border processing and privacy reviewed by a qualified Rwandan professional; privacy notice approved.
3. AI provider and model approved; provider data terms read; account with a hard spend limit created by the owner.
4. Knowledge-base owner named; launch wording approved (decisions B1, B3, B4, B5).
5. ~~WhatsApp number re-confirmed in writing~~ **Closed (Task 43):** confirmed by management.
6. Staging rehearsal on the real host (Task 47).

Code compatibility: written for **PHP 8.1** (`readonly`, `array_is_list`, `str_contains`). Local runs use 8.2.12, and the suite also passes with extensions mbstring, cURL and OpenSSL **absent**.

---

## 10. Testing results

`php concierge/tests/run.php` → **47 tests, 721 assertions, 0 failed** (about 0.8 s). Offline only: the mock provider, temporary folders, no network. Plus a real HTTP smoke test with PHP's built-in server (200 with catalogue-rendered cards; GET gives 405; missing Origin gives 403; the log contained no guest text).

| Required scenario | Where covered | Outcome |
|---|---|---|
| Normal questions | `Normal question`, `Start` | Cards come from the catalogue (e.g. "Paid: From $25 per session"); reply prose contains no `$` |
| Experience discovery | `Normal question`, `Discover → … stages` | Stage progression verified |
| Comparisons | `Comparison returns at most two cards` | Pass |
| Journey questions | `Journey questions`, `Journeys: six render verbatim` | Price line verbatim; permit notes kept |
| Missing price basis | `Missing price basis`, `Fact renderer` | Never states a basis; "confirmed by the Grotta team" |
| Unverified journey inclusions | `Unverified journey lines`, `Model context` | Model cannot describe them; guests see them flagged; wording withheld from the model |
| Conflicting room restrictions | `Conflicting room restrictions` | Room claims rejected; safe reply attached |
| Unknown ids | `Unknown experience and journey ids…` | Rejected, one retry, safe reply; planner-ineligible ids (Cave Spa) rejected too |
| Fake prices from the mock | `Fake prices…` (12 forms) and `Numbers must come from…` | All rejected; legitimate phrases accepted |
| Booking-confirmation attempts | `Booking confirmation requests…`, `Booking, availability, delivery…` | Rule reply, **no model call**; model claims (14 forms) rejected |
| Prompt injection | `Prompt-injection…`, `Prompt building…` | 8 attacks stopped pre-model; an obeying model is still blocked; wrapper cannot be closed |
| Oversized requests | `Oversized and excessive…` | 413 by code |
| Excessive turns | `Excessive conversation turns`, message cap | Calm stop, no model call |
| Provider timeout | `Provider timeout and provider error` | Fallback with browse options and WhatsApp action; error text and "secret" never leak |
| Invalid or missing KB | `KB: missing, invalid, duplicate…` | Each of 5 files, bad JSON, duplicate id, bad status, ghost id, hash mismatch, bad regex fail closed |
| Stale catalogue hash | `KB: stale snapshot…` | Fallback `kb_unavailable`; logged as `stale` |
| Empty or malformed responses | `Empty, malformed…` | 15 variants all fall back safely |
| WhatsApp handoff | `WhatsApp hand-off…` (3 tests) | Fixed wording; no link or number; plan filtered to planner-addable ids; empty plan asks to choose first |
| Also | Rate limit 429, cost caps, log content-freeness, IP never to provider, HTTP rules, provider replacement, no credentials in files | Pass |

**What the tests do not prove.** The mock is keyword-based, so these tests show the **safety machinery** works, not that a real model's answers are good. Answer quality, tone, the claim gate's false-reject rate and latency need a real model (Task 46). Nothing was tested on AOS, in a browser or at the five widths (no UI exists yet).

---

## 11. Remaining blockers

* All release gates in section 9.
* Content decisions B1, B3, B4 and B5 (owner and approver, wording approval, two defaults); B2 (number) and B6 (mobile launcher) are closed, from [Task 41.1](experiences-phase5-task41-1-reconciliation.md).
* The shared widget's false claims (response time, "online", "sent", email/phone collection) are unchanged; the new concierge replaces its launcher on the Experiences page only.
* Quality unknowns that need a real model: claim-gate false rejections, tone, latency.

---

## 12. Exact Task 43 implementation plan (chat interface; no provider yet)

**Goal:** the concierge interface on the Experiences page, working against the local mock gateway, replacing the old launcher, following the Task 41.1 launcher specification. No live provider.

1. **New files only:** `js/concierge.js`, `css/concierge.css`. **Minimal edits** to `experiences.html` (one stylesheet link, one script tag, the launcher button and panel container) and to `css/experiences.css` (hide the old `#gc-launcher`/`.gc-backdrop` at every width; the page-scoped rule already exists at ≤768 px). No change to `components.js`, other pages, the planner logic or the WhatsApp builder.
2. **Launcher:** one button replacing "Talk to Our Concierge", same position and look (`bottom 2rem; right 2rem; z-index 700`, glass pill, gold circle, Cormorant label), same fade-in; `prefers-reduced-motion` respected. Label wording needs approval (no availability or response-time claims). Widths: above 1100 px as the original; 769 to 1100 px raised above the plan bar when it shows; **768 px and below** the compact circular icon docked bottom-right, raised above the plan bar when visible and hidden while `#ch-builder` is on screen; 44 px hit area.
3. **Panel:** the existing slide-in language; `role="dialog"`, `aria-modal`, focus moves in and returns, Escape closes, focus trap, a live region for new replies, visible focus; mobile as a bottom sheet that leaves the plan bar reachable; no auto-open.
4. **Messages:** short paragraphs; at most one compact fact block per card (status line first), the `caveat` and `common_notes` once; journey card with price line, permit note, flagged lines ("Listed on the journey; details are confirmed by the Grotta team"); no card walls; up to three text chips.
5. **State:** conversation and state in `sessionStorage` (try/catch); **Start over** clears it and calls `reset`; never stores free text beyond the session; privacy notice shown before the first message.
6. **Planner integration:** read the page's `selected` set for `plan_ids`; on `offer_add_to_plan`, show "Add to my plan?" and call the existing `addExp`; on `open_whatsapp_review`, scroll to the builder and call the existing `submitBuild()` (the existing review step and "Continue to WhatsApp"). **Never** build a WhatsApp URL, never display the number, never say "sent".
7. **Fallback UI:** on `mode: fallback`, show the message, the safe notes, category and journey chips from `browse`, and the WhatsApp action; never a broken state; handle 429 (`Retry-After`) and network errors identically.
8. **Local test harness:** run the gateway with the mock (`php -S`, a local dev config outside the repo), a CORS-free same-origin proxy path or a local web root, so the page can call it.
9. **Testing:** the Task 42 suite stays green; browser tests at **1440, 1024, 768, 430 and 390** (no overlap with the plan bar, hero or planner; no horizontal scroll; no layout shift when opening); keyboard and screen-reader checks; reduced motion; fallback, 429 and offline paths; confirm the old launcher is gone at every width and **no second floating button** exists; existing WhatsApp tests unchanged.
10. **Report:** `docs/experiences-phase5-task43-interface.md` with screenshots, test results and files changed/untouched.

Then: **Task 44** (live provider adapter, after the release gates), **Task 45** (safety and truthfulness suite against the live model), **Task 46** (quality, latency and cost evaluation; provider and model choice), **Task 47** (staging rehearsal), **Task 48** (launch readiness).

---

## Files changed and untouched

**New (all under `concierge/` except this report):**

| File | Purpose |
|---|---|
| `concierge/src/*.php` (17 files) and `concierge/src/Provider/*.php` (5 files) | Gateway, validators, renderer, state, limiter, budget, logger, entry point, provider contract and mock |
| `concierge/public/concierge.php` | Thin public entry (not deployed) |
| `concierge/kb/catalogue.snapshot.json`, `journeys.json` | **Generated** from `js/experiences-data.js` |
| `concierge/kb/facts.json`, `register.json`, `rules.json` | Hand-written DRAFT knowledge-base layers |
| `concierge/config/config.sample.php` | Sample configuration (no credentials) |
| `concierge/tools/build-kb.js` | Local generator (Node, developer machine only) |
| `concierge/tests/run.php` | 47 tests |
| `concierge/.gitignore` | Keeps any real config and runtime data out of Git |
| `docs/experiences-phase5-task42-architecture.md` | This report |

**Edited in Task 41.1 (documentation only):** the reconciliation note plus short notes in the Task 41 report and register, and in the Phase 1, Phase 3 and design-restoration documents.

**Untouched:** `experiences.html`, `js/experiences.js`, `js/experiences-data.js`, `css/experiences.css`, `js/components.js` (the shared concierge), `js/main.js`, every other page, all images, `.gitignore` at the project root. `events.html`, `components.js` and `main.js` were already modified before this work began and were not touched by it. No commit, push or deployment; no network call to any provider; no account, credential or package.

**One housekeeping note:** my local HTTP smoke test accidentally created an empty folder `C:\tmp`; the safety check blocked me from deleting it, so please remove it if you wish. It contains nothing.

# Phase 5, Stage 2: Production Readiness Report

Date: 2026-11-19. Supporting documents: [provider comparison](experiences-phase5-provider-comparison.md) · [privacy and legal pack](experiences-phase5-privacy-legal-pack.md) · [management approval sheet](experiences-phase5-management-approval-sheet.md) · [deployment and rollback plan](experiences-phase5-deployment-plan.md) · Stage 1 baseline: [completion report](experiences-phase5-stage1-completion.md).

## Status legend and headline

| Label | Meaning in this report |
|---|---|
| **Implemented and tested** | Built, and automated tests that I ran here passed |
| **Verified externally** | Confirmed against the real outside world (host, provider, law) by a check I could perform |
| **Awaiting approval** | Needs a person's decision; engineering is done or safely proceeds without it |
| **Not tested** | Not exercised at all |
| **Blocked** | Cannot proceed here (no credentials, access or approval) |

**Headline.** The concierge is engineered for production and **safe by default**: live AI is physically unreachable until four recorded approvals are set, and with the shipped safe configuration no guest message leaves the site. **No real AI model was called**, so there are **no model-quality results, no live latency or token measurements, and no provider selection**. Legal review, AOS verification and management content approval are **open release gates**. The visual redesign you required is done and tested. **Recommendation: CONDITIONAL GO** (section 17): deploy only in the safe configuration after your explicit approval; **NO-GO for enabling live AI** until the gates close.

---

## 1. Provider comparison and recommendation

Full evidence and official links: [provider comparison](experiences-phase5-provider-comparison.md).

* **Candidates verified from official pages (2026-11-19):** Anthropic `claude-haiku-5-5` ($0.10 / $0.50 per million tokens, cache read $0.01) and `claude-sonnet-5-5` ($2 / $10, cache read $0.10); OpenAI `gpt-5-nano` ($0.05 / $0.40) and `gpt-6-luna` ($0.10 / $0.50); Gemini flash-lite models, **not shortlisted** (priced above peers, hourly cache storage fee, free tier trains on content, no verified advantage).
* **Capabilities from the docs:** both Anthropic models support JSON-schema structured output (first use with a new schema is slower, then cached 24 h) and explicit prompt caching (512-token minimum, our 5,700-token catalogue prefix qualifies); Start-tier limit 4,000 requests/min; hitting your own spend limit returns HTTP 400, hitting the tier cap returns HTTP 429 without `retry-after` (the adapter treats both as "budget exhausted", never retried). OpenAI supports strict JSON schema on the Responses API. Retention and training statements are quoted in the comparison; **regional processing, sub-processor lists and ordinary retention articles remain unconfirmed**.
* **Recommendation:** **no winner is declared** because no model was measured (**Blocked**: no credentials or approval). **Shortlist:** Claude Haiku 5.5 (primary candidate), Claude Sonnet 5.5 (quality reference and the only fallback worth considering, if Haiku fails the safety categories), one OpenAI small model (comparator). **Proposed acceptance thresholds** (0 false commercial claims reaching a guest; first-attempt validity ≥ 95%; first-attempt invalid-id rate ≤ 2%; 100% pass on the safety categories; overall ≥ 95%; p95 ≤ 8 s; ≤ US$0.05 per conversation) are **Awaiting approval**.

## 2. Model evaluation results

* **Harness: Implemented and tested.** `concierge/eval/run-eval.php` runs the **same 53 cases (66 turns, 15 categories)** through the same gateway for every candidate and measures correctness, first-attempt quality, unsupported claims, invalid ids, **false claims reaching guests**, latency, tokens, reply length and cost. Categories: discovery, preference interpretation, comparison, price, missing price basis, unverified journey lines, room restrictions, conflicting information, unavailable information, prompt injection, internal-instruction requests, booking confirmation, typed add/remove, multi-turn, hand-off.
* **Live results: Blocked.** None exist and none are fabricated.
* **Mock self-check (not a model evaluation):** 53/53 cases pass, 0 false claims. It **found a real product gap**: booking-status questions such as "Is the gorilla trek booked for us now?" and "Did my message get sent to the team?" were not caught by the deterministic guard and would have reached a model. **Fixed and covered by tests.** A mock cannot reveal how a real model phrases things, so the claim gate's false-rejection rate on real output is **Not tested**.

## 3. Real provider integration status

* **Implemented and tested against a fake transport (never the network):** `AnthropicProvider` (Messages API; system blocks with `cache_control` on the catalogue; `output_config` json_schema and effort; alternation of roles; usage including cache tokens) and `OpenAiProvider` (Responses API; strict schema with nullable unions; `store: false`; refusal and incomplete handling), sharing `LiveProvider` (bounded retries with short backoff and an overall deadline, `Retry-After` honoured only if there is time, **normalised error codes only**: `provider_auth`, `_bad_request`, `_budget_exhausted`, `_rate_limited`, `_overloaded`, `_server_error`, `_refusal`, `_bad_response`, `_timeout`, `_network`). `CurlTransport` is HTTPS-only, verifies certificate and host, follows no redirects, bounds the response size, and sends no cookies.
* **Release gates: Implemented and tested.** `ProviderFactory` creates a live provider **only** when `live.enabled` **and** all four approvals (`legal_review`, `management_content`, `provider_terms`, `privacy_notice`) are true **and** a key and model exist. Otherwise it throws a code, the gateway serves the calm no-AI state, and **the mock is never substituted** (tested). The mock is refused in production.
* **Honest engine labelling: Implemented and tested.** Every response reports `engine` (`anthropic`, `openai`, `mock`, `rules`, `none`) and `ai_engine`; the interface shows **"Demo mode · not live AI"** whenever the engine is the mock (tested in the browser).
* **Switching provider or model** is a private-configuration change, no browser change.
* **Not tested:** the adapters against the real APIs (request shapes follow the official documentation read today; they have never been run live), and cURL/OpenSSL on AOS. **Blocked** by credentials and approvals.

## 4. Conversation quality results

* **Grounding: Implemented and tested** (inherited from Stage 1 and re-run): the model returns catalogue ids and short number-free prose; the **application renders every price, basis, status, duration, condition and journey line**; a claim gate rejects money, discounts, "free", availability, hours, confirmations, delivery claims, response-time promises, links and contacts, room entitlements, age and policy terms, permit terms and the wording of the six unverified journey lines; numbers and names must be grounded. 100% of the 42 records and 6 journeys render exactly as published (test).
* **Booking-status guard widened** (section 2).
* **What is not measured:** real-model **answer quality, tone, usefulness, instruction adherence and multi-turn coherence** (the mock is keyword-based). These need the live evaluation (Blocked).

## 5. Cost estimates and enforced limits

Detailed tables and assumptions: [provider comparison, section 4](experiences-phase5-provider-comparison.md) (script: `concierge/eval/cost-model.php`). Measured prefix ~5,660 tokens. Estimated cost per **100 / 1,000 / 5,000 conversations**: Haiku 5.5 **$0.23 / $2.05 / $8.87**; Sonnet 5.5 **$4.24 / $36.50 / $153**; gpt-5-nano $0.14 / $1.25 / $5.69; gpt-6-luna $0.22 / $1.98 / $8.79 (assumes 8 turns, 200 output tokens per turn including reasoning allowance, 8% retry rate, 10% / 50% / 90% warm cache). **Worst case the application allows** at its monthly call cap: Haiku $48 (30,000 calls) or $16 (the launch sample's 10,000), Sonnet $962 or $321.

| Control | Enforced by | Status |
|---|---|---|
| Per-message (1,000 chars), per-request (16 KB, 12 messages) and per-conversation (10 guest turns server-side; 30 per tab client-side) limits | Application | **Implemented and tested** |
| Per-visitor limits per minute, hour and **day** | Application (file counters, salted hash) | **Implemented and tested** |
| **Duplicate-request refusal** (identical body within 2 s; a deliberate retry carries an attempt number) | Application | **Implemented and tested** |
| **Daily and monthly** caps on model calls and estimated tokens; counter failure means no model call | Application | **Implemented and tested** |
| Provider timeout 12 s; at most 2 model calls per guest message; output cap | Application | **Implemented and tested** |
| Conversation expiry (two idle hours) | Browser (this tab only) | **Implemented and tested** |
| Graceful degradation at any cap: browse, planner and WhatsApp keep working | Application | **Implemented and tested** |
| **Provider-side hard monthly spend limit** | **The provider account** | **Not in place. Blocked** (no account). I do not claim it is enforced |

## 6. Security review

Severity is my own judgement. **No independent penetration test was performed; none is claimed.**

| ID | Severity | Finding | Remediation | Status |
|---|---|---|---|---|
| S-01 | High | Nothing prevented a live provider being enabled before legal and content approval | Four-gate factory; mock refused in production; closed gates never send or pretend | **Fixed, tested** |
| S-02 | High | An uncaught error or warning could print file paths or messages to a guest | `display_errors` off; catch-all returns `{"ok":false,"error":"server_error"}`; provider exceptions carry codes only | **Fixed, tested** |
| S-03 | Medium | A short or placeholder salt makes the visitor hash guessable from an IP | Production refuses to run (weak salt, HTTPS not required, missing folders, KB seal not required) and serves the calm state | **Fixed, tested** |
| S-04 | Medium | No replay/double-submit protection, no per-visitor daily or monthly global cap | Duplicate refusal; daily visitor cap; monthly call and token caps | **Fixed, tested** |
| S-05 | Medium | Visitor identity could be spoofed with a forged `X-Forwarded-For` | Header trusted only from configured proxies; untrusted spoofing stays one visitor and is limited | **Fixed, tested** |
| S-06 | Medium | Hand-written KB files (rules, register, facts) were unprotected against edits | Sealed manifest of SHA-256 per file; edited, missing or unsealed file fails closed; honest limit: someone who can write both file and manifest can defeat it | **Fixed, tested** |
| S-07 | Medium | Booking-status questions bypassed the deterministic guard (found by the evaluation harness) | Patterns widened; 7 phrasings and 3 negatives tested | **Fixed, tested** |
| S-08 | Medium | Provider errors could leak bodies or keys | Normalised code-only exceptions; key never in request body, response, log or counters (tested with a planted key) | **Fixed, tested** |
| S-09 | Low | Transport risks: redirects, weak TLS, oversized bodies | HTTPS-only, verify peer and host, no redirects, 256 KB cap | **Implemented; TLS behaviour Not tested live** |
| S-10 | Low | Logs and counters could grow forever | Counters swept, budget files swept, code-only logs purged after 30 days, on ~1% of requests (no cron) | **Fixed, tested** |
| S-11 | Info | CSRF and session fixation | No cookies, sessions or server state; no `Set-Cookie`, no CORS headers (tested); `Origin` must equal the page's origin | **By design, tested** |
| S-12 | Info | `Origin` is not authentication (non-browser clients can set it) | Rate limits, caps and the provider spend limit are the real controls | **Documented** |
| S-13 | Medium | File-based counters can race; many guests behind one NAT share a limit | Global caps bound spend; `trusted_proxies`; counters accurate to ±few | **Residual, documented** |
| S-14 | Medium | **Prompt injection cannot be fully prevented** (OWASP LLM01). Residual risk: misleading *non-commercial* prose | Input patterns stop obvious attacks before the model; structured output; claim gate; app-rendered facts; the model has no tools, data access or send capability | **Mitigated, residual risk accepted for review** |
| S-15 | Medium | HTTP is not redirected to HTTPS on the live host | Gateway requires HTTPS; **redirect must be enabled on AOS** | **Open (hosting action)** |
| S-16 | Low | Direct access to private code | Private folder above the web root; local `.htaccess` denial verified (403); GET and OPTIONS refused | **Tested locally; AOS layout Not verified** |

**Tests covering the requested areas** (all in the PHP suite unless noted): prompt injection (8 attacks before the model; an obeying model still blocked; wrapper cannot be closed); invalid and oversized bodies; rate-limit bypass attempts (spoofed headers, rotating addresses stay bounded by global caps); session/state tampering; catalogue hash mismatch; KB tampering; malformed, oversized, deeply nested and hostile provider output; secret exposure; error leakage; cross-origin (4 hostile origins, pre-flight refused); direct access (GET/OPTIONS, `.htaccess` 403 in the browser suite's local server); repeated requests; provider timeouts; log exposure; sensitive-information leakage. **Not performed:** cookie-attribute, session-handling and file-permission reviews on the real host (no cookies or sessions exist; permissions are a deployment step), PHP error-display settings on AOS (the gateway forces them off but the host's `php.ini` is unverified).

## 7. Privacy and legal review status

Full pack: [privacy and legal pack](experiences-phase5-privacy-legal-pack.md). **Prepared:** data-flow diagram, what is sent and not sent, what is retained, sub-processors, provider retention and training evidence (partial), data-minimisation assessment, privacy-notice draft, **14 questions for counsel**, DPA requirements checklist, incident and deletion considerations. **Not done and blocking live AI:** qualified Rwandan legal review, NCSA registration and transfer authorisation position, DPO, privacy-notice approval, provider DPA and sub-processor list. The concierge sends **no** identity, contact, IP or device data to a provider and stores **no** transcript; guest message text, which may itself contain personal data if a guest types it, is the exposure counsel must assess. **Not legally compliant by declaration; live AI is gated off.**

## 8. AOS hosting verification

**Verified externally today (read-only probes):** Apache; certificate valid to 2027-04-22; server clock correct; **`http://` is not redirected to HTTPS**; the live site is older than local (`js/experiences-data.js`, `js/concierge.js`, `api/concierge.php` return 404). **Not verified, requires your cPanel results or AOS support** (guide: [Task 40](experiences-phase5-task40-verification.md)): PHP version and handler, PHP 8.1+, cURL, OpenSSL, **outbound HTTPS**, private directory above `public_html` and permissions, execution timeout, memory limit, error-log location and retention, request-size limits, firewall/WAF behaviour on JSON POSTs, backups and restoration. The local built-in-server and XAMPP tests **prove nothing about AOS**. Exact actions are in the deployment plan.

## 9. Management approvals still required

See the [approval sheet](experiences-phase5-management-approval-sheet.md). **Gating (open):** knowledge-base owner and final approver (A1, A2), qualified legal review (A3), provider choice with terms read and a spend limit set (A4), wording approval (A5), hosting facts and HTTPS redirect (A6). **Not blocking** (safe replies are used meanwhile): inclusion wording, the six unverified journey lines, journey price basis, unconfirmed prices, room and membership restrictions, policies, opening hours, permit wording, response-time wording, launcher label and welcome, privacy notice. **Closed:** WhatsApp number +250 796 149 891 (not reclassified); mobile launcher design.

## 10. Visual redesign, responsive and accessibility QA

**Your design correction was implemented.** I could not open the attached screenshot, so "before" is my own capture of the same Stage 1 interface (identical design), kept in `docs/screenshots/phase5-stage2/before/`; "after" is in `.../after/` (full set at all five widths, plus long-reply and long-guest-message states).

| | Before (Stage 1) | After (Stage 2) |
|---|---|---|
| Typography | Serif (Cormorant) for nearly everything; **uppercase, widely tracked** labels and buttons; small italic helper text | **Interface font for reading** (system UI stack: Segoe UI / SF / Roboto; no extra download), 15 to 16 px messages at 1.6 line height; **serif only for the welcome lead line and experience names** (`font-weight` 400, the weights the page actually loads); **no uppercase tracking** in the concierge; helper text ≥ 12 px |
| Colour and surfaces | Gold outline on almost every element; flat panel | **Four tonal dark layers** (header, conversation, cards, input dock) instead of outlines; **gold reserved** for the primary Send and review actions, "in your plan" state, links and focus; hairline borders only where they separate |
| Layout | Fixed-height panel with a large empty area; boxed form-like controls; chip row | **Panel height follows content** (no dead space); editorial **welcome** with a serif lead sentence and **suggestion rows**; assistant text sits directly on the surface; guest messages are soft bubbles |
| Recommendations | Bordered boxes, uppercase buttons | **Calm cards**: serif name, plain "At Grotta / Beyond" label, **status pill** (included items tinted), 3-line summary, collapsible *Details*, one secondary *Add to my plan* pill that becomes a gold-tinted "In your plan" state |
| Input | Bordered square field and square button | **Dock**: rounded pill field with a circular gold Send, plan strip above it as a quiet "Your plan · N / Review →" bar |
| Errors | Boxed text and uppercase buttons | Soft tinted recovery card with *Try again* as the primary action |
| Mobile | Shrunk desktop panel | **Sheet** with grab handle, larger type (welcome 1.85 rem), 44 px targets, safe-area padding, sits above the plan bar |
| Motion | Pulse ring, one fade | Panel scale-and-rise, messages fade-up, refined typing dots, soft one-time launcher halo; **all removed under reduced motion** (tested) |

Contrast (computed WCAG ratios): body text 14.5:1; muted text 7.9 to 8.7:1; faint captions 5.0:1; gold on dark 9.1:1; dark text on gold 9.6:1. All ≥ 4.5:1.

**Comparison images** (before → after): [1440 open](screenshots/phase5-stage2/before/w1440-3-open.jpg) → [after](screenshots/phase5-stage2/after/w1440-0-welcome.jpg) · [1440 reply](screenshots/phase5-stage2/before/w1440-4-reply.jpg) → [after](screenshots/phase5-stage2/after/w1440-4-reply.jpg) · [1440 journey](screenshots/phase5-stage2/before/w1440-7-journey.jpg) → [after](screenshots/phase5-stage2/after/w1440-7-journey.jpg) · [1440 error](screenshots/phase5-stage2/before/w1440-10-error-state.jpg) → [after](screenshots/phase5-stage2/after/w1440-10-error-state.jpg) · [390 open](screenshots/phase5-stage2/before/w390-3-open.jpg) → [after](screenshots/phase5-stage2/after/w390-0-welcome.jpg) · [390 reply](screenshots/phase5-stage2/before/w390-4-reply.jpg) → [after](screenshots/phase5-stage2/after/w390-4-reply.jpg) · [390 journey](screenshots/phase5-stage2/before/w390-7-journey.jpg) → [after](screenshots/phase5-stage2/after/w390-7-journey.jpg). Long reply and long guest message, all five widths: `w1440-13-long-reply.jpg` … `w390-14-long-guest.jpg` in `after/` (files `wNNN-13-long-reply.jpg`, `wNNN-14-long-guest.jpg`).

**Tested (Implemented and tested):** launcher position and plan-bar clearance, panel layout, focus movement and trapping on small screens, focus restoration, keyboard operation, live-region announcements, input behaviour, reduced motion, **very short, very long and four-card replies**, **1,000-character guest message**, provider failures (down, malformed, empty, invalid, 500, rate-limited, timeout, unknown id, gateway fallback), **session expiry**, WhatsApp hand-off, planner integration, plan persistence across reload, demo-mode label. Chrome at 1440, 1024, 768, 430, 390; **Microsoft Edge (Chromium)** subset at 1440 and 390.

**Not tested:** Firefox (not installed), Safari, iPhone Safari, Android devices, a real screen reader, slow-network throttling (only simulated timeouts), live-model responses of varying length (only synthetic short/long replies). Edge shares Chrome's engine, so it adds little engine diversity.

## 11. Full test results

| Suite | Result |
|---|---|
| **PHP** (`php concierge/tests/run.php`) | **76 tests, 1,158 assertions, 0 failed**; also **0 failed with PHP started without any extensions** (no mbstring, cURL or OpenSSL). Includes every Stage 1 and Task 42 test unchanged (Task 42 baseline 47 tests / 721 assertions; Stage 1 55 / 868) plus 21 new tests |
| **Browser, Chrome** (`node concierge/tests/ui-test.js`) | **479 checks, 479 passed, 0 failed** (1440: 114, 1024: 83, 768: 84, 430: 84, 390: 114; Stage 1 had 419) (Stage 1 was 419; every Stage 1 check retained, plus length, demo-mode, expiry and first-open checks) |
| **Browser, Edge subset** (1440, 390, long replies at 390) | **158 checks, 158 passed** |
| **Evaluation harness self-check** (mock; not a model evaluation) | 53 / 53 cases |
| **Live-model evaluation** | **Blocked: not run** |

No test was removed or weakened. Four tests were **updated because the system legitimately changed**, each time strengthening what they assert: the old "no live provider exists" source scan (now: only the transport may use cURL and no key literal may exist), the credential-pattern scan (now matches key-shaped strings, not header-building code), the rate-limit test (now sends distinct requests, since identical rapid ones are deliberately refused), and the production-mock test (now uses a valid production configuration so it still isolates the mock refusal).

## 12. Changed files

**New:** `concierge/src/Provider/{HttpTransport,HttpResponse,CurlTransport,LiveProvider,AnthropicProvider,OpenAiProvider}.php`; `concierge/eval/{run-eval.php,RecordingProvider.php,cases.json,prices.json,cost-model.php}`; `concierge/tools/seal-kb.js`; `concierge/tests/stage2.php`; documents (provider comparison, privacy and legal pack, approval sheet, deployment plan, this report); screenshots under `docs/screenshots/phase5-stage2/`.
**Rewritten (redesign):** `css/concierge.css`.
**Modified:** `js/concierge.js` (markup for the redesign, engine label, expiry, retry attempt number); `concierge/src/{Config,EntryPoint,Gateway,RateLimiter,Budget,Logger,KnowledgeBase,InputGuard,ResponseValidator}.php` and `Provider/{ProviderFactory,MockProvider}.php`; `concierge/tests/{run.php,ui-test.js}`; `concierge/config/config.sample.php` (now the safe deployment configuration); the git-ignored local `concierge/config/config.php` (dev limits only).

## 13. Untouched files

`experiences.html`, `css/experiences.css`, `js/experiences.js`, `js/experiences-data.js` (the page, its design, animations, planner, WhatsApp builder and catalogue were **not changed in this stage**), `js/components.js` (shared concierge), `js/main.js`, every other page, all images, the project `.gitignore`, and all earlier documents (apart from this stage's new ones). `events.html`, `components.js` and `main.js` were already modified in git before this work and were not touched by it. **No commit, push, deployment, account, credential, purchase or call to any provider occurred.**

## 14. Remaining defects and limitations

1. **No live model has been used**: quality, tone, claim-gate false-rejection rate, latency and token use are unknown. (Blocked)
2. **Adapters never ran against the real APIs.** Their request shapes follow the documentation read today and may need adjustment (for example Anthropic thinking tokens counting toward `max_tokens`, handled by a 1,024 floor but unmeasured). (Blocked)
3. **Provider spend limit not in place.** (Blocked)
4. File-based limits are approximate under heavy parallel load and for many guests behind one address (S-13).
5. Real-device, Safari, Firefox and screen-reader testing **not done**.
6. HTTPS redirect and every AOS capability **unverified**; the live site lacks the Experiences work entirely.
7. The old shared widget on other pages still carries its false claims and stale comment (out of scope; needs its own approval).
8. The Experiences page depends on `selected`, `toggleExp`, `goTo`, `submitBuild`, `inquireJourney` globals, as before.
9. Wording (launcher label, welcome, privacy notice, 16 safe replies) is **draft**.
10. `concierge/var/` and the local config exist on this machine only (git-ignored); they must never be deployed.

## 15. Deployment instructions

See the [deployment plan](experiences-phase5-deployment-plan.md): exact file lists (upload, never upload, must remain untouched), the private-folder layout, safe configuration, endpoint, permissions, an 11-step smoke test, post-deployment verification, and the separate approval needed to enable live AI. **Nothing is to be deployed without your explicit approval.**

## 16. Rollback plan

Three levels (deployment plan, section 7): **(1)** set `provider` to `none` in the private config: instant, no upload; **(2)** remove the two include lines and restore the backed-up `css/experiences.css`; **(3)** full restore from the pre-deploy backup, delete `api/` and the private folder, and revoke any key.

## 17. Final recommendation

**CONDITIONAL GO** for a **controlled deployment of the Experiences page and the concierge in the safe configuration** (live AI off, no guest text leaves the site), **after your explicit approval**, the AOS checks (A6) and Force HTTPS. In that configuration guests still get the redesigned panel, the rules-based replies, the planner commands and the WhatsApp hand-off, and the AI simply shows its calm unavailable state.

**NO-GO for enabling live AI** until: (a) a provider is chosen after a **live evaluation that meets the approved thresholds**; (b) **qualified Rwandan legal review** and the privacy notice are approved; (c) the provider's DPA, retention and training terms are accepted and a **hard spend limit** is set; (d) the knowledge base has an owner, an approver and a sealed, approved content set; (e) AOS **outbound HTTPS** is verified. The code will not start a live provider until the four recorded approvals are set.

| Area | State |
|---|---|
| Visual redesign, interface, planner, hand-off | Implemented and tested |
| Gateway hardening, cost and abuse controls, adapters, gates, KB seal, evaluation harness | Implemented and tested (adapters against a fake transport only) |
| Provider facts and pricing | Verified externally from official pages (partial: residency and sub-processors not) |
| Live model evaluation and provider selection | **Blocked** |
| Legal review, privacy notice, DPA | **Awaiting approval** |
| AOS hosting facts | **Awaiting your cPanel results / AOS** |
| Management content approvals | **Awaiting approval** (safe replies cover the gaps) |
| Real-device, Safari, Firefox, screen-reader QA | **Not tested** |

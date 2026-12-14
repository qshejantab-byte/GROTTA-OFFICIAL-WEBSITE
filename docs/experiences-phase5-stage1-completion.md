# Phase 5, Stage 1: AI Experience Concierge, Local Implementation (Completion Report)

Date: 2026-11-19. This report also serves as the Task 43 report ([short pointer](experiences-phase5-task43-interface.md)).

> **No real AI provider was connected.** Every conversation in this report and in every test ran against the offline **mock provider** (`concierge/src/Provider/MockProvider.php`) through the local PHP gateway. No API key, credential, account, paid service or external service exists or was used. Nothing was deployed, committed or pushed. The only third-party hosts the page contacts are the Google Fonts hosts it already used before this work (a test asserts this).

> **Stage 2 note:** the Stage 1 *visual design* described and shown below was **superseded by the Stage 2 redesign** (see [the production-readiness report](experiences-phase5-stage2-production-readiness.md), section 10). Functionality, gateway and tests described here remain the baseline and are still included in the current suites.

## Result at a glance

| Check | Result |
|---|---|
| Existing Task 42 suite (47 tests, 721 assertions) | **Still passes** (inside the larger suite below) |
| PHP suite now | **55 tests, 868 assertions, 0 failed** (also passes with mbstring, cURL and OpenSSL absent) |
| Real-browser suite (headless Chrome, real clicks and key events, real mock gateway over Apache) | **419 checks, 419 passed, 0 failed** |
| Widths tested | 1440, 1024, 768, 430, 390 (each: 72 to 102 checks) |
| Screenshots | 51, at all five widths, in [docs/screenshots/phase5-stage1/](screenshots/phase5-stage1/) |
| Console or script errors during the whole run | **0** |
| New third-party hosts or libraries | **None** (concierge JS 25 KB, 8.2 KB gzip; CSS 11 KB, 3.4 KB gzip) |

---

## 1. Completed functionality

A guest can now, on the Experiences page:

1. **Open the concierge** from one launcher that replaces the old "Talk to Our Concierge" button (same bottom-right position and look on desktop; compact icon above the plan bar on mobile).
2. **Start a conversation** with a fixed, approved welcome message, a one-line privacy notice and three suggested questions.
3. **Ask questions and get catalogue-grounded answers.** Every price, status, duration and condition shown is text the gateway rendered from the catalogue; the browser never writes or calculates one.
4. **Discover** by interest ("something relaxing and quiet", "we love wildlife", "culture and local life", "something active", a half day, party size), **compare** experiences, ask **price questions** ("how much is that?"), and ask for **"what else"** (no repeats).
5. **Explore the six curated journeys.** The approved price line is shown verbatim, the gorilla-permit note is kept, and the unverified lines are shown flagged "Listed on the journey; details are confirmed by the Grotta team", never described as offerings.
6. **Add and remove experiences** by tapping a card button or by saying so ("add the sauna and the farm to my plan", "remove the massage"). Everything goes through the page's existing planner, so the plan bar updates. Already-added, duplicate and non-selectable items (Cave Spa, Pétanque, Movie Room, Cave Café) are handled and explained.
7. **Hand off to the existing planner and WhatsApp flow:** "Review my WhatsApp message" opens the page's own review step; **Continue to WhatsApp** uses the page's own link (`https://wa.me/250796149891?text=…`). The guest must press Send. The concierge never builds a link, shows the number, or says anything was sent, booked or confirmed.
8. **Ask about things that are not published** (hours, discounts, payment…) and get an approved "the Grotta team confirms" reply plus an offer to include the question in the WhatsApp message.
9. **Recover from problems:** friendly error states with *Try again*, a calm fallback that still lets the guest browse and prepare a WhatsApp message, and a *New conversation* control that keeps the plan.
10. **Close and reopen** without losing the conversation (kept in this tab's session storage only; restored after a reload).

## 2. Design and interaction decisions

* **One launcher, the original object.** Same glass pill, gold circle with pulsing ring, Cormorant italic label, `bottom/right 2rem`, `z-index 700`, same fade-in. Label "Ask our concierge / Experiences & journeys" (copy awaits approval; it promises no availability or response time). The old shared launcher is hidden at every width **only on this page** by the page-scoped stylesheet.
* **Clearance rules** (measured, not assumed): above 1100 px the launcher is in the original corner; from 769 to 1100 px it rises above the centred plan bar; at **768 px and below** it is a compact 52 px icon docked above the plan bar (12 px clear) and steps aside while the planner form is on screen. The panel always opens **above** the launcher or the plan bar, so it never covers either.
* **Panel, not a template.** Dark volcanic surface, gold hairline, serif voice for the concierge's quiet notes, sans for information. Assistant messages carry a thin gold rule; guest messages are a restrained gold-tinted block. Experience results are **one calm card each**: name, "At Grotta / Beyond Grotta", the status line in gold, a short summary, a collapsed *Details* disclosure (duration, place, conditions), the caveat in italics, and a single *Add to my plan* button. No card walls; at most three or four per reply; up to four text chips.
* **Mobile.** Full-width sheet from just under the site navigation down to just above the plan bar (kept tappable). Chips and buttons are at least 44 px. The input is 16 px so phones do not zoom. The panel follows the on-screen keyboard through `visualViewport`.
* **Motion.** Subtle entrance and typing dots; `prefers-reduced-motion` removes the pulse, transitions and dot animation (tested).
* **Typing and errors.** An animated three-dot indicator (announced once as "The concierge is replying"); errors never show codes or technical text.
* **Hand-off, not auto-submit.** Plan changes made by typed commands are performed by the page and confirmed in the chat ("Added to your plan: …"). The review step opens only when the guest taps the button.

## 3. Architecture and integration summary

```
experiences.html ── css/concierge.css, js/concierge.js (new, scoped to .ac)
   └─ js/concierge.js ──POST JSON (same origin)──► concierge/public/concierge.php ──► Gateway ──► MockProvider
          │                                                                    (validation, rate limit, KB, claim gate,
          │                                                                     fact rendering, plan-command rules)
          ├─ plan: reads `selected`; changes it ONLY via the page's toggleExp / addExp
          ├─ journey: the page's inquireJourney(id)
          └─ hand-off: the page's goTo('ch-builder') + submitBuild() (its review step and WhatsApp link)
```

**Gateway additions in this stage** (all covered by PHP tests):
* `plan_command` rule path: explicit "add / remove … to my plan" is detected from imperative forms only, validated against the knowledge base (planner-eligible ids only), worded by rules, and returned as `add_to_plan` / `remove_from_plan` actions that the **page** performs. Questions and recommendations never trigger it. No model call is made.
* `shown_ids` in the conversation state (codes only) so follow-ups ("compare these", "what else would suit me?", "how much is that?") use context without repeating items.
* Mock provider improved: follow-ups from state, varied lead-ins (no identical introduction each time), chip handling, alternatives, price questions; every mock answer across 40 varied guest messages passes the production validator.
* `rules.json`: guest-facing wording for plan commands; short plan aliases ("sauna", "gorilla") validated against the knowledge base at load.

**Client behaviour:** requests send only the last 12 messages, the validated state and the planner's ids; responses are validated before rendering (shape, text length, ids against the page's own catalogue); unknown ids are dropped; all text is inserted with `textContent` (no HTML from the gateway is ever parsed). Timeout 20 s; a session cap of 30 guest messages; messages over 1000 characters are not sent. A single set of event listeners is attached once; nothing is polled.

**Local serving.** The page is served by the local Apache; the gateway runs through the same Apache's PHP at `concierge/public/concierge.php` using a git-ignored **development config** (mock provider, no credentials). `concierge/.htaccess` denies direct access to `src/`, `kb/`, `config/`, `tests/` and `var/` (verified 403); only `public/` is reachable.

## 4. Files changed and untouched

**Changed existing files (minimal):**

| File | Change |
|---|---|
| `experiences.html` | Two lines: the `concierge.css` link and the `concierge.js` script tag (with the endpoint as a data attribute) |
| `css/experiences.css` | The old-launcher rule, previously hiding it only at ≤768 px, now hides it at every width on this page (same selectors, same file) |
| `concierge/src/ConversationState.php`, `Gateway.php`, `InputGuard.php`, `KnowledgeBase.php`, `Provider/MockProvider.php` | Plan commands, shown-id memory, plan aliases, improved mock |
| `concierge/kb/rules.json`, `concierge/tests/run.php` | New wording and aliases; 8 new PHP tests |
| Phase 5 documents | WhatsApp number status corrected to **confirmed** (Task 41, 41.1, 42 documents) |

**New files:** `js/concierge.js`, `css/concierge.css`, `concierge/tests/ui-test.js` (browser tests), `concierge/.htaccess`, `concierge/public/.htaccess`, `concierge/config/config.php` (**git-ignored**, local dev only), 51 screenshots plus `results.json`, this report and the Task 43 pointer.

**Untouched:** `js/experiences.js`, `js/experiences-data.js` (catalogue and approved content), the existing WhatsApp message builder, `js/components.js` (shared concierge), `js/main.js`, every other page, all images, `.gitignore` at the project root, and the rest of `concierge/src`. `events.html`, `components.js` and `main.js` were already modified in git before this work and were not touched by it.

## 5. Test results

### PHP (offline)
`php concierge/tests/run.php` → **55 tests, 868 assertions, 0 failed.** The 47 Task 42 tests and their 721 assertions all still pass. The 8 new tests cover: explicit add (validated, reworded by rules, no model call), already-added, non-addable items (Cave Spa, Pétanque, Movie Room, Cave Café), duplicate names, removal and not-in-plan, ambiguity (chips that name the candidates), questions that must **not** trigger plan commands, shown-experience memory and follow-ups, all suggested questions, 40 varied messages that must never be rejected by our own validator, and that planner-ineligible items can never be offered.

### Browser (real Chrome, real clicks, real key events)
`node concierge/tests/ui-test.js` → **419 checks, 0 failed** (results in `screenshots/phase5-stage1/results.json`). By width: 1440 → 102, 1024 → 71, 768 → 72, 430 → 72, 390 → 102 (1440 and 390 also run the failure-state and reduced-motion passes). Grouped by what they prove (approximate grouping by check name):

| Area | Checks |
|---|---|
| Launcher, layout, plan-bar and launcher clearance, overflow, viewport containment, single launcher | 85 |
| Conversation and rendering (greeting, chips, catalogue-rendered status lines, multi-turn, comparison, price follow-up, journey card, verbatim price line) | 102 |
| Planner integration (add via card and via text, duplicates, removal, non-selectable items, multiple selections, plan bar, plan strip) | 75 |
| WhatsApp hand-off (wording, no link or number in chat, review step, `wa.me/250796149891`, selections and journey in the message, no totals) | 20 |
| Guards and limits (prompt injection, booking-confirmation request, unresolved information, over-long message) | 20 |
| Keyboard, focus and semantics | 35 |
| Error, fallback and recovery (gateway down at first open and later, malformed, empty, invalid structure, HTTP 500, rate limited, timeout, unknown catalogue id, gateway fallback) | 64 |
| Regression, privacy and persistence (page structure intact, no script errors, no third-party hosts, same-origin POSTs only, no IP or device data, plan and conversation survive a reload) | 10 |
| Reduced motion | 8 |

### Defects found by testing, and fixed
1. **Blank band at the top of the panel** (found by looking at the screenshots, not by an assertion): the page's global styles for `section` and `header` were applying to the panel. The panel now uses neutral elements and a zero-specificity reset.
2. **Keyboard focus could leave the sheet on small screens** (found by the keyboard test): added a focus loop at ≤768 px and `aria-modal` there.
3. **Panel could stay transparent after opening** in the reduced-motion test: the entrance depended on an animation frame; now forced by a layout flush.
4. Mobile plan-strip label wrapped to two lines; the textarea showed a scrollbar: both fixed.
5. Earlier in this stage's PHP work: a bug in my own test setup, and a few over-strict test expectations, fixed (not product defects). Separately, **I accidentally emptied `experiences-phase5-task41-1-reconciliation.md` with a scripting error while correcting the WhatsApp status, and recreated it in full from the content I had written earlier**, with the correction applied. Please glance at it.

## 6. Accessibility results

Verified by automated checks (all passing): dialog role with an accessible name; `aria-expanded` and `aria-controls` on the launcher; accessible names on every control; a labelled message box; a polite live region that announces each reply, the typing state and plan changes (the page's own live region also announces planner changes); an `alert` for errors; focus moves into the message box on open, returns to the launcher on Escape and close, stays on the clicked plan button after it updates; Escape closes; the launcher opens from the keyboard; **visible focus ring (≥2 px) on every focus stop in the panel**; touch targets at least 44 px; text-only rendering (no injected HTML); reduced-motion honoured. The panel is a non-modal dialog on desktop (the page stays usable, so the plan bar is reachable) and `aria-modal` with a focus loop on phones.

**Not covered:** a real screen reader (NVDA, VoiceOver, TalkBack) was **not** used; the checks above are structural. A manual pass with at least one screen reader and one real phone is a Stage 2 requirement.

## 7. Responsive results and screenshots

All five widths passed the clearance checks: the launcher never overlaps the plan bar (≥6 px gap where it is raised), the panel never covers the plan bar or the launcher, nothing overflows horizontally, and the panel stays inside the viewport.

| Width | Launcher | Launcher + plan bar | Open | Conversation | Journey | Hand-off | WhatsApp review |
|---|---|---|---|---|---|---|---|
| 1440 | [shot](screenshots/phase5-stage1/w1440-1-launcher.jpg) | [shot](screenshots/phase5-stage1/w1440-2-launcher-planbar.jpg) | [shot](screenshots/phase5-stage1/w1440-3-open.jpg) | [shot](screenshots/phase5-stage1/w1440-6-conversation.jpg) | [shot](screenshots/phase5-stage1/w1440-7-journey.jpg) | [shot](screenshots/phase5-stage1/w1440-8-handoff.jpg) | [shot](screenshots/phase5-stage1/w1440-9-whatsapp-review.jpg) |
| 1024 | [shot](screenshots/phase5-stage1/w1024-1-launcher.jpg) | [shot](screenshots/phase5-stage1/w1024-2-launcher-planbar.jpg) | [shot](screenshots/phase5-stage1/w1024-3-open.jpg) | [shot](screenshots/phase5-stage1/w1024-6-conversation.jpg) | [shot](screenshots/phase5-stage1/w1024-7-journey.jpg) | [shot](screenshots/phase5-stage1/w1024-8-handoff.jpg) | [shot](screenshots/phase5-stage1/w1024-9-whatsapp-review.jpg) |
| 768 | [shot](screenshots/phase5-stage1/w768-1-launcher.jpg) | [shot](screenshots/phase5-stage1/w768-2-launcher-planbar.jpg) | [shot](screenshots/phase5-stage1/w768-3-open.jpg) | [shot](screenshots/phase5-stage1/w768-6-conversation.jpg) | [shot](screenshots/phase5-stage1/w768-7-journey.jpg) | [shot](screenshots/phase5-stage1/w768-8-handoff.jpg) | [shot](screenshots/phase5-stage1/w768-9-whatsapp-review.jpg) |
| 430 | [shot](screenshots/phase5-stage1/w430-1-launcher.jpg) | [shot](screenshots/phase5-stage1/w430-2-launcher-planbar.jpg) | [shot](screenshots/phase5-stage1/w430-3-open.jpg) | [shot](screenshots/phase5-stage1/w430-6-conversation.jpg) | [shot](screenshots/phase5-stage1/w430-7-journey.jpg) | [shot](screenshots/phase5-stage1/w430-8-handoff.jpg) | [shot](screenshots/phase5-stage1/w430-9-whatsapp-review.jpg) |
| 390 | [shot](screenshots/phase5-stage1/w390-1-launcher.jpg) | [shot](screenshots/phase5-stage1/w390-2-launcher-planbar.jpg) | [shot](screenshots/phase5-stage1/w390-3-open.jpg) | [shot](screenshots/phase5-stage1/w390-6-conversation.jpg) | [shot](screenshots/phase5-stage1/w390-7-journey.jpg) | [shot](screenshots/phase5-stage1/w390-8-handoff.jpg) | [shot](screenshots/phase5-stage1/w390-9-whatsapp-review.jpg) |

Also captured at 1440 and 390: [error state](screenshots/phase5-stage1/w1440-10-error-state.jpg), [gateway fallback](screenshots/phase5-stage1/w1440-11-fallback.jpg), [reduced motion](screenshots/phase5-stage1/w1440-12-reduced-motion.jpg) (and the `w390-` equivalents). Each width also has `-4-reply` and `-5-plan` images.

**Original design preserved:** the page's structure, animations, planner and journeys were not edited (the only changes are the two added lines in the HTML and the old-launcher rule); the suite asserts the original sections, six journey cards and WhatsApp builder test hook are intact with no script errors.

## 8. Privacy and safety confirmations

* No API key, credential, provider or external service; the gateway is called with `POST` over the same origin only (asserted).
* The browser never sends IP or device data in the payload (asserted); the gateway hashes the visitor key and never forwards it.
* No transcript is stored on the server and no guest text reaches any log (asserted in the PHP suite). Conversation text lives only in this tab's `sessionStorage`; **New conversation** clears it.
* No tracking, analytics or third-party scripts were added.
* The privacy notice tells guests not to share payment, ID or health details; the concierge never asks for them.
* No claim of legal compliance. The cross-border processing and provider privacy review remain Stage 2 gates.

## 9. Remaining defects and limitations

1. **Mock only.** The keyword-based mock proves the interface, the safety machinery and the flows; it does **not** show how a real model's answers read. Quality, tone, latency and the rate at which the strict claim gate rejects legitimate wording are unmeasured.
2. **Tested in headless Chrome only** (desktop emulation of phone widths). No real phones, Safari, Firefox or physical keyboard-on-screen behaviour; no real screen reader.
3. Launcher label, welcome text, privacy notice and the safe-reply wording are **drafts** awaiting approval (B3).
4. The old shared widget is still injected (and hidden) by `components.js`; its stale `PLACEHOLDER` comment and its false claims (response time, "sent", email and phone fields) remain on **other pages**, untouched by design (D7).
5. The interface depends on the page's globals (`selected`, `toggleExp`, `goTo`, `submitBuild`, `inquireJourney`) exactly as `experiences.js` does; a refactor of the page script would need the same care.
6. **Production path is not wired:** the script's endpoint is the local `concierge/public/concierge.php`; on AOS it must point at the deployed entry file, the private folder layout from Task 40 must exist, and the stale-catalogue hash check will fail closed until the host's `experiences-data.js` matches the snapshot (the live site is currently older than local).
7. `concierge/config/config.php` and `concierge/var/` exist locally (git-ignored). They hold only development settings and content-free counters and must never be deployed.
8. A very long conversation is capped at 30 guest messages per tab session by design.

## 10. Exact requirements for Stage 2 (production integration)

**Release gates (unchanged, none closed by this stage):** AOS facts verified (PHP version and handler, cURL, OpenSSL, private directory, outbound HTTPS, HTTPS redirect, error logs); cross-border processing and privacy reviewed by a qualified Rwandan professional with the privacy notice approved; AI provider and model approved with its data terms read and a hard monthly spend limit set; knowledge-base owner named and launch wording approved (B1, B3, B4, B5).

**Closed in this stage:** WhatsApp number confirmed by management (+250 796 149 891); mobile launcher design approved and implemented.

**Engineering work:**
1. **Live provider adapter** (one class implementing `ProviderInterface` over cURL, key only in the private config); keep the mock for tests.
2. **Evaluation** of 2 to 3 candidate models against the same conversation set: answer quality, claim-gate false-reject rate, latency, token use, cost; choose the model and tune the system prompt and the gate.
3. **Safety suite against the live model** (injection, fake prices, booking claims, unknown ids, long inputs) with the existing tests as the baseline.
4. **Hosting deployment** on AOS: private folder layout, production config, HTTPS redirect, entry path, endpoint attribute, error-log access; rehearse on a non-public path first.
5. **Real-device and assistive-technology QA:** iOS Safari, Android Chrome, desktop Safari and Firefox; NVDA/VoiceOver/TalkBack; on-screen-keyboard behaviour.
6. **Content approvals:** launcher label, welcome, privacy notice, the 16 safe replies; then regenerate the knowledge-base snapshot from the approved catalogue.
7. **Monitoring and runbook:** log review (codes only), budget alerts, key rotation, how to change limits, how to disable the concierge instantly (remove one script tag).

## 11. Statement

**No real AI provider was connected, no credential or account exists, and no guest data left the local machine.** The concierge is complete and fully testable locally with the mock; it is ready for Stage 2 production integration once the gates above are closed.

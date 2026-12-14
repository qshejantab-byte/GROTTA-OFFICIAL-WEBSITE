# Phase 5, Task 41.1: Knowledge Base Reconciliation and Launch-Safe Scope

Date: 2026-11-19 (corrected in Task 43). Documentation only: no application code, shared component or page was changed by this task, and no provider was contacted. Where a position below says "default", it is a recommendation that takes effect only when management confirms it.

**Correction (Task 43):** management has since **explicitly confirmed the Experiences WhatsApp number (+250 796 149 891)**. Section 1.3, the decision sheet and the summaries below are corrected; the earlier "unverified" labelling is withdrawn.

This document **supersedes** the parts of [Task 41](experiences-phase5-task41-knowledge-base.md) and its [register](experiences-phase5-task41-unresolved-register.md) that it names. It does not replace them.

---

## 1. Reconciled facts and decisions

### 1.1 Email versus WhatsApp: one current truth

There is no `docs/experiences-phase4*` folder. The Phase 4 records are [experiences-inquiry-channels.md](experiences-inquiry-channels.md) (the current record), the code, and a closing section in [experiences-design-restoration.md](experiences-design-restoration.md).

| Source | What it says | Current? |
|---|---|---|
| `js/experiences.js` (sections 7 to 8), `experiences.html` | WhatsApp only. No email field, no `mailto:`, no endpoint. Verified by search: **zero** matches for "email", "mailto" or "reservation@" in the page, its script and its data | **Yes (code is the authority)** |
| `docs/experiences-inquiry-channels.md` | WhatsApp only; email system removed on management's instruction | **Yes** |
| `docs/experiences-phase1-audit.md` lines 3, 30, 85 | "Official inquiry email `reservation@grottaresort.rw`", "email approved", "Q-EMAIL address approved" | **Stale** (Phase 1/2 wording) |
| `docs/experiences-phase3-design.md` lines 41, 84, 86 | A plain email line and a `mailto:` link | **Stale** (document already marked superseded) |
| `docs/experiences-design-restoration.md` lines 42, 50, 52 | "plain email line", "the page no longer opens WhatsApp", "valid email" validation | **Stale in those lines**; its own last section ("Phase 4 revision: WhatsApp-only") is current |
| Task 40, Task 41, architecture plan | No email, WhatsApp only | Yes |
| Shared concierge widget (`components.js`) | Still collects an email and a phone number and says "prepared and sent" | **Out of scope; not touched; a known defect** (D7 in the plan) |

**Reconciled position:** the **only** inquiry channel is WhatsApp. Email is not offered, not collected and not mentioned by the concierge. A short note has been added at the top of the three stale documents pointing here (documentation only).

### 1.2 What actually happens when a guest submits (from the current code)

1. The guest builds a plan on the page (and optionally adds name, dates, adults, children, notes: `experiences.js` lines 180 to 200).
2. **Review my message** shows the grouped message (`showReview`, line 284).
3. **Continue to WhatsApp** is an ordinary link (`target="_blank"`, `rel="noopener noreferrer"`) to `https://wa.me/<number>?text=<encoded message>` (line 296).
4. The site sends nothing. **The guest must press Send in WhatsApp.** The page shows: "The Grotta team has not received anything until you do" (line 305). A *Copy my message* fallback exists.
5. The page **cannot know** whether the message was sent. It never says "sent", "received", "booked" or "confirmed", and promises no response time.

The concierge uses **exactly** this process. It prepares and offers the review step; it never opens WhatsApp itself and never says the team has the message.

### 1.3 The WhatsApp number: CONFIRMED by management (corrected in Task 43)

This section originally flagged the number UNVERIFIED because the project records showed only a note written down from a Phase 4 instruction, with no dated approval. **Management has since explicitly confirmed it:** the official Experiences WhatsApp number is **+250 796 149 891** (international format `250796149891`). The earlier "unverified" labels in the Task 41, Task 41.1 and Task 42 documents are corrected accordingly, and the release gate "re-confirm the number in writing" (B2) is **closed**.

| Record | Statement |
|---|---|
| Management instruction (Task 43) | **Confirmed:** +250 796 149 891 / `250796149891` |
| `docs/experiences-inquiry-channels.md`, `experiences-data.js:416-419` | "Confirmed by Grotta management", `verified: true`: consistent |
| `docs/experiences-phase1-audit.md` (Q-WA-NUMBER), Phase 3 and restoration docs | "Still unverified": **stale**, from before the confirmation |
| `js/components.js:479` | `// PLACEHOLDER`: a **separate** issue in the shared widget on other pages (a stale comment on the same number); out of scope here |

Consequences:
* The Experiences page keeps using the number from its one configuration point (`GROTTA_INQUIRY_CHANNELS.whatsapp`); the code enables the link on `enabled === true`.
* The **knowledge base and the gateway still never contain or output the number**, by design: the page builds the link; the concierge says "WhatsApp" and "the Grotta team".
* Experiences inquiries remain **WhatsApp-only**; the guest reviews the prepared message and must press Send.

Correction to Task 41: F-WA-01 showed this number as verified, then Task 41.1 marked it UNVERIFIED; it is now **confirmed**, on the strength of the explicit management confirmation above.

### 1.4 Source of truth versus the six curated journeys

Both live in `experiences-data.js`, but they are different kinds of fact. Task 41 blurred them; this is the rule.

| Layer | Authoritative for | Not authoritative for |
|---|---|---|
| **Experience records (`GROTTA_EXPERIENCES`)** | Every fact about a single experience: name, description, location, price display and basis, duration, inclusion status, booking mode, conditions, status | What a journey includes or costs |
| **Journeys (`GROTTA_JOURNEYS`)** | The journey's name, nights, **nightly price line**, description, permit note, and the **inclusion lines as published** | Whether a listed line is covered by the nightly price; room entitlements; experience prices, hours or conditions |
| **Experiences page copy** | General rules (currency, "included" meaning, permits, "ask the team what each journey includes") | Anything not in the catalogue |

Rules:
1. **A journey never overrides an experience.** If the journey says "Cave exploration + E-bike" and the catalogue says cave exploration is on request and e-bikes are via external operators, the **catalogue wording is what the concierge states**.
2. **An experience never implies a journey inclusion.** "Featured in" means the journey text mentions it; it is not a promise about the journey price (catalogue header).
3. **Journey inclusion lines are "listed", never "included in the price".** The page itself says "ask the Grotta team to confirm exactly what each journey includes".
4. **Journey price lines are quoted verbatim** and never multiplied by nights or combined with other prices.
5. **Unverified lines (U-01 to U-06) are withheld from the model** and shown to guests only as published wording flagged "listed on the journey; the team confirms". The concierge cannot describe or promise them.
6. **Room options on journey cards** (e.g. "King or Deluxe Room") are shown as published; the concierge makes **no statement about room entitlements** (N-01 to N-07 are unresolved).

### 1.5 What may be used immediately, and what must trigger "the team confirms"

**Use immediately (state plainly, rendered from the catalogue):**
* Names, descriptions, categories, scope (At Grotta / Beyond), status (operating / coming soon).
* Location where published (40 of 42).
* Inclusion status: *Included for in-house guests*, *Included with select room types only* (Movie Room), *Paid*, *À la carte*, *On request*, *Advance arrangement*, *Coming soon*.
* Published price displays where no open question affects the price (21 records), including "Included" and "On request".
* Published durations (37 verified), where they are true durations.
* Published conditions (9 records), permit exclusions, e-bike external operators, Cave Spa not bookable.
* The six journeys' names, nights, price lines, descriptions and permit notes, verbatim.
* USD currency; the meaning of "from", "included", "on request", "advance arrangement".

**State with the team-confirms caveat (published, but an open question touches it):**
* The 15 "card prices" (Q-CARD-PRICES-BLANK), Gorilla "$600+", Sport & Active "from $15".
  The page already carries this caveat as its own published practice ("the team confirms the final price"), so these are **not blockers**; the caveat is simply always shown.
* Sauna length, heritage welcome hours, photography and performance locations, pétanque, bonfire.
* **Price basis:** where unpublished (20 paid items), render the published price display and say "per person or per group is confirmed by the team". **Never state or imply a basis.**

**Always route to the team (no answer from the concierge):** availability on a date; opening hours or schedules; lead times; payment, deposits, cancellation, discounts, child pricing; age, health or fitness limits; permit costs or park rules; transfers; accessibility and diet; who may use in-house experiences besides in-house guests; room entitlements; anything about the six unverified lines; response times; and any request to confirm a booking, availability, message delivery or reservation.

### 1.6 Confirmation claims: the preserved rule

The concierge **cannot claim** that any of these is confirmed, held, sent or received: a booking, a reservation, availability, a price beyond the published display, a message delivered, a message read, a permit, a table, a room. It enforces this twice: the model is instructed, and a server-side check rejects such wording (Task 42). Allowed phrasing: "I can't confirm bookings or availability", "I've prepared your message; you review it and press Send in WhatsApp", "the Grotta team confirms details".

### 1.7 Price bases: not a launch precondition
Task 41 asked management to supply 20 price bases. That is **no longer a precondition**. The 20 paid items keep their published price display; the basis is shown as "confirmed by the team". Supplying bases improves answers later; it does not gate launch. Nothing is invented.

---

## 2. Minimum safe knowledge base for an initial release

**In scope (the concierge may discuss and recommend):**

| Content | Detail | Status at launch |
|---|---|---|
| 40 experiences | All operating records except Pétanque (not separately selectable); includes the 20 with unpublished basis and the 15 card prices, always with the caveat | Usable, caveats as 1.5 |
| 2 records, limited | Photography Walks and Cultural Performances: location "the team confirms" | Usable with caveat |
| Cave Spa | Mentioned only as "coming soon, not bookable" | Usable |
| Pétanque | Mentioned only inside Sport & Active | Usable |
| 6 journeys | Name, nights, price line, description, permit note, inclusion lines "listed" (catalogued ones only); unverified lines withheld | Usable with caveat |
| Global rules | USD, from-prices, in-house meaning, permits separate, indicative total only on the page | Verified |
| WhatsApp process | As 1.2, without the number | Verified (number confirmed by management) |
| Safe replies | 16 topic replies (hours, payment, cancellation, …) | **Needs approval of wording** |
| Privacy rules | No sensitive details, no transcript storage | Needs privacy-notice approval |

**Out of scope for the initial release (the concierge declines or routes to the team):** stay-page facts (rooms, rates, breakfast, extra-person charge), room entitlements, membership and day visitors, the Christmas Village, the six unverified lines, permit costs and park rules, any schedule, any policy not published.

---

## 3. Management decision sheet: launch-blocking only

Everything not listed here is **not** a launch blocker; the concierge handles it with the team-confirms reply, and the full list stays in the register for later.

| # | Decision | Recommended default | Why it blocks |
|---|---|---|---|
| **B1** | **Name the knowledge-base owner and the approver**, and record sign-off with a date | One owner (catalogue) and one approver | Without it nothing can honestly be marked "management-approved" |
| ~~B2~~ | ~~Re-confirm the WhatsApp number~~ | **Closed (Task 43):** management confirmed +250 796 149 891 | n/a |
| **B3** | **Approve the guest-facing wording** in one review pass: greeting, 16 safe replies, hand-off lines, privacy notice | Approve as drafted, with edits | The concierge speaks only approved words |
| **B4** | **Confirm the default** that the 15 Beyond prices and Gorilla "$600+" may be shown with "the team confirms the final price" | Yes (already the page's practice) | Needs a yes/no; "no" means hiding some prices |
| **B5** | **Confirm the default** that the six unverified lines stay unavailable as offerings and are withheld from the AI | Yes | Needs a yes/no |
| **B6** | ~~Approve the mobile access design~~ | **Approved (Task 43):** compact launcher above the plan bar | n/a |

Open launch-blocking content decisions: **B1, B3, B4, B5.**

Not blockers (deferred): price bases for 20 items; stay-page conflicts N-01 to N-08; nightly-rate basis; policy gaps G-01 to G-18; journey line decisions U-01 to U-06; image and spelling questions.

**Release gates that are not content decisions** (technical or legal, unchanged from Task 40): PHP version and handler on AOS; cURL and OpenSSL; private configuration directory; outbound HTTPS; HTTPS redirect; error-log access; cross-border and privacy review by a qualified Rwandan lawyer; provider and model approval.

---

## 4. Launcher requirement: one launcher, replaced, reachable on mobile

**Requirement:** the AI concierge launcher **replaces** the existing "Talk to Our Concierge" launcher on the Experiences page. It must not be a second floating button, must keep the original look, animation, position and luxury identity, must not leave mobile guests without access, and must not overlap the experience planner.

**Reconciliation with the earlier decision.** Task 40 recorded "the existing mobile rule remains: the floating widget is hidden at 768 px and below". That rule applied to the **old** widget, which is now hidden at every width on this page. The new launcher is a different element, so both statements hold: the old button is gone at all widths and the new one is reachable on mobile. **Approved by management in Task 43.**

**Design specification (implemented in Task 43; see [the Stage 1 completion report](experiences-phase5-stage1-completion.md)):**

| Width | Behaviour |
|---|---|
| **above 1100 px** | New launcher in the exact old position (`bottom 2rem; right 2rem; z-index 700`), same glass pill, gold circle, serif label, same fade-in. Old launcher hidden by page-scoped CSS. |
| **769 to 1100 px** | Same pill, but when the plan bar is showing, raised so it sits **above** the plan bar (the plan bar is centred; they would otherwise collide). |
| **768 px and below** | A compact circular icon, docked bottom-right, **raised above the plan bar** whenever the bar is visible, and at `1.1rem` when it is not. Hidden while the planner form (`#ch-builder`) is on screen, so it never covers the fields. Hit area at least 44 px. |
| **all widths** | One launcher only. `prefers-reduced-motion`: no pulse. The old `#gc-launcher` remains `display:none`. |

---

## 5. Remaining launch blockers (summary)

1. **Content:** B1, B3, B4, B5 above.
2. **Hosting (Task 40, unverified):** PHP and handler, cURL and OpenSSL, private folder, outbound HTTPS, HTTPS redirect, error logs.
3. **Legal (Task 40):** cross-border processing and privacy notice, reviewed by a qualified Rwandan professional. This work does not claim compliance.
4. **Provider:** none chosen or approved; terms and data-processing agreement unread.

## 6. Exact next development task
**Task 42: AI gateway and conversation architecture** (done), then **Task 43 / Stage 1: the chat interface** (done, locally, against the mock provider).

## 7. Files changed and untouched (Task 41.1, with the Task 43 correction)

| Changed (documentation only) | Change |
|---|---|
| `docs/experiences-phase5-task41-1-reconciliation.md` | **New** (this file); WhatsApp number status corrected in Task 43 |
| `docs/experiences-phase5-task41-knowledge-base.md` | WhatsApp number status corrected (F-WA-01); banner added |
| `docs/experiences-phase5-task41-unresolved-register.md` | Q-WA-NUMBER status corrected; banner added |
| `docs/experiences-phase1-audit.md`, `docs/experiences-phase3-design.md`, `docs/experiences-design-restoration.md` | One-line "superseded email statements" note at the top |

**Untouched:** all application code (`experiences.html`, `js/*`, `css/*`), the shared concierge, every other page, the generated JSON drafts, and git (no commit or push).

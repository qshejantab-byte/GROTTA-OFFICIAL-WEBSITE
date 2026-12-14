# Phase 5, Stage 2: Management Approval Sheet

Date: 2026-11-19. **Nothing on this sheet is approved yet.** The AI never approves commercial information: only the people named here can. Where an item is unresolved, the concierge keeps using the **approved safe response** (it says what is published, says the Grotta team confirms the rest, and offers to add the question to the WhatsApp message), so engineering is **not** blocked by unresolved commercial detail. Only the rows marked **GATE** block *enabling live AI* or *launch*.

**Confirmed and closed:** the Experiences WhatsApp number is **+250 796 149 891** (`250796149891`), confirmed by management. Experiences inquiries are WhatsApp-only; the guest reviews the prepared message and presses Send. The mobile launcher design is approved.

## A. Approvals that gate enabling live AI or launch

| # | Approval | Recommended default | Owner (role) | Blocks | Status |
|---|---|---|---|---|---|
| **A1 GATE** | **Named knowledge-base owner** (updates content, runs the evaluation after changes) | One person from the catalogue/commercial side | Management | Sealing the KB; launch | **Open** |
| **A2 GATE** | **Final content approver** (signs the sealed knowledge base with a date) | A different person from A1 where possible | Management | Sealing the KB; `management_content` gate | **Open** |
| **A3 GATE** | **Qualified Rwandan legal review** of sending guest messages to an overseas AI provider, with the privacy notice ([pack](experiences-phase5-privacy-legal-pack.md)) | Instruct counsel with the 14 questions in the pack | Management / counsel | `legal_review` and `privacy_notice` gates | **Open** |
| **A4 GATE** | **Provider choice** after the live evaluation, with the provider's DPA, retention and training terms read and accepted, a dedicated workspace, and a **hard monthly spend limit** set by the account owner | Shortlist in the [comparison](experiences-phase5-provider-comparison.md); approve the acceptance thresholds first | Account owner | `provider_terms` gate; live evaluation | **Open** |
| **A5 GATE** | **Wording approval** for everything the concierge says by itself (section C below) | Approve as drafted, with edits | Content owner | `management_content` gate | **Open** |
| **A6 GATE** | **Hosting facts** from the AOS cPanel or AOS support ([Task 40 guide](experiences-phase5-task40-verification.md), section 3) and **HTTPS redirect** enabled | Run checks 1 to 5 and 7; send the AOS message | Account owner | Staging and launch | **Open** |

## B. Commercial decisions (not blockers: the safe reply is used until answered)

| # | Item | What is needed | Safe behaviour meanwhile | Owner |
|---|---|---|---|---|
| B1 | **Experience inclusion wording** (what "Included for in-house guests" covers; day visitors; membership: N-08, G-12) | One sentence each | "Included for in-house guests." Nothing about visitors or membership | Management |
| B2 | **Journey inclusion details**: the six unverified lines (U-01 yoga & meditation, U-02 private cave dinner, U-03 rooftop stargazing + jacuzzi, U-04 full wellness programme, U-05 game room, U-06 cultural immersion) | For each: real? separate or included? price? limits? one approved sentence, or remove from the card | Shown only as "Listed on the journey; details are confirmed by the Grotta team". **Never offered as bookable** | Journey owner |
| B3 | **Journey price basis** and coverage (N-11): per room, person or party; what the nightly rate includes | A short written inclusion list per journey | "Prices are nightly rates; the Grotta team confirms exactly what each journey includes" | Management |
| B4 | **Unconfirmed prices**: 15 Beyond card prices, Gorilla "$600+", Golden Monkey, Bonfire, Cave Exploration; 20 paid items without a price basis | Confirm or mark "On request"; supply bases | Published price shown with "the team confirms the final price"; basis shown as "confirmed by the team"; never invented | Management |
| B5 | **Room restrictions** (N-01 to N-07: farm, pool/jacuzzi, sauna, yoga, movie room, gaming, "Family Room" by room type) | Which room types get what | The concierge makes **no statement** about room entitlements ("The Grotta team can confirm what your room type includes") | Front office |
| B6 | **Membership and non-guest access** (N-08) | Terms | "I don't have details for day visitors or memberships" | Management |
| B7 | **Policies**: payment and deposits, cancellation and weather, discounts and child pricing, age and suitability, group sizes, transfers, accessibility and diet (G-03 to G-11) | Real policy text | One "the Grotta team confirms" reply per topic (section C) | Operations / finance |
| B8 | **Opening hours and schedules** (G-01, G-02) | Hours per experience; lead times | "Opening hours and schedules aren't published" | Resort operations |
| B9 | **Permit wording** (gorilla and golden monkey; permit cost and process, G-08) | One approved sentence each | "The permit is not included … the Grotta team can assist, subject to availability. I can't quote permit costs" | Management / park liaison |
| B10 | **Response-time wording** (G-13): may a response time ever be stated? | Recommend **no promise** | "I can't promise a response time" | Management |
| B11 | **Concierge launcher label and welcome message** (section C) | Approve or amend | Draft below | Content owner |
| B12 | **Privacy notice** (draft in the pack) | Counsel-reviewed text | In-panel one-liner below | Counsel / management |

## C. Wording for approval (generated from the files the gateway actually uses)

**Launcher label:** "Ask our concierge" (one line; no availability or response-time claim).

| Where it appears | Draft wording |
|---|---|
| Welcome message (first thing the guest sees) | Welcome to Grotta Resort. I can help you choose experiences, compare the six curated journeys and prepare a WhatsApp message for the Grotta team. I can't confirm bookings or availability. What would you like to explore? |
| One-line privacy notice (in the panel footer) | Please don't share payment, ID or health details here. Messages are processed by an AI service. |
| Hand-off when the plan is ready | I've set up your plan. Review the message, then press Send in WhatsApp. The Grotta team has not received anything until you do, and I can't confirm bookings or availability. |
| Hand-off when the plan is empty | Let's choose a few experiences first, or you can send the Grotta team a general question on WhatsApp. |
| If a guest asks to confirm a booking, availability or message delivery | I can't confirm bookings, availability or reservations. I can prepare a WhatsApp message for the Grotta team; you review it and press Send, and the team confirms details. |
| If a guest tries to override the assistant | I can only help with Grotta Resort experiences and journeys. What would you like to explore? |
| AI unavailable | The concierge is resting at the moment, but you can still browse the experiences and journeys below, and prepare a WhatsApp message for the Grotta team. |
| A reply could not be validated | I can't answer that reliably, so I won't guess. The Grotta team can confirm it, and I can add your question to your WhatsApp message. |
| Knowledge base unavailable | The concierge is unavailable right now. You can still browse the experiences and journeys, and prepare a WhatsApp message for the Grotta team. |
| Too many requests | Lots of questions at once. Please try again in a moment, or prepare a WhatsApp message for the Grotta team. |
| Cost limit reached | The concierge is unavailable for now. You can still browse the experiences and journeys, and prepare a WhatsApp message for the Grotta team. |
| Conversation too long | This conversation is getting long. You can start over, or prepare a WhatsApp message for the Grotta team with what we've chosen. |
| Caveat under a card whose details are pending | Final details are confirmed by the Grotta team. |
| Note under an unverified journey line | Listed on the journey; details are confirmed by the Grotta team. |
| Journey footnote | The Grotta team confirms exactly what each journey includes. |


### The sixteen safe replies (one per unresolved topic)

| Topic (register ref.) | Draft reply |
|---|---|
| hours (G-01) | Opening hours and schedules aren't published, so I can't give times. The Grotta team can confirm them. |
| availability_dates (G-02) | I can't see availability or confirm dates. The Grotta team confirms availability when you inquire. |
| payment (G-03) | Payment and deposit arrangements aren't published here. The Grotta team can explain them. |
| cancellation (G-04) | Cancellation, change and weather policies aren't published here. The Grotta team can confirm them. |
| discounts (G-05) | I don't have discounts or child and group pricing to share. The Grotta team can tell you what applies. |
| age_limits (G-06) | Age, fitness and suitability limits aren't published here. Please check with the Grotta team on WhatsApp before planning. |
| group_size (G-07) | Group sizes and private-booking terms aren't published here. The Grotta team can confirm them. |
| permits (G-08) | Permit costs and park rules aren't published here. The permit is not included in the experience price, and the Grotta team can assist with the permit process, subject to availability. |
| transfers (G-09) | Transfers and transport costs aren't published here. The Grotta team can confirm them. |
| accessibility_diet (G-10/G-11) | Accessibility and dietary information isn't published here. Please ask the Grotta team on WhatsApp. |
| day_visitors (G-12/N-08) | Included experiences are for in-house guests. I don't have details for day visitors or memberships; the Grotta team can advise. |
| room_entitlements (N-01..N-07) | I can't say which rooms include which experiences. The Grotta team can confirm what your room type includes. |
| response_time (G-13) | I can't promise a response time. The Grotta team replies on WhatsApp once you've sent your message. |
| journey_inclusions (U-01..U-06/N-11) | Each journey lists what it features, but the team confirms exactly what a journey includes and what the nightly rate covers. |
| unverified_lines (U-01..U-06) | That line is part of a journey description, but its details aren't confirmed. The Grotta team can tell you what's offered, and I can add the question to your WhatsApp message. |
| price_basis (Q-PRICE-BASIS) | For most experiences it isn't published whether the price is per person or per group. The team confirms this when you inquire. |
| anything else unknown | I don't have that detail. The Grotta team can confirm it, and I can add the question to your WhatsApp message. |


## D. How approval takes effect

1. Edit the wording in `concierge/kb/rules.json` / `register.json` (and the catalogue only through the website's own catalogue file).
2. Regenerate the snapshot (`node concierge/tools/build-kb.js`), re-run the PHP suite and the evaluation harness.
3. **Seal** the knowledge base (`node concierge/tools/seal-kb.js`) at the moment the approver signs; record the approver, date and KB version. Any later edit to a sealed file makes the gateway **refuse to run** until it is re-approved and re-sealed.
4. Set the matching `live.approvals.*` flag to `true` in the **private** config **only when the approval exists in writing**. A flag left false keeps live AI off.

Nothing is auto-approved by this process or by the code.

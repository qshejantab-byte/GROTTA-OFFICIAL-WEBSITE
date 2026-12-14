# Experiences page — design restoration (owner review)

> **Note (Task 41.1):** lines below that mention an email line, an email field, "the page no longer opens WhatsApp" or the WhatsApp number being absent describe an intermediate state. They are **superseded** by the final section "Phase 4 revision: WhatsApp-only inquiries". See [experiences-phase5-task41-1-reconciliation.md](experiences-phase5-task41-1-reconciliation.md).

**Decision:** the owner rejected the Phase 3 "field guide" concept. The original design is the foundation and was restored; Phase 4 has NOT been started.

## Comparison (original vs rejected Phase 3)
| Original (restored) | Phase 3 concept (removed) |
|---|---|
| Cinematic dark hero with breathing background, drifting mist, gold vertical rule, ghost "Grotta Resort" lettering, floating stat panel | Bright full-bleed photo hero with a ledger-style bar |
| Chapter-progress navigation (01–05 nodes with filling lines) | Plain two-row sticky text/chip bar |
| Full-bleed editorial spreads (image + body, alternating) with large ghost numerals | Uniform feature/entry layout |
| Dimmed, atmospheric imagery with parallax backgrounds, divider glow and drift, final bloom | Photos at full brightness, static |
| Horizontal drag-scroll journey strip | Stacked journey panels |
| Staggered rise / blur / fade entrances | Single fade-up |

## Restored
The whole original page structure, layouts, typography, colour balance, image treatments and animation system (hero breathe, mist, staggered `up/rise/blur` entrances, `.rv` scroll reveals, parallax backgrounds, divider glow/drift, final bloom, hover lifts and underline/fill button effects, drag-scroll journeys).

## Enhancements (layer in `css/experiences.css` + `js/experiences.js`)
- Smallest text raised from .36–.52rem to legible sizes; subtitle/eyebrow/description contrast raised; hero photo lifted ~30% in brightness.
- Motion added on top: soft wipe reveal on images, button press feedback, selection pulse, summary rows slide in.
- Reduced-motion support (animations off, content visible, parallax neutralised).
- Focus outlines; chapter navigation now keyboard operable.
- Planner summary: selected count, per-item status line, remove buttons.
- Journeys: previous/next arrows, keyboard scrolling, "Experiences connected to this journey" links (from verified inclusion lines only).
- Performance: every image served as WebP (49.9 MB of originals → 6.1 MB, same photos and crops). Originals untouched. Hero preloaded.
- Honest alt text for images whose photo does not show the named activity (they remain in place; see Phase 3 photo briefs).

## Phase 2 content preserved
Data-driven catalogue (`js/experiences-data.js`), improved descriptions, status tags, Cave Exploration By Request (no total contribution), E-Bike via external operators, Cave Spa Coming Soon and unselectable, Pétanque unselectable, six journeys unchanged, indicative total logic.

## Conversion and UX pass (second round)
**Biggest problems found:** the hero never said what a guest gets; nothing answered "what is included / what do I pay" without reading every card; the page was very long with repeated patterns; "Add to Inquiry" scrolled the visitor away from what they were browsing and gave no feedback; once you left the planner there was no route back to it; the Sauna spread used a lawn photograph; five cards used photos that do not show the named activity; overview descriptions were hover-only (invisible on touch); the concierge widget covered buttons on phones; the legend was a wall of definitions.

**Implemented**
- Hero: value-led line (pool, caves, gardens / gorilla trekking, volcano hikes, cultural visits), two routes ("Explore experiences", "See curated journeys"), only two meaningful facts (2 km to the park, 10 included for in-house guests). Removed the unverified "Est. 2024" and the "experiences listed" counter. CTAs appear sooner (0.9s instead of 1.55s).
- "Show me" filter: Everything / Included in my stay / Paid, with a price / By request. Replaces the six-item legend; a one-line explanation changes with the filter. Cave Spa and the Movie Room (included only with select rooms) are never counted as "included".
- Overview: a factual next step in each world ("10 experiences are included for in-house guests" jumps straight to the filtered list; "Arranged by the Grotta team on request"). Descriptions now visible on touch and keyboard focus.
- Consistent action language: "Add to my plan" / "✓ Added" (cards and spreads), "Ask about this journey", "Start my plan". Adding happens in place with spoken feedback; a plan bar ("2 in my plan - Review my plan") appears once something is chosen and hides when the planner is on screen.
- Planner: At / Beyond switch (19 each), plain intro, "My plan" summary with count, status per item and remove buttons. Pricing rules unchanged.
- Honest imagery: Sauna spread removed (it became a text-led Wellness card); Golden Monkey, Virunga, Sunset Trails, Photography Walks and Kayaking no longer show photos of something else; Movie Room uses the cinema photo instead of a generated image.
- Mobile: long lists show 3 cards with "Show all N"; spread quotes hidden; concierge launcher is icon-only on this page (page CSS only) so it never overlaps buttons or the plan bar.
- Closing: "Start my plan" plus a plain email line (a link, not delivery).
- Kicker labels, overview links and journey badges made legible.

**Unchanged:** Cave Exploration By Request, E-Bike via external operators, Cave Spa and Pétanque unselectable, six journeys, indicative totals, WhatsApp unverified, no response-time promise, no backend.

## Final refinement round
- **Hero message:** "Begin in the volcanic highlands of Musanze. Explore the caves, pool and gardens at the resort, then let our team arrange gorilla trekking, volcano hikes and cultural visits beyond it." (every clause is a published fact).
- **Overview:** descriptions are always visible on every device; the hover effects on image and gradient remain.
- **Inquiry hand-off:** the page no longer opens WhatsApp and no longer contains the WhatsApp number. The form now ends in a review step (name, email, dates, plan grouped as Included / Paid / By request, notes). The primary action is "Open in my email app" (a `mailto:` to reservation@grottaresort.rw with the plan written out); "Copy my inquiry" is the fallback; "Edit my details" returns to the form with everything kept. Status text always says nothing has been received until the guest presses Send in their own email app. WhatsApp can only be switched on by editing `GROTTA_INQUIRY_CHANNELS.whatsapp` (number + `verified:true` + `enabled:true`) in `js/experiences-data.js`; it is off and has no number.
- **Selections are never lost:** the plan (experience ids) and notes are kept in sessionStorage for the visit, so a reload or navigation keeps them; personal details are not stored.
- **Validation:** specific, focus-moving messages (name; valid email).
- **Performance:** parallax now runs once per animation frame instead of on every scroll event.
- **Known blocker outside this page:** the shared concierge widget (`js/components.js`) still contains the PLACEHOLDER WhatsApp number and opens WhatsApp with it. It was not modified (shared file) and cannot be treated as an approved destination.

## Final polish
- **Concierge hidden on mobile (this page only):** `css/experiences.css` hides `.gc-launcher` and `.gc-backdrop` (which contains the panel) with `display:none!important` at 768px and below. That stylesheet is linked only from `experiences.html`, so no other page is affected; `components.js`, `main.js` and `style.css` are untouched. Verified: hidden, 0x0, not hit-testable and never focused in an 80-stop Tab walk at 768/430/390; unchanged at 1024/1440 (opens when clicked) and unchanged on index.html and stay.html.
- **Hero layout shift:** metric-matched fallback fonts (`size-adjust`: Cormorant vs Georgia 87.6% / italic 78%, Jost vs Arial 92.9 / 95.4 / 99.5%, measured in Chrome) wired into `--serif` / `--sans`, plus `<link rel="preload">` for the three font files the hero uses. No content is hidden while fonts load and no JavaScript was added.

## Welcome, threshold, Cave Spa (owner request)
- **Welcome section** replaces the "Two Ways to Experience" panels and the "02 At Grotta Resort" banner. Cinematic: slowly zooming resort photograph with parallax, drifting light and mist, masked word-by-word headline reveal, a drawing gold rule, then a three-photo triptych (caves, pool, farm; all camera files) that unveils one by one. Content is limited to published facts and links straight into the "included" filter. The filter bar now opens the At Grotta chapter.
- **Threshold** (At to Beyond) rebuilt in the same language: "Leaving the resort", masked headline, a route line "At Grotta Resort to Beyond Grotta Resort" with a travelling light, and a "Continue to Beyond Grotta Resort" link.
- **Cave Spa**: full-width cinematic feature with a pulsing light in the cave mouth, dashed frame and a "Coming soon" tag. Still not bookable, not selectable, not in the planner, hidden by the paid/included/request filters; "Register interest" only adds a note.
- **Planner bug fixed**: with the At/Beyond switch, the hidden group labels still showed (a CSS display rule overrode `hidden`).
- Reduced motion shows every final state with no movement. Old intro/banner CSS remains in the page's inline style but is unused.

## Phase 4 revision: WhatsApp-only inquiries
The email inquiry system (PHP endpoint, SMTP/Graph work) was removed on management's instruction. The review step now ends in **Continue to WhatsApp** (`https://wa.me/250796149891`, +250 796 149 891) with a pre-filled, URL-encoded message; the guest presses Send. Email and phone fields were removed (WhatsApp identifies the guest). See `docs/experiences-inquiry-channels.md`. Earlier sections of this file that mention email describe superseded work.

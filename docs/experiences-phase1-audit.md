# Experiences page — Phase 1 audit and Phase 2 change log

> **Note (Task 41.1):** statements below about an inquiry **email** (`reservation@grottaresort.rw`, Q-EMAIL) are **superseded**: email inquiries were removed and WhatsApp is the only channel. The WhatsApp number is recorded as confirmed in the Phase 4 records but is flagged **unverified** pending written re-confirmation. See [experiences-phase5-task41-1-reconciliation.md](experiences-phase5-task41-1-reconciliation.md).

> **Final validation update (supersedes earlier text where they differ).** Management decisions applied: Cave Exploration is By Request (no price, excluded from totals); Grotta coordinates E-Bike Tours through external operators; the official Experiences inquiry email is `reservation@grottaresort.rw` (documented, delivery not built); journeys unchanged; Cave Spa stays Coming Soon and cannot be selected. WhatsApp number is **unverified**. Phase 1/2 are **not fully closed**: see the register (section 8) and "Validation results" below.


Scope: `experiences.html` (+ new `js/experiences-data.js`). Audited against the **local source**, not the live site
(live https://grottaresort.rw was not fetched or compared). Original page backed up outside the repo for diffing.
`experiences.html` is untracked in git, so there is no git baseline for it.

## 1. Architecture (verified)

| Item | Finding |
|---|---|
| Page | Single static HTML, inline `<style>` (~550 lines) and inline `<script>`. No build step. |
| Shared | `js/components.js` injects nav + footer + the "Talk to Our Concierge" WhatsApp widget; `js/main.js`; `css/style.css` is linked (line 7) and the page adds its own inline styles. |
| Fonts | Google Fonts (Cinzel, Cormorant Garamond, Jost, Material Symbols). |
| Media | `images/` (JPG/PNG). Hero/section images CSS-referenced. |
| Planner | `toggleExp` / `addExp` / `updateSummary` in-page. Prices were hard-coded in 30 `onclick` attributes, separate from the card prices. |
| Inquiry | `submitBuild()` builds a text message and `window.open('https://wa.me/250796149891?text=…')`. **WhatsApp only.** No `mailto:`, no form POST, no backend, no email address anywhere in the codebase. |
| External | Google Fonts, `wa.me`. Nothing else. |

## 2. Page structure (as audited)
Hero → sticky 5-step nav → Overview ("Two Ways") → **At Grotta Resort** (5 editorial spreads + 4 card grids) → divider → **Beyond** (notice banner, gorilla hero, 2 spreads, 3 card grids) → Group Experiences (Musanze Nature Walk) → Planner + inquiry form → 6 Featured Journeys → Final CTA.

## 3. Findings by priority

### Critical
1. **Hidden price in total**: planner passed `$35` for Cave Exploration while the row displayed "By Request" and the card said "available by request, subject to management approval". The total silently added $35. *Now:* price `null`, not counted. Restore only if management confirms $35 (Q-CAVE-PRICE).
2. **Confirmation message was untrue**: "sent to our WhatsApp concierge… respond within 15 minutes". `window.open` only opens a pre-filled chat; nothing is sent until the guest presses Send, and popups may be blocked. The 15-minute promise is unverified. *Now:* honest wording + fallback link (Q-RESPONSE-TIME).
3. **Email channel not implemented.** Management lists email as an approved channel; the code has no email path and no address exists in the project. Not implemented (no address to use) (Q-EMAIL).
4. **WhatsApp number may be a placeholder**: `components.js` line 479 comments `// PLACEHOLDER — replace with real number`. The page used the same number. Please confirm it is the live number (Q-WA-NUMBER).
5. **E-Bike Tours "through partner operators"** contradicts management. Wording preserved; discrepancy documented in an HTML comment with recommended wording (Q-EBIKE-OPERATOR).

### High
6. **Blank prices on 15 Beyond experiences**: cards had empty price spans, but the planner showed prices ($10–$80). *Now:* the planner's displayed prices are shown on the cards (same numbers, no changes). A shared note says per-person/per-group basis and transport/permit costs are confirmed by the team (Q-CARD-PRICES-BLANK, Q-PRICE-BASIS).
7. **Pétanque contradiction**: planner "Included"; Sport & Active card "from $15 per session, equipment provided". Both preserved (Q-PETANQUE).
8. **Planner / catalogue mismatches**: Cave Café, Bonfire, Movie Room, Farm, Gardens, Heritage Welcome, Golden Monkey, Photography Walks were not in the planner; "Sport & Active" was addable from its card but matched no planner row; a card stray text line duplicated the Golden Monkey description. *Now:* all driven from one data file. Cave Café (à la carte) and Movie Room (not standalone) deliberately excluded from the planner (Q-NOT-IN-PLANNER).
9. **Name mismatches**: Ubute / "Ubunte"; Sunset Trails / "Sunset Trail"; E-Bike Tours / "E-Bike Tour"; Community Visits / "Community Visit"; "Bigogwe coffee" / "Ibere rya Bigogwe". Unified; Bigogwe shows both names; Ubute follows the card spelling (Q-UBUTE-SPELLING, Q-BIGOGWE-NAME).
10. **"Included" ambiguity**: pool/gym said "all guests". Management rule is in-house guests. Reworded to "Included for in-house guests" (Q-INHOUSE-WORDING). Movie Room is "included with select rooms", a different status, now labelled separately (Q-SELECT-ROOMS).
11. **Unsupported hero statistics**: "15+ experiences" (actual 40 listed), "∞ Possibilities". *Now:* counts computed from the catalogue (40 listed, 10 included for in-house guests).
12. **Heritage Welcome image `images/drums.png` is missing (404)** and its alt text read "Agapira". Card now uses the existing no-image style until a photo is supplied (Q-DRUMS-IMAGE).
13. **Broken cross-site link**: `index.html` links `experiences.html#sec-wellness`, which did not exist. The Wellness category now carries that id.

### Medium
14. Category problems: sauna appeared twice (spread + Wellness grid, same $25); "Traditional Games" held Heritage Welcome (drums, not a game); "Lifestyle & Recreation" mixed unrelated items; Cave Spa sat among active cards; Virunga Experience (scenic) was filed under Culture. Reorganised (section 5).
15. Location contradictions: Cultural Performances and Photography Walks sit under *Beyond* but their descriptions say "at Grotta Resort". Preserved as published (Q-PERFORMANCE-LOCATION, Q-PHOTO-LOCATION).
16. Planner total regex-summed the first number in each string (e.g. "From $4"), labelled "Experience Total". *Now:* "Indicative total (published prices)" with a caveat; request-only/included rows not counted.
17. Form labels were not associated with inputs; planner rows were mouse-only `div`s; error state was an outline colour only. *Now:* `for`/`id`, `role="checkbox"` rows operable with Space/Enter, visible error + focus outline.
18. Journey "Inquire" buttons did nothing package-specific. *Now:* they scroll to the form and add the journey name/nights/price to Additional Notes. Cave Spa has a working "Register interest" that does the same (not selectable as an experience).
19. Journeys mention things absent from the catalogue: yoga & meditation, cave dinner, rooftop stargazing, game room (Q-PACKAGE-ITEMS).

### Low
20. Sauna duration: "per session" on card, "1 Hour" in planner (Q-SAUNA-DURATION). Cultural/copy typos fixed (missing spaces, "arrangments", dashes, tone).
21. Virunga Experience uses a gorilla photo; Chocolate Experience uses `coffee.jpg` (Q-VIRUNGA-IMAGE, Q-CHOCOLATE-IMAGE).
22. "Musanze · Northern Rwanda · Est. 2024" and "1hr With the gorillas" are unverified; left as published (Q-EST-2024).
23. Pre-existing, **outside scope** (not changed): the shared concierge widget has its own experience list ("Volcanic Sauna", etc.) that disagrees with this catalogue and uses `id="exp-*"`; its form inputs (`gc-*`) have no associated labels; sticky-nav nodes are click-only `div`s; low-contrast dim text throughout the existing theme.

## 4. Commercial journey audit
- **Discover/Explore**: strong editorial feel, but practical facts (price basis, status, conditions) were inconsistently placed. Fixed with a legend and standard tags.
- **Select/Plan**: planner was disconnected from cards; now one source.
- **Inquire**: single channel (WhatsApp). Friction: guests must also press Send in WhatsApp; now stated plainly.
- **Packages**: only reachable at the page bottom; no link from experiences. Added "Featured in: …" links from experiences to the journey cards they are mentioned in, and a plain statement of the individual-experience vs journey distinction. Relationships come **only** from each journey's published description/inclusions; they are *not* a guarantee an item is included in the journey price.

## 5. Experience catalogue (final structure)

**At Grotta Resort** — Signature (Cave Exploration) · Wellness & Fitness (Pool & Jacuzzi, Infra-red Sauna, Gym, Massage, Aqua Aerobics) · Sport & Traditional Games (Sport & Active, Agati, Ubute, Agapira, Ikibariko, Igisoro) · Dining & Evenings (Garden BBQ, Live Cooking, Cave Café, Bonfire Evenings, Sip & Paint, Movie Room) · Farm, Gardens & Heritage (Farm, Highland Gardens, Heritage Welcome) · **Coming Soon** (Cave Spa, separate, not bookable).

**Beyond Grotta Resort** — Wildlife & Volcanoes (Gorilla Trekking, E-Bike Tours, Volcano Hiking, Golden Monkey Trek, Virunga Experience) · Active & Outdoors (Sunset Trails, Photography Walks, Kayaking, Fishing, Bike Rental) · Culture & People (Community Visits, Cultural Performances, Sawa, Sooko, Ikirenge) · Taste of Rwanda (Local Beer Brewing, Chocolate Experience, Ibere rya Bigogwe) · Group Experiences (Musanze Nature Walk).

Total: 40 listed experiences (+ Pétanque as a planner-only row, + Cave Spa coming soon). Full machine-readable inventory (id, category, location, description, price, currency, basis, duration, inclusion, booking, conditions, journeys, planner flag, status, open issues) lives in **`js/experiences-data.js`**.

## 6. Terminology (used everywhere)
Included (for in-house guests) · Included with select rooms · Paid · À la carte · On request · Advance arrangement · Permit not included · Coming soon · Indicative total · Featured in.

## 7. Package check
All six journeys are byte-identical to the original in name, duration badge, price line, room lines, descriptions and the two "Gorilla trekking permit is not included" notes; "From $325 custom quote" on Ultimate Rwanda is unchanged. Only added: card ids, package-aware Inquire buttons, a clarifying sentence in the section intro.

## 8. Business clarification register (needs Grotta management)

| ID | Question |
|---|---|
| Q-CAVE-PRICE | ~~Cave Exploration price~~ **RESOLVED by management: By Request.** No fixed price, never counted in the total. Still open: is it free for in-house guests or quoted? |
| Q-CAVE-PKG | Cave Exploration is "subject to management approval" yet listed as part of Wildlife Explorer and Family Discovery. Confirm. |
| Q-EBIKE-OPERATOR | **RESOLVED:** Grotta coordinates E-Bike Tours through external operators; page wording updated. New: **Q-EBIKE-INCLUSIONS** — "helmet & safety gear included" and "Expert Grotta Resort guide" were removed from the page because they may not hold with external operators. Which of these are true? |
| Q-EMAIL | **Address approved: `reservation@grottaresort.rw`** (see `docs/experiences-inquiry-channels.md`). Delivery is not implemented; the page shows a plain `mailto:` link. Open: sending mechanism, mailbox owner, response-time promise. |
| Q-WA-NUMBER | **Still unverified.** Is +250 796 149 891 the official Grotta WhatsApp number (code comment says placeholder)? Not described as approved anywhere. |
| Q-RESPONSE-TIME | Is "within 15 minutes during operating hours" a real commitment? What are operating hours? |
| Q-PRICE-BASIS | Per person or per group (and what is included) for each Beyond price, sauna, massage, BBQ, etc.? Currency is assumed USD. |
| Q-CARD-PRICES-BLANK | Confirm the planner prices now shown on Beyond cards are the intended public prices. |
| Q-GORILLA-PRICE | What is "$600+" for (excluding permit)? |
| Q-GM-PRICE | Golden Monkey Trek price (none published; not in planner before). |
| Q-PHOTO-PRICE / Q-PHOTO-LOCATION | Photography Walks: price, and resort or beyond? *Page now says the team confirms the location; no contradictory claim is shown.* |
| Q-PERFORMANCE-LOCATION | Cultural Performances: at the resort or beyond? *Page now says the team confirms the venue; `location` is null in the catalogue.* |
| Q-PETANQUE | Is Pétanque included free, or part of Sport & Active "from $15"? *Withdrawn from the planner (record kept, `inclusion:'unconfirmed'`, not selectable). It is still named inside the Sport & Active card, whose approved "from $15 per session" price is unchanged.* |
| Q-BONFIRE-PRICE | Bonfire Evenings price/inclusion. |
| Q-SELECT-ROOMS | Which room types include the Movie Room? |
| Q-INHOUSE-WORDING | Pool/gym said "all guests": are day visitors allowed, and free? |
| Q-HERITAGE-HOURS | Is the drumming performance really daily ("Open Daily")? |
| Q-SAUNA-DURATION | Sauna session length (card: per session; planner: 1 hour). |
| Q-UBUTE-SPELLING / Q-BIGOGWE-NAME | Correct spelling of "Ubute"/"Ubunte"; official name of the Bigogwe experience (description does not mention coffee). |
| Q-NOT-IN-PLANNER | Should Cave Café and Movie Room ever appear in the planner? |
| Q-PACKAGE-ITEMS | Journey lines with no (or only partial) catalogue match: **Guided yoga & meditation** (Wellness Escape); **Private cave dinner** and **Rooftop stargazing + jacuzzi** (Romance Journey); **game room** (Family Discovery); **cultural immersion** and **full wellness programme** (Ultimate Rwanda). Are they real, priced, and included? They are recorded as `not-in-catalogue` in `GROTTA_JOURNEYS[*].inclusions`, not invented as catalogue entries. Also: which experiences are paid extras inside each journey? |
| Q-ULTIMATE-GENERIC | Ultimate Rwanda "cultural immersion / full wellness / cuisine": which items? *The earlier links from five cultural experiences to this journey were removed as unverifiable.* |
| Q-EST-2024 | Keep "Est. 2024" and "1hr with the gorillas"? |
| Q-DRUMS-IMAGE / Q-VIRUNGA-IMAGE / Q-CHOCOLATE-IMAGE | Supply or approve photos (drums.png missing; gorilla image on Virunga; coffee image on Chocolate). |
| Q-CONCIERGE-WIDGET | The shared widget's experience list differs from this catalogue; align in a later phase. |


## 9. Validation results (final pass)

**Catalogue (automated, `node` validator against `js/experiences-data.js` + page):** 42 records, 40 listed operating, 10 included for in-house guests, 38 planner-selectable. All ids unique kebab-case; all required fields present; every priced record has a positive amount whose display agrees; every unpriced record has `amount: null` (never 0); `included` records have amount 0; no coming-soon or unconfirmed record is selectable; all journey references and `data-xref`/`addExp`/`inquireJourney` ids resolve; Cave Exploration is on-request with no amount and no "$35" appears in its spread. Two non-blocking warnings: Golden Monkey (Wildlife Explorer) and Highland Gardens (Family Discovery) are linked only through card descriptions, not inclusion lines.

**Corrections made in this pass:** location field added to every record (null for Photography Walks and Cultural Performances); E-Bike wording and condition updated, stale "partner operators" removed; unverifiable E-Bike claims (helmet/guide) removed; E-Bike display normalised to "On request"; Pétanque withdrawn from the planner; contradictory location claims neutralised; five unverifiable Ultimate Rwanda links removed; `toggleExp` now refuses non-selectable ids (a defect found by test: calling it directly added Cave Spa); journey inclusion lines recorded with catalogue match status; inquiry channel status recorded in `GROTTA_INQUIRY_CHANNELS`.

**Package consistency:** names, nights, prices, room lines, descriptions and both gorilla-permit notes are identical to the original page (diff check). Matching of the 18 inclusion lines: 12 fully catalogued or accommodation, 2 partly (movie room + **game room**, gorilla trek + **cultural immersion**), 4 not in catalogue (yoga & meditation, cave dinner, rooftop stargazing + jacuzzi, full wellness programme).
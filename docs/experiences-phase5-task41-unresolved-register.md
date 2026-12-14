# Phase 5, Task 41: Unresolved Commercial Information Register

Date: 2026-11-19. Companion to [experiences-phase5-task41-knowledge-base.md](experiences-phase5-task41-knowledge-base.md). **Status: DRAFT for management review.** *Task 41.1 update: only four content decisions (B1, B3, B4, B5) genuinely block launch; see [the reconciliation](experiences-phase5-task41-1-reconciliation.md). All other items here are handled by the team-confirms reply and are deferred.* Nothing in this register is an approved offering, price, inclusion or policy.

**How the future concierge uses this register:** every item below has a **safe default reply**. Until management resolves an item, the concierge says only what is already published, names what is not published, and offers to prepare a WhatsApp question. It never fills a gap. Each resolved item becomes a verified knowledge-base entry with an owner and a review date.

**Priority:** **P1** blocks accurate price or inclusion answers; **P2** blocks good recommendations; **P3** polish.
**Owner:** the role that must answer. The named person is for management to assign.

---

## A. Journey inclusion lines with no catalogue record (proposed records, all UNVERIFIED)

The brief lists four. The existing clarification register (Q-PACKAGE-ITEMS) actually lists **six**; the extra two are partly covered by the catalogue and are included here so nothing is silently dropped.

Every proposed record below has **all commercial fields empty** (name only, as published). None is shown to guests as an offering.

| ID | Journey | Published wording | Where published | Catalogue status |
|---|---|---|---|---|
| **U-01** | Wellness Escape | Guided yoga & meditation | `experiences.html` journey card; [experiences-data.js:127](../js/experiences-data.js#L127) | No record |
| **U-02** | Romance Journey | Private cave dinner | journey card; data line 136 | No record |
| **U-03** | Romance Journey | Rooftop stargazing + jacuzzi | journey card; data line 137 | No record |
| **U-04** | Ultimate Rwanda | Full wellness programme | journey card; data line 152 | No record |
| **U-05** | Family Discovery | Movie room + **game room** | journey card; data line 142 | Movie room has a record; **game room has none** |
| **U-06** | Ultimate Rwanda | Gorilla trek + **cultural immersion** | journey card; data line 151 | Gorilla trek has a record; **cultural immersion has none** |

### Proposed record template (identical for U-01 to U-06; fields stay empty until management answers)

```
status: UNVERIFIED (awaiting management approval)
name (as published): ...
type: experience | facility | meal | programme | other   <- unknown
offered to: journey guests only | all in-house guests | other   <- unknown
price: unavailable      price basis: unavailable      duration: unavailable
schedule / hours: unavailable       location: unavailable
conditions: unavailable             booking mode: unavailable
included in the journey's nightly rate: unknown
approved guest-facing wording: none
owner: TO BE NAMED     last reviewed: never
```

### Evidence found elsewhere in the project (not proof; for the owner's reference)

| ID | What other pages say | What does not match |
|---|---|---|
| U-01 yoga | `index.html` line 2194 and the journey description: "Yoga in the mist". [stay.html](../stay.html) room comparison (line 1995): **Yoga is ✕ for Standard, King, King Volcano, King Pool and ✓ only for Deluxe and Executive**; room data lists "Yoga Access" for those two. | The Wellness Escape says "King or Deluxe Room", but King rooms are shown **without** yoga. Class vs facility, schedule, instructor and price are not stated anywhere. |
| U-02 cave dinner | Journey card and description ("Cave dinner") only. No other page in the project mentions it. | Cave Café is "coffee and spirits, à la carte" in the catalogue, not a dinner service. |
| U-03 rooftop stargazing | Journey card only; the description says "Jacuzzi under open sky". The word "rooftop" appears nowhere else in the project. | The catalogue's jacuzzi is the "outdoor jacuzzi facing the volcanoes" at the pool. A rooftop jacuzzi is not documented. |
| U-04 full wellness programme | Not defined anywhere. stay.html line 1799 says Deluxe/Executive guests get "yoga, massage chair, sauna and full wellness facilities". | Catalogue wellness items are priced separately (sauna from $25 per session, massage from $30). Whether the programme bundles them is unknown. |
| U-05 game room | stay.html matrix line 1992: **Gaming ✓ for King Room and above, ✕ Standard**. Line 1792: "kids movie room and gaming with the Deluxe". | "Gaming" appears to be an **in-room amenity**, not a "game room". Not confirmed. |
| U-06 cultural immersion | Five cultural experiences (Community Visits, Cultural Performances, Sawa, Sooko, Ikirenge) were once linked to this journey and the links were removed as unverifiable (Q-ULTIMATE-GENERIC). | Which items form the "cultural immersion" is unknown. |

### Decisions needed for each (U-01 to U-06)
1. Is it real and available today? (yes / no / planned)
2. Is it a separate experience, or only part of that journey?
3. Is it included in the journey's nightly rate, or priced separately? If separate: price and basis.
4. Who can have it (journey guests only? any in-house guest?), and any age, fitness or group limits.
5. Schedule, duration and place.
6. The exact wording the concierge may use (one sentence).
7. If it is **not** offered: remove or reword it on the journey card (this is a website content change for a later task; the concierge is never to describe it in the meantime).

**Safe default reply (all six):** "That line is part of the journey description. The details are confirmed by the Grotta team, and I can add the question to your WhatsApp message."
Owner: **Management / journey owner.** Priority: **P1** for U-01 to U-04, **P2** for U-05 and U-06.

---

## B. The 21 open question codes in the catalogue

Counted from the `issues` fields in [experiences-data.js](../js/experiences-data.js): **21 distinct codes on 35 of 42 records.** Question text is from [experiences-phase1-audit.md](experiences-phase1-audit.md) section 8 (the register of record).

| Code | Records | Question | Priority | Safe concierge behaviour until answered |
|---|---|---|---|---|
| Q-PRICE-BASIS | 20 | Per person or per group (and what is included) for each paid price? | **P1** | States the published price only; says "per person or per group is confirmed by the team". |
| Q-CARD-PRICES-BLANK | 15 | Are the prices now shown on the 15 Beyond cards the intended public prices? | **P1** | States the published price with "the team confirms the final price". |
| Q-ULTIMATE-GENERIC | 5 | Which cultural, wellness and cuisine items make up Ultimate Rwanda? | P2 | Does not link these five items to the journey. |
| Q-INHOUSE-WORDING | 2 (pool & jacuzzi, gym) | Are day visitors allowed, and is it free for them? | **P1** | "Included for in-house guests." Says nothing about visitors. |
| Q-PETANQUE | 2 (Sport & Active, Pétanque) | Is pétanque free, or part of Sport & Active "from $15 per session"? | P2 | States Sport & Active's published price; does not price pétanque separately. |
| Q-NOT-IN-PLANNER | 2 (Cave Café, Photography Walks) | Should these ever appear in the planner? | P3 | Describes them; does not add them to a plan. |
| Q-CAVE-PRICE | 1 | Cave Exploration: free for in-house guests, or quoted? (Management confirmed "By Request", no price.) | **P1** | "On request; the team confirms." No price. |
| Q-CAVE-PKG | 1 | Cave Exploration is "subject to management approval" yet is named in two journeys. | P2 | "Listed in the journey; subject to availability and the team's confirmation." |
| Q-SAUNA-DURATION | 1 | Sauna session length: the card says "per session", the old planner said "1 hour". | P2 | "From $25 per session"; does not state a length. |
| Q-BONFIRE-PRICE | 1 | Bonfire Evenings: price or inclusion? | **P1** | "By arrangement; subject to weather, occupancy and prior arrangement." No price. |
| Q-SELECT-ROOMS | 1 | Which room types include the Movie Room? | P2 | "Included with select room types only." (See N-05: the stay page suggests Deluxe and Executive.) |
| Q-HERITAGE-HOURS | 1 | Is the drumming performance really daily? | P2 | Uses the published "Included for in-house guests"; does not promise a schedule. |
| Q-UBUTE-SPELLING | 1 | Ubute or "Ubunte"? | P3 | Uses the catalogue spelling "Ubute". |
| Q-BIGOGWE-NAME | 1 | Official name of the Bigogwe experience (description does not mention coffee). | P3 | Uses the catalogue name. |
| Q-GORILLA-PRICE | 1 | What does "$600+" cover (excluding permit)? | **P1** | "Published as $600+. The permit is not included. What the price covers is confirmed by the team." |
| Q-GM-PRICE | 1 | Golden Monkey Trek price (none published). | **P1** | "On request; permit cost is separate." |
| Q-EBIKE-OPERATOR | 1 | E-bike operator: management confirmed "external operators". New question: which inclusions (helmet, guide) are true? | P2 | "Coordinated through external operators; price and details confirmed on inquiry." |
| Q-PHOTO-LOCATION | 1 | Photography Walks: at the resort or beyond? | P2 | "The team confirms the location." |
| Q-PERFORMANCE-LOCATION | 1 | Cultural Performances: at the resort or beyond? | P2 | "The team confirms the venue." |
| Q-VIRUNGA-IMAGE | 1 | Photo on Virunga Experience is a gorilla image. | P3 (design) | n/a to the concierge |
| Q-CHOCOLATE-IMAGE | 1 | Photo on Chocolate Experience is a coffee image. | P3 (design) | n/a to the concierge |

**Register-only codes (not in the catalogue's `issues`, still relevant):** Q-PACKAGE-ITEMS (= section A above); **Q-EBIKE-INCLUSIONS** (which e-bike inclusions are true); **Q-RESPONSE-TIME** (the site must not promise one; confirm whether it ever may); **Q-PHOTO-PRICE** (Photography Walks price); **Q-EST-2024** ("Est. 2024" and "1hr with the gorillas": see N-09); **Q-DRUMS-IMAGE**; **Q-CONCIERGE-WIDGET** (shared widget's experience list disagrees with the catalogue). **Superseded:** Q-EMAIL (email removed); **Q-WA-NUMBER: CONFIRMED by management (+250 796 149 891), Task 43.** (Task 41.1 had flagged it unverified; that flag is withdrawn. `components.js` still carries a stale PLACEHOLDER comment on the same number: a separate issue.)

---

## C. Conflicts between pages, found in this task

The catalogue is authoritative for experience facts. The **stay page** is a different content source. Where it disagrees, the concierge must **not pick a side**; it says the team confirms.

| ID | Item | Catalogue / Experiences page says | Other page says | Why it matters | Priority |
|---|---|---|---|---|---|
| N-01 | Farm Experience | "Included for in-house guests", no room limit (data line 250) | stay.html matrix line 1993: **✓ only for Deluxe and Executive** | Do all in-house guests get it, or only some rooms? | **P1** |
| N-02 | Pool & Outdoor Jacuzzi | "Included for in-house guests" (data line 168) | stay.html line 1991: **Jacuzzi ✕ for Standard**, ✓ for all other rooms; pool listed for all | Can Standard Room guests use the jacuzzi? | **P1** |
| N-03 | Infra-red Sauna | Paid, "From $25 per session" (data line 173) | stay.html line 1997: "Sauna" ✓ **only for Executive**; data says "Sauna Access" | Is the Executive's sauna in-room, free access, or the same paid sauna? | **P1** |
| N-04 | Yoga | No catalogue record | stay.html: Deluxe and Executive only | See U-01 | P1 |
| N-05 | Movie Room | "Included with select room types only" (data line 244) | stay.html line 1994: "Kids Movie Room" ✓ Deluxe and Executive only | Probable answer to Q-SELECT-ROOMS, **but "Kids" movie room may not be the same room** | P2 |
| N-06 | Game room / Gaming | Journey: "Movie room + game room" | stay.html: "Gaming" for King Room and above | See U-05 | P2 |
| N-07 | Family Room | Family Discovery: "Family or Deluxe Room" | stay.html has **six** room categories (Standard, King, King Volcano, King Pool, Deluxe, Executive) and **no "Family Room"**; families are offered "connecting King Rooms, on request". The shared concierge widget lists a "Family Room". | Journey room options may not exist as named | P2 |
| N-08 | In-house vs membership | "Included for in-house guests" | `index.html` line 2033: a **Grotta Resort Membership** for "gardens, café, gym and more" | Suggests non-stay access exists. Terms unknown. Links to Q-INHOUSE-WORDING | P1 |
| N-09 | "1hr with the gorillas" | Shown as a stat on the Experiences page (line 909), **not in the catalogue**, flagged Q-EST-2024 | n/a | Gorilla viewing rules are set by the park, not Grotta. Not to be stated unless management confirms | P2 |
| N-10 | E-bike "guided or self-guided" | Page spread says "Guided or self-guided, at your own pace" (line 942); catalogue omits it; "guide and safety gear arrangements confirmed by our team" (line 945) | Q-EBIKE-INCLUSIONS | Page-only claim; not in the knowledge base | P2 |
| N-11 | Journey nightly rate | "Prices are nightly rates … a journey brings a selection of them together with your room. Ask the Grotta team to confirm exactly what each journey includes" (line 1120) | stay.html Deluxe room is "from $135" yet Family Discovery is "from $176", Wildlife Explorer "from $325" | Per room, per person, or per party? What is in the price (activities? meals?) | **P1** |
| N-12 | Cave Exploration | Highlights say "Expert guide included" and "Headlamps & safety equipment provided" yet price is "On request" and it is "for in-house guests, subject to … management approval" | Wildlife Explorer and Family Discovery list it as an inclusion | Included free, quoted, or by journey? | **P1** |
| N-13 | Pool towels and refreshments | Highlight: "Towels & refreshments provided" on a free experience | Not stated. (`events.html` line 1001 mentions towel rental and deposit for the Christmas Village, "to be confirmed".) | Are towels and refreshments free for in-house guests? | P3 |
| N-14 | Early breakfast | n/a | stay.html line 1835: "Early breakfast available for gorilla trekking guests ($35/adult · $18/child)" | Real commercial fact for trekkers; sits outside the catalogue | P2 |
| N-15 | Data quality: `duration` field | Holds true durations ("2 hours") **and** availability or booking text ("Open daily", "All day", "By arrangement", "Selected evenings", "With select rooms", "Per session") | n/a | The concierge must not read "Open daily" as published opening hours | P2 (data tidy-up, later task) |
| N-16 | "Open" booking mode | 13 records have `booking: open` ("no advance arrangement stated") | n/a | Must not be read as "no need to ask", nor as guaranteed availability | P2 |

---

## D. Information that does not exist anywhere in the project (policy gaps)

The concierge answers **none** of these until supplied and approved. For each, the safe reply is "That is confirmed by the Grotta team", plus an offer to prepare the WhatsApp question.

| ID | Missing information | Owner | Priority |
|---|---|---|---|
| G-01 | Opening hours and operating days for every resort experience; seasonal changes | Resort operations | **P1** |
| G-02 | Availability rules, advance-notice and lead times for "on request" and "advance arrangement" items | Resort operations | **P1** |
| G-03 | Deposits, payment methods, when payment is due, currency of payment | Finance | **P1** |
| G-04 | Cancellation, change and no-show policy; weather policy for outdoor items (only the bonfire has one) | Management | **P1** |
| G-05 | Discounts, child and infant pricing, group rates (only "group rates available" for the nature walk, no figures) | Management | **P1** |
| G-06 | Age, height, fitness, health and pregnancy limits per experience | Operations / safety | **P1** |
| G-07 | Group size minimums and maximums; private-booking terms | Operations | P2 |
| G-08 | Permit costs, rules and process (gorilla and golden monkey); what the "assistance" covers | Management / park liaison | **P1** |
| G-09 | Transfers to Volcanoes National Park and other Beyond locations; transport costs | Operations | P2 |
| G-10 | Accessibility and mobility information per experience | Operations | P2 |
| G-11 | Dietary needs and food allergies for dining experiences | Kitchen | P2 |
| G-12 | Who may use in-house experiences: day visitors, event guests, members (see N-08) | Management | **P1** |
| G-13 | WhatsApp: who answers, hours covered, language support, and whether a response time may ever be stated (the site makes **no** response-time promise) | Management | P2 |
| G-14 | Languages the concierge should support (English only at launch) | Management | P3 |
| G-15 | Check-in and check-out times, pets, smoking, Wi-Fi and similar stay policies (stay page has none of these) | Front office | P3 (outside Experiences) |
| G-16 | Cave Spa: concept, opening timeline | Management | P3 |
| G-17 | Names: owner of the knowledge base, reviewer, review frequency | Management | **P1** |
| G-18 | Whether the **Christmas Village** event experiences may be mentioned by the concierge (a separate page with its own "to be confirmed" items) | Management | P3 |

---

## E. Decision sheet (one page for management)

| # | Decision | Recommended default | Unblocks |
|---|---|---|---|
| 1 | Name an owner and review rhythm for the knowledge base (G-17) | Catalogue owner + a quarterly review date | Everything |
| 2 | Confirm **price basis** (per person / per group / per session / per night) for the **20 paid items** that lack one (Q-PRICE-BASIS) | Supply a basis for each; where unknown, "On request" | Accurate price answers |
| 3 | Confirm the 15 "card prices" are the intended public prices (Q-CARD-PRICES-BLANK) | Confirm, or switch the unsure ones to "On request" | Accurate price answers |
| 4 | Gorilla "$600+" and Golden Monkey: what is covered; permit handling (Q-GORILLA-PRICE, Q-GM-PRICE, G-08) | Describe in one approved sentence each | Wildlife recommendations |
| 5 | Journeys: what the nightly rate covers and its basis (N-11), and the six unverified lines (U-01 to U-06) | Approve a short written inclusion list per journey | Journey recommendations |
| 6 | Resolve the stay-page conflicts N-01 to N-03 and N-08 (who gets farm, jacuzzi, sauna; membership) | One sentence each | In-house inclusion answers |
| 7 | Approve safe-reply wording for items G-01 to G-06 (hours, lead times, payment, cancellation, discounts, age limits) | Keep "the team confirms" until real policy is supplied | FAQ coverage |
| 8 | Confirm the WhatsApp response-time position (G-13) | Keep "no promise" | Honest hand-off copy |
| 9 | Decide whether stay-page facts (rooms, breakfast, extra-person charge) may be used by the concierge | **No for launch.** Experiences only | Scope control |
| 10 | Approve this knowledge-base draft after the above | Sign-off recorded with a date | Task 42 |

# Grotta Journal — Content Research & Source Audit

**Phase 1 research report** · Prepared 30 October 2026 · Research only: no website files, assets or Journal pages were changed.

Companion document: [journal-asset-inventory.md](journal-asset-inventory.md) (photography/video catalogue and provenance).
Contact sheets: [journal-research/contact-sheets/](journal-research/contact-sheets/).

### Status labels used throughout

| Label | Meaning |
|---|---|
| **VERIFIED** | Stated in the latest approved source for that topic and not contradicted by a higher source. |
| **NEEDS CONFIRMATION** | Appears in a source, but the source is unapproved, internal-only, internally inconsistent, or the claim cannot be checked from the files. |
| **OUTDATED / CONFLICTING** | Contradicted by a newer or higher-ranked source, or two sources of equal rank disagree. |
| **NOT FOUND** | No source in either project or the supporting documents. |

---

## ⚠️ Critical findings to read first

1. **The Christmas scene imagery is not photography.** The wide Christmas images used on the Christmas page *and in the published Journal article/hero* (`grotta-xmas-village-*.webp`, `grotta-xmas-pool-*.webp`, `herochristmas.jpg`, `hero-lounge.jpg`, `pool-night.jpg`) are AI-generated or AI-composited visualisations. Two source files carry OpenAI C2PA "trainedAlgorithmicMedia" credentials (`christmas-lounge-pillow-trees.png`, `christmas-poolside-candles.png`); the village/pool webps derive from `hf_20261009_*.png` files with an AI-tool naming pattern and no camera data. The Village opens 18 December 2026, so no real photography of the decorated Village can exist yet. The current Journal article's alt text and captions describe these scenes as real ("The pool at dusk, dressed for the season"). **This needs a decision before the article is promoted** (see §8, Q1).
2. **`highlands.jpg` (used in the Journal listing and article) is unverified.** It has no camera metadata, and an identical-size file, `snowimage.png`, carries an OpenAI AI-generation credential. It may be an export of an AI-edited image.
3. **The approved Christmas reference has blank approval signatures.** *Authoritative Master Reference v4.0* is the controlling source, and its own text marks the commercial rules as CONFIRMED. However, the approval register and final sign-off tables are unsigned in the copy on file.
4. **The production domain is established**: the main site's `htaccess` forces HTTPS and the non-www host `grottaresort.rw`. This settles the canonical/OG domain question from the Journal build, but it's unconfirmed whether the Christmas project (and the Journal) will be served from that domain or a subdomain.
5. **Room rates disagree across four sources** (website $115–$260; rate sheet $105–$233 plus a **+$100 Christmas surcharge**; STO sheet; package brief). Don't quote room prices in Journal articles until management confirms (§8).
6. **Main-site testimonials appear to be placeholders.** The same three names (Sarah K., Marcus A., Yuki M.) appear across events and retreats, one is dated to an event that hadn't happened yet, and the June 2026 *Pending Notes* ask for placeholder reviews to be removed. **Never quote them in the Journal.**

---

## 1. Source audit

### 1.1 Projects inspected

| Project | Path | Notes |
|---|---|---|
| Christmas project | `C:\xampp\htdocs\grottachristmas` | `index.html`, `events.html` (Christmas Village page), `stay.html`, `blog.html`, `blog/christmas-at-grotta.html`, `js/components.js`, `js/main.js`. Git history (Sept–Oct 2026) inspected. No documents are stored in the project. |
| Main website | `C:\xampp\htdocs\grotta` | 15 pages + 5 menu pages: `index, stay, experiences, caves, dining (Spaces), packages, families, wellness, events, retreats, retreat-booking, membership, weddings, faq, booking`, `menu/{restaurant, cave-cafe, garden-cafe, cocktail-bar, cigar-lounge}`. `htaccess`. Last commit 22 Jul 2026, with uncommitted edits to dining/events/stay. |
| Supporting documents | `C:\Users\quent\Downloads\` | No master plan was found in either project. The approved Christmas documents and resort operating documents are in Downloads (listed below). They were read only and not copied or modified. |

### 1.2 Documents inspected, ranked by the required hierarchy

| Rank | Document | Date | Status / use |
|---|---|---|---|
| **1 — Approved operational (Christmas)** | `Grotta_Christmas_Village_2026_Authoritative_Master_Reference_v4.0.pdf` | Issued 30 Sep 2026 (file 2 Oct) | **Controlling source** for all Christmas facts. Declares itself the "single source of truth"; confirmed decisions override earlier documents. ⚠ Header also reads "Version 3.3 \| 30 September 2026", and the approval/signature tables are blank. |
| 1 — supporting | `Grotta_Christmas_Village_2026_Master_Plan_v3.1.pdf` / `.docx` | 30 Sep 2026 | Superseded by v4.0 wherever they differ. Still useful for detail v4.0 doesn't repeat (Elf's Bar *upstairs*, children's pool = *former jacuzzi*, cave route *toward resort entrance*, towel fee). |
| 2 — Approved public copy (Christmas) | `Grotta_Christmas_Village_2026_Website_FAQ_v3.pdf` | 30 Sep 2026 | Matches v4.0. Its own approval table marks the towel deposit and official contacts/booking links as **Pending**. |
| 2 — Live Christmas page | `grottachristmas/events.html` | Last commit 5 Oct 2026 | Matches v4.0 and the FAQ (checked line by line). Omits the towel fee. |
| 4 — Historical | `Grotta_Christmas_2026_Website_Event_Page_Developer_Handoff.pdf` | 9 Sep 2026 | **OUTDATED.** Different dates, a "Christmas Market", "Bunny Kingdom", "live music, choirs, cultural performances". Don't use. |
| 1 — Resort operations | `room-rates-usd.pdf` and `room-rates-usd (1).pdf` | 19 Oct 2026; valid 24/09/2026 → 17/09/2028 | Newest room-rate source, but the two copies disagree on room names (see §3.2). Internal. |
| 1 — Resort operations | `GROTTA_RESORT_Tour_Operator_Rates.xlsx` | 16 Jun 2026 | Confidential STO rates, room inventory, child policy, free amenities, T&Cs. **Internal — not for publication.** |
| 1 — Resort operations | `GROTTA_RESORT_ACTIVITIES_PRICE_LIST.xlsx` | 16 Jun 2026 | In-house and out-house activity prices. |
| 3 — Internal brief | `Grotta_rooms_packages.pdf` ("Completed Package, Pricing & Website Content Brief") | 9 Jun 2026 | Room inventory, OTA reference rates, package logic. The Musanze partner list is "intentionally left as a working section". |
| 3 — Internal | `Grotta_Resort_Website_Pending_Notes.docx` | 22 Jun 2026 | Management's corrections to the main site. Several still aren't applied, so it identifies over-promised claims. |
| 3 — Internal | `GROTTA RESORT.pdf` ("Master Operating System V4") | May 2026 | Concept/strategy document (experience vision, sales scripts). **Aspirational, not operational facts.** |
| 3 — Menus | `GROTTA RESORT ALA CARTE MENU.pdf` (28 Sep 2026), `NEW GROTTA RESORT MENU.pdf`, `Grotta Signature.pdf` | Sep–Oct 2026 | Real restaurant menu (RWF prices). The website's `menu/*.html` pages **don't match** these (see §3.4). |
| 3 — Strategy | `Grotta_SEO_Strategy.docx`, `Grotta_Resort_SEO_Strategy_and_Outreach_Plan.docx` | 1 Sep 2026 | Keyword architecture and content-hub topics (useful for article planning). |
| ✖ — Not Grotta | `GROTTARESORT_CURATED_EXPERIENCES.pdf` | 22 Jul 2026 | A brochure by **Beyond the Gorillas Experience** (third-party operator) written for **Meza Malonga**, not Grotta. Twin Lakes activities and prices. **Background only; never present as Grotta experiences.** |
| — | `Grotta_Resort_Knowledge_Base_Blueprint 1.pdf` | Sep 2026 | No extractable text. |
| — | `Grotta Resort Digital Concierge Privacy Policy and Terms of Service 1.pdf` | Oct 2026 | Not relevant to Journal content. |

Not inspected (out of scope or very large archives): `Grotta New Code.zip`, `grotta phase 2.zip`, `grotta resort web.zip`, `grotta nmp.zip`, the print catalogue PDF (37 MB, image-only), the poster and menu-design PDFs.

---

## 2. Christmas Content Facts

**Primary source:** *Authoritative Master Reference v4.0* ("MR4"). Page numbers refer to the PDF. "FAQ3" = *Website FAQ v3*; "MP3.1" = *Master Plan v3.1*; "EV" = `grottachristmas/events.html`.

### 2.1 What it is

| Fact | Status | Source |
|---|---|---|
| Name: **Grotta Christmas Village 2026**; public campaign brand on the website: **Christmas at Grotta** | VERIFIED | MR4 p.1; EV `<title>` |
| "A festive destination experience at Grotta Resort in Musanze, bringing together Christmas lights, seasonal food, live entertainment, family activities, cinema, crafts, photo moments, the Mini Farm and Bunny Village, swimming, sports and festive accommodation." | VERIFIED (approved public wording) | FAQ3 §1 p.1; EV FAQ |
| Day visitors and hotel guests can both attend | VERIFIED | FAQ3 §5; MR4 p.3 |
| Operated by Grotta Resort; marketing by TODO Growth (internal, don't publish) | VERIFIED (internal) | MR4 p.13 |

### 2.2 Dates and hours

| Fact | Status | Source |
|---|---|---|
| **18 December 2026 – 10 January 2027**, open **every day** | VERIFIED | MR4 p.2, p.14 |
| **12:00 PM – 10:00 PM** daily (ten-hour public day) | VERIFIED | MR4 p.2, p.14 |
| Open on **24 & 25 Dec, 31 Dec and 1 Jan**: high-demand dates, so plan ahead and arrive early | VERIFIED | MR4 p.9; FAQ3 §1 |
| "Decoration season 10 Dec 2026 – 20 Jan 2027 / Peak village 20 Dec – 10 Jan" | **OUTDATED** | Developer Handoff p.1–3 |
| "Christmas Theme Celebrations… a month of festive weekends… cultural nights" | **OUTDATED** | `grotta/events.html` (main site) |
| Daily attendance capacity / stop-sale trigger | **NOT FOUND** (approval required) | MR4 p.2, p.21 |
| Entertainment timetable (caroling, cinema, stage, EZfun) | **NOT FOUND** (approval required) | MR4 p.2, p.6 |

### 2.3 Tickets and what the ticket includes

| Fact | Status | Source |
|---|---|---|
| One public ticket price: **RWF 50,000** | VERIFIED | MR4 p.2, p.14 |
| **Adults and children pay the same.** No reduced child or infant price | VERIFIED | MR4 p.2, p.6, p.11; FAQ3 §2 |
| Ticket = **RWF 30,000 consumable credit** (loaded to QR wristband) + **RWF 20,000 access value** | VERIFIED | MR4 p.2, p.14 |
| Payment verified at the **Sales Pavilion**; a unique **QR wristband** is issued | VERIFIED | MR4 p.3, p.5; FAQ3 §2 |
| Payment method at cashier/top-up booths: **Mobile Money** (MP3.1). MR4 refers to "MoMo verification". Card/cash at the cashier isn't stated | NEEDS CONFIRMATION (which methods the Sales Pavilion accepts) | MP3.1 p.2; MR4 p.5 |
| Online/advance ticket purchase | **NOT FOUND**. No ticketing URL exists. FAQ3 marks "official contacts and booking links" Pending | FAQ3 p.6 |

### 2.4 Food and beverage credit arrangements

| Fact | Status | Source |
|---|---|---|
| All purchases are deducted from the QR wristband; **vendors take no cash, Mobile Money or card directly** | VERIFIED | MR4 p.2, p.7 |
| Top-ups only at authorised cashier/top-up booths, payment verified first | VERIFIED | FAQ3 §2 |
| **Maximum wristband balance RWF 1,000,000** | VERIFIED | MR4 p.2, p.14 |
| Balance shown before and after each deduction | VERIFIED | MR4 p.3; FAQ3 §2 |
| **Verified remaining balance refundable at the end of the visit**, at the authorised refund point | VERIFIED | MR4 p.2, p.7, p.14 |
| Lost wristband: report immediately; blocked; verified balance transferred after investigation | VERIFIED | MR4 p.2; FAQ3 §2 |
| Credit can't be used to enter on another day (re-entry is same day only) | VERIFIED | MR4 p.2 |
| **Outside food and drinks strictly prohibited** | VERIFIED | MR4 p.2, p.7, p.14 |
| Final menus, item prices, allergens | **NOT FOUND** (approval required) | MR4 p.2, p.21 |

### 2.5 Village attractions: the 18-zone guest journey

All VERIFIED as the approved guest journey (MR4 p.5; FAQ3 §3). Map correction (MR4 p.4): **caroling bands, not a carousel**, are immediately left of the entrance.

| # | Zone | What guests do | Extra detail (source) |
|---|---|---|---|
| 1 | Sales Pavilion | Ticketing, wristbands, top-ups, information, refunds | Rain cover (MR4) |
| 2 | Caroling bands | Live festive welcome | Left after entry (MP3.1) |
| 3 | Grotta Christmas Hotel | Resident check-in, free Village validation | Right after entry; "first photo corner" (MP3.1) |
| 4 | Frosted Restaurant | À la carte dining | — |
| 5 | Santa's Office | Children write and post letters | — |
| 6 | Elf's Bar | Alcohol, hot wine, hot chocolate | **Upstairs** (MP3.1); age checks |
| 7 | Pool area | Swimming, towel rental | Lifeguard (MR4) |
| 8 | Children's pool | Supervised children's water area | **The former jacuzzi** (MP3.1) |
| 9 | Sports cluster | Gym, pickleball, football, volleyball | — |
| 10 | Children's playground | Family free play | — |
| 11 | North Pole Cinema & activity tent | Cinema, small stage, EZfun crafts and interactive digital games | — |
| 12 | Cinema concessions | Popcorn, cotton candy | — |
| 13 | Outdoor food cluster | Waffles (Waffle Elf House), BBQ, pilau, hot wine | MR4 p.7 |
| 14 | Bouncy castle & Nativity | Active play; photo/reflective area | — |
| 15 | Mini Farm & Bunny Village | Animal viewing and feeding | Handwashing (MR4) |
| 16 | Cave route | Guided route | **Toward the resort entrance**; one-way flow (MP3.1, MR4 p.17) |
| 17 | Grinch area & photobooth | Themed finale and photos | Consent notice (MR4) |
| 18 | Exit caroling | Closing festive moment | — |

- **EZfun** is the confirmed partner for children's crafts and interactive digital games (VERIFIED, MR4 p.6). Whether EZfun activities are included or deducted from credit is **NOT FOUND** (MR4 p.6, "pricing treatment" to finalise).
- The **village map** illustration (`grottachristmas/images/village-map.png`) is the "approved public map" visual reference, but MR4 p.4 says real entrances, exits, first-aid, refund points etc. must be verified before publication. The live page marks 13 of the 18 zones on the map. Treat the map as **illustrative**.
- "Christmas Market", "Bunny Kingdom", "cultural performances", "choirs", "handcrafted gifts" are **OUTDATED** (Developer Handoff) and must not be used.

### 2.6 Family and children's experiences

| Fact | Status | Source |
|---|---|---|
| Family-friendly. Children supervised by a parent/caregiver unless an activity is formally supervised | VERIFIED | FAQ3 §6 |
| Santa's Office, playground, cinema, EZfun crafts/digital games, bouncy castle, Nativity, Mini Farm & Bunny Village, children's pool | VERIFIED | MR4 p.5; FAQ3 §3 |
| Age suitability, capacity and caregiver rules per activity: "communicated on-site" | VERIFIED (as a statement); details NOT FOUND | FAQ3 §3 |
| Children's water, bouncy castle, cave and animal activities need safety sign-off before go-live | VERIFIED (internal) | MR4 p.11 |

### 2.7 Hotel guest arrangements

| Fact | Status | Source |
|---|---|---|
| **Resort guests receive complimentary Village access**; they don't buy the public ticket | VERIFIED | MR4 p.2, p.14; FAQ3 §5 |
| **Credit is not included.** Residents load/top up their own wristband before buying | VERIFIED | MR4 p.2, p.7 |
| Separate resident verification route and check-in at "Grotta Christmas Hotel" | VERIFIED | MR4 p.3, p.5 |
| **Christmas room surcharge: +$100 per room/night** on top of base/OTA rates (rate sheet "Xmas" columns) | NEEDS CONFIRMATION. Internal rate sheet; the date window for "Xmas" pricing isn't stated | `room-rates-usd.pdf` |
| Festive-period minimum stays / premium pricing "may apply" | VERIFIED (as general policy wording) | `grotta/stay.html`, `faq.html` |

### 2.8 Parking and visitor access

| Fact | Status | Source |
|---|---|---|
| **Hotel guests park inside the hotel grounds; Village day visitors use the designated external Village parking**; follow marshals and signs | VERIFIED | MR4 p.2, p.4, p.14 |
| Controlled drop-off point | VERIFIED (internal operating rule) | MR4 p.4 |
| **Same-day re-entry** with the same wristband; **not on another day** | VERIFIED | MR4 p.2, p.14 |
| Directions / official map link / accessibility routes | **NOT FOUND** ("to be published once confirmed") | FAQ3 §1; EV |

### 2.9 Booking and reservation instructions

| Fact | Status | Source |
|---|---|---|
| Rooms: verified booking engine `https://live.ipms247.com/booking/book-rooms-grottamusanze` (used site-wide) | VERIFIED (link in use) | `index.html`, `events.html`, `stay.html` |
| Village tickets: bought at the Sales Pavilion on arrival. No advance/online ticket channel exists | VERIFIED (by absence) / NEEDS CONFIRMATION whether advance sales will open | MR4 p.3; FAQ3 p.6 |
| "Advance planning strongly recommended" for high-demand dates | VERIFIED | FAQ3 §7 |
| WhatsApp number in `js/components.js` (`250796149891`) | **NEEDS CONFIRMATION**. Marked "PLACEHOLDER" in code | `grottachristmas/js/components.js:479` |
| Reservations email `info@grottaresort.rw` | VERIFIED on main site; NEEDS CONFIRMATION for Christmas enquiries | `grotta/faq.html` |

### 2.10 Restrictions and visitor information

| Fact | Status | Source |
|---|---|---|
| Outside food and drink prohibited | VERIFIED | MR4 |
| Alcohol only at designated outlets; age verification | VERIFIED | FAQ3 §4; MR4 p.7 |
| Pool access subject to capacity, supervision and safety rules | VERIFIED | FAQ3 §3 |
| **Pool towels: RWF 5,000 fee + refundable deposit** (deposit amount Pending) | VERIFIED fee (MP3.1, FAQ3); deposit NOT FOUND | MP3.1 p.2, p.7; FAQ3 §3 |
| Rain: some activities may be adjusted, paused or moved | VERIFIED | FAQ3 §6 |
| Allergies: ask the outlet. Final allergen information being completed | VERIFIED | FAQ3 §4 |
| Lost property/help: Sales Pavilion, support desk or Reception | VERIFIED | FAQ3 §6 |

### 2.11 What makes it different (supportable claims only)

- A Christmas village set in **an operating resort in the volcanic highlands of Musanze**, with the guest journey **ending underground on a guided route through the resort's volcanic cave** (MR4 zone 16). That's the strongest verifiable differentiator.
- **One ticket covers entry plus RWF 30,000 to spend**, with a refundable remaining balance. A simple, transparent model.
- **Stay-the-night option:** resort guests enter free.
- **Pool, sports and a Mini Farm alongside festive dining**: an unusual mix for a Christmas event.
- ✖ Don't claim "the first", "the largest", "like no other in Rwanda", snow, or specific performers. None are supported.

### 2.12 Christmas content: approved vs pending (summary)

Pending items that must **not** appear in an article: capacity/stop-sale, final menus and prices, entertainment and EZfun timetables, EZfun pricing treatment, towel deposit amount, official contacts and booking links, directions/map link.

---

## 3. Verified resort information (main website + operational documents)

The main website is rank 3 in the hierarchy. Where operational documents or the *Pending Notes* contradict it, the website claim is downgraded.

### 3.1 Positioning and brand messaging (usable tone, not facts)

- Official brand: **"Grotta Resort"** (not "Grotta" alone, per Pending Notes).
- Core line: *"A World Beneath and Beyond — The gateway to experiencing Northern Rwanda. Caves. Volcanoes. Adventure. Wellness. Discovery."* (`index.html`)
- *"You're not staying on the edge of adventure, you're staying inside it."*; *"More than a place to stay."*; *"Northern Rwanda. Fully experienced."*
- Footer: *"A luxury highland resort in Musanze, Rwanda — combining volcanic caves, premium accommodation, fine dining, wellness, and unforgettable experiences."* (`components.js`)

| Claim | Status | Source |
|---|---|---|
| Located in Musanze, Northern Rwanda | VERIFIED | all sources |
| "**2 km from Volcanoes National Park**" | NEEDS CONFIRMATION (website and SEO doc only; not independently measured. Also stated elsewhere as "minutes from the park entrance") | `index.html`, `stay.html`, `experiences.html`, SEO strategy |
| "Est. 2024" | NEEDS CONFIRMATION | `experiences.html` hero |
| "There is nothing else like the Grotta Resort cave in Northern Rwanda" | NEEDS CONFIRMATION (marketing claim) | `index.html` |
| Cave "150 m into the earth", "3 distinct zones", "formed over millennia" | NEEDS CONFIRMATION (Zone C "Deep Cave" is future / under review) | `index.html`, `caves.html` |

### 3.2 Rooms

**Room count: 26 rooms** (VERIFIED by several sources). **The category breakdown is CONFLICTING:**

| Source | Breakdown |
|---|---|
| `grotta/faq.html`, `Grotta_rooms_packages.pdf` | Standard 3 · King 6 · King Volcano View 3 · King Pool View 6 · Deluxe 6 · Executive 2 (= 26). Family Room = two combined doubles (FAQ). The packages brief instead lists "Family 3" |
| `grotta/stay.html` | "26 Rooms & Suites · **7** Room Categories" (counts Family as a category) |
| `GROTTA_RESORT_Tour_Operator_Rates.xlsx` | 1 Executive Suite · 3 Junior Suites · 3 Pool-side Cabanas · 1 Family Room · 9 Standard · 9 Twin (= 26) |
| `room-rates-usd.pdf` (19 Oct 2026) | Lists King, Standard, **Ubuki Cottage**, Executive Suite, **Junior Suite**, Deluxe, King Pool View, King Volcano View. Its duplicate copy lists **Family Room** instead of Ubuki Cottage/Junior Suite |

**Room descriptions on `stay.html`** (rank 3; use descriptions cautiously):

| Room | Size | Guests | Website description highlights | Status |
|---|---|---|---|---|
| Standard | 32 m² | 2 | Local stone, reclaimed wood, floor-to-ceiling windows, king bed, rain shower, garden view | Description NEEDS CONFIRMATION; photos exist (`standard.JPG`, DSC035xx) |
| King Room | 44 m² | 2 | Oversized king, lounge area, minibar | NEEDS CONFIRMATION |
| King Volcano View | 48 m² | 2 | Volcano panorama, private terrace, soaking tub | NEEDS CONFIRMATION |
| King Pool View | 48 m² | 2 | Pool view, private terrace, soaking tub | NEEDS CONFIRMATION |
| Family (configuration) | 55 m² | 4 | Two combined double rooms | VERIFIED as a configuration (FAQ) |
| Deluxe | 64 m² | 3 | Stone bath, separate lounge, "premium bar" | **"Premium bar" — OUTDATED** (Pending Notes: remove) |
| Executive | 120 m² | 4 | "Private pool, butler service, 2 bedrooms" | **Private pool and butler — OUTDATED** (Pending Notes: remove). Also self-contradictory: text says "one bedroom", features say "2 Bedrooms" |

**Included with every stay** (VERIFIED: `stay.html`, `faq.html`, `packages.html`, packages brief): daily highland breakfast, swimming pool, gym, guided property tour, complimentary car cleaning; **bonfire available subject to weather, occupancy and prior arrangement** (the approved softened wording). FAQ adds Wi-Fi, AC, in-room safe, smart TV, bathrobes (NEEDS CONFIRMATION).

**Jacuzzi access:** King Volcano View, King Pool View, Family, Deluxe (and Executive per the comparison table); not Standard or King Room (VERIFIED, FAQ). ⚠ During the Christmas Village the jacuzzi becomes the children's pool (MP3.1), so don't promote jacuzzi access in Christmas content.

**Check-in 2:00 PM / check-out 11:00 AM** (VERIFIED, `faq.html`). **Booking-engine cancellation:** free up to 72 h before arrival; one-night charge within 72 h; no-show charged in full (`booking.html`). The FAQ says "typically 48–72 hours", so this is CONFLICTING.

**Rates: CONFLICTING. Don't publish.**

| Category | Website (BB) | Packages brief OTA | Rate sheet base (24/09/2026–17/09/2028) | Rate sheet Christmas |
|---|---|---|---|---|
| Standard | $115 | $115 | $105 | $205 |
| King | $130 | $130 | $120 | $220 |
| King Volcano / Pool View | $136 | $136 | $125 | $225 |
| Family | $176 | $176 | $233 (one copy only) | $333 |
| Deluxe | $210 | $210 | $135 | $235 |
| Executive | $260 | $260 | $233 | $333 |

Meal plans (website): HB +$45 adult / +$23 child; FB +$90 / +$45; early breakfast for gorilla trekkers $35 / $18 (NEEDS CONFIRMATION). STO child policy: 0–6 free sharing, 7–12 at 50%, above 12 full rate (internal, NEEDS CONFIRMATION before publication).

### 3.3 Activities and experiences

**In-resort (rank 3 + activity price list):**

| Experience | Detail | Status |
|---|---|---|
| **Cave exploration** | Guided, 1–2 h; "available by request for in-house guests, subject to safety, availability and management approval" | **NEEDS CONFIRMATION.** `caves.html` says the Scenic Cave Walk (16 min) and Adventure Route (up to 1 h, max 8) are "**Not currently open for guest booking**". FAQ describes both as bookable. Pending Notes: "not commercialised yet". CONFLICTING |
| Cave Café | Coffee "among stone walls" | VERIFIED as existing; **hours CONFLICTING**: 10 AM–6 PM (`caves.html`) vs 10 AM–10 PM (`faq.html`, `menu/cave-cafe.html`) |
| Swimming pool | Open daily, included, towels provided | VERIFIED |
| Outdoor jacuzzi | Volcano views | VERIFIED exists; inclusion varies by room |
| Infra-red sauna | Private sessions "from $25" | NEEDS CONFIRMATION. STO sheet says $50 (max 2); wellness sheet RWF 20,000. Sauna type: **infra-red** (Pending Notes; `wellness.html` still says "traditional", OUTDATED) |
| Gym | Open daily, included | VERIFIED |
| Pickleball, pétanque, mini football, sand volleyball | Equipment provided | VERIFIED exist (camera photos of court and sand pitch exist) |
| Massage | From $30 / 60 min | VERIFIED (activity price list) |
| Aqua aerobics | $4 / 45 min | VERIFIED (price list) |
| Garden BBQ | $40 pp, evening | VERIFIED (price list) |
| Live cooking | $25 pp, 2 h | VERIFIED (price list) |
| Sip & Paint | $15 pp (price list); $35 max 20 (STO) | CONFLICTING price |
| Farm experience | Collect eggs, meet animals, 1 h morning; included with Family/Deluxe/Executive | VERIFIED exists (camera photos of cows); inclusion per room NEEDS CONFIRMATION |
| Bonfire evenings | Selected evenings, subject to weather, occupancy, arrangement | VERIFIED (softened wording) |
| Movie room | Included with select rooms | NEEDS CONFIRMATION |
| Yoga | Deluxe/Executive inclusion; "yoga in the mist" | NEEDS CONFIRMATION |
| Traditional games: Igisoro, Agati, Ubute, Agapira, Ikibariko | By arrangement, included | NEEDS CONFIRMATION (images for these are stock/AI) |
| Nursery, Teen game room | `families.html` | **CONFLICTING.** `dining.html` lists the Teenager Gaming Room as "Coming soon / not yet open" |
| **Cave Spa / Spa & Wellness Center** | Future concept | **NOT AVAILABLE.** "Opening 2025" on `wellness.html` is OUTDATED; `dining.html` says "Opening 2027"; `experiences.html` says "under review". Never imply it exists |

**Dining (rank 3):** The Restaurant: dinner from 6 PM, à la carte, Rwandan/regional comfort food, pasta, pizza (VERIFIED). Evening Lounge/Cocktail Bar from 5 PM (VERIFIED). Garden Café 7 AM–3 PM (`menu/garden-cafe.html`, NEEDS CONFIRMATION). Cigar Lounge "by invitation" (NEEDS CONFIRMATION). Outside food not permitted, except celebration cakes by arrangement (VERIFIED, FAQ).

### 3.4 Menu discrepancy (important for any food article)

The real restaurant menu (`GROTTA RESORT ALA CARTE MENU.pdf`, 28 Sep 2026) lists dishes such as **Grotta Signature Salad (16,000), Grotta-style fish/chicken/pork (29,000), Steak & Fries (28,500), Pan-seared Tilapia (24,500), Agatogo (20,000), Beef Boilo (25,000), Ubugali & Isombe (22,500), whole baked tilapia family platter (60,000)**, pizzas, pasta and a kids' corner (all RWF).
The website menu pages (`menu/restaurant.html`, `cave-cafe.html`, `cocktail-bar.html`) list aspirational items that **don't appear in the real menu** ("cave-aged whisky", "stone-pressed tuna", "duck confit en croûte", "cave-aged cheese"). Treat them as **OUTDATED / unverified**. Use the PDF menu for any food content, and still confirm current availability.

### 3.5 "Beyond Grotta" experiences (rank 3, all by request)

The website notice says: *"These experiences are available by request. Final pricing, transport, permits and availability will be confirmed by our team."* All are **NEEDS CONFIRMATION** for availability and inclusions (Pending Notes ask for inclusions to be clarified).

| Experience | Website/price-list detail |
|---|---|
| Gorilla trekking | Permit **not included**; Grotta Resort can assist with permits, subject to availability. Website shows "$600+" |
| Golden monkey trek | Half day; permit separate; assistance subject to availability |
| E-bike tours | "Available by request through partner operators" |
| Volcano hiking | 2–7 h guided; $55 (website) |
| Kayaking | $40 (website) vs **$80** (price list): CONFLICTING |
| Fishing | Half day, $50 |
| Bike rental | $35 |
| Cultural/community visits; cultural performances | $65 / $80 (website); STO "Culture Dance Performance $240" |
| Sawa, Sooko (market), Ikirenge experiences | $20 / $10 / $20 |
| Virunga scenic experience | Half day, $80 |
| Local beer brewing; chocolate experience; Bigogwe coffee | $50 / $35 / $20–50 (conflicting) |
| Musanze Nature Walk (group) | $25 pp (price list) vs "$25 per 4 people" (STO): CONFLICTING |
| STO-only items | "Horror Cave $10", "Expert Gorilla Speaker $150", "Canoe ride $115", "Super Gorilla Trekking $130", campfire roast snacks | Internal, NEEDS CONFIRMATION |

### 3.6 Packages and seasonal offers (rank 3)

Couples (Basic $260 / Premium $420 per couple/night), Wellness (from $280 pp/night), Adventure (from $176, activities marked *), Gorilla Trek (from $325, permit not included). **Weekend offer:** consecutive Fri–Sun stay, Sunday night 50% off, subject to availability (`packages.html`). All NEEDS CONFIRMATION. Pending Notes say packages "over-promise" bonfire and cave access. Retreat package: minimum 13 guests, 2 nights, full board, facilitator (`retreats.html`, packages brief): NEEDS CONFIRMATION.

### 3.7 Facilities, events and other

- Weddings: two venues, Highland Panorama (up to 150) and Garden Terrace (up to 200); **not licensed for legal ceremonies** (VERIFIED, `weddings.html`, `faq.html`).
- Corporate: conference room and large outdoor event tent (VERIFIED exist; capacities NOT FOUND). The tent also hosts the North Pole Cinema at Christmas (MR4).
- Membership: café, gardens, kids' area included; pool/sauna/movie room extra (`membership.html`, NEEDS CONFIRMATION).
- Main-site events page: the "Summer Live Music Weekend, August 29–30, 2025" is a past/placeholder event (OUTDATED). "Retreats return March 2026" (OUTDATED).

### 3.8 Booking and enquiry destinations (verified links only)

| Purpose | Destination | Status |
|---|---|---|
| Room booking | `https://live.ipms247.com/booking/book-rooms-grottamusanze` | VERIFIED (live) |
| Email | `info@grottaresort.rw` | VERIFIED on main site |
| WhatsApp | `wa.me/250796149891` via concierge widget | NEEDS CONFIRMATION (placeholder comment in code) |
| Main-site pages for internal links | `grottaresort.rw/stay`, `/experiences`, `/caves`, `/dining`, `/packages`, `/families`, `/wellness`, `/weddings`, `/faq` (clean URLs via htaccess) | VERIFIED exist in `C:\xampp\htdocs\grotta`. **In the Christmas project these pages don't exist** (links 404 locally) |
| Christmas page | `grottachristmas/events.html` | VERIFIED. Production URL NOT FOUND |

---

## 4. Musanze research gaps

### 4.1 What Grotta has already documented (rank 3, NEEDS CONFIRMATION unless noted)

| Topic | What exists | Source |
|---|---|---|
| Location | Musanze, Northern Rwanda; "volcanic highlands"; Virunga volcanoes visible from the resort | Site-wide; volcano views are visible in camera photos (e.g. `DSC03812`, `kkingvolc.JPG`) |
| Volcanoes National Park | "2 km from the park" / "minutes from the park entrance" | `index.html`, `stay.html`, `faq.html` |
| Gorilla trekking | Permit not included; Grotta can assist; early breakfast and packed lunch offered | `experiences.html`, `stay.html` |
| Golden monkeys, volcano hikes, Virunga viewpoints | By request | `experiences.html` |
| Local culture | Community visits; Sawa community; **Sooko market** ("in the heart of Musanze"); Ikirenge neighbourhood artisans; traditional performances; local beer brewing; Bigogwe highlands coffee/culture | `experiences.html` |
| Traditional games | Igisoro, Agati, Ubute, Agapira, Ikibariko | `experiences.html` |
| Musanze Nature Walk | Volcanic soil, volcano views, local guide | `experiences.html`, price list |
| Twin Lakes (Burera, Ruhondo) | Third-party brochure only, written for another lodge | `GROTTARESORT_CURATED_EXPERIENCES.pdf` (not Grotta) |
| Wider Rwanda list (Bisoke, Karisimbi, Dian Fossey tomb, Iby'Iwacu cultural village, Lake Kivu, Congo Nile Trail…) | Listed by the third-party operator only | Same brochure |
| SEO targets | "things to do in Musanze", "where to stay in Musanze", "luxury stay Musanze", "Musanze destination guide", "A Luxury Weekend in Musanze", "Volcano Hiking and Highland Experiences in Musanze" | SEO strategy docs |

### 4.2 What needs independent research or confirmation (NOT FOUND in Grotta sources)

- **Distances and travel times**: Kigali → Musanze, Musanze → Rubavu/Gisenyi, Grotta → Kinigi park HQ, Grotta → town centre. *No Grotta source gives any travel time.* Don't invent.
- **Gorilla permit price, booking channel and rules** (RDB): must come from official RDB sources, dated.
- **Park activities and current availability**: golden monkey trekking, Bisoke/Karisimbi hikes, Dian Fossey tomb, caves of Musanze (public Musanze Caves; distinct from Grotta's cave).
- **Cultural sites**: Iby'Iwacu / Red Rocks / Musanze market days and opening hours.
- **Twin Lakes** access and operators near Grotta (only a third-party source exists).
- **Seasons / weather** (rainy and dry seasons): needs an authoritative source.
- **Rubavu / Lake Kivu and Kigali** facts for comparison articles: nothing in the Grotta sources.
- **Partner operators** Grotta actually works with: the packages brief says the "Musanze Experience Partner List" is still a working section. NOT FOUND.

---

## 5. Article opportunity matrix

Readiness: 🟢 Ready to write · 🟡 Partly ready (needs confirmations) · 🔴 Blocked (research or assets missing).

| # | Proposed title | Audience / search intent | Main objective | Existing information | Sources | Suitable media (see inventory) | Missing information | Facts requiring approval | Internal links | Readiness |
|---|---|---|---|---|---|---|---|---|---|---|
| 1 | **Christmas at Grotta: A Season Worth Experiencing** (published; needs revision) | Rwandan residents, Kigali families, expats, festive travellers; "Christmas events Rwanda", "Christmas Musanze", "things to do Christmas Rwanda" | Drive day visits and festive stays for 18 Dec–10 Jan | Complete approved fact base (§2) | MR4, FAQ3, EV | Camera: `AV7I2004`/`cave-glow.jpg` (cave), `masfestive.jpg`/`table-warm.jpg` (table by pool), `AV7I5727–5733` & `DSC03812/03832` (pool at night), `DSC03988copy` (firepit), `DSC04036/04093` (farm cows), `AV7I2870` (children at pool). Christmas video clips (provenance to confirm). **No genuine photography of the decorated Village exists yet** | Entertainment timetable, menus, directions, ticket purchase channel, contacts | Use of AI visualisations; Christmas room surcharge; towel deposit; WhatsApp/contact details | `events.html`, `events.html#ticket`, `#plan`, `#faq`, booking engine, `stay` | 🟡 Text accurate; **imagery decision required** |
| 2 | **10 Things to Do at Grotta Resort** | Guests who have booked; travellers comparing Musanze stays; "things to do at Grotta Resort", "Musanze resort activities" | Raise in-stay engagement; support direct booking | Pool, gym, sports courts, massage, sauna, garden BBQ, live cooking, sip & paint, farm, gardens, bonfire, Cave Café, cave (conditional), traditional games | Activity price list, `experiences.html`, `stay.html`, `faq.html` | Strong camera coverage: pool (AV7I4720, 4975, DSC02670), gardens (DSC02586, AV7I3580), sports (`picleball.jpg`, `heroexperiences.jpg`), farm cows, dining (AV7I5336, 5551), yoga (AV7I4026/4105), firepit, cave, night pool | Which activities are operational *now*; cave visit status; sauna price; Cave Café hours | Cave exploration bookability; inclusions per room; prices (or omit prices) | `experiences`, `caves`, `wellness`, `dining`, `families`, `stay`, booking engine | 🟡 Can be written once management confirms the cave and an "operational now" list |
| 3 | **Discover Musanze: More Than Just a Gateway to the Gorillas** | International travellers planning Volcanoes NP trips; "things to do in Musanze", "Musanze travel guide" | Position Grotta as the base for exploring Musanze; SEO hub | Grotta's by-request list: culture, market, Ikirenge, Sawa, Bigogwe, hikes, golden monkeys, nature walk | `experiences.html` | Camera: `_DSF9394/9449/9517` (guided walks), `_DSF9596/9618/9634` (cultural dance by a lake), resort volcano views (`DSC03812`, `kkingvolc.JPG`, `AV7I2119`). **Ownership of the `_DSF` set needs confirmation** (lakeside scenes may be partner/Twin Lakes photos). `gorillas.jpg` is stock: **don't use** | Distances/travel times; RDB permit facts; attraction opening hours; market days; seasons; which local experiences Grotta actually arranges | Partner list; "2 km" claim; availability of each local experience | `experiences`, `packages` (Gorilla Trek), `stay` | 🔴 Needs independent research and partner confirmation |
| 4 | **Musanze vs Rubavu** (where to stay in Northern/Western Rwanda) | Travellers choosing between the volcano region and Lake Kivu; "Musanze or Gisenyi", "Rubavu vs Musanze" | Capture comparison-intent search; argue for Musanze + Grotta as base | None on Rubavu | — | Grotta/Musanze side only; **no Rubavu/Lake Kivu photography** | All Rubavu facts, travel times, comparison criteria | Positioning tone (fair comparison, no disparagement) | `experiences`, `stay` | 🔴 Research required; no assets for Rubavu |
| 5 | **Musanze vs Kigali** (city break vs highlands) | Kigali residents and visitors deciding on a weekend trip; "weekend trip from Kigali", "Kigali to Musanze" | Convert Kigali audience to weekend stays and Christmas day trips | Grotta side only | SEO docs (Kigali referral targets) | Grotta side only; no Kigali photography | Distance and drive time, transport options, Kigali facts | — | `packages` (weekend offer), `stay`, `events.html` | 🔴 Research required |
| 6 | **A Luxury Weekend in Musanze** (SEO doc priority topic) | Kigali residents and expats; "luxury weekend Rwanda", "weekend Musanze" | Sell 2-night stays; promote the Fri–Sun offer | Rooms, inclusions, dining, pool, wellness, weekend offer, bonfire | `stay`, `packages`, `dining`, SEO docs | Excellent: rooms (DSC03396, 03515, 03566), night pool, dining, firepit, cocktails (AV7I5551/5571) | Current weekend offer validity; room prices | Weekend 50% Sunday offer; prices | `stay`, `packages`, booking engine | 🟡 Strong. Needs offer confirmation |
| 7 | **Inside the Cave: Grotta Resort's Volcanic Underground** | Curious travellers, photographers; "Musanze cave", "volcanic cave Rwanda" | Signature differentiator story | Cave zones, Cave Café, Christmas cave route | `caves.html`, MR4 | Very strong camera set: AV7I1986, 2003, 2004, 2009, 5710; DSC02813, 02819, 02857; `ccafe.jpg` | What visitors can actually do now; geology facts (age, length, formation) | Cave access status; all geology claims ("150 m", "millennia") | `caves`, `experiences`, `events.html` | 🟡 Visually ready; facts need confirmation. **Avoid until cave status is approved** |
| 8 | **Christmas at Grotta: The Practical Guide** (tickets, wristbands, parking, FAQs) | Visitors in planning stage; "Grotta Christmas tickets", "Christmas village Musanze price" | Reduce enquiry load; high-intent SEO | Complete (§2.3–2.10) | MR4, FAQ3 | Camera images of the resort; illustrated map (labelled as illustrative) | Directions, contacts | Contacts; towel deposit | `events.html#ticket`, `#plan`, `#faq` | 🟢 Ready (text-led; little imagery needed) |
| 9 | **Staying for Christmas: Making the Village Part of a Highland Escape** | Couples/families from Kigali and abroad; "Christmas getaway Rwanda" | Sell festive room nights | Resident free access; credit rule; rooms | MR4, FAQ3, `stay` | Room photography (DSC series), night pool, firepit | Festive rates, minimum stays | Christmas surcharge, min-stay rules | `stay`, booking engine, `events.html#stay` | 🟡 Needs rate decision |
| 10 | **A Family Day at Grotta** (or Families at Christmas) | Rwandan families; "family activities Musanze", "kids activities Rwanda" | Family stays and Christmas day visits | Mini Farm, pool, children's pool, playground (Christmas), garden walks | `families.html`, MR4 | Children at pool (AV7I2714, 2753, 2754, 2758, 3045, 4470, 4554, 4565), family walks (AV7I3760/3765, 3289), cows | Current nursery/teen room status | Nursery & teen room existence; **parental consent for identifiable children** | `families`, `events.html` | 🟡 Media consent required |
| 11 | **What to Eat at Grotta: Rwandan Comfort Food in the Highlands** | Food-curious travellers, locals | Restaurant covers, dining enquiries | Real à la carte menu (Agatogo, Ubugali & Isombe, Beef Boilo, tilapia) | Menu PDFs | Food photography: AV7I5060, 5065, 5210, 5215, 5230, 5295, 5309, 5336, 5406, 5475, 5581; breakfast AV7I3324–3347; chef flambé AV7I2835, DSC05591 | Confirm current menu; chef name/permission | Website menu pages vs real menu | `dining`, `menu/restaurant` | 🟡 Good. Confirm menu currency |
| 12 | **Gorilla Trekking from Grotta Resort: How to Plan It** | High-value international travellers | Gorilla Trek package conversions | Permit not included; assistance; early breakfast/packed lunch | `experiences`, `packages`, `stay` | Pre-trek/after-trek resort imagery only; **no genuine gorilla photo** | RDB permit price/process, trek logistics, transfer times | Permit-assistance scope; package price | `packages`, `experiences` | 🔴 Needs RDB-sourced facts and gorilla photography |

---

## 6. Missing information (consolidated)

**Christmas:** entertainment/cinema/stage/caroling timetable; EZfun schedule and pricing treatment; final menus and prices; capacity and stop-sale messaging; towel deposit; directions and map link; official phone/WhatsApp/email for Christmas; whether tickets can be bought in advance; genuine photography of the decorated Village (only possible after setup, roughly from mid-December).

**Resort:** definitive room inventory and naming; current public rates (and the Christmas surcharge window); cave visit status; Cave Café hours; sauna price; which "Beyond Grotta" experiences are operational and with which partners; nursery/teen room status; genuine guest reviews; production URL structure for the Christmas project and Journal.

**Musanze:** every distance, travel time, permit price, opening hour and seasonal fact (independent research needed).

---

## 7. Facts requiring management confirmation

1. Is **MR4 v4.0 signed**? (Signature tables are blank on file.)
2. **Christmas room surcharge** (+$100/night per the rate sheet): publishable? Which dates?
3. **Towel deposit** amount and method.
4. **Official contacts** for Christmas enquiries (WhatsApp `250796149891` is marked as a placeholder in code).
5. Will **advance ticket sales** exist, or only at the Sales Pavilion?
6. **Cave exploration** for in-house guests: bookable now? Which route? Price?
7. **Room inventory, names and current public rates** (four conflicting sources).
8. **"2 km from Volcanoes National Park"**: confirm or replace with a verified figure.
9. **Cave Café hours** (10–6 or 10–10).
10. **Partner operators** for e-bikes, hikes, cultural visits, golden monkeys.
11. **Photography rights and consent**: ownership of the `_DSF` cultural/lake set, the Christmas videos, and identifiable guests and children in the AV7I set.
12. **Use of AI visualisations** in editorial content (see Q1 below).

---

## 8. Approval questions (for the Grotta team)

- **Q1 — Christmas imagery.** The Journal article and Christmas page use AI-generated visualisations of the decorated resort. Options: (a) keep them, clearly captioned as *"Artist's impression of the Christmas Village"*; (b) replace them with genuine resort photography until real Village photos exist; (c) commission a photo shoot once decorations go up and update the article. *Recommendation: (a) immediately, then (c).*
- **Q2 — `highlands.jpg`.** Confirm it's an unedited original photograph. If not, replace it in the Journal listing and article with a camera original (e.g. `DSC03812.JPG` or `kkingvolc.JPG`).
- **Q3 — Publication date and author** for the Christmas article (`datePublished`).
- **Q4 — Canonical domain.** Will the Journal live at `https://grottaresort.rw/blog/...` (main site) or on a Christmas subdomain?
- **Q5 — Prices in articles.** Default proposal: no room or activity prices in Journal articles. Link to booking and enquiry instead. Christmas ticket price (RWF 50,000) is approved for publication.

---

## 9. Recommended publishing sequence

| Order | Article | Why | Target |
|---|---|---|---|
| **1** | **Revise the published "Christmas at Grotta: A Season Worth Experiencing"** | It's live and time-critical (opens 18 Dec). Text already matches MR4; fix image captions/alt text and swap `highlands.jpg`. Add the towel fee and the "outside food" rule; add contacts once approved | Now (early Nov) |
| 2 | **Christmas at Grotta: The Practical Guide** | Fully sourced and high search intent; low image dependency | Mid-Nov |
| 3 | **Staying for Christmas** *or* **A Luxury Weekend in Musanze** | Converts to room nights; strong camera photography | Late Nov (after rate confirmation) |
| 4 | **10 Things to Do at Grotta Resort** | Evergreen, strong photography; needs the "operational now" list and cave decision | Late Nov / Dec |
| 5 | **A Family Day at Grotta** / **What to Eat at Grotta** | Good imagery; needs consent and menu confirmation | Dec |
| 6 | **Discover Musanze** | Needs independent research and partner list | Jan 2027 |
| 7 | **Musanze vs Kigali**, then **Musanze vs Rubavu** | Need external research and new photography | Q1 2027 |
| — | Post-event: **"Christmas at Grotta 2026, in pictures"** | The first chance to publish genuine Village photography | Jan 2027 |

**Write first:** the Christmas practical guide, and immediately correct the existing Christmas article's imagery labelling. Of the requested trio, **Christmas** is ready, **10 Things** is close, and **Discover Musanze** is blocked on research.

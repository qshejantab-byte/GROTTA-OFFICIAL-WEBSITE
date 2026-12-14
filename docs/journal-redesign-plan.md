# Grotta Resort Journal — Design & Content Direction Reset

**Phase 1: Audit and redesign plan** · 3 November 2026 · Planning only: no HTML, CSS, JS, assets or shared components were changed.

Inputs read: `blog.html`, `blog/christmas-at-grotta.html`, `css/journal.css`, `js/journal.js`, `js/components.js`, the main site (`C:\xampp\htdocs\grotta`: index, experiences, stay, caves, dining, packages, families), the Christmas page (`events.html`), [journal-content-research.md](journal-content-research.md), [journal-asset-inventory.md](journal-asset-inventory.md) and the approved Christmas references (Master Reference v4.0, Website FAQ v3). Each page was reviewed in the browser at 1440 px and 390 px.

---

## 0. Approved decisions (Phase 2, 3 November 2026). These supersede anything below

| # | Decision | Effect on this plan |
|---|---|---|
| 1 | Pillars: **01 Christmas at Grotta · 02 At the Resort · 03 Discover Musanze** | Final names |
| 2 | Use "**Christmas at Grotta**" in Journal storytelling; use the formal name "Grotta Christmas Village 2026" only where formal event information requires it | §5.1 copy |
| 3 | **No coming-soon cards, empty boxes or placeholder images.** All three pillar headings show; only *published* stories appear beneath them | §4 wireframe: planned-story lines removed |
| 4 | **Christmas video not used** until authenticity, ownership and usage rights are confirmed | §5.1/§10: the hero is a photograph |
| 5 | **The artist's impression is not used anywhere in the Journal** (it shows market chalets not in the approved plan) | §5.1/§10/§13: no illustration |
| 6 | Byline "**Grotta Resort**"; the publication date is the real date of publication, never invented | Article meta |
| 7 | URLs stay `blog.html` and `blog/christmas-at-grotta.html` | §11 "/journal/" option closed |
| 8 | Real, verified Grotta photography only; consent before publishing identifiable guests or children; responsive WebP derivatives as **new files**; originals never modified | §10 |
| 9 | The main site's `events.html` stays the main events page; it's **never overwritten** by the Christmas project's `events.html`; the merge is a separate, deliberate deployment task | §12 |
| 10 | The 10 Things list waits for management's confirmation of what is operating | §6 |
| 11 | Actions: Christmas → existing Christmas events page; 10 Things → Experiences page if the visitor journey is right, otherwise WhatsApp concierge; Musanze → one relevant step per article | §7 |

The implementation detail lives in [journal-implementation-spec.md](journal-implementation-spec.md).

---

## 1. Current experience audit

### 1.1 Landing page (`blog.html`): 4,690 px tall at desktop for one published article

```
┌ NAV (11 links + concierge widget) ────────────────────────────┐
│ MASTHEAD   "Grotta Journal"  + italic tagline  │ description  │
├───────────────────────────────────────────────────────────────┤
│ FEATURED   [AI impression image] │ boxed text panel → Article │  ← link 1, 2 (title + "Read the Story")
├───────────────────────────────────────────────────────────────┤
│ "Read the Journal"        6 filter buttons                    │
│ 01  [firepit photo]  Christmas at Grotta  → Read Article      │  ← link 3, 4, 5 (same article again)
│ 02  [cave photo, tall]   10 Things…   "In preparation"        │
│ 03  [empty "Musanze" panel]  Discover Musanze… "In prep."     │
├───────────────────────────────────────────────────────────────┤
│ INVITE  [room photo] "The best stories are lived."            │
│         [Book Your Stay] [Explore the Rooms]                  │  ← 2 more CTAs
├ FOOTER ───────────────────────────────────────────────────────┤
```

### 1.2 Article (`blog/christmas-at-grotta.html`): 7,240 px at desktop

Hero (night pool photo + title) → drop-cap intro → 4-cell fact grid → "One Village" → **artist's impression** (the only festive image) → "How a visit works" (ticket/wristband rules) → "Six chapters" as six text-only H3s → photo pair → more chapters → cave photo → "Why stay the night" → boxed CTA with **two buttons** → "More from Grotta" (Rooms + "Back to the Journal") → footer.

### 1.3 Main website reference points

- **Home** (`grotta/index.html`): full-bleed cinematic night photography; centred serif display ("A World Beneath and Beyond"); one gold-filled primary button plus one outline button; booking bar.
- **Experiences**: large serif headline with an italic second line; numbered chapter system (01–05); a ghosted oversized wordmark in the background; the photography carries the page.
- **Christmas page** (`events.html`): real macro Christmas footage as the hero; display-size "Christmas / *Village at Grotta*"; a key-facts strip (dates · hours · ticket); a sticky chapter sub-nav (01 Ticket … 06 FAQ). **It's the strongest Christmas experience on either site, and the Journal currently looks weaker than it.**

---

## 2. Specific problems and why they matter

| # | Problem | Evidence | Why it matters |
|---|---|---|---|
| P1 | **One article is promoted three times** | Featured story, card 01 and the "Read" links all point to the same article (5 links) | The page looks padded. Visitors see repetition, not a publication |
| P2 | **The Journal mostly announces absence** | 2 of 3 stories are "In preparation"; the Musanze slot is a large empty typographic box | Placeholder-heavy pages read as unfinished and damage trust in a luxury brand |
| P3 | **Category system out of proportion and off-strategy** | 6 filter buttons for 3 stories; 2 categories always return "no stories"; the labels don't match the three approved pillars ("Destination Comparisons", "Travel & Lifestyle" aren't pillars) | Adds UI noise, invites empty states, and contradicts the editorial strategy |
| P4 | **No editorial identity** | A generic wordmark and tagline; the description repeats it; nothing says *who* writes this, *what* the three pillars are, or why a reader should return | Visitors can't tell in 5 seconds what the Journal is |
| P5 | **Competing CTAs** | Landing: 2 CTAs in the closing panel plus the concierge plus 11 nav links plus 5 article links. Article: "Book Your Stay" and "Christmas at Grotta" side by side, then two more CTAs in "More from Grotta" | Dilutes the one action that matters per page |
| P6 | **Layout built from boxes and voids** | Bordered text panels, bordered empty panels, very large vertical gaps between rows (≈ 1,000 px per story row at desktop) | Feels like a UI kit, not an editorial page. Scroll effort is high for little content |
| P7 | **Disconnected from the main site's visual language** | The main site leads with full-bleed photography and confident centred display type; the Journal landing has no full-bleed image and mostly black space | The Journal reads as a separate template rather than "unmistakably Grotta" |
| P8 | **The article restates the events page instead of telling a story** | Most of the body is ticket, wristband, re-entry and parking rules already on `events.html`; the six chapters are one-line lists | No editorial value beyond the events page; risk of the two pages competing in search |
| P9 | **Photography doesn't support the story** | The only festive image is an artist's impression (which also shows market chalets, not part of the approved plan); the real photos are generic resort scenes captioned "photographed outside the festive season"; chapters 3–5 have no imagery | The reader is told about a Christmas village but never sees it |
| P10 | **Motion is uniform and decorative** | The same fade-up on every block, plus hover zoom on images that aren't links | Adds no meaning; slows the page without guiding attention |
| P11 | **Reading experience** | The body measure is good (~40 rem), but the drop cap, fact grid, figures, CTA box and related block all use different visual grammars. Pair images lack dimensions (layout shift); lazy images render as dark voids before loading | Interrupts reading; looks broken on slow connections |
| P12 | **Related content is not editorial** | "More from Grotta" = a rooms promotion plus "Back to the Journal" | There's no "next story", so the reading journey ends |
| P13 | **Maintenance** | Each new article requires hand-editing the featured block, story row, filter tag, related links and metadata in several places | Errors and inconsistent listings as the Journal grows |
| P14 | **Mobile** | Works technically (0 px overflow), but the featured panel overlaps the image with a boxed card, and the tall portrait cave card plus the empty Musanze box create long dead scrolls | Mobile is the primary reading device for travel content |

What works and should be kept: the brand tokens (Cormorant Garamond, Jost, ink and champagne gold), the readable body measure, the accurate and approved Christmas facts, the disclosure policy for illustrations, the accessible focus states and reduced-motion support, the `data-root` nested-path solution, canonical/OG URLs and the hidden `docs/`.

---

## 3. Recommended editorial direction

**Concept: *The Grotta Journal: notes from the volcanic highlands.*** A slim, well-edited publication written from the resort outward. It covers the season at Grotta, life at the resort, then the region around it. Few stories, each worth reading, each with its own photography.

Editorial principles:

1. **Three pillars only, always in this order:** 01 *Christmas at Grotta*, 02 *At the Resort* (10 Things to Do and future resort stories), 03 *Discover Musanze* (destination guides and comparisons). Final pillar names require approval (§13).
2. **Publish less, show more.** Never display an empty or placeholder story with an image. Planned stories appear only as a quiet one-line "Coming next" index entry, or not at all (decision in §13).
3. **Every article adds something the transactional pages don't.** The events page answers *how*; the Journal answers *why, what it feels like, and how to make the most of it*, and links to the events page for the rules.
4. **Only verified facts.** Every factual claim traces to the approved sources in `journal-content-research.md`.
5. **Photography is honest.** Real photographs carry a credit line; illustrations are labelled *Artist's impression* and are never used as the hero, the thumbnail or the social image.
6. **One next step per page.**

---

## 4. Proposed landing-page structure (in order)

```
┌ NAV (shared, unchanged) ──────────────────────────────────────────┐
│                                                                   │
│  ① MASTHEAD  (compact, ~45vh)                                      │
│     THE GROTTA JOURNAL                                            │
│     Notes from the volcanic highlands of Musanze.                 │
│     01 Christmas at Grotta · 02 At the Resort · 03 Discover Musanze │  ← pillar index = the only "navigation"
│                                                                   │
├───────────────────────────────────────────────────────────────────┤
│  ② FEATURED STORY  (full-bleed, ~85vh, single link)                │
│     [real night photograph: DSC03832.JPG]                         │
│     01 · CHRISTMAS AT GROTTA                                      │
│     Christmas at Grotta: A Season Worth Experiencing              │
│     One-sentence dek.                      Read the story ⟶       │
│     Photograph: Grotta Resort                                     │
├───────────────────────────────────────────────────────────────────┤
│  ③ THE PILLARS  (one editorial index, not cards)                   │
│     01  Christmas at Grotta ─────────────────────────────         │
│         • Christmas at Grotta: A Season Worth Experiencing  ⟶     │  (published only)
│     02  At the Resort ───────────────────────────────────         │
│         One-line pillar description. (no stories until published) │
│     03  Discover Musanze ─────────────────────────────────        │
│         One-line pillar description. (no stories until published) │
├───────────────────────────────────────────────────────────────────┤
│  ④ CLOSING  (restrained, one action)                               │
│     [real photograph, full-bleed, low]                            │
│     "Stay where the stories begin."   Book your stay ⟶            │
├ FOOTER (shared, unchanged) ───────────────────────────────────────┤
```

Notes:

- **① Masthead.** Introduces the Journal in one line and lists the three pillars as anchor links to ③. This replaces the six-button filter. No CTA.
- **② Featured story.** The only large image block. One link. It reuses the main site's full-bleed cinematic treatment so the Journal feels like Grotta. The featured article doesn't appear again as a card.
- **③ Pillars.** A typographic table of contents: numbered (01/02/03, echoing the main site's chapter numerals), a hairline gold rule, the pillar name, an optional one-line pillar description, then a list of story titles. Published stories get a small thumbnail and dek; planned stories are plain muted text. **No image placeholders. No empty boxes.** As each pillar gains published stories, its entries grow into image-led rows. The layout scales without redesign.
- **④ Closing.** One sentence, one link to the booking engine. Removes the current two-button "best stories are lived" panel.
- **Filters:** none at launch. Reconsider a simple pillar switcher only when there are more than ~8 published stories.
- Expected height: about 2,600 px desktop (vs 4,690 today).

---

## 5. Proposed reusable article structure

```
┌ NAV ─────────────────────────────────────────────────────────────┐
│ ① HERO  full-bleed photo (or real video), 80–90vh                 │
│    01 · CHRISTMAS AT GROTTA            (pillar label, links back) │
│    Headline (display serif, ≤ 3 lines)                            │
│    Dek (italic serif, 1–2 sentences)                              │
│    Published 00 Mon 2026 · 6 min read      Photograph: Grotta Resort
├──────────────────────────────────────────────────────────────────┤
│ ② LEDE  (drop cap, one paragraph, ~38rem measure)                 │
│ ③ AT A GLANCE  (practical strip, only where useful)               │
│    Dates · Hours · Ticket · Where    → "Full visitor guide"       │
├──────────────────────────────────────────────────────────────────┤
│ ④ BODY  repeating blocks:                                         │
│    H2 section ▸ prose ▸ figure                                    │
│    Figure variants:                                               │
│      • full-bleed (edge to edge, caption under, credit)           │
│      • inset (text width)                                         │
│      • pair (two images, one caption)                             │
│      • side note (practical tip in the margin on desktop,         │
│        inline on mobile)                                          │
├──────────────────────────────────────────────────────────────────┤
│ ⑤ PRACTICAL NOTES  (bulleted, sourced: what to know before you go)│
├──────────────────────────────────────────────────────────────────┤
│ ⑥ ONE NEXT STEP  (single sentence + single link)                  │
├──────────────────────────────────────────────────────────────────┤
│ ⑦ CONTINUE READING  (next story in the Journal: one item,         │
│    or the pillar index if no other story is published)            │
├ FOOTER ──────────────────────────────────────────────────────────┤
```

Rules:

- **Reading measure** 36–40 rem; body 1.05–1.1 rem Jost 300 at line-height 1.85 (desktop), 1 rem / 1.8 (mobile). Headings Cormorant 300.
- **Captions** sit under every figure, in the format *"What it shows." Photograph: Grotta Resort.* Illustrations are always *"Artist's impression."*
- **Internal links** run inline in the prose, at most one per section, to existing pages only (events page anchors, stay, booking engine).
- **One next step** per article, chosen per story (Christmas → the Christmas page; 10 Things → plan/enquire; Musanze → stay).
- **No boxed panels** except the "At a glance" strip; no rooms promotion inside the article.
- **Metadata block** (title, description, canonical, OG, Article JSON-LD with `datePublished`, BreadcrumbList) lives in one clearly commented section at the top of each file.
- **Single source for listings:** keep pages static HTML (best for SEO), and keep a single checklist (`docs/` only) for adding a story. Optionally add a small build-free `journal-stories.json` used only to cross-check listings in QA. Decision in §13.

### 5.1 The Christmas article in this system (first build)

Rewrite the article as a story, not a restatement of rules:

| Section | Content (all from approved sources) | Image |
|---|---|---|
| Hero | "Christmas at Grotta: A Season Worth Experiencing" + dek | `DSC03832.JPG` night pool (video not used, per decision 4) |
| Lede | Christmas in the highlands; 18 Dec – 10 Jan; one connected village across the gardens, pool and cave | — |
| At a glance | Dates · 12:00 PM–10:00 PM daily · RWF 50,000 incl. RWF 30,000 credit · Grotta Resort, Musanze → link to `events.html#ticket` | — |
| *An afternoon to evening at the Village* | The guest journey as a narrative: arrival and caroling → dining and warm drinks → play and discover → pool and sports → farm → ending underground on the cave route. Zone names only; **no invented times or programme** | Real place photos per stage (§10); **no artist's impression** (decision 5) |
| *For families* | Santa's Office, playground, cinema tent with EZfun crafts and digital games, bouncy castle, Mini Farm & Bunny Village; caregiver note | Family photos with consent |
| *Staying the night* | Resort guests enter free; credit is self-loaded; parking inside; wake in the highlands | Room photograph |
| Practical notes | Same-day re-entry only; outside food prohibited; refunds of verified balance; towel fee (if approved for publication); high-demand dates | — |
| Next step | "Plan your visit" → `events.html` | — |
| Continue reading | Pillar index (until another story exists) | — |

---

## 6. Content strategy for the three pillars

| Pillar | Purpose | Launch content | Next content | Blockers (from research) |
|---|---|---|---|---|
| **01 Christmas at Grotta** | Seasonal demand: day visits and festive stays | Rewritten "A Season Worth Experiencing" | "Planning your visit" practical guide (fully sourced); post-event "Christmas at Grotta 2026 in pictures" (Jan 2027, first genuine Village photography) | Imagery; contacts; towel deposit; entertainment timetable (omit until approved) |
| **02 At the Resort** | In-stay engagement and direct booking | "10 Things to Do at Grotta Resort" | "Inside the cave", "A luxury weekend at Grotta", "What to eat at Grotta" | **A management-confirmed list of activities currently operating** (cave access, sauna, yoga, farm, movie room, e-bikes) |
| **03 Discover Musanze** | Destination SEO and positioning as the base for the region | "Discover Musanze: More Than Just a Gateway to the Gorillas" | "Musanze vs Rubavu", "Musanze vs Kigali" | Independent, dated, sourced research (RDB, distances, seasons); partner list; **no genuine Musanze photography** |

"10 Things" candidate list: include an item only when management marks it **operating now**. Candidates with existing photography: pool, gardens and paths, pickleball / sand football, garden dining, cocktails at the pool, evening firepit, farm, yoga on the lawn, Cave Café, cave (conditional). Exclude the spa (not open), e-bikes (no real photos, partner-dependent) and traditional games (stock/AI images only) until confirmed.

Comparisons must be fair and sourced: criteria such as getting there, landscape, activities, pace, and who each suits. No disparagement and no invented distances.

---

## 7. CTA and navigation strategy

| Page | Primary (only) action | Secondary navigation (not CTAs) |
|---|---|---|
| Journal landing | Featured story link | Pillar anchors; story links; one closing "Book your stay" |
| Christmas article | **Plan your visit → `events.html`** | Inline contextual links; "Continue reading" |
| 10 Things | Enquire or plan experiences (destination to confirm: main-site experiences page or WhatsApp) | Inline links to caves/dining/stay |
| Musanze articles | Book your stay | Inline links to experiences |

- The shared nav and footer stay unchanged; "Journal" stays in the nav.
- The concierge widget is shared site-wide and stays (it is not a Journal CTA).
- Breadcrumb in the article hero: *Journal / 01 Christmas at Grotta*.
- Remove "More from Grotta" rooms promotion and "Back to the Journal" buttons (the breadcrumb and Continue reading do this job).

---

## 8. Visual design direction

**Foundation (unchanged brand):** Cormorant Garamond (display, headings, italics), Jost (body, labels), ink `#060504`, warm charcoal `#0c0a08`, ivory `#f3ead8`, champagne gold `#c9a552`, candle `#f0cf8a` for small accents only. The Cinzel wordmark stays only in the shared nav.

**The Journal's own personality, an editorial layer on top:**

- **Typography-led.** Bigger display headlines than the main site's sections (up to ~7 rem), set in Cormorant 300 with an italic second line. The main site uses this pairing; the Journal should commit to it.
- **Numbered pillars as the structural motif** (01 / 02 / 03), echoing the main site's chapter numerals: hairline gold rules, small caps labels.
- **Full-bleed photography and generous margins**, no bordered panels. Images meet the edges or the text column, never floating in boxes.
- **Captions and credits** in small Jost, a hallmark of print magazines.
- **Restraint with gold:** labels, rules and links only. No glows, gradients or filled gold buttons inside the Journal (a text link with the existing arrow motif is enough). The booking button may be the only filled element, if management prefers it.
- **Rhythm:** consistent vertical spacing scale (e.g. 1.5 / 3 / 6 / 10 rem) replacing today's ad-hoc clamps.
- **Mobile first-class:** hero headline ≤ 3 lines at 390 px; the pillar index becomes a single column; images go edge to edge; captions sit under images, never overlaid.

---

## 9. Animation and interaction direction

Motion should signal *arrival* and *progress*, never decorate every block.

| Keep / add | Purpose |
|---|---|
| Hero: slow image settle (scale 1.06 → 1, ~2.4 s) and headline line-reveal (the `xm-lines` pattern already on `events.html`) | One deliberate entrance, consistent with the Christmas page |
| Full-bleed figures: soft clip reveal once, on first view | Pacing for photography |
| Reading-progress hairline (gold, 1 px, top) on articles | Orientation in long reads |
| Link arrow extension on hover/focus (existing `gj-cta` arrow) | Affordance |
| Pillar anchor: smooth scroll; the target heading briefly underlined | Wayfinding |

| Remove | Why |
|---|---|
| Fade-up on every block and paragraph | Decorative, delays reading |
| Hover zoom on non-link images | Implies interactivity that isn't there |
| Filter-state animations | Filters are removed |

All motion off under `prefers-reduced-motion`; no animation blocks content visibility when JS fails.

---

## 10. Photography and asset recommendations

**Policy:** real photographs only for heroes, thumbnails and social images; illustrations labelled and used at most once per article; every figure has a caption and credit; consent for identifiable guests and children.

| Use | Recommended (camera originals; see the inventory) | Status |
|---|---|---|
| Journal featured / Christmas hero | `DSC03832.JPG` (night pool and tower, 3600 px, no people) | Ready. Christmas video **blocked** (decision 4) |
| Christmas: arrival | `intro.jpg` (reception) or `AV7I5729` (night pool and tower) | Ready (consent for `intro.jpg`) |
| Christmas: dine and warm | `masfestive.jpg` (long table by the waterfall), `AV7I5715` (restaurant at night), `DSC03988copy.JPG` (firepit) | Ready |
| Christmas: play and discover / farm | `DSC04036.JPG` / `DSC04093 (1).JPG` (farm cows); family pool images | Consent needed; **no bunny, cinema-tent or Santa's Office photos exist** |
| Christmas: cave finale | `AV7I2004.jpg`, `DSC02819-1.JPG` | Ready (`AV7I2004` shows small figures) |
| Christmas: staying the night | `kkingvolc.JPG`, `standard.JPG` | Ready |
| Closing image (landing) | `DSC02819-1.JPG` (cave mouth) or `DSC02586.JPG` (gardens) | Ready |
| 10 Things | See the inventory §3: `picleball.jpg`, `heroexperiences.jpg`, `AV7I4026`, `AV7I5336`, `AV7I5551`, `DSC02670`, `DSC02586` | Ready |
| Musanze | — | **Missing**: commission |

**Production:** generate responsive derivatives (e.g. 800 / 1600 / 2400 px WebP) as **new files** for every Journal image, leaving the originals untouched. The current Journal serves 3600 px JPGs (up to ~800 KB) to phones. Add width/height to all images to prevent layout shift and give image containers a tonal placeholder.

**Shoot list priority:** (1) the decorated Village from mid-December (tower and pool at blue hour, caroling, Frosted Restaurant, Elf's Bar, Santa's Office, cinema tent, Mini Farm & Bunny Village, cave route lit, families with consent, portrait crops for mobile); (2) e-bikes; (3) Musanze town, market and daytime volcano views; (4) gym, sauna, massage.

---

## 11. SEO and discoverability

- **URLs:** keep `/blog.html` and `/blog/<slug>.html` (the main site's clean-URL rule can't serve `/blog` because the folder exists). Canonicals on `https://grottaresort.rw`. Decision: keep "blog" in the URL or rename to "journal" (§13). Renaming later costs redirects, so decide before launch.
- **Avoid cannibalisation with `events.html`:** the events page targets transactional queries (tickets, price, hours); the Journal article targets informational and inspirational ones ("Christmas in Musanze", "things to do at Christmas in Rwanda", "Christmas getaway Rwanda"). Each links to the other with descriptive anchors.
- **Structured data:** `Article` (with `datePublished`, `dateModified`, `image` = real photo, `author` or `publisher`) plus `BreadcrumbList` on articles; `CollectionPage` with `ItemList` of **published** stories on the landing. No structured data for planned stories.
- **Titles and descriptions:** one primary intent per article; titles ≤ 60 characters; descriptions ≤ 155 characters, written to the reader.
- **Internal linking:** inline links from articles to commercial pages; the main-site home and experiences pages should eventually link to relevant stories (a shared-page change requiring approval).
- **Technical:** add `sitemap.xml` and `robots.txt` at deployment (none exist in either project); submit to Search Console; image alt text and captions; responsive images for Core Web Vitals.
- **Pillar hubs (later):** once Discover Musanze has three or more stories, give it its own hub section or page targeting "things to do in Musanze" and "where to stay in Musanze" (from the SEO strategy documents).

---

## 12. Implementation phases and testing

| Phase | Scope | Exit criteria |
|---|---|---|
| **0 — Approvals** | Decisions in §13; activity list; image provenance; naming | Written sign-off |
| **1 — Foundations** | Journal tokens and spacing scale; figure, caption and credit components; responsive image derivatives (new files); motion utilities; remove filter code | Component page reviewed at 1440 / 390 |
| **2 — Landing rebuild** | Masthead with pillar index → full-bleed featured → pillar index → closing | One featured link, one closing action, no placeholder imagery |
| **3 — Article template and Christmas rewrite** | New template; rewritten Christmas article with approved facts only; Article and Breadcrumb JSON-LD with an approved publication date | Fact check against MR4 v4.0 line by line; copy approved by Grotta |
| **4 — QA** | See below | All checks pass |
| **5 — Content cadence** | Christmas practical guide → 10 Things (after activity sign-off) → post-event gallery → Musanze series | Per-article fact and photo sign-off |

**Testing requirements:** widths 1440 / 1280 / 1024 / 768 / 430 / 390 / 360; no horizontal overflow; images load with reserved space (CLS < 0.1); LCP image ≤ 250 KB on mobile; keyboard-only navigation and visible focus; screen-reader pass (headings, landmarks, alt text, captions, disclosure text); reduced motion; JS-disabled rendering; nested-path links (`data-root`); every link resolves; the booking link is unchanged; console clean; Lighthouse ≥ 90 on Performance, Accessibility and SEO; a fact audit against the approved sources; a photo audit (provenance, credit, consent).

---

## 13. Remove · Retain · Redesign · Confirm

### Remove
- The six-button category filter and its JS, empty-state message and URL-hash filtering.
- The duplicate Christmas card (story 01) and the "Featured story · 01" numbering.
- Image placeholders for unpublished stories, including the empty "Musanze" panel and the cave image on the planned 10 Things card.
- The "Beyond the page / The best stories are lived" two-button panel.
- The article's two-button CTA box and the "More from Grotta" rooms promotion.
- Fade-up on every block; hover zoom on non-link images.
- The artist's impression as a landing-page feature image (keep at most one labelled use inside the article, if approved).

### Retain
- Brand tokens, fonts, palette, arrow-link motif, focus states, reduced-motion support.
- The shared nav, footer and "Journal" nav link; the concierge widget.
- The `data-root` nested-path approach; canonical and OG on `grottaresort.rw`; `docs/` kept private (`.htaccess` plus exclusion from upload).
- All verified Christmas facts and the image disclosure policy.
- URL `blog/christmas-at-grotta.html` (unless renamed before launch).

### Redesign
- Masthead → compact identity plus a pillar index.
- Featured story → full-bleed cinematic block, single link.
- Story collection → numbered pillar index that scales from titles-only to image-led rows.
- Closing → a single restrained booking line.
- Article → the new template (§5) with figures, captions, credits, practical notes, one next step and "Continue reading".
- Christmas article copy → narrative guest journey rather than a restatement of rules.
- Motion → hero entrance, figure reveals, reading progress only.
- Images → responsive derivatives with reserved dimensions.

### Requires management confirmation

> **Status after Phase 2:** items 1, 2, 3, 5, 7, 8, 9 (conditional), 11 and 12 are decided in §0. Items 4, 6 and 10 remain **open blockers**; see [journal-implementation-spec.md §12](journal-implementation-spec.md).

1. **Pillar names**: proposed "Christmas at Grotta", "At the Resort", "Discover Musanze" (the brief calls pillar 02 "10 Things to Do at Grotta Resort", which reads as an article title rather than a pillar).
2. **Event name to use editorially**: "Christmas at Grotta", "Christmas at Grotta Village", "Grotta Christmas Village 2026" (MR4), or "Christmas Village at Grotta" (`events.html` hero). Choose one.
3. **Show planned stories?** (a) muted "coming next" titles in the pillar index (recommended), or (b) hide until published.
4. **Christmas video footage**: confirm it is genuine Grotta footage before using it as the hero.
5. **Artist's impression**: approve one labelled use in the article, or none. It depicts market chalets that aren't in the approved plan.
6. **"10 Things" activity list**: which activities are operating now (cave access, sauna, yoga, farm, movie room, e-bikes).
7. **Publication date and byline** for the Christmas article (e.g. "Grotta Resort" or a named writer).
8. **URL path**: keep `/blog/` or switch to `/journal/` before launch.
9. **Next step for 10 Things**: main-site experiences page, WhatsApp concierge or the booking engine.
10. **Consent** for identifiable guests and children in the selected photographs.
11. **New image derivatives**: approval to add resized WebP copies (originals untouched).
12. **Deployment**: confirm the Christmas project merges into the main site root (and which `events.html` wins).

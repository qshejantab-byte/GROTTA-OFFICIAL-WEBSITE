> **Note (Task 41.1):** its email statements are also superseded (WhatsApp is the only channel). See [experiences-phase5-task41-1-reconciliation.md](experiences-phase5-task41-1-reconciliation.md).
>
> **SUPERSEDED.** The "Basecamp field guide" concept described below was rejected by the owner and removed. The page was restored to its original design (the Phase 2 page) and enhanced: see docs/experiences-design-restoration.md. Sections 4 (photography briefs) and 5 (limitations) still apply.

# Experiences page — Phase 3 design and UX

Scope: `experiences.html`, `css/experiences.css` (new), `js/experiences.js` (new), `js/experiences-data.js` (extended),
`images/experiences/` (new WebP derivatives). Phase 2 version of the page is kept outside the repo for diffing/rollback.
No shared file (navbar, footer, `css/style.css`, `components.js`, `main.js`) was changed.

## 1. Creative direction — "Basecamp field guide"
The page is an editorial travel journal for a basecamp: two numbered parts (**I At Grotta Resort**, **II Beyond Grotta Resort**),
a plain ledger of facts under every experience, and photography shown at full strength. The brand stays: Cormorant Garamond + Jost,
volcanic near-black, champagne gold. What changed is the composition and the honesty of the information.

| Decision | Reason |
|---|---|
| Photos at natural brightness (old page dimmed them to ~44%) | Authentic photography is the strongest asset; gradients only where text sits on a photo |
| Hero = a real Northern Rwanda hiking photo, with two "doors" (At / Beyond) with counts | Guests understand the two worlds in the first screen without reading |
| One lead feature per category, then an offset two-column list; type-led entries (large numeral) when there is no photo | Avoids a uniform card grid and avoids filler imagery |
| Ledger (Price · Price basis · Duration · Where) separate from status tags | Price and basis are never merged; unknown basis is omitted, never invented |
| Status = text + glyph (● ◇ ◐ ◷ ▲ ○), never colour alone | Accessibility and consistency |
| Two-row sticky bar: parts, then categories of the active part, plus a live "Your inquiry (n)" pill | Category navigation, active state, and a short path to the planner on any screen size |
| Add buttons toggle in place (no scroll jump), announce via a live region | Selecting while browsing, not leaving the catalogue |

### Design system (also documented at the top of `css/experiences.css`)
- **Type**: display Cormorant 300 (italic gold for emphasis), UI Jost; body 16px/1.7; labels 12px caps +.14em. (Old page used 6–8px labels.)
- **Colour**: ink `#0b0a07`, ash `#13110c`, char `#1b1812`, bone `#efe7d4`, mute `#b9b09c`, dim `#8f8672`, gold `#c9a552`, ember `#e0955f` (permit warnings only).
- **Spacing**: 4/8/16/24/40/64/96.
- **Images**: 3:2 landscape features, 4:5 portrait entries, `srcset` + `sizes`, explicit width/height, lazy below the fold, hero `fetchpriority=high` + preload.
- **Buttons**: primary (gold fill), ghost (outline), add-to-inquiry (outline → filled when added); min height 44–48px.
- **Motion**: content rises 24px once; hero image settles and drifts ≤ 8% on scroll. Disabled under `prefers-reduced-motion`; nothing is hidden unless JS ran successfully.
- **Responsive**: separate compositions at ≤1024 (single column features), ≤768 (stacked doors, 2-col place mosaic rebuilt), ≤430 (full-width actions).

## 2. The page experience
1. **Hero**: "Experiences *at Grotta Resort* & beyond". Primary CTA *Explore experiences*, secondary *Discover curated journeys*; doors *At Grotta Resort (21 experiences)* / *Beyond Grotta Resort (19 experiences)*. No statistics or unsupported claims.
2. **Sticky navigation + legend** explaining every status term.
3. **Part I** with a lead feature per category (Signature, Wellness & Fitness, Sport & Traditional Games, Dining & Evenings, Farm Gardens & Heritage), Cave Spa in a dashed *Coming soon* frame whose only action is *Register interest*.
4. **Threshold** photograph ("The resort gates are not a boundary…").
5. **Part II** with a six-photo *sense of place* mosaic (literal captions), a "How these are arranged" panel (on request; USD and per-person/group confirmed on inquiry; permits separate; **E-Bike Tours coordinated through external operators**), the Gorilla Trekking feature with the permit warning, then categories.
6. **Planner**: segmented At/Beyond list (38 selectable experiences), sticky summary with remove buttons, indicative total, form; the CTA says exactly what happens: *Open my inquiry in WhatsApp*.
7. **Six journeys** as full-width alternating panels (numeral, label, name, nights, price hierarchy From / amount / unit, approved inclusion lines, permit note, links to connected experiences, *Ask about this journey*).
8. **Closing**: night resort photograph, three steps, *Start my inquiry*, *Compare the journeys*, plain email line.

## 3. Task status (21–31)
| Task | Status |
|---|---|
| 21 Creative direction + design system | Done (section 1, header of `experiences.css`) |
| 22 Hero | Done |
| 23 Discovery & navigation (parts, categories, active states, mobile scroll rows) | Done |
| 24 Experience cards (editorial feature / entry / type-led; only supported fields shown) | Done |
| 25 Photography | Done within the library; **gaps listed in section 4** (not filled with unrelated photos) |
| 26 Price / duration / inclusion presentation | Done (ledger + tags; Cave Exploration *On request*; Pétanque not shown) |
| 27 CTA hierarchy and honest labels | Done (*Add to my inquiry*, *Ask about this journey*, *Register interest in Cave Spa*, *Open my inquiry in WhatsApp*) |
| 28 Northern Rwanda sense of place | Done |
| 29 Six journeys | Done; names, nights, prices, descriptions, labels, inclusion lines and permit notes verified identical to the original |
| 30 Experience↔package links | Done: "Featured in" on experiences and "connected experiences" on journeys, both derived from published journey lines only |
| 31 Closing section | Done |

## 4. Photography
Photos used come only from `images/`. Optimised WebP derivatives (66 files, 6.7 MB total; originals untouched) are in `images/experiences/`.
Alt text describes only what is visible. Source files are named in `GROTTA_MEDIA` (`js/experiences-data.js`).

**Authentic camera files used** (`_DSF*`, `AV7I*`, `DSC*`): hero/hiking/community/dance/kayak (`_DSF9449/9517/9394/9634/9385`), cave, pool day/night, aqua, sport, cooking, café, bonfire, farm, gardens, spa-cave, family and ultimate journeys, closing.

**Used but origin unconfirmed** (`check:true` in the data; generic/PNG names): massage, igisoro, ikibariko, bigogwe (testing.png), beer, chocolate (coffee.jpg), fishing, bike, bbq, paint, movie, highlands, scenicwalk, wellness and romance journey photos. Grotta should confirm these are real photographs of the place/activity or replace them.

**Deliberately not used**: files named `Gemini_*`, `ChatGPT*`, `hf_*`; `gorillas.jpg` (looks computer-generated); `riding4.png` (kept in the dictionary, unused). The old page also mismatched several photos (a garden path as "Golden Monkey", a lawn photo as "Sauna", a pool photo as "Kayaking"); those mappings were dropped.

**Missing: brief for Grotta's photographers** (type-led entries are shown until supplied):
| Experience | Needed |
|---|---|
| Gorilla Trekking | A real trek photo (landscape, ≥2400px wide) |
| Virunga Experience | A scenic viewpoint across the volcanoes, landscape ≥2400px |
| Golden Monkey Trek | Real golden monkeys in the forest |
| E-Bike Tours | Riders on e-bikes with the operator's bikes visible |
| Infra-red Sauna, Gym | Interior photographs |
| Heritage Welcome (replaces missing `drums.png`) | The drummers at the resort, landscape |
| Agati, Ubute, Agapira | The games being played |
| Sunset Trails, Photography Walks | Guests at a viewpoint at dusk / dawn |
| Sawa, Sooko, Ikirenge | Each place/visit |
| Bike Rental | The rental bikes |
| Kayaking | Confirm `_DSF9385` shows a kayaking outing; otherwise a kayaking photo |

## 5. Known limitations
- The experience catalogue is rendered by JavaScript (as before). Without JS the page shows the hero, legend, a notice and the email address.
- The shared "Talk to Our Concierge" widget (fixed bottom-right, from `components.js`) overlaps content on small screens; not changed (shared file).
- WhatsApp remains the only implemented inquiry route; its number is **unverified**. Email is shown as a plain `mailto:` link; no delivery is implemented (Phase 4).
- Several photos are low resolution (736–1200px); they are shown at ≤ their native width.

## 6. Verification (automated headless Chrome unless stated)
- **Content validator** (Node, data + page + original-page diff): 0 errors. 42 records, 23 priced, 8 unpriced (null, never 0); 66 image files exist; all six journeys identical to the original (names, nights, price lines, descriptions, labels, inclusion lines, permit notes); no "partner operators" text; no email/backend code; Cave Spa and Pétanque not selectable.
- **1440px full run**: no console errors, duplicate IDs, broken images, dead anchors, horizontal overflow or heading-level jumps; 41 experiences rendered, 38 planner rows, 6 journeys; all images have alt text.
- **Functional**: add/remove from cards, rows and summary; totals ($25+, $625+, Cave Exploration alone = "—"); form validation and focus; journey buttons; Cave Spa interest note; WhatsApp message (window.open stubbed); keyboard Space on rows.
- **Keyboard**: real Tab-key walk of 34 stops, every stop visible with a focus outline.
- **Navigation**: 9 anchors land clear of the sticky bar; active states update.
- **Contrast**: computed for 27 text styles on solid backgrounds, all pass WCAG AA (text over photos not measured).
- **Earlier visual passes** at 1440 and 390px (screenshots reviewed by me).
- **Not completed**: the full automated run at 1024/768/430/390 hit Chrome instability on this machine; 768 passed in isolation in an earlier pass, 1024/430/390 were only visually reviewed at 390. Real-key Enter on a button, reduced-motion and no-JS modes, screen-reader testing and a manual phone test were **not** done.

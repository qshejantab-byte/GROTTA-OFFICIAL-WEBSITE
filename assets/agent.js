// # Grotta Resort Journal — Implementation Specification

**Phase 2 · 3 November 2026 · Specification only. Nothing is implemented by this document.**
Sources: [journal-redesign-plan.md](journal-redesign-plan.md) (§0 approved decisions), [journal-content-research.md](journal-content-research.md), [journal-asset-inventory.md](journal-asset-inventory.md), *Grotta Christmas Village 2026 Authoritative Master Reference v4.0* ("MR4").

> ⚠ **The current build conflicts with decision 5.** `blog.html` (featured story) and `blog/christmas-at-grotta.html` (figure 1) still show the artist's impression `grotta-xmas-village-2400.webp`. It must be removed as the first implementation step (§10, step 1).

---

## 1. Landing page: `blog.html`

Exactly four sections inside `<main class="gj">`, in this order. Nothing else between the shared nav and the shared footer.

```
NAV (shared, unchanged)
┌─ 01 INTRODUCTION ──────────────────────────────── ~50svh ─┐
│  THE GROTTA JOURNAL                     (label, gold)     │
│  Notes from the volcanic highlands.     (H1, display)     │
│  Short editorial introduction (≤ 45 words).               │
│  01 Christmas at Grotta · 02 At the Resort · 03 Discover Musanze │
├─ 02 FEATURED STORY ─────────────────── full-bleed ~88svh ─┤
│  [DSC03832 night pool & tower]                            │
│  01 · CHRISTMAS AT GROTTA                                 │
│  Christmas at Grotta: A Season Worth Experiencing  (H2)   │
│  Dek (≤ 30 words)                                         │
│  Read the story ⟶                    (the only link)      │
│  Photograph: Grotta Resort           (credit)             │
├─ 03 EDITORIAL PILLARS ────────────────────────────────────┤
│  01  Christmas at Grotta  ───────────────────── #christmas │
│      Pillar line (≤ 20 words)                             │
│      • Christmas at Grotta: A Season Worth Experiencing ⟶ │
│  02  At the Resort  ─────────────────────────── #resort    │
│      Pillar line                                          │
│  03  Discover Musanze ───────────────────────── #musanze   │
│      Pillar line                                          │
├─ 04 CLOSING ──────────────────────────────── ~40svh ──────┤
│  [DSC02586 gardens, low and dark]                         │
│  One sentence (≤ 14 words).   Book your stay ⟶            │
└───────────────────────────────────────────────────────────┘
FOOTER (shared, unchanged)
```

| # | Section | Element | Required content | Rules |
|---|---|---|---|---|
| 01 | Introduction | `<header class="gj-intro">` | Label "The Grotta Journal"; H1 "Notes from the volcanic highlands."; a 1–2 sentence introduction (copy to be approved; it must name the three subjects); a `<nav aria-label="Journal pillars">` with 3 anchor links | **No CTA**, no image, no filters |
| 02 | Featured story | `<article class="gj-featured">` | Full-bleed `<picture>` of `DSC03832`; pillar label; H2 headline; dek; one `<a>` "Read the story"; credit "Photograph: Grotta Resort" | **One link only.** The whole block is not a link (keeps the a11y tree clean) |
| 03 | Pillars | `<section class="gj-pillars">` with three `<section id="christmas|resort|musanze">` | Numeral, pillar name (H2), pillar line, `<ol>` of **published** stories only | No filters, cards, placeholder images or "coming soon". Pillars with no published story show heading + line only. The featured article appears in pillar 01 as a **text-only index entry** (title + dek + date), never as an image card |
| 04 | Closing | `<section class="gj-closing">` | Background image `DSC02586` (decorative, `alt=""`), one sentence, one link to `https://live.ipms247.com/booking/book-rooms-grottamusanze` (`target="_blank" rel="noopener"`) | **One link.** No second button |

**Published-story entry** (pillar list item, when a pillar has ≥1 story other than the featured one): 4:3 thumbnail (WebP derivative), pillar-free H3 title, dek (≤ 25 words), "Published d Month yyyy". When the image-led layout is used, the whole row is a single link.

**Target length:** ≤ 2,800 px at 1440 px wide; ≤ 3,400 px at 390 px (current: 4,692 / 5,321).

**Remove from `blog.html`:** featured `<figure>` with the artist's impression; the `gj-collection` block (heading, filters, status, stories list, empty state); the `gj-invite` section; filter markup and the inline `onclick`.

---

## 2. Article template: `blog/<slug>.html`

```
NAV
┌─ ① HERO (full-bleed, 82svh desktop / 72svh mobile) ───────┐
│ [photo]   Journal / 01 Christmas at Grotta   (breadcrumb)  │
│           Headline (H1)                                    │
│           Dek                                              │
│           By Grotta Resort · Published 00 Month 2026 · 6 min read │
│           Photograph: Grotta Resort  (credit, bottom right) │
├─ ② LEDE (drop cap, one paragraph) ─────────────────────────┤
├─ ③ AT A GLANCE (optional practical strip) ─────────────────┤
├─ ④ BODY: repeat [H2 → prose → figure] ────────────────────┤
├─ ⑤ PRACTICAL NOTES (optional, ≤ 6 bullets) ────────────────┤
├─ ⑥ NEXT STEP (one sentence + one link) ────────────────────┤
├─ ⑦ CONTINUE READING (next published story, or pillar index)┤
FOOTER
```

| Block | Markup | Rules |
|---|---|---|
| ① Hero | `<header class="gj-hero">` with `<picture>`, `<nav class="gj-crumb" aria-label="Breadcrumb">`, `<h1>`, `<p class="gj-dek">`, `<p class="gj-byline">`, `<small class="gj-credit">` | Real photograph only. Byline is always "Grotta Resort". **Date shown only once actually published** (`<time datetime="YYYY-MM-DD">`). Reading time = words ÷ 220, rounded |
| ② Lede | `<p class="gj-lede">` | One paragraph, drop cap |
| ③ At a glance | `<dl class="gj-glance">` + one text link | Max 4 items; facts only from approved sources; link to the transactional page for detail |
| ④ Body | `<section>` with `<h2>`; prose `<p>`; figures | Max one inline link per section; H3 only inside long sections |
| Figures | `<figure class="gj-fig gj-fig--bleed|--inset|--pair">` + `<figcaption>` | Every figure has a caption **and** a credit: *"What it shows." Photograph: Grotta Resort.* |
| Side note | `<aside class="gj-note">` | Practical tip; margin column ≥ 1200 px, inline below |
| ⑤ Practical notes | `<section class="gj-practical">` + `<ul>` | Only rules that help the reader decide; link to the full rules |
| ⑥ Next step | `<p class="gj-next">` with one `<a>` | **Exactly one** link (Christmas → `../events.html`) |
| ⑦ Continue reading | `<nav class="gj-continue" aria-label="Continue reading">` | The next published story in the same pillar, else the next pillar's story; if none, links to the three pillar anchors on `../blog.html` |

**Removed from the current article:** artist's impression figure and badge; the boxed `gj-article-cta` with two buttons; "More from Grotta" (rooms plus "Back to the Journal"); the `gj-facts` grid replaced by `gj-glance`; per-paragraph reveals.

### 2.1 Christmas article content outline (copy is written and approved in Phase 3)

Storytelling name: **Christmas at Grotta**. The formal name "Grotta Christmas Village 2026" appears once, in At a glance or practical notes, where formal event information is given.

| Section | Purpose | Approved facts it may use (MR4 / FAQ v3) | Must **not** include | Image |
|---|---|---|---|---|
| Hero | Arrival into the story | — | — | `DSC03832.JPG` |
| Lede | Why Christmas in the highlands feels different | 18 Dec 2026 – 10 Jan 2027; resort gardens, pool and cave as one village | Weather claims, "first/largest" | — |
| At a glance | Key facts | Dates; daily 12:00 PM–10:00 PM; RWF 50,000 adults and children, incl. RWF 30,000 wristband credit; Grotta Resort, Musanze → `../events.html#ticket` | Room prices, Christmas surcharge | — |
| *Arriving* | Arrival as an experience | Sales Pavilion; QR wristband; caroling bands as the first festive moment | Entertainment timetable | `AV7I5729.jpg` (inset) |
| *Gathering and keeping warm* | Food and drink | Frosted Restaurant à la carte; Elf's Bar hot wine and hot chocolate; outdoor food cluster (waffles, BBQ, pilau) | Menu items, prices, named chefs | `masfestive.jpg` (bleed) + `AV7I5715.jpg` / `DSC03988copy.JPG` (pair) |
| *For families* | Children's experience | Santa's Office, playground, North Pole Cinema & activity tent with EZfun crafts and digital games, bouncy castle & Nativity, Mini Farm & Bunny Village; caregiver supervision | Age rules, EZfun pricing, schedules | `DSC04093 (1).JPG` (inset) |
| *Water and play* (short) | Pool and sports | Pool access subject to capacity, supervision, safety; children's pool; sports cluster | Jacuzzi promotion (the jacuzzi becomes the children's pool) | — |
| *Ending underground* | The signature finale | Guided cave route; Grinch area and photobooth; exit caroling | Geology claims (length, age) | `DSC02819-1.JPG` (bleed) |
| *Staying the night* | Conversion context | Resort guests: complimentary Village access; credit not included; hotel guests park inside | Rates, surcharge, minimum stays | `kkingvolc.JPG` (inset) |
| Practical notes | Decision-relevant rules | Same-day re-entry only; outside food and drink prohibited; verified balance refundable at visit end; high-demand dates 24–25 Dec and 31 Dec–1 Jan, arrive early | Towel deposit, contacts (pending) | — |
| Next step | One action | "Plan your visit" → `../events.html` | Booking engine as a second CTA | — |
| Continue reading | Journal loop | Pillar index (only published story at launch) | Coming-soon titles | — |

Target length: 900–1,200 words.

---

## 3. Components

| Component | Class | Used on | Notes |
|---|---|---|---|
| Pillar label | `.gj-label` | both | Jost 500, 0.62 rem, letter-spacing 0.3em, uppercase, gold |
| Pillar numeral | `.gj-num` | landing, crumb | Cormorant 300, gold at 60% |
| Text link with arrow | `.gj-link` | all actions | Reuse the current arrow (`<i>`); the arrow extends on hover/focus |
| Credit | `.gj-credit` | hero, featured | Jost 400, 0.68 rem, ivory at 55% |
| Figure | `.gj-fig` | article | Variants `--bleed` (100vw), `--inset` (text width), `--pair` (2 × 1fr, stacks < 768 px) |
| Glance | `.gj-glance` | article | 2 × 2 grid ≥ 600 px; 1 column below |
| Progress | `.gj-progress` | article | Fixed 2 px bar under the 68 px nav, `aria-hidden="true"` |
| Continue | `.gj-continue` | article | Thumbnail + title, or the pillar links |

Delete unused classes from the current CSS: `gj-masthead*`, `gj-feature*`, `gj-collection*`, `gj-filter*`, `gj-status`, `gj-stories`, `gj-story*`, `gj-soon`, `gj-empty`, `gj-invite*`, `gj-impression`, `gj-article-cta`, `gj-related*`, `gj-facts`, `gj-reveal`.

---

## 4. Typography and spacing

Fonts are already loaded by the pages: Cormorant Garamond (300, 400, italics), Jost (300, 400, 500). Cinzel stays only in the shared nav wordmark.

| Token | Desktop (≥ 1024) | Mobile (≤ 430) | Use |
|---|---|---|---|
| `--fs-display` | `clamp(3.4rem, 7vw, 7rem)` / lh 0.95 | 2.6 rem | Intro H1, featured H2 |
| `--fs-h1` | `clamp(2.6rem, 5.4vw, 5rem)` / lh 1.0 | 2.3 rem | Article H1 |
| `--fs-h2` | 2.4 rem / lh 1.1 | 1.85 rem | Section H2 |
| `--fs-h3` | 1.45 rem | 1.3 rem | Pillar story titles |
| `--fs-dek` | 1.45 rem italic serif / lh 1.4 | 1.2 rem | Deks |
| `--fs-body` | 1.08 rem Jost 300 / lh 1.85 | 1.0 rem / lh 1.8 | Body |
| `--fs-small` | 0.78 rem | 0.75 rem | Captions, byline |
| `--measure` | 38 rem | 100% | Prose column |

Colour: `--ink #060504` (page), `--ink-2 #0c0a08` (alternate band), `--ivory #f3ead8` (headings), body text `rgba(232,224,208,.80)` (≥ 7:1 on ink), captions `rgba(232,224,208,.60)` (check ≥ 4.5:1), `--gold #c9a552` (labels, rules, links only). No gradients except image scrims; no glows.

Spacing scale: `--s1 .5rem · --s2 1rem · --s3 1.5rem · --s4 3rem · --s5 6rem · --s6 10rem`. Section padding: `--s5` (desktop) / `--s4` (mobile). Gutter `--gut: clamp(1.25rem, 5vw, 5rem)`.

Image scrims: bottom gradient only, `rgba(6,5,4,0)` → `.85`, covering the lower 55%, sufficient for ≥ 4.5:1 contrast behind text; verify per image.

---

## 5. Image inventory and usage

Every image below is a **camera original** (EXIF verified, see the asset inventory). Each one was viewed at full size on 3 Nov 2026.

| Use | File (main-site path; identical copy in `grottachristmas\images\`) | Size | People | Why it fits |
|---|---|---|---|---|
| Landing featured + Christmas hero + OG image | `DSC03832.JPG` | 3600×2400 (Sony A7 IV) | None | The pool, round tower and guest buildings lit at night: the actual spaces the Village occupies, in the evening mood of the season. Hi-res for full-bleed |
| Article: *Arriving* | `AV7I5729.jpg` | 1620×1080 (Canon) | None | Night pool fountains and the tower: arrival into the lit resort. **Inset only** (resolution) |
| Article: *Gathering* (bleed) | `masfestive.jpg` | 5472×3648 (Canon) | One distant, blurred figure; not identifiable | A long table set beside the pool waterfall: shared festive dining without implying a specific outlet. Caption must not call it the Frosted Restaurant |
| Article: *Gathering* (pair, left) | `AV7I5715.jpg` | 1620×1080 (Canon) | None | The resort restaurant at night: warm interior, "GROTTA" banquette |
| Article: *Gathering* (pair, right) | `DSC03988copy.JPG` | 3600×2400 (Sony) | One tiny distant figure; not identifiable | A firepit beside the night pool: "keeping warm" literally |
| Article: *For families* | `DSC04093 (1).JPG` | 3600×2400 (Sony) | None | A farm cow on the lawn: the real Grotta farm behind the Mini Farm. Caption must not imply bunnies are pictured |
| Article: *Ending underground* | `DSC02819-1.JPG` | 3600×2400 (Sony) | None | The volcanic cave mouth among ferns: the place where the route ends |
| Article: *Staying the night* | `kkingvolc.JPG` (`grottachristmas\images\` only) | 3600×2400 (Sony) | None | A guest room with rattan lamp and garden door. Caption "A guest room at Grotta Resort" (category unconfirmed) |
| Landing closing | `DSC02586.JPG` | 3600×2400 (Sony) | None | A garden path with a "GARDENS" sign: calm, invitational, distinct from the featured image |

**Excluded and why:** all artist's impressions and AI images (decision 5; C2PA); Christmas video (decision 4); `highlands.jpg` (provenance unconfirmed); `cinema-night.jpg` / `mascinema.avif` (provenance unconfirmed); `AV7I2004.jpg` (identifiable adult and two children, consent pending); all family and pool-guest images (consent pending); `intro.jpg` (staff and guests, consent pending); `DSC04853–04898` (likely a third-party event).

**No images are needed** for pillars 02 and 03 at launch (no published stories).

### 5.1 Responsive derivatives (new files only)

- Output folder: `images/journal/` (new). Originals are never modified, moved or overwritten.
- Naming: `<source-basename-lowercased-no-spaces>-<width>.webp`, e.g. `dsc03832-1920.webp`, `dsc04093-1-1280.webp`.
- Widths: hero/bleed **640, 1280, 1920, 2560**; inset/pair **640, 1280**; closing **1280, 1920**.
- Encoding: WebP quality 72, metadata stripped from **derivatives only**; sRGB.
- Tool: a one-off Node script using `sharp` run from outside the project (scratchpad); no build step is added to the site.
- Markup: `<img src="…-1280.webp" srcset="…640w, …1280w, …1920w, …2560w" sizes="…" width height alt>`; the hero uses `fetchpriority="high"`, the rest `loading="lazy" decoding="async"`.
- Budgets: mobile hero ≤ 180 KB, desktop hero ≤ 450 KB, each inset ≤ 120 KB.
- OG image: a 1200×630 crop `dsc03832-og.webp` **plus a JPG twin** (`dsc03832-og.jpg`) for platforms that reject WebP; absolute URL `https://grottaresort.rw/images/journal/dsc03832-og.jpg`.

---

## 6. Animation

| Motion | Where | Spec | Reduced motion |
|---|---|---|---|
| Hero entrance | Landing featured, article hero | Image `scale(1.06)→1`, 2.4 s `cubic-bezier(.22,.61,.36,1)`; headline lines rise `translateY(110%)→0` with 0.12 s stagger (the `xm-lines` pattern from `events.html`); dek and credit fade 0.8 s after a 0.5 s delay. Runs once on load | Shown immediately, no transform |
| Photographic reveal | Article `--bleed` figures and the landing closing image | `clip-path: inset(8% 0 8% 0)→inset(0)`, 1.2 s, once, via IntersectionObserver (threshold 0.2) | Shown immediately |
| Reading progress | Article | `transform: scaleX(progress)` on a 2 px gold bar, updated with `requestAnimationFrame` on scroll | Bar still updates (informational), no easing |
| Anchor navigation | Intro pillar links | `scroll-behavior: smooth` with `scroll-margin-top: 96px`; the target pillar rule animates its width 0→100% over 0.6 s | Instant jump; rule shown fully |
| Link affordance | `.gj-link` | Arrow width 2.4 rem → 3.6 rem, 0.5 s on hover **and** `:focus-visible` | No transition |

**Not allowed:** fade-up on paragraphs or blocks, hover zoom on images, parallax, auto-playing video, looping decorative motion. Content must be visible with JS disabled (motion classes are added only by JS).

---

## 7. Responsive behaviour

| Width | Landing | Article |
|---|---|---|
| ≥ 1440 | Intro: H1 left, intro text right (7/5 grid). Featured text bottom-left over the image, max 44 rem | Prose 38 rem centred; side notes in the right margin; bleed figures 100vw |
| 1024–1439 | Same, tighter gutters | Side notes inline |
| 768–1023 | Intro stacks; featured 75svh | Pair figures remain 2-up |
| ≤ 767 | Pillar links wrap to a vertical list with 44 px tap targets | Pair figures stack; glance 1 column; hero 72svh; H1 ≤ 3 lines at 390 px |
| ≤ 430 | Featured H2 2.2 rem; credit moves under the image | Body 1 rem / 1.8; caption under the image, never overlaid |

Image art direction: hero `object-position` set per image (`DSC03832`: `30% 55%` on portrait viewports so the tower stays in frame). No horizontal overflow at 360 px.

---

## 8. SEO

| Item | `blog.html` | `blog/christmas-at-grotta.html` |
|---|---|---|
| `<title>` | "Grotta Journal: Notes from the Volcanic Highlands \| Grotta Resort" (≤ 60) | "Christmas at Grotta: A Season Worth Experiencing" |
| Meta description | ≤ 155 chars, names the three pillars | ≤ 155 chars, informational intent ("what to expect at Christmas in Musanze") |
| Canonical / og:url | `https://grottaresort.rw/blog.html` (exists) | `https://grottaresort.rw/blog/christmas-at-grotta.html` (exists) |
| OG image | `…/images/journal/dsc03832-og.jpg` | Same |
| Structured data | `CollectionPage` + `ItemList` of **published** stories only | `Article` (`headline`, `description`, `image`, `author` = Organization "Grotta Resort", `publisher`, **`datePublished` only when actually published**, `dateModified`, `mainEntityOfPage`, `articleSection` "Christmas at Grotta") + `BreadcrumbList` (Journal → Christmas at Grotta → article). Remove the current nested `Event` object: event markup belongs on the events page |
| Headings | One H1 (intro); H2 featured; H2 per pillar; H3 story titles | One H1; H2 sections |
| Internal links | To the article, the booking engine | Inline to `../events.html#ticket`, `../events.html`, `../stay.html` (max 1 per section) |
| Cannibalisation | — | Informational/inspirational intent; the events page keeps the transactional queries; reciprocal links with descriptive anchors |
| Deployment items (separate task) | `sitemap.xml` listing only published URLs; `robots.txt`; Search Console | — |

---

## 9. Accessibility

- Landmarks: shared nav, a single `<main>`, `<article>` per article, a labelled `<nav>` for the pillar links, breadcrumb and continue reading.
- Exactly one H1 per page; no skipped heading levels.
- Images: meaningful images get descriptive alt text that says what is visible (no promotional adjectives); background or decorative images (closing) use `alt=""`; captions don't duplicate alt verbatim.
- Contrast: body ≥ 7:1, captions and labels ≥ 4.5:1; text over photos always on a scrim, checked per image.
- Keyboard: every link is reachable, with a visible `:focus-visible` (2 px gold outline, 4 px offset); anchor targets receive focus (`tabindex="-1"` on pillar sections).
- Tap targets ≥ 44 × 44 px.
- `prefers-reduced-motion` honoured (§6); no content hidden behind JS.
- `lang="en"`; reading time and date in text, not only visually.
- The progress bar is `aria-hidden`; no ARIA live regions are needed (filters removed).

---

## 10. File-by-file implementation scope

| File | Action | Detail |
|---|---|---|
| `blog.html` | **Rewrite `<main>`**, update `<head>` | Four sections (§1); remove the artist's impression (**step 1**); new title/description; CollectionPage JSON-LD; keep the nav/footer holders and script includes |
| `blog/christmas-at-grotta.html` | **Rewrite** | New template (§2); content per §2.1 after copy approval; remove the artist's impression, CTA box and related block; `datePublished` added only on the real publication day; keep `<body data-root="../">` and the `../` paths |
| `css/journal.css` | **Rewrite** | Tokens (§4), components (§3), motion (§6), responsive (§7); delete obsolete classes; still loaded after `css/style.css` and scoped under `.gj` |
| `js/journal.js` | **Rewrite** | Keep the `data-root` nav-prefix and active-link logic; remove filters and hash filtering; add hero entrance trigger, figure reveal observer, reading progress, anchor focus handling; all no-ops under reduced motion |
| `images/journal/*.webp` (+ one OG `.jpg`) | **New files** | Derivatives per §5.1 for the 9 selected images |
| `js/components.js` | **No change** | The "Journal" nav/footer links are already present |
| `css/style.css`, `index.html`, `stay.html`, `events.html` (Christmas project) | **No change** | Out of scope |
| `C:\xampp\htdocs\grotta\*` (main site) | **No change** | The main `events.html` is never overwritten (decision 9) |
| `docs/` | Private | `.htaccess` deny stays; exclude from any upload |

Order: (1) remove the artist's impression from the live Journal; (2) derivatives; (3) CSS and JS foundation; (4) landing; (5) article template with the current approved copy restructured; (6) final copy after approval; (7) QA.

---

## 11. QA checklist

**Content and facts**
- [ ] Every Christmas fact matches MR4 v4.0 / FAQ v3; nothing from the outdated handoff (market, choirs, "Bunny Kingdom", 10 Dec / 20 Jan dates)
- [ ] "Christmas at Grotta" used in storytelling; the formal name only with formal information
- [ ] No prices other than the approved ticket price; no room rates or surcharge; no timetables
- [ ] Byline "Grotta Resort"; `datePublished` equals the real publication date, or is absent
- [ ] No coming-soon entries, empty pillars beyond heading + line, or placeholder images

**Images**
- [ ] Only the files in §5; no AI, no artist's impression, no video, no `highlands.jpg`
- [ ] Every figure has a caption and credit; alt text matches the visible content
- [ ] Originals unchanged (checksums match the inventory); derivatives are in `images/journal/` only
- [ ] Image budgets met; width/height set; CLS < 0.1

**Layout, motion and interaction**
- [ ] Widths 1440 / 1280 / 1024 / 768 / 430 / 390 / 360: no horizontal overflow, nothing clipped
- [ ] Landing ≤ 2,800 px at 1440; exactly 2 action links on the landing (featured, closing) plus story/pillar links
- [ ] Article has exactly one next-step link
- [ ] Hero entrance runs once; figure reveals once; progress bar accurate; anchors land under the nav
- [ ] Reduced motion: no transforms or transitions; JS disabled: all content visible

**Accessibility**
- [ ] One H1; heading order; landmarks; focus visible; keyboard-only pass; screen-reader spot check (NVDA/VoiceOver)
- [ ] Contrast checks on text over each hero image

**Technical**
- [ ] Nested-path nav and footer links resolve from `blog/` (`data-root`)
- [ ] Booking engine URL unchanged; all internal links resolve; console clean
- [ ] JSON-LD validates (Rich Results Test); canonical and OG absolute URLs correct
- [ ] Lighthouse mobile ≥ 90 for Performance, Accessibility and SEO
- [ ] `docs/` returns 403 and is excluded from deployment

---

## 12. Dependencies and outstanding approvals (blockers)

These are **not** decided by this specification. A technical recommendation here is not management approval.

| # | Blocker | Blocks | Owner |
|---|---|---|---|
| B1 | **Which activities are currently operating** (cave access, sauna, yoga, farm, movie room, e-bikes, pickleball, Cave Café hours) | The entire 10 Things article | Grotta management |
| B2 | **Christmas video provenance, ownership and usage rights** (`x mass*.mp4`, `christmas-*.webm`) | Any use of video | Grotta / producer |
| B3 | **Guest and child photography consent** (e.g. `AV7I2004`, family pool series, `intro.jpg`, `ncouples.jpg`, `wellness.jpg`) | Using any identifiable person; the launch set in §5 avoids them | Grotta management |
| B4 | **Approval of the incidental figures** in `masfestive.jpg` and `DSC03988copy.JPG` (distant, not identifiable) | Those two images. Fallback: `AV7I5715.jpg` alone | Grotta management |
| B5 | **MR4 v4.0 signatures**: the approval tables are blank on file | Confidence in all Christmas facts | Grotta GM |
| B6 | **Pending Christmas facts**: towel deposit amount; official phone/WhatsApp/email (the code WhatsApp number is marked placeholder); entertainment and EZfun timetable; directions/map link; whether tickets can be bought in advance | These stay out of the article until approved | Grotta / TODO Growth |
| B7 | **Christmas article copy approval** and the **actual publication date** | Publishing the rewritten article; `datePublished` | Grotta management |
| B8 | **Experiences page journey check** for 10 Things: it exists only in the main site (`grotta/experiences.html`) and its enquiry goes to WhatsApp; confirm it's the right destination after the merge | The 10 Things next step | Grotta / web team |
| B9 | **Deployment plan** for merging the Journal into the main site without overwriting the main `events.html`, and the eventual URL of the Christmas page referenced by `../events.html` | Production links from the Christmas article's next step | Web team (separate task) |
| B10 | **Introduction and pillar copy** for the landing page | Landing copy | Grotta management |
| B11 | Other facts flagged in the research (room inventory and rates, "2 km from Volcanoes National Park", Cave Café hours) | Any Journal mention of them | Grotta management |
| B12 | **Discover Musanze research and photography** (no verified Musanze imagery exists) | Pillar 03 content | Grotta / commissioned research |
//

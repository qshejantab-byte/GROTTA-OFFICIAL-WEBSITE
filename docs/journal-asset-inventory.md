# Grotta Journal — Photography & Video Asset Inventory

**Phase 1 research** · Prepared 30 October 2026 · No asset was renamed, moved, edited or compressed.

Companion: [journal-content-research.md](journal-content-research.md). Contact sheets (visual index of every image): [journal-research/contact-sheets/](journal-research/contact-sheets/) (`sheet-01.png` … `sheet-11.png`, `videos.png`).

## How to read this

- **Paths.** Main site: `C:\xampp\htdocs\grotta\images\`. Christmas project: `C:\xampp\htdocs\grottachristmas\images\` (plus three files in the project root). **The Christmas project's `images/` folder holds a byte-identical copy of all 227 main-site images**, so every main-site file below is also available at the same filename in `grottachristmas\images\`. 39 files exist only in the Christmas project.
- **Totals.** 510 media files → **266 unique** (257 images + 9 videos) after removing duplicates by checksum.
- **Provenance.** Checked from embedded metadata, not guessed from filenames:
  - **CAMERA**: camera EXIF present (Canon EOS, Sony A7 IV "ILCE-7M4", Fujifilm X-T4, iPhone 16 Pro). Original photography.
  - **AI (C2PA)**: content credentials declare `trainedAlgorithmicMedia` (Google SynthID / OpenAI). **AI-generated: never present as photography.**
  - **NO-META**: metadata stripped. Classified by visual inspection as *derived* (a crop/export of a camera original), *probable AI*, or *probable stock*.
- **Use.** H = hero (full-width), S = supporting/in-body, T = thumbnail/card.
- **Resolution guide.** ≥2400 px long edge = full-bleed hero safe. 1620×1080 (AV7I series) = good in-body or card, acceptable hero on mobile/tablet only. ≤800 px = thumbnail only.
- **People.** Many photos show identifiable guests and **children**. Confirm model releases/consent before editorial use, especially for close-ups (flagged 👤).

### Provenance summary (unique files)

| Class | Count | Notes |
|---|---|---|
| CAMERA — Canon EOS | 120 | `AV7I*` series (1620×1080 or 720×1080 web exports) plus several hi-res singles |
| CAMERA — Sony A7 IV | 54 | `DSC0*` series, 3600×2400: the best hero-quality set |
| CAMERA — Fujifilm X-T4 | 8 | `_DSF*` series: guided walks and cultural dance by a lake. **Ownership to confirm** |
| CAMERA — iPhone 16 Pro | 1 | — |
| AI (C2PA) — Google/Gemini | 14 | `Gemini_Generated_Image_*`, `deluxeroom.jpg`, `finedining.png`, `gymnew.png`, `kingpoolview.png`, `testing.png` |
| AI (C2PA) — OpenAI | 8 | `ChatGPT Image…png`, `kingvolacnoview.png`, `massage.png`, `newtent.png`, `sports.png`, `christmas-lounge-pillow-trees.png`, `christmas-poolside-candles.png`, `snowimage.png` |
| NO-META | 61 | Includes all Christmas scene images, Christmas videos and suspected stock (see §4) |

---

## 1. Christmas assets

### 1.1 Video: Christmas macro footage (Christmas project only)

All 9 clips are close, shallow-focus ornament/light details on real foliage. No wide shots of the Village, guests, food or activities. No camera metadata; **provenance NEEDS CONFIRMATION** (they look photographic, but confirm with the producer). The three `.webm` files are re-encodes of `.mp4` clips.

| File (`grottachristmas\images\`) | Shows | Spec | Use | Notes |
|---|---|---|---|---|
| `x mass1.mp4` / `christmas-bauble-macro.webm` (+ `.webp` poster) | Clear glass bauble filled with white cotton balls among pine needles; soft bokeh | 1920×1080, 10.0 s | H (video background), S | Same shot in both formats. Calm, premium; works as an article-hero loop |
| `x mass .mp4` / `christmas-lights-macro.webm` (+ `.webp`) | Warm fairy lights and red/gold baubles in a fine-leaved tree, dusk | 1920×1080, 10.1 s | H, S | Warmest tone; best match for the Journal palette |
| `x mass 4.mp4` / `christmas-tree-ornament.webm` (+ `.webp`) | A hand hanging gold and red baubles on a tree | **1080×1920 portrait**, 14.4 s | Mobile hero, social | Only portrait clip; human element |
| `x mass 2.mp4` | Lights in a garden shrub, resort building softly behind | 1920×1080, 8.0 s | S | Ties décor to the real building |
| `x mass 3.mp4` | Gold and red baubles on a pine with distant lights | 1920×1080, 4.0 s | S | Short |
| `x mass 5.mp4` | Glitter bauble and red bauble on a pine, string lights | 1920×1080, 10.7 s | S | Used on `events.html` |

### 1.2 Christmas stills: ⚠ visualisations, not photography

The decorated Village doesn't exist yet (opens 18 Dec 2026). **Every wide Christmas scene is AI-generated or an AI composite of the real architecture.** They're high quality and on-brand, but must be labelled (e.g. *"Artist's impression"*) or replaced once real photography exists.

| File | Shows | Spec | Provenance | Currently used | Recommendation |
|---|---|---|---|---|---|
| `grottachristmas\images\hf_20261009_093023_1e762cc6-….png` | Round tower and terraces dressed in garlands at blue hour, seen from beneath the pool waterfall; Christmas tree and chalets | 5504×3072 | NO-META; AI-tool filename pattern (`hf_`); **probable AI composite** | Source of `grotta-xmas-village-*` | Label as artist's impression |
| `grotta-xmas-village-1200.webp` / `-2400.webp` / `-portrait.webp` | Same scene, web crops | 1200×670 / 2400×1340 / 1080×1920 | Derived from the `hf_` file | **Journal hero, blog card, article hero, `index.html`, `events.html`** | ⚠ Captions currently describe it as real. Label or swap |
| `grottachristmas\images\hf_20261009_114545_3ae1a4fb-….png` | Pool at dusk, red-lit rock waterfall, cypresses wrapped in lights, giant baubles on the water | 5504×3072 | Probable AI composite | Source of `grotta-xmas-pool-*` | Label |
| `grotta-xmas-pool-1200.webp` / `-2400.webp` / `-portrait.webp` | Same, crops | 1200×670 / 2400×1340 / 1200×1600 | Derived | **Journal listing + article figure**, `index.html`, `events.html` | ⚠ Label or swap |
| `grottachristmas\christmas-lounge-pillow-trees.png` | Glass-walled lounge with pillow Christmas trees, garlands, chandeliers, gift stacks | 1535×1024 | **AI (OpenAI C2PA)** | — | Concept only |
| `herochristmas.jpg`, `hero-lounge.jpg` | Same lounge image (re-encoded) | 1535×1024 | Derived from the AI file | `herochristmas.jpg` is `events.html` OG image | Label; not suitable as "real" OG image |
| `grottachristmas\christmas-poolside-candles.png` | Pool covered in floating candles, lit cypresses, blue hour | 1535×1024 | **AI (OpenAI C2PA)** | — | Concept only |
| `pool-night.jpg` | Same candle-pool image | 2000×1334 | Derived from AI | `events.html` | Label |
| `grotta\images\maspool.jpg` | Same candle-pool concept, smaller | 800×534 | NO-META, matches AI concept | — | Don't use |
| `grottachristmas\christmas-giftbox-market.jpg`, `grotta\images\masmarket.jpg` | Interior hung with red gift boxes, festive café counter | 800×534 | C2PA present / NO-META; probable AI | — | Don't use (also depicts the outdated "market" concept) |
| `grottachristmas\images\mascinema.avif`, `cinema-night.jpg` | Outdoor screen glowing at night under a pergola, blanket on lawn | 1600×2000 | NO-META; **provenance unconfirmed** (no camera original found) | Journal article figure; `events.html` | Confirm or label |
| `grottachristmas\images\pool-bokeh.jpg` | Defocused warm pool lights | 1400×467 | NO-META; appears derived from candle-pool concept | `events.html` | Texture only |
| `grottachristmas\images\village-map.png` | Illustrated bird's-eye map of the Christmas Village | 1762×2500 | Canva-edited illustration | `events.html` map | Use as **illustrative map** only (MR4: operational details still to verify) |
| `grotta\images\AV7I1888.jpg` | Red poinsettia flowers (real garden plant) | 1620×1080 | CAMERA | — | **Genuine seasonal detail**: good S/T for Christmas articles |

### 1.3 Genuine photography that supports a Christmas article (camera originals)

These show real places that are part of the Village guest journey (MR4 zones), so they can illustrate Christmas content honestly with accurate captions ("the pool, which forms part of the Village", not "the Village").

| Zone / theme | File (main `grotta\images\`, also in Christmas copy) | Shows | Use | Notes |
|---|---|---|---|---|
| Cave route (zone 16) | `AV7I2004.jpg` / `grottachristmas\images\cave-glow.jpg` (crop) | Volcanic cave chamber lit red, a guest silhouetted by lamp light | H (≤1620), S | Strongest cave image; used in the article (camera-derived ✔) |
| Cave route | `AV7I1986.jpg` | Red volcanic rock, lamp-lit walkway toward a figure | H, S | Used on blog card ✔ |
| Cave route | `AV7I2003.jpg`, `AV7I2009.jpg`, `AV7I5710.jpg` | Cave interiors; cave mouth looking out to garden; lamp-lit tunnel | S | — |
| Pool (zone 7) | `AV7I5727.jpg`, `AV7I5729.jpg`, `AV7I5730.jpg`, `AV7I5733.jpg` | Illuminated pool and fountains at night, curved tower lit behind | H (≤1620), S | Beautiful night mood without fake décor |
| Pool, night (hi-res) | `DSC03812.JPG`, `DSC03819.JPG`, `DSC03832.JPG`, `DSC04007.JPG` | Night pool with coloured lighting; buildings lit | **H** (3600×2400) | Best hi-res night heroes |
| Firepit / evenings | `DSC03988copy.JPG` | Firepit burning beside the night pool, buildings behind | H, S | Evocative "evening" image |
| Dining (Frosted Restaurant theme) | `AV7I5715.jpg`, `AV7I5717.jpg` | Restaurant interior at night, warm lamps, orange banquettes | S | — |
| Long table / shared dining | `masfestive.jpg` (5472×3648) / `table-warm.jpg` / `table.jpg` | Black-clothed long table with green napkins beside the pool waterfall | H, S | Camera original (`masfestive`); article uses the `table-warm` crop ✔ |
| Mini Farm (zone 15) | `DSC04036.JPG`, `DSC04076.JPG`, `DSC04093 (1).JPG` | Brown-and-white cow on the lawn | S, T | Real farm animals. **No bunny photos exist** |
| Children's pool / family | `AV7I2870.jpg` / `family-warm.jpg` (crop), `AV7I3045.jpg`, `AV7I4470.jpg` | Children by and in the pool | S 👤 | Consent required |
| Sports cluster (zone 9) | `picleball.jpg` (5472×3648), `heroexperiences.jpg` (5472×3648) | Pickleball game on hard court; sand football match among trees | H, S | — |
| Gym (zone 9) | — | — | — | Only AI/stock gym images exist (`gymnew.png` AI, `gym.png`/`gymm.jpg`): **missing** |
| Stay the night | `DSC03396.JPG`, `DSC03515.JPG`, `kkingvolc.JPG` (Christmas project), `standard.JPG` / `masrooms.jpg` | Real rooms; `kkingvolc` = bed with rattan lamp and garden view | H, S | Use for the "stay" section |
| Seasonal detail | `AV7I1888.jpg` (poinsettia) | — | S, T | — |

---

## 2. Resort assets (camera originals unless stated)

### 2.1 Cave entrances and interiors

| File | Shows | Spec | Use | Article | Notes |
|---|---|---|---|---|---|
| `AV7I1986.jpg` | Cave walkway, red rock ceiling, distant lamp and figure | 1620×1080 | H(md)/S | Cave, 10 Things | — |
| `AV7I2003.jpg` | Dark chamber with red-lit floor, light at the end | 1529×1080 | S | Cave | Very dark |
| `AV7I2004.jpg` | Red-lit chamber, guest silhouette | 1620×1080 | H(md)/S | Cave, Christmas | **Best cave image** |
| `AV7I2009.jpg` | Looking out of the cave mouth to green garden | 1620×1080 | S | Cave | Good "threshold" image |
| `AV7I5710.jpg` | Cave tunnel with purple-lit opening and lamp | 1565×1080 | S | Cave | Very dark |
| `DSC02813 (1).JPG` | Cave entrance framed by tropical foliage (portrait) | 2400×3600 | H (portrait/mobile) | Cave | — |
| `DSC02819-1.JPG` | Wide cave mouth with ferns and rock overhang | 3600×2400 | **H** | Cave, 10 Things | **Best hi-res cave entrance** |
| `DSC02857.JPG` | Inside the cave, single light source | 2400×3600 | S | Cave | Very dark |
| `ccafe.jpg` | Two guests seated at a table outside a stone building (Cave Café entrance) | 3648×5472 | S 👤 | 10 Things, dining | Confirm location label |
| `noooo.jpg` | Warm-lit space with lights reflected in water beside a rock wall at night | 6960×4640 | H | Cave/evenings | Location unclear: confirm |

### 2.2 Rooms and room details (Sony DSC series unless noted)

| File | Shows | Spec | Use | Notes |
|---|---|---|---|---|
| `standard.JPG` (= `masrooms.jpg`) | Bedroom: stone headboard wall, pendant lamps, garden windows | 3600×2400 | H/S | Used in Journal invitation ✔ |
| `DSC03396.JPG` | Bedroom with curtains and pendant lights | 3600×2400 | H/S | — |
| `DSC03400.JPG` | Darker moody bedroom with woven pendants | 1620×1080 | S | — |
| `DSC03416.JPG`, `DSC03515.JPG`, `DSC03513.JPG` (Christmas copy), `DSC03522 - Copy - Copy.JPG`, `DSC03527.JPG` | Beds with folded grey runner; window to garden | 3600×2400 / 720×1080 | S/T | Detail-led |
| `DSC03420.JPG`, `DSC03505.JPG` | Rattan lamp, stone wall, bedside phone | 1620×1080 / 720×1080 | S/T | Texture |
| `DSC03542.JPG`, `DSC03544.JPG`, `DSC03566.JPG` | Suite living/dining area, stone feature wall, TV, kitchenette | 1620–3600 | H/S | Likely Executive or larger room: **confirm category** |
| `DSC03590.JPG`, `DSC03618.JPG`, `DSC02548.JPG` | Armchairs, live-edge wood table | various | S/T | Detail |
| `DSC03597.JPG` | Tea set on marble counter | 3600×2400 | S/T | — |
| `DSC03444.JPG`, `DSC03464.JPG`, `DSC03493.JPG` | Bathroom vanity, towel ring, shower | 720×1080 | T | — |
| `DSC03393.JPG` | Key card at a wooden door | 2400×3600 | S | Arrival moment |
| `DSC03706.JPG` | Bedroom with balcony doors and round rug | 1620×1080 | S | Used on main site as "Executive" |
| `kkingvolc.JPG` (Christmas project only) | Bed with rattan lamp, garden view | 3600×2400 | H/S | — |
| `couplespackage.jpg` | Couple in robes at a room's balcony doors | 3648×3800 | S 👤 | Romance/weekend |
| ✖ `deluxeroom.jpg`, `kingpoolview.png`, `kingvolacnoview.png` | Room renders | — | — | **AI (C2PA)**: don't use |
| ✖ `kingroom.png`, `nkingroom.png`, `newpollvieww.png` | Room images | — | — | NO-META at AI-typical sizes: treat as **probable AI** |

### 2.3 Pool

| File | Shows | Spec | Use | Notes |
|---|---|---|---|---|
| `DSC02670.JPG` | Pool with rock waterfall feature, bright day | 3600×2400 | **H** | Clean, no people |
| `DSC02624.JPG` | Pool and jacuzzi with buildings, blue sky | 3600×2400 | **H** | Architecture + pool |
| `AV7I4720.jpg`, `AV7I4975.jpg` | Pool with red-hot-poker flowers foreground, rock feature | 1620×1080 | H(md)/S | Very on-brand |
| `AV7I4900.jpg`, `AV7I4920.jpg`, `AV7I4961.jpg` | View from inside the waterfall grotto out to the tower | 1620×1080 | S | Same viewpoint as the Christmas visualisation: real "before" version |
| `AV7I1879.jpg`, `AV7I1900.jpg`, `AV7I1924.jpg`, `AV7I1925.jpg`, `AV7I3390.jpg`, `AV7I3890.jpg`, `AV7I3950.jpg` | Pool, fountains, jacuzzi among gardens | 720–1620 | S/T | — |
| `AV7I3035.jpg` | Guest reading on a sun lounger | 720×1080 | S 👤 | — |
| `wellness.jpg` | Woman in robe and hat reading at the pool edge | 3648×4441 | H(portrait) 👤 | Wellness |
| `ncouples.jpg` | Couple with pram on loungers under umbrella | 3648×3987 | S 👤 | — |
| Children in pool: `AV7I2674`, `2694`, `2714`, `2753`, `2754`, `2758`, `3094`, `4150`, `4185`, `4470`, `4554`, `4565` | Kids with swim rings, families | 720–1620 | S 👤 | **Child consent required** |
| Night: see §1.3 | — | — | — | — |

### 2.4 Gardens, outdoor areas and architecture

| File | Shows | Spec | Use | Notes |
|---|---|---|---|---|
| `DSC02586.JPG` | Winding stone path, "GARDENS" sign, palms | 3600×2400 | **H** | — |
| `DSC02775.JPG` | Open lawn with eucalyptus trees and benches | 3600×2400 | H | Event-lawn feel |
| `DSC02770.JPG` | Rustic wooden bench on lawn | 3600×2400 | S | — |
| `DSC02788.JPG`, `DSC02796.JPG` (= `masgardens.jpg`), `DSC02802-1.JPG` | Stone paths through green planting | 2400×3600 | H(portrait)/S | — |
| `AV7I2119.jpg` | Garden avenue toward the main building, yellow flowers | 1620×1080 | H(md) | Architecture + garden |
| `AV7I2195.jpg`, `AV7I3580.jpg`, `AV7I3645.jpg`, `AV7I3449.jpg` | Paths and walkways | 720–1620 | S | — |
| `AV7I3419.jpg` | Round tower framed by dark foliage | 720×1080 | S/T | Signature architecture |
| `activities.jpg` | Woman walking through a stone-arch garden passage | 5181×3454 | H 👤 | Strong image |
| `nactivities.jpg` | Stone bridge/arch over garden stream | 4380×2558 | H | — |
| `scenicwalk.jpg` | Couple with pram on a woodland garden path | 5226×3484 | H 👤 | — |
| `panorama.jpg` | Red-orange flowering branches | 3648×3702 | S/T | Despite the name, not a panorama |
| Flower and plant details: `AV7I1888` (poinsettia), `1915`, `2035`, `2051`, `2063`, `2131`, `2140`, `2167`, `2190`, `2234`, `2264`, `3445`, `3474`, `3476`, `3495`, `3500`, `3625`, `3930`, `3935`, `4126 (1)`, `5105` | Close-ups of flowers and leaves | 720–1620 | T / texture | Good for section breaks |
| `DSC04010 (1).JPG` | Building façade with balconies at dusk | 2400×3600 | S | — |
| Night architecture: `AV7I5727–5733`, `DSC03812/03819/03832` | — | — | H | See §1.3 |

### 2.5 Dining and drinks

| File | Shows | Spec | Use | Notes |
|---|---|---|---|---|
| `AV7I5336.jpg`, `AV7I5356.jpg` | Table set with dishes among tropical planting, pool behind (5356 with a guest) | 1620×1080 | **H(md)** | Signature garden-dining image |
| `AV7I5551.jpg`, `AV7I5571.jpg` | Two cocktails toasted over the pool and gardens | 1620×1080 | H(md)/S | — |
| `AV7I5400`, `5406`, `5475`, `5581`, `5601`, `5656`, `5691`, `5521`, `cocktailhour.jpg` | Cocktails and plated dishes outdoors | 720–5472 | S/T | `cocktailhour.jpg` is hi-res |
| `AV7I5060`, `5065`, `5210`, `5215`, `5230`, `5295`, `5309` | Plated food: pasta, steak, fries, overhead table spreads | 720–1620 | S/T | Match against the real menu before captioning |
| `AV7I3324`, `3329`, `3339`, `3347` | Breakfast buffet: breads, fruit, juices on wooden counter | 720–1620 | S | Breakfast is included with every stay |
| `AV7I3351`, `3358` | Orange banquette seating in restaurant | 1620×1080 | S | — |
| `AV7I2835.jpg`, `DSC05591.JPG` | Chef flambéing / pan in flames | 720×1080 / 2400×3600 | S 👤 | Kitchen energy |
| `AV7I2799.jpg` | Fruit platter close-up | 720×1080 | T | — |
| `AV7I5030.jpg` | Three men dining on a terrace | 720×1080 | S 👤 | — |
| `DSC03278.JPG`, `DSC03865.JPG`, `DSC03910.JPG` | Set tables with glassware; bar shelf of bottles on driftwood; dining room | 3600×2400 | H/S | — |
| `DSC04853–04898.JPG` (7 files) | Styled long-table event setting: orange napkins, candles, flowers, "Design Your 202_" menu cards | 2400×3600 | S | **Appears to be a third-party event**: confirm before use |
| ✖ `finedining.png` | AI (C2PA) | — | — | Don't use |
| ✖ `bbq.jpg`, `beer.jpg`, `coffee.jpg` | Grill, banana beer, coffee beans | ≤736 px | — | Probable stock: don't use |

### 2.6 Wellness, sport and activities

| File | Shows | Spec | Use | Notes |
|---|---|---|---|---|
| `AV7I4026.jpg` | Group yoga/stretching on the lawn | 1620×1080 | S 👤 | Yoga |
| `AV7I4105.jpg` | Woman in a tree pose on a yoga mat | 720×1080 | S 👤 | — |
| `picleball.jpg` | Pickleball game on hard court | 5472×3648 | H | Note filename typo |
| `heroexperiences.jpg` | Sand football match under trees | 5472×3648 | H | — |
| `intro.jpg` | Guests checking in at a wooden reception desk | 5472×3648 | H/S 👤 | Arrival |
| `DSC04036/04076/04093 (1)` | Farm cows on lawn | 2400–3600 | S | Farm experience |
| `_DSF9394.jpeg`, `_DSF9449.jpeg`, `_DSF9517.jpg.jpeg`, `_DSF9385.jpg.jpeg` | Guided walk with guests past banana plants and a lake; boat outing | 3512–6240 | H 👤 | **Location: lakes, likely Burera/Ruhondo. Ownership and Grotta involvement to confirm** |
| `_DSF9596`, `9618`, `9634`, `_DSF9609` | Traditional Intore dancers and drummers with guests by a lake; guests seated in a tent | 4416×2488 | H 👤 | Same caveat: possibly partner photography |
| ✖ `gymnew.png`, `massage.png`, `sports.png`, `testing.png` | AI (C2PA) | — | — | Don't use |
| ✖ `gym.png`, `ikibariko.png`, `nigisoro.png`, `thegardens.png`, `gardenterrace.png`, `ngardenterrace.png`, `evening.png` | NO-META at AI-typical sizes | — | — | Probable AI: don't use |
| ✖ `gymm.jpg`, `livemusic.jpg`, `nature.jpg`, `olympic.jpg`, `painting.jpg`, `Fishing.jpg`, `pickleball.jpeg`, `agapira.jpeg` | Generic stock-style images | ≤1100 px | — | Probable stock: don't use |

### 2.7 E-bikes and outdoor activities

| File | Shows | Notes |
|---|---|---|
| ✖ `ChatGPT Image Jun 11, 2026….png` and `cycle.png` (upscale) | E-bikers in front of two volcanoes | **AI (OpenAI C2PA)**: never use |
| `riding.png`, `ridinggrotta.png`, `riding4.png` | Couple cycling on a jungle path; cyclists and walkers on a road under a volcano | NO-META, PNG at non-camera sizes. **Provenance unconfirmed** (`ridinggrotta.png` and `riding4.png` are used on `index.html`) |
| `bike.jpg` | Bicycle silhouette at sunset on a road | 1200×1500, NO-META, probable stock |
| — | **Genuine e-bike photography: MISSING** | Needed for 10 Things and Discover Musanze |

### 2.8 Landscape / Musanze

| File | Shows | Spec | Notes |
|---|---|---|---|
| ⚠ `grottachristmas\images\highlands.jpg` | Volcano under heavy cloud beyond a cream building and forest | 1678×937 | **NO-META; identical size to `snowimage.png`, which is AI (OpenAI C2PA).** Used in the Journal listing (Discover Musanze card) and article related-links. **Confirm or replace** |
| ✖ `grottachristmas\images\snowimage.png` | Same scene | 1678×937 | AI (C2PA): don't use |
| `DSC03812.JPG` etc. | Volcano silhouettes appear behind night shots | — | Best genuine "volcano from Grotta" option currently available |
| ✖ `gorillas.jpg` | Gorilla family on a forested slope | 736×943 | **Probable stock**: don't use |
| — | **Genuine Musanze town, market, volcano-day, Volcanoes NP, gorilla, golden monkey, Twin Lakes photography: MISSING** | — | — |

---

## 3. Recommended picks per article

| Article | Hero | Supporting | Thumbnail |
|---|---|---|---|
| Christmas at Grotta | `x mass .mp4` (lights macro loop) **or** labelled artist's impression `grotta-xmas-village-2400.webp` | `AV7I2004` (cave route), `DSC03812` (night pool), `masfestive.jpg` (long table), `DSC03988copy` (firepit), `DSC04093 (1)` (farm), `AV7I1888` (poinsettia) | `christmas-lights-macro.webp` |
| Christmas practical guide | `AV7I5729.jpg` (night pool) | `village-map.png` (labelled illustrative), `intro.jpg` (arrival desk) | `AV7I5727.jpg` |
| 10 Things to Do | `DSC02819-1.JPG` (cave mouth) or `DSC02670.JPG` (pool) | `picleball.jpg`, `heroexperiences.jpg`, `AV7I4026` (yoga), `AV7I5336` (garden dining), `DSC04036` (farm), `DSC03988copy` (firepit), `AV7I5551` (cocktails), `DSC02586` (gardens) | `AV7I1986.jpg` |
| Luxury Weekend in Musanze | `DSC03832.JPG` (night pool) | `DSC03396`, `kkingvolc.JPG`, `AV7I5715`, `couplespackage.jpg`, `AV7I3339` (breakfast) | `standard.JPG` |
| Inside the Cave | `DSC02819-1.JPG` | `AV7I2004`, `AV7I1986`, `AV7I2009`, `DSC02813 (1)`, `ccafe.jpg` | `AV7I2004.jpg` |
| Family Day | `AV7I4470.jpg` 👤 | `AV7I3760/3765` (family walk), `DSC04076` (cow), `AV7I2870`, `AV7I3045` | `AV7I2758.jpg` 👤 |
| What to Eat | `AV7I5336.jpg` | `AV7I5230`, `AV7I5295`, `AV7I3339`, `DSC05591` (flambé), `DSC03865` (bar) | `AV7I5060.jpg` |
| Discover Musanze / comparisons | — (missing) | `_DSF9449`, `_DSF9634` *(if rights confirmed)* | — |

---

## 4. Assets not to use as Grotta photography

| Category | Files |
|---|---|
| AI-generated (C2PA verified) | `ChatGPT Image Jun 11, 2026, 10_19_25 AM (1).png`, all `Gemini_Generated_Image_*` (9), `deluxeroom.jpg`, `finedining.png`, `gymnew.png`, `kingpoolview.png`, `kingvolacnoview.png`, `massage.png`, `newtent.png`, `sports.png`, `testing.png`, `christmas-lounge-pillow-trees.png`, `christmas-poolside-candles.png`, `snowimage.png` |
| Derived from AI / probable AI | `cycle.png`, `herochristmas.jpg`, `hero-lounge.jpg`, `pool-night.jpg`, `maspool.jpg`, `masmarket.jpg`, `christmas-giftbox-market.jpg`, `hf_20261009_*.png` and the `grotta-xmas-village-*` / `grotta-xmas-pool-*` webps (label as visualisation if used), `kingroom.png`, `nkingroom.png`, `newpollvieww.png`, `gym.png`, `ikibariko.png`, `nigisoro.png`, `thegardens.png`, `gardenterrace.png`, `ngardenterrace.png`, `evening.png` |
| Probable stock | `gorillas.jpg`, `bbq.jpg`, `beer.jpg`, `bike.jpg`, `coffee.jpg`, `gymm.jpg`, `livemusic.jpg`, `nature.jpg`, `olympic.jpg`, `painting.jpg`, `Fishing.jpg`, `pickleball.jpeg`, `agapira.jpeg` |
| Unconfirmed: check before use | `highlands.jpg`, `cinema-night.jpg` / `mascinema.avif`, `riding.png`, `ridinggrotta.png`, `riding4.png`, Christmas `.mp4`/`.webm` clips, `_DSF*` set (rights), `DSC04853–04898` (third-party event?) |

## 5. Photography gaps (shot list for the Grotta team)

1. **Christmas Village, once installed** (from ~mid-Dec): wide dusk/blue-hour shots of the decorated tower, pool and gardens; Sales Pavilion and wristband scanning; caroling bands; Frosted Restaurant; Elf's Bar; Santa's Office; North Pole Cinema tent; outdoor food cluster (waffles, BBQ, pilau, hot wine); Mini Farm & **Bunny Village**; bouncy castle and Nativity; cave route lit for Christmas; Grinch photobooth; families (with consent). Shoot portrait versions too, for mobile heroes.
2. **E-bikes**: real Grotta riders on local trails with volcanoes.
3. **Musanze**: town centre, market, volcano views in daylight, Volcanoes NP trailhead, local community experiences (with consent), Twin Lakes if Grotta offers them.
4. **Gym, sauna, massage room**: only AI/stock images exist.
5. **Room-by-category sets** clearly labelled (Standard / King / King Volcano / King Pool / Deluxe / Executive) so captions are accurate.
6. **Daytime volcano view from the resort**: a camera-original replacement for `highlands.jpg`.

---

## Appendix A — Complete unique-media register

Generated from file checksums, image headers and embedded metadata. "Sheet" refers to `journal-research/contact-sheets/sheet-NN.png` and the image's number on that sheet. Where a file exists in both projects, the main-site path is given; the identical file is also in `C:\xampp\htdocs\grottachristmas\images\`.

| # | File | Sheet | Size (px) | KB | Provenance | Also at |
|---|---|---|---|---|---|---|
| 1 | `grotta/images/_DSF9385.jpg.jpeg` | sheet-01 | 3740×3512 | 814 | CAMERA:Fujifilm X-T4 | (same name in Christmas copy) |
| 2 | `grotta/images/_DSF9394.jpg.jpeg` | sheet-01 | 6240×3512 | 2311 | CAMERA:Fujifilm X-T4 | (same name in Christmas copy) |
| 3 | `grotta/images/_DSF9449.jpg.jpeg` | sheet-01 | 6240×3512 | 1567 | CAMERA:Fujifilm X-T4 | (same name in Christmas copy) |
| 4 | `grotta/images/_DSF9517.jpg.jpeg` | sheet-01 | 3512×6240 | 2509 | CAMERA:Fujifilm X-T4 | (same name in Christmas copy) |
| 5 | `grotta/images/_DSF9596.jpg.jpeg` | sheet-01 | 4416×2488 | 8435 | CAMERA:Fujifilm X-T4 | (same name in Christmas copy) |
| 6 | `grotta/images/_DSF9618.jpg.jpeg` | sheet-01 | 4416×1996 | 2539 | CAMERA:Fujifilm X-T4 | (same name in Christmas copy) |
| 7 | `grotta/images/_DSF9634.jpeg` | sheet-01 | 4416×2488 | 8304 | CAMERA:Fujifilm X-T4 | (same name in Christmas copy) |
| 8 | `grotta/images/activities.jpg` | sheet-01 | 5181×3454 | 12465 | CAMERA:Canon EOS | (same name in Christmas copy) |
| 9 | `grotta/images/agapira.jpeg` | sheet-01 | 640×518 | 65 | NO-METADATA | (same name in Christmas copy) |
| 10 | `grotta/images/AV7I1879.jpg` | sheet-01 | 1620×1080 | 574 | CAMERA:Canon EOS | (same name in Christmas copy) |
| 11 | `grotta/images/AV7I1888.jpg` | sheet-01 | 1620×1080 | 389 | CAMERA:Canon EOS | (same name in Christmas copy) |
| 12 | `grotta/images/AV7I1900.jpg` | sheet-01 | 1620×1080 | 550 | CAMERA:Canon EOS | (same name in Christmas copy) |
| 13 | `grotta/images/AV7I1915.jpg` | sheet-01 | 720×1080 | 251 | CAMERA:Canon EOS | (same name in Christmas copy) |
| 14 | `grotta/images/AV7I1924.jpg` | sheet-01 | 720×1080 | 164 | CAMERA:Canon EOS | (same name in Christmas copy) |
| 15 | `grotta/images/AV7I1925.jpg` | sheet-01 | 1620×1080 | 423 | CAMERA:Canon EOS | (same name in Christmas copy) |
| 16 | `grotta/images/AV7I1986.jpg` | sheet-01 | 1620×1080 | 379 | CAMERA:Canon EOS | (same name in Christmas copy) |
| 17 | `grotta/images/AV7I2003.jpg` | sheet-01 | 1529×1080 | 231 | CAMERA:Canon EOS | (same name in Christmas copy) |
| 18 | `grotta/images/AV7I2004.jpg` | sheet-01 | 1620×1080 | 406 | CAMERA:Canon EOS | `grottachristmas/images/mascave.jpg` |
| 19 | `grotta/images/AV7I2009.jpg` | sheet-01 | 1620×1080 | 295 | CAMERA:Canon EOS | (same name in Christmas copy) |
| 20 | `grotta/images/AV7I2035.jpg` | sheet-01 | 1620×1080 | 347 | CAMERA:Canon EOS | (same name in Christmas copy) |
| 21 | `grotta/images/AV7I2051.jpg` | sheet-01 | 720×1080 | 141 | CAMERA:Canon EOS | (same name in Christmas copy) |
| 22 | `grotta/images/AV7I2063.jpg` | sheet-01 | 720×1080 | 165 | CAMERA:Canon EOS | (same name in Christmas copy) |
| 23 | `grotta/images/AV7I2119.jpg` | sheet-01 | 1620×1080 | 475 | CAMERA:Canon EOS | (same name in Christmas copy) |
| 24 | `grotta/images/AV7I2131.jpg` | sheet-01 | 720×1080 | 243 | CAMERA:Canon EOS | (same name in Christmas copy) |
| 25 | `grotta/images/AV7I2140.jpg` | sheet-02 | 720×1080 | 256 | CAMERA:Canon EOS | (same name in Christmas copy) |
| 26 | `grotta/images/AV7I2167.jpg` | sheet-02 | 720×1080 | 182 | CAMERA:Canon EOS | (same name in Christmas copy) |
| 27 | `grotta/images/AV7I2190.jpg` | sheet-02 | 720×1080 | 309 | CAMERA:Canon EOS | (same name in Christmas copy) |
| 28 | `grotta/images/AV7I2195.jpg` | sheet-02 | 1620×1080 | 663 | CAMERA:Canon EOS | (same name in Christmas copy) |
| 29 | `grotta/images/AV7I2234.jpg` | sheet-02 | 720×1080 | 223 | CAMERA:Canon EOS | (same name in Christmas copy) |
| 30 | `grotta/images/AV7I2264.jpg` | sheet-02 | 720×1080 | 194 | CAMERA:Canon EOS | (same name in Christmas copy) |
| 31 | `grotta/images/AV7I2674.jpg` | sheet-02 | 1620×1080 | 633 | CAMERA:Canon EOS | (same name in Christmas copy) |
| 32 | `grotta/images/AV7I2694.jpg` | sheet-02 | 1620×1080 | 649 | CAMERA:Canon EOS | (same name in Christmas copy) |
| 33 | `grotta/images/AV7I2714.jpg` | sheet-02 | 720×1080 | 242 | CAMERA:Canon EOS | (same name in Christmas copy) |
| 34 | `grotta/images/AV7I2753.jpg` | sheet-02 | 720×1080 | 271 | CAMERA:Canon EOS | (same name in Christmas copy) |
| 35 | `grotta/images/AV7I2754.jpg` | sheet-02 | 720×1080 | 277 | CAMERA:Canon EOS | (same name in Christmas copy) |
| 36 | `grotta/images/AV7I2758.jpg` | sheet-02 | 720×1080 | 147 | CAMERA:Canon EOS | (same name in Christmas copy) |
| 37 | `grotta/images/AV7I2799.jpg` | sheet-02 | 720×1080 | 119 | CAMERA:Canon EOS | (same name in Christmas copy) |
| 38 | `grotta/images/AV7I2835.jpg` | sheet-02 | 720×1080 | 134 | CAMERA:Canon EOS | (same name in Christmas copy) |
| 39 | `grotta/images/AV7I2870.jpg` | sheet-02 | 720×1080 | 309 | CAMERA:Canon EOS | `grottachristmas/images/masfamilly.jpg` |
| 40 | `grotta/images/AV7I2903.jpg` | sheet-02 | 720×1080 | 265 | CAMERA:Canon EOS | (same name in Christmas copy) |
| 41 | `grotta/images/AV7I2905.jpg` | sheet-02 | 720×1080 | 265 | CAMERA:Canon EOS | (same name in Christmas copy) |
| 42 | `grotta/images/AV7I3035.jpg` | sheet-02 | 720×1080 | 291 | CAMERA:Canon EOS | (same name in Christmas copy) |
| 43 | `grotta/images/AV7I3045.jpg` | sheet-02 | 720×1080 | 350 | CAMERA:Canon EOS | (same name in Christmas copy) |
| 44 | `grotta/images/AV7I3094.jpg` | sheet-02 | 1620×1080 | 509 | CAMERA:Canon EOS | (same name in Christmas copy) |
| 45 | `grotta/images/AV7I3218.jpg` | sheet-02 | 720×1080 | 218 | CAMERA:Canon EOS | (same name in Christmas copy) |
| 46 | `grotta/images/AV7I3219.jpg` | sheet-02 | 720×1080 | 187 | CAMERA:Canon EOS | (same name in Christmas copy) |
| 47 | `grotta/images/AV7I3289.jpg` | sheet-02 | 720×1080 | 156 | CAMERA:Canon EOS | `grottachristmas/images/maslive.jpg` |
| 48 | `grotta/images/AV7I3324.jpg` | sheet-02 | 1620×1080 | 408 | CAMERA:Canon EOS | (same name in Christmas copy) |
| 49 | `grotta/images/AV7I3329.jpg` | sheet-03 | 720×1080 | 194 | CAMERA:Canon EOS | (same name in Christmas copy) |
| 50 | `grotta/images/AV7I3339.jpg` | sheet-03 | 1620×1080 | 320 | CAMERA:Canon EOS | (same name in Christmas copy) |
| 51 | `grotta/images/AV7I3347.jpg` | sheet-03 | 1620×1080 | 354 | CAMERA:Canon EOS | (same name in Christmas copy) |
| 52 | `grotta/images/AV7I3351.jpg` | sheet-03 | 1620×1080 | 374 | CAMERA:Canon EOS | (same name in Christmas copy) |
| 53 | `grotta/images/AV7I3358.jpg` | sheet-03 | 1620×1080 | 378 | CAMERA:Canon EOS | (same name in Christmas copy) |
| 54 | `grotta/images/AV7I3390.jpg` | sheet-03 | 1620×1080 | 617 | CAMERA:Canon EOS | (same name in Christmas copy) |
| 55 | `grotta/images/AV7I3419.jpg` | sheet-03 | 720×1080 | 212 | CAMERA:Canon EOS | (same name in Christmas copy) |
| 56 | `grotta/images/AV7I3445.jpg` | sheet-03 | 1620×1080 | 421 | CAMERA:Canon EOS | (same name in Christmas copy) |
| 57 | `grotta/images/AV7I3449.jpg` | sheet-03 | 720×1080 | 314 | CAMERA:Canon EOS | (same name in Christmas copy) |
| 58 | `grotta/images/AV7I3474.jpg` | sheet-03 | 1620×1080 | 384 | CAMERA:Canon EOS | (same name in Christmas copy) |
| 59 | `grotta/images/AV7I3476.jpg` | sheet-03 | 1620×1080 | 507 | CAMERA:Canon EOS | (same name in Christmas copy) |
| 60 | `grotta/images/AV7I3495.jpg` | sheet-03 | 1620×1080 | 646 | CAMERA:Canon EOS | (same name in Christmas copy) |
| 61 | `grotta/images/AV7I3500.jpg` | sheet-03 | 1620×1080 | 826 | CAMERA:Canon EOS | (same name in Christmas copy) |
| 62 | `grotta/images/AV7I3580.jpg` | sheet-03 | 1620×1080 | 563 | CAMERA:Canon EOS | (same name in Christmas copy) |
| 63 | `grotta/images/AV7I3625.jpg` | sheet-03 | 1620×1080 | 279 | CAMERA:Canon EOS | (same name in Christmas copy) |
| 64 | `grotta/images/AV7I3645.jpg` | sheet-03 | 1620×1080 | 519 | CAMERA:Canon EOS | (same name in Christmas copy) |
| 65 | `grotta/images/AV7I3725.jpg` | sheet-03 | 720×1080 | 260 | CAMERA:Canon EOS | (same name in Christmas copy) |
| 66 | `grotta/images/AV7I3760.jpg` | sheet-03 | 720×1080 | 363 | CAMERA:Canon EOS | (same name in Christmas copy) |
| 67 | `grotta/images/AV7I3765.jpg` | sheet-03 | 720×1080 | 333 | CAMERA:Canon EOS | (same name in Christmas copy) |
| 68 | `grotta/images/AV7I3890.jpg` | sheet-03 | 720×1080 | 345 | CAMERA:Canon EOS | (same name in Christmas copy) |
| 69 | `grotta/images/AV7I3915.jpg` | sheet-03 | 720×1080 | 197 | CAMERA:Canon EOS | (same name in Christmas copy) |
| 70 | `grotta/images/AV7I3930.jpg` | sheet-03 | 1620×1080 | 151 | CAMERA:Canon EOS | (same name in Christmas copy) |
| 71 | `grotta/images/AV7I3935.jpg` | sheet-03 | 1620×1080 | 429 | CAMERA:Canon EOS | (same name in Christmas copy) |
| 72 | `grotta/images/AV7I3950.jpg` | sheet-03 | 1620×1080 | 731 | CAMERA:Canon EOS | (same name in Christmas copy) |
| 73 | `grotta/images/AV7I4026.jpg` | sheet-04 | 1620×1080 | 581 | CAMERA:Canon EOS | `grottachristmas/images/masritual.jpg` |
| 74 | `grotta/images/AV7I4105.jpg` | sheet-04 | 720×1080 | 276 | CAMERA:Canon EOS | (same name in Christmas copy) |
| 75 | `grotta/images/AV7I4126 (1).jpg` | sheet-04 | 1620×1080 | 315 | CAMERA:Canon EOS | (same name in Christmas copy) |
| 76 | `grotta/images/AV7I4150.jpg` | sheet-04 | 1620×1080 | 664 | CAMERA:Canon EOS | (same name in Christmas copy) |
| 77 | `grotta/images/AV7I4185.jpg` | sheet-04 | 720×1080 | 233 | CAMERA:Canon EOS | (same name in Christmas copy) |
| 78 | `grotta/images/AV7I4215.jpg` | sheet-04 | 720×1080 | 309 | CAMERA:Canon EOS | (same name in Christmas copy) |
| 79 | `grotta/images/AV7I4470.jpg` | sheet-04 | 1620×1080 | 455 | CAMERA:Canon EOS | (same name in Christmas copy) |
| 80 | `grotta/images/AV7I4554.jpg` | sheet-04 | 1620×1080 | 519 | CAMERA:Canon EOS | (same name in Christmas copy) |
| 81 | `grotta/images/AV7I4565.jpg` | sheet-04 | 720×1080 | 174 | CAMERA:Canon EOS | (same name in Christmas copy) |
| 82 | `grotta/images/AV7I4720.jpg` | sheet-04 | 1620×1080 | 777 | CAMERA:Canon EOS | (same name in Christmas copy) |
| 83 | `grotta/images/AV7I4900.jpg` | sheet-04 | 1620×1080 | 396 | CAMERA:Canon EOS | (same name in Christmas copy) |
| 84 | `grotta/images/AV7I4920.jpg` | sheet-04 | 1620×1080 | 401 | CAMERA:Canon EOS | (same name in Christmas copy) |
| 85 | `grotta/images/AV7I4961.jpg` | sheet-04 | 1620×1080 | 475 | CAMERA:Canon EOS | (same name in Christmas copy) |
| 86 | `grotta/images/AV7I4975.jpg` | sheet-04 | 1620×1080 | 598 | CAMERA:Canon EOS | (same name in Christmas copy) |
| 87 | `grotta/images/AV7I5030.jpg` | sheet-04 | 720×1080 | 252 | CAMERA:Canon EOS | (same name in Christmas copy) |
| 88 | `grotta/images/AV7I5060.jpg` | sheet-04 | 1620×1080 | 343 | CAMERA:Canon EOS | (same name in Christmas copy) |
| 89 | `grotta/images/AV7I5065.jpg` | sheet-04 | 720×1080 | 193 | CAMERA:Canon EOS | (same name in Christmas copy) |
| 90 | `grotta/images/AV7I5105.jpg` | sheet-04 | 1620×1080 | 214 | CAMERA:Canon EOS | (same name in Christmas copy) |
| 91 | `grotta/images/AV7I5161.jpg` | sheet-04 | 720×1080 | 327 | CAMERA:Canon EOS | (same name in Christmas copy) |
| 92 | `grotta/images/AV7I5210.jpg` | sheet-04 | 720×1080 | 169 | CAMERA:Canon EOS | (same name in Christmas copy) |
| 93 | `grotta/images/AV7I5215.jpg` | sheet-04 | 720×1080 | 267 | CAMERA:Canon EOS | (same name in Christmas copy) |
| 94 | `grotta/images/AV7I5230.jpg` | sheet-04 | 1620×1080 | 310 | CAMERA:Canon EOS | (same name in Christmas copy) |
| 95 | `grotta/images/AV7I5295.jpg` | sheet-04 | 720×1080 | 179 | CAMERA:Canon EOS | (same name in Christmas copy) |
| 96 | `grotta/images/AV7I5309.jpg` | sheet-04 | 720×1080 | 167 | CAMERA:Canon EOS | (same name in Christmas copy) |
| 97 | `grotta/images/AV7I5336.jpg` | sheet-05 | 1620×1080 | 720 | CAMERA:Canon EOS | `grottachristmas/images/masfooter.jpg` |
| 98 | `grotta/images/AV7I5356.jpg` | sheet-05 | 1620×1080 | 724 | CAMERA:Canon EOS | (same name in Christmas copy) |
| 99 | `grotta/images/AV7I5400.jpg` | sheet-05 | 720×1080 | 213 | CAMERA:Canon EOS | (same name in Christmas copy) |
| 100 | `grotta/images/AV7I5406.jpg` | sheet-05 | 720×1080 | 209 | CAMERA:Canon EOS | (same name in Christmas copy) |
| 101 | `grotta/images/AV7I5475.jpg` | sheet-05 | 720×1080 | 203 | CAMERA:Canon EOS | (same name in Christmas copy) |
| 102 | `grotta/images/AV7I5521.jpg` | sheet-05 | 720×1080 | 275 | CAMERA:Canon EOS | `grottachristmas/images/maswine.jpg` |
| 103 | `grotta/images/AV7I5551.jpg` | sheet-05 | 1620×1080 | 419 | CAMERA:Canon EOS | (same name in Christmas copy) |
| 104 | `grotta/images/AV7I5571.jpg` | sheet-05 | 1620×1080 | 386 | CAMERA:Canon EOS | (same name in Christmas copy) |
| 105 | `grotta/images/AV7I5581.jpg` | sheet-05 | 720×1080 | 177 | CAMERA:Canon EOS | (same name in Christmas copy) |
| 106 | `grotta/images/AV7I5601.jpg` | sheet-05 | 720×1080 | 137 | CAMERA:Canon EOS | (same name in Christmas copy) |
| 107 | `grotta/images/AV7I5656.jpg` | sheet-05 | 720×1080 | 159 | CAMERA:Canon EOS | (same name in Christmas copy) |
| 108 | `grotta/images/AV7I5691.jpg` | sheet-05 | 720×1080 | 219 | CAMERA:Canon EOS | (same name in Christmas copy) |
| 109 | `grotta/images/AV7I5710.jpg` | sheet-05 | 1565×1080 | 186 | CAMERA:Canon EOS | (same name in Christmas copy) |
| 110 | `grotta/images/AV7I5715.jpg` | sheet-05 | 1620×1080 | 380 | CAMERA:Canon EOS | (same name in Christmas copy) |
| 111 | `grotta/images/AV7I5717.jpg` | sheet-05 | 1620×1080 | 375 | CAMERA:Canon EOS | (same name in Christmas copy) |
| 112 | `grotta/images/AV7I5727.jpg` | sheet-05 | 1620×1080 | 335 | CAMERA:Canon EOS | (same name in Christmas copy) |
| 113 | `grotta/images/AV7I5729.jpg` | sheet-05 | 1620×1080 | 327 | CAMERA:Canon EOS | (same name in Christmas copy) |
| 114 | `grotta/images/AV7I5730.jpg` | sheet-05 | 1620×1080 | 341 | CAMERA:Canon EOS | (same name in Christmas copy) |
| 115 | `grotta/images/AV7I5733.jpg` | sheet-05 | 1620×1080 | 321 | CAMERA:Canon EOS | (same name in Christmas copy) |
| 116 | `grotta/images/bbq.jpg` | sheet-05 | 736×1313 | 150 | NO-METADATA | (same name in Christmas copy) |
| 117 | `grotta/images/beer.jpg` | sheet-05 | 736×1105 | 119 | NO-METADATA | (same name in Christmas copy) |
| 118 | `grotta/images/bike.jpg` | sheet-05 | 1200×1500 | 312 | NO-METADATA | (same name in Christmas copy) |
| 119 | `grotta/images/ccafe.jpg` | sheet-05 | 3648×5472 | 11405 | CAMERA:Canon EOS | (same name in Christmas copy) |
| 120 | `grotta/images/ChatGPT Image Jun 11, 2026, 10_19_25 AM (1).png` | sheet-05 | 1163×1352 | 2615 | AI-C2PA:OpenAI | (same name in Christmas copy) |
| 121 | `grotta/images/cocktailhour.jpg` | sheet-06 | 5472×3648 | 10779 | CAMERA:Canon EOS | (same name in Christmas copy) |
| 122 | `grotta/images/coffee.jpg` | sheet-06 | 640×944 | 125 | NO-METADATA | (same name in Christmas copy) |
| 123 | `grotta/images/couplespackage.jpg` | sheet-06 | 3648×3800 | 2313 | CAMERA:Canon EOS | (same name in Christmas copy) |
| 124 | `grotta/images/cycle.png` | sheet-06 | 5815×6760 | 39727 | NO-METADATA | (same name in Christmas copy) |
| 125 | `grotta/images/deluxeroom.jpg` | sheet-06 | 1264×842 | 731 | AI-C2PA:Google(SynthID) | (same name in Christmas copy) |
| 126 | `grotta/images/DSC02548.JPG` | sheet-06 | 3600×2400 | 1235 | CAMERA:Sony A7 IV | (same name in Christmas copy) |
| 127 | `grotta/images/DSC02586.JPG` | sheet-06 | 3600×2400 | 1536 | CAMERA:Sony A7 IV | (same name in Christmas copy) |
| 128 | `grotta/images/DSC02624.JPG` | sheet-06 | 3600×2400 | 1760 | CAMERA:Sony A7 IV | (same name in Christmas copy) |
| 129 | `grotta/images/DSC02670.JPG` | sheet-06 | 3600×2400 | 2319 | CAMERA:Sony A7 IV | (same name in Christmas copy) |
| 130 | `grotta/images/DSC02770.JPG` | sheet-06 | 3600×2400 | 1883 | CAMERA:Sony A7 IV | (same name in Christmas copy) |
| 131 | `grotta/images/DSC02775.JPG` | sheet-06 | 3600×2400 | 3841 | CAMERA:Sony A7 IV | (same name in Christmas copy) |
| 132 | `grotta/images/DSC02788.JPG` | sheet-06 | 2400×3600 | 1756 | CAMERA:Sony A7 IV | (same name in Christmas copy) |
| 133 | `grotta/images/DSC02796.JPG` | sheet-06 | 2400×3600 | 1713 | CAMERA:Sony A7 IV | `grottachristmas/images/masgardens.jpg` |
| 134 | `grotta/images/DSC02802-1.JPG` | sheet-06 | 2400×3600 | 2123 | CAMERA:Sony A7 IV | (same name in Christmas copy) |
| 135 | `grotta/images/DSC02813 (1).JPG` | sheet-06 | 2400×3600 | 1568 | CAMERA:Sony A7 IV | (same name in Christmas copy) |
| 136 | `grotta/images/DSC02819-1.JPG` | sheet-06 | 3600×2400 | 1339 | CAMERA:Sony A7 IV | (same name in Christmas copy) |
| 137 | `grotta/images/DSC02857.JPG` | sheet-06 | 2400×3600 | 903 | CAMERA:Sony A7 IV | (same name in Christmas copy) |
| 138 | `grotta/images/DSC03278.JPG` | sheet-06 | 3600×2400 | 907 | CAMERA:Sony A7 IV | (same name in Christmas copy) |
| 139 | `grotta/images/DSC03393.JPG` | sheet-06 | 2400×3600 | 1294 | CAMERA:Sony A7 IV | (same name in Christmas copy) |
| 140 | `grotta/images/DSC03396.JPG` | sheet-06 | 3600×2400 | 1527 | CAMERA:Sony A7 IV | (same name in Christmas copy) |
| 141 | `grotta/images/DSC03400.JPG` | sheet-06 | 1620×1080 | 251 | CAMERA:Sony A7 IV | (same name in Christmas copy) |
| 142 | `grotta/images/DSC03416.JPG` | sheet-06 | 3600×2400 | 1486 | CAMERA:Sony A7 IV | (same name in Christmas copy) |
| 143 | `grotta/images/DSC03420.JPG` | sheet-06 | 1620×1080 | 270 | CAMERA:Sony A7 IV | (same name in Christmas copy) |
| 144 | `grotta/images/DSC03444.JPG` | sheet-06 | 720×1080 | 235 | CAMERA:Sony A7 IV | (same name in Christmas copy) |
| 145 | `grotta/images/DSC03464.JPG` | sheet-07 | 720×1080 | 109 | CAMERA:Sony A7 IV | (same name in Christmas copy) |
| 146 | `grotta/images/DSC03493.JPG` | sheet-07 | 720×1080 | 105 | CAMERA:Sony A7 IV | (same name in Christmas copy) |
| 147 | `grotta/images/DSC03505.JPG` | sheet-07 | 720×1080 | 125 | CAMERA:Sony A7 IV | (same name in Christmas copy) |
| 148 | `grotta/images/DSC03515.JPG` | sheet-07 | 3600×2400 | 903 | CAMERA:Sony A7 IV | (same name in Christmas copy) |
| 149 | `grotta/images/DSC03522 - Copy - Copy.JPG` | sheet-07 | 3600×2400 | 1312 | CAMERA:Sony A7 IV | (same name in Christmas copy) |
| 150 | `grotta/images/DSC03527.JPG` | sheet-07 | 720×1080 | 196 | CAMERA:Sony A7 IV | (same name in Christmas copy) |
| 151 | `grotta/images/DSC03542.JPG` | sheet-07 | 1620×1080 | 343 | CAMERA:Sony A7 IV | (same name in Christmas copy) |
| 152 | `grotta/images/DSC03544.JPG` | sheet-07 | 3600×2400 | 2155 | CAMERA:Sony A7 IV | (same name in Christmas copy) |
| 153 | `grotta/images/DSC03566.JPG` | sheet-07 | 3600×2400 | 1664 | CAMERA:Sony A7 IV | (same name in Christmas copy) |
| 154 | `grotta/images/DSC03590.JPG` | sheet-07 | 1620×1080 | 216 | CAMERA:Sony A7 IV | (same name in Christmas copy) |
| 155 | `grotta/images/DSC03597.JPG` | sheet-07 | 3600×2400 | 1353 | CAMERA:Sony A7 IV | (same name in Christmas copy) |
| 156 | `grotta/images/DSC03618.JPG` | sheet-07 | 720×1080 | 144 | CAMERA:Sony A7 IV | (same name in Christmas copy) |
| 157 | `grotta/images/DSC03706.JPG` | sheet-07 | 1620×1080 | 414 | CAMERA:Sony A7 IV | (same name in Christmas copy) |
| 158 | `grotta/images/DSC03812.JPG` | sheet-07 | 3600×2400 | 1178 | CAMERA:Sony A7 IV | (same name in Christmas copy) |
| 159 | `grotta/images/DSC03819.JPG` | sheet-07 | 3600×2400 | 1192 | CAMERA:Sony A7 IV | (same name in Christmas copy) |
| 160 | `grotta/images/DSC03832.JPG` | sheet-07 | 3600×2400 | 778 | CAMERA:Sony A7 IV | (same name in Christmas copy) |
| 161 | `grotta/images/DSC03865.JPG` | sheet-07 | 3600×2400 | 1336 | CAMERA:Sony A7 IV | (same name in Christmas copy) |
| 162 | `grotta/images/DSC03910.JPG` | sheet-07 | 3600×2400 | 1491 | CAMERA:Sony A7 IV | (same name in Christmas copy) |
| 163 | `grotta/images/DSC03988copy.JPG` | sheet-07 | 3600×2400 | 769 | CAMERA:Sony A7 IV | (same name in Christmas copy) |
| 164 | `grotta/images/DSC04007.JPG` | sheet-07 | 3600×2400 | 870 | CAMERA:Sony A7 IV | (same name in Christmas copy) |
| 165 | `grotta/images/DSC04010 (1).JPG` | sheet-07 | 2400×3600 | 1368 | CAMERA:Sony A7 IV | (same name in Christmas copy) |
| 166 | `grotta/images/DSC04036.JPG` | sheet-07 | 3600×2400 | 888 | CAMERA:Sony A7 IV | (same name in Christmas copy) |
| 167 | `grotta/images/DSC04076.JPG` | sheet-07 | 2400×3600 | 809 | CAMERA:Sony A7 IV | (same name in Christmas copy) |
| 168 | `grotta/images/DSC04093 (1).JPG` | sheet-07 | 3600×2400 | 1470 | CAMERA:Sony A7 IV | (same name in Christmas copy) |
| 169 | `grotta/images/DSC04853.JPG` | sheet-08 | 2400×3600 | 2086 | CAMERA:Sony A7 IV | (same name in Christmas copy) |
| 170 | `grotta/images/DSC04856.JPG` | sheet-08 | 2400×3600 | 1698 | CAMERA:Sony A7 IV | (same name in Christmas copy) |
| 171 | `grotta/images/DSC04866.JPG` | sheet-08 | 2400×3600 | 1746 | CAMERA:Sony A7 IV | (same name in Christmas copy) |
| 172 | `grotta/images/DSC04884.JPG` | sheet-08 | 2400×3600 | 1010 | CAMERA:Sony A7 IV | (same name in Christmas copy) |
| 173 | `grotta/images/DSC04886.JPG` | sheet-08 | 2400×3600 | 1221 | CAMERA:Sony A7 IV | (same name in Christmas copy) |
| 174 | `grotta/images/DSC04891.JPG` | sheet-08 | 2400×3600 | 1475 | CAMERA:Sony A7 IV | (same name in Christmas copy) |
| 175 | `grotta/images/DSC04898.JPG` | sheet-08 | 2400×3600 | 1847 | CAMERA:Sony A7 IV | (same name in Christmas copy) |
| 176 | `grotta/images/DSC05591.JPG` | sheet-08 | 2400×3600 | 924 | CAMERA:Sony A7 IV | (same name in Christmas copy) |
| 177 | `grotta/images/DSF9609.jpeg` | sheet-08 | 4416×2488 | 6479 | CAMERA:Fujifilm X-T4 | (same name in Christmas copy) |
| 178 | `grotta/images/evening.png` | sheet-08 | 1264×686 | 1411 | NO-METADATA | (same name in Christmas copy) |
| 179 | `grotta/images/finedining.png` | sheet-08 | 1264×842 | 2128 | AI-C2PA:Google(SynthID) | (same name in Christmas copy) |
| 180 | `grotta/images/Fishing.jpg` | sheet-08 | 736×1308 | 202 | NO-METADATA | (same name in Christmas copy) |
| 181 | `grotta/images/gardenterrace.png` | sheet-08 | 1023×1230 | 2671 | NO-METADATA | (same name in Christmas copy) |
| 182 | `grotta/images/Gemini_Generated_Image_4qx75j4qx75j4qx7 (1).png` | sheet-08 | 1264×842 | 2082 | AI-C2PA:Google(SynthID) | (same name in Christmas copy) |
| 183 | `grotta/images/Gemini_Generated_Image_4ykw4y4ykw4y4ykw.png` | sheet-08 | 896×1195 | 3903 | AI-C2PA:Google(SynthID) | (same name in Christmas copy) |
| 184 | `grotta/images/Gemini_Generated_Image_ar8y25ar8y25ar8y.png` | sheet-08 | 1264×842 | 8110 | AI-C2PA:Google(SynthID) | (same name in Christmas copy) |
| 185 | `grotta/images/Gemini_Generated_Image_lwn05ulwn05ulwn0.png` | sheet-08 | 1264×842 | 1942 | AI-C2PA:Google(SynthID) | (same name in Christmas copy) |
| 186 | `grotta/images/Gemini_Generated_Image_o0g94bo0g94bo0g9.png` | sheet-08 | 896×1195 | 3212 | AI-C2PA:Google(SynthID) | (same name in Christmas copy) |
| 187 | `grotta/images/Gemini_Generated_Image_piu9nepiu9nepiu9 (1).png` | sheet-08 | 1264×842 | 1865 | AI-C2PA:Google(SynthID) | (same name in Christmas copy) |
| 188 | `grotta/images/Gemini_Generated_Image_pub0lppub0lppub0 (1).png` | sheet-08 | 1264×842 | 2279 | AI-C2PA:Google(SynthID) | (same name in Christmas copy) |
| 189 | `grotta/images/Gemini_Generated_Image_s1vjszs1vjszs1vj.png` | sheet-08 | 896×1195 | 8295 | AI-C2PA:Google(SynthID) | (same name in Christmas copy) |
| 190 | `grotta/images/Gemini_Generated_Image_ujd6emujd6emujd6.png` | sheet-08 | 1264×842 | 7143 | AI-C2PA:Google(SynthID) | (same name in Christmas copy) |
| 191 | `grotta/images/gorillas.jpg` | sheet-08 | 736×943 | 194 | NO-METADATA | (same name in Christmas copy) |
| 192 | `grotta/images/gym.png` | sheet-08 | 896×1018 | 1370 | NO-METADATA | (same name in Christmas copy) |
| 193 | `grotta/images/gymm.jpg` | sheet-09 | 736×871 | 84 | NO-METADATA | (same name in Christmas copy) |
| 194 | `grotta/images/gymnew.png` | sheet-09 | 1264×842 | 2294 | AI-C2PA:Google(SynthID) | (same name in Christmas copy) |
| 195 | `grotta/images/heroexperiences.jpg` | sheet-09 | 5472×3648 | 13337 | CAMERA:Canon EOS | (same name in Christmas copy) |
| 196 | `grotta/images/ikibariko.png` | sheet-09 | 1536×1024 | 2697 | NO-METADATA | (same name in Christmas copy) |
| 197 | `grotta/images/intro.jpg` | sheet-09 | 5472×3648 | 14392 | CAMERA:Canon EOS | (same name in Christmas copy) |
| 198 | `grotta/images/kingpoolview.png` | sheet-09 | 1239×864 | 2087 | AI-C2PA:Google(SynthID) | (same name in Christmas copy) |
| 199 | `grotta/images/kingroom.png` | sheet-09 | 1024×886 | 1703 | NO-METADATA | (same name in Christmas copy) |
| 200 | `grotta/images/kingvolacnoview.png` | sheet-09 | 1536×1024 | 2693 | AI-C2PA:OpenAI | (same name in Christmas copy) |
| 201 | `grotta/images/livemusic.jpg` | sheet-09 | 736×1104 | 51 | NO-METADATA | (same name in Christmas copy) |
| 202 | `grotta/images/masfestive.jpg` | sheet-09 | 5472×3648 | 10859 | CAMERA:Canon EOS | (same name in Christmas copy) |
| 203 | `grotta/images/masmarket.jpg` | sheet-09 | 800×534 | 101 | NO-METADATA | (same name in Christmas copy) |
| 204 | `grotta/images/maspool.jpg` | sheet-09 | 800×534 | 94 | NO-METADATA | (same name in Christmas copy) |
| 205 | `grotta/images/massage.png` | sheet-09 | 941×1672 | 1480 | AI-C2PA:OpenAI | (same name in Christmas copy) |
| 206 | `grotta/images/nactivities.jpg` | sheet-09 | 4380×2558 | 3715 | CAMERA:Canon EOS | (same name in Christmas copy) |
| 207 | `grotta/images/nature.jpg` | sheet-09 | 720×898 | 309 | NO-METADATA | (same name in Christmas copy) |
| 208 | `grotta/images/ncouples.jpg` | sheet-09 | 3648×3987 | 3095 | CAMERA:Canon EOS | (same name in Christmas copy) |
| 209 | `grotta/images/newtent.png` | sheet-09 | 1537×1023 | 2548 | AI-C2PA:OpenAI | (same name in Christmas copy) |
| 210 | `grotta/images/ngardenterrace.png` | sheet-09 | 1023×966 | 2029 | NO-METADATA | (same name in Christmas copy) |
| 211 | `grotta/images/nigisoro.png` | sheet-09 | 1122×906 | 1421 | NO-METADATA | (same name in Christmas copy) |
| 212 | `grotta/images/nkingroom.png` | sheet-09 | 999×879 | 1455 | NO-METADATA | (same name in Christmas copy) |
| 213 | `grotta/images/noooo.jpg` | sheet-09 | 6960×4640 | 34637 | CAMERA:Canon EOS C50 | (same name in Christmas copy) |
| 214 | `grotta/images/olympic.jpg` | sheet-09 | 735×681 | 71 | NO-METADATA | (same name in Christmas copy) |
| 215 | `grotta/images/painting.jpg` | sheet-09 | 736×1308 | 102 | CAMERA:iPhone 16 Pro | (same name in Christmas copy) |
| 216 | `grotta/images/panorama.jpg` | sheet-09 | 3648×3702 | 2512 | CAMERA:Canon EOS | (same name in Christmas copy) |
| 217 | `grotta/images/pickleball.jpeg` | sheet-10 | 1100×733 | 135 | NO-METADATA | (same name in Christmas copy) |
| 218 | `grotta/images/picleball.jpg` | sheet-10 | 5472×3648 | 18644 | CAMERA:Canon EOS | (same name in Christmas copy) |
| 219 | `grotta/images/riding.png` | sheet-10 | 787×1080 | 1719 | NO-METADATA | (same name in Christmas copy) |
| 220 | `grotta/images/riding4.png` | sheet-10 | 1094×864 | 1468 | NO-METADATA | (same name in Christmas copy) |
| 221 | `grotta/images/ridinggrotta.png` | sheet-10 | 842×1022 | 1935 | NO-METADATA | (same name in Christmas copy) |
| 222 | `grotta/images/scenicwalk.jpg` | sheet-10 | 5226×3484 | 13776 | CAMERA:Canon EOS | (same name in Christmas copy) |
| 223 | `grotta/images/sports.png` | sheet-10 | 1537×1023 | 2828 | AI-C2PA:OpenAI | (same name in Christmas copy) |
| 224 | `grotta/images/standard.JPG` | sheet-10 | 3600×2400 | 1353 | CAMERA:Sony A7 IV | `grottachristmas/images/masrooms.jpg` |
| 225 | `grotta/images/testing.png` | sheet-10 | 1024×1024 | 1678 | AI-C2PA:Google(SynthID) | (same name in Christmas copy) |
| 226 | `grotta/images/thegardens.png` | sheet-10 | 1023×1078 | 2417 | NO-METADATA | (same name in Christmas copy) |
| 227 | `grotta/images/wellness.jpg` | sheet-10 | 3648×4441 | 2835 | CAMERA:Canon EOS | (same name in Christmas copy) |
| 228 | `grottachristmas/christmas-giftbox-market.jpg` | sheet-10 | 800×534 | 107 | C2PA(no AI tag) |  |
| 229 | `grottachristmas/christmas-lounge-pillow-trees.png` | sheet-10 | 1535×1024 | 2989 | AI-C2PA:OpenAI |  |
| 230 | `grottachristmas/christmas-poolside-candles.png` | sheet-10 | 1535×1024 | 3030 | AI-C2PA:OpenAI |  |
| 231 | `grottachristmas/images/cave-glow.jpg` | sheet-10 | 1620×1080 | 319 | NO-METADATA | `grottachristmas/images/web/cave-glow.jpg` |
| 232 | `grottachristmas/images/christmas-bauble-macro.webp` | sheet-10 | 1920×1080 | 116 | NO-METADATA |  |
| 233 | `grottachristmas/images/christmas-lights-macro.webp` | sheet-10 | 1920×1080 | 119 | NO-METADATA |  |
| 234 | `grottachristmas/images/christmas-tree-ornament.webp` | sheet-10 | 1080×1920 | 110 | NO-METADATA |  |
| 235 | `grottachristmas/images/cinema-night.jpg` | sheet-10 | 1600×2000 | 429 | NO-METADATA | `grottachristmas/images/web/cinema-night.jpg` |
| 236 | `grottachristmas/images/DSC03513.JPG` | sheet-10 | 3600×2400 | 674 | CAMERA:Sony A7 IV |  |
| 237 | `grottachristmas/images/family-warm.jpg` | sheet-10 | 720×1080 | 199 | NO-METADATA | `grottachristmas/images/web/family-warm.jpg` |
| 238 | `grottachristmas/images/grotta-xmas-pool-1200.webp` | sheet-10 | 1200×670 | 178 | NO-METADATA |  |
| 239 | `grottachristmas/images/grotta-xmas-pool-2400.webp` | sheet-10 | 2400×1340 | 527 | NO-METADATA |  |
| 240 | `grottachristmas/images/grotta-xmas-pool-portrait.webp` | sheet-10 | 1200×1600 | 271 | NO-METADATA |  |
| 241 | `grottachristmas/images/grotta-xmas-village-1200.webp` | sheet-11 | 1200×670 | 172 | NO-METADATA |  |
| 242 | `grottachristmas/images/grotta-xmas-village-2400.webp` | sheet-11 | 2400×1340 | 489 | NO-METADATA |  |
| 243 | `grottachristmas/images/grotta-xmas-village-portrait.webp` | sheet-11 | 1080×1920 | 334 | NO-METADATA |  |
| 244 | `grottachristmas/images/hero-lounge.jpg` | sheet-11 | 1535×1024 | 160 | NO-METADATA | `grottachristmas/images/web/hero-lounge.jpg` |
| 245 | `grottachristmas/images/herochristmas.jpg` | sheet-11 | 1535×1024 | 472 | NO-METADATA |  |
| 246 | `grottachristmas/images/hf_20261009_093023_1e762cc6-02ab-45ec-8219-621538720042.png` | sheet-11 | 5504×3072 | 29737 | NO-METADATA |  |
| 247 | `grottachristmas/images/hf_20261009_114545_3ae1a4fb-9a49-48e7-8cbe-faa57e5bbf7d.png` | sheet-11 | 5504×3072 | 30805 | NO-METADATA |  |
| 248 | `grottachristmas/images/highlands.jpg` | sheet-11 | 1678×937 | 224 | NO-METADATA | `grottachristmas/images/web/highlands.jpg` |
| 249 | `grottachristmas/images/kkingvolc.JPG` | sheet-11 | 3600×2400 | 1589 | CAMERA:Sony A7 IV |  |
| 250 | `grottachristmas/images/mascinema.avif` | sheet-11 | 1600×2000 | 306 | NO-METADATA |  |
| 251 | `grottachristmas/images/newpollvieww.png` | sheet-11 | 1265×1109 | 2236 | NO-METADATA |  |
| 252 | `grottachristmas/images/pool-bokeh.jpg` | sheet-11 | 1400×467 | 52 | NO-METADATA | `grottachristmas/images/web/pool-bokeh.jpg` |
| 253 | `grottachristmas/images/pool-night.jpg` | sheet-11 | 2000×1334 | 582 | NO-METADATA | `grottachristmas/images/web/pool-night.jpg` |
| 254 | `grottachristmas/images/snowimage.png` | sheet-11 | 1678×937 | 2097 | AI-C2PA:OpenAI |  |
| 255 | `grottachristmas/images/table-warm.jpg` | sheet-11 | 1600×1067 | 231 | NO-METADATA | `grottachristmas/images/web/table-warm.jpg` |
| 256 | `grottachristmas/images/table.jpg` | sheet-11 | 1600×1067 | 214 | NO-METADATA | `grottachristmas/images/web/table.jpg` |
| 257 | `grottachristmas/images/village-map.png` | sheet-11 | 1762×2500 | 12047 | EDIT:Canva |  |

### Videos

| # | File | Duration | Size | KB | Provenance |
|---|---|---|---|---|---|
| V1 | `grottachristmas/images/christmas-bauble-macro.webm` | re-encode of x mass1.mp4 | 1920×1080 | 3177 | NO-META (confirm with producer) |
| V2 | `grottachristmas/images/christmas-lights-macro.webm` | re-encode of x mass .mp4 | 1920×1080 | 3322 | NO-META (confirm with producer) |
| V3 | `grottachristmas/images/christmas-tree-ornament.webm` | re-encode of x mass 4.mp4 | 1080×1920 | 4147 | NO-META (confirm with producer) |
| V4 | `grottachristmas/images/x mass .mp4` | 10.1 s | 1920×1080 | 21117 | NO-META (confirm with producer) |
| V5 | `grottachristmas/images/x mass 2.mp4` | 8.0 s | 1920×1080 | 16585 | NO-META (confirm with producer) |
| V6 | `grottachristmas/images/x mass 3.mp4` | 4.0 s | 1920×1080 | 7990 | NO-META (confirm with producer) |
| V7 | `grottachristmas/images/x mass 4.mp4` | 14.4 s | 1080×1920 | 29534 | NO-META (confirm with producer) |
| V8 | `grottachristmas/images/x mass 5.mp4` | 10.7 s | 1920×1080 | 22187 | NO-META (confirm with producer) |
| V9 | `grottachristmas/images/x mass1.mp4` | 10.0 s | 1920×1080 | 20267 | NO-META (confirm with producer) |

---

## Appendix B — Phase 2 image decisions (3 November 2026)

| Location | Before | After | Why |
|---|---|---|---|
| `blog.html` featured story | `grotta-xmas-village-2400.webp` (AI composite) inside a hidden link, `alt=""` | Same image, kept as a `<figure>` with a visible **"Artist's impression"** badge and alt text that starts "Artist's impression, not a photograph" | It's the only image that conveys the Christmas concept; disclosed instead of removed |
| `blog.html` card 01 (Christmas) | `grotta-xmas-pool-1200.webp` (AI composite) | `DSC03988copy.JPG`: real firepit beside the night pool (Sony A7 IV) | Authentic evening image; decorative (`alt=""`, link hidden from assistive tech) |
| `blog.html` card 02 alt | "A lantern-lit path…" | "A walkway through red volcanic rock in Grotta Resort's cave, a single lamp and a figure in the distance" | Matches what the photo shows |
| `blog.html` card 03 (Musanze) | `highlands.jpg` (origin unverified) | Neutral typographic panel: "Musanze · Northern Rwanda · Photography in preparation" | No camera-verified Musanze landscape exists. Resort photos would misrepresent "Musanze" |
| Article hero | `grotta-xmas-village-2400.webp` with "real" alt text | `DSC03832.JPG`: real pool at night with the tower and buildings lit (Sony A7 IV, 3600×2400) | Authentic, high resolution, matches the "pool" in the standfirst |
| Article figure 1 | `grotta-xmas-pool-2400.webp` + caption "The pool at dusk, dressed for the season." | `grotta-xmas-village-2400.webp` with on-image badge and caption **"Artist's impression… not a photograph of the Village, which opens on 18 December 2026"** | The single remaining illustration, fully disclosed. The AI pool image was removed entirely |
| Article pair, right | `cinema-night.jpg` (provenance unconfirmed) | `AV7I5715.jpg`: the resort restaurant at night (Canon) | Real dining image; caption doesn't claim it's the Frosted Restaurant |
| Article pair caption | "…films under the highland sky." | "A long table beside the pool waterfall, and the resort restaurant after dark. Photographed outside the festive season." | No unverified cinema scene implied |
| Article cave figure | `cave-glow.jpg` (metadata-stripped crop) | `AV7I2004.jpg`: the camera original | Verified provenance; caption notes it was photographed outside the season |
| Article related link | `highlands.jpg` | `AV7I2119.jpg`: garden avenue to the main building (Canon), decorative | Removes the unverified image |
| OG / JSON-LD image (both pages) | `grotta-xmas-village-2400.webp` | `https://grottaresort.rw/images/DSC03832.JPG` | Social and search previews show no illustration without a caption |

**`highlands.jpg` decision:** not classified as AI (no proof), but **not used** anywhere in the Journal until its origin is confirmed. It is still used on `events.html` (outside the Journal scope).

**Still needing management approval:**
1. The artist's impression shows **market chalets**, **reindeer figures**, snow-like ground and crowds. A Christmas Market isn't in the approved MR4 plan. Approve the image, or replace it with a version without chalets.
2. `events.html` and `index.html` (outside the Journal) still use AI Christmas images without disclosure: `herochristmas.jpg` (also the events OG image), `grotta-xmas-*`, `pool-night.jpg`, `cinema-night.jpg`, `highlands.jpg`.
3. Guest and child consent: `AV7I2004` shows an adult and two children (small, at a distance).

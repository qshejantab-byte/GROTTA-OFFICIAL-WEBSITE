# Experiences AI Concierge: Critical Design Reset

Status: visual system v3 implemented and verified locally. Nothing deployed, committed or pushed.
Scope: the Experiences concierge only (`css/concierge.css`, `js/concierge.js`, and the browser test harness). The rest of the page, the shared concierge in `js/components.js` and every backend file are untouched.

## 1. What was wrong, and the new direction

Stage 2 was still a conventional chat window re-skinned in Grotta colours: bordered boxes, gold accents, small uppercase labels, serif display type. The reset drops that vocabulary.

New direction: a quiet, contemporary conversation surface. Tone and spacing separate things, not borders. One strong welcome headline, large tappable suggestion tiles, soft chocolate cards on a black ground, and one inverted (ivory) action per context.

## 2. Colour: exactly three, plus opacity

| Token | Value | Use |
|---|---|---|
| `--k` | `#090807` deep black | panel ground, text on ivory, input field |
| `--c` | `#291B14` dark chocolate | guest bubbles, cards, suggestion tiles, bottom dock, error card |
| `--i` | `#E9E0D6` warm ivory | all text, icons, primary actions (inverted: ivory fill, black label), launcher |

Opacity steps only: ivory at .92 / .78 / .64 (text), .22 / .14 / .09 / .05 (hairlines, tonal fills); black at .60 / .85 (scrim, overlays). No gold, champagne, yellow, green, blue, orange, gradients, multicoloured status or coloured glow. Status is expressed by form (filled ivory pill for "Included", tonal pill otherwise), never hue.

Machine verification: every browser run scans the computed style of every `#ac-root` element and pseudo-element (colour, background, borders, outline, shadow, fill, stroke, background-image, SVG data-URI hex) and fails on any RGB triple other than 9,8,7 / 41,27,20 / 233,224,214 or any gradient. It runs in the welcome, card-reply, error and long-reply states at each width. All passed.

Contrast (WCAG, computed from the tokens):

| Pair | Ratio |
|---|---|
| ivory on black | 15.34 |
| ivory .92 on black / on chocolate | 12.98 / 10.96 |
| ivory .78 on black / on chocolate | 9.35 / 8.26 |
| ivory .64 on black / on chocolate (lowest text tone) | 6.50 / 5.98 |
| black on ivory (primary buttons) | 15.34 |

All text passes AA and AAA for normal text except the .64 tone, which passes AA (>4.5). Decorative hairlines (.14 to .22) are not relied on to convey meaning.

## 3. Typography

System UI sans-serif stack (no extra font download), weights 400 and 600 only, normal letter spacing, no all-uppercase controls, no serif. Welcome headline 1.85rem/1.1 (1.95rem on mobile) at weight 600; message text about 1rem with comfortable line height; helper and privacy text at .78rem and never lower than the .64 ivory tone.

## 4. Layout and component changes

- Launcher: ivory pill with a black icon disc (desktop); 60px ivory circle on mobile, hidden while open. Sits above the existing plan bar (approved).
- Panel: black, 28px radius, a single 1px ring instead of borders; height capped so it never touches the site navigation (`min(760px, 100dvh - plan bar - 5.8rem)`).
- Header: ivory monogram disc, name, small "Demo mode · not live AI" pill (shown only on the mock engine), restart and close icon buttons.
- Welcome: large two-line headline, short paragraph, three numbered chocolate tiles (CSS counter, arrow, staggered entrance) replacing a row of pill chips.
- Messages: guest = chocolate bubble; assistant = open text on black, no box.
- Recommendation cards: chocolate, radius 22, name, summary, status pill, price from the catalogue (app-rendered facts), collapsible Details, one clear "Add to my plan" (ivory) that becomes a tonal "In your plan" with check. No second planner.
- Dock: a chocolate base holding the plan strip ("Your plan · n / Review →"), the pill input with a round ivory send button, and the privacy note.
- Loading: three soft dots. Error recovery: a chocolate card with a "!" mark, calm sentence, ivory "Try again" and tonal "Browse the experiences" / "Prepare my WhatsApp message".
- Mobile: a bottom sheet with a grab handle, 8px side margins, top at 4.3rem, bottom above the plan bar and keyboard offset; welcome starts at the top and all three tiles are visible on 390x844.
- Motion: sheet and message entrance, tile stagger, button press feedback, focus ring on the field. All of it disabled under `prefers-reduced-motion`.

## 5. Screenshots (before = Stage 2, after = reset)

Before: `docs/screenshots/phase5-reset/before/` (18 images). After: `docs/screenshots/phase5-reset/after/` (full set at 1440, 1024, 768, 430, 390).

| State | Before | After |
|---|---|---|
| Welcome desktop | before/w1440-0-welcome.jpg | after/w1440-0-welcome.jpg |
| Active conversation | before/w1440-6-conversation.jpg | after/w1440-6-conversation.jpg |
| Experience recommendation | before/w1440-4-reply.jpg | after/w1440-4-reply.jpg |
| Long response | before/w1440-13-long-reply.jpg | after/w1440-13-long-reply.jpg |
| Error state | before/w1440-10-error-state.jpg | after/w1440-10-error-state.jpg |
| Planner handoff | before/w1440-8-handoff.jpg | after/w1440-8-handoff.jpg |
| Mobile bottom sheet | before/w390-0-welcome.jpg | after/w390-0-welcome.jpg |
| Mobile reply / error | before/w390-4-reply.jpg, w390-10-error-state.jpg | after/ (same names) |

## 6. Responsive and accessibility results

- Browser suite (real clicks and keys in headless Chrome over CDP): 496 checks, 496 passed, 0 failed, at 1440, 1024, 768, 430, 390, plus reply-length, failure-state and reduced-motion runs. Results: `docs/screenshots/phase5-reset/after/results.json`.
- Checks include focus trap and Escape, keyboard operation, live-region announcements, no horizontal scroll, launcher above plan bar, tap targets, keyboard inset, reduced motion, and the palette scan.
- Not run: Edge, real iOS/Android devices, screen-reader testing with a real AT. Those remain for a human pass.

## 7. Backend intact

`php concierge/tests/run.php` (and with `php -n`): 76 tests, 1158 assertions, 0 failed. No file under `concierge/src`, `concierge/kb`, `experiences.html`, `css/experiences.css`, `js/experiences*.js` or `js/components.js` was changed by this task. Provider adapter architecture, mock provider, gateway security, state, KB grounding, FactRenderer, recommendation IDs, add/remove planner actions, WhatsApp handoff (+250 796 149 891; guest presses Send), error handling and session limits are unchanged. No tests were weakened or removed; four palette checks per width were added.

## 8. Files changed

- `css/concierge.css`: rewritten (visual system v3).
- `js/concierge.js`: dock structure (plan strip inside dock), error mark, scroll-to-top for the welcome-only state.
- `concierge/tests/ui-test.js`: palette scan, new screenshot folder.
- `docs/screenshots/phase5-reset/{before,after}/`, this report.

## 9. Critical evaluation and remaining weaknesses

Judged honestly against the brief: the result reads as a contemporary conversation, with clear hierarchy (headline, tiles, cards, one primary action), and a strictly three-colour palette that is machine-checked. Remaining points:

- The ivory-on-ivory-adjacent surfaces rely on tone only; on low-quality screens the chocolate and black separation is subtle. Contrast of text is fine, but the card edge is deliberately soft.
- The input focus ring (ivory .64, 2px) is strong; acceptable for accessibility, could be softened if the client prefers.
- The page behind (gold navigation and buttons) remains gold by instruction; the concierge sits visually apart from it by design.
- The "Demo mode" pill is mock-engine only and disappears with a real provider.
- Visual judgement is mine from screenshots; a human design review on a real phone is still recommended.

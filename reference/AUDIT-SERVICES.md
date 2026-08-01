# /photographyservices/ audit — live measurements @ 1280×720

Reference doc height **5377**. Header is a plain 140px bar — this page has **no
banner photo**, content starts immediately at y=140.

## Block map

| top | h | block type | content |
|---|---|---|---|
| 140 | 525 | flex canvas | "MY / PHOTOGRAPHY / SERVICES" + intro + "Love Stories" label |
| 665 | 667 | `feature-links-multiple-photos` | service cards row 1 |
| 1332 | 51 | divider | |
| 1383 | 110 | flex | "Life Stories" label |
| 1493 | 700 | `block-info` | "Couple Photo Session" |
| 2193 | 40 | spacer | |
| 2233 | 110 | flex | "MORE ABOUT LIFE" label |
| 2342 | 667 | `feature-links-multiple-photos` | service cards row 2 |
| 3009 | 51 | divider | |
| 3060 | 659 | flex | "Business & Branding Services" |
| 3719 | 51 | divider | |
| 3770 | 872 | flex, 1 img | "KIND WORDS" |
| 4642 | 51 | divider | |
| 4693 | 395 | flex, 6 imgs | "START LIVING YOUR DREAM" |
| 5088 | 289 | footer | |

## Intro canvas (block 140, h 525) — canvas-relative

| Element | Box | Position | z |
|---|---|---|---|
| "MY" | 464×65 | 408, 61 | 1 |
| "PHOTOGRAPHY" | 464×70 | 408, 96 | 0 |
| "SERVICES" | 464×60 | 408, 178 | 4 |
| Intro paragraph | 844×108 | 218, 285 | 5 |
| "Love Stories" label | 464×60 | 408, 441 | 3 |

## Service card grid (`feature-links-multiple-photos`, h 667)

| Property | Reference |
|---|---|
| Columns | 3 × 387 @ x = 60 / 447 / 833 |
| Card inner | 357 @ x = 75 (15px inset) |
| Card total height | 617 |
| Background photo | **357 × 464** (ratio 0.769) @ 75, 25 — nothing overlaid |
| Tint | `.feature-links-multiple-photos__tint` full-bleed over the photo |
| Content wrapper | 357 × 153 @ 75, 489 — `text-center`, **below** the photo |
| Title | 36.048 / 43.258, centred, sentence case @ 75, 519 |
| Subtitle | 357 × 50 @ 75, 562 |

Note the photo ratio (0.769) and the 387/357 column geometry are **identical**
to the homepage story cards — the same card system, with a larger title
(36.048 vs 30.032) and a subtitle line instead of category tags + arrow.

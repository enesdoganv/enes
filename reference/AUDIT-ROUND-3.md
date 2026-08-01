# Round-3 verification — reference vs ours, live at 1280×720

Reference: https://www.maxwellartphotography.com/ · Ours: http://localhost:8899/
All values are `getBoundingClientRect` / computed-style reads, not estimates.

## Vertical block map — the decisive test

The reference stacks its blocks with **zero gaps**; every bit of spacing is
internal to a block. Matching that rhythm is what makes the page line up.

| Block | Ref top / height | Ours top / height | Δ |
|---|---|---|---|
| Hero (header block) | 0 / 745 | 0 / 745 | 0 |
| Collage (incl. statement row) | 745 / 1357 | 745 / 1357 | **0 / 0** |
| Stories head | 2102 / 141 | 2102 / 140 | 0 / −1 |
| Stories cards | 2242 / 771 | 2242 / 771 | **0 / 0** |
| Stories button | 3013 / 100 | 3013 / 100 | **0 / 0** |
| About (incl. tagline row) | 3114 / 1373 | 3113 / 1373 | −1 / 0 |
| Kind words | 4487 / 1126 | 4486 / 1126 | −1 / 0 |
| Divider | 5613 / 51 | 5612 / 51 | −1 / 0 |
| View-more button | 5664 / 100 | 5663 / 100 | −1 / 0 |
| Closing strip | 5764 / 395 | 5763 / 396 | −1 / +1 |
| Footer | 6158 / 289 | 6159 / 289 | +1 / 0 |
| **Document height** | **6448** | **6448** | **0** |

Worst single deviation: **1px**.

## Two structural discoveries this round

1. **The statement row lives inside the collage canvas.** The reference's
   REAL / INTENTIONAL / LUXURY row and both full-bleed rules are absolutely
   positioned children of the 1280×1307 collage canvas — at canvas-relative
   y = 1187 (rule), 1212 (words), 1306 (rule) — not a separate section.
2. **The service tagline row lives inside the About canvas.** Likewise, the
   short rule, "MOSTLY FOUND PHOTOGRAPHING", the services line and the closing
   full-bleed rule are children of the 1280×1373 About canvas.

Both are now reproduced as single canvases, which is why the block rhythm lines
up without any compensating margins.

## Element-level positions

### Collage canvas (1280 × 1307)
| Element | Reference | Ours |
|---|---|---|
| Heading | 464×141 @ 170,25 | 464×141 @ 170,25 |
| Image A | 416×594 @ 75,239 | 416×594 @ 75,239 |
| Image B | 274×416 @ 693,25 | 274×416 @ 693,25 |
| Image C | 396×843 @ 884,310 | 396×843 @ 884,310 |
| Image D | 274×416 @ 456,631 | 274×416 @ 456,631 |
| Rule / words / rule | 1187 / 1212 / 1306 | 1187 / 1212 / 1306 |
| Statement columns | 274@75 · 559@361 · 274@931 | 274@75 · 558@361 · 274@931 |

### About canvas (1280 × 1373)
| Element | Reference | Ours |
|---|---|---|
| Heading | 369×141 @ 75,168 | 369×141 @ 75,168 |
| Text | 369×504 @ 123,356 | 369×504 @ 123,356 |
| Button | 241×50 @ 123,894 | 229×50 @ 123,894 |
| Image sm | 178×248 @ 598,96 | 178×248 @ 598,96 |
| Image lg | 464×763 @ 741,132 | 464×763 @ 741,132 |
| Image md | 274×416 @ 598,515 | 274×416 @ 598,515 |
| Eyebrow | 464×67 @ 408,1085 | 464×67 @ 408,1085 |
| Tagline | 844×78 @ 218,1199 | 844×78 @ 218,1199 |

### Stories, testimonials, strip, footer
| Element | Reference | Ours |
|---|---|---|
| Card columns | 387 @ 60 / 447 / 833 | 387 @ 60 / 447 / 833 |
| Card image | 357×464 @ 75 | 357×464 @ 75 |
| Card title | 30.032 / 39.042, centred | identical |
| Card tags | 15.75 / 22.523, ls 2.205, centred | identical |
| Stories title | 47.952 / 51.788 | identical |
| Kudos photo | 416×755 @ 75 (ratio .551) | identical |
| Kudos quote | 559 @ 551, 18/36 | identical |
| Kudos name centre | 830 | 831 |
| Strip images | 6 × 178×202 @ 75…1026 | 6 × 178×202 @ 75…1027 |
| Hero counter | 23×150, top 50%, right 80, −75y | 25×150, right 80, −75y |
| Footer | 1280×289, copy @ 75 | 1280×289, copy @ 75 |

## Remaining deviations, and why

| Item | Δ | Cause |
|---|---|---|
| About button width | 229 vs 241 | French label "En savoir plus" is narrower than "MORE ABOUT MAX". Text metric, not layout. |
| Counter box width | 25 vs 23 | Playfair digit advance vs Freight Big Pro. |
| Statement col 2 | 558 vs 559 | Sub-pixel rounding of the fr track. |
| 1px block offsets | ≤1px | Sub-pixel rounding accumulated through fractional line-heights. |

Nothing above is a layout error; each is a font-metric or rounding artefact of
substituting Playfair Display for the licensed Freight Big Pro.

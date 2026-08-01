# Round-2 audit — live reference measurements @ 1280×720

All values are live computed-style / getBoundingClientRect reads from
https://www.maxwellartphotography.com/, taken at a 1280×720 viewport.
Container inner width is 1130px (x = 75 → 1205).

## 9. Hero slide counter
| Property | Reference |
|---|---|
| Container | `.theme-two-header__slide-count`, `position:absolute` |
| Position | `top:360px` (50%), `right:80px`, `transform:translateY(-75px)` |
| Box | 23 × 150px, `display:flex; flex-direction:column` |
| Current index | 20 × 20 @ (1179, 285) |
| Total index | 23 × 20 @ (1177, 415) |
| Font | 18px / 19.98px, letter-spacing 2.52px, `#fff` |

Ours (before): horizontal, `bottom:2.5rem; left:50%`. **Wrong axis and anchor.**

## 1. Collage section — canvas 1280 × 1307, block docTop 745
| Element | Box | Position (x, y from canvas top) | Ratio |
|---|---|---|---|
| Heading "THE BEST IS / YET TO COME" | 464 × 166 | 170, 25 | — |
| Image A (large left) | 416 × 594 | 75, 239 | 0.701 |
| Image B (upper middle) | 274 × 416 | 693, 25 | 0.658 |
| Image C (tall right) | 396 × 843 | 884, 310 | 0.470 |
| Image D (lower middle) | 274 × 416 | 456, 631 | 0.658 |

Heading font 63.952 / 70.347, left-aligned, z-index 3 (sits above images).

## 2. Statement row
| Property | Reference |
|---|---|
| Rule above | full-bleed 1280 × 1px, `rgb(246,246,242)`, docTop 1957 |
| Words | docTop 1982, height 70, font 63.952 / 70.347, centred |
| Rule below | full-bleed 1280 × 1px, docTop 2076 |
| Column 1 | 274px @ x=75 (≈3/12) |
| Column 2 | 559px @ x=361 (≈6/12) |
| Column 3 | 274px @ x=931 (≈3/12) |
| Gaps | 25px above words, 24px below |

Ours (before): eyebrow-scale words with `·` separators wrapping to two lines,
plus a paragraph, no rules. **Completely different treatment.**

## 3. Story cards (`.block-recent-posts`)
| Property | Reference |
|---|---|
| Columns | 3 × 387px at x = 60, 447, 833 (no gutter, 15px inner padding) |
| Card image | 357 × 464, ratio **0.769**, nothing overlaid |
| Title | 30.032 / 39.042, **centred**, `#1C1C1A` |
| Category tags | 15.75 / 22.523, letter-spacing 2.205px, uppercase, centred |
| Arrow | `→` centred below tags (x=253 = column centre) |
| Button below | "ALL OF MY PHOTOGRAPHY WORK", 376 × 49 @ (452, 3038) |

## 5. Service tagline row
| Property | Reference |
|---|---|
| Eyebrow "MOSTLY FOUND PHOTOGRAPHING" | 20.048 / 33.280, ls 3.809px, uppercase, centred |
| Tagline | 30.032 / 39.042, centred, 753 × 77 @ (266, 4312) |

## 4. Testimonial spotlight (`KIND WORDS`, block 1280 × 1126 @ 4486)
| Property | Reference |
|---|---|
| Heading | 63.952 / 70.347, **left**-aligned @ (75, 4547) |
| Photo | 416 × 755, ratio **0.551** @ (75, 4654) |
| Name | 36.048 / 43.258, centred @ (646, 4618) |
| Location | 15.75 / 22.523, ls 2.205px, uppercase, centred @ (742, 4691) |
| Quote | 18 / **36** (line-height 2.0), left-aligned, 559 wide @ (551, 4761) |
| Button | "MORE KIND WORDS" below the quote |

Ours (before): three equal cards in a grid. **Wrong structure.**

## 6. Closing image strip (block 1280 × 395 @ 5762)
| Property | Reference |
|---|---|
| Heading "START LIVING YOUR DREAM" | 63.952 / 70.347, centred, 1130 wide @ (75, 5823) |
| Images | **6** × 178 × 202, ratio **0.883**, all at y = 5930 |
| x positions | 75, 265, 456, 646, 836, 1026 → 12px gap |

## 7. Footer (block 1280 × 289 @ 6157)
| Property | Reference |
|---|---|
| Layout | single flex row, copyright `mr-auto` (left), socials right |
| Wrapper | 1160 wide @ x=60, content row 29px tall @ y=6277 |
| Vertical padding | 120px top |
| Copyright | 14.625 / 29.25, `#1C1C1A`, left-aligned |
| Right side | Instagram, Pinterest, LinkedIn icons + back-to-top arrow |

Ours (before): three-column footer with studio blurb, link columns and contact
block. **Belongs to a different design.**

## 10. Navigation
Reference: About Max · **My Work** · Services · Business · Education · Contact.
Ours was missing a "My Work" equivalent.

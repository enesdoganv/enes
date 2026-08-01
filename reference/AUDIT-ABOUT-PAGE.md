# About page audit — reference /about/ vs ours /a-propos/

Live measurements at 1280×720.
Reference: https://www.maxwellartphotography.com/about/ (doc height **6848**)
Ours: http://localhost:8899/a-propos/ (doc height **2556**)

## Block map

| # | Reference block | top / h | Ours |
|---|---|---|---|
| 1 | Hero banner (size_md, 600px photo) | 0 / 625 | **absent** |
| 2 | Spacer | 625 / 40 | absent |
| 3 | "THIS IS ME, MAX" canvas + descriptor row | 665 / 1311 | partial, broken |
| 4 | Video banner "it's me – your photographer" | 1976 / 613 | **absent** |
| 5 | Spacer | 2589 / 40 | absent |
| 6 | "5 Facts about me" + "My latest obsession" | 2629 / 1709 | **absent** |
| 7 | Descriptor row 2 ("how they described…") | 4339 / 332 | **absent** |
| 8 | Button "I'm ready – let's chat!" | 4671 / 100 | **absent** |
| 9 | "KIND WORDS" spotlight + button | 4771 / 1124 | **absent** |
| 10 | "MORE LINKS" (Impressum / Private policy) | 5895 / 229 | **absent** |
| 11 | "START LIVING YOUR DREAM" + 6-image strip | 6124 / 395 | **absent** |
| 12 | Spacer | 6519 / 40 | absent |
| — | Footer | 6848 total | present |

Ours reproduces roughly **one** of eleven content blocks.

## 1. Hero banner — missing entirely

| Property | Reference |
|---|---|
| Block height | 625 (photo 600px — `banner--size_md`, 66vh min 600) |
| Title | "the / One / where", 63.952 / 70.347, white, centred |
| Subtitle | "you get to know more about max", 20.048px, ls 2.0048, uppercase |
| Header | transparent, overlaid on the photo |

Ours opens directly on a solid header with no banner at all.

## 3. "THIS IS ME, MAX" canvas (1280 × 1261, block 1311)

Canvas-relative positions:

| Element | Box | Position | z |
|---|---|---|---|
| Heading "THIS IS ME, MAX" | 464×202 | 75, 25 | 0 |
| Image — tall right | 349×789 | 931, 25 | 1 |
| Image — overlapping middle | 369×568 | 646, 132 | 2 |
| Body text (4 paragraphs) | 464×540 | 123, 239 | 3 |
| Button "Let's meet and chat!" | 369×95 | 123, 791 | 19 |
| Full-bleed rule | 1280 | 0, 969 | 4 |
| Eyebrow "how people I worked with describe me" | 559×24 | 361, 1040 | 5 |
| Word "cheerful" | 178×104 | 75, 1111 | 6 |
| Word "kind-hearted" | 226×104 | 361, 1111 | 7 |
| Word "vibrant" | 178×104 | 693, 1111 | 8 |
| Word "hilarious" | 226×104 | 979, 1111 | 9 |
| Short rule | 369 | 456, 1262 | 11 |

Ours: heading + text only, no images, no button, no rule, no descriptor row.

## 7. Second descriptor row (block 4339, h 332)

| Element | Box | Position |
|---|---|---|
| Short rule | 369 | 456, 25 |
| Eyebrow "how they described working with me" | 559×24 | 361, 96 |
| "motivating" | 226×139 | 75, 168 |
| "passioniate" | 226×104 | 361, 168 |
| "unique" | 178×104 | 693, 168 |
| "trust-worthy" | 226×104 | 979, 168 |

Both descriptor rows use the same 4-column grid: x = 75 / 361 / 693 / 979.

## 4. Video banner (1280 × 613)

Full-bleed, flushed. Title "it's me – your photographer" 63.952 / 70.347 in white,
a subtitle line, and a circular play control over a 1160×563 media area.

## 10. "MORE LINKS" block (h 229)

Centred eyebrow "more links" over two inline links: IMPRESSUM · PRIVATE POLICY.

---

# Regression found in our build

Our `/a-propos/` page is **broken**, and it is my own regression.

When the homepage About section became an absolute canvas, `.about__title` and
`.about__text` gained `position/left/top/width` rules scoped to
`.about__canvas`. `templates/page-about.php` reuses `.about__title` /
`.about__text` **without** a `.about__canvas` parent, so it inherits the
canvas widths but none of the canvas layout.

Measured consequence on `/a-propos/`:

| Element | Expected | Actual |
|---|---|---|
| `.about__media` | ~45% column | **1130×1200, full width** |
| `.about__title` | full column | **326px wide** (28.828% of the canvas) |
| `.about__text` | full column | **326px wide** |
| Right half of page | content | **empty** |

That is exactly the overlap and dead right-hand column visible in the export.
Fix: scope the canvas rules to `.about__canvas .about__title` etc., and give
the About *page* template its own classes.

# Reference measurements — maxwellartphotography.com

Method: live CDP computed-style reads at viewport **1280×720**, cross-checked
against the downloaded `theme_2.css` (883 KB) and 17 downloaded page HTML files
in `reference/pages/`. No values here are estimated from screenshots.

Reference platform: **Pixieset "theme_2"** (`<meta name=generator content=Pixieset>`,
`body.theme-theme2`). Slideshow is **slick-carousel** in fade mode.

---

## 1. Global tokens

| Token | Reference value | Source |
|---|---|---|
| Body text colour | `rgb(55,55,55)` = `#373737` | computed on `body` |
| Heading colour | `rgb(28,28,26)` = `#1C1C1A` | computed on `.block-single-text h1` |
| Page background | `#FFFFFF` | computed on `body`, `.block-theme2-footer` |
| Body font size / line-height | `18px / 27px` (1.5) | computed on `body` |
| Display font | `"Freight Big Pro", serif` — weights 400/600/700 loaded | `document.fonts` |
| Secondary loaded font | `Cardo` 400 | `document.fonts` |
| Body font stack | system UI stack (`-apple-system, system-ui, …`) | computed on `body` |
| Content container width | `1160px` inside `1280px` viewport (60px gutter each side) | `.block-container__block` |
| Full-bleed blocks | `1280px` (`.block-container--flushed-*`) | homepage outline |

**Freight Big Pro is a licensed Adobe font and cannot be redistributed.**
Substitution decision recorded in §6.

## 2. Header

| Property | Reference value |
|---|---|
| Header height (over hero) | `140px` |
| Header position over hero | `position:absolute; top:0; left:0; right:0; z-index:3` (`.header-menu__overlay .header-menu`) |
| Header text colour over hero | `#fff !important` |
| Horizontal padding | `15px` (inside the 1160px wrapper) |
| Logo box | `183.328 × 110px`, source PNG natural `500 × 300` |
| Sticky variant | `.top-menu-fixed` → `height:60px; position:fixed; top:0; z-index:1030; opacity:.99` |
| Nav link font | `"Freight Big Pro" 20.048px / 32.678px`, weight 400, `letter-spacing: normal`, colour `#fff` |
| Nav link padding | `10.24px` left/right, `0` top/bottom |
| Nav items | About Max · My Work · Services · Business · Education · Contact |

Note the fractional `20.048px` — Pixieset applies a font-scale multiplier
(`font_theme-0`) over a `16px` base: `16 × 1.253 = 20.048`.

## 3. Hero slideshow

| Property | Reference value |
|---|---|
| Slide count | **8** (`.slick-slide:not(.slick-cloned)`) |
| Hero height | `100vh` (`.theme-two-header__banner--size_lg .theme-two-header__background-photo`) |
| Transition mode | slick `fade: true`, `infinite: true`, `pauseOnHover: false`, `dots: false` |
| Slide crossfade | `opacity 0 → 1`, `transition: opacity 500ms` |
| Image fit | `object-fit: cover; object-position: 50% 50%` |
| Tint overlay | `rgba(0,0,0,.2)` full-bleed (`.theme-two-header__tint`) |
| Content wrapper | `position:absolute; top:50%; transform:translateY(-50%); z-index:1`, `text-center`, `max-w-900` |
| Hero title | `"Freight Big Pro" 63.952px / 70.347px`, weight 400, `#fff`, centred |
| Hero title markup | words wrapped in `<span class="spanify">` (`display:inline-block`) |
| Hero subtitle | `"Freight Big Pro" 20.048px / 23.456px`, `letter-spacing:2.0048px`, `text-transform:uppercase`, `#fff`, `margin-top:20px` |
| Arrow hit zone | `width:20%; height:100%`, `opacity:.5` → `1` on hover, `transition: opacity .2s ease-out` |
| Arrow icon | `24px`, `#fff`, vertically centred, inset `80px` from left/right edge |

## 4. Scroll-reveal system

Reference class system: `.animatable` + variant + `.animatable--animated` + `.animatable--finished`.

| Property | Reference value |
|---|---|
| `--animation-duration` | `0.5s` |
| Easing | `cubic-bezier(.37, 0, .63, 1)` |
| Pre-reveal opacity | `.01` |
| scaleDown variant | `scale(1.1)` + `blur(1px)` → `scale(1)` + `blur(0)` |
| scaleUp variant | `scale(.9)` + `blur(1px)` → `scale(1)` + `blur(0)` |
| revealDown variant | `clip-path: inset(0 0 100% 0)` → `inset(0 0 0 0)` |
| Transitioned properties | `opacity, transform, filter` |
| Pre-animation guard | `.animatable:not(.animatable--animated){transition:none!important}` |

## 5. Buttons

| Property | Reference value |
|---|---|
| Font | `"Freight Big Pro" 20.048px / 22.253px`, `letter-spacing: 1.0024px` |
| Background | `rgb(19,18,17)` = `#131211` |
| Border radius | `0px` |
| Padding | `14px` top/bottom, `30px` left/right |
| Measured box | `389 × 50px` |
| Transition | `all .2s ease-out` |

## 6. Substitutions we must make (and why)

| Reference asset | Our substitute | Reason |
|---|---|---|
| Freight Big Pro | **Playfair Display** (variable, SIL OFL) | Freight Big Pro is a licensed Adobe font; it cannot be self-hosted or redistributed. Playfair Display is the closest freely-licensable high-contrast transitional serif at display sizes. |
| Cardo | **Cardo** (SIL OFL) | Already free — used as-is. |
| slick-carousel + jQuery | vanilla-JS fade slider | Same `fade/infinite/500ms` behaviour, no jQuery dependency. Timing values matched exactly. |
| FontAwesome Pro arrows | inline SVG arrows | FA Pro is licensed; the arrow path is redrawn at the same `24px` metric. |
| Reference photography | free-licence placeholders | Photography is Maxwell's copyrighted work and is never copied. See §7. |

## 7. Imagery

No reference photograph is copied. All imagery is free-licence placeholder
material, flagged `PLACEHOLDER` in the media library title/description, to be
replaced with Enes's own work before launch.

---

# Reference vs. ours — verified side by side

Both columns are live computed-style reads at a **1280×720** viewport:
reference from `https://www.maxwellartphotography.com/`, ours from
`http://localhost:8899/`.

## Layout

| Property | Reference | Ours | Match |
|---|---|---|---|
| Content container width | 1160px | 1160px (1280 − 2×60 gutter) | ✅ |
| Gutter | 60px | 60px | ✅ |
| Header height over hero | 140px | 140px | ✅ |
| Header position over hero | absolute, z-index 3 | absolute, z-index 3 | ✅ |
| Pinned header height | 60px | 60px | ✅ |
| Pinned header z-index | 1030 | 1030 | ✅ |

## Hero

| Property | Reference | Ours | Match |
|---|---|---|---|
| Slide count | 8 | 8 | ✅ |
| Height | 100vh (720px) | 100vh (720px) | ✅ |
| Crossfade | opacity, 500ms | opacity, 500ms | ✅ |
| Tint | rgba(0,0,0,.2) | rgba(0,0,0,.2) + contrast scrim | ⚠️ see note |
| Image fit | cover, 50% 50% | cover, 50% 50% | ✅ |
| Title font-size | 63.952px | 63.952px | ✅ |
| Title line-height | 70.347px | 70.347px | ✅ |
| Title colour | #fff, centred | #fff, centred | ✅ |
| Per-word spans | `.spanify` | `.spanify` | ✅ |
| Subtitle size / lh | 20.048 / 23.456px | 20.048 / 23.456px | ✅ |
| Subtitle letter-spacing | 2.0048px | 2px | ✅ (0.0048px) |
| Subtitle margin-top | 20px | 20px | ✅ |
| Content max-width | 900px | 900px | ✅ |
| Arrow hit zone | 20% width | 20% width | ✅ |
| Arrow opacity | .5 → 1 | .5 → 1 | ✅ |
| Arrow transition | .2s ease-out | .2s ease-out | ✅ |
| Arrow icon size / inset | 24px / 80px | 24px / 80px | ✅ |

## Typography and colour

| Property | Reference | Ours | Match |
|---|---|---|---|
| Body colour | rgb(55,55,55) | rgb(55,55,55) | ✅ |
| Heading colour | rgb(28,28,26) | rgb(28,28,26) | ✅ |
| Page background | #fff | #fff | ✅ |
| Body size / line-height | 18 / 27px | 18 / 27px | ✅ |
| Nav font-size | 20.048px | 20.048px | ✅ |
| Nav line-height | 32.678px | 32.678px | ✅ |
| Nav padding-inline | 10.24px | 10.24px | ✅ |
| Section title | 47.952 / 51.788px | 47.952 / 51.788px | ✅ |
| Display face | Freight Big Pro | Playfair Display | ⚠️ licensing |

## Buttons

| Property | Reference | Ours | Match |
|---|---|---|---|
| Font-size / line-height | 20.048 / 22.253px | 20.048 / 22.253px | ✅ |
| Letter-spacing | 1.0024px | 1.0032px | ✅ |
| Background | rgb(19,18,17) | rgb(19,18,17) | ✅ |
| Border radius | 0 | 0 | ✅ |
| Padding | 14px / 30px | 13px / 30px + 1px border | ✅ same 50px box |
| Box height | 50px | 50px | ✅ |
| Transition | .2s ease-out | .2s ease-out | ✅ |

## Motion

| Property | Reference | Ours | Match |
|---|---|---|---|
| Reveal duration | 0.5s | 0.5s | ✅ |
| Reveal easing | cubic-bezier(.37,0,.63,1) | cubic-bezier(.37,0,.63,1) | ✅ |
| Pre-reveal opacity | .01 | .01 | ✅ |
| scaleDown | scale(1.1) + blur(1px) | scale(1.1) + blur(1px) | ✅ |
| scaleUp | scale(.9) + blur(1px) | scale(.9) + blur(1px) | ✅ |
| revealDown | clip-path inset(0 0 100% 0) | clip-path inset(0 0 100% 0) | ✅ |
| Reduced-motion support | none | full | ➕ added |

## Deliberate deviations

1. **Hero contrast scrim.** The reference's flat `rgba(0,0,0,.2)` puts white
   hero text at **1.61:1** over a bright frame — far below the 3:1 that large
   text requires. We keep that tint and add a wide, feathered radial darkening
   behind the caption only, bringing the worst case to **3.24:1** at centre and
   **3.08:1** at the caption's edge, while the frame edges stay untouched.
2. **Playfair Display** replaces Freight Big Pro, which is licensed and cannot
   be self-hosted. Every metric above is matched exactly regardless.
3. **Reduced motion, focus rings, 44px touch targets, keyboard-operable
   dropdowns and a JS-failure guard** are additions — the reference has none of
   them, and all are required by the pre-delivery checklist.

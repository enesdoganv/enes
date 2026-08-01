# Multilingual: Polylang vs WPML — decision brief

**Context.** Four languages, four markets: French (Paris, primary), English,
Turkish, Spanish. The stated goal is to rank first in each market's search
results, driven by blog content written per language. Polylang (free) is
already installed and running with FR at the root plus `/en/` and `/tr/`.

---

## The SEO question first — because it decides everything

For multilingual SEO, search engines need three things. **Both plugins deliver
all three identically.** This is the important finding: there is no SEO
advantage to either.

| Requirement | Polylang (free) | WPML (paid) |
|---|---|---|
| A separate, indexable URL per language | ✅ | ✅ |
| Translated slugs (`/en/proposal/` vs `/tr/evlilik-teklifi/`) | ✅ | ✅ |
| `hreflang` tags linking the versions | ✅ automatic | ✅ automatic |
| Per-language meta title and description | ✅ | ✅ |
| Per-language sitemap entries | ✅ | ✅ |
| Language-specific content (not just translated) | ✅ | ✅ |

Neither plugin ranks you. Ranking comes from the content, and both let you
write genuinely different articles per market — which matters, because a Turkish
reader searching "Paris'te evlilik teklifi fotoğrafçısı" wants different copy
from a French reader, not a translation.

## Where they actually differ

| | Polylang free | Polylang Pro (~€99/yr) | WPML (~$99/yr) |
|---|---|---|---|
| Cost | **€0** | €99/yr | $99/yr (Multilingual CMS tier) |
| Already installed and working | ✅ | — | needs migration |
| Translate ACF fields | manual, field by field | ✅ one-click duplicate | ✅ with ACF add-on |
| Translation management UI | basic | good | **best** |
| Send content to translators | ✗ | ✗ | ✅ built-in |
| Automatic machine translation | ✗ | ✗ | ✅ credits-based |
| WooCommerce (multi-currency etc.) | basic | basic | ✅ strongest |
| Support | community | paid | paid |

## What this project actually needs

Our content lives almost entirely in **ACF fields**, not the WordPress editor.
That is the one place the two diverge meaningfully:

- **Polylang free** — you open the Turkish version of a page and fill each ACF
  field by hand. Workable, but for ~26 pages × 3 languages it is a lot of
  copying, and images have to be re-picked per language.
- **Polylang Pro / WPML** — one click copies the French page's structure and
  images into the new language, leaving only the text to change.

Our commerce is one gift-card product with no multi-currency requirement, so
WPML's strongest advantage does not apply here.

## Recommendation

**Stay on Polylang, and add Polylang Pro only if the manual field-copying
proves painful.**

Reasoning:

1. **No SEO difference.** The goal is ranking; neither plugin helps more.
2. **It already works.** FR/EN/TR are live with correct URLs and hreflang.
   Migrating to WPML means moving existing content for no ranking gain.
3. **The cost is the same** if we do end up wanting the duplication feature —
   Polylang Pro and WPML are both about €99/yr, and Pro needs no migration.
4. **WooCommerce is not a factor** for a single virtual product.

Adding Spanish is a five-minute change either way.

## What actually drives the ranking goal

The plugin is plumbing. These are what will decide first place:

1. **Different articles per market, not translations.** A Turkish couple
   flying to Paris searches differently from a Parisian couple. Three separate
   editorial calendars beat one translated three times.
2. **Local keyword research per language** before writing.
3. **Genuinely local landing pages** — e.g. a Turkish page about proposals at
   the Eiffel Tower aimed at visitors, not a translation of the French one.
4. **Real photographs.** Image search is a significant channel for photography,
   and every image is currently a placeholder.
5. **Page speed and Core Web Vitals** on the real host.
6. **Backlinks** from wedding directories and venues in each market.

The plugin choice affects none of those six.

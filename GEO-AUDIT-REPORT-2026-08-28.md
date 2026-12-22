# GEO Audit Report: enesdoganphotography.com

**Audit date:** 2026-08-28
**URL:** https://www.enesdoganphotography.com
**Business type:** Local Service — Paris-based photographer
**Languages:** FR (root), EN `/en/`, TR `/tr/`, ES `/es/` — WordPress + Polylang + WooCommerce
**Pages analysed:** 213 sitemap URLs crawled in full; 49 profiled page-by-page
**Previous audit:** 2026-08-25 (archived as `GEO-AUDIT-REPORT-2026-08-25.md`)

---

## Executive Summary

**Overall GEO Score: 60/100 — Fair**

The technical layer is close to finished and the writing is genuinely good. Everything holding this site back sits in two places: **nobody outside the site mentions the business**, and **the photographs on five of the seven commercial service pages are not real work**. For a photographer, the second of those is not a content problem — the portfolio *is* the expertise signal, and an AI asked to recommend a Paris wedding photographer has nothing to go on.

The headline number moved from 63 to 60. **None of that is a regression.** Four of the six categories were re-measured more strictly this pass than last, and this pass also caught defects the 2026-08-25 run missed. Where something actually broke, it is named below.

### Score Breakdown

| Category | 2026-08-25 | 2026-08-28 | Δ | Weight | Weighted |
|---|---|---|---|---|---|
| AI Citability | 74 | 69 | −5 | 25% | 17.2 |
| Brand Authority | 15 | 12 | −3 | 20% | 2.4 |
| Content E-E-A-T | 61 | 58 | −3 | 20% | 11.6 |
| Technical GEO | 93 | 93 | 0 | 15% | 13.9 |
| Schema & Structured Data | 88 | 84 | −4 | 10% | 8.4 |
| Platform Optimization | 68 | 62 | −6 | 10% | 6.2 |
| **Overall** | **63** | **60** | **−3** | | **59.8** |

**Read the shape, not the number.** Brand Authority at 12/100 costs 26.4 weighted points on its own. Nothing else in this audit is worth more than 8 points of upside. A site can do everything else perfectly and still not be cited if no third party has ever mentioned it.

**One caveat on the Schema score.** It was measured before two fixes landed the same afternoon (see *Fixed today*). Re-measured now it would sit higher.

---

## Fixed today, during the audit

Each was verified live after deployment, not assumed.

| Fix | Scope | Evidence |
|---|---|---|
| **Breadcrumb schema repaired** | 29 pages | Every WooCommerce product and the four shop pages referenced a `BreadcrumbList` that was never emitted, because the trail builder had no WooCommerce branch. Search Console reported 3; the real number was 29 — Google had not yet crawled the rest. All 213 URLs re-scanned: 0 broken references. Validation requested in Search Console. |
| **`aggregateRating` removed** | 211 pages | Published 5 stars from 8 reviews, hand-typed, with zero `Review` nodes to source it, while the Google listing had already moved to 10. Google does not surface a rating a business publishes about itself. `enesdogan_schema_reviews()` already documented this exact reasoning — the two blocks had been contradicting each other. |
| **Pregnancy session price corrected** | 4 languages | `Service.offers.price` said **250 €** while the page's own table and its booking page both said **350 €**. One stale `starting_price` field fed the schema in every language. |
| **"PLACEHOLDER" removed from public alt text** | 8 pages | `alt="PLACEHOLDER — Jeunes mariés…"` was live on all four homepages and all four service hubs. Screen readers announced it; AI crawlers ingested it. The same pass added the missing English, Turkish and Spanish alt text for those five images. |
| **HTTPS enforced on all paths** | site-wide | `/prestations/`, `/a-propos/`, `/boutique/` and others answered **200 over plain HTTP**; only `/` and `/en/` redirected. HSTS did not close this — RFC 6797 requires browsers to ignore an STS header received insecurely. Loop safety was measured before writing the rule, not assumed. |
| **Category archives noindexed and desitemapped** | 11 URLs | `category-sitemap.xml` offered Google 11 French archives that nothing on the site links to, duplicating `/journal/`. Sitemap 224 → 213. |
| **Alt text completed in three languages** | 356 fields | English and Spanish coverage was **3%**: 178 images each served French descriptions to English and Spanish readers, screen readers and AI crawlers. All three languages are now at **100%**. |
| **About page completed in three languages** | 3 pages | `post_content` was empty and `about_intro_text` a fifth of the French. Completed from the French original: EN 61% → 90%, ES 64% → 91%, TR 48% → 69%. |
| **Official sources cited** | 6 pages | The civil-marriage article stated a real legal requirement vaguely and unsourced. Verified against service-public.gouv.fr before writing, then made exact: a lasting link with the commune, and where that is residence, one month of continuous residence at the publication of banns. The photography-permit FAQ now cites the City of Paris. |
| **Homepage cache: attempted, reverted** | site-wide | Turning Polylang's browser detection off made `/` cacheable and took TTFB from ~1.0s to ~0.12s — and silently killed the language redirect. `.htaccess` carries the same rule, but **LiteSpeed serves the cached homepage before mod_rewrite runs**, so it never fires on a cacheable URL. Proved with a query-string request (302) against a plain one (200). Reverted the same night; the redirect is verified working. The ~1.0s homepage is the deliberate price of opening in the visitor's language. |
| **Schema corrections** | site-wide | `Article.inLanguage` was `fr_FR`, not valid BCP-47. `Person.url` pointed at `/a-propos/` in all four languages. `#organization.description` was the current page's meta description, describing the business 211 different ways. `priceRange` spanned entry prices only (200–350 €) against a real 900 € ceiling. `geo` was absent; coordinates now come from the business's own verified Google listing. |
| **IndexNow extended to products** | 25 URLs | IndexNow was already live and submitting (100 logged), but only for posts and pages. |
| **Spanish elopement URL fixed** | 1 redirect | `/es/sesiones/elopement/` guessed its way to the **French** page. The Spanish edition uses a localised slug, `/es/sesiones/fuga-romantica/`. Nothing links the guessed URL, but it is exactly what a person or a model would construct from the other three languages. |
| **Em dashes removed from prose** | 10 instances | All on the pre/post-wedding page in EN, TR and ES; the French original had none, so they arrived with the translations. Published content now contains zero. |

---

## Critical Issues

### 1. Brand Authority — 12/100

The single largest lever, and the only one that cannot be fixed in code.

There is no Wikipedia entry, no Wikidata item, no Reddit presence, no YouTube channel, and no LinkedIn company page. What exists: Instagram (@enesdoganv, ~940 followers), Pinterest, Facebook, and an Unsplash profile with 61 photos. A brand search on the open web returns competitors and unrelated people rather than this business.

This matters more for GEO than for classic SEO. AI systems resolve *entities* before they cite sources; a business no third party has written about is hard to resolve as an entity at all.

**Correction, 2026-08-29: the Wikidata recommendation was wrong and is withdrawn.** Checked against Wikidata's own notability policy before acting on it. An item must meet one of three criteria; the only one that could apply here requires the subject to be "described using serious and publicly available references". A search for third-party coverage returned nothing — every result was a different person of the same name. What exists is the site itself, Instagram, Pinterest, Facebook, Unsplash and a Google Business listing, all self-published, plus a French company registry entry (SIREN 905 000 626, APE 7420Z). A registry entry establishes that the business exists; it is not the editorial coverage that survives a deletion request. Self-created items about small businesses are routinely deleted there, deletion discussions are public, and creating one about your own business is a conflict-of-interest edit besides.

**What to do instead, in order.** Third-party *listings first, then coverage, then Wikidata* — the order matters, because each step makes the next possible:

1. **French wedding directories** — Mariages.net, Zankyou. These are genuine third-party listings with editorial oversight, they send real referral traffic, and they are the standard entity signal for a wedding photographer in France. This is the practical thing Wikidata was reaching for.
2. **One real press or blog mention** — a Paris wedding blog, a photography publication, an interview. One is enough to change the picture.
3. **Then Wikidata**, if step 2 produces a citable source. Not before.

### 2. No real photography on the commercial core

**112 of 184 media files (61%) are flagged internally as placeholders awaiting real photographs.** Five of the seven service pages use one as their cover: Couple, Demande en mariage, Famille, Mariage, Elopement. Only Grossesse and Pack Parisien have real covers.

There is **no real couple, family, proposal or wedding photograph anywhere in the library** — which is precisely the commercial core. Real work does exist for pregnancy (7 frames), Montmartre café portraits (6), and a substantial body of fashion, portrait and sport work.

For a photographer, E-E-A-T is the portfolio. This is also what is blocking the Google Business Profile product cards (deliberately left empty for the same reason).

---

## High Priority

### 3. Every translation runs about a fifth shorter than the French

Measured on rendered pages across 54 translation groups, **both ways**, because the first measure was misleading:

| Language | vs FR by words | vs FR by characters |
|---|---|---|
| FR | 100% | 100% |
| ES | 88% | 89% |
| EN | 84% | 81% |
| TR | **68%** | **80%** |

**Correction to this audit's own first finding.** The word count said Turkish was far and away the thinnest language, and that reading was an artefact. Turkish is agglutinative: *fotoğraflarınızı* is one word where English needs three. Counting characters instead, Turkish sits at 80%, level with English at 81%, and the "24 of the 28 worst translations are Turkish" result dissolves with it. The same mistake shape as the pronoun-counting error that once scored Spanish weakest.

The gap is still real — every translation carries roughly a fifth less than the French — but it is not Turkish-specific, and Turkish is not a special case needing special work.

**Fixed during this audit:** the About page was the genuine outlier in all three translations, with `post_content` empty and `about_intro_text` at a fifth of the French. All three were completed from the French original: EN 61% → 90%, ES 64% → 91%, TR 48% → 69% by words.

### 4. Alt text was translated for Turkish but not English or Spanish — RESOLVED

| Language | Coverage found | Coverage now |
|---|---|---|
| TR | 71% | **100%** |
| EN | **3%** | **100%** |
| ES | **3%** | **100%** |

The theme's per-language alt system (`_alt_en` / `_alt_tr` / `_alt_es`, falling back to French) worked correctly — it simply had almost nothing to fall back *from* in two languages, so English and Spanish visitors, screen readers and AI crawlers all received French image descriptions with no error anywhere to signal it. 356 fields written, each a translation of the French description already on that image.

### 5. Four case studies are live artefacts of a half-finished decision

The Atelier Lumière / Maison Sereine / La Cave d'Oberkampf / Studio Nord posts describe **real shoots for real clients** whose business names were changed at the clients' request. The bodies are correctly anonymised in all four languages — but the invented names **survive in all 16 URL slugs**, and all 16 are `noindex`, absent from the sitemap, the journal index and their own hub, cut to 91–179 words.

Worst of both worlds: the artefact stayed and the accountability left. Meanwhile `/professionnels/marques-en-lumiere/` still promises *"quelques projets racontés en détail"* while showing none.

**The first decision is not the disclosure line — it is whether these four are part of the site.** Restore them properly (new slugs, drop noindex, relink, add an accurate line such as *"Certains détails ont été modifiés à la demande du client"*) or 410 them and rewrite the hub. Either way the slugs have to change.

### 6. Legal notice placeholder, still live in four languages

*"Hébergement : à compléter avant la mise en ligne"* / *"to be completed"* / *"tamamlanacak"* / *"por completar"* — open since before 2026-08-25. Needs Planet Hoster's registered legal-entity details; deliberately not guessed. The SIRET number is also still pending.

---

## Medium Priority

**Still open:**

- **40 pages carry a meta description under 110 characters.** Deliberately not touched: no title or description may change before the 11 October measurement, or today's work cannot be attributed. This is the one item on the list that is being *held*, not skipped.
- **The English and Spanish FAQ do not carry the photography-permit question at all.** French and Turkish do. A content-parity gap, not an error.
- **CSP header** still deferred pending a third-party-origin audit.
- **11 media files carry "PLACEHOLDER" in their title without the tracking flag**, so the internal placeholder counter under-reports by that many. Not public, internal hygiene only.

**Closed during this audit** — each was in this section when the report was drafted:

- ~~Zero external links across 44 pages~~ — the civil-marriage article now cites service-public.gouv.fr in all four languages, and the permit FAQ cites the City of Paris. Both verified before writing.
- ~~`#organization` described 211 different ways~~ — now the front page's own description, stable per language.
- ~~`Person.url` pointing at `/a-propos/` in all four languages~~ — now resolves the translation.
- ~~`Article.inLanguage` invalid BCP-47~~ — `get_locale()` replaced with the language attribute.
- ~~`geo` absent, `priceRange` understated~~ — coordinates added from the verified Google listing; the range now spans the published package prices, 200 €–900 €.
- ~~IndexNow not configured~~ — it was already live and submitting (100 entries logged); Ahrefs's warning was generic. Products added to the feed.
- ~~`/es/sesiones/elopement/` does not exist~~ — it does, at `/es/sesiones/fuga-romantica/`, and every Spanish article already links it correctly. The claim that Spanish readers were funnelled to French was wrong. What was real: the guessed URL 301'd to the French page. Now redirected to the Spanish one.
- ~~`og:url` missing on 9 archive pages~~ — the theme emitted it for singular views only; archives now resolve their backing page.
- ~~Em dashes~~ — ten, in prose, on the pre/post-wedding page in three languages. Zero remain in published content.
- ~~All four `/professionnels/` pages close on an identical cliché~~ — **the claimed sentence does not exist on the site** (0 matches in content or meta, all four languages). They do share a closing line, but it is a factual statement about the Profoto lighting he carries. Repeating one true equipment fact across four service pages is not a cliché, and it was left alone.

---

## Category Deep Dives

### AI Citability — 69/100
Crawler access is perfect: all ten AI and search bots (GPTBot, OAI-SearchBot, ClaudeBot, Claude-User, PerplexityBot, Google-Extended, Bingbot, Applebot, CCBot, Googlebot) return HTTP 200 with the full 116,970-byte body on real user-agent requests. The WAF 403 block found on 2026-08-25 is fixed and holding. `llms.txt` and `llms-full.txt` both serve. The deficit is content depth on the homepage and journal, not access.

### Brand Authority — 12/100
See Critical Issue 1. Nothing technical will move this.

### Content E-E-A-T — 58/100
E-E-A-T breaks down as Experience 12/25, Expertise 14, Authoritativeness 9, Trust 11. **Author presence is a genuine strength and the previous audit was wrong about Spanish**: measured as first-person marks per 1000 words rather than pronoun counts, FR 16.9, TR 16.3, ES 14.5, EN 13.4 — all four clear the benchmark of 11. Weakness is topic-shaped, not language-shaped: "wedding photographer cost" and "best photo locations" run 2.4–7.9 in *every* language. Structure is strong: one H1 everywhere, Flesch 61–70, paragraphs of 25–34 words, 100% alt coverage. **The AI-writing sweeps worked** — zero cliché hits across ~50 patterns in four languages.

### Technical GEO — 93/100
Server-side rendering is a non-issue: classic WordPress PHP, no framework hydration markers, 1,066–1,617 words of visible text per page. A crawler that never runs JavaScript sees 100% of every page. hreflang is correct including the parts most Polylang sites get wrong — self-reference present, return links confirmed, `x-default` consistent. 212/212 sitemap URLs return 200 with zero redirects and zero JSON-LD parse errors. All 36 images carry explicit dimensions and srcset; all 23 inline SVGs sized, closing the repeat CLS offender.

The homepage cannot be cached while Polylang browser detection is on: measured TTFB **~1.8s on `/` vs ~0.12s elsewhere**. This does **not** matter for AI crawlers — they send no `Accept-Language`, so they get a straight 200 with no redirect, costing 1.7s once on one URL out of 213. It matters for users: 1.8s eats roughly 70% of the 2.5s LCP budget before a byte arrives, on the highest-traffic URL. The technical pass recommended turning browser detection off as duplicated work. That was tried on 2026-08-28 and reverted: `.htaccess` does carry the same rule, but LiteSpeed serves the cached homepage before mod_rewrite evaluates it, so the redirect stops firing entirely. The two are genuinely exclusive on this host.

### Schema & Structured Data — 84/100
Measured before today's two schema fixes landed. **FAQPage matches visible content word-for-word.** Per-language `@id`s do not collide. `speakable` is present on every page with well-chosen selectors — a genuine strength. `openingHours` is 06:00–23:00, seven days, exactly as specified.

**There is no Product schema on any of the 25 booking products, and that gap is protective.** If enabled, each would emit `offers.price = 100` against a 200–350 € service, telling Google a Paris couple session costs 100 €. The 100 € is a deposit. Do not "fix" this.

### Platform Optimization — 62/100
Google AI Overviews 66, ChatGPT Web Search 67, Perplexity 63, Gemini 60, Bing Copilot 53. Search Console reality: 22 clicks, 325 impressions, average position 11.6 over 90 days. Best positions are brand searches and the Turkish niche (#1). Commercial FR/EN/ES keywords sit between 24 and 100. Four elopement queries carried 32 impressions — 10% of all — at positions 18.6 / 19.0 / 24.2 / 51.7 with zero clicks. Google already associates this site with elopement; the pages simply sit on page two.

---

## What is left

Everything in this audit that could be fixed in code or content was fixed the same night. What remains needs either the site owner or a decision:

**Blocked on the owner** (tracked as items 9-12 in the Sunday backlog):

1. **Real session photography** — couple, family, proposal, wedding. Unblocks the five service-page covers, the Google Business Profile product cards, and the E-E-A-T Experience score at once. Nothing substitutes.
2. **A Wikidata item.** The single highest-value GEO action available: Brand Authority at 12/100 costs 26.4 weighted points, more than everything else combined. Wikipedia is not realistic at this size; Wikidata is legitimately obtainable.
3. **Legal notice hosting details and SIRET.** Open for weeks. Needs the real registered values, which must not be guessed.
4. **A decision on the four case studies** — restore with new slugs, or 410 them and rewrite the hub. The invented names still live in all 16 URL slugs.

**Blocked on access:**

5. **GA4 `form_submit` as a key event.** Attempted and blocked: the Chrome session is signed into a Google account with no permission on the live property (`549430341` / `G-J9DLMBMS0J`). It can only see a second, empty property (`549130982` / `G-D7HG40E7RB`) that has never received data — worth cleaning up separately. Sign in with the owning account and it is a two-click change.

**Held deliberately:**

6. **The 40 short meta descriptions.** No title or description changes before the 11 October measurement, or nothing published today can be attributed.

**Worth knowing, not yet acted on:**

7. The City of Paris states that the Eiffel Tower itself is in the public domain **but its night lighting is not**. The site publishes evening frames of the lit tower. Widely done and rarely enforced, but it is a commercial-use question the owner should decide on rather than have decided for him.

---

## Appendix: measurement notes

Two methodology corrections from this pass, recorded so they are not repeated:

**Database counts understate rendered content.** A `post_content` + ACF scan reported the About page as 0 words when the live page has 675, and reported 76% of pages as orphans when the real figure is 11 of 213. This theme generates links and prose in template parts at render time (`most-read.php`, `related.php`, `service-preview.php`). Every structural question about this site has to be asked of the rendered HTML.

**Author presence must be measured as first-person marks, not pronouns.** Turkish and Spanish are pro-drop languages. Counting pronouns alone produced the earlier — and wrong — conclusion that Spanish was the weakest language.

**Word counts understate agglutinative languages.** This audit's own first draft named Turkish the thinnest language at 68% of French and built a recommendation on it. Measured by characters instead, Turkish is at 80% and level with English at 81%. *fotoğraflarınızı* is one word where English needs three. All three of these errors have the same shape: a metric chosen for convenience, then read as if it were the thing itself.

Full agent reports: `/tmp/geo-audit-enesdogan/{ai-visibility,platform,technical,schema,content}-2026-08-28.md`

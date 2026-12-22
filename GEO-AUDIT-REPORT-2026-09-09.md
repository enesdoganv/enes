# GEO Audit Report: Enes Dogan Photography

**Audit Date:** 2026-09-09
**URL:** https://www.enesdoganphotography.com/
**Business Type:** Agency/Services (Local Business hybrid — Paris-based photography studio, B2C sessions + B2B commercial/branding work)
**Pages Analyzed:** 15 (sampled across FR/EN/TR/ES; site totals 57 URLs in page-sitemap.xml + 86 in post-sitemap.xml = 143 indexed URLs)

---

## Executive Summary

**Overall GEO Score: 62/100 (Fair)**

The site's technical and structural foundation is genuinely strong — full AI-crawler access, a well-built llms.txt, server-rendered pages, solid security headers, and a well-architected JSON-LD schema graph with real `Service`/`Offer` pricing on service pages. The weak point, and the one holding the whole score down, is **Brand Authority (16/100)**: the business has no Wikipedia entry, no discoverable LinkedIn/YouTube presence, and zero third-party citations (Reddit, review platforms, directories) for AI systems to cross-verify against. Content quality is a secondary gap — genuinely specific, non-generic prose exists, but journal articles carry no author byline and the About page still has unattributed testimonial adjectives.

### Score Breakdown

| Category | Score | Weight | Weighted Score |
|---|---|---|---|
| AI Citability | 74/100 | 25% | 18.5 |
| Brand Authority | 16/100 | 20% | 3.2 |
| Content E-E-A-T | 58/100 | 20% | 11.6 |
| Technical GEO | 87/100 | 15% | 13.05 |
| Schema & Structured Data | 86/100 | 10% | 8.6 |
| Platform Optimization | 71/100 | 10% | 7.1 |
| **Overall GEO Score** | | | **62.05 ≈ 62/100** |

---

## Critical Issues (Fix Immediately)

1. **No Wikipedia or Wikipedia-linked entity for the business.** The single strongest AI entity-recognition signal is entirely absent. `sameAs` on the homepage links to a Wikidata item (Q141293948) but no Wikipedia article exists to anchor it. Affects ChatGPT, Gemini, and Bing Copilot's confidence in citing the brand as a real, verified entity.
2. **No author byline on journal content.** None of the 86 journal articles (checked: `/tarif-seance-photo-grossesse-ile-de-france/`, `/prix-elopement-paris/`, `/prix-photographe-paris/`) show a visible "Written by Enes Dogan" byline or link to the About page, despite consistent first-person voice throughout. This breaks the chain an AI system needs to connect the demonstrated expertise on `/a-propos/` to the content that actually answers user queries.

## High Priority Issues

1. **Zero third-party citations anywhere** (Reddit, Trustpilot/G2/Capterra, French photographer directories like Gens de Confiance). Nothing exists for an LLM to cross-verify pricing or reputation claims against. *Brand Authority.*
2. **No discoverable LinkedIn company page.** The footer links to LinkedIn, but the profile doesn't surface under brand-name search — likely dead or unindexed. *Brand Authority.*
3. **Unattributed testimonials on `/a-propos/`.** Generic adjectives ("attentive," "warm," "discreet") with no client names, dates, or linked source — the same pattern already cleaned up once (2026-08-29 fabricated-content pass via `_enesdogan_sample`/`_enesdogan_placeholder` metadata). Needs either real attribution (first name + service type) or removal.
4. **No credentials, press mentions, or external professional validation anywhere on the site.** Combined with the missing testimonials, there's currently no Authoritativeness signal beyond the site's own claims.
5. **WooCommerce product pages carry zero `Product` schema** (no price, availability, or image at the schema level). The theme's `add_filter( 'rank_math/json_ld', '__return_empty_array', ... )` suppresses Rank Math's native product schema and nothing replaces it. Confirmed on `/produit/reservation-seance-couple-a-paris/`. Blocks Product rich results and weakens AI shopping/price citation.
6. **`/journal/` has no `CollectionPage`/`ItemList` schema** linking to the 86 individual articles — AI crawlers can't cheaply enumerate the journal from structured data alone.
7. **Service pages lack the "AI Overview answer" pattern.** `/prestations/` has no question-based H2/H3 headings with a direct 40–60 word answer underneath — it's pricing/package copy, not extractable Q&A. This is the natural target for "photographer in Paris prices" queries but isn't structured to be lifted directly by Google AI Overviews.

## Medium Priority Issues

1. **No YouTube presence.** A natural, currently-missing channel for a visual-services business; weakens Gemini's ecosystem scoring specifically.
2. **Article `headline` schema contains an unescaped `&rsquo;` HTML entity** (e.g. "Prix d&rsquo;un photographe...") instead of a real apostrophe — likely affects all 86 journal articles' schema output.
3. **No `Review`/`AggregateRating` schema anywhere.** Correctly not fabricated (real reviews don't exist yet), but it's a real trust-signal gap once genuine reviews are collected.
4. **No visible Bing-specific verification** (no `msvalidate.01` tag, no confirmed IndexNow key) — unconfirmed rather than absent, worth checking directly in Bing Webmaster Tools since Copilot leans on the Bing index.
5. **Freshness dates exist in schema but aren't reader-facing.** The FAQ page carries `datePublished`/`dateModified` in JSON-LD, but this isn't shown as visible text ("Updated Aug 15, 2026") — helps both user trust and AI freshness parsing on pricing-sensitive pages.
6. **`ProfessionalService` schema node has no `foundingDate`.**

## Low Priority Issues

1. `FAQPage` schema node lacks its own `datePublished`/`dateModified` (dates only sit on the sibling `WebPage` node) — cosmetic, not a validation error.
2. No Content-Security-Policy header on the homepage (all other security headers — HSTS, X-Content-Type-Options, X-Frame-Options, Referrer-Policy, Permissions-Policy — are present and correct).
3. Homepage TTFB (0.64s) is higher than cached pages (0.17–0.47s), consistent with the known, deliberate Polylang/LiteSpeed cache trade-off on `/` — not a new issue, flagged for awareness only.
4. Homepage raw HTML payload is ~145 KB before CSS/JS/images — on the higher side, not alarming.
5. Journal article body citability beyond the 3 samples checked wasn't fully audited — spot-check a wider sample for the same "specific, first-person, non-generic" quality bar.

---

## Category Deep Dives

### AI Citability (74/100)
Service pages are unusually strong for AI extraction: `/prestations/couple/` states three fully-priced packages with concrete deliverables (photo counts, duration, add-on prices, equipment, delivery SLA) and named Paris neighborhoods — exactly the self-contained, quotable block an LLM lifts for "how much does a couple photoshoot cost in Paris." The About page anchors the photographer as a citable entity with specific, verifiable facts (birthdate, career start, camera purchase year). The main drag is the unattributed testimonial block on `/a-propos/`, which is citation-unlikely filler sitting next to otherwise strong content.

### Brand Authority (16/100)
The clear weak point of the audit, and largely unchanged from the 2026-08-28 scorecard (12/100 then). No Wikipedia, no Reddit discussion, no verifiable YouTube channel, no discoverable LinkedIn page, no listing on Trustpilot/G2/French photographer directories. Owned footer links (Instagram, TikTok, Threads, Pinterest, Behance, Unsplash, confirmed-live Google Business Profile) are first-party signals only — they don't substitute for third-party corroboration, which is what AI systems actually weight for entity trust.

### Content E-E-A-T (58/100)
Real business substance exists — verified SIREN/SIRET on `/mentions-legales/`, consistent first-person voice, specific non-templated pricing and location detail in journal articles (the strongest asset on the site). What's missing is the infrastructure that turns that substance into machine-legible authority: no author byline system connecting journal content to the About page's expertise claims, and the same unattributed-testimonial problem flagged under Brand Authority. Content is also very young (all 123 sampled post URLs modified within a 5-week window), which is fine for freshness but means there's no "aged and still accurate" trust signal yet.

### Technical GEO (87/100)
The strongest category. Live-verified: all major AI crawlers explicitly allowed in robots.txt, llms.txt reachable (0.17s), sitemap_index.xml reachable (0.47s), full server-side rendering with ~38,000 characters of visible text on the raw homepage HTML, correct hreflang across fr/en/tr/es plus x-default, and all key security headers present except CSP. The only real technical drag is elevated homepage TTFB from the deliberate cache-bypass trade-off, which is a known and accepted cost, not a new defect.

### Schema & Structured Data (86/100)
A well-architected single JSON-LD graph (via the theme's `inc/schema.php`) covering `WebSite`, `ProfessionalService` with full local/geo data, `Person`, `Service`+`Offer` with real prices on service pages, and `FAQPage` with 18 real Q&A pairs — genuinely aligned with llms.txt, not a façade. The gaps are concentrated in commerce and content-enumeration: WooCommerce product pages have no `Product` schema at all, the journal listing has no `ItemList`, and article headlines carry an unescaped HTML entity bug.

### Platform Optimization (71/100)
Strong local/geo schema (full address, coordinates, 50km service radius, hours) positions the site well for "photographer near me" AI Overview answers, and the FAQ page's schema-content alignment is genuine. The gap is that `/prestations/` — the page most likely to be pulled for price-comparison queries — isn't structured with question-based headings and direct-answer paragraphs the way `/faq/` is. No confirmed Bing Webmaster Tools verification and no YouTube channel round out the platform-specific gaps.

---

## Quick Wins (Implement This Week)

1. Add a visible author byline ("Written by Enes Dogan," linked to `/a-propos/`) to the journal article template — one template change hits all 86 articles across all 4 languages.
2. Fix the unescaped `&rsquo;` entity in the `Article` `headline` field in `inc/schema.php` — one string-escaping fix, same reach.
3. Resolve the `/a-propos/` testimonial block: attribute with real first names + service type, or remove per the same standard already applied in the 2026-08-29 fabricated-content cleanup.
4. Add question-based H2s with 40–60 word direct-answer paragraphs to `/prestations/` (and its FR/EN/TR/ES equivalents) — targets Google AI Overviews, ChatGPT, and Perplexity extraction simultaneously.
5. Add `Product` schema (price, availability, image) to WooCommerce product pages, since the theme's schema filter already suppresses Rank Math's native version and nothing has replaced it.

## 30-Day Action Plan

### Week 1: Schema and template fixes (low effort, site-wide reach)
- [ ] Add author byline template to journal articles (all 4 languages)
- [ ] Fix `&rsquo;` entity escaping bug in `inc/schema.php`
- [ ] Add `ItemList`/`CollectionPage` schema to `/journal/`
- [ ] Add `Product` schema to WooCommerce product pages

### Week 2: Content trust signals
- [ ] Resolve `/a-propos/` testimonials (attribute or remove, all 4 languages)
- [ ] Add reader-facing "last updated" dates to pricing-sensitive journal articles
- [ ] Add `foundingDate` to `ProfessionalService` schema

### Week 3: Answer-engine structure
- [ ] Restructure `/prestations/` (and language equivalents) with question-based H2s + direct-answer paragraphs
- [ ] Confirm Bing Webmaster Tools verification and IndexNow key are live

### Week 4: Brand authority (longer-term, highest ceiling)
- [ ] Assess Wikipedia notability requirements and begin a draft if the business qualifies
- [ ] Set up a YouTube channel with 3–5 short session-recap videos
- [ ] Locate or recreate a findable LinkedIn company page
- [ ] Identify 2–3 relevant directories/communities (French photographer directories, wedding-planning subreddits) for genuine third-party presence

---

## Appendix: Pages Analyzed

| URL | Title / Note | GEO Issues |
|---|---|---|
| https://www.enesdoganphotography.com/ | Homepage — FR | 1 (no CSP header) |
| https://www.enesdoganphotography.com/en/ | Homepage — EN | 0 |
| https://www.enesdoganphotography.com/tr/ | Homepage — TR | 0 |
| https://www.enesdoganphotography.com/es/ | Homepage — ES | 0 |
| https://www.enesdoganphotography.com/a-propos/ | About | 2 (unattributed testimonials, no credentials/press) |
| https://www.enesdoganphotography.com/prestations/ | Services hub | 1 (no Q&A answer-block structure) |
| https://www.enesdoganphotography.com/prestations/couple/ | Couple session (sample service page) | 0 — strongest page on the site |
| https://www.enesdoganphotography.com/faq/ | FAQ | 1 (dates on WebPage node, not FAQPage node) |
| https://www.enesdoganphotography.com/journal/ | Journal index | 1 (no ItemList/CollectionPage schema) |
| https://www.enesdoganphotography.com/tarif-seance-photo-grossesse-ile-de-france/ | Journal article (sample) | 1 (no author byline) |
| https://www.enesdoganphotography.com/prix-elopement-paris/ | Journal article (sample) | 1 (no author byline) |
| https://www.enesdoganphotography.com/prix-photographe-paris/ | Journal article (sample) | 2 (no author byline, headline entity bug) |
| https://www.enesdoganphotography.com/mentions-legales/ | Legal notice | 0 — strong, verified trust signal |
| https://www.enesdoganphotography.com/produit/reservation-seance-couple-a-paris/ | WooCommerce product (sample) | 1 (no Product schema) |
| https://www.enesdoganphotography.com/robots.txt, /llms.txt, /sitemap_index.xml | Technical infrastructure | 0 — all correctly configured and live |

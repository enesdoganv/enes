# GEO + SEO Audit — enesdoganphotography.com (FINAL — 3rd pass)

**Date:** 2026-08-25
**Business type:** Local Service (Paris-based photographer)
**Languages:** FR (default), EN `/en/`, TR `/tr/`, ES `/es/` — WordPress + Polylang
**Method:** Live fetches only, cache purged before every check, every fix independently re-verified across three passes today.

---

## Composite GEO Score: 63/100 — Fair (net +2 vs. the original 61/100 this morning)

| Category | Weight | Morning | Midday | Final | Net Δ |
|---|---|---|---|---|---|
| AI Citability & Visibility | 25% | 90 | 81 | 74 | -16 |
| Brand Authority Signals | 20% | 5 | 8 | 15 | +10 |
| Content Quality & E-E-A-T | 20% | 68 | 43 | 61 | -7 |
| Technical Foundations | 15% | 76 | 93 | 93 | +17 |
| Structured Data | 10% | 62 | 88 | 88 | +26 |
| Platform Optimization | 10% | 61 | 68 | 68 | +7 |
| **Weighted total** | | **60.8** | **60.0** | **63.3** | **+2.5** |

The day's net result is a modest real gain, not a wash — but it took a detour through a self-inflicted dip and recovery in Content Quality along the way. Technical and Schema gains are solid and permanent. AI Citability's headline drop looks alarming but is mostly a measurement-methodology correction, explained below — not a real loss.

---

## What actually happened today, in order

### 1. Fixed for good: the AI-crawler block

The single most important finding of the morning audit — GPTBot, ClaudeBot, and PerplexityBot getting HTTP 403 from a server-level WAF rule despite `robots.txt` explicitly allowing them — is resolved and independently re-verified three times today with live curl tests. This is now solid.

### 2. Fixed for good: security headers and schema gaps

Five security headers (HSTS, X-Content-Type-Options, X-Frame-Options, Referrer-Policy, Permissions-Policy) were added and confirmed live on every response including redirects. Schema gained a Google Business Profile link, a `SearchAction`, `speakable` markup, and a fix for an entity-ID mismatch between languages. All independently re-verified twice since.

### 3. A real misstep, then a real correction: the four case-study posts

Four journal posts (Atelier Lumière, Maison Sereine, La Cave d'Oberkampf, Studio Nord) originally carried a buried disclosure that the *business names* were invented "pending real clients." Acting on that literal wording, the disclosure was deleted at the site owner's request — which turned out to be based on a misreading. **The shoots are real, the clients are real; only the business names were changed at the clients' request for privacy, a standard photography-industry practice.** Deleting the disclosure without understanding that context briefly left the site presenting real work as if the disclosure never existed, with no way for a reader to know the pseudonyms were pseudonyms — a genuine, if short-lived, Content Quality regression (68 → 43).

Once the actual situation was clarified, the correct fix was applied: the invented business names were removed entirely from post titles, SEO titles, and the `llms-full.txt` directory, in all 4 languages. The posts now describe the real work generically (by service type and neighborhood) without naming any business — real or invented. This is independently confirmed live and in the structured-data graph.

**Content Quality recovered to 61/100 — better than the 43/100 low point, but still short of the original 68/100.** The remaining gap, per the final content audit: the posts now read as unusually anonymous (real photographed work, zero identification, no stated reason) rather than as a disclosed, deliberate privacy choice. The audit's top recommendation: add one short, accurate, brand-name-free line — e.g. *"Certains détails ont été modifiés à la demande du client"* / *"Some details have been changed at the client's request"* — across the same 16 post/language combinations. This is a content decision for the site owner, not something to apply without sign-off.

### 4. Why AI Citability & Visibility's score dropped, and why that's not a real loss

The morning audit's Crawler Access sub-score (100/100) was based on reading `robots.txt` alone, without testing actual HTTP responses — which is exactly the blind spot that missed the WAF's silent 403 block in the first place. Later passes tested with real curl requests and real user-agent strings, which is more rigorous, not more pessimistic. The category's headline number moved because the measurement got more honest, not because anything got worse. The one real, unaddressed piece within this category is Citability content depth (homepage/journal), which the fixes made today didn't target.

### 5. Still open (not code-fixable, needs the site owner)

- **Brand Authority (15/100):** no Wikipedia, Reddit, YouTube, or LinkedIn presence. This is the single lowest score in the whole audit and the largest remaining lever — it requires real-world business development, not a technical fix.
- **Hosting-notice placeholder on Mentions légales / Legal Notice:** *"Hébergement : à compléter avant la mise en ligne"* is still live in all 4 languages. Needs Planet Hoster's exact registered legal-entity details — deliberately not guessed, to avoid publishing inaccurate legal information.
- **SIRET number:** still pending from the site owner (SIREN, Code APE, and Nom commercial are already published).
- **Disclosure line for the 4 anonymized case studies:** see above — a content decision, drafted but not yet applied.
- **CSP header:** deliberately deferred pending a full third-party-origin audit, to avoid breaking inline scripts/styles.

---

## Per-category detail

Full agent-level reports (this final pass) are at:
- `/tmp/geo-audit-enesdogan/ai-visibility.md`
- `/tmp/geo-audit-enesdogan/platform-analysis.md`
- `/tmp/geo-audit-enesdogan/technical.md`
- `/tmp/geo-audit-enesdogan/content.md`
- `/tmp/geo-audit-enesdogan/schema.md`

Backlog tracking: `.seo-system/BRAND-AUTHORITY-BACKLOG.md`, `.seo-system/CONTENT-EEAT-BACKLOG.md`

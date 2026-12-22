# 01. Proje ve mimari denetimi

Tarih: 21 Kas 2026. Mod: salt-okunur. Güven etiketleri: KANITLI (doğrudan doğrulandı), OLASI, MÜMKÜN, BİLİNMİYOR.

## 1. Proje haritası

| Alan | Bulgu | Etiket |
|---|---|---|
| Platform | WordPress 7.1.5 (güncel), özel tema `enesdogan` 0.1.0, Elementor yok | KANITLI |
| Sunucu | LiteSpeed, HTTP/2 + HTTP/3, PHP 8.4.27, PlanetHoster (N0C) | KANITLI |
| Diller | Polylang Pro 3.8.6: fr (varsayılan, ön eksiz), en, tr, es; `hide_default`, `force_lang`, tarayıcı yönlendirmesi açık | KANITLI |
| SEO | Rank Math 1.0.280 + Pro 3.0.118; modüller: site haritası, rich-snippet, local-seo, redirections, 404-monitor, instant-indexing, ai-visibility, ACF | KANITLI |
| Önbellek | LiteSpeed Cache 7.9.2 | KANITLI |
| Güvenlik | Wordfence 9.0.2, Complianz GDPR Premium 7.6.1 | KANITLI |
| Ölçüm | GA4 (Site Kit 1.190.0), GSC (URL-önekli mülk `https://www.enesdoganphotography.com/`) | KANITLI |
| Mağaza | WooCommerce 11.2.1 + Bookings, Gift Cards, Stripe; 7 ürün/dil | KANITLI |

Not: Rank Math `ai-visibility` ve `content-ai` modülleri açık. Rank Math 1.0.282 çıktı, güncelleme bekliyor.

## 2. İçerik envanteri (canlı veritabanı, yayında)

| Tür | FR | EN | TR | ES |
|---|---|---|---|---|
| Blog yazısı (`post`) | 43 | 43 | 43 | 42 |
| Sayfa (`page`) | 53 | 37 | 37 | 37 |
| Ürün | 7 | 7 | 7 | 7 |
| Teslimat galerisi (`enesdogan_delivery`) | 14 | 14 | 14 | 14 |

- FR'de EN/TR/ES'ten 16 sayfa fazla var. Nedeni henüz doğrulanmadı (BİLİNMİYOR). Hipotez: FR'ye özgü alt sayfalar (ör. `/prestations/demande-en-mariage/trocadero`). Sonraki adımda sayfa listesi karşılaştırılacak.
- Kategori: 71 terim (`category`), etiket yok. Kategori ve etiket arşivleri site haritasında kapalı; kategori sayfaları `noindex, follow` (örnek `/tr/category/dugun/`). KANITLI.
- Ek dosya sayfaları site haritasında kapalı. KANITLI.
- Site haritaları: `post-sitemap`, `page-sitemap`, `product-sitemap`, `local-sitemap`. Haritada `xhtml:link` alternatifleri yok; hreflang HTML başlığında var, bu yeterli. KANITLI.

## 3. Tema mimarisi (sunucudaki gerçek dosyalar)

`inc/` altında 19 modül, 8.274 satır: `seo.php` (1.100), `woocommerce.php` (1.610), `delivery.php` (1.044), `schema.php` (863), `multilingual.php` (271), `focal-point.php`, `reviews.php`, `legacy-redirects.php`, `security.php` vb. Şablonlar: `page-home`, `page-service`, `page-sector`, `page-location`, `page-portfolio`, `page-faq`, `page-contact`, `page-about`, `page-brands`, `page-giftcards`.

**Önemli uyarı (KANITLI):** Yerel git deposu üretimin gerisinde. `reviews.php` ve `agency-portfolio-visits.php` sunucuda var, yerelde yok. Bu denetim kodu **sunucudan** okur. Uygulama fazında yerel depoya güvenilmemeli; her yüklemeden önce sunucuyla diff alınmalı.

## 4. Canlı doğrulama (11 URL örneği)

| Kontrol | Sonuç | Etiket |
|---|---|---|
| Kendine işaret eden canonical | 4 ana sayfa + hizmet + yazı sayfalarında doğru | KANITLI |
| hreflang | fr/en/tr/es karşılıklı + `x-default` = FR sayfa. Yazılarda çeviri slug'ları doğru eşleşiyor | KANITLI |
| `html lang` | fr-FR, en-GB, tr-TR, es-ES | KANITLI |
| robots meta | indekslenebilir sayfalarda `index, follow, max-snippet:-1, max-image-preview:large` | KANITLI |
| Teslimat galerileri `/livraison/*` | `noindex, nofollow`, canonical yok | KANITLI |
| H1 sayısı | Örneklenen tüm sayfalarda 1 | KANITLI |
| Şema | Tek JSON-LD bloğu: ProfessionalService, Person, WebSite, WebPage, Service/OfferCatalog, SpeakableSpecification; yazılarda Article, FAQPage, BreadcrumbList | KANITLI |
| robots.txt | AI botlarına (GPTBot, OAI-SearchBot, ChatGPT-User, ClaudeBot, Claude-SearchBot, PerplexityBot, Google-Extended, Bingbot) açık izin. `/staging/` ve sepet parametreleri kapalı | KANITLI |

Not: Fransızca `/boutique/` iki JSON-LD bloğu içeriyor (önceki raporda mağaza arşivi şema hatası olarak işaretlenmişti, hâlâ geçerli olabilir; bu denetimin teknik bölümünde ayrıca incelenecek).

## 5. Mevcut SEO belgeleri

`/docs/seo/` **yok** (ne yerelde ne sunucuda). Belgeler `.seo-system/` altında: baseline, 12 "gap" raporu (23 Ağu), master recovery planı, haftalık döngü, backlink araştırmaları, 10 Ağu'dan beri 6 GEO denetimi, 16 Kas haftalık rapor. Bu denetim onları yeniden üretmez; çelişen noktaları 14. dosyada işaretler.

## 6. Önemli yapısal gözlem: bu site yeni

- WordPress yönetici hesabı 31 Tem 2026'da açılmış; GSC verisi 10 Ağu 2026'da başlıyor (bkz. 02). Yani site 3,5 aylık. Google'da otorite birikmesi için erken. Bunun bir "düşüş" değil "büyüme evresi" olduğu varsayımı mümkün; düşüş iddiaları bu bağlamda okunmalı.
- Yeni mülkün öncesinde başka bir sitenin (eski alan adı) olup olmadığı BİLİNMİYOR. GSC'de başka mülk yok.

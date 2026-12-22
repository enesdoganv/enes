# REV14-RAPOR-01 — Site QA ve Teknik SEO (21 Aralık 2026)

Site: https://enesdoganphotography.com — SSH + WP-CLI ile yapıldı, tarayıcı yalnız görsel doğrulama için kullanıldı.

## Yedekler (her değişiklikten önce alındı, `~/backups/` içinde, public_html dışında)
- `rev14-pre-20261221.sql` — tam veritabanı
- `rev14-rollback-delivery-20261221.json` — teslim/teklif metin değişikliklerinin eski değerleri (49 alan)
- `rev14-rollback-alt-20261221.json` — alt metin alanlarının eski değerleri (52 işlem)
- `rev14-theme-20261221/` — değişen tema dosyalarının orijinalleri (template-tags.php, banner.php, page-service.php, page-brands.php, footer.php, audience-toggle.js, main.js, 12-footer.css, 14-about-page.css, main.css)
- `llms.txt.bak-rev14-20261221`, `llms-full.txt.bak-rev14-20261221`
- `rev14-cmplz-banner-row-20261221.txt`, `rev14-complianz-css-20261221/` — Complianz eski ayar ve CSS

## GRUP 1 — Düzeltildi ve canlıda doğrulandı

| # | URL(ler) / dil | Önceki durum | Hata | Yapılan | Yeni durum / doğrulama | Kalan risk |
|---|---|---|---|---|---|---|
| 1 | Kurumsal etkinlik: 93 FR, 1935 EN, 1936 TR, 1937 ES; rehberler 2971–2974; VIP vaka 2975–2978; llms.txt, llms-full.txt | Sayfa/meta/SSS/rehberde eski teslim sözü ("hızlı teslim" tipi sabit süre) çelişkili | Onaylı politika ile uyumsuz | Metinler: ilk seçilmiş set 24 saat içinde; tam galeri süresi etkinlik kapsamına göre belirlenir. Meta açıklamalar ve llms dosyaları da | 20 URL canlı tarandı, eski ifadeler yok; JSON-LD/meta temiz | Bireysel hizmetlerin teslim süreleri (düğün, çift, aile vb.) bilerek DOKUNULMADI |
| 2 | Teklif: 86 FR, 1814 EN, 1786 TR, 1837 ES; yazılar 2727–2730 | Süreler karışık (hafta/gün/hábiles) | Tutarsız | 10 iş günü: FR "10 jours ouvrés", EN "10 business days", TR "10 iş günü", ES "10 días laborables"; 24 s ön izleme korundu | Canlı doğrulandı | Gerçek vaka yazısı 3420 ("yaklaşık on gün") dokunulmadı |
| 3 | Yabancı dil alt metinleri — EN/TR/ES (34 sayfa: ana sayfalar, hamilelik, kurumsal etkinlikler, portfolyo, günlük vb.) | 15 medya kaydında Fransızca alt metin (hamilelik 3488–3500, etkinlik 3507–3509, ES boks 3376–3382 İspanyolca eksik, 3404) | EN/TR/ES sayfalarda Fransızca alt | `_alt_en/_alt_tr/_alt_es` meta alanları gerçek görsele göre çevrildi (52 işlem); FR alan DEĞİŞMEDİ; temanın dil değiştirici katmanı bu alanları okuyor, diğer dillere etkisi yok | 34 sayfa tarandı: Fransızca alt kalmadı; FR sayfa alt metinleri aynı | Çeviriler görseli tarif ediyor, yeni içerik/mekan/müşteri uydurulmadı. Başka yerde yeni yüklenen görseller `_alt_*` almazsa FR görünür (sistem tasarımı) |
| 4 | Kurumsal sayfalar (4 dil), kişisel marka, banner/CTA/footer düğmeleri | Tüm CTA'lar genel iletişim sayfasına, "particulier" sekmesi açık | Kurumsal ziyaretçi yanlış sekmeye düşüyor | CTA'lar `/contact/#entreprise` (EN `/en/contact/#entreprise`, TR `/tr/iletisim/#entreprise`, ES `/es/contacto/#entreprise`); iletişim sayfası hash'e göre "entreprise" sekmesini açıyor | Mobil 390x844'te tıklandı: kurumsal sekme aktif, form var, yatay kaydırma yok; GA `_gl` parametresi hash'i bozmuyor | Üst menü "BOOK", menü İletişim ve duyuru çubuğu genel (bilerek, global). Gerçek form gönderimi YAPILMADI (gerçek müşteri mesajı göndermemek için); dönüşüm izleme olayı canlıda test edilmedi |
| 5 | Çerez penceresi (Complianz) — tüm sayfalar | Ortada pencere; masaüstü 1440x900 ve mobil 390x844'te kurumsal sayfa CTA'sını örtüyordu (tekrar üretildi) | CTA örtülüyor | Banner konumu `center` → `bottom-right` (Complianz ayarı; onay mekanizması, gizlilik tercihleri kaldırılmadı) | Masaüstü, tablet 768x1024, mobil 390x844: CTA açık. Reddet çalışıyor (çerezler deny). Kabul çalışıyor (tüm kategoriler allow, banner kapanıyor, CTA açık) | 360x800 gibi kısa telefonda ilk açılışta banner (395–800 px) CTA'nın alt kısmını (384–434) kısmen örtüyor; seçim yapılınca veya kaydırınca kalkıyor. Düzeltilmedi (Complianz içeriği kısaltmak onay metnini etkiler) |
| 6 | Footer sosyal ikonlar (tüm sayfalar, mobil 360–390) | 8 ikon tek satır, 400 px'e taşıyordu → yatay kaydırma/CLS | Mobilde taşma | `.footer-grid__social` `flex-wrap: wrap` (kaynak CSS + derlenmiş main.css) | 360 px'te taşma 0 | — |
| 7 | İletişim (4 dil) ve Hakkımda sayfaları — "bio-links" satırı | 360 px'te 386–457 px genişlik, gerçek yatay taşma | Taşma | `.bio-links__list` `flex-wrap: wrap; gap: .5rem 3.75rem` | 11 sayfa 360 px'te `scrollWidth = 360`; iletişim FR/EN/TR/ES, hakkımda temiz | Masaüstü görünüm değişmedi (sığıyor) |

## GRUP 2 — Daha önce düzeltilmiş / tekrarlanamadı
- Sitemap erişim sorunu: Google'ın GSC site haritası raporu `sitemap_index.xml` için "Başarılı", son okuma 21 Ara 2026, 348 sayfa keşfedildi. Asıl neden: host WAF'ı `python-requests` gibi genel kullanıcı ajanlarına 403 veriyor; curl, tarayıcı, Googlebot UA 200 alıyor. Google engellenmiyor. WAF kuralı barındırıcıya ait; değiştirilmedi.
- Ana sayfa `/` dil yönlendirmesi: Accept-Language'e göre 302 tarayıcılara; botlara 200. Bilinçli ve geri alınmaması gerekiyor (bkz. hafıza: homepage cache constraint). Sitemap'te `/` listeli: kasıtlı.
- Rehber/vaka sayfalarında ve portfolyoda iframe testinde görülen 378 px taşma, doğrudan 360 px sayfada TEKRARLANMADI (scrollWidth 360).
- Portfolyo filtre şeridi bilerek yatay kaydırılan bir şerit (overflow-x: auto); sayfa taşması değil.
- Teknik SEO (346 sitemap URL tarandı, 4 dil): 345×200 + `/` 302; noindex'li sitemap URL yok; kendi kendine canonical 345/345; yinelenen başlık/meta açıklama yok; eksik başlık/açıklama yok; her sayfada tek H1; OG başlık + görsel tam; JSON-LD hepsinde geçerli; og:url = canonical; `<html lang>` doğru; hreflang tam ve karşılıklı (FR/EN/TR/ES + x-default; 6 sayfada ES karşılığı yok: Houda & James ve boks yazıları, gerçekten çevrilmemiş); iç bağlantı hedefleri 367, hepsi 200; diller arası yanlış iç bağlantı 0.

## GRUP 3 — Teknik engel nedeniyle yapılamayan / yapılmayan
- Önemli Web Verileri (CrUX): GSC mobil ve masaüstü "Veri yok". Gerçek kullanıcı (saha) verisi mevcut değil; bu yüzden saha–laboratuvar karşılaştırması yapılamadı. PageSpeed Insights API anahtarsız kota doldu (429).
- GSC sayfa/sorgu performans raporu 21 Ara'da açılamadı (Chrome sekmesi yanıt vermedi, rapor adresi 404). Öneriler 21 Kasım verisine dayanıyor.
- Ana sayfa ve genel iletişim paylaşım görselleri: kararınız gereği DEĞİŞTİRİLMEDİ.
- WAF 403 kuralı: barındırıcıya ait, bu çalışmada dokunulmadı.
- WhatsApp düğmesi renk karşıtlığı (1,98:1, #25d366 üstünde beyaz): marka rengi olarak tema CSS'inde bilinçli bırakılmış; Lighthouse erişilebilirlikte tek hata bu.

## Mobil/performans — LABORATUVAR verisi (yerel Lighthouse 13.4.1, kendi bilgisayarım; saha verisi değildir)
Not: tek koşu, yerel ağ; yerel mobil Lighthouse gürültülü (önceki not). İyileşme iddiası yok; değişikliklerim performansa yönelik değildi.

| Sayfa | Cihaz | Perf | Erişilebilirlik | En iyi uyg. | SEO | LCP | CLS | TBT |
|---|---|---|---|---|---|---|---|---|
| EN iletişim | mobil | 99 | 97 | 100 | 100 | 1,9 sn | 0,004 | 33 ms |
| EN iletişim | masaüstü | 99 | 97 | 100 | 100 | 0,7 sn | 0,007 | 0 |
| EN etkinlik | mobil | 78 (tekrarlarda 100, 100) | 96 | 100 | 100 | 3,7 sn (tekrarda 1,6 sn) | 0,009 | 388 ms (tekrarda 10) |
| EN etkinlik | masaüstü | 100 | 97 | 100 | 100 | 0,5 sn | 0,056 | 0 |
| FR etkinlik | mobil | 99 | 96 | 100 | 100 | 1,6 sn | 0,007 | 12 ms |
| FR etkinlik | masaüstü | 97 | 97 | 100 | 100 | 0,9 sn | 0,090 | 0 |
| EN ana sayfa | mobil | 80 (tekrar 79–80) | 97 | 100 | 100 | 5,3–5,5 sn (3 koşuda tutarlı) | 0,002 | 68 ms |
| EN ana sayfa | masaüstü | 98 | 97 | 100 | 100 | 1,0 sn | 0,052 | 0 |

- EN etkinlik mobil ilk koşu tek seferlik dalgalanma (tekrarlarda 100).
- EN ana sayfa mobil LCP 5,3–5,5 sn üç koşuda tutarlı: GERÇEK bir laboratuvar bulgusu (hero slayt görseli). Düzeltilmedi; yeni iş olarak önerilir (hero görsel boyutu/sıra; hafıza: font preload ve `sizes` geçmişte LCP'yi bozdu, dikkatli ölçülmeli).
- Mobil/tablet (360, 390, 768 px): 29 sayfa tarandı; menü, dil değiştirici (FR/EN/TR/ES bağlantıları doğru), formlar, çerez katmanı görsel olarak açıldı; yatay taşma yalnız #6 ve #7'de bulunup giderildi. Galeri/slider'lar tasarım gereği yatay (sayfa taşması yok).

## GRUP 4 — Yeni SEO/GEO/UX fırsatları (yalnız öneri)
- EN ana sayfa mobil LCP 5,3 sn: hero görseli (lab).
- GSC fırsatları: ayrı dosya `REV14_GSC_ONERILERI_2026-12-21.md`.
- Araştırma listesi (yeni sayfa açılmadı): kongre/fuar fotoğrafçılığı, kurumsal portre, kurumsal müşteriye özel iletişim, hizmet/dile özel paylaşım görselleri, mimarlık/inşaat çevresinden müşteri. `ARASTIRMA_ADAYLARI_2026-12-20.md` sonuna eklendi.
- Başka yerlerde (üst menü BOOK, duyuru çubuğu) kurumsal sekmeye yönlendirme gerekirse ayrı karar.
- Yeni yüklenen görseller için `_alt_en/_tr/_es` zorunluluğu (admin uyarısı) eklenebilir.

## Dokunulmayanlar
WordPress/tema/eklenti sürümleri, URL yapısı, dil mimarisi, ücretli eklenti, bireysel hizmet teslim süreleri, ana sayfa/iletişim paylaşım görselleri, onay (consent) işlevleri.

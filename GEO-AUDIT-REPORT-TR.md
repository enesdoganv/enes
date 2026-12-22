# GEO Denetim Raporu: Enes Dogan Photography

**Denetim Tarihi:** 2026-09-09
**URL:** https://www.enesdoganphotography.com/
**İşletme Türü:** Ajans/Hizmet (Yerel İşletme melezi — Paris merkezli fotoğraf stüdyosu, B2C çekimler + B2B ticari/marka fotoğrafçılığı)
**İncelenen Sayfa Sayısı:** 15 (FR/EN/TR/ES genelinde örneklenmiştir; site toplamı page-sitemap.xml'de 57 URL + post-sitemap.xml'de 86 URL = 143 dizine eklenmiş URL)

---

## Yönetici Özeti

**Genel GEO Skoru: 62/100 (Orta)**

Sitenin teknik ve yapısal temeli gerçekten güçlü — AI tarayıcılarına tam erişim, iyi kurgulanmış bir llms.txt, sunucu tarafında render edilen sayfalar, sağlam güvenlik başlıkları ve hizmet sayfalarında gerçek `Service`/`Offer` fiyatlandırması içeren iyi mimarili bir JSON-LD şema grafiği. Skoru aşağı çeken zayıf nokta **Marka Otoritesi (16/100)**: işletmenin Wikipedia sayfası yok, bulunabilir bir LinkedIn/YouTube varlığı yok ve AI sistemlerinin çapraz doğrulama yapabileceği hiçbir üçüncü taraf referansı (Reddit, değerlendirme platformları, dizinler) yok. İçerik kalitesi ikincil bir eksiklik — gerçekten özgün, kalıp olmayan metinler mevcut, ama günlük (journal) yazılarında yazar bilgisi yok ve Hakkımda sayfasında hâlâ isimsiz referans sıfatları duruyor.

### Skor Dağılımı

| Kategori | Skor | Ağırlık | Ağırlıklı Skor |
|---|---|---|---|
| AI Alıntılanabilirliği | 74/100 | %25 | 18.5 |
| Marka Otoritesi | 16/100 | %20 | 3.2 |
| İçerik E-E-A-T | 58/100 | %20 | 11.6 |
| Teknik GEO | 87/100 | %15 | 13.05 |
| Şema ve Yapılandırılmış Veri | 86/100 | %10 | 8.6 |
| Platform Optimizasyonu | 71/100 | %10 | 7.1 |
| **Genel GEO Skoru** | | | **62.05 ≈ 62/100** |

---

## Kritik Sorunlar (Hemen Düzeltilmeli)

1. **İşletme için Wikipedia veya Wikipedia'ya bağlı bir varlık yok.** AI'ın bir varlığı tanıması için en güçlü sinyal tamamen eksik. Anasayfadaki `sameAs` bir Wikidata öğesine (Q141293948) bağlanıyor ama buna dayanak olacak bir Wikipedia maddesi yok. Bu, ChatGPT, Gemini ve Bing Copilot'un markayı gerçek, doğrulanmış bir varlık olarak alıntılama güvenini etkiliyor.
2. **Günlük (journal) içeriğinde yazar bilgisi yok.** 86 günlük yazısından hiçbirinde (kontrol edilenler: `/tarif-seance-photo-grossesse-ile-de-france/`, `/prix-elopement-paris/`, `/prix-photographe-paris/`) görünür bir "Yazan: Enes Dogan" etiketi veya Hakkımda sayfasına link yok — oysa yazılar boyunca tutarlı bir birinci tekil şahıs anlatımı var. Bu, bir AI sisteminin `/a-propos/` sayfasındaki uzmanlık kanıtını, kullanıcı sorularını gerçekten yanıtlayan içerikle bağlaması gereken zinciri kırıyor.

## Yüksek Öncelikli Sorunlar

1. **Hiçbir yerde üçüncü taraf referansı yok** (Reddit, Trustpilot/G2/Capterra, Gens de Confiance gibi Fransız fotoğrafçı dizinleri). Bir LLM'in fiyat veya itibar iddialarını çapraz doğrulayabileceği hiçbir şey yok. *Marka Otoritesi.*
2. **Bulunabilir bir LinkedIn şirket sayfası yok.** Footer LinkedIn'e link veriyor ama profil marka adıyla aramada çıkmıyor — muhtemelen ölü veya dizine eklenmemiş bir bağlantı. *Marka Otoritesi.*
3. **`/a-propos/` sayfasında isimsiz referanslar.** "Özenli," "sıcak," "sağduyulu" gibi genel sıfatlar; müşteri ismi, tarih veya kaynak linki yok — 2026-08-29'daki uydurma içerik temizliğinde (`_enesdogan_sample`/`_enesdogan_placeholder` metaları ile) zaten bir kez temizlenen kalıbın aynısı. Ya gerçek atıflarla (isim + hizmet türü) değiştirilmeli ya da kaldırılmalı.
4. **Sitede hiçbir yerde kimlik bilgisi, basın referansı veya dışarıdan mesleki doğrulama yok.** Eksik referanslarla birleştiğinde, şu an sitenin kendi iddiaları dışında hiçbir Otorite sinyali bulunmuyor.
5. **WooCommerce ürün sayfalarında hiç `Product` şeması yok** (şema seviyesinde fiyat, stok durumu veya görsel bilgisi yok). Temanın `add_filter( 'rank_math/json_ld', '__return_empty_array', ... )` filtresi Rank Math'in yerleşik ürün şemasını devre dışı bırakıyor ve yerine hiçbir şey konmamış. `/produit/reservation-seance-couple-a-paris/` üzerinde doğrulandı. Bu, Product zengin sonuçlarını engelliyor ve AI alışveriş/fiyat alıntılamasını zayıflatıyor.
6. **`/journal/` sayfasında 86 yazıya bağlanan bir `CollectionPage`/`ItemList` şeması yok** — AI tarayıcıları günlüğü yalnızca yapılandırılmış veriden ucuz bir şekilde listeleyemiyor.
7. **Hizmet sayfalarında "AI Overview cevabı" kalıbı eksik.** `/prestations/` sayfasında altına doğrudan 40-60 kelimelik cevap yazılmış soru bazlı H2/H3 başlıkları yok — içerik fiyat/paket metni, çıkarılabilir bir Soru-Cevap değil. Bu sayfa "Paris'te fotoğrafçı fiyatları" gibi sorgular için doğal hedef olsa da, Google AI Overviews tarafından doğrudan alıntılanacak şekilde yapılandırılmamış.

## Orta Öncelikli Sorunlar

1. **YouTube varlığı yok.** Görsel bir hizmet işletmesi için doğal ama şu an eksik olan bir kanal; özellikle Gemini'nin ekosistem puanlamasını zayıflatıyor.
2. **Makale `headline` şemasında kaçış karakteri düzeltilmemiş `&rsquo;` HTML varlığı bulunuyor** (ör. "Prix d&rsquo;un photographe...") gerçek bir kesme işareti yerine — muhtemelen 86 günlük yazısının hepsinin şema çıktısını etkiliyor.
3. **Hiçbir yerde `Review`/`AggregateRating` şeması yok.** Doğru bir şekilde uydurulmamış (gerçek yorumlar henüz yok), ama gerçek yorumlar toplandığında dolacak gerçek bir güven sinyali boşluğu.
4. **Görünür bir Bing doğrulaması yok** (`msvalidate.01` etiketi yok, IndexNow anahtarı doğrulanamadı) — yok değil, doğrulanamadı; Copilot Bing indeksine dayandığından doğrudan Bing Webmaster Tools'ta kontrol edilmeli.
5. **Şemada güncellik tarihleri var ama okuyucuya görünmüyor.** SSS sayfası JSON-LD içinde `datePublished`/`dateModified` taşıyor ama bu görünür metin olarak gösterilmiyor ("15 Ağustos 2026'da güncellendi") — hem kullanıcı güvenini hem de fiyata duyarlı sayfalarda AI'ın güncellik değerlendirmesini destekler.
6. **`ProfessionalService` şema düğümünde `foundingDate` yok.**

## Düşük Öncelikli Sorunlar

1. `FAQPage` şema düğümünün kendi `datePublished`/`dateModified` bilgisi yok (tarihler yalnızca kardeş `WebPage` düğümünde) — kozmetik, doğrulama hatası değil.
2. Anasayfada Content-Security-Policy başlığı yok (diğer tüm güvenlik başlıkları — HSTS, X-Content-Type-Options, X-Frame-Options, Referrer-Policy, Permissions-Policy — mevcut ve doğru).
3. Anasayfa TTFB'si (0.64sn), önbelleğe alınmış sayfalardan (0.17-0.47sn) daha yüksek; bu, `/` üzerindeki bilinen ve kasıtlı Polylang/LiteSpeed önbellek dengesiyle tutarlı — yeni bir sorun değil, sadece bilgi amaçlı belirtildi.
4. Anasayfa ham HTML yükü CSS/JS/görsellerden önce ~145 KB — biraz yüksek, endişe verici değil.
5. Kontrol edilen 3 örneğin ötesinde günlük yazı gövdelerinin alıntılanabilirliği tam denetlenmedi — aynı "özgün, birinci tekil şahıs, kalıp olmayan" kalite çıtası için daha geniş bir örneklem taranmalı.

---

## Kategori Derinlemesine İncelemeleri

### AI Alıntılanabilirliği (74/100)
Hizmet sayfaları AI çıkarımı için alışılmadık derecede güçlü: `/prestations/couple/` somut teslimatlarla (fotoğraf sayısı, süre, ek hizmet fiyatları, ekipman, teslim süresi) tam fiyatlandırılmış üç paket ve isimlendirilmiş Paris semtleri sunuyor — bu tam olarak bir LLM'in "Paris'te çift çekimi ne kadar tutar" için alacağı kendi kendine yeten, alıntılanabilir blok. Hakkımda sayfası, spesifik ve doğrulanabilir gerçeklerle (doğum tarihi, kariyer başlangıcı, kamera satın alma yılı) fotoğrafçıyı alıntılanabilir bir varlık olarak konumlandırıyor. Asıl geri çeken unsur, `/a-propos/` sayfasındaki isimsiz referans bloğu — güçlü içeriğin yanında alıntılanma ihtimali düşük dolgu metni.

### Marka Otoritesi (16/100)
Denetimin açık zayıf noktası, 2026-08-28 skor kartından (o zaman 12/100) büyük ölçüde değişmemiş. Wikipedia yok, Reddit tartışması yok, doğrulanabilir bir YouTube kanalı yok, bulunabilir bir LinkedIn sayfası yok, Trustpilot/G2/Fransız fotoğrafçı dizinlerinde listelenme yok. Sahip olunan footer linkleri (Instagram, TikTok, Threads, Pinterest, Behance, Unsplash, canlı olduğu doğrulanmış Google İşletme Profili) yalnızca birinci taraf sinyalleri — AI sistemlerinin varlık güveni için asıl ağırlık verdiği üçüncü taraf doğrulamasının yerini tutmuyor.

### İçerik E-E-A-T (58/100)
Gerçek işletme özü mevcut — `/mentions-legales/` sayfasında doğrulanmış SIREN/SIRET, tutarlı birinci tekil şahıs anlatımı, günlük yazılarında kalıp olmayan spesifik fiyat ve konum detayı (sitedeki en güçlü varlık). Eksik olan, bu özü makine tarafından okunabilir otoriteye dönüştüren altyapı: günlük içeriğini Hakkımda sayfasının uzmanlık iddialarına bağlayan bir yazar bilgisi sistemi yok, ve Marka Otoritesi altında belirtilen aynı isimsiz-referans sorunu burada da var. İçerik ayrıca çok genç (örneklenen 123 yazı URL'sinin tamamı 5 haftalık bir pencerede güncellenmiş) — bu güncellik için iyi ama henüz "yıllar geçmesine rağmen hâlâ doğru" güven sinyali yok demek.

### Teknik GEO (87/100)
En güçlü kategori. Canlı olarak doğrulandı: robots.txt'de tüm önemli AI tarayıcılarına açıkça izin verilmiş, llms.txt erişilebilir (0.17sn), sitemap_index.xml erişilebilir (0.47sn), ham anasayfa HTML'inde ~38.000 karakter görünür metinle tam sunucu tarafı render, fr/en/tr/es ve x-default genelinde doğru hreflang, ve CSP hariç tüm önemli güvenlik başlıkları mevcut. Tek gerçek teknik zayıflık, kasıtlı önbellek atlama dengesinden kaynaklanan yüksek anasayfa TTFB'si — bilinen ve kabul edilmiş bir bedel, yeni bir kusur değil.

### Şema ve Yapılandırılmış Veri (86/100)
Temanın `inc/schema.php` dosyası aracılığıyla iyi mimarili tek bir JSON-LD grafiği — tam yerel/coğrafi veriye sahip `WebSite`, `ProfessionalService`, `Person`, hizmet sayfalarında gerçek fiyatlarla `Service`+`Offer`, ve 18 gerçek Soru-Cevap içeren `FAQPage` — llms.txt ile gerçekten uyumlu, bir cephe değil. Eksiklikler ticaret ve içerik listeleme konusunda yoğunlaşıyor: WooCommerce ürün sayfalarında hiç `Product` şeması yok, günlük listesinde `ItemList` yok, ve makale başlıklarında kaçış karakteri düzeltilmemiş bir HTML varlığı hatası var.

### Platform Optimizasyonu (71/100)
Güçlü yerel/coğrafi şema (tam adres, koordinatlar, 50km hizmet yarıçapı, çalışma saatleri) siteyi "yakınımdaki fotoğrafçı" AI Overview cevapları için iyi konumlandırıyor, ve SSS sayfasının şema-içerik uyumu gerçek. Eksiklik, fiyat karşılaştırma sorguları için en olası çekilecek sayfa olan `/prestations/`'ın, `/faq/` gibi soru bazlı başlıklar ve doğrudan cevap paragraflarıyla yapılandırılmamış olması. Doğrulanmamış Bing Webmaster Tools kaydı ve YouTube kanalı olmaması platforma özgü eksiklikleri tamamlıyor.

---

## Hızlı Kazanımlar (Bu Hafta Uygulanabilir)

1. Günlük yazı şablonuna görünür bir yazar etiketi ekle ("Yazan: Enes Dogan," `/a-propos/`'a bağlı) — tek bir şablon değişikliği 4 dilde 86 yazının tamamını kapsar.
2. `inc/schema.php` içindeki `Article` `headline` alanındaki kaçış karakteri düzeltilmemiş `&rsquo;` varlığını düzelt — tek bir string-escaping düzeltmesi, aynı kapsam.
3. `/a-propos/` referans bloğunu çöz: gerçek isim + hizmet türü ile atıfla ya da 2026-08-29'daki uydurma içerik temizliğinde uygulanan aynı standarda göre kaldır.
4. `/prestations/` (ve FR/EN/TR/ES karşılıklarına) soru bazlı H2'ler ve 40-60 kelimelik doğrudan cevap paragrafları ekle — Google AI Overviews, ChatGPT ve Perplexity çıkarımını aynı anda hedefler.
5. WooCommerce ürün sayfalarına `Product` şeması (fiyat, stok durumu, görsel) ekle, çünkü temanın şema filtresi Rank Math'in yerleşik versiyonunu zaten bastırıyor ve yerine hiçbir şey konmamış.

## 30 Günlük Eylem Planı

### 1. Hafta: Şema ve şablon düzeltmeleri (düşük efor, site geneli etki)
- [ ] Günlük yazılarına yazar etiketi şablonu ekle (4 dilin hepsi)
- [ ] `inc/schema.php` içindeki `&rsquo;` kaçış karakteri hatasını düzelt
- [ ] `/journal/` sayfasına `ItemList`/`CollectionPage` şeması ekle
- [ ] WooCommerce ürün sayfalarına `Product` şeması ekle

### 2. Hafta: İçerik güven sinyalleri
- [ ] `/a-propos/` referanslarını çöz (4 dilin hepsinde atıfla ya da kaldır)
- [ ] Fiyata duyarlı günlük yazılarına okuyucuya görünür "son güncelleme" tarihleri ekle
- [ ] `ProfessionalService` şemasına `foundingDate` ekle

### 3. Hafta: Cevap motoru yapısı
- [ ] `/prestations/`'ı (ve dil karşılıklarını) soru bazlı H2'ler + doğrudan cevap paragraflarıyla yeniden yapılandır
- [ ] Bing Webmaster Tools doğrulamasının ve IndexNow anahtarının aktif olduğunu doğrula

### 4. Hafta: Marka otoritesi (uzun vadeli, en yüksek potansiyel)
- [ ] Wikipedia dikkate değerlik (notability) gerekliliklerini değerlendir, işletme uygunsa taslak başlat
- [ ] 3-5 kısa çekim özeti videosuyla bir YouTube kanalı kur
- [ ] Bulunabilir bir LinkedIn şirket sayfası bul ya da yeniden oluştur
- [ ] Gerçek üçüncü taraf varlığı için 2-3 ilgili dizin/topluluk belirle (Fransız fotoğrafçı dizinleri, düğün planlama subreddit'leri)

---

## Ek: İncelenen Sayfalar

| URL | Başlık / Not | GEO Sorunu |
|---|---|---|
| https://www.enesdoganphotography.com/ | Anasayfa — FR | 1 (CSP başlığı yok) |
| https://www.enesdoganphotography.com/en/ | Anasayfa — EN | 0 |
| https://www.enesdoganphotography.com/tr/ | Anasayfa — TR | 0 |
| https://www.enesdoganphotography.com/es/ | Anasayfa — ES | 0 |
| https://www.enesdoganphotography.com/a-propos/ | Hakkımda | 2 (isimsiz referanslar, kimlik/basın yok) |
| https://www.enesdoganphotography.com/prestations/ | Hizmetler ana sayfası | 1 (Soru-Cevap yapısı yok) |
| https://www.enesdoganphotography.com/prestations/couple/ | Çift çekimi (örnek hizmet sayfası) | 0 — sitedeki en güçlü sayfa |
| https://www.enesdoganphotography.com/faq/ | SSS | 1 (tarihler WebPage düğümünde, FAQPage'de değil) |
| https://www.enesdoganphotography.com/journal/ | Günlük listesi | 1 (ItemList/CollectionPage şeması yok) |
| https://www.enesdoganphotography.com/tarif-seance-photo-grossesse-ile-de-france/ | Günlük yazısı (örnek) | 1 (yazar etiketi yok) |
| https://www.enesdoganphotography.com/prix-elopement-paris/ | Günlük yazısı (örnek) | 1 (yazar etiketi yok) |
| https://www.enesdoganphotography.com/prix-photographe-paris/ | Günlük yazısı (örnek) | 2 (yazar etiketi yok, headline varlık hatası) |
| https://www.enesdoganphotography.com/mentions-legales/ | Yasal bildirim | 0 — güçlü, doğrulanmış güven sinyali |
| https://www.enesdoganphotography.com/produit/reservation-seance-couple-a-paris/ | WooCommerce ürünü (örnek) | 1 (Product şeması yok) |
| https://www.enesdoganphotography.com/robots.txt, /llms.txt, /sitemap_index.xml | Teknik altyapı | 0 — hepsi doğru yapılandırılmış ve canlı |

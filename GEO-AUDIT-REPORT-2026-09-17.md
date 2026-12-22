# GEO Denetim Raporu: Enes Dogan Photography

**Denetim tarihi:** 17 Eylül 2026
**URL:** https://www.enesdoganphotography.com/
**İşletme tipi:** Yerel hizmet işletmesi (Paris'te fotoğrafçı: evlilik teklifi, çift, hamilelik, aile, düğün, elopement)
**Diller:** FR (/), EN (/en/), TR (/tr/), ES (/es/)
**CMS:** WordPress 7.1, özel tema, Polylang, Rank Math, LiteSpeed Cache, Wordfence
**İncelenen sayfa:** ~60 benzersiz URL (30 site haritası örneği dahil)
**Mod:** AŞAMA A, sadece teşhis. Hiçbir ayar, dosya, option veya eklenti değiştirilmedi.

---

## Yönetici özeti

**Genel GEO skoru: 54/100 (Zayıf)**

Teknik altyapı ve şema sağlam (89 ve 83). Sunucu, hosting, WAF, PHP ayarları ve Wordfence tarafında marka sorununu açıklayan bir engel yok; Google bugün ana sayfayı sorunsuz çekiyor. Skoru aşağı çeken üç şey var: markanın dış dünyada neredeyse hiç doğrulanmaması (marka otoritesi 18), dört dilde görünür içerik hataları (hamilelik sayfalarında düğün metni, düz metin `\n` karakterleri) ve ana sayfanın işletmeyi tek cümleyle tanımlamaması.

### Skor tablosu

| Kategori | Skor | Ağırlık | Ağırlıklı | 9 Eyl raporu |
|---|---|---|---|---|
| AI alıntılanabilirlik | 58/100 | %25 | 14,5 | 74 |
| Marka otoritesi | 18/100 | %20 | 3,6 | 16 |
| İçerik E-E-A-T | 43/100 | %20 | 8,6 | 58 |
| Teknik GEO | 89/100 | %15 | 13,35 | 87 |
| Şema ve yapılandırılmış veri | 83/100 | %10 | 8,3 | 86 |
| Platform optimizasyonu | 54/100 | %10 | 5,4 | 71 |
| **Genel** | | | **53,75 ≈ 54/100** | 62 |

**Karşılaştırma notu:** 9 Eylül'e göre düşüş büyük ölçüde site gerilemesi değil. Bu turda analizler daha sıkı puanladı ve daha önce görülmemiş gerçek hatalar bulundu (hamilelik sayfaları, ürün şeması fiyatı, Behance 404, birleşik kelimeler). İki skor birebir karşılaştırılabilir değil.

### Doğrulama etiketi

Raporda her bulgunun yanında kaynağı yazıyor:
- **[Doğrulandı]**: komut çıktısıyla bizzat kontrol edildi.
- **[Ajan]**: alt analiz buldu, kanıtı makul ama ayrıca tekrar edilmedi.
- **[Şüpheli]**: önceki kayıtlarla çelişiyor, karar için kullanılmamalı.

---

## BÖLÜM 1: Marka sorgusu kaybı, teşhis sonuçları

Kullanıcının istediği formatta: Tespit / Kanıt / Hipotez / Etki.

### 1.1 GSC canlı URL testi
- **Tespit:** Googlebot ana sayfayı 17 Eyl 14:27'de sorunsuz çekti.
- **Kanıt:** "URL, Google tarafından kullanılabilir". Taramaya izin: Evet. Sayfa getirme: Başarılı. Dizine eklemeye izin: Evet. Beyan edilen canonical: `https://www.enesdoganphotography.com/`. Google'ın çektiği 148.828 karakterlik HTML tarandı: başlık "Photographe de couple et de famille à Paris | Enes Dogan", `index, follow`, tek H1, `lang="fr-FR"`, spam kelime 0, gizli stil 0, iframe 0, yabancı script sadece googletagmanager.com. **[Doğrulandı]**
- **Hipotez:** PlanetHoster WAF/bot engeli ve IP bazlı cloaking **çürütüldü** (test Google'ın kendi IP'sinden yapıldı).
- **Etki:** Yok.

### 1.2 Googlebot UA ile curl
- **Tespit:** Apex 301 ile www'ye gidiyor, www 200 dönüyor.
- **Kanıt:** `curl -A Googlebot -I https://enesdoganphotography.com` → `301` → `HTTP/2 200`. **[Doğrulandı]**
- **Hipotez:** UA tabanlı engel **çürütüldü**.
- **Etki:** Yok.

### 1.3 PHP "options" ve OPcache
- **Tespit:** PlanetHoster'ın 20 Ağustos'ta girdiği değerler yerinde, sonradan değişiklik yok.
- **Kanıt:** `opcache.enable => On`, `memory_consumption => 512`, `interned_strings_buffer => 64`, `max_accelerated_files => 32531`, `memory_limit => 1G`. `~/.cl.selector/defaults.cfg` 2026-08-20 19:04, `alt_php84.cfg` 2026-08-20 19:08. **[Doğrulandı]**
- **Hipotez:** "mg.n0c.com/php > options değişti, değerler silindi, site bozuldu" **çürütüldü**.
- **Etki:** Yok.

### 1.4 Wordfence (8 Eylül'de kuruldu)
- **Tespit:** Wordfence Google'ı engellemiyor.
- **Kanıt:** `wp_wfblocks7` boş. `maxGlobalRequests`, `maxRequestsCrawlers`, `maxRequestsHumans`, `max404Crawlers`, `max404Humans` hepsi `DISABLED`. `neverBlockBG = neverBlockVerified`. 8 Eyl sonrası Google IP/UA için engel kaydı yok. **[Doğrulandı]**
- **Hipotez:** "8 Eylül Wordfence kurulumu Googlebot'u kesti" **çürütüldü**. (N0C erişim loglarında 5-12 Eyl arası Googlebot için 403/429/5xx olmaması da bunu destekliyordu.)
- **Etki:** Yok.

### 1.5 renisoparis.fr hack'i ve PlanetHoster ticket 973936
- **Tespit:** Ticket tamamen renisoparis.fr hakkında. O site başka hesapta ve başka sunucuda.
- **Kanıt:** renisoparis: `vkyrxsmgng`, `node268-eu`, 185.22.110.113. enesdogan: `qzmhkmhw`, `node66-eu`, 185.221.182.164. enesdogan veritabanında `wp db search "reniso" --all-tables` → 0 eşleşme; tema, mu-plugins, `.htaccess`, `wp-config.php` içinde de 0. renisoparis.fr Safe Browsing'de temiz (7 Eyl). **[Doğrulandı]**
- **Hipotez:** "Hack enesdogan'a sıçradı veya iki site Google gözünde bağlandı" için **kanıt yok**. 8 Eyl hack / 10 Eyl düşüş zaman yakınlığı gerçek, mekanizma bulunamadı.
- **Etki:** Düşük.
- **Güvenlik notu:** Ticket'ta PlanetHoster, renisoparis'in iki WordPress admin şifresini düz metin olarak yazmış. Değiştirilmeli (kullanıcı işi).

### 1.6 Kapanmış Safe Browsing kaydı (YENİ)
- **Tespit:** Site yaklaşık 5-12 Ağustos arasında Google Safe Browsing tarafından işaretlenmiş ve temizlenmiş.
- **Kanıt:** GSC iletisi, 12 Ağu 2026, "Güvenlik sorunları": güvenlik incelemesi talebi işlendi, sayfa "artık zararlı sitelere veya indirmelere bağlantı içermiyor", uyarılar kaldırılıyor. Bugün "Güvenlik sorunları: Hiçbir sorun algılanmadı", "Manuel işlemler: Hiçbir sorun algılanmadı", Safe Browsing şeffaflık raporu temiz (2 Eyl). Hafızada ve eski oturumlarda kaydı yok. **[Doğrulandı]**
- **Hipotez:** Düşüşten ~4 hafta önce kapanmış; ana sebep olması zayıf. Yeni domainin ilk haftasında gelen bir güven lekesi olarak not edildi. Uyarının türü bilinmiyor.
- **Etki:** Düşük-orta.

### 1.7 GSC hesap bütünlüğü
- **Tespit:** Yabancı sahip yok, yıkıcı kaldırma isteği yok, AI kontrolü varsayılan.
- **Kanıt:** Kullanıcılar ve izinler: yalnızca "Enes Dogan". URL Kaldırma: 16 Ağu'da 14 istek, hepsi Complianz bölgesel sayfaları (`/cookie-policy-eu|uk|ca|au|za|br/`, `/privacy-statement-*/`, `/opt-out-preferences/`); ana sayfa ve dil sayfaları yok. "Aramada üretken yapay zeka" = Dahil Et (varsayılan, alan adı mülkünden devralınıyor). **[Doğrulandı]**
- **Hipotez:** "Saldırgan GSC'ye girip kaldırma yaptı" ve "AI'dan hariç tutuldu" **çürütüldü**.
- **Etki:** Yok.

### 1.8 Diğer kontroller
- **Maxwellart:** Kopya alan adı değil, sitenin ilk tasarım referansı. **[Doğrulandı]**
- **togoexpress.info** (GSC'de yönlendiren sayfa): sayfada bize bağlantı yok, alakasız. **[Doğrulandı]**
- **Domain geçmişi:** Kayıt 2026-08-05, Wayback'te önceki içerik yok. Önceki sahip yok. **[Doğrulandı]**
- **Kök dizin:** `fl.php`, `mt.php`, `ga.php`, `rmd.php` bizim eski WP-CLI denetim scriptlerimiz (şüpheli kalıp 0), `welcome.html` PlanetHoster varsayılan sayfası. Zararlı değil, ama `public_html` içinde durmamalı. **[Doğrulandı]**

### 1.9 Kök sebep hakkındaki kanaat

Sunucu, hosting, WAF, PHP ayarları, Wordfence, GSC hesabı ve renisoparis hack'i bugün tek tek kanıtla elendi. Önceki turlarda dizin, manuel işlem, başlık/H1, adaş karışması, kopya içerik ve bozuk render de elenmişti. Google siteyi çekiyor, dizinde tutuyor ve Fransa'da marka sorgusunda tekrar 1. sırada gösteriyor.

Geriye kalan en tutarlı açıklama Google tarafındaki **varlık yorumu**:
- Site 43 günlük, marka otoritesi 18/100. ABD dizinli aramada "Enes Dogan Photography" başka kişilerin profillerine gidiyor, Brave dizininde site yok.
- 4-8 Eylül'de kısa sürede çok sayıda kimlik sinyali eklendi (Wikidata, LinkedIn şirket, PagesJaunes, Behance, Unsplash, sameAs 5→9) ve Person ile işletme düğümü aynı kimlikleri paylaştı.
- 14 Eylül'de Person'dan işletme kimlikleri çıkarıldıktan sonra FR, EN (Fransa'dan) ve ES geri geldi; ABD ve Fransa'dan Türkçe arayüz hâlâ yok. Kısmi düzelme bu modeli destekliyor ama kanıtlamıyor.

Bugün bulunan iki şey bu modelle uyumlu: sameAs listesindeki Behance bağlantısı **404** veriyor ve 6 sosyal hesap hâlâ iki düğümde birden duruyor. Sunucu tarafında değiştirilecek bir ayar bulunamadı.

---

## BÖLÜM 2: Önerilen düzeltmeler (öncelik sırası, onay bekliyor)

Kısıt: Marka deneyi sürüyor. Title, H1, şema kimlik alanları (sameAs, @id) ve ana sayfa metni deney sonucunu karıştırır. Bu yüzden düzeltmeler üç gruba ayrıldı.

### A. Deneyi etkilemeyen gerçek hatalar (önce bunlar)

| # | Sorun | Kanıt | Şiddet | Kim |
|---|---|---|---|---|
| A1 | EN/TR/ES hamilelik sayfalarında düğün metni ("Düğünden üç-altı ay önce, davetiyeler zamanında yetişsin diye", "Prova ... düğün günü") | `/en/sessions/pregnancy/`, `/tr/cekimler/hamilelik/`, `/es/sesiones/embarazo/` "Nasıl ilerliyoruz" bölümü. FR temiz. **[Doğrulandı]** | Kritik | Claude, onayla |
| A2 | 4 dilde paket listelerinde düz metin `\n` (sayfa başına 6 adet) | "1 h 30 de séance\n10 photos retouchées\nUn lieu" (FR), aynısı EN/TR/ES. **[Doğrulandı]** | Yüksek | Claude, onayla |
| A3 | Rezervasyon ürünlerinin şemasında fiyat = 100 € kapora | `/produit/reservation-demande-en-mariage-a-paris/`: `"offers":{"@type":"Offer","price":100,...}`; sayfada "À partir de 250 €". Diğer rezervasyon ürünleri ve 4 dil muhtemelen aynı. **[Doğrulandı: 1 ürün]** | Yüksek | Claude, onayla |
| A4 | "Séance argentique / Analog çekim +180 €" ek hizmeti 4 dilde duruyor | Hamilelik sayfaları ek hizmet listesi. 29 Ağu'da analog iddiası temizlenmişti. **[Doğrulandı]** | Yüksek (gerçek değilse) | **Kullanıcı doğrulamalı** |
| A5 | renisoparis WP admin şifreleri ticket'ta düz metin | PlanetHoster ticket WTW-634-82766, 9 Eyl mesajı. **[Doğrulandı]** | Yüksek (güvenlik) | **Kullanıcı** |
| A6 | Yasal bildirim eksik: EI ibaresi, yayıncı adresi ve iletişimi, tüketici arabulucusu, KDV durumu yok | `/mentions-legales/`: yalnızca "Éditeur du site : Enes Dogan Photography, Paris, France", SIREN, SIRET, APE, hosting bilgisi. **[Doğrulandı]** | Orta (hukuki, muhasebeciyle teyit) | Kullanıcı veri verir, Claude yazar |
| A7 | "Témoignages" başlığı altında yorum yok, sadece 4 sıfat | `/a-propos/`: "Témoignages Attentif chaleureux discret patient". **[Doğrulandı: FR]** | Orta | Claude, onayla |
| A8 | Dört dilde koşul çelişkileri: teslim (10 jours ouvrés / 10 days / three weeks), ödeme (virement+carte / carte+espèces), ulaşım (Île-de-France / within Paris) | `/en/elopement-paris-cost/`, `/prix-photographe-paris/`, `/prestations/demande-en-mariage/`. **[Ajan]** | Orta | **Kullanıcı tek değer seçer**, Claude uygular |
| A9 | Local sitemap tek URL olarak `.kml` içeriyor; GSC'de "Geçici işleme hatası" olası sebebi | `/local-sitemap.xml` → `<loc>.../locations.kml</loc>`. Diğer 4 alt harita geçerli, 253 URL, örnek 30/30 temiz. **[Doğrulandı: KML, Ajan: geri kalan]** | Orta | Claude (Rank Math) + kullanıcı GSC'de yeniden gönderir |
| A10 | Kök dizinde eski scriptler ve dosyalar | `fl.php mt.php ga.php rmd.php patch_grid_css.py patch_grid_css2.py pricing.md .htaccess.bk`. **[Doğrulandı]** | Düşük | Claude, yedekle `~/backups`'a taşır |
| A11 | ES'de 3 yazı eksik; TR çift fiyatı yazısı 315 kelime, görselsiz | FR/EN/TR 24, ES 21. **[Ajan]** | Düşük | Haftalık içerik kuralına göre |

### B. Marka deneyine dokunan düzeltmeler (deney kararı verilince)

| # | Sorun | Kanıt | Şiddet |
|---|---|---|---|
| B1 | sameAs ve footer'daki Behance bağlantısı 404 | `behance.net/enesdogan5` → 404 (ana sayfada 3 kez); doğru profil `behance.net/enesdoganphotography` → 200, Wikidata P973 de bunu gösteriyor. **[Doğrulandı]** | Yüksek |
| B2 | Ana sayfa hero başlıklarında kelimeler boşluksuz span'lerde; metin çıkaran sistemler "Elleaditoui!", "Rienquenousdeux" görüyor | `<span class="spanify">Elle</span><span class="spanify">a</span>...` **[Doğrulandı]** | Orta |
| B3 | 6 sosyal hesap (Instagram, TikTok, Threads, Pinterest, Behance, Unsplash) hem Person hem ProfessionalService sameAs'inde | Ana sayfa JSON-LD. **[Ajan]** | Orta |
| B4 | Aynı @id dile göre farklı `url` bildiriyor (`#organization` FR'de `/`, EN'de `/en/`) | FR ve EN JSON-LD. **[Ajan]** | Orta |
| B5 | Ana sayfa işletmeyi görünür biçimde tanımlamıyor; H1 `screen-reader-text` | Ana sayfa. **[Ajan]** | Yüksek (GEO), ama ana sayfa metni deneyde |

Öneri: B1 düşük riskli (kırık bir linkin doğrusuyla değişmesi); deney sonucu beklenmeden tek başına yapılabilir, kullanıcı karar verir. B2-B5 deney kapandıktan sonra, tek tek ve aralarında bekleyerek.

### C. Şema ve teknik iyileştirmeler (acil değil)

- **Service şeması:** tek paket (250 €) yerine 3 paketi (250/450/600 €) göster. **[Ajan]**
- **Hakkında sayfası:** WebPage yerine ProfilePage, `mainEntity` = `#person`. **[Ajan]**
- **speakable:** seçiciler (`.page-intro__body`, `.faq__answer`) çoğu şablonda yok. Ya kaldır ya şablona göre üret. **[Ajan]**
- **Journal/boutique arşivleri:** x-default ana sayfaya gidiyor, sayfalanmış arşivlerde yalnız x-default var. `inc/multilingual.php` (önce sunucuyla diff). **[Ajan]**
- **Önbellek:** Botların ilk isteğinde 29/29 `miss`, TTFB 0,8-3,1 sn. LiteSpeed Crawler seçeneği değerlendirilebilir; ana sayfa önbellek kısıtı (Polylang yönlendirmesi) geçerli, ana sayfaya dokunulmaz. **[Ajan]**
- **İç linkler:** Ana sayfada `?ref=hero` parametreli 6 iç link var; takip GA4 event'ine taşınabilir. **[Ajan]**
- **Güvenlik başlıkları:** CSP yok; önce Report-Only (LiteSpeed `data:` scriptleri nedeniyle dikkat). **[Ajan]**
- **Mağaza sayfası:** `/boutique/` hem page hem product sitemap'te. **[Ajan]**
- **Kaldırılmış özellik:** `serviceArea` → `areaServed`. **[Ajan]**

---

## BÖLÜM 3: Kategori ayrıntıları

### AI alıntılanabilirlik (58/100)

Sayfa bazında: ana sayfa 35, `/prestations/demande-en-mariage/` 73, `/prestations/couple/` 65, `/tarifs/` 51, `/combien-coute-seance-couple-paris/` 64.

**En iyi pasajlar** (hepsi evlilik teklifi sayfası): gizli yaklaşım SSS'si ("vingt à trente minutes avant vous", teleobjektif), 250/450/600 € formüller ve içerikleri, rezervasyon süresi SSS'si.

**En zayıf pasajlar:**
- Ana sayfa hero başlıkları (birleşik kelimeler, bkz. B2).
- `/tarifs/` girişi: "Voici tous mes tarifs de départ réunis au même endroit." Kim, ne, kaç para bilgisi yok.
- Fiyat yazısı girişleri "La question qui revient le plus souvent..." kalıbıyla başlıyor.

**Diğer:**
- Complianz çerez bannerı metni her sayfada iki kopya, 569 kelime; `/tarifs/` sayfasından çıkan metnin %68'i. **[Ajan]**
- "c'est expliqué dans cet article" gibi bağlamsız cümleler; alıntılandığında anlamsız kalıyor.
- `/tarifs/` tablosunda süre, fotoğraf sayısı ve teslim sütunu yok.

### Marka otoritesi (18/100)

| Alan | Puan |
|---|---|
| Wikipedia/Wikidata | 5/30 |
| Reddit | 0/20 |
| YouTube | 0/15 |
| LinkedIn | 7/10 |
| Sektör siteleri | 6/25 |

- Wikidata Q141293948 sağlam (SIREN, SIRET, kuruluş tarihi kaynaklı). P2671 (Google KG kimliği `/g/11ntzltn42`) eksik. **[Ajan]**
- ABD dizinli aramada "Enes Dogan Photography" sonucu başka kişilere gidiyor: unsplash.com/@enesdogan, instagram.com/xenesdogan (Seattle), Paris'te Antoine Dogan, Mariages.net'te Hasan Dogan. Bu, `gl=us` marka kaybıyla uyumlu. **[Ajan]**
- Kullanıcı adları dağınık: `enesdoganv` (Instagram, TikTok, Threads) ve `enesdoganphotography` (Pinterest, LinkedIn, Behance, Unsplash). **[Ajan]**
- Başlangıç yılı çelişebilir: LinkedIn "2022'de başladım", Wikidata kuruluş 2021-10-29. **[Ajan]**
- **[Şüpheli]** Ajan "PagesJaunes ve Mariages.net'te kayıt yok" dedi. Bu, önceki kayıtlarla çelişiyor (PagesJaunes kaydı ~8 Eyl, Mariages.net vitrini 6 Eyl) ve ajanın arama aracı yalnızca ABD dizinini görüyor. Yeni profil açma önerisi olarak **kullanılmamalı**.

### İçerik E-E-A-T (43/100)

| Boyut | Puan |
|---|---|
| Deneyim | 11/25 |
| Uzmanlık | 13/25 |
| Otorite | 5/25 |
| Güven | 14/25 |

**Güçlü:** `/a-propos/` birinci şahıs ve dürüst (1000 kelimede 107 birinci şahıs). Teklif sayfası somut (Profoto B10X Plus, varış süresi). 12 sayfada em dash yok.

**Zayıf:**
- Hamilelik sayfası hataları (A1, A2, A4).
- Aynı görseller her yerde tekrar ediyor, tarihli ve lokasyonlu gerçek bir çekim hikâyesi yok.
- Yasal bildirim eksik (A6).
- Fiyat yazıları: 18 yazının güncelleme tarihi 5 Eyl 22:12:54-22:13:03 arasında (9 saniyelik toplu düzenleme). Kelime tekrarı düşük (%5,5), iskelet ortak.
- `/tarifs/` metninin %34'ü `/prix-photographe-paris/` ile birebir aynı.
- EN düğün yazısında kaynaksız pazar rakamları ("€1,200-€6,000") ve dolar sorusu.
- Yapay zeka izi kalıplar: "Here's a detailed, straightforward answer.", "Direkt cevaplayayım."

### Teknik GEO (89/100)

**Sağlam:**
- Sunucu tarafı render tam (JS'siz ana sayfa 1.189 kelime).
- Her sayfada tek H1, doğru canonical, `index, follow`.
- HSTS 1 yıl, X-Frame-Options, nosniff, Referrer-Policy, Permissions-Policy var.
- 33/33 görselde boyut tanımlı.
- Hreflang karşılıklılığı 11 sayfada eksiksiz.
- Site haritası XML geçerli; örnek 30 URL'nin hepsi 200.

**Sorunlar:** A9, C grubu (önbellek, x-default, CSP, `?ref=hero`, `/boutique/` tekrarı). CWV ölçülemedi (PSI API 429); GSC CWV raporu esas alınmalı. PSI, "/" için Accept-Language yönlendirmesi nedeniyle `/en/`'yi ölçüyor.

### Şema (83/100)

**Sağlam:**
- Her sayfada tek JSON-LD bloğu var, Rank Math ve WooCommerce ile çakışma yok.
- `#person` ve `#organization` @id'leri 9 sayfada aynı.
- NAP 9 sayfada birebir aynı.
- Person 6, ProfessionalService 9 sameAs (14 Eyl ayrımı canlıda).
- FAQPage soruları sayfada görünüyor.
- inLanguage doğru.

**Sorunlar:** A3, B1, B3, B4, C grubu şema maddeleri. `priceRange "200 €–900 €"` içindeki 900 € taranan sayfalarda görünmüyor; adres ve saatler GBP ile karşılaştırılmalı.

### Platform optimizasyonu (54/100)

| Platform | Skor | Not |
|---|---|---|
| Google AI Overviews / AI Mode | 60 | Yapı iyi, otorite eksik; AI Mode kaynak olarak Instagram/GBP gösteriyor |
| ChatGPT | 61 | Dönüşüm getiren tek AI kaynağı (25 oturum / 5 dönüşüm) |
| Perplexity | 46 | Brave dizininde yok; ticari sorgularda Reddit baskın |
| Gemini | 50 | GBP ve KG var, video yok |
| Bing Copilot | 55 | Dizinli görünüyor; `msvalidate.01` yok, IndexNow doğrulanamadı |

**Rakip farkı:** eventsinparis.com teklif fotoğrafçıları rehberi 5 stüdyo listeliyor (Kiss Me in Paris, Pierre Torset, The Parisian Photographers, The Paris Photographer, parisproposalphotographer.com); Enes yok. Rakipler "How They Asked", yorum puanları ve lokasyon bölümleriyle öne çıkıyor. **[Ajan]**

---

## BÖLÜM 4: Bu hafta yapılabilecekler

Hepsi onay bekliyor; site değişiklikleri öncesinde `wp db export` + dosya yedeği alınacak.

1. **A1 + A2:** Hamilelik sayfalarını 4 dilde düzelt (düğün metni ve `\n`). Ziyaretçinin gördüğü en belirgin hata.
2. **A5:** renisoparis WordPress şifrelerini değiştir (kullanıcı).
3. **A4:** Analog çekim ek hizmetini kullanıcı doğrulasın; gerçek değilse 4 dilde kaldır.
4. **A3:** Rezervasyon ürünlerinin şema fiyatını paket fiyatına çek.
5. **A9:** Local KML sitemap'i kapat, GSC'de `sitemap_index.xml`'i yeniden gönder.

## 30 günlük plan

**1. hafta: Görünür hatalar**
- [ ] A1, A2, A4, A7 (4 dil)
- [ ] A10 kök dizin temizliği
- [ ] A9 site haritası

**2. hafta: Tutarlılık ve güven**
- [ ] A8 koşulları tek değere indir (kullanıcı karar verir)
- [ ] A6 yasal bildirimi tamamla (kullanıcı veri verir)
- [ ] A3 ürün şeması fiyatları

**3. hafta: Deney değerlendirmesi**
- [ ] ABD ve Fransa'dan TR marka sorgusunu hesapsız test et
- [ ] Deney kararına göre B1 (Behance), sonra B3 ve B4 tek tek

**4. hafta: Dış otorite (kullanıcı işi)**
- [ ] 5 gerçek müşteriden Google yorumu iste
- [ ] Gerçek bir teklif çekimini, çiftin izniyle How They Asked'e gönder
- [ ] PagesJaunes kaydındaki Instagram alanını kontrol et (Copilot yanlış hesap veriyordu)
- [ ] Wikidata'ya P2671 ekle

---

## Ek: Yöntem ve sınırlar

- **Salt okunur:** Tüm kontroller okuma amaçlıydı. SSH üzerinden `wp db search`, `wp db query` (SELECT), `php -i`, `stat`, `grep` kullanıldı. Chrome'da GSC, PlanetHoster ticket ve Safe Browsing raporu okundu.
- **Değişiklik yok:** Hiçbir ayar, dosya, option veya eklenti değiştirilmedi. Tek yazma işlemi yerel: bu rapor ve eski raporun `GEO-AUDIT-REPORT-2026-09-09.md` arşiv kopyası.
- **Alt analizler:** Beş alt analiz yaklaşık 120 dış istek yaptı (1 sn aralıkla). Ham veriler oturum geçici klasöründe.
- **Ölçülemeyenler:** CWV (PSI kotası), Unsplash (bot koruması), Bing `site:` sayısı (otomatik istek), Google ticari SERP'leri (/sorry sayfası).
- **Teyit edilmemiş test:** PlanetHoster panelindeki WAF/bot koruması ayrıca açılmadı; GSC canlı testi Google IP'lerinden başarılı olduğu için Google açısından gereksiz kaldı.

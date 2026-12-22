# GEO Denetim Raporu: Enes Dogan Photography

**Denetim tarihi:** 7 Ekim 2026
**URL:** https://www.enesdoganphotography.com/
**İşletme türü:** Hizmet + yerel işletme karması (Paris'te fotoğrafçı; B2C çekimler, B2B ticari işler)
**İncelenen sayfa:** 50 (FR/EN/TR/ES; site haritasında 275 adres: 131 sayfa, 115 yazı, 29 ürün)
**Yöntem:** 50 sayfanın ham HTML'i tek seferde, saniyede en fazla 1 istekle indirildi. 5 uzman ajan aynı veriyi okudu. Sitede hiçbir şey değiştirilmedi.
**Önceki raporlar:** 9 Eyl 62/100 · 17 Eyl 54/100 (`GEO-AUDIT-REPORT-2026-09-17.md`)
**Ham ajan raporları:** `.seo-system/geo-2026-10-07/ajan-*.md`

---

## Yönetici özeti

**Genel GEO skoru: 55/100 (Zayıf).** 17 Eylül'de 54'tü, fiilen yerinde sayıyor.

Teknik altyapı ve şema güçlü (87 ve 86). 17 Eylül'deki dört içerik hatasının üçü dört dilde düzeltilmiş. Özel telefon numarası artık hiçbir yerde yok. Skoru aşağıda tutan iki şey değişmedi. Birincisi marka otoritesi (19): site dışında sitenin kim olduğunu doğrulayan neredeyse hiçbir kaynak yok. İkincisi, AI'ın okuduğu metinlerde çelişkiler var: `llms.txt`, `llms-full.txt` ve `pricing.md` 25 Ağustos'tan beri güncellenmemiş, sitenin eski fiyat ve koşullarını anlatıyor. Ticari aramalarda (fiyat, evlilik teklifi, elopement) site hiçbir AI platformunda kaynak olarak çıkmıyor. Bu yanıtları Airbnb, Funbooker gibi pazar yerleri ve "en iyi 5 fotoğrafçı" listeleri besliyor.

### Skor tablosu

| Kategori | Skor | Ağırlık | Ağırlıklı | 17 Eyl | Fark |
|---|---|---|---|---|---|
| AI alıntılanabilirlik | 57/100 | %25 | 14,25 | 58 | −1 |
| Marka otoritesi | 19/100 | %20 | 3,80 | 18 | +1 |
| İçerik E-E-A-T | 48/100 | %20 | 9,60 | 43 | +5 |
| Teknik GEO | 87/100 | %15 | 13,05 | 89 | −2 |
| Şema ve yapılandırılmış veri | 86/100 | %10 | 8,60 | 83 | +3 |
| Platform optimizasyonu | 60/100 | %10 | 6,00 | 54 | +6 |
| **Genel** | | | **55,3 ≈ 55/100** | 54 | **+1** |

Notlar:
- Teknik −2: site bozulmadı, bu kez önbellek daha derin ölçüldü (aşağıda Y4).
- Platform +6: yaklaşık 4 puanı gerçek iyileşme (Brave dizini, düzelen hatalar), 2 puanı Bing kaydının bu kez kendi kayıtlarımızdan sayılması.

---

## Kritik sorunlar

**K1. Ticari sorgularda site hiçbir AI platformunda kaynak değil.**
8 gerçek ticari sorgunun 8'inde site çıkmadı (ör. "photographe demande en mariage Paris prix", "how much does a proposal photographer cost in Paris", "Paris'te Türk fotoğrafçı"). Kaynaklar: Airbnb Services, Funbooker, Headout, Flytographer gibi pazar yerleri ve eventsinparis.com gibi "en iyi 5" listeleri. Sorun içerikte değil: `/en/proposal-photography-cost-paris/` soruyu doğrudan cevaplıyor. Sorun otorite. Çözüm site dışında (aşağıda 30 günlük plan).

Özel numara kontrolü: +33 6 22 73 10 71 hiçbir biçimde 50 sayfada, şemada, `tel:`/`wa.me` bağlantılarında ve llms dosyalarında yok. Tek açık risk Google'ın kendi kopyası (27 Eyl taramasında eski numara vardı, 1 Eki'de yeniden tarama istendi).

## Yüksek öncelik

**Y1. `llms.txt`, `llms-full.txt` ve `pricing.md` siteyle çelişiyor** (ChatGPT, Perplexity, Claude bunları okuyor; Google okumuyor):
- Teslim süresi "2–3 hafta / 6 hafta" yazıyor, sitede 10 gün (düğün 4 hafta).
- Ödeme "çekim günü" yazıyor; 6 Ekim politikasına göre bakiye çekimden sonra ödeniyor.
- Hamilelik fiyatı 250 € yazıyor, sitede 350 €.
- Kaldırılan analog çekim ("film session") hâlâ ilanda.
- Düğün öncesi/sonrası çekimi (300 €) üç dosyada da yok.
- `llms-full.txt`'de 4 vaka çalışması eski adreslerle (301) duruyor. 15 Ağu'dan kalma "EN/TR/ES sayfalarına güvenme" notu duruyor.

Kim: Claude, Enes onayıyla. 11 Ekim dondurmasına takılmıyor.

**Y2. Rezervasyon ürünlerinin şemasında fiyat 100 € (17 Eyl A3, hâlâ açık).**
`/produit/reservation-demande-en-mariage-a-paris/`, `/en/produit/booking-couple-session-in-paris/` ve 4 dilde örneklenen diğer ürünlerde `"price":100`. Sayfada "À partir de 250 €" yazıyor. 29 ürün aynı şablondan geldiği için muhtemelen hepsi böyle. Öneri: `offers.price` = paketin başlangıç fiyatı; 100 € arrhes açıklamada kalsın. Kim: Claude, Enes onayıyla. Dondurmaya takılmıyor.

**Y3. Gövde metninde birbiriyle çelişen bilgiler.**
- `/en/couple-photoshoot-cost-paris/`: "The rest is settled on the day". FR eşi ve 6 Ekim politikası "çekimden sonra" diyor.
- `/tr/` gövdesi "bir hafta içinde" teslim diyor, `/tr/sss/` on gün diyor.
- Ürün sayfalarında "Réponse sous 48h" ile aynı sayfanın altında "24 heures".
- Hamilelik sayfasının "dahil" bölümü 4 dilde "iki mekân" diyor; 350 €'luk paket tek mekân.

Kim: Claude (gövde metni), doğru rakamları Enes onaylar.

**Y4. Önbellek ısıtıcısı gerçek ziyaretçiye ve Googlebot'a yaramıyor.**
LiteSpeed sıkıştırma başlığının (`Accept-Encoding`) her farklı yazımı için ayrı kopya tutuyor. Gece 03:00 ısıtıcısının oluşturduğu kopya, Chrome ve Googlebot'un istekleriyle eşleşmiyor: 6 ısıtılmış sayfaya tarayıcı başlıklarıyla 12 istekte 12 miss, ilk yanıt 1,1–2,6 sn. Öneri: ısıtıcı her sayfayı tarayıcı/Googlebot başlıklarıyla da istesin. Kim: Claude. Dondurmaya takılmıyor. (Neden kısmı çıkarım; davranış ölçümle kesin.)

**Y5. Doğrulanamayan deneyim iddiaları.**
- TR elopement yazısı "birlikte çalıştığım çiftler" diyor, sitede gerçek elopement/düğün karesi yok.
- Gender reveal yazısı "Türkiye'de birkaç tane çektim" diyor.
- Oberkampf vaka çalışması 9 Nisan 2026 tarihli ama "bir yıl sonra" diyor.
- "İkinci fotoğrafçı" hem ek hizmet olarak satılıyor hem düğün hafta sonu paketine dahil.

Kim: Enes tek tek teyit eder, sonra metin düzeltilir.

**Y6. Kişi ve işletme aynı sosyal hesapları paylaşıyor (17 Eyl B3, hâlâ açık).**
6 sosyal hesap hem Person hem ProfessionalService `sameAs` listesinde. Wikidata bunların 5'ini işletmeye bağlıyor. Bu, kişi ile işletmeyi tek kimlikte birleştiriyor ve adaş karışıklığına katkı yapabilir. Kim: Claude. **Marka deneyi bittikten sonra.**

**Y7. Marka dışarıda büyümüyor.**
- Wikidata 6 Eylül'den beri düzenlenmemiş; Google bilgi paneli kimliği (`/g/11ntzltn42`) eklenmemiş; hukuki biçim eksik olduğu için kısıt raporunda görünüyor.
- Wikipedia, YouTube, Reddit/forum bahsi ya da müşterilerden gerçek bir dış bağlantı yok.
- LinkedIn kuruluş yılı 2022, Wikidata 2021.
- Tırnaklı "Enes Dogan Photography" aramasında ilk sonuç Chicago'daki bir Airbnb fotoğrafçısı; yeni adaşlar da çıkıyor. Manisa adaşı bu araçlarda görünmedi, ama Google'da test edilemedi (çerez/CAPTCHA). Yani "karışıklık bitti" denemez.

## Orta öncelik

- **O1. Değişen sayfaların tarihi güncellenmiyor.** 6 Ekim'de iade politikası ve 34 içerik değişti; `/politique-de-remboursement/` şemada ve site haritasında hâlâ 9 Ağustos tarihli. Hizmet sayfalarının `dateModified` değeri 27 Ağustos. AI tarayıcıları değişmemiş sanıyor.
- **O2. 17 Eylül'de işaretlenen zayıf pasajlar yeniden yazılmamış.** `/tarifs/` girişi (yaklaşık 22/100), "La question qui revient…" girişi aynen duruyor. 14 sayfada bağlamsız "cet article / this article" göndermeleri var. 4 dilde yeniden yazım önerileri `ajan-ai-gorunurluk.md` §3'te.
- **O3. ES ve TR'de evlilik teklifi fiyat yazısı yok.** FR ve EN'de var; İspanyolca ve Türkçe teklif fiyat sorguları tam bu boşluğa düşüyor.
- **O4. Hizmet sayfalarında paket karşılaştırma tablosu yok.** Paketler kart olarak veriliyor, H2'ler genel ("What's included", "Packages"). AI'ın ödüllendirdiği biçim fiyat + süre + foto sayısı + teslim aynı satırda. Başlık kısmı 11 Ekim sonrası.
- **O5. Şema metinlerinde bozuk karakterler.** 11 sayfada `&amp;#8217;`, `&amp;#039;`. Kim: Claude.
- **O6. Sesli okuma işaretlemesi (speakable) 31/50 sayfada boşa gidiyor.** Gösterdiği sınıflar o sayfalarda yok. Kim: Claude.
- **O7. Hakkımda sayfaları `ProfilePage` değil, kişi görseli yüzsüz bir siluet.** Aynı siluet 10 makalenin 5'inde Article görseli. Enes'in gerçek portresi E-E-A-T'ye doğrudan katkı yapar.
- **O8. Görsellerin çoğu JS olmadan görünmüyor.** 495 görselin 405'inde gerçek adres yalnız JS ile yükleniyor (Smush lazyload); JS çalıştırmayan AI tarayıcıları yer tutucu görüyor.
- **O9. Yasal bildirim eksik (17 Eyl A6).** `/mentions-legales/` 73 kelime: EI ibaresi, yayıncı adresi, iletişim, tüketici arabulucusu yok.
- **O10. Ana hizmet galerilerinde hâlâ gerçek seans fotoğrafı yok** (teklif, çift, aile, düğün, elopement).

## Düşük öncelik

- `local-sitemap.xml` (tek URL'si `locations.kml`) hâlâ site haritası indeksinde (17 Eyl A9).
- `/en/faq/` ve `/es/faq/` Fransızca `/faq/`'a 301 veriyor; ilk istekte 10 sn sürdü. Gerçek adresler `/en/faq-2/`, `/es/preguntas-frecuentes/`.
- CSP güvenlik başlığı yok.
- **SSL sertifikası 4 Kasım 2026'da bitiyor**, henüz yenilenmemiş. 20 Ekim civarında kontrol edilmeli.
- Fiyat yazılarında kaynaksız pazar rakamları ve yapay zekâ cümleleri (EN/ES düğün fiyatı yazıları).
- Vaka çalışmalarında müşteri adı ve görsel yok (CityBzz ve Cracks on Track hariç).
- Person `jobTitle` "Photographe de mariage", ana sayfa H1 "Photographe de couple et de famille".
- TR SSS'de FR'deki "service voiture" sorusunun karşılığı yok.

---

## Kategori ayrıntıları

### AI alıntılanabilirlik (57/100)
50 sayfa 318 içerik bloğuna bölündü ve beş boyutta puanlandı. Dil ortalamaları (ham): FR 50, EN 51, TR 45, ES 42. ES ve TR'de soru-cevap blokları daha kısa, sayısal bilgi daha az.
- **En iyi pasajlar:** `/combien-coute-seance-couple-paris/` fiyat bloğu (250/700/900 €, ~88), `/en/sessions/proposal/trocadero/` "ne bilmeli" bloğu (saat, metro hattı, izin, ~85), `/faq/` teslim süreleri (~82), `/prestations/demande-en-mariage/` "görünmez kalma" cevabı (~80), `/es/precio-fotografo-boda-paris/` fiyat aralıkları (~78).
- **En zayıf:** `/tarifs/`, `/en/pricing/`, `/es/tarifas/` girişleri (22–26) ve ana sayfa (38).
- AI tarayıcı erişimi 100/100: robots.txt 16 AI tarayıcısına açık, site haritası tanımlı.

### Marka otoritesi (19/100)
Site dışında değişen neredeyse yok. Var olan: Wikidata Q141293948, Google İşletme Profili (15 gerçek yorum), PagesJaunes/Mappy (doğru adres, site bağlantısı görünmüyor), LinkedIn, Instagram, Behance, Flickr, Unsplash, mariages.net. Yok: Wikipedia, YouTube, Reddit/forum bahsi, basın, müşteri sitelerinden bağlantı. Tek olumlu sinyal: genişletilmiş web aramasında marka + "photographer" sorgusunda site artık çıkıyor; Brave'de marka sorgusunda 1. sırada (ama ana sayfa değil, hamilelik fiyat yazısı).

### İçerik E-E-A-T (48/100)
- **Güçlü:** gerçek ses (birinci şahıs yoğunluğu FR 116/1000), 50 sayfada genel yapay zekâ kalıbı yok, yazar satırı 10/10 yazıda, iade politikası tarihli ve maddeli (sitenin en güçlü güven sayfası), yeni gerçek çekim yazıları (Marilyn Agency stüdyo testi, Cracks on Track, CityBzz), 4 dilde tutarlı paket fiyatları, sahte yorum yok.
- **17 Eyl kontrolü:** A1 (hamilelik sayfasında düğün metni), A2 (düz `\n`), A4 (analog +180 €) dört dilde düzeldi. A3 (ürün şeması 100 €), A6 (yasal bildirim), A7 ("Témoignages" altındaki 4 sıfat) duruyor.
- **Zayıf:** gerçek seans görseli eksikliği, doğrulanamayan deneyim iddiaları, yazıların kısalığı (gövde 96–469 kelime), fiyat yazılarının aynı iskeleti (yazıların ~%21'i fiyat yazısı).

### Teknik GEO (87/100)
- **Sağlam:** JS olmadan içerik tam görünüyor; 50/50 sayfada canonical ve `index` doğru; hreflang karşılıklılık hatası 0, `x-default` her yerde; yönlendirmeler tek adımda 301; 495/495 görsel webp, boyutlu, alt metinli; örneklenen iç linklerde kırık yok.
- **Hız:** ana sayfa 1,2–2,9 sn (bilinçli olarak önbellek dışı, dil yönlendirmesi). 1 Ekim'deki 30–90 sn'lik kesinti bugün görülmedi.
- **Ölçülemeyen:** Core Web Vitals (PageSpeed API günlük kotası dolu, 429). Search Console raporuna bakılmalı.

### Şema ve yapılandırılmış veri (86/100)
- **Sağlam:** her sayfada tek, geçerli `@graph`; NAP (39 Av. de la Bourdonnais 75007, iş hattı, koordinat) 50/50 sayfada birebir ve Google İşletme Profili ile uyumlu; 19 sayfada FAQPage, 100 soru-cevabın hepsi görünür metinle birebir; hizmet sayfalarında Service fiyatları görünen fiyatla aynı; 10 makalenin hepsinde yazar, tarih, görsel.
- **Düzelen:** Behance bağlantısı doğru profile gidiyor (`enesdoganphotography`).
- **Açık:** A3 (ürün fiyatı 100), B3 (ortak sameAs), B4 (aynı kimlik dile göre 4 farklı URL), bozuk karakterler, boşa giden speakable, `ProfilePage` eksikliği.
- **Yorum şeması önerilmiyor:** Google, işletmenin kendi sitesindeki kendi yorumlarına yıldız göstermiyor; başka platformdan kopyalamak yönergelere aykırı.

### Platform optimizasyonu (60/100)

| Platform | Skor |
|---|---|
| ChatGPT arama | 66 |
| Google AI Overviews / AI Mode | 65 |
| Bing Copilot | 62 |
| Perplexity | 57 |
| Gemini | 50 |

GA4'te AI Assistant kanalı 28 günde 47 oturum (%20) ve en yüksek dönüşüm oranına sahip kanal; 17 Eylül'de 25 oturumdu. Gemini için video/YouTube varlığı yok.

---

## Hızlı kazanımlar (bu hafta, 11 Ekim dondurmasına takılmadan)

1. **`llms.txt`, `llms-full.txt`, `pricing.md`'yi sitenin bugünkü haline getir** (Y1). Teslim, ödeme, hamilelik fiyatı, analog, avant/après, eski adresler, eski not. ChatGPT/Perplexity'nin okuduğu tek "resmî özet" bu. Claude, Enes onayıyla.
2. **Ürün şemasında fiyatı başlangıç fiyatına çek** (Y2). 29 ürün, tek şablon. Claude, Enes onayıyla.
3. **Gövde metnindeki 4 çelişkiyi düzelt** (Y3). Ödeme zamanı (EN çift), TR teslim süresi, 24/48 sa, hamilelik "iki mekân". Doğru rakamları Enes onaylar.
4. **Isıtıcıyı tarayıcı ve Googlebot başlıklarıyla da çalıştır** (Y4). İlk ziyaretler önbellekten gelir. Claude.
5. **Değişen sayfaların tarihini güncelle** (O1). En azından iade politikası; sonra 6 Ekim'de değişen 34 içerik. Claude.

## 30 günlük plan

### 1. hafta (7–11 Ekim): AI'ın okuduğu metni düzelt
- [ ] Hızlı kazanımlar 1–5.
- [ ] Şemada bozuk karakterler ve speakable düzeltmesi (O5, O6).
- [ ] Enes: Y5'teki 4 deneyim iddiasını teyit et ya da düzeltilmesini iste.

### 2. hafta (12–18 Ekim): 11 Ekim ölçümü ve başlık dalgası
- [ ] 11 Ekim 6 haftalık ölçüm + marka araması testi (5 ülke, hesapsız).
- [ ] Başlık denetiminin "Önce" dalgası (8 sayfa, 4 dil) + İspanyolca hedef kelimeler. Rapor: https://claude.ai/artifact/XaCJH45fMqdbPb32cYHvWc
- [ ] Marka deneyi kapandıysa: Person ve işletme sameAs'ini ayır (Y6), aynı kimlik için tek URL (B4), Hakkımda için `ProfilePage`.

### 3. hafta (19–25 Ekim): Site dışı otorite
- [ ] Enes: CityBzz ve Cracks on Track'ten fotoğraf kredisi bağlantısı iste. Gerçek, kazanılmış bağlantı.
- [ ] Enes: son müşterilerden Google yorumu iste (şu an 15).
- [ ] Enes: eventsinparis.com ve benzeri "en iyi Paris fotoğrafçıları" listelerine başvuru; Flytographer/LocalLens başvurusu değerlendirilsin.
- [ ] Wikidata: Google KG kimliği (P2671), hukuki biçim (P1454); LinkedIn kuruluş yılını 2021'e düzelt.
- [ ] SSL sertifikasının yenilendiğini kontrol et (bitiş 4 Kasım).

### 4. hafta (26 Ekim–1 Kasım): İçerik derinliği
- [ ] 40 sayfanın kısa meta açıklamaları (PGY #20; başlık dalgasıyla aynı hafta değil).
- [ ] ES ve TR evlilik teklifi fiyat yazısı (O3), gerçek bilgiyle.
- [ ] Haftalık içerik hakkını yeni fiyat yazısı yerine daha uzun gerçek çekim hikâyelerine ver.
- [ ] Enes: Hakkımda için gerçek portre; ana hizmet galerileri için gerçek seans fotoğrafları (PGY #9, en büyük kaldıraç).

---

## Ek: incelenen sayfalar

50 sayfanın hepsi 200 döndü. Tam liste ve sayfa bazlı veri: `.seo-system/geo-2026-10-07/urls.txt` ve `pages.json`.

| Grup | Sayfalar |
|---|---|
| Ana sayfalar | `/`, `/en/`, `/tr/`, `/es/` |
| Hakkımda | `/a-propos/`, `/en/about/`, `/tr/hakkimda/`, `/es/sobre-mi/` |
| İletişim, fiyat, SSS, günlük | `/contact/`, `/en/contact/`, `/tarifs/`, `/en/pricing/`, `/es/tarifas/`, `/faq/`, `/tr/sss/`, `/journal/`, `/tr/gunluk/` |
| FR hizmetler (8) | `/prestations/demande-en-mariage/`, `couple/`, `grossesse/`, `famille/`, `mariage/`, `elopement/`, `pack-parisien/`, `seance-avant-apres-mariage-paris/` |
| EN/TR/ES hizmetler (8) | `/en/sessions/proposal/`, `couple/`, `wedding/`, `pregnancy/`; `/tr/cekimler/evlilik-teklifi/`, `cift-cekimi/`, `dugun/`; `/es/sesiones/pedida-de-mano/`, `pareja/` |
| Profesyonel, lokasyon | `/professionnels/`, `/professionnels/marques-en-lumiere/`, `/en/sessions/proposal/trocadero/`, `/prestations/couple/montmartre/` |
| Yazılar (10) | stüdyo test çekimi FR/EN, avant/après fiyatı, TR elopement nedir, çift fiyatı FR/EN, gender reveal FR, EN çift çekimi nasıl geçer, ES düğün fiyatı, Cracks on Track FR |
| Ürünler | `/produit/reservation-demande-en-mariage-a-paris/`, `/en/produit/booking-couple-session-in-paris/` |

**Bakılamayanlar:** Core Web Vitals (PageSpeed API kotası), Google'da hesapsız marka testi (çerez/CAPTCHA duvarı), Bing dizin kapsamı (otomatik istek engellendi), Instagram/Pinterest/Maps profillerinin içi (giriş duvarı).

# GEO Denetim Raporu: Enes Dogan Photography

**Denetim tarihi:** 14 Aralık 2026
**URL:** https://www.enesdoganphotography.com/
**İşletme türü:** Hizmet ve yerel işletme karması (Paris'te fotoğrafçı)
**İncelenen sayfa:** 348 URL'lik site haritası (teknik, şema), 50 sayfalık örneklem (alıntılanabilirlik), 105 sayfa (içerik/görsel)
**Önceki raporlar:** 23 Eki 57 · 16 Kas 59 (`GEO-AUDIT-REPORT-2026-11-16.md`)
**Ham ajan raporları:** `.seo-system/geo-2026-12-14/ajan-*.md`

**Yöntem:** 5 uzman ajan (AI görünürlük, platform, teknik, içerik, şema), Search Console ve GA4 canlı okundu (hesap görsel doğrulandı: enesdgn1995@gmail.com). Sitede, sunucuda ve hesaplarda hiçbir şey değiştirilmedi. Etiketler: DOĞRULANDI / GÜÇLÜ OLASILIK / HİPOTEZ / VERİ GEREKLİ.

**Yapılmayanlar:** ChatGPT/Claude/Gemini 21 soru testi (oturum gerekir), haftalık GA4 AI serisi (Google derin bağlantıyı ana sayfaya attı), Reddit/LinkedIn (403), Ahrefs. Platform skoru bu yüzden 16 Kas'tan taşındı.

---

## Yönetici özeti

**Genel GEO skoru: 59,4/100 (Zayıf).** 16 Kas'ta 59,2'ydi, fark +0,2, yani gürültü içinde. Bu iç bir puandır, müşteri getirip getirmediğini ölçmez.

Teknik ve şema sağlam, yeni içerik hatasız geliyor (Lili yazıları 4 dilde FAQ+Article şemalı). Skoru aşağıda tutan üç şey 16 Kas'tan beri değişmedi: dış doğrulama yok, hizmet sayfaları bayat tarihte, yer tutucu görseller duruyor.

| Kategori | Skor | Ağırlık | Ağırlıklı | 16 Kas |
|---|---|---|---|---|
| AI alıntılanabilirlik | 59 | %25 | 14,75 | 59 |
| Marka otoritesi | 20 | %20 | 4,00 | 20 |
| İçerik E-E-A-T | 61 | %20 | 12,20 | 60 |
| Teknik GEO | 87 | %15 | 13,05 | 87 |
| Şema | 87 | %10 | 8,70 | 87 |
| Platform | 67 | %10 | 6,70 | 67 (taşındı) |
| **Genel** | | | **59,4** | 59,2 |

**Gerçek dünya (puandan bağımsız):**
- Search Console 28 gün: 46 tık, 3,9 bin gösterim, ort. konum 25,1. 90 gün: 194 tık, 7,8 bin gösterim, konum 21,3. Tıkların çoğu marka sorgusu ("enes dogan photography" 29, "enes dogan" 10). Marka dışı tık neredeyse yok.
- GA4 son 7 gün: 51 oturum; AI Assistant 7 oturum (chatgpt.com 6 kullanıcı). Çin'den 11 kullanıcı (Weihai 8) büyük olasılıkla bot.

---

## Kritik sorun
Yok. (DOĞRULANDI) robots.txt tüm AI botlarına açık, 347/347 URL 200, noindex yok, canonical 346/346 temiz, hreflang temiz (340 sayfa, karşılıklılık ihlali 0).

## Yüksek öncelik

**Y1. Marka otoritesi 20.** Wikipedia yok, Wikidata Q141293948 6 Eyl'den beri değişmedi (99 gün), YouTube'daki 3 handle 404. Bu kategorinin tek büyük kaldıracı ve içerikle değil dış kaynakla çözülür. (DOĞRULANDI)

**Y2. Bayat tarih.** 36 URL'nin `lastmod` değeri 27 Ağu'da donuk (109 gün): 28 ana hizmet sayfası (4 dil) + 2 TR; toplamda 148 URL Ağustos'ta. 68 Service sayfasında 33'ü 27 Ağu. Ana sayfa şema tarihi 25 Ağu. Tarihi içerik değişmeden oynatmak sahte tazelik olur; sayfalar gerçekten güncellenince yenilenmeli. (DOĞRULANDI)

**Y3. llms-full.txt eksik.** Site haritasındaki 348 URL'den 159'unu kapsamıyor (Lili, mekan rehberi, Houda & James, boks yazıları, hediye kartı). Başlık tarihi hâlâ 22 Eki. Üç llms dosyasında da iş hattı, e-posta, adres ve Wikidata bağlantısı yok. (DOĞRULANDI)

**Y4. Süre/yanıt çelişkileri.** "24 à 48h", "jours ouvrés" ve `/faq/`'deki "toujours 48 heures" sürüyor; sabit kural 24 saat yanıt, 48 saat teklif. (DOĞRULANDI, içerik ajanı)

## Orta öncelik

- **O1. Yer tutucu görseller:** yer tutucu öne çıkan görselli 66 yayımlı kayıt (47 yazı, 11 sayfa, 8 ürün), taranan 105 sayfada 727 görselin 165'i (%23). 16 Kas ile aynı. Kudos örnek kayıtları taslak, görünmüyor.
- **O2. Person şeması:** `jobTitle` "Photographe de mariage", `image` yer tutucu seti, 4 dilde.
- **O3. Lili yazısı:** çekim tarihi ve izin notu yok; "Mon assistante m'accompagnait" cümlesi sitede başka yerde geçmiyor, doğrulanmalı (VERİ GEREKLİ).
- **O4. Oberkampf zaman çelişkisi:** "un an plus tard" ifadesi, yazı 9 Nisan 2026 tarihli.
- **O5. Teklif sayfaları:** açılışta hâlâ tanım cümlesi ve fiyat yok (FR/EN/ES'te çıplak "bu yazıda anlatılıyor" göndermesi).
- **O6. Şema:** JSON-LD içinde HTML entity 98 sayfa/128 adet (95'ten arttı); mağaza arşivinde (4 sayfa) WebPage kimliği ana sayfa ve çift BreadcrumbList; 5 EN yazıda FAQ şeması yok; booking ürünü "base rate" diyor; `knowsLanguage` hâlâ `es` içeriyor.
- **O7. Blog FAQ şeması:** 6 Ara mekan yazısı ve 2 Ara maliyet yazısında yok.
- **O8. Önbellek/hız:** ortanca TTFB 1,05 sn, p90 1,89 sn; ısıtılan varyantlarda 9 saat sonra %87 miss (neden HİPOTEZ). Ana sayfa önbellek ödünleşimine dokunulmaz.
- **O9. Yönlendirme ve haritalar:** `/en|es|tr/faq/` Fransızca `/faq/`'ye 301; KML sitemap indekste; CSP yok.
- **O10. Bing:** `msvalidate.01` yok, `BingSiteAuth.xml` 404.
- **O11. 404:** `/produit/reservation-seance-couple-paris/` kasıtlı mı bilinmiyor.

## Düşük
- ES eşi olmayan sayfa 3'ten 6'ya çıktı (büyük olasılıkla kasıtlı).
- İlk geçişte 3 URL anlık hata (yeniden denemede 200).
- Hizmet sayfalarında tablo yok.

## Kapananlar
- Teklif sayfasındaki konu dışı personal branding kartı kaldırılmış.
- Lili yazıları (4 dil) Article + FAQPage + BreadcrumbList ile canlı.
- Article 171→182, FAQPage 191→197 sayfa; 905 sorunun 905'i sayfada görünüyor.

---

## Kategori notları
- **Alıntılanabilirlik 59:** eski betik saklanmamıştı, yeni betik 16 Kas ve bugünün HTML'ine aynı uygulandı; ham fark -0,12. Fiyat yazıları ~70, etkinlik fiyatı 62-72, Lili 59-66, hikâye/rehber 45-55.
- **Marka 20:** Mappy/PagesJaunes kayıtları var ama PagesJaunes eşleşmesi belirsiz. Sitede 17 Google yorumu görünüyor, Google'dan doğrulanmadı.
- **E-E-A-T 61:** Deneyim 18, Uzmanlık 15, Otorite 10, Güven 18.
- **Teknik 87 / Şema 87:** bileşen tablosu yeniden sayılmadı; skor yeni bozulma olmadığı için sabit.

## Bu hafta yapılabilecekler
1. Y3: `llms-full.txt` yeniden üretilsin; iş hattı, e-posta, adres, Wikidata eklensin (özel numara asla).
2. Y4: "24 à 48h / jours ouvrés / 48 heures" ifadeleri 4 dilde 24 saat yanıt, 48 saat teklif ile eşitlensin.
3. Hizmet sayfalarını (4 dil) gerçekten gözden geçirip `dateModified` yenile (Y2).
4. Person şemasında `jobTitle` ve `image` düzelt (O2).
5. Lili yazısına çekim tarihi + izin notu, asistan cümlesini doğrula (O3).
6. ChatGPT 21 soru testini Enes'in oturumuyla tekrarla.

## 30 günlük plan
- **1. hafta:** llms dosyaları, süre çelişkileri, Person şeması.
- **2. hafta:** hizmet sayfası içerik gözden geçirmesi + tarih; teklif sayfası açılış cümleleri/fiyat.
- **3. hafta:** yer tutucu görsellerin gerçek fotoğrafla değişimi (gerçek foto bekliyor); FAQ şeması eksik yazılar.
- **4. hafta:** Wikidata özellikleri (P2671, P1454), Bing Webmaster doğrulaması, ChatGPT testi.

*Hiçbir canlı değişiklik yapılmadı. Disk için yalnız yerel `~/.wp-env` ve Docker.raw silindi (kullanıcı onayıyla).*

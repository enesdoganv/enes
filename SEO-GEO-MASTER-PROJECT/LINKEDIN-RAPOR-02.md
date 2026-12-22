# LINKEDIN-RAPOR-02 (20 Aralık 2026)

Rapor 01'de tamamlananlar tekrar edilmedi. Ücretli işlem, mesaj, bağlantı isteği, paylaşım, silme ve web sitesi değişikliği yapılmadı. Ekran görüntüsü hâlâ alınamıyor; doğrulamalar sayfa verisiyle yapıldı.

## 1. Yeni doğrulananlar
- **İngilizce (ana) sürüm**: başlık ve "Hakkında" (1310 karakter, başı ve sonu tam) LinkedIn'den geri okundu.
- **Fransızca sürüm**: başlık ("Photographe événementiel à Paris | Congrès, conférences, salons professionnels et événements d'entreprise | Portraits corporate | Enes Dogan Photography") ve "Hakkında" (1389 karakter, tam) geri okundu. LinkedIn başlıktaki düz tırnağı eğik tırnağa (d’entreprise) çevirmiş, sorun değil.
- **Türkçe iletişim bilgisi**: EN "I work in English, French and Turkish..." ve FR "Je travaille en français, en anglais et en turc." cümleleri iki sürümde de kayıtlı.
- **Şirket sayfası (yönetici verisi)**: web sitesi https://www.enesdoganphotography.com, buton "Web sitesini ziyaret edin" aynı adrese gidiyor; konum Paris, Île-de-France, FR (sokak adresi yok); 12 uzmanlık kayıtlı; diller fr_FR, en_US, tr_TR; e-posta hello@... açıklamada geçiyor; kuruluş yılı boş.
- **Öne Çıkanlar bağlantıları** (curl, Türkçe tarayıcı başlığıyla da denendi): 5'i de 200, yönlendirme yok, sayfa dili en-GB. Önizleme görselleri (og:image):
  1. corporate-events: Omega marka etkinliği fotoğrafı, uygun.
  2. VIP evening: kırmızı stantlı etkinlik portresi, uygun.
  3. personal-branding: sporcu portresi, kurumsal portre için biraz uzak. Kabul edilebilir.
  4. How to brief: Paris sergi salonu, uygun.
  5. Contact: Eyfel Kulesi'nde çift fotoğrafı, kurumsal marka ile uyumsuz. Öneri: sitede iletişim sayfasının paylaşım görselini kurumsal bir kareyle değiştirmek (site değişikliği, onayını bekler).

## 2. Çözülen teknik sorunlar
- Hizmetler formu bulundu: `https://www.linkedin.com/in/enes-dogan-2a1ab9141/opportunities/services/edit/` adresi "Edit services" penceresini açıyor (hizmet listesi, 500 karakterlik açıklama, çalışma yeri, fiyat). Eskiden bunun penceresi boş geliyordu.

## 3. Hâlâ teknik engel (senin tamamlaman gerekiyor)
- **Hizmetler**: Formdaki "+ Add Services" bağlantısı `linkedin.com/in/services/page/enes-dogan-2a1ab9141/edit/` adresine gidiyor ve LinkedIn "Bizim tarafımızda bir hata oluştu" veriyor. Hizmet seçme ekranı açılmadığı için hiçbir hizmet eklenmedi. Bu LinkedIn tarafında kalıyor; üstelik hizmet seçici bu otomasyonda görünmüyor.
  Senin yapacağın: Profilinde mavi "Add section" (Bölüm ekle) düğmesine bas → "Recommended" (Önerilen) sekmesinde "Add services" (Hizmet ekle) → "Services provided" altında şunları ara ve seç: Event Photography, Conference Photography, Corporate Photography, Trade Show Photography, Corporate Portraits, Professional Headshots, Commercial Photography. LinkedIn'de olmayanı atla. Açıklama (500 karakter içinde): "Corporate event photography in Paris and Île-de-France: conferences, congresses, trade shows, brand events. Corporate portraits and company reportage. First edited selection within 24 hours. English, French and Turkish." Fiyat: "Contact for pricing". Çalışma yeri: Paris. Sonra "Publish".
- **Öne Çıkanlar (Featured)**: "Add section" penceresi yine boş açılıyor, bölüm eklenemedi.
  Senin yapacağın: "Add section" → "Recommended" → "Add featured" → "Add a link" ve sırayla şu 5 adresi yapıştır (başlık/açıklama):
  1. https://www.enesdoganphotography.com/en/businesses/corporate-events/ — "Corporate Event Photography in Paris" / "Conferences, congresses, trade shows and brand events. First edited selection within 24 hours."
  2. https://www.enesdoganphotography.com/en/vip-evening-luxury-watch-brand-paris-boutique/ — "VIP Evening for a Luxury Watch Brand, Paris" / "How a private brand evening was photographed."
  3. https://www.enesdoganphotography.com/en/businesses/personal-branding/ — "Corporate Portraits & Personal Branding" / "Professional headshots and portraits for teams and executives."
  4. https://www.enesdoganphotography.com/en/how-to-brief-event-photographer-checklist/ — "How to Brief an Event Photographer" / "A practical checklist before your next event in Paris."
  5. https://www.enesdoganphotography.com/en/contact/ — "Request a Quote" / "Tell me about your event in Paris."
- **Beceriler**: `/details/skills/` sayfası boş geliyor ama `/details/education/` da boş geliyor (IBU kayıtlı), yani liste bu otomasyonda render olmuyor. Profil HTML'inde 9 becerinin adı da bulunmadı. Beceriler KAYITLI MI DOĞRULANAMADI. Senin yapacağın: Profilindeki "Skills" bölümüne bak; yoksa "Add section" → "Add skills" ile ekle.
- **Ziyaretçi görünümü (şirket)**: LinkedIn giriş yapmadan sayfayı vermiyor (hata 999) ve yönetici olarak açınca yönetici paneline yönleniyor. Ziyaretçi görünümü doğrulanamadı; yalnızca kayıtlı veri okundu. Sen çıkış yapmadan, gizli pencerede `linkedin.com/company/enesdoganphotography` aç ve bak.

## 4. Marka tutarlılığı (kişisel profil ↔ şirket)
- Ad: "Enes Dogan Photography" iki yerde aynı.
- Konumlandırma: ikisi de "kurumsal ve etkinlik fotoğrafçısı, Paris" (başlık, slogan, açıklama uyumlu).
- 24 saat ifadesi: ikisinde de "ilk düzenlenmiş seçki 24 saat, tam galeri kapsama göre", sabit süre yazılmadı.
- Işık/ekip/video: ikisinde de "ayarlanabilir / videographer ile çalışırım" biçiminde.
- Tek fark: şirket açıklamasında alt satırda çift, evlilik teklifi, aile, hamilelik de sayılıyor; kişisel profilde yok. Bilerek bırakıldı.
- Küçük not: şirket konumunun etiketi LinkedIn'de "Genel Merkez" (Headquarters) görünüyor; değiştirilmedi.
- Profil fotoğrafı, logo ve banner'a dokunulmadı (kararın gereği).
- RENISO: kişisel profilde "You haven't posted yet" yazıyor; RENISO gönderisini kendin kaldırmış olabilirsin (ben silmedim). Deneyim kaydı duruyor (Gérant, Reniso Paris, Ara 2022 - Eyl 2026).

## 5. Türkçe sürümün kaldırılması: son kontrol
- Türkçe başlık ve "Hakkında" hâlâ duruyor. Hesap arayüz dilin Türkçe olduğu için Türkçe sürümü kaldırmak EN/FR'yi etkilemez, ama kaldırınca Türkçe arayüzle girenlere ana dil (İngilizce) gösterilir. Başka kayıt buna bağlı değil. Silinmedi; "kaldır" dersen yaparım.

## 6. Yeni SEO adayları
`ARASTIRMA_ADAYLARI_2026-12-20.md` dosyasına kaydedildi: Congress & Trade Show Photography in Paris, Corporate Headshots in Paris. Yeni sayfa açılmadı.

## 7. İçerik planı düzeltmesi (1. hafta)
Rapor 01'de 1. haftadaki EN ve FR gönderi birbirinin çevirisiydi. Düzeltildi:
- EN (Salı): "How to brief an event photographer: the 5 things your photographer needs from you" (brief listesi, kontrol listesi odaklı).
- FR (Perşembe): "Ce que je repère en arrivant sur un événement d'entreprise : les 3 premières minutes sur place" (sahada ne yapılır, kişisel gözlem, brief yazısına gönderme yok).
Diğer haftalar rapor 01'deki gibi kalıyor (8 gönderi: 5 EN, 3 FR; yayınlanan yok).

## 8. Senin tamamlaman gereken zorunlu işler
1. Hizmetler: yukarıdaki düğme sırasıyla ekle.
2. Öne Çıkanlar: 5 bağlantıyı ekle.
3. Becerileri profilde kontrol et, eksikse ekle.
4. Şirket sayfasını gizli pencerede ziyaretçi gözüyle kontrol et.
5. Fotoğrafçılığa başlangıç tarihi ve kuruluş yılı (deneyim kaydı için).
6. Lightroom / Photoshop bilgisi.
7. Türkçe sürüm kalsın mı kalksın mı.
8. İstersen sitede iletişim sayfasının paylaşım görselini değiştirme onayı.

## 9. Sonraki işlem (onayına bağlı)
Profil düzenlemeleri senin 1-3. maddeleri bitirmenle tamamlanacak. L05 müşteri araştırmasına ondan sonra geçeceğim.

---

# EK (20 Aralık 2026, son kararlar sonrası)

## A. Yeni yapılanlar
- **Türkçe profil sürümü kaldırıldı.** Önce İngilizce (başlık + 1310 karakter Hakkında) ve Fransızca (başlık + 1389 karakter Hakkında) tam okundu. Türkçe metin yedeği: `LINKEDIN-TR-YEDEK-2026-12-20.md`. Silme sonrası profil dilleri: English (ana) ve Français; sayfa yenilenip tekrar okundu, EN/FR metinleri yerinde. Arayüz dili (Türkçe) değiştirilmedi. "Türkçe iletişim" cümlesi iki dilde de duruyor.
- **Şirket sayfası üye gözüyle kontrol edildi** (LinkedIn "Üye olarak görüntüle", `?viewAsMember=true`):
  - Ad, slogan (EN), sektör Fotoğrafçılık, konum "Paris, Île-de-France", Genel Merkez etiketi (kalıyor), tür Serbest Çalışan, 0-1 çalışan: DOĞRULANDI.
  - 12 uzmanlık, web sitesi (https://www.enesdoganphotography.com): DOĞRULANDI.
  - Logo: 498x498 görsel yüklenmiş, ama ne olduğunu ekran görüntüsü olmadan görmedim: görsel DOĞRULANAMADI.
  - Banner: sayfada kapak görseli tespit edilmedi (kapak yok ya da yüklenmedi): DOĞRULANAMADI.
  - Açıklama: Türkçe arayüzle bakınca FRANSIZCA açıklama gösteriliyor (varsayılan dil Türkçe ve Türkçe metin yok). İngilizce arayüzle EN görünmesi beklenir ama ben bunu görmedim: DOĞRULANAMADI. Sen gizli pencerede ya da İngilizce hesapla bakınca netleşir.
  - İletişim: web sitesi ve açıklamada hello@ adresi var; ayrı telefon/e-posta alanı yok: DOĞRULANDI. "Mesaj gönderin" ve "Takip Et" düğmeleri görünüyor.
  - Genel profesyonel görünüm: metin ve alanlar tutarlı; görsel kalite (logo/banner) doğrulanamadı.
- **Mesajlar:** sen sildin; ben dokunmadım.
- **L05 müşteri araştırması** ayrı raporda: `LINKEDIN-L05-RAPOR-2026-12-20.md`.
- **Fırsat kayıtları:** `IYILESTIRME_FIRSATLARI_2026-12-20.md` (iletişim sayfası paylaşım görseli stratejisi dahil).

## B. Öne Çıkanlar: yalnızca ana sayfa bağlantısı (karar 10)
- **Eklenemedi.** "Add section" ve "Featured" menüleri bu otomasyonda boş açılıyor. Hizmetler bölümü kararına göre iptal edildi ve tekrar gündeme getirilmeyecek.
- Bağlantı kontrolü (curl): `https://www.enesdoganphotography.com/` 200. Tarayıcı dili Türkçe olursa `/tr/` sayfasına, İngilizce olursa `/en/` sayfasına yönleniyor; dil başlığı olmayan LinkedIn robotu Fransızca ana sayfayı alıyor.
- Önizleme görseli UYGUN DEĞİL kurumsal konumlandırmaya: çift fotoğrafı (`couple-cafe-mains-jointes-paris-1600x900-c1.webp`), başlık "Photographe de couple et de famille à Paris | Enes Dogan". LinkedIn'de başlık ve açıklamayı sen düzenleyebilirsin ama görseli değiştiremezsin; bu yüzden kurumsal vurgu için alternatif olarak `/en/businesses/corporate-events/` (Omega etkinliği görseli) var. Karar senin: bu işi bilinçli olarak ana sayfa bağlantısıyla bırakıyorsan sorun yok. Kayıt: `IYILESTIRME_FIRSATLARI_2026-12-20.md` madde 2.
- **Senin yapacağın (tek buton sırası):** Profilinde mavi **"Add section"** → **"Recommended"** → **"Add featured"** → **"Add a link"** → adres: `https://www.enesdoganphotography.com/` → Başlık: `Enes Dogan Photography | Paris Photographer` → Açıklama: `Corporate events, conferences, trade shows, professional portraits and private photography in Paris. Discover my portfolio and get in touch.` → **Save**.

## C. Hâlâ doğrulanamayanlar
- 9 becerinin kayıtlı olması (beceri sayfası bu otomasyonda boş geliyor; eğitim sayfası da boş geliyor). Senin profilinde "Skills" bölümüne bakman gerek.
- Şirket logosu ve banner görünümü (ekran görüntüsü yok).
- Şirket açıklamasının İngilizce arayüzde İngilizce görünmesi.

## D. Senin zorunlu işlerin (güncel)
1. Öne Çıkanlar: tek bağlantıyı elle ekle (madde B).
2. Becerileri profilde kontrol et.
3. Fotoğrafçılığa başlangıç tarihi ve kuruluş yılı (deneyim kaydı).
4. Lightroom/Photoshop bilgisi.
5. L05 taslaklarını göndermek istersen kendi adresinden gönder (ben göndermem).
(Hizmetler bölümü bekleyen görev olarak sayılmaz.)

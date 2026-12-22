# REV14 — GSC fırsatları: ayrı öneri dosyası (21 Aralık 2026)

Durum: SADECE ÖNERİ. Hiçbiri canlıya uygulanmadı. Enes onayı olmadan uygulanmaz.

## Veri durumu (dürüst not)
- Kullanılan sayısal veri: `seo-audit/02-google-search-console-analizi.md` (21 Kasım 2026; GSC verisi yalnız 10 Ağustos'tan beri). 21 Aralık'ta GSC arayüzünden yalnız şunlar okundu: Genel Bakış (197 web tıklaması / grafik aralığı), Dizin 370 dizinli / 202 dizinsiz, Site haritaları, Önemli Web Verileri.
- 21 Aralık'ta sayfa/sorgu bazlı Performans raporu açılamadı (Chrome sekmesi donuyor, rapor adresi 404 verdi). Bu yüzden aşağıdaki rakamlar 21 Kasım verisidir, güncel değildir. Trafik/sıralama tahmini YAPILMAMIŞTIR.
- Tazeleme için: GSC > Performans > Sayfalar, son 3 ay, sorgu filtresi ile her satırı doğrula.

## 1. FR etkinlik fiyat rehberi (`/combien-coute-photographe-evenementiel-paris/` ve benzeri, yazı 2971)
- Veri (21 Kas): "tarif photographe événementiel" 11 gösterim, konum 12,9; "prix photographe événementiel" 16 gösterim, konum 16,9. Görünürlük var, tıklama potansiyeli düşük (2. sayfa).
- Arama niyeti: fiyat öğrenmek; "saatlik fiyat + 24 s teklif" cevabı ilk ekranda aranıyor.
- Öneri (başlık): başlıkta tarif/prix + "Paris" + başlangıç fiyatı (150 €/saat) birlikte; mevcut başlık 4 haftalık ölçüm penceresi dolmadan değiştirilmemeli.
- Öneri (içerik): ilk paragrafta saatlik fiyat, yarım gün/tam gün örneği, "teslim: ilk seçki 24 s" (REV14'te 24 s politikası düzeltildi).
- İç bağlantı: etkinlik hizmet sayfasından (93) ve VIP vaka sayfasından (2975) rehbere; rehberden `/contact/#entreprise` (yeni).

## 2. FR kurumsal etkinlik hizmet sayfası (93) düşük görünürlük
- Veri: ilk 100 sayfa içinde görünmüyor (21 Kas); hedef sorgular "photographe événementiel paris" gibi rekabetçi.
- Öneri: başlık/H1 sorgu uyumu kontrolü; hizmet sayfasına rehber + vaka çalışması bağlantı bloğu; sayfada gerçek çekim sayısı/marka türleri (uydurma müşteri adı yok).

## 3. EN kurumsal etkinlik sayfası (1935) daha güçlü başlangıç
- Veri: "event photographer paris" tekil tıklama görüldü (21 Kas).
- Öneri: EN rehberi (2972) ile karşılıklı iç bağlantı; sayfa başlığında "event photographer Paris" ifadesini koruma; FR sayfasına bu sayfanın yapısını taşıma (aynı bölüm sırası).

## 4. FR aile fotoğrafçılığı fiyat rehberi (`/combien-coute-seance-photo-famille-paris/`)
- Veri: 555 gösterim, 2 tık, konum 20,0; ilgili sorgu kümesi ~270 gösterim, konum 13–25.
- Başlık 8 Kasım'da değişti; ölçüm penceresi (~6 Aralık'ta) doldu: önce yeni 28 gün verisi ile karşılaştır.
- Kanibalizasyon şüphesi: `/prestations/famille/` ile aynı sorgular. Sorgu filtresiyle doğrulanmadı (BİLİNMİYOR).
- Öneri: fiyat tablosu ve "kaç kişi / kaç foto / teslim" bilgisini ilk ekrana; hizmet sayfasından rehbere net bağlantı; ikisinin başlıklarını ayırmak.

## 5. TR "Paris fotoğraf çekimi" sorguları
- Veri: "paris fotoğraf çekimi" 30 gösterim, 1 tık, konum 12,6; `/tr/` tek başına tıklamanın %35'i.
- Öneri: `/tr/cekimler/paris-fotograf-cekimi/` sayfasında başlık-H1-ilk paragraf uyumu; ana sayfadan bu sayfaya belirgin bağlantı; Türkçe SSS (fiyat, süre, teslim).

## 6. Backlinklerin çoğu ana sayfaya gidiyor
- Gözlem (Ahrefs/GSC, master kayıt): dış bağlantılar ana sayfada yoğun.
- Öneri: bağlantı kazanım hedeflerinde (profil/dizin) hizmet sayfalarına derin bağlantı iste; ana sayfadan hizmet sayfalarına iç bağlantı gücünü dağıtan "öne çıkan hizmetler" bloğu. Sahte/satın alınmış link yok.

## Ek: bu turda doğrulanan teknik zemin
- Google sitemap_index.xml dosyasını 21 Ara 2026'da başarıyla okudu (Başarılı, 348 sayfa keşfedildi). Önceki erişim sorunu Google engeli değil; host WAF'ı python-requests gibi genel istemcilere 403 veriyor.
- GSC Önemli Web Verileri: mobil ve masaüstü "Veri yok" (yeterli gerçek kullanıcı verisi yok).

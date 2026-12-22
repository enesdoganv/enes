# 03. GA4 ticari performans

Özellik `a404263999p549430341`, hesap `enesdgn1995@gmail.com`. Dönem: 1 Ağu – 20 Kas 2026 (GA4'te de eski veri yok). Kaynak: GA4 arayüzü, Trafik edinme ve Açılış sayfası raporları.

## 1. Genel

819 oturum · 422 etkin kullanıcı · 466 etkileşimli oturum (%56,9) · ortalama etkileşim 53 sn · **önemli etkinlik 42** (oturum başına %2,69) · gelir €0 (KANITLI: GA4'te e-ticaret geliri yok; Stripe ödemeleri GA4'e düşmüyor olabilir, BİLİNMİYOR).

## 2. Kanal

| Kanal | Oturum | Pay | Etkileşim oranı | Ort. süre | Önemli etkinlik | Etkinlik oranı |
|---|---|---|---|---|---|---|
| Direct | 332 | %40,5 | %45,8 | 38 sn | 19 | %2,11 |
| Organic Search | 307 | %37,5 | %67,1 | 1 dk 02 | 7 | %1,30 |
| **AI Assistant** | 120 | %14,7 | %71,7 | 1 dk 18 | **11** | **%7,50** |
| Unassigned | 21 | %2,6 | %0 | 1 dk 02 | 5 | %9,52 |
| Organic Social | 15 | %1,8 | %40 | 6 sn | 0 | 0 |
| Organic Shopping | 14 | %1,7 | %64,3 | 56 sn | 0 | 0 |
| Referral / Paid Search | 7 / 1 | | | | 0 / 0 | |

- KANITLI: AI Assistant oturumların %14,7'si ama önemli etkinliklerin %26'sı; etkinlik oranı organik aramanın ~5,8 katı.
- Sınır: mutlak sayılar küçük (11 vs 7 etkinlik). Yönü OLASI, istatistiksel olarak güçlü değil.
- Direct %40: büyük kısmı Enes'in kendi trafiği (önceki notlarda 1512×982 Mac ~%26, iç trafik filtresi yok) ve istemci teslimat galerileri olabilir. OLASI.

## 3. Açılış sayfaları

| Sayfa | Oturum | Etkinlik oranı | Not |
|---|---|---|---|
| `/tr` | 193 (%23,6) | %1,55 | en çok oturum, 3 önemli etkinlik |
| `/en` | 102 | %3,92 | 4 etkinlik |
| `/contact` | 91 | %1,10 | **ort. etkileşim 2 sn**, 89 yeni kullanıcı |
| (not set) | 51 | 0 | ölçüm boşluğu |
| `/` | 51 | 0 | FR ana sayfa: 0 önemli etkinlik |
| `/en/sessions/couple` | 12 | %16,7 | |
| `/prestations/famille`, `/en/sessions/family` | 12 + 12 | %8,3 / %16,7 | |
| `/en/contact` | 3 | %66,7 (5 dk 08) | |
| `/tr/produit/rezervasyon-paris-evlilik-teklifi` | 2 | %50 | |

- KANITLI: FR ana sayfa 51 oturum, 0 önemli etkinlik.
- OLASI: `/contact` 91 oturum, 2 sn etkileşim = bot veya önyükleme trafiği; bu oturumlardaki önemli etkinlikler (8) iş değeri taşımıyor olabilir. Önceki notta `/contact`'ta 10000px bot gözlemi var.
- KANITLI: ~90 oturum `/livraison/...` (müşteri teslimat galerileri: melissa-deshields 16, rajkos-proposal 14, temehau-doom 12, cracksontrack vb.) pazarlama verisinde. Bunlar müşteri ziyaretleri; kanal ve açılış raporlarını kirletiyor.

## 4. Ölçüm doğruluğu

- Önemli etkinlik 42 ve %2,69 oranı **güvenilir değil**: önceki notlara göre `form_submit` 16 Eyl'e kadar çift sayılıyordu, sonra eksik; gerçek talep sinyali WordPress tarafındaki `enesdogan_enquiry`. Bu denetimde GA4'te etkinlik adı kırılımı okunamadı (rapor kimliği ana sayfaya düştü), BİLİNMİYOR.
- Telefon, e-posta, WhatsApp tıklama etkinliklerinin takip edilip edilmediği doğrulanmadı (BİLİNMİYOR).
- Consent Mode / Complianz: kurulum doğrulanmadı. Reddeden kullanıcılar modellenmiş veya hiç görünmeyebilir; "etkinlik yok = talep yok" denemez.

## 5. İş sonucu

GA4 gelir göstermiyor. Önceki notlara göre ~12 gerçek müşteri talebi/31 kayıt (11 Eki), 4 Kas'ta ChatGPT kaynaklı 100 € kapora (sipariş #3375). Tıkla → görüşme → ödeme zinciri GA4'te bütün olarak ölçülemiyor.

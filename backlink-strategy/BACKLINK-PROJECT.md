# Backlink Projesi — Enes Dogan Photography

Bu klasör, enesdoganphotography.com için backlink (dış bağlantı) çalışmasının
tek merkezi. Araştırma, fırsat listeleri, iletişim kayıtları ve alınan kararlar
burada tutulur.

**Durum:** Kurulum aşaması. Henüz hiçbir backlink çalışması yapılmadı.
**Oluşturulma:** 2026-08-16

---

## Klasörler ne işe yarıyor

| Klasör | İçine ne konur |
|---|---|
| `research/` | Rakip analizi, mevcut backlink profili, sektör araştırması |
| `opportunities/` | Bağlantı alınabilecek somut siteler listesi, öncelik sırasıyla |
| `outreach/` | Kime, ne zaman, ne yazıldı; gelen cevaplar |
| `reports/` | Aylık durum raporları, kazanılan/kaybedilen bağlantılar |
| `decisions/` | "Şunu yapmayalım çünkü…" gibi kararlar ve gerekçeleri |

Kararları `decisions/` içine yazmanın sebebi: birkaç ay sonra "bunu neden
böyle yapmıştık?" sorusuna cevap verebilmek.

---

## Temel kurallar

1. **Canlı siteye onaysız dokunulmaz.** Bu klasördeki hiçbir şey otomatik
   olarak siteye uygulanmaz. Her değişiklik ayrıca onaylanır.
2. **Sahte/satın alınmış bağlantı yok.** Gerekçesi aşağıda.
3. **Uydurma içerik yok.** Yorum, referans, "X yıllık deneyim" gibi
   doğrulanmamış hiçbir ifade kullanılmaz. Site gerçek bir işletmeye ait ve
   gerçek müşterileri yanıltmak söz konusu olamaz.

---

## Bu site hakkında bilinmesi gerekenler

Backlink stratejisini doğrudan etkileyen gerçekler:

- **Alan adı çok yeni.** `enesdoganphotography.com` 5 Ağustos 2026'da
  kaydedildi, yani şu an yaklaşık **11 günlük**. Bu, stratejinin en belirleyici
  faktörü (aşağıya bakın).
- **Dört dilli site:** Fransızca (varsayılan), İngilizce, Türkçe, İspanyolca.
  Her dilin kendi URL yapısı var. Bağlantı alırken hangi dile geleceği önemli.
- **Konum:** Paris 7. bölge, 39 Av. de la Bourdonnais.
- **Hizmetler (7):** evlilik teklifi, çift, hamilelik, düğün, aile, elopement,
  Pack Parisien.
- **Google İşletme Profili:** doğrulanmış ve aktif.
- **Bing Places:** doğrulandı (16 Ağustos 2026), Google profiliyle haftalık
  senkron kurulu.
- **Google Search Console:** bağlı, site haritası gönderilmiş durumda.

### Yeni alan adı neden bu kadar önemli

11 günlük bir alan adına kısa sürede çok sayıda bağlantı gelmesi, Google'ın
gözünde en tipik manipülasyon işaretidir. Yeni siteler zaten bir süre temkinli
değerlendirilir. Bu yüzden:

- Hızlı ve toplu bağlantı **almayacağız**.
- Bağlantı satın **almayacağız** (Google spam politikalarına aykırı, ceza riski
  gerçek ve yeni sitede etkisi daha sert olur).
- Önce doğal ve savunulabilir kaynaklara odaklanacağız: gerçek yerel rehberler,
  fotoğrafçı dizinleri, iş birliği yapılan mekânlar/markalar, basın.

Bu bir yavaşlatma değil; yeni bir sitede tek işe yarayan yol bu.

---

## WordPress kurulumu nerede

Önemli bir netleştirme: bu klasörün bulunduğu depoda **tam bir WordPress kopyası
yok**. Burada sadece temanın kaynak kodu duruyor
(`wp-content/themes/enesdogan/`, ~1.3 MB, 134 dosya).

Gerçek WordPress kurulumları sunucuda:

| Ortam | Yer | Not |
|---|---|---|
| **Canlı site** | PlanetHoster: `/home/qzmhkmhw/public_html` | Müşterilerin gördüğü site. Dokunulmaz. |
| **Staging (test) kopyası** | `/home/qzmhkmhw/public_html/staging` | 16 Ağustos 2026'da WP Staging Pro ile oluşturuluyor. Test için. |

Depodaki `.wp-env.json` dosyası eski Docker tabanlı yerel ortamdan kalma.
Proje kuralları gereği (bkz. `CLAUDE.md`) artık kullanılmıyor.

---

## Sıradaki adım

Bu projeyi WordPress kurulumuna bağlama seçenekleri araştırıldı ve onay
bekliyor. Karar verildiğinde gerekçesiyle `decisions/` içine yazılacak.

# DURUM — enesphoto-ref-max (22 Aralık 2026'da yeniden kuruldu)

Bu dosya, eski Mac formatlandığı için kaybolan "SEO yönetim" konuşmasının yerine yazıldı. Kaynakları: `SEO-GEO-MASTER-PROJECT/` içindeki `PROJECT_STATUS.md`, `DECISION_LOG.md`, `MASTER_STRATEGY.md`, `RISK_REGISTER.md`, `LINKEDIN-PART01-KAPANIS-2026-12-21.md`, `REV14-RAPOR-01.md`, `REV14_GSC_ONERILERI_2026-12-21.md`, `IYILESTIRME_FIRSATLARI_2026-12-20.md`, `ARASTIRMA_ADAYLARI_2026-12-20.md`. Yeni oturum önce bu dosyayı, sonra `CLAUDE.md`'yi ve `DECISION_LOG.md`'yi okumalı.

## Çalışma düzeni (kararlar)
- Site: enesdoganphotography.com (FR/EN/TR/ES, öncelik TR-FR-EN). Canlı sitede doğrudan çalışılır, staging yok. Her değişiklikten önce yedek alınır ve hangi yedek olduğu yazılır (`CLAUDE.md`).
- Yönetim: Claude + ChatGPT eş yetkili. Stratejik değerlendirme ağırlığı ChatGPT %55 / Claude %45. Bağlayıcı karar ve onay her zaman Enes'te. Önemli karar: Claude önerir, ChatGPT denetler, Enes onaylar, sonra uygulanır.
- Yetki sınırı: satın alma, ödeme, abonelik, hesap açma, üçüncü kişiye mesaj, backlink siparişi ve site değişikliği Enes'in açık onayı olmadan yapılmaz. Şifre sohbette verilmez, Enes girer.
- Backlink bütçesi: ilk ay 500 € (FR 250 / EN 175 / TR 75). Harcama onayı yine Enes'te.
- Etiketler: DOĞRULANDI / DOĞRULANMADI / HİPOTEZ / VERİ GEREKLİ. Doğrulanmayanı kesin yazma.

## Başlangıç durumu (14 Aralık)
GEO skoru 59,4/100. Marka otoritesi 20/100 (en zayıf halka). Teknik 87, şema 87. Wikidata Q141293948 var, Wikipedia ve YouTube yok. Müşterilerin büyük kısmı yapay zekâ önerilerinden geliyor.

## Şimdiye kadar yapılanlar
- **Backlink araştırması (14–16 Aralık):** WhitePress, backlink.com.tr, R10, Seratu, Backlink Ajans, Tanitimyazisi, Bazoom, Adsy tarandı. Satın almaya uygun aday sıfır. Pazaryerleri alan adını gizliyor, bağımsız DR/trafik ölçümü yok. WhitePress projesi 250389 açık, ödeme yok.
- **Rakip backlink ilk bakış:** `RAKIP_BACKLINK_2026-12-15.md`. Kendi sitemiz DR 0, 646 site/1.0K link, çoğu 11 Ağustos'ta başlayan otomatik spam. GSC'de manuel işlem ve güvenlik sorunu yok. Disavow yok.
- **Adaylar:** `ADAY_KAYITLARI_2026-12-16.md` ana kayıt. Öne çıkanlar: Amphi (ücretsiz profil sahiplenme), Pariste.net (editoryal ortaklık adayı, ilk temas onay ister), Paris je t'aime (550 € HT, FR bütçesini aşıyor), CityBzz, BookAfterwork.
- **LinkedIn PART 01 (20–21 Aralık):** kapatıldı. Başlangıç: 113 bağlantı, 114 takipçi, şirket sayfası 0 takipçi. 8 gönderilik plan hazır, yayınlanmadı.
- **REV14 site QA (21 Aralık, canlıda):** teslim sözü düzeltildi (kurumsal: ilk seçki 24 s; teklif: 10 iş günü), 15 görselin EN/TR/ES alt metinleri çevrildi, kurumsal CTA'lar `/contact/#entreprise` sekmesine bağlandı, Complianz penceresi sağ alta alındı, footer ve bio-links mobil taşması giderildi. 346 sitemap URL tarandı: hata yok. Yedekler sunucuda `~/backups/rev14-*` altında.

## Açık işler
1. **Enes'ten bekleyen kararlar:** puanlama modeli, TR/FR/EN paralel araştırma, €50 ilk test tavanı (hepsi DECISION_LOG'da "Enes onayı BEKLİYOR"). Paris je t'aime için bütçe aşımı kararı. Amphi profilini sahiplenme (hesap işlemi).
2. **LinkedIn PART 02** (yalnız Enes yeni talimat verirse): Öne Çıkanlar, deneyim ve kuruluş tarihi, beceri doğrulaması.
3. **Araştırma adayları (yeni sayfa AÇILMADI):** Congress & Trade Show Photography in Paris, Corporate Headshots in Paris. Önce GSC sorguları ve rakip bakışı. Sitede gerçek kongre/fuar fotoğrafı yok, ekler yer tutucu (`_enesdogan_placeholder=1`), bu kurumsal teklifte güven sorunu.
4. **REV14 GSC önerileri** (uygulanmadı, onay bekler): FR etkinlik fiyat rehberi, FR kurumsal etkinlik sayfası (93), FR aile fiyat rehberi (kanibalizasyon şüphesi), TR "Paris fotoğraf çekimi" sayfası, derin backlink hedefleri. Rakamlar 21 Kasım verisidir, güncel GSC Performans raporuyla tazelenmeli.
5. **Karar bekleyenler:** iletişim sayfası og:image ve kurumsal iletişim stratejisi; ana sayfa paylaşım ön izlemesi (ana sayfa ve genel iletişim görselleri bilerek değiştirilmedi).
6. **Ticari fırsat:** 2027 Paris fuar takvimi (Pharmapack, Packaging Week, Wine Paris, All4Customer, VivaTech) için tek "fuar ve kongre fotoğrafçısı" teklif sayfası. Kaynak: `LINKEDIN-L05-RAPOR-2026-12-20.md`.
7. **Bilinen küçük riskler:** 360x800 telefonda ilk açılışta çerez penceresi CTA'yı kısmen örtüyor. WhatsApp düğmesi renk karşıtlığı 1,98:1 (bilinçli). Host WAF'ı python-requests gibi istemcilere 403 veriyor, Google engellenmiyor.

## Yeni ortamda dikkat
- Eski Mac formatlandı ve eski SSH anahtarı kayboldu. Yeni Mac'te yeni anahtar kuruldu, SSH çalışıyor (22 Aralık'ta doğrulandı). IP ile değil `node66-eu.n0c.com` ile bağlan (port 5022); `known_hosts`'ta yalnız bu ad kayıtlı. Şifre ve anahtarı Enes kendi ekler.
- Bulutta (claude.ai/code) shell dış sitelere genelde erişemez. SSH ve WP-CLI akışı Mac'te Claude Code ile ya da SSH erişimi olan bir ortamda çalışır.
- `.seo-system/` (334 MB ham tarama verisi) ve `.claude/settings.local.json` depoda yok. Yalnız HDD'deki `Yedek/2026-12-21/enesphoto-ref-max/` içinde.
- Eski yönetim konuşmasının kendisi (yerel Claude Code oturumu) geri getirilemez. Bu dosya ve `SEO-GEO-MASTER-PROJECT/` onun yerini tutar.

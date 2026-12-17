# KAPA Bilişim web sitesi — Kılavuz

Bu kılavuz iki şeyi anlatır: **siteyi ve admin panelini nasıl kullanacağınızı**, ve **sistemin arka planda neler yaptığını, nasıl yaptığını** (SEO, içerik otomasyonu, dönüşüm ölçümü, güvenlik). Teknik ayrıntılar ve kararların geçmişi `docs\` klasöründeki numaralı MD dosyalarındadır; bu kılavuz onların özetidir.

Son güncelleme: 17.12.2026

---

## İçindekiler

1. [Proje bir bakışta](#1-proje-bir-bakışta)
2. [Klasör yapısı](#2-klasör-yapısı)
3. [Kurulum ve güncellemeler](#3-kurulum-ve-güncellemeler)
4. [Sitenin sayfaları](#4-sitenin-sayfaları)
5. [Admin paneli](#5-admin-paneli)
6. [SEO: sistem neler yapıyor?](#6-seo-sistem-neler-yapıyor)
7. [Anahtar kelime stratejisi](#7-anahtar-kelime-stratejisi)
8. [Blog ve içerik planı](#8-blog-ve-içerik-planı)
9. [Aylık otomatik görev](#9-aylık-otomatik-görev)
10. [Dönüşüm ölçümü](#10-dönüşüm-ölçümü)
11. [Entegrasyonlar](#11-entegrasyonlar)
12. [Güvenlik ve yedekleme](#12-güvenlik-ve-yedekleme)
13. [Sık yapılan işler](#13-sık-yapılan-işler)
14. [Sorun giderme](#14-sorun-giderme)
15. [Onay bekleyenler](#15-onay-bekleyenler)

---

## 1. Proje bir bakışta

| | |
|---|---|
| **İşletme** | KAPA Bilişim — web tasarım, SEO, PHP yazılım, hata düzeltme, teknik destek (Maltepe, İstanbul) |
| **Teknoloji** | Core PHP 8.1+ (framework yok), MySQL/MariaDB (`utf8mb4_general_ci`), Apache + `.htaccess` |
| **Diller** | Türkçe (varsayılan) ve İngilizce (`/en/...`) |
| **Yerel adres** | `http://localhost/claude/kapabilisim/websitesi/` · Admin: `.../websitesi/admin` |
| **Hedef** | Google'da bulunmak (SEO), ziyaretçiyi teklif / telefon / WhatsApp talebine dönüştürmek |

---

## 2. Klasör yapısı

```
kapabilisim\
├── KILAVUZ.md            ← bu dosya
├── CLAUDE.md             Claude için proje kuralları
├── docs\                 Proje bilgisi (MD) ve veriler
│   ├── 00-proje-bilgi-formu.md   Ham bilgi formu (değiştirilmez)
│   ├── 01-marka.md               Kimlik, ses tonu, kullanılmayacak ifadeler
│   ├── 02-urunler-hizmetler.md   Planlar, fiyatlar, kapsamlar
│   ├── 03-hedef-kitle.md         Müşteri profilleri, çekinceler
│   ├── 04-rakipler.md            Google ilk sayfa analizi
│   ├── 05-web-sitesi.md          Sayfa yapısı, kod yapısı, kurulum
│   ├── 06-seo.md                 Kelime → sayfa eşlemesi, öncelikler
│   ├── 07-takip-kodlari.md       GA4, GTM, Pixel, Search Console
│   ├── 08-reklamlar.md           (sonraki aşama)
│   ├── 09-gunluk.md              Yapılan her işin kaydı (en yeni en üstte)
│   ├── 10-icerik-plani.md        Blog takvimi ve kuralları
│   └── veri\                     Keyword Planner verileri (CSV)
└── websitesi\            Sitenin kodu
    ├── index.php                 Tüm istekler buradan geçer
    ├── app\                      Çekirdek, servisler, controller'lar, adresler (routes.php)
    ├── templates\                Sayfa şablonları (*.tr.php / *.en.php), admin şablonları
    ├── lang\                     Arayüz metinleri (tr.php, en.php)
    ├── assets\                   CSS, JS, yüklenen görseller (uploads\)
    ├── database\                 schema.sql, seed.sql, migrations\ (otomatik güncellemeler)
    ├── config\                   config.php (git'e girmez), config.example.php
    └── storage\                  app.key (şifreleme anahtarı), logs\ — dışarıya kapalı
```

---

## 3. Kurulum ve güncellemeler

### İlk kurulum (WAMP)

1. WAMP > Apache > Apache modules > **rewrite_module** açık olsun.
2. phpMyAdmin'de `kapabilisim` veritabanını **utf8mb4_general_ci** ile oluşturun.
3. `websitesi\config\config.example.php` → aynı klasöre `config.php` olarak kopyalayın (WAMP varsayılanı: kullanıcı `root`, şifre boş).
4. `http://localhost/claude/kapabilisim/websitesi/install.php` adresini açın, admin e-posta ve şifrenizi (en az 10 karakter) belirleyin.
5. Kurulum bitince `storage\installed.lock` oluşur ve `install.php` bir daha çalışmaz; dosya depoda kalabilir (başka bilgisayarda kurulum için gerekli).

### Güncellemeler nasıl uygulanıyor? (migration)

Veritabanında yapı veya veri değişikliği gerektiğinde `websitesi\database\migrations\` klasörüne numaralı bir dosya eklenir (`001_...`, `002_...`). **Siz bir şey yapmazsınız:** Site açıldığında bekleyen güncellemeler otomatik uygulanır; sonucu admin paneline ilk girişinizde üstte bir mesaj olarak görürsünüz. Uygulanmış güncellemeler `schema_migrations` tablosunda tutulur, hiçbiri iki kez çalışmaz.

| Dosya | Ne yapar |
|---|---|
| 001 | Veritabanı ve tabloları `utf8mb4_general_ci`'ye çevirir |
| 002 | Referans açıklaması, "ana sayfada göster", blog kapak görseli alanları |
| 003 | SSS'leri dile göre ayırır (TR ve EN ayrı kayıt) |
| 004 | Elle `assets\img\references` klasörüne konmuş görselleri yeni klasöre kopyalar |
| 005 | Hizmet sayfalarının SSS'lerini ekler |
| 006 | İlk 4 blog taslağı |
| 007 | Mesajlara kaynak sayfa bilgisi (dönüşüm ölçümü) |
| 008 | 4 blog taslağı daha |
| 009+ | Aylık otomatik görevin eklediği blog taslakları |

Güncelleme dosyaları sizin admin'de yaptığınız değişikliklerin üzerine yazmaz (ör. aynı adresli blog yazısı varsa eklemez, sayfada SSS varsa yenilerini eklemez).

---

## 4. Sitenin sayfaları

| Sayfa | Türkçe | İngilizce |
|---|---|---|
| Ana sayfa | `/` | `/en` |
| Web tasarım (plan karşılaştırma) | `/web-tasarim` | `/en/web-design` |
| Kişisel site | `/web-tasarim/kisisel-web-sitesi` | — |
| Kurumsal site | `/web-tasarim/kurumsal-web-sitesi` | — |
| E-ticaret sitesi | `/web-tasarim/e-ticaret-sitesi` | `/en/ecommerce-website` |
| Fiyatlar | `/fiyatlar` | `/en/pricing` |
| SEO | `/seo` | `/en/seo-services` |
| Özel yazılım | `/ozel-yazilim` | `/en/custom-software` |
| Hata düzeltme | `/web-sitesi-hata-duzeltme` | — |
| Teknik destek | `/teknik-destek` | `/en/website-maintenance` |
| Anadolu Yakası | `/anadolu-yakasi-web-tasarim` | — |
| Hakkımızda | `/hakkimizda` | `/en/about` |
| Referanslar | `/referanslar` | `/en/references` |
| Blog | `/blog`, `/blog/{adres}` | `/en/blog`, `/en/blog/{adres}` |
| İletişim | `/iletisim` | `/en/contact` |
| KVKK / Gizlilik / Çerez | `/kvkk-aydinlatma-metni`, `/gizlilik-politikasi`, `/cerez-politikasi` | `/en/privacy-policy`, `/en/cookie-policy` |
| Teknik | `/sitemap.xml`, `/robots.txt` | |

**Fiyatlar** sayfalara elle yazılmaz; hepsi admin'deki plan fiyatlarından gelir. Bir fiyatı değiştirdiğinizde ana sayfa, plan sayfaları, fiyat tablosu ve İngilizce sayfalar birlikte güncellenir. İngilizce sayfalarda yanına € ve $ karşılığı eklenir (bkz. 11. bölüm, döviz).

**Tema:** Üst menüdeki yuvarlak düğme Sistem → Açık → Koyu arasında geçiş yapar. Seçim tarayıcıda hatırlanır; site ve admin paneli aynı seçimi kullanır.

---

## 5. Admin paneli

Adres: `.../websitesi/admin`. Aynı bilgisayardan 15 dakikada 5 hatalı şifre denemesinden sonra giriş geçici olarak kilitlenir.

| Bölüm | Ne işe yarar |
|---|---|
| **Pano** | Okunmamış mesajlar, döviz kuru, **mesaj getiren sayfalar** (son 90 gün), hangi entegrasyonların girildiği |
| **Mesajlar** | İletişim formundan gelen talepler. Her mesajda ziyaretçinin siteye girdiği sayfa, formdan önce okuduğu sayfa ve geldiği site görünür |
| **Planlar ve fiyatlar** | 7 plan (Kişisel, Kurumsal, E-ticaret, Temel Bakım, Tam Destek, SEO aylık/yıllık): fiyat, "…'den başlayan", özellik listesi, notlar, TR/EN |
| **Referanslar** | Ekran görüntüsü yükleme, sektör, yapılan iş, açıklama, "ana sayfada göster", sıra |
| **Blog** | Yazı ekleme/düzenleme, kapak görseli, taslak/yayında, ileri tarihli yayın, önizleme |
| **Sık sorulan sorular** | Sayfa ve dil bazında sorular; Türkçe sorudan tek tıkla DeepL ile İngilizce kopya |
| **SEO başlıkları** | Her sayfanın Google'da görünen başlığı ve açıklaması (TR/EN), karakter sayacıyla |
| **Logo ve görseller** | Logo, koyu zemin logosu, favicon, paylaşım görseli, Hakkımızda ve Anadolu Yakası fotoğrafları |
| **Ayarlar ve entegrasyonlar** | İletişim bilgileri, ticari unvan ve açık adres (yasal metinler için), GA4, GTM, Search Console, Meta Pixel, DeepL, TCMB EVDS, manuel kur, çerez bandı |

**"Kaydet + boş EN alanlarını DeepL ile çevir"** düğmesi (referans ve blog formlarında): Türkçe dolu, İngilizcesi boş alanları DeepL ile çevirir. Dolu İngilizce alanlara dokunmaz. Çeviriyi mutlaka okuyun.

**Görsel yükleme:** JPG, PNG veya WebP, en fazla 5 MB. Görsel otomatik küçültülür (en fazla 1600 px genişlik), WebP'ye çevrilir ve içindeki konum/EXIF bilgisi silinir (PHP'de **gd** eklentisi açıksa).

---

## 6. SEO: sistem neler yapıyor?

### Her sayfada otomatik

| Ne | Neden |
|---|---|
| **Başlık (title) ve açıklama (meta description)** | Google'da görünen metin. Varsayılanlar kodda, isterseniz admin > SEO başlıkları'ndan değiştirilir |
| **Canonical etiketi** | Aynı içeriğin farklı adreslerde tekrar sayılmasını önler |
| **hreflang (tr ↔ en)** | Google'ın Türk ziyaretçiye Türkçe, yabancıya İngilizce sayfayı göstermesi |
| **Open Graph / paylaşım görseli** | WhatsApp, LinkedIn, Facebook'ta link önizlemesi |
| **Yapılandırılmış veri (JSON-LD)** | Google'a sayfanın ne olduğunu makine diliyle anlatır |
| **sitemap.xml** | Tüm sayfalar ve yayındaki blog yazıları, dil karşılıklarıyla birlikte, otomatik |
| **robots.txt** | Admin paneli ve kurulum sayfasını tarama dışı bırakır, site haritasının yerini gösterir |
| **noindex** | Taslak önizlemeleri ve hata sayfaları Google'a kapalı |
| **Hız ve mobil** | Az sayıda CSS/JS dosyası, WebP görseller, referans ve blog görsellerinde tembel yükleme, mobil uyumlu tasarım |

### Kullanılan yapılandırılmış veri türleri

- **ProfessionalService** (işletme bilgileri: ad, adres, telefon, hizmet bölgesi) — ana sayfa
- **BreadcrumbList** (sayfa yolu) — alt sayfalar
- **FAQPage** (sık sorulan sorular) — SSS olan sayfalar
- **Service** — SEO, Özel Yazılım, Hata Düzeltme, Teknik Destek
- **BlogPosting** — blog yazıları

### Kelime → sayfa eşlemesi

Her önemli arama tek bir sayfaya atanmıştır; böylece sitenin kendi sayfaları aynı aramada birbiriyle yarışmaz. Tam liste: `docs\06-seo.md`. Özet:

- **Satın alma niyetli aramalar** ("web tasarım fiyatları", "e ticaret sitesi", "seo ajansı") → **hizmet sayfaları**
- **Bilgi arayan aramalar** ("nedir", "nasıl", "gerekenler", "hata", "… mi … mi") → **blog**
- **Bölgesel aramalar** ("maltepe web tasarım", "kadıköy web tasarım") → **Anadolu Yakası sayfası**

### Yazım kuralları (tüm içerikte)

- Google'da sıralama **garantisi verilmez**.
- "Hacklenme / hacklendi" ve "We speak English" ifadeleri kullanılmaz.
- Fiyatlar KDV dahildir ve sitede yazılıdır.
- Rakip firmalar kötülenmez.

---

## 7. Anahtar kelime stratejisi

### Veri nereden geliyor?

1. **Google Ads Keyword Planner** (hesap: KAPA Bilişim): hizmetler, bölgeler ve rakip siteler tohum olarak verildi. Yaklaşık 1.900 kelime çıktı → `docs\veri\*.csv` (kelime, aylık arama aralığı, 3 aylık/yıllık değişim, rekabet, teklif aralığı).
2. **Google ilk sayfa analizi:** Önemli aramalarda kimlerin, hangi tür sayfalarla çıktığı → `docs\04-rakipler.md`.
3. **Search Console** (bağlandığında): Sitenin gerçekte hangi aramalarda, kaçıncı sırada göründüğü. Tahmini hacimden daha değerli olduğu için bağlandıktan sonra ana kaynak bu olur.

### Nasıl önceliklendiriliyor?

Her konu için puan: **İş değeri (1–5) × 2 + Arama hacmi (1–5) + Rekabet (1–3) + Hizmet sayfasını destekliyor mu (0–2)**. İş değeri iki kat ağırlıklı, çünkü amaç ziyaretçi değil talep. Ayrıntı: `docs\10-icerik-plani.md`.

### Ne sıklıkla yenileniyor?

| Sıklık | İş | Kim yapıyor |
|---|---|---|
| Her ay | Sonraki ayın blog konuları ve taslakları | Otomatik görev (9. bölüm) |
| Her ay (Search Console bağlıysa) | 2. sayfadaki yazıları güncelleme, gösterimi olmayanları yeniden yazma önerileri | Otomatik görev |
| 3 ayda bir (mart, haziran, eylül, aralık) | Keyword Planner verisinin yenilenmesi | Otomatik görev (Chrome açıksa) |

---

## 8. Blog ve içerik planı

### Takvim

`docs\10-icerik-plani.md` blogun tek takvimidir: her yazının yayın tarihi, ana kelimesi, arama hacmi, rekabeti, niyeti, bağlandığı hizmet sayfası, dönüşüm hedefi, öncelik puanı ve durumu. Dosyayı elle düzenleyebilirsiniz; otomatik görev sizin değişikliklerinize uyar.

### Yayın kuralları

- **Sıklık:** Haftada 1 yazı, **salı 10:00**. Düzenli tempo, arada bir toplu yayından iyidir.
- **Sıra:** Öncelik puanına göre (teklif getirme ihtimali yüksek olanlar önce).
- **Mevsim:** E-ticaret yazıları kasım indirimleri ve yılbaşından 6–8 hafta önce yayında olmalı.

### Bir yazıyı yayına alma (adım adım)

1. Admin > **Blog** > yazıyı açın.
2. Sağ üstteki **"Önizle ↗"** ile yazıyı sitede görün (sarı bant = yalnızca siz görüyorsunuz, Google'a kapalı).
3. Metni okuyun, gerekirse düzeltin. Yasal/teknik bilgilerin güncel olduğundan emin olun.
4. **Kapak görseli** yükleyin (1600×900 önerilir; paylaşımlarda da kullanılır).
5. **Durum: Yayında**, **Yayın tarihi:** takvimdeki tarih → Kaydet.
6. Yazı o gün saat geldiğinde kendiliğinden yayına girer, site haritasına eklenir.

İsterseniz "Kaydet + boş EN alanlarını DeepL ile çevir" ile İngilizce sürüm oluşturun; İngilizce başlığı olan yazılar `/en/blog`'da da yayınlanır.

### Yazı içinde site linki

Site içi linkler `href="{{url:/seo}}"` biçiminde yazılır. Sistem bunu sayfa gösterilirken sitenin gerçek adresine çevirir; böylece link hangi adreste çalışırsa çalışsın doğru olur.

---

## 9. Aylık otomatik görev

| | |
|---|---|
| **Adı** | KAPA blog içerik planı (aylık) |
| **Ne zaman** | **Her ayın 20'si, saat 09:37** (İstanbul). Sonraki çalışma: 20 Aralık 2026 |
| **Nerede** | Sizin bilgisayarınızda; o saatte bilgisayar açık ve Claude masaüstü uygulaması çalışıyor olmalı |
| **Erişim** | Yalnızca `C:\wamp64\www\claude\kapabilisim` klasörü |
| **Onay** | Onay beklemeden çalışır; yazıları **taslak** ekler, hiçbir şeyi yayınlamaz |
| **Bildirim** | Bitince telefonunuza kısa rapor (Claude mobil uygulamasında bildirim açıksa) |

### Her çalışmada yaptıkları

1. `docs\` dosyalarını (içerik planı, SEO eşlemesi, marka, hizmetler, günlük) ve kelime verisini okur.
2. Mevcut yazıları kontrol eder; aynı konuyu tekrar yazmaz.
3. Takvimden **sonraki ayın** "Planlandı" durumundaki yazılarını seçer. Takvimde 8 haftadan az yazı kaldıysa aday havuzundan ve kelime verisinden yeni konular seçer, puanlar, takvime ekler.
4. **En fazla 4 yazı** yazar (700–1.200 kelime), yasal/teknik bilgileri web'den doğrular, yazım kurallarına uyar.
5. Yazıları yeni bir migration dosyası olarak ekler (`009_blog_drafts_2027_01.php` gibi). Siteyi bir sonraki açışınızda yazılar admin > Blog'da **Taslak** olarak görünür.
6. **3 ayda bir** (mart, haziran, eylül, aralık): Chrome açıksa Keyword Planner'dan güncel hacim/rekabet verisini çekip `docs\veri\` altına kaydeder; Chrome yoksa veya giriş isterse bu adımı atlar.
7. Search Console / Analytics erişimi varsa yazı bazında sıra, tıklama ve dönüşümleri değerlendirir, güncelleme önerir.
8. `10-icerik-plani.md` ve `09-gunluk.md` dosyalarını günceller.
9. Size rapor gönderir: hazırlanan taslaklar, önerilen yayın tarihleri, sizden beklenenler, atlanan adımlar.

### Yapmadıkları

Yazı yayınlamaz, mevcut kod dosyalarını değiştirmez, veritabanına doğrudan bağlanmaz, dosya silmez, şifre girmez, reklam hesabında değişiklik yapmaz.

### Yönetmek

Görevi Claude masaüstü uygulamasındaki zamanlanmış görevler bölümünden duraklatabilir, saatini değiştirebilir veya silebilirsiniz; ya da Claude'a "aylık blog görevini duraklat / saatini değiştir" demeniz yeterli. Görevin sayfasında proje klasörünün yanında uyarı işareti varsa klasöre izin vermeniz gerekir.

---

## 10. Dönüşüm ölçümü

Amaç "kaç kişi geldi" değil, **"hangi sayfa teklif getirdi"**.

### Admin panelinde (her zaman çalışır)

İletişim formu gönderildiğinde mesajla birlikte şunlar kaydedilir:

| Bilgi | Örnek |
|---|---|
| Siteye giriş sayfası | `/seo` |
| Formdan önce okunan son sayfa | `/blog/e-ticaret-sitesi-kurmak-icin-gerekenler` |
| Geldiği site | `www.google.com` (doğrudan gelişte boş) |

**Pano > "Mesaj getiren sayfalar"** son 90 günü sayfa bazında toplar. Hangi yazının işe yaradığını en net burada görürsünüz. Bu bilgiler yalnızca sayfa adresi ve alan adıdır; tarayıcı sekmesi kapanınca silinir, sadece form gönderilirse kaydedilir (KVKK ve çerez metinlerinde yazılı).

### Google Analytics 4 (GA4 kimliği girilir ve ziyaretçi çerezleri kabul ederse)

| Olay | Ne zaman |
|---|---|
| `generate_lead` | İletişim formu başarıyla gönderildi |
| `click_phone` | Telefon linkine tıklandı |
| `click_whatsapp` | WhatsApp linkine tıklandı |
| `click_email` | E-posta linkine tıklandı |

Her olayda `content_source` = formdan/tıklamadan önceki sayfa. GA4'te bu dört olayı **Yönetici > Etkinlikler > "Önemli etkinlik olarak işaretle"** ile işaretleyin. GTM kullanıyorsanız olaylar `dataLayer`'a aynı adlarla gider. Meta Pixel tanımlıysa form gönderimi `Lead` olarak gider.

---

## 11. Entegrasyonlar

Hepsi **admin > Ayarlar ve entegrasyonlar**'dan girilir. Anahtarlar veritabanında şifreli saklanır, panelde maskeli görünür; hiçbir dosyaya veya git'e yazılmaz.

| Entegrasyon | Girilecek | Ne yapar |
|---|---|---|
| **Google Analytics 4** | `G-XXXXXXX` | Ziyaret ve dönüşüm ölçümü |
| **Google Tag Manager** | `GTM-XXXX` | Etiketleri tek yerden yönetme |
| **Search Console** | Doğrulama meta etiketi (etiketin tamamını yapıştırabilirsiniz) | Site sahipliği doğrulama |
| **Meta Pixel** | Pixel ID (yalnızca rakam) | Facebook/Instagram reklam ölçümü |
| **DeepL** | API anahtarı (`:fx` ile biten = Free) | İngilizce çeviri düğmeleri. Panelde kullanılan/kalan karakter görünür; veri bir önceki güne aittir |
| **TCMB EVDS** | API anahtarı | İngilizce sayfalarda € ve $ karşılığı |
| **Manuel kur** | USD ve EUR değeri | EVDS yoksa veya yanıt vermezse kullanılır |

**Döviz sırası:** EVDS anahtarı varsa TCMB kuru (başarılıysa günde 1 kez, başarısızsa 6 saatte bir yeniden dener) → son başarılı kur → manuel kur → hiçbiri yoksa yalnızca TL.

**Çerez onayı:** Takip kodları (GA4, GTM, Pixel) ziyaretçi "Kabul et" demeden **yüklenmez**. Admin olarak giriş yaptığınızda kendi ziyaretleriniz takip edilmez.

---

## 12. Güvenlik ve yedekleme

### Sistemde olanlar

- Tüm formlarda sahte gönderime karşı koruma (CSRF)
- Admin girişinde deneme sınırı (15 dakikada 5 hata → kilit)
- Şifreler `password_hash` ile saklanır
- API anahtarları AES-256 ile şifreli saklanır
- İletişim formunda bot tuzağı ve aynı IP'den saatte en fazla 5 mesaj
- `app`, `config`, `database`, `storage`, `templates` klasörleri ve `.sql`, `.md`, `.log`, `.key` dosyaları tarayıcıdan erişime kapalı
- Yüklenen görsel klasöründe kod çalıştırılamaz; dosya türü uzantıdan değil içerikten kontrol edilir

### Mutlaka yedekleyin

| Dosya | Neden |
|---|---|
| **`websitesi\storage\app.key`** | API anahtarlarını çözen şifreleme anahtarı. **Kaybolursa** panele girdiğiniz DeepL, EVDS gibi anahtarlar okunamaz, yeniden girmeniz gerekir. Git'e girmez, ayrı ve güvenli bir yerde saklayın |
| `websitesi\config\config.php` | Veritabanı bağlantı bilgileri. Git'e girmez |
| Veritabanı | phpMyAdmin > `kapabilisim` > Dışa aktar |
| `websitesi\assets\uploads\` | Yüklenen logo, referans ve blog görselleri. Git'e girmez |

**Neden git'e girmiyorlar?** `storage\` içinde yalnızca `.htaccess` ve `logs\.gitkeep` depoya girer; `app.key` gizli anahtar, `installed.lock` o bilgisayardaki kurulumun işareti, loglar da o bilgisayara ait kayıtlardır. Bu bilinçli bir ayardır (`websitesi\.gitignore`). Başka bilgisayara taşırken `app.key`, `installed.lock`, `config.php`, `assets\uploads\` ve veritabanı yedeğini USB veya şifreli bir bulut klasörüyle elle taşıyın; boş kurulum yapacaksanız yalnızca `install.php`'yi çalıştırmanız yeterlidir.

### Git'e girmeyenler (`websitesi\.gitignore`)

`config/config.php`, `storage/` içeriği (`app.key`, loglar, kurulum kilidi), `assets/uploads/` içeriği. GitHub deposu iş bilgileri (fiyatlar, reklam hesabı numarası, kelime verisi) içerdiği için **gizli (private)** kalmalı.

---

## 13. Sık yapılan işler

| İş | Nereden |
|---|---|
| Fiyat değiştirmek | Admin > Planlar ve fiyatlar > plan > fiyat → Kaydet (tüm sayfalarda güncellenir) |
| Referans eklemek | Admin > Referanslar > + Yeni referans > görsel (1600×1000 önerilir), adres, sektör → Kaydet |
| Referansı ana sayfadan kaldırmak | Referans > "Ana sayfada göster" işaretini kaldır |
| Blog yazısı yayınlamak | 8. bölüm |
| SSS eklemek | Admin > Sık sorulan sorular > sayfanın yanındaki "+ ekle" |
| İngilizce SSS oluşturmak | Türkçe sorunun yanındaki "EN kopyası" → açılan kaydı kontrol edip "Sitede göster" |
| Sayfa başlığını değiştirmek | Admin > SEO başlıkları (başlık ≤ 60, açıklama 150–160 karakter) |
| Logo yüklemek | Admin > Logo ve görseller |
| Telefon / adres değiştirmek | Admin > Ayarlar |
| Çerez bandını kapatmak/açmak | Admin > Ayarlar (takip kodu yoksa band zaten görünmez) |

### Geliştirici için: yeni sayfa eklemek

1. `app\routes.php` → TR ve EN adres
2. `app\core\Seo.php` → `PAGES` ve `NAMES` listesine anahtar
3. `app\controllers\SiteController.php` → `SIMPLE` listesine başlık/açıklama ve kısa metot
4. `templates\pages\<anahtar>.tr.php` (ve gerekiyorsa `.en.php`)

Menü, footer, site haritası, hreflang ve admin SEO başlıkları otomatik güncellenir. Veritabanı değişikliği gerekiyorsa yeni numaralı migration dosyası ekleyin.

---

## 14. Sorun giderme

| Belirti | Çözüm |
|---|---|
| Tüm sayfalar 404, ana sayfa çalışıyor | WAMP'ta `rewrite_module` kapalı |
| "Veritabanı güncellemesi yapılamadı" mesajı | Mesajdaki dosya adını ve `storage\logs\app.log` son satırlarını kontrol edin |
| Türkçe karakterler bozuk | Veritabanı/tablolar `utf8mb4_general_ci` mi? (001 güncellemesi çevirir) |
| Görsel yüklenmiyor | 5 MB'tan büyük olabilir; PHP `upload_max_filesize` ayarı; `assets\uploads` klasörü yazılabilir mi |
| Görseller küçültülmüyor / WebP olmuyor | PHP **gd** eklentisi kapalı (WAMP > PHP > PHP extensions > gd) |
| İngilizce sayfalarda € / $ yok | EVDS anahtarı veya manuel kur girilmemiş |
| DeepL çevirmiyor | Ayarlar > DeepL "test et"; hata ayrıntısı `storage\logs\app.log` |
| Admin girişi kilitlendi | 15 dakika bekleyin |
| Site hep koyu/açık görünüyor | Üst menüdeki tema düğmesiyle seçin (tarayıcı ayarından bağımsız) |
| Otomatik görev çalışmadı | O saatte bilgisayar açık ve Claude masaüstü uygulaması çalışıyor muydu? Görevin sayfasında klasör izni verilmiş mi? |
| Git "LF / CRLF" uyarısı | Zararsız; bkz. aşağıdaki not |

**Satır sonu notu:** Kod dosyaları LF satır sonuyla yazılıyor. Windows'ta Git, `core.autocrlf` ayarı nedeniyle çalışma klasöründe CRLF'ye çevireceğini söyler; depoya her zaman LF olarak kaydedildiği için PHP, CSS, JS, `.htaccess` ve MD dosyalarında sorun çıkmaz. Uyarıyı kaldırmak ve her yerde LF kullanmak için depo kökündeki `.gitattributes` dosyasındaki satırı `* text=auto eol=lf` yapabilirsiniz.

---

## 15. Onay bekleyenler

`[ONAY BEKLİYOR]` işaretli içerikler sizin onayınız olmadan yayınlanmamalıdır.

- **Yasal metinler** (KVKK, gizlilik, çerez): taslak. Bir hukukçuya kontrol ettirin. Varsayımlar: iletişim mesajları en fazla 2 yıl saklanır, mali müşavire aktarım var, başvurular e-postayla. Ayarlar'da ticari unvan ve açık adres doldurulmalı.
- **Blog taslakları:** admin > Blog'daki "Taslak" yazılar (takvim: `docs\10-icerik-plani.md`).
- **Görseller:** koyu zemin logosu, Hakkımızda ve Anadolu Yakası fotoğrafları (isteğe bağlı).

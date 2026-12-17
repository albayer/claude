# 05 — Web Sitesi

> Durum: **Kısmen dolu.** Formun 5. bölümü bekleniyor.

## Teknik

- **Altyapı:** Core PHP 8.x + MySQL (PDO), özel admin paneli
- **Yerel ortam:** WAMP → `C:\wamp64\www\claude` → `http://localhost/claude/`
- **Alan adı:** Henüz alınmadı. Proje önce yerelde geliştirilecek.
- **Hosting:** Yok, şimdilik yerelde çalışılacak.
- **Mevcut site:** Yok, sıfırdan yapılacak. (Formdaki "mevcut siteyi yenileme" işareti yanlışlıkla konmuş.)
- **WAMP PHP sürümü:** 8.3.14 (kod 8.1+ uyumlu yazılacak)

## Sitenin ana hedefi

Müşteri adayı toplamak: iletişim formu, telefon ve WhatsApp. `[ONAY BEKLİYOR]`

## Sayfa yapısı (14.12.2026) `[ONAY BEKLİYOR]`

Ana kelimeler ve URL'ler: `06-seo.md`

```
/                                   Ana sayfa
/web-tasarim                        Web Tasarımı (3 planın karşılaştırması)
  /web-tasarim/kisisel-web-sitesi   Kişisel Site
  /web-tasarim/kurumsal-web-sitesi  Kurumsal Site
  /web-tasarim/e-ticaret-sitesi     E-ticaret Sitesi
/seo                                SEO (yerel SEO bölümü dahil)
/ozel-yazilim                       PHP Programlama / Özel Yazılım
/web-sitesi-hata-duzeltme           Hata Düzeltme
/teknik-destek                      Teknik Destek (Temel Bakım + Tam Destek)
/fiyatlar                           Tüm fiyatların karşılaştırması
/anadolu-yakasi-web-tasarim         Yerel sayfa
/referanslar                        Referanslar
/hakkimizda                         Hakkımızda
/blog                               Blog
/iletisim                           İletişim
/kvkk, /gizlilik-politikasi         Yasal sayfalar
/en/...                             İngilizce: kelimelere göre yazılmış ayrı sayfalar (bkz. 06-seo.md)
```

## Admin paneli — ilk sürüm kapsamı `[ONAY BEKLİYOR]`

- Güvenli giriş
- Sayfa / hizmet / referans / blog yönetimi (TR + EN)
- Her içerik için SEO alanları (title, description, slug)
- Hizmet ve plan fiyatlarının panelden düzenlenmesi (fiyatlar değişecek)
- Plan karşılaştırma tablosunun panelden düzenlenmesi
- İletişim formundan gelen mesajlar
- Genel ayarlar (iletişim bilgileri, sosyal medya)

## Admin paneli — entegrasyonlar (karar: 14.12.2026)

Tüm anahtarlar ve kimlikler **yalnızca admin panelinden** girilir, veritabanında saklanır, panelde maskeli gösterilir. MD dosyalarına, koda veya git'e yazılmaz. Alan boşsa ilgili özellik sessizce devre dışı kalır, site hata vermez.

| Entegrasyon | Panelde girilecek | Ne işe yarar |
|---|---|---|
| **DeepL API** | API anahtarı (Free veya Pro; anahtar `:fx` ile bitiyorsa Free sunucusu kullanılır) | İçeriklerin "İngilizceye çevir" butonuyla çevrilmesi. Panelde aylık kullanılan / kalan karakter gösterilir, altında şu not yer alır: *"Kullanılan karakter sayısı bir önceki güne aittir. DeepL anlık veri yayınlamamaktadır."* Çeviri taslak olarak gelir, kullanıcı kontrol edip yayınlar. |
| **Google Analytics 4** | Ölçüm kimliği (G-XXXXXXX) | Ziyaretçi istatistikleri |
| **Google Search Console** | Doğrulama meta etiketi kodu | Site sahipliği doğrulama (sitemap gönderimi Search Console'dan yapılır) |
| **Meta Pixel** | Pixel ID | Facebook/Instagram reklam ölçümü |
| **Google Tag Manager** | Kapsayıcı kimliği (GTM-XXXX) | Etiketleri tek yerden yönetmek için |
| **TCMB EVDS** | API anahtarı + manuel kur alanları | Döviz karşılıkları (aşağıda) |

- Takip kodları (GA4, Pixel, GTM) **çerez izni** verilmeden çalışmaz (KVKK). Çerez bandı admin panelinden açılıp kapatılabilir.
- Her entegrasyonun yanında "Bağlantıyı test et" butonu olur (DeepL, EVDS).
- Bu yapı starter kit'in parçasıdır; müşteri sitelerinde de aynı alanlar bulunur.

## Döviz kuru modülü (karar: 14.12.2026)

**Amaç:** İngilizce sayfalarda TL fiyatların yanında EUR ve USD karşılığını göstermek.

**Veri kaynağı:** TCMB EVDS (evds3.tcmb.gov.tr). Kullanıcı EVDS hesabı açıp API anahtarı alacak.

**Çalışma mantığı (öncelik sırası):**
1. Admin panelinde EVDS API anahtarı **girilmişse** → kurlar EVDS'den çekilir.
2. Anahtar yoksa **veya** EVDS'den veri alınamazsa (hata, zaman aşımı) → son başarılı çekilen kur kullanılır (önbellek).
3. Önbellekte de kur yoksa → admin panelindeki **manuel kur** alanları kullanılır.
4. Hiçbiri yoksa → döviz karşılığı gösterilmez, yalnızca TL fiyat görünür (site asla hata vermez).

**Teknik ayrıntılar:**
- Seriler: TCMB döviz satış kurları (`TP.DK.USD.S.YTL`, `TP.DK.EUR.S.YTL`). Kesin seri kodları ve EVDS3 servis adresi/kimlik doğrulama şekli kodlama sırasında EVDS3 kullanım kılavuzundan doğrulanacak.
- Kurlar günde **bir kez** çekilir ve veritabanında saklanır (her sayfa açılışında TCMB'ye istek atılmaz).
- Hafta sonu / tatil günlerinde veri yayımlanmaz → son yayımlanan iş günü kuru kullanılır.
- Gösterim: yuvarlanmış tutar + "yaklaşık" ibaresi + kur tarihi (ör. "≈ €650 · TCMB kuru, 14.12.2026").
- **Güvenlik:** API anahtarı yalnızca admin panelinden girilir, veritabanında saklanır. MD dosyalarına, koda veya git'e yazılmaz. Panelde maskeli gösterilir (ör. `••••••3f2a`).

**Admin panelinde:**
- EVDS API anahtarı alanı + "Bağlantıyı test et" butonu
- Manuel USD ve EUR kur alanları
- Son çekilen kur, tarihi ve kaynağı (EVDS / manuel) bilgisi
- Kur gösterimini açma/kapama

## Kod yapısı (aşama 1 — 14.12.2026)

```
websitesi\
├── index.php              Ön denetleyici (tüm istekler buradan)
├── install.php            Tek seferlik kurulum (bitince kendini kilitler)
├── .htaccess              Temiz URL + iç klasörlere erişim engeli
├── config\config.example.php   → config.php olarak kopyalanır (git'e girmez)
├── app\
│   ├── bootstrap.php      Başlatma, oturum, güvenlik ayarları
│   ├── routes.php         Tüm adresler
│   ├── core\              App, Database (PDO), Router, Lang, Settings (şifreli anahtarlar),
│   │                      Csrf, Auth (kilitleme), View, Seo (meta, hreflang, JSON-LD), helpers
│   ├── services\          Fx (TCMB EVDS3), Deepl, Content (planlar, SSS, referanslar)
│   └── controllers\       SiteController, AdminController
├── templates\             layout, partials (header, footer, plan kartı, SSS, CTA, çerez),
│                          pages (*.tr.php / *.en.php), admin
├── lang\                  tr.php, en.php (arayüz metinleri)
├── assets\                css (site, admin), js (menü, çerez onayı, takip kodları), img
├── database\              schema.sql, seed.sql (başlangıç içerikleri)
└── storage\               app.key (şifreleme anahtarı), logs (erişime kapalı)
```

**Aşama 1'de hazır olanlar:** Ana sayfa, Web Tasarım (planlar), Fiyatlar, İletişim (form → admin mesajları) — TR + EN; sitemap.xml, robots.txt, 404.
**Admin paneli:** Giriş (5 hatalı denemede 15 dk kilit), pano, mesajlar, planlar ve fiyatlar, SEO başlıkları, ayarlar ve entegrasyonlar (GA4, GTM, Search Console, Meta Pixel, DeepL, EVDS, manuel kur, çerez bandı).
**Sonraki aşama:** Kişisel/Kurumsal/E-ticaret, SEO, Özel Yazılım, Hata Düzeltme, Teknik Destek, Anadolu Yakası, Referanslar, Hakkımızda, Blog sayfaları; EN sayfalar; admin'de SSS/referans/blog yönetimi ve DeepL ile çevir butonu.

**Aşama 1b (15.12.2026):**
- Veritabanı `utf8mb4_general_ci`. Güncellemeler `database/migrations/` içinde (001, 002…). Bekleyen bir güncelleme varsa sitenin ilk açılışında otomatik uygulanır, sonucu admin panelinde bir kez gösterilir. Yeni kurulumda `schema.sql` zaten son hâli içerir.
- Görsel yükleme (`app/services/Upload.php`): JPG/PNG/WebP, en fazla 5 MB. Tür dosya içeriğinden anlaşılır, görsel yeniden kodlanır (WebP'ye çevrilir, küçültülür, EXIF silinir). Dosyalar `assets/uploads/{references,posts,brand}/` klasörlerinde; bu klasörde PHP çalışmaz.
- Admin'e eklenenler: Referanslar (görsel, açıklama, ana sayfada göster), Blog (kapak görseli, TR/EN, taslak/yayın, ileri tarihli yayın), SSS (sayfa ve dil bazında; TR sorudan DeepL ile EN kopya), Logo ve görseller (logo, koyu zemin logosu, favicon, paylaşım görseli). Düzenleme formlarında "Kaydet + boş EN alanlarını DeepL ile çevir" butonu var.
- Yeni genel sayfalar: /referanslar, /blog, /blog/{adres} ve EN karşılıkları. Blog yazıları sitemap'e otomatik eklenir, BlogPosting yapılandırılmış verisi basılır.
- Tasarım: koyu lacivert hero, kırık beyaz yüzeyler (saf beyaz yalnızca form alanlarında), kart/buton/menü/referans hover efektleri, yapışkan üst menü.

**Aşama 2 (15.12.2026):**
- Tema: üst menüde (ve admin'de sol alt) Sistem → Açık → Koyu düğmesi. Seçim tarayıcıda saklanır (`localStorage: kapa_theme`); "Sistem"de cihaz/tarayıcı tercihi izlenir. Koyu temada üst menüde "koyu zemin logosu" kullanılır. Admin paneli de aynı tercihle koyu temayı destekler.
- Yeni sayfalar (TR): /web-tasarim/kisisel-web-sitesi, /web-tasarim/kurumsal-web-sitesi, /web-tasarim/e-ticaret-sitesi, /seo, /ozel-yazilim, /web-sitesi-hata-duzeltme, /teknik-destek, /anadolu-yakasi-web-tasarim, /hakkimizda, /kvkk-aydinlatma-metni, /gizlilik-politikasi, /cerez-politikasi.
- Yeni sayfalar (EN): /en/ecommerce-website, /en/seo-services, /en/custom-software, /en/website-maintenance, /en/about, /en/privacy-policy, /en/cookie-policy.
- Fiyatlar her sayfada veritabanındaki planlardan gelir (admin'de fiyat değişince hepsi güncellenir). Hizmet sayfalarında Service yapılandırılmış verisi var.
- Admin: SSS tüm hizmet sayfalarına bağlanabilir; SEO başlıkları tüm sayfalar için; Logo ve görseller'e Hakkımızda ve Anadolu Yakası fotoğrafları eklendi; Ayarlar'a ticari unvan ve açık adres (yasal metinlerde kullanılır).
- Çerez politikası sayfasında "çerez tercihimi değiştir" butonu var.

**Yeni sayfa eklerken:** `app/routes.php` + `Seo::PAGES` (app/core/Seo.php) + `templates/pages/<ad>.tr.php` ve `.en.php`. Menü, footer, sitemap ve hreflang otomatik güncellenir.

## Kurulum (WAMP)

1. WAMP menüsü > Apache > Apache modules > **rewrite_module** işaretli olsun.
2. phpMyAdmin'de veritabanı oluştur: `kapabilisim`, karşılaştırma `utf8mb4_general_ci`.
3. `websitesi\config\config.example.php` dosyasını aynı klasöre `config.php` adıyla kopyala. WAMP varsayılanı: kullanıcı `root`, şifre boş.
4. Tarayıcıda `http://localhost/claude/kapabilisim/websitesi/install.php` aç, admin e-posta ve şifresini belirle.
5. Kurulum bitince `install.php` kilitlenir (`storage/installed.lock`), silmek gerekmez.
6. Site: `http://localhost/claude/kapabilisim/websitesi/` — Admin: `.../websitesi/admin`
7. Admin > Ayarlar'dan DeepL ve EVDS anahtarlarını gir, "test et" butonlarıyla kontrol et.

**Canlıya alırken:** `config.php` içinde `base_url` gerçek adres, `debug` false; `storage` klasörü yazılabilir olmalı; PHP'de curl, pdo_mysql, mbstring, openssl eklentileri açık olmalı.

## Planlanan klasör yapısı

_Kodlama aşamasında kesinleşecek._

<?php
/**
 * Rotalar. $router index.php'de oluşturulur.
 * Yeni bir genel sayfa eklerken Seo::PAGES listesine de ekleyin.
 */
require App::root('app/controllers/SiteController.php');
require App::root('app/controllers/AdminController.php');
require App::root('app/controllers/AdminContentController.php');

// --- Genel sayfalar (TR) ---------------------------------------------------
$router->get('/',            [SiteController::class, 'home']);
$router->get('/web-tasarim', [SiteController::class, 'plans']);
$router->get('/fiyatlar',    [SiteController::class, 'pricing']);
$router->get('/web-tasarim/kisisel-web-sitesi', [SiteController::class, 'personal']);
$router->get('/web-tasarim/kurumsal-web-sitesi', [SiteController::class, 'business']);
$router->get('/web-tasarim/e-ticaret-sitesi',    [SiteController::class, 'ecommerce']);
$router->get('/seo',                       [SiteController::class, 'seo']);
$router->get('/ozel-yazilim',              [SiteController::class, 'software']);
$router->get('/web-sitesi-hata-duzeltme',  [SiteController::class, 'bugfix']);
$router->get('/teknik-destek',             [SiteController::class, 'support']);
$router->get('/anadolu-yakasi-web-tasarim', [SiteController::class, 'anadolu']);
$router->get('/hakkimizda',                [SiteController::class, 'about']);
$router->get('/kvkk-aydinlatma-metni',     [SiteController::class, 'kvkk']);
$router->get('/gizlilik-politikasi',       [SiteController::class, 'privacy']);
$router->get('/cerez-politikasi',          [SiteController::class, 'cookies']);
$router->get('/referanslar', [SiteController::class, 'references']);
$router->get('/blog',        [SiteController::class, 'blog']);
$router->get('/blog/{slug}', [SiteController::class, 'post']);
$router->get('/iletisim',    [SiteController::class, 'contact']);
$router->post('/iletisim',   [SiteController::class, 'contactSubmit']);

// --- Genel sayfalar (EN) ---------------------------------------------------
$router->get('/en',            [SiteController::class, 'home']);
$router->get('/en/web-design', [SiteController::class, 'plans']);
$router->get('/en/pricing',    [SiteController::class, 'pricing']);
$router->get('/en/ecommerce-website',   [SiteController::class, 'ecommerce']);
$router->get('/en/seo-services',        [SiteController::class, 'seo']);
$router->get('/en/custom-software',     [SiteController::class, 'software']);
$router->get('/en/website-maintenance', [SiteController::class, 'support']);
$router->get('/en/about',               [SiteController::class, 'about']);
$router->get('/en/privacy-policy',      [SiteController::class, 'privacy']);
$router->get('/en/cookie-policy',       [SiteController::class, 'cookies']);
$router->get('/en/references', [SiteController::class, 'references']);
$router->get('/en/blog',       [SiteController::class, 'blog']);
$router->get('/en/blog/{slug}', [SiteController::class, 'post']);
$router->get('/en/contact',    [SiteController::class, 'contact']);
$router->post('/en/contact',   [SiteController::class, 'contactSubmit']);

// --- SEO dosyaları ---------------------------------------------------------
$router->get('/sitemap.xml', [SiteController::class, 'sitemap']);
$router->get('/robots.txt',  [SiteController::class, 'robots']);

// --- Admin -----------------------------------------------------------------
$router->get('/admin',                     [AdminController::class, 'dashboard']);
$router->get('/admin/giris',               [AdminController::class, 'login']);
$router->post('/admin/giris',              [AdminController::class, 'loginSubmit']);
$router->post('/admin/cikis',              [AdminController::class, 'logout']);
$router->get('/admin/mesajlar',            [AdminController::class, 'messages']);
$router->get('/admin/mesajlar/{id}',       [AdminController::class, 'message']);
$router->get('/admin/planlar',             [AdminController::class, 'plans']);
$router->get('/admin/planlar/{id}',        [AdminController::class, 'planEdit']);
$router->post('/admin/planlar/{id}',       [AdminController::class, 'planSave']);
$router->get('/admin/seo',                 [AdminController::class, 'seo']);
$router->post('/admin/seo',                [AdminController::class, 'seoSave']);
$router->get('/admin/ayarlar',             [AdminController::class, 'settings']);
$router->post('/admin/ayarlar',            [AdminController::class, 'settingsSave']);
$router->post('/admin/ayarlar/deepl-test', [AdminController::class, 'deeplTest']);
$router->post('/admin/ayarlar/kur-guncelle', [AdminController::class, 'fxRefresh']);

// Admin — içerik yönetimi
$router->get('/admin/referanslar',              [AdminContentController::class, 'references']);
$router->get('/admin/referanslar/yeni',         [AdminContentController::class, 'referenceEdit']);
$router->get('/admin/referanslar/{id}',         [AdminContentController::class, 'referenceEdit']);
$router->post('/admin/referanslar/kaydet',      [AdminContentController::class, 'referenceSave']);
$router->post('/admin/referanslar/{id}/sil',    [AdminContentController::class, 'referenceDelete']);
$router->get('/admin/sss',                      [AdminContentController::class, 'faqs']);
$router->get('/admin/sss/yeni',                 [AdminContentController::class, 'faqEdit']);
$router->get('/admin/sss/{id}',                 [AdminContentController::class, 'faqEdit']);
$router->post('/admin/sss/kaydet',              [AdminContentController::class, 'faqSave']);
$router->post('/admin/sss/{id}/sil',            [AdminContentController::class, 'faqDelete']);
$router->post('/admin/sss/{id}/cevir',          [AdminContentController::class, 'faqTranslate']);
$router->get('/admin/blog',                     [AdminContentController::class, 'posts']);
$router->get('/admin/blog/yeni',                [AdminContentController::class, 'postEdit']);
$router->get('/admin/blog/{id}',                [AdminContentController::class, 'postEdit']);
$router->post('/admin/blog/kaydet',             [AdminContentController::class, 'postSave']);
$router->post('/admin/blog/{id}/sil',           [AdminContentController::class, 'postDelete']);
$router->get('/admin/gorunum',                  [AdminContentController::class, 'brand']);
$router->post('/admin/gorunum',                 [AdminContentController::class, 'brandSave']);

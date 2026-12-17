-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Anamakine: 127.0.0.1:3306
-- Üretim Zamanı: 17 Ara 2026, 14:35:15
-- Sunucu sürümü: 9.1.0
-- PHP Sürümü: 8.3.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Veritabanı: `kapabilisim`
--

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `faqs`
--

DROP TABLE IF EXISTS `faqs`;
CREATE TABLE IF NOT EXISTS `faqs` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `page_key` varchar(60) COLLATE utf8mb4_general_ci NOT NULL,
  `lang` char(2) COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'tr',
  `sort` int NOT NULL DEFAULT '0',
  `question` varchar(255) COLLATE utf8mb4_general_ci NOT NULL DEFAULT '',
  `answer` text COLLATE utf8mb4_general_ci,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  PRIMARY KEY (`id`),
  KEY `idx_page` (`page_key`,`lang`,`sort`)
) ENGINE=InnoDB AUTO_INCREMENT=51 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `faqs`
--

INSERT INTO `faqs` (`id`, `page_key`, `lang`, `sort`, `question`, `answer`, `is_active`) VALUES
(1, 'home', 'tr', 1, 'Google\'da 1. sırayı garanti ediyor musunuz?', 'Hayır. Google\'ın sıralama kararlarını hiçbir firma garanti edemez. Doğru yöntemlerle görünürlüğünüzü artırmayı ve ilerlemeyi aylık raporlarla göstermeyi taahhüt ederiz.', 1),
(2, 'home', 'tr', 2, 'Web sitem ne kadar sürede hazır olur?', 'Taslak tasarım yaklaşık 7 günde hazırlanır. Onayınızdan sonraki geliştirme süresi Kişisel Site\'de yaklaşık 5, Kurumsal Site\'de 10, E-ticaret Sitesi\'nde 20 gündür.', 1),
(3, 'home', 'tr', 3, 'Alan adı kimin adına kayıtlı olacak?', 'Alan adı sizin adınıza satın alınır. Siteniz ve alan adınız her zaman size aittir.', 1),
(4, 'home', 'tr', 4, 'İkinci yıldan itibaren ne olacak?', 'Yıllık 25.000 TL\'lik Temel Bakım ile alan adı, hosting ve bakım devam eder. Yenilemeleri biz yaparız. Paketi yenilemezseniz yenileme tarihinden önce sizi arayıp hatırlatırız.', 1),
(5, 'web', 'tr', 1, 'Hangi planı seçmeliyim?', 'Kendinizi veya işinizi tanıtmak için Kişisel Site, şirket olarak hizmetlerinizi anlatmak için Kurumsal Site, online satış için E-ticaret Sitesi uygundur. Emin değilseniz arayın, birlikte karar verelim.', 1),
(6, 'web', 'tr', 2, 'E-ticaret sitesi için aylık kira veya komisyon ödeyecek miyim?', 'Hayır. Site size aittir. Yalnızca kullandığınız sanal POS\'un kendi işlem komisyonu geçerlidir.', 1),
(7, 'web', 'tr', 3, 'Planımı sonradan yükseltebilir miyim?', 'Evet. Örneğin Kurumsal Site\'nize sonradan mağaza ekleyebiliriz. Aradaki fark üzerinden fiyatlandırılır.', 1),
(8, 'web', 'tr', 4, 'Ödemeyi nasıl yapabilirim?', 'Havale veya EFT ile ödeme yapabilirsiniz.', 1),
(9, 'pricing', 'tr', 1, 'Web tasarım fiyatları neden bu kadar farklı?', 'Piyasada birkaç bin liradan yüz bin liranın üzerine kadar teklif görebilirsiniz. Fark; hazır tema mı özel kod mu kullanıldığından, bakımın, hostingin ve SEO altyapısının dahil olup olmamasından gelir. Bizim fiyatlarımıza ilk yıl alan adı, hosting ve bakım dahildir.', 1),
(10, 'pricing', 'tr', 2, 'Fiyatlara KDV dahil mi?', 'Evet, tüm fiyatlarımız KDV dahildir.', 1),
(11, 'pricing', 'tr', 3, 'Ödemeyi nasıl yapabilirim?', 'Havale veya EFT ile.', 1),
(12, 'home', 'en', 1, 'How do we communicate?', 'By email. Send us your project details and we will reply with our questions and a written proposal.', 1),
(13, 'home', 'en', 2, 'Where are you based?', 'In Maltepe, on the Asian side of Istanbul. We work with companies across Turkey and abroad, mostly remotely.', 1),
(14, 'home', 'en', 3, 'How do we pay?', 'By bank transfer (EFT/wire). All prices include Turkish VAT (KDV).', 1),
(15, 'web', 'en', 1, 'Which plan is right for us?', 'Personal Website for individuals and freelancers, Business Website for companies presenting their services in Turkish and English, E-commerce Website for selling online.', 1),
(16, 'web', 'en', 2, 'Why does the price say \"from\"?', 'The number of pages and special modules affect the final price. You get a fixed quote after our first meeting.', 1),
(17, 'web', 'en', 3, 'What happens after the first year?', 'Basic Maintenance continues at 25,000 TRY per year, covering domain, hosting, updates and backups.', 1),
(18, 'pricing', 'en', 1, 'Are prices fixed?', 'Prices marked \"from\" depend on scope. You get a fixed written quote before any work starts.', 1),
(19, 'pricing', 'en', 2, 'Is VAT included?', 'Yes. All prices include Turkish VAT (KDV).', 1),
(20, 'pricing', 'en', 3, 'How do we pay?', 'By bank transfer (EFT/wire).', 1),
(21, 'personal', 'tr', 1, 'Sonradan sayfa ekleyebilir miyim?', 'Evet. Sayfa başına 2.000 – 5.000 TL ek ücretle eklenir. Çok sayfaya ihtiyacınız olursa Kurumsal Site daha uygun olabilir.', 1),
(22, 'personal', 'tr', 2, 'Blog yazılarımı kendim yazabilir miyim?', 'Evet. Yönetim panelinden istediğiniz kadar yazı ekleyebilirsiniz.', 1),
(23, 'personal', 'tr', 3, 'İkinci yıldan itibaren ne olacak?', 'Yıllık 25.000 TL\'lik Temel Bakım ile alan adı, hosting ve bakım devam eder. Yenilemezseniz yenileme tarihinden önce sizi arayıp hatırlatırız.', 1),
(24, 'business', 'tr', 1, 'Fiyat neden \"başlayan\" olarak belirtiliyor?', 'Sayfa sayısı ve özel modüller (rezervasyon, teklif formu gibi) fiyatı etkiler. Görüşmeden sonra net fiyat verilir.', 1),
(25, 'business', 'tr', 2, 'İngilizce içerikleri kim hazırlıyor?', 'İngilizce çeviriler, yönetim paneline bağlanan DeepL ile yapılır. Bunun için adınıza ücretsiz bir DeepL API hesabı açılır. Ücretsiz hesabın aylık 500.000 karakter çeviri sınırı vardır; bu sınır çoğu kurumsal site için yeterlidir. Çevirileri panelden kontrol edip düzeltebilirsiniz.', 1),
(26, 'business', 'tr', 3, 'Sonradan mağaza ekleyebilir miyim?', 'Evet. Kurumsal Site\'nize sonradan mağaza ekleyebiliriz. Aradaki fark üzerinden fiyatlandırılır.', 1),
(27, 'business', 'tr', 4, 'İkinci yıldan itibaren ne olacak?', 'Yıllık 25.000 TL\'lik Temel Bakım ile alan adı, hosting ve bakım devam eder. Yenilemezseniz yenileme tarihinden önce sizi arayıp hatırlatırız.', 1),
(28, 'ecommerce', 'tr', 1, 'Aylık kira veya komisyon ödeyecek miyim?', 'Hayır. Site size aittir. Yalnızca kullandığınız sanal POS\'un kendi işlem komisyonu geçerlidir.', 1),
(29, 'ecommerce', 'tr', 2, 'Fiyat neden \"başlayan\" olarak belirtiliyor?', 'Ürün sayısı, özel alanlar ve entegrasyonlar fiyatı etkiler. Görüşmeden sonra net fiyat verilir.', 1),
(30, 'ecommerce', 'tr', 3, 'Sanal POS\'u kim açıyor?', 'Hangi sağlayıcıyla çalışmak isterseniz hesabı siz açarsınız, entegrasyonu biz yaparız.', 1),
(31, 'ecommerce', 'en', 1, 'Will I pay a monthly fee or commission?', 'No. The store belongs to you. Only your payment provider\'s own transaction fee applies.', 1),
(32, 'ecommerce', 'en', 2, 'Why does the price say \"from\"?', 'The number of products, custom fields and integrations affect the price. You get a fixed quote after we talk.', 1),
(33, 'ecommerce', 'en', 3, 'Who opens the virtual POS account?', 'You open an account with the payment provider you choose (for example iyzico, PayTR or your bank). We do the integration.', 1),
(34, 'seo', 'tr', 1, 'SEO\'nun sonuçlarını ne zaman görürüm?', 'Teknik düzeltmelerin etkisi birkaç hafta içinde görülmeye başlayabilir. Kalıcı sıralama artışları sektörün rekabetine göre genellikle 3-6 ay sürer.', 1),
(35, 'seo', 'tr', 2, 'Sitemi başka bir firma yaptı, yine de çalışabilir misiniz?', 'Evet. Özel kodlanmış veya WordPress, mevcut sitenizi analiz eder, altyapısına uygun çalışırız.', 1),
(36, 'seo', 'tr', 3, 'Aylık ve yıllık paket arasındaki fark nedir?', 'İçerik aynıdır. Yıllık pakette toplam 20.000 TL avantaj sağlarsınız.', 1),
(37, 'seo', 'en', 1, 'When will I see results?', 'Technical fixes can show an effect within a few weeks. Lasting ranking improvements usually take 3–6 months, depending on competition.', 1),
(38, 'seo', 'en', 2, 'Another company built my website. Can you still work on it?', 'Yes. We work on custom-coded and WordPress sites and adapt to the existing setup.', 1),
(39, 'software', 'tr', 1, 'Kaynak kod bana mı ait olacak?', 'Evet. Kaynak kod size teslim edilir.', 1),
(40, 'software', 'tr', 2, 'Fiyat nasıl belirleniyor?', 'İhtiyaç analizinden sonra proje bazlı teklif verilir.', 1),
(41, 'software', 'en', 1, 'Will I own the source code?', 'Yes. The source code is delivered to you.', 1),
(42, 'software', 'en', 2, 'How is the price set?', 'Each project is quoted after a needs analysis.', 1),
(43, 'bugfix', 'tr', 1, 'WordPress sitelerde de çalışıyor musunuz?', 'Evet. Özel PHP ile yazılmış sitelerde de WordPress sitelerde de sorunu tespit edip gideririz.', 1),
(44, 'bugfix', 'tr', 2, 'Ne kadar sürede düzeltiyorsunuz?', 'Sorunun büyüklüğüne göre aynı gün veya birkaç gün içinde.', 1),
(45, 'support', 'tr', 1, 'Sitemi başka firma yaptı, destek alabilir miyim?', 'Evet. Özel PHP ve WordPress sitelere destek veriyoruz. Tam Destek bu durumda aylık 10.000 TL veya yıllık 100.000 TL\'dir.', 1),
(46, 'support', 'tr', 2, 'Paketi almazsam alan adım ne olacak?', 'Alan adı sizin adınızadır. Yenileme tarihinden önce sizi arayıp hatırlatırız, yenilemeyi siz yaparsınız.', 1),
(47, 'support', 'en', 1, 'Another company built my website. Can you maintain it?', 'Yes. We maintain custom PHP and WordPress sites. In that case Full Support is 10,000 TRY per month or 100,000 TRY per year.', 1),
(48, 'support', 'en', 2, 'What happens to my domain if I do not take a package?', 'The domain is registered in your name. We remind you before the renewal date and you renew it yourself.', 1),
(49, 'anadolu', 'tr', 1, 'Yüz yüze nerede görüşüyoruz?', 'Anadolu Yakası\'nda bir kahve eşliğinde buluşuyoruz. İsterseniz iş yerinize de geliriz.', 1),
(50, 'anadolu', 'tr', 2, 'Anadolu Yakası dışındaysam çalışabilir miyiz?', 'Evet. Türkiye geneli ve yurt dışına uzaktan, online toplantılarla hizmet veriyoruz.', 1);

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `fx_rates`
--

DROP TABLE IF EXISTS `fx_rates`;
CREATE TABLE IF NOT EXISTS `fx_rates` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `rate_date` date NOT NULL,
  `usd` decimal(12,4) NOT NULL,
  `eur` decimal(12,4) NOT NULL,
  `source` varchar(10) COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'evds',
  `fetched_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `rate_date` (`rate_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `login_attempts`
--

DROP TABLE IF EXISTS `login_attempts`;
CREATE TABLE IF NOT EXISTS `login_attempts` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `ip` varchar(45) COLLATE utf8mb4_general_ci NOT NULL,
  `attempted_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_ip_time` (`ip`,`attempted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `messages`
--

DROP TABLE IF EXISTS `messages`;
CREATE TABLE IF NOT EXISTS `messages` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `lang` char(2) COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'tr',
  `name` varchar(120) COLLATE utf8mb4_general_ci NOT NULL,
  `company` varchar(160) COLLATE utf8mb4_general_ci NOT NULL DEFAULT '',
  `email` varchar(190) COLLATE utf8mb4_general_ci NOT NULL DEFAULT '',
  `phone` varchar(40) COLLATE utf8mb4_general_ci NOT NULL DEFAULT '',
  `service` varchar(80) COLLATE utf8mb4_general_ci NOT NULL DEFAULT '',
  `body` text COLLATE utf8mb4_general_ci NOT NULL,
  `ip` varchar(45) COLLATE utf8mb4_general_ci NOT NULL DEFAULT '',
  `landing_page` varchar(255) COLLATE utf8mb4_general_ci NOT NULL DEFAULT '',
  `source_page` varchar(255) COLLATE utf8mb4_general_ci NOT NULL DEFAULT '',
  `referrer` varchar(190) COLLATE utf8mb4_general_ci NOT NULL DEFAULT '',
  `is_read` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_created` (`created_at`),
  KEY `idx_ip` (`ip`,`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `pages_meta`
--

DROP TABLE IF EXISTS `pages_meta`;
CREATE TABLE IF NOT EXISTS `pages_meta` (
  `page_key` varchar(60) COLLATE utf8mb4_general_ci NOT NULL,
  `title_tr` varchar(255) COLLATE utf8mb4_general_ci NOT NULL DEFAULT '',
  `title_en` varchar(255) COLLATE utf8mb4_general_ci NOT NULL DEFAULT '',
  `description_tr` varchar(320) COLLATE utf8mb4_general_ci NOT NULL DEFAULT '',
  `description_en` varchar(320) COLLATE utf8mb4_general_ci NOT NULL DEFAULT '',
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`page_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `pages_meta`
--

INSERT INTO `pages_meta` (`page_key`, `title_tr`, `title_en`, `description_tr`, `description_en`, `updated_at`) VALUES
('contact', 'İletişim ve Teklif | KAPA Bilişim', 'Contact | KAPA Bilişim', 'Projenizi anlatın, size dönelim. Telefon, WhatsApp ve e-posta ile ulaşabilirsiniz. Maltepe, İstanbul.', 'Tell us about your project by email and we will get back to you with a written proposal.', NULL),
('home', 'İstanbul Web Tasarım ve SEO | KAPA Bilişim', 'Web Design Istanbul for International Businesses | KAPA Bilişim', 'İşletmenize özel PHP ile kodlanan, hızlı, mobil uyumlu ve SEO altyapısı hazır web siteleri. Maltepe, İstanbul. Fiyatlar KDV dahil ve sitede.', 'Custom-coded websites, SEO and maintenance for international businesses in Turkey. Bilingual sites, KVKK pages included. Based in Istanbul.', NULL),
('pricing', 'Web Tasarım Fiyatları 2026 | KAPA Bilişim', 'Website Design Cost in Turkey | KAPA Bilişim', 'Web tasarım, SEO ve bakım fiyatlarımız KDV dahil olarak tek sayfada. Kişisel site 25.000 TL, kurumsal site 45.000 TL\'den başlayan fiyatlarla.', 'All our prices on one page, in Turkish lira with approximate euro and dollar amounts. Turkish VAT included.', NULL),
('web', 'Web Sitesi Tasarımı: Kişisel, Kurumsal, E-ticaret Planları | KAPA Bilişim', 'Website Development in Turkey: Plans and Prices | KAPA Bilişim', 'Kişisel site 25.000 TL, kurumsal site 45.000 TL\'den, e-ticaret sitesi 100.000 TL\'den. İlk yıl alan adı, hosting ve bakım dahil.', 'Personal, business and e-commerce websites, custom-coded. Domain, hosting and maintenance included for the first year.', NULL);

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `plans`
--

DROP TABLE IF EXISTS `plans`;
CREATE TABLE IF NOT EXISTS `plans` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `grp` varchar(30) COLLATE utf8mb4_general_ci NOT NULL,
  `code` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `sort` int NOT NULL DEFAULT '0',
  `name_tr` varchar(120) COLLATE utf8mb4_general_ci NOT NULL,
  `name_en` varchar(120) COLLATE utf8mb4_general_ci NOT NULL DEFAULT '',
  `audience_tr` varchar(255) COLLATE utf8mb4_general_ci NOT NULL DEFAULT '',
  `audience_en` varchar(255) COLLATE utf8mb4_general_ci NOT NULL DEFAULT '',
  `price` decimal(12,2) NOT NULL DEFAULT '0.00',
  `price_from` tinyint(1) NOT NULL DEFAULT '0',
  `period_tr` varchar(40) COLLATE utf8mb4_general_ci NOT NULL DEFAULT '',
  `period_en` varchar(40) COLLATE utf8mb4_general_ci NOT NULL DEFAULT '',
  `price_alt` decimal(12,2) DEFAULT NULL,
  `price_other` decimal(12,2) DEFAULT NULL,
  `meta_tr` varchar(255) COLLATE utf8mb4_general_ci NOT NULL DEFAULT '',
  `meta_en` varchar(255) COLLATE utf8mb4_general_ci NOT NULL DEFAULT '',
  `features_tr` text COLLATE utf8mb4_general_ci,
  `features_en` text COLLATE utf8mb4_general_ci,
  `note_tr` text COLLATE utf8mb4_general_ci,
  `note_en` text COLLATE utf8mb4_general_ci,
  `highlight` tinyint(1) NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `code` (`code`),
  KEY `idx_grp` (`grp`,`sort`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `plans`
--

INSERT INTO `plans` (`id`, `grp`, `code`, `sort`, `name_tr`, `name_en`, `audience_tr`, `audience_en`, `price`, `price_from`, `period_tr`, `period_en`, `price_alt`, `price_other`, `meta_tr`, `meta_en`, `features_tr`, `features_en`, `note_tr`, `note_en`, `highlight`, `is_active`, `updated_at`) VALUES
(1, 'web', 'kisisel', 1, 'Kişisel Site', 'Personal Website', 'Serbest çalışan, danışman, sanatçı, doktor, avukat.', 'Freelancers, consultants, artists, doctors, lawyers.', 25000.00, 0, '', '', NULL, NULL, '~12 gün · 3 revizyon', '~12 days · 3 revision rounds', '5 sayfa, 1 dil\nBlog ve portfolyo modülü\nYönetim paneli\nTemel teknik SEO altyapısı\nİletişim formu, WhatsApp butonu', '5 pages, 1 language\nBlog and portfolio\nAdmin panel\nTechnical SEO basics\nContact form, WhatsApp button', 'Ekstra sayfa talebiniz varsa lütfen bize iletin. Sayfanın içeriğine ve işlevine göre sayfa başına 2.000 – 5.000 TL ek ücret uygulanır.', 'Extra pages cost 2,000 – 5,000 TRY each, depending on content and functionality.', 0, 1, NULL),
(2, 'web', 'kurumsal', 2, 'Kurumsal Site', 'Business Website', 'Şirketler, KOBİ\'ler, hizmet işletmeleri.', 'Companies, SMEs, service businesses.', 45000.00, 1, '', '', NULL, NULL, '~17 gün · 5 revizyon', '~17 days · 5 revision rounds', 'Sınırsız sayfa ve hizmet (panelden)\n2 dil: Türkçe + İngilizce\nBlog, referans ve SSS modülleri\nHarita ve birden fazla şube/adres desteği\nSearch Console + Analytics kurulumu', 'Unlimited pages and services\nTurkish + English\nBlog, references, FAQ\nMap and multiple locations\nSearch Console + Analytics setup', '', '', 1, 1, NULL),
(3, 'web', 'eticaret', 3, 'E-ticaret Sitesi', 'E-commerce Website', 'Online ürün satmak isteyen işletmeler.', 'Businesses selling online.', 100000.00, 1, '', '', NULL, NULL, '~27 gün · 5 revizyon', '~27 days · 5 revision rounds', 'Kurumsal Site\'nin tüm özellikleri\nÜrün, kategori, varyant ve stok yönetimi\nSepet, üyelik, sipariş takibi\nSeçtiğiniz sanal POS ile kredi kartı\nKupon ve kargo ayarları\nÜrünlerinizin Google Alışveriş\'te görünmesi için otomatik ürün listesi', 'Everything in Business\nProducts, variants, stock\nCart, accounts, order tracking\nTurkish virtual POS of your choice\nCoupons and shipping settings\nAutomatic product feed for Google Shopping', 'Aylık kira yok, satış komisyonu yok. Site sizin.', 'No monthly fee, no commission. The store is yours.', 0, 1, NULL),
(4, 'maintenance', 'temel-bakim', 1, 'Temel Bakım', 'Basic Maintenance', '', '', 25000.00, 0, '/ yıl', '/ year', NULL, NULL, 'KAPA\'dan site yaptıranlara ilk yıl ücretsiz', 'Free for the first year with our websites', 'Alan adı + hosting yenileme (bedeli dahil)\nGüncellemeler, yedekleme, güvenlik takibi\nSite çökerse müdahale\nİçerik değişikliklerini panelden siz yaparsınız', 'Domain + hosting renewal (fee included)\nUpdates, backups, security monitoring\nIntervention if the site goes down\nYou edit content in the admin panel', NULL, NULL, 0, 1, NULL),
(5, 'maintenance', 'tam-destek', 2, 'Tam Destek', 'Full Support', '', '', 8000.00, 0, '/ ay', '/ month', 80000.00, 10000.00, 'veya yıllık 80.000 TL · KAPA müşterilerine', 'or 80,000 TRY / year · for our website clients', 'Temel Bakım\'ın tamamı\nİçerik ve tasarım değişiklikleri ekstra ücretsiz\nHata düzeltme ve küçük geliştirmeler\nAnlık dönüş', 'Everything in Basic Maintenance\nContent and design changes at no extra cost\nBug fixes and small improvements\nInstant response', NULL, NULL, 1, 1, NULL),
(6, 'seo', 'seo-aylik', 1, 'SEO (aylık)', 'SEO (monthly)', '', '', 10000.00, 0, '/ ay', '/ month', NULL, NULL, 'Aylık rapor dahil', 'Monthly report included', NULL, NULL, NULL, NULL, 0, 1, NULL),
(7, 'seo', 'seo-yillik', 2, 'SEO (yıllık)', 'SEO (yearly)', '', '', 100000.00, 0, '/ yıl', '/ year', NULL, NULL, 'Aylığa göre 20.000 TL avantajlı', 'Save 20,000 TRY compared to monthly', NULL, NULL, NULL, NULL, 0, 1, NULL);

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `posts`
--

DROP TABLE IF EXISTS `posts`;
CREATE TABLE IF NOT EXISTS `posts` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `slug_tr` varchar(190) COLLATE utf8mb4_general_ci NOT NULL,
  `slug_en` varchar(190) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `category` varchar(60) COLLATE utf8mb4_general_ci NOT NULL DEFAULT '',
  `title_tr` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `title_en` varchar(255) COLLATE utf8mb4_general_ci NOT NULL DEFAULT '',
  `excerpt_tr` text COLLATE utf8mb4_general_ci,
  `excerpt_en` text COLLATE utf8mb4_general_ci,
  `body_tr` mediumtext COLLATE utf8mb4_general_ci,
  `body_en` mediumtext COLLATE utf8mb4_general_ci,
  `cover_image` varchar(255) COLLATE utf8mb4_general_ci NOT NULL DEFAULT '',
  `meta_title_tr` varchar(255) COLLATE utf8mb4_general_ci NOT NULL DEFAULT '',
  `meta_title_en` varchar(255) COLLATE utf8mb4_general_ci NOT NULL DEFAULT '',
  `meta_desc_tr` varchar(320) COLLATE utf8mb4_general_ci NOT NULL DEFAULT '',
  `meta_desc_en` varchar(320) COLLATE utf8mb4_general_ci NOT NULL DEFAULT '',
  `status` varchar(10) COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'draft',
  `published_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug_tr` (`slug_tr`),
  UNIQUE KEY `slug_en` (`slug_en`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `posts`
--

INSERT INTO `posts` (`id`, `slug_tr`, `slug_en`, `category`, `title_tr`, `title_en`, `excerpt_tr`, `excerpt_en`, `body_tr`, `body_en`, `cover_image`, `meta_title_tr`, `meta_title_en`, `meta_desc_tr`, `meta_desc_en`, `status`, `published_at`, `updated_at`) VALUES
(1, 'e-ticaret-sitesi-kurmak-icin-gerekenler', NULL, 'E-ticaret', 'E-ticaret sitesi kurmak için gerekenler: başlamadan önce kontrol listesi', '', 'Satışa başlamadan önce yasal kayıtlardan sanal POS\'a, ürün fotoğraflarından kargoya kadar hazırlamanız gerekenler ve bütçenizi oluşturan kalemler.', '', '<p>E-ticaret sitesi açmak çoğu zaman \"bir site yaptırayım, satışa başlayayım\" diye düşünülür. Oysa site, işin yalnızca bir parçası. Satışa başlamadan önce yasal kayıtların, ödeme altyapısının, ürün içeriklerinin ve kargo düzeninin de hazır olması gerekir. Bu yazıda, sıfırdan bir e-ticaret sitesi kuracak işletmeler için başlamadan önce kontrol etmeniz gerekenleri sırayla topladık.</p>\n\n<h2>1. Yasal hazırlık</h2>\n<p>İnternetten satış yapmak, mağazada satış yapmakla aynı yükümlülükleri ve bunlara ek olarak e-ticarete özgü kuralları getirir.</p>\n<ul>\n  <li><strong>Vergi kaydı:</strong> Şahıs şirketi mi, limited şirket mi olacağınıza ciro beklentinize göre mali müşavirinizle karar verin. Fatura kesebilir durumda olmadan satışa başlamayın.</li>\n  <li><strong>ETBİS kaydı:</strong> Kendi sitesi üzerinden satış yapan işletmelerin Ticaret Bakanlığı\'nın Elektronik Ticaret Bilgi Sistemi\'ne (ETBİS) kayıt olması gerekir. Kayıt e-Devlet üzerinden yapılır ve ücretsizdir.</li>\n  <li><strong>Mesafeli satış sözleşmesi ve ön bilgilendirme formu:</strong> Müşteri ödeme yapmadan önce bu metinleri görmeli ve onaylamalıdır. Tüketicinin, gerekçe göstermeden 14 gün içinde cayma hakkı vardır; iade sürecinizi buna göre planlayın.</li>\n  <li><strong>KVKK ve çerez metinleri:</strong> Üyelik, sipariş ve iletişim formlarında topladığınız kişisel veriler için aydınlatma metni; analiz ve reklam kodları kullanacaksanız çerez onayı gerekir.</li>\n</ul>\n<p class=\"tip\">Mevzuat zaman zaman değişiyor; Mesafeli Sözleşmeler Yönetmeliği\'nde de 2026\'da yürürlüğe giren değişiklikler oldu. Sözleşme metinlerinizi hazır bir şablondan kopyalamak yerine işinize göre bir avukata, vergi tarafını mali müşavirinize kontrol ettirin.</p>\n\n<h2>2. Ödeme altyapısı: sanal POS</h2>\n<p>Kartla ödeme almak için bir sanal POS hesabına ihtiyacınız var. İki yol vardır: bankanızın sanal POS\'u ya da iyzico, PayTR gibi ödeme kuruluşları. Ödeme kuruluşları genellikle daha hızlı açılır; bankalar ise işlem hacminize göre daha uygun komisyon sunabilir. Karar verirken şunlara bakın:</p>\n<ul>\n  <li>İşlem başına komisyon ve varsa sabit ücretler</li>\n  <li>Paranın hesabınıza geçme süresi</li>\n  <li>Taksit seçenekleri ve taksit komisyonları</li>\n  <li>3D Secure ve iade işlemlerinin nasıl yapıldığı</li>\n</ul>\n<p>Hesabı siz açarsınız; sitenin bu hesaba bağlanmasını (entegrasyon) site yapan firma yapar. Havale/EFT ve kapıda ödemeyi de ek seçenek olarak sunabilirsiniz.</p>\n\n<h2>3. Teknik altyapı</h2>\n<ul>\n  <li><strong>Alan adı:</strong> Kısa, akılda kalan ve markanızla aynı bir alan adı seçin. Alan adının <em>sizin adınıza</em> kayıtlı olduğundan emin olun; firma değiştirdiğinizde sorun yaşamazsınız.</li>\n  <li><strong>Hosting:</strong> Ürün ve ziyaretçi sayınıza uygun, düzenli yedek alan bir sunucu.</li>\n  <li><strong>SSL sertifikası:</strong> Adres çubuğunda kilit simgesi. Ödeme alan bir sitede zorunludur.</li>\n  <li><strong>Mobil uyum:</strong> Ziyaretçilerin büyük kısmı telefondan gelir; sepet ve ödeme adımları telefonda rahat kullanılmalıdır.</li>\n</ul>\n\n<h2>4. Altyapı seçimi: hazır paket mi, size ait site mi?</h2>\n<p>Hazır e-ticaret paketleri hızlı başlamak için kullanışlıdır; karşılığında her ay paket ücreti ödersiniz, tasarım ve özellikler platformun sunduklarıyla sınırlı kalır. Size özel kodlanan bir sitede ise aylık kira yoktur, tasarım ve SEO tamamen sizin kontrolünüzdedir, kod ve veriler sizde kalır. Hangisinin size uygun olduğu; ürün sayınıza, bütçenize ve büyüme planınıza bağlıdır. İki yolu yan yana karşılaştırdığımız sayfa: <a href=\"{{url:/web-tasarim/e-ticaret-sitesi}}\">E-ticaret sitesi</a>.</p>\n\n<h2>5. Ürün içerikleri</h2>\n<p>Sitenin satıp satmayacağını büyük ölçüde ürün sayfaları belirler. Yayına almadan önce şunları hazırlayın:</p>\n<ul>\n  <li><strong>Fotoğraflar:</strong> Aynı arka plan ve ışıkta, birden fazla açıdan çekilmiş net fotoğraflar.</li>\n  <li><strong>Açıklamalar:</strong> Üretici metnini kopyalamak yerine kendi açıklamanız. Ölçü, malzeme, kullanım ve bakım bilgisi müşterinin sorusunu baştan cevaplar; Google\'da da kopya içerikten daha iyi sonuç verir.</li>\n  <li><strong>Kategori yapısı:</strong> Müşterinin aradığı ürünü iki tıklamada bulabileceği sade bir yapı.</li>\n  <li><strong>Fiyat, stok ve varyantlar:</strong> Beden, renk gibi seçeneklerin her biri için stok bilgisi.</li>\n</ul>\n\n<h2>6. Kargo ve iade düzeni</h2>\n<p>Bir veya birkaç kargo firmasıyla anlaşma yapın; gönderi ücretini, ücretsiz kargo limitinizi ve teslim sürenizi netleştirin. İade edilen ürünün nasıl geri geleceğini ve paranın ne kadar sürede iade edileceğini sitede açıkça yazın. Bu bilgiler hem yasal zorunluluk hem de güven meselesidir.</p>\n\n<h2>7. Maliyet kalemleri</h2>\n<p>\"E-ticaret sitesi kurma maliyeti\" sorusunun tek bir cevabı yok, ama bütçeyi oluşturan kalemler bellidir:</p>\n<ul>\n  <li><strong>Kuruluş:</strong> Site tasarımı ve yazılımı (bir kerelik) ya da hazır paket (aylık/yıllık)</li>\n  <li><strong>Yıllık sabitler:</strong> Alan adı, hosting, bakım ve güncellemeler</li>\n  <li><strong>İşlem başına:</strong> Sanal POS komisyonu, kargo</li>\n  <li><strong>Pazarlama:</strong> SEO, reklam, ürün fotoğrafı ve içerik üretimi</li>\n</ul>\n<p>Bizim size özel e-ticaret sitesi paketimizin güncel fiyatı ve kapsamı <a href=\"{{url:/fiyatlar}}\">Fiyatlar</a> sayfasında yazılı; alan adı, hosting ve ilk yıl bakım pakete dahildir.</p>\n\n<h2>8. Yayından sonra</h2>\n<p>Site açıldıktan sonra iş bitmez. Google Search Console ile sitenizin Google\'da nasıl göründüğünü, Google Analytics ile ziyaretçilerin nereden gelip ne yaptığını takip edin. Ürün ve kategori sayfalarını arama motorları için düzenlemek (<a href=\"{{url:/seo}}\">e-ticaret SEO</a>), reklam bütçenizi verimli kullanmanızı da sağlar.</p>\n\n<h2>Kısa kontrol listesi</h2>\n<ul>\n  <li>Vergi kaydı ve fatura altyapısı hazır</li>\n  <li>ETBİS kaydı yapıldı</li>\n  <li>Mesafeli satış sözleşmesi, ön bilgilendirme formu, iade, KVKK ve çerez metinleri hukukçu kontrolünden geçti</li>\n  <li>Sanal POS hesabı açıldı</li>\n  <li>Alan adı sizin adınıza kayıtlı, SSL aktif</li>\n  <li>Ürün fotoğrafları, açıklamaları ve stokları girildi</li>\n  <li>Kargo anlaşması ve iade süreci netleşti</li>\n  <li>Search Console ve Analytics kuruldu</li>\n</ul>\n<p>E-ticaret sitenizi planlıyorsanız ihtiyaçlarınızı birlikte konuşalım: <a href=\"{{url:/iletisim}}\">Teklif alın</a>.</p>', '', '', 'E-ticaret Sitesi Kurmak İçin Gerekenler (Kontrol Listesi)', '', 'E-ticaret sitesi açmadan önce yasal, teknik ve operasyonel olarak neler hazır olmalı? Maliyet kalemleriyle birlikte adım adım kontrol listesi.', '', 'draft', NULL, '2026-12-17 17:25:03'),
(2, 'seo-nedir-arama-motoru-optimizasyonu-rehberi', NULL, 'SEO', 'SEO nedir? İşletmeler için arama motoru optimizasyonu rehberi', '', 'Arama motoru optimizasyonunun ne olduğunu, hangi çalışmalardan oluştuğunu ve sonuçların neden zaman aldığını sade bir dille anlattık.', '', '<p>SEO (Search Engine Optimization), Türkçesiyle arama motoru optimizasyonu, web sitenizin Google gibi arama motorlarında ilgili aramalarda daha görünür olması için yapılan çalışmaların tamamıdır. Reklamdan farkı şudur: Reklam verdiğiniz sürece görünürsünüz; SEO ile kazandığınız görünürlük ise tıklama başına ödeme yapmadan devam eder.</p>\n\n<h2>Google bir sayfayı nasıl sıralar?</h2>\n<p>Basitleştirirsek üç adım vardır:</p>\n<ol>\n  <li><strong>Tarama:</strong> Google\'ın botları sitenizdeki sayfaları bağlantılar ve site haritası üzerinden bulur.</li>\n  <li><strong>Dizine ekleme:</strong> Bulunan sayfaların içeriği anlaşılır ve Google\'ın dizinine kaydedilir.</li>\n  <li><strong>Sıralama:</strong> Biri arama yaptığında Google, dizindeki sayfalardan o aramaya en uygun ve en güvenilir olanları sıralar.</li>\n</ol>\n<p>SEO çalışması bu üç adımın her birinde sitenizin önündeki engelleri kaldırmak ve sayfalarınızı aramaya en iyi cevap haline getirmektir.</p>\n\n<h2>SEO\'nun üç ayağı</h2>\n<h3>1. Teknik SEO</h3>\n<p>Sitenin Google tarafından sorunsuz taranıp anlaşılabilmesi: hızlı açılma, mobil uyum, doğru site haritası, kırık bağlantıların olmaması, aynı içeriğin birden fazla adreste görünmemesi, sayfa başlıkları ve yapılandırılmış veri. Teknik sorunlar varsa en iyi içerik bile hak ettiği yere çıkamaz.</p>\n<h3>2. İçerik</h3>\n<p>Müşterilerinizin Google\'a gerçekte ne yazdığını bulmak (anahtar kelime araştırması) ve her önemli arama için o aramaya cevap veren bir sayfa hazırlamak. Örneğin \"kurumsal web sitesi fiyatları\" arayan biri fiyat görmek ister; o kişiye yalnızca hizmet tanıtımı yapan bir sayfa yetmez.</p>\n<h3>3. Güvenilirlik ve bağlantılar</h3>\n<p>Başka sitelerin sizden bahsetmesi, sektör dizinleri ve basında yer almak, Google\'a sitenizin güvenilir olduğunu gösteren işaretlerdir. Burada nicelikten çok nitelik önemlidir; satın alınan toplu bağlantılar fayda yerine zarar getirebilir.</p>\n\n<h2>Yerel SEO</h2>\n<p>Belirli bir bölgede hizmet veriyorsanız müşterileriniz \"yakınımdaki diş hekimi\", \"Kadıköy çiçekçi\" gibi aramalar yapar. Bu aramalarda Google Haritalar sonuçları öne çıkar. Google İşletme Profili, müşteri yorumları ve sitenizdeki konum bilgileri burada belirleyicidir. Ayrıntısını <a href=\"{{url:/blog/google-haritalar-yerel-seo-rehberi}}\">Google Haritalar yerel SEO rehberimizde</a> anlattık.</p>\n\n<h2>SEO ne kadar sürede sonuç verir?</h2>\n<p>Teknik düzeltmelerin etkisi birkaç hafta içinde görülmeye başlayabilir. Kalıcı sıralama artışları ise sektörün rekabetine ve sitenin başlangıç durumuna göre genellikle 3–6 ay sürer. Rekabetin yüksek olduğu aramalarda bu süre daha uzun olabilir.</p>\n<p class=\"tip\">Google\'da belirli bir sırayı hiçbir firma garanti edemez; sıralamayı Google belirler. \"İlk sayfa garantisi\" veren tekliflere temkinli yaklaşın. Doğru soru \"hangi işleri yapacaksınız ve ilerlemeyi nasıl raporlayacaksınız?\" olmalıdır.</p>\n\n<h2>Kendi başınıza neler yapabilirsiniz?</h2>\n<ul>\n  <li><strong>Google Search Console</strong> hesabı açıp sitenizi ekleyin. Hangi aramalarda göründüğünüzü ve hangi sayfalarda sorun olduğunu ücretsiz gösterir.</li>\n  <li>Her sayfanın başlığının (title) ve açıklamasının o sayfayı doğru anlattığından emin olun.</li>\n  <li>Müşterilerinizin en sık sorduğu soruları sitenizde cevaplayın.</li>\n  <li>Google İşletme Profilinizi eksiksiz doldurun ve güncel tutun.</li>\n  <li>Sitenizin telefonda hızlı açılıp açılmadığını kontrol edin.</li>\n</ul>\n\n<h2>Ne zaman profesyonel destek almalı?</h2>\n<p>Sitenizin teknik altyapısında sorun varsa, rekabetin yüksek olduğu bir sektördeyseniz ya da düzenli içerik ve takip için vaktiniz yoksa SEO\'yu bir uzmana bırakmak daha verimli olur. Bizim SEO çalışmamızda teknik düzeltmeler, içerik ve kelime çalışması, yerel SEO ve aylık rapor yer alır: <a href=\"{{url:/seo}}\">SEO hizmeti</a>.</p>', '', '', 'SEO Nedir? Arama Motoru Optimizasyonu Rehberi', '', 'SEO (arama motoru optimizasyonu) nedir, nasıl çalışır, ne kadar sürede sonuç verir? İşletme sahipleri için teknik terimlere boğulmadan anlatım.', '', 'draft', NULL, '2026-12-17 17:25:03'),
(3, 'wordpress-kritik-hata-cozumu', NULL, 'Teknik destek', 'WordPress \"Bu sitede kritik bir hata oluştu\" hatası: nedenleri ve adım adım çözüm', '', 'Sitenizin yerinde beyaz bir sayfa ve \"kritik bir hata oluştu\" yazısı mı var? Hatanın nereden geldiğini bulup siteyi güvenle yeniden açmanın yolları.', '', '<p>WordPress sitenize girdiğinizde yalnızca \"Bu sitede kritik bir hata oluştu\" yazısı görüyorsanız, sitenin çalıştırdığı PHP kodlarından biri ölümcül bir hata vermiş demektir. Çoğu zaman sebep bir eklenti, tema ya da sunucu ayarıdır. İyi haber: verileriniz genellikle yerinde durur ve sorun doğru adımlarla çözülebilir.</p>\n\n<p class=\"tip\"><strong>Başlamadan önce:</strong> Dosyalarda değişiklik yapmadan önce hosting panelinizden sitenin dosyalarının ve veritabanının yedeğini alın. Emin olmadığınız bir adımı atlamak, yanlış bir değişiklik yapmaktan iyidir.</p>\n\n<h2>1. Yönetici e-postanızı kontrol edin</h2>\n<p>WordPress, kritik bir hata oluştuğunda sitenin yönetici e-posta adresine bir bildirim gönderir. Bu e-postada hatanın hangi eklenti veya temadan kaynaklandığı ve <strong>kurtarma modu</strong> bağlantısı yer alır. Bağlantıyla yönetim paneline girip sorunlu eklentiyi devre dışı bırakabilirsiniz. E-posta gelmediyse spam klasörüne de bakın.</p>\n\n<h2>2. Son yaptığınız değişikliği hatırlayın</h2>\n<p>Hata çoğunlukla bir değişiklikten hemen sonra ortaya çıkar: bir eklentinin veya temanın güncellenmesi, yeni bir eklenti kurulması, WordPress çekirdeğinin güncellenmesi ya da hosting firmasının PHP sürümünü yükseltmesi. Neyin değiştiğini bilmek, aramayı çok kısaltır.</p>\n\n<h2>3. Hata kaydını açın</h2>\n<p>Hatanın tam olarak nerede olduğunu görmek için WordPress\'in hata ayıklama kaydını açabilirsiniz. Hosting panelinizdeki dosya yöneticisinden veya FTP ile sitenin ana klasöründeki <code>wp-config.php</code> dosyasını açın. <code>/* That\'s all, stop editing! */</code> satırından önce şunları ekleyin (aynı tanımlar dosyada zaten varsa onların değerini değiştirin):</p>\n<pre><code>define( \'WP_DEBUG\', true );\ndefine( \'WP_DEBUG_LOG\', true );\ndefine( \'WP_DEBUG_DISPLAY\', false );</code></pre>\n<p>Sayfayı yeniden açın. Hata kaydı <code>wp-content/debug.log</code> dosyasına yazılır. Dosyanın sonundaki \"PHP Fatal error\" satırı, hatanın hangi dosyadan geldiğini gösterir. Yol içinde <code>/plugins/eklenti-adi/</code> geçiyorsa sorun o eklentidedir, <code>/themes/</code> geçiyorsa temadadır.</p>\n<p class=\"tip\">Sorun çözüldükten sonra <code>WP_DEBUG</code> değerini tekrar <code>false</code> yapın ve <code>debug.log</code> dosyasını silin. Bu dosya ziyaretçilerin görmemesi gereken teknik bilgiler içerebilir.</p>\n\n<h2>4. Eklentileri devre dışı bırakın</h2>\n<p>Yönetim paneline giremiyorsanız eklentileri dosya üzerinden kapatabilirsiniz: <code>wp-content/plugins</code> klasörünün adını örneğin <code>plugins-kapali</code> yapın. WordPress eklentileri bulamayınca hepsini devre dışı bırakır. Site açılırsa sorun eklentilerdedir: klasörün adını eski haline getirin, ardından eklentileri panelden tek tek açarak hangisinin hataya yol açtığını bulun.</p>\n\n<h2>5. Temayı kontrol edin</h2>\n<p>Hata kaydı temayı gösteriyorsa, <code>wp-content/themes</code> içindeki aktif temanın klasör adını geçici olarak değiştirin. Sitede WordPress\'in varsayılan temalarından biri (ör. Twenty Twenty-Five) kuruluysa WordPress ona geçer. Temanızda kod değişikliği yaptıysanız, sorun genellikle <code>functions.php</code> dosyasına eklenen bir satırdadır.</p>\n\n<h2>6. PHP sürümünü kontrol edin</h2>\n<p>Hosting firmaları zaman zaman PHP sürümünü yükseltir. Eski bir eklenti veya tema yeni PHP sürümüyle uyumsuzsa site aniden çalışmaz hale gelebilir. Hosting panelinizden PHP sürümünü görebilirsiniz. Kalıcı çözüm eklentiyi/temayı güncellemek ya da uyumlu hale getirmektir; eski PHP sürümüne geri dönmek yalnızca geçici bir çözümdür, çünkü eski sürümler güvenlik güncellemesi almaz.</p>\n\n<h2>7. Bellek sınırına takılıyor olabilirsiniz</h2>\n<p>Hata kaydında \"Allowed memory size ... exhausted\" yazıyorsa site, kendisine ayrılan belleği aşıyor demektir. <code>wp-config.php</code> dosyasına şu satırı ekleyerek sınırı yükseltmeyi deneyebilirsiniz:</p>\n<pre><code>define( \'WP_MEMORY_LIMIT\', \'256M\' );</code></pre>\n<p>Hosting paketinizin izin verdiği sınır bundan düşükse hosting firmanızla görüşmeniz gerekir.</p>\n\n<h2>8. Yedekten geri dönün</h2>\n<p>Hiçbir adım sonuç vermediyse ve hata oluşmadan önceki bir yedeğiniz varsa, siteyi o yedeğe geri döndürmek en hızlı çözüm olabilir. Ardından güncellemeleri tek tek, her birinden sonra siteyi kontrol ederek yeniden yapın.</p>\n\n<h2>Bir daha yaşamamak için</h2>\n<ul>\n  <li>Güncellemelerden önce yedek alın; mümkünse güncellemeleri önce bir test kopyasında deneyin.</li>\n  <li>Kullanmadığınız eklentileri silin; az eklenti, daha az hata ihtimali demektir.</li>\n  <li>Uzun süredir güncellenmeyen eklentilerin yerine bakımı devam eden alternatifler kullanın.</li>\n  <li>Düzenli yedekleme ve güncelleme takibini bir bakım planına bağlayın.</li>\n</ul>\n<p>Siteniz hâlâ açılmıyorsa ya da bu adımlarla uğraşmak istemiyorsanız, sorunu tespit edip düzeltelim: <a href=\"{{url:/web-sitesi-hata-duzeltme}}\">Web sitesi hata düzeltme</a>. Sorunların tekrar etmemesi için <a href=\"{{url:/teknik-destek}}\">bakım paketlerimize</a> de göz atabilirsiniz.</p>', '', '', 'WordPress Kritik Hata: Nedenleri ve Adım Adım Çözüm', '', 'WordPress sitenizde \"kritik bir hata oluştu\" mesajı mı çıkıyor? Hatanın kaynağını bulmak ve siteyi yeniden açmak için adım adım yapmanız gerekenler.', '', 'draft', NULL, '2026-12-17 17:25:03'),
(4, 'google-haritalar-yerel-seo-rehberi', NULL, 'Yerel SEO', 'Google Haritalar\'da daha görünür olmak: yerel SEO rehberi', '', 'Müşterileriniz sizi \"yakınımdaki\" aramalarında ve Google Haritalar\'da arıyor. Google\'ın yerel sıralamada neye baktığı ve görünürlüğünüzü artırmak için yapabilecekleriniz.', '', '<p>\"Yakınımdaki eczane\", \"Maltepe diş hekimi\", \"Kadıköy çiçekçi\"… Bölgesel hizmet veren bir işletmeyseniz müşterilerinizin büyük kısmı sizi bu tür aramalarla bulur. Bu aramalarda sonuçların en üstünde genellikle bir harita ve altında birkaç işletme görünür. Bu alanda yer almak için yapılan çalışmalara <strong>yerel SEO</strong> denir.</p>\n\n<h2>Google yerel sonuçları neye göre sıralar?</h2>\n<p>Google\'ın kendi açıklamasına göre yerel sonuçlarda üç ana etken vardır:</p>\n<ul>\n  <li><strong>Alaka:</strong> İşletme profilinizin, yapılan aramayla ne kadar örtüştüğü. Bunu profilinizdeki bilgilerin eksiksiz ve doğru olması belirler.</li>\n  <li><strong>Mesafe:</strong> İşletmenizin, arama yapan kişiye ya da aramada belirtilen konuma uzaklığı.</li>\n  <li><strong>Bilinirlik:</strong> İşletmenizin ne kadar tanındığı. İnternetteki bağlantılar, haberler, dizinler ile Google yorumlarının sayısı ve puanı bu değerlendirmeye girer.</li>\n</ul>\n<p>Mesafeyi değiştiremezsiniz; ama alaka ve bilinirlik tamamen sizin çalışmanıza bağlıdır. Google ayrıca yerel sıralamanın para ödeyerek veya talep ederek iyileştirilemeyeceğini açıkça belirtir. Bu yüzden \"Haritalar\'da ilk sıra garantisi\" teklif edenlere temkinli yaklaşın.</p>\n\n<h2>1. Google İşletme Profilinizi açın ve doğrulayın</h2>\n<p>Her şey Google İşletme Profili ile başlar. Profilinizi açın, Google\'ın istediği yöntemle doğrulayın ve şu bilgileri eksiksiz doldurun:</p>\n<ul>\n  <li><strong>Ana kategori:</strong> İşinizi en doğru anlatan kategori. Bu, en önemli alanlardan biridir; ek kategorileri yalnızca gerçekten sunduğunuz hizmetler için ekleyin.</li>\n  <li><strong>Adres veya hizmet bölgesi:</strong> Müşteri ziyaret eden bir yeriniz yoksa adresinizi gizleyip hizmet verdiğiniz ilçeleri belirtebilirsiniz.</li>\n  <li><strong>Çalışma saatleri:</strong> Bayram ve tatil günleri için özel saatleri de güncelleyin.</li>\n  <li><strong>Telefon ve web sitesi</strong></li>\n  <li><strong>Hizmetler ve açıklama:</strong> Ne yaptığınızı müşterinin kullandığı kelimelerle anlatın.</li>\n  <li><strong>Fotoğraflar:</strong> İş yeriniz, ekibiniz, ürünleriniz ve yaptığınız işler.</li>\n</ul>\n\n<h2>2. Bilgileriniz her yerde aynı olsun</h2>\n<p>İşletme adınız, adresiniz ve telefonunuz; web sitenizde, İşletme Profilinizde, sosyal medya hesaplarınızda ve sektör dizinlerinde aynı yazılmalıdır. \"Cad.\" ile \"Caddesi\" gibi küçük farklar sorun değildir, ama eski adresler veya farklı telefon numaraları Google\'ın kafasını karıştırır.</p>\n\n<h2>3. Yorum toplayın ve cevaplayın</h2>\n<p>Yorumların sayısı ve puanı yerel sıralamada etkilidir; ayrıca müşterilerin karar verirken ilk baktığı yerdir.</p>\n<ul>\n  <li>Memnun müşterilerinizden yorum isteyin. İşletme Profilinizdeki \"yorum iste\" bağlantısını mesajla gönderebilirsiniz.</li>\n  <li>Olumlu olumsuz her yoruma kibar ve kısa bir cevap verin. Olumsuz yorumlara verilen sakin bir cevap, sonraki müşteriler için güven işaretidir.</li>\n  <li>Sahte yorum satın almayın ve indirim karşılığı yorum istemeyin. Google\'ın kurallarına aykırıdır; yorumların silinmesine ve profilin kısıtlanmasına yol açabilir.</li>\n</ul>\n\n<h2>4. Web sitenizi bölgenize göre kurgulayın</h2>\n<p>İşletme Profili tek başına yetmez; Google, profilinizdeki web sitesine de bakar.</p>\n<ul>\n  <li>İletişim sayfanızda açık adres, telefon ve harita olsun.</li>\n  <li>Birden fazla ilçeye hizmet veriyorsanız hizmet verdiğiniz bölgeleri anlatan bir sayfa hazırlayın. Örneğin bizim <a href=\"{{url:/anadolu-yakasi-web-tasarim}}\">Anadolu Yakası</a> sayfamız bu amaçla hazırlandı.</li>\n  <li>Sitenizde işletme bilgilerinizi yapılandırılmış veriyle (LocalBusiness) işaretleyin; Google bilgileri daha kolay anlar.</li>\n  <li>Site telefonda hızlı açılmalı; yerel aramaların çoğu telefondan yapılır.</li>\n</ul>\n\n<h2>5. Profilinizi canlı tutun</h2>\n<p>Kampanyalarınızı, yeni ürünlerinizi ve duyurularınızı İşletme Profilinizde gönderi olarak paylaşın, yeni fotoğraflar ekleyin, müşterilerin sorduğu sorulara cevap verin. Güncel tutulan bir profil hem müşteriye hem Google\'a işletmenin aktif olduğunu gösterir.</p>\n\n<h2>Sonuçları nasıl takip edersiniz?</h2>\n<p>İşletme Profilinizin \"Performans\" bölümü; profilinizin kaç kez görüntülendiğini, hangi aramalarla bulunduğunuzu, kaç kişinin aradığını, yol tarifi aldığını ve sitenize tıkladığını gösterir. Bu verileri ayda bir kontrol etmek, hangi çalışmanın işe yaradığını görmenizi sağlar.</p>\n\n<p>Yerel SEO çalışmasını bizim yapmamızı isterseniz İşletme Profilinizi düzenler, sitenizi bölgenize göre kurgular ve sonuçları aylık raporlarız: <a href=\"{{url:/seo}}\">SEO hizmeti</a>.</p>', '', '', 'Google Haritalar SEO: Yerel Aramalarda Görünür Olmak', '', 'Google Haritalar\'da ve \"yakınımdaki\" aramalarında öne çıkmak için İşletme Profili, yorumlar ve web sitesinde yapmanız gerekenler.', '', 'draft', NULL, '2026-12-17 17:25:03'),
(5, 'web-sitesi-yaptirmadan-once-sorulacak-sorular', NULL, 'Web Tasarım', 'Web sitesi yaptırmak istiyorum: başlamadan önce sormanız gereken 10 soru', '', 'Teklifleri karşılaştırırken yalnızca fiyata bakmak yanıltıcı olabilir. Sözleşmeden önce netleştirmeniz gereken 10 soru ve doğru cevapları.', '', '<p>Web sitesi yaptırmaya karar verdiğinizde birkaç firmadan teklif alırsınız ve çoğu zaman en kolay karşılaştırılan şey fiyat olur. Oysa aynı fiyatın arkasında çok farklı işler olabilir. Sonradan \"bunu bilmiyordum\" dememek için, karar vermeden önce şu 10 soruyu sorun.</p>\n\n<h2>1. Alan adı ve site kimin adına olacak?</h2>\n<p>Alan adı (ör. firmaniz.com) <strong>sizin adınıza</strong> kayıtlı olmalı. Firma adına kayıtlı bir alan adı, ileride firma değiştirmek istediğinizde ciddi sorun çıkarabilir. Aynı şekilde sitenin dosyalarının ve içeriğinin size ait olduğu, gerektiğinde size teslim edileceği yazılı olarak belirtilmeli.</p>\n\n<h2>2. Fiyata neler dahil?</h2>\n<p>Teklif sadece tasarımı mı kapsıyor, yoksa alan adı, hosting, SSL sertifikası, içerik girişi ve ilk yıl bakım da dahil mi? KDV dahil mi? İkinci yıldan itibaren ne ödeyeceğinizi de şimdiden sorun; düşük kuruluş fiyatı, yüksek yıllık ücretlerle telafi ediliyor olabilir.</p>\n\n<h2>3. Hazır tema mı, size özel tasarım mı?</h2>\n<p>Hazır temalar hızlı ve ekonomiktir; ancak aynı görünüm başka sitelerde de kullanılıyor olabilir ve temanın sınırlarına bağlı kalırsınız. Size özel tasarımda görünüm ve işleyiş işinize göre kurgulanır. İkisi de doğru seçim olabilir; önemli olan ne aldığınızı bilmek.</p>\n\n<h2>4. Siteyi kendim güncelleyebilecek miyim?</h2>\n<p>Metin, fotoğraf, hizmet, blog yazısı eklemek için her seferinde firmaya mı yazacaksınız, yoksa bir yönetim paneliniz olacak mı? Panel varsa, kullanımını size gösterecekler mi?</p>\n\n<h2>5. Kaç revizyon hakkım var?</h2>\n<p>Taslak tasarım üzerinde kaç kez değişiklik isteyebileceğiniz baştan belli olmalı. Sınırsız revizyon vaadi kulağa hoş gelse de süreci belirsizleştirir; belirli sayıda ve net bir revizyon süreci daha sağlıklıdır.</p>\n\n<h2>6. Site ne kadar sürede hazır olur?</h2>\n<p>Takvimi adım adım sorun: tanışma, taslak, geliştirme, yayın. Sürenin sizin tarafınızdan beklenen işlere (içerik, fotoğraf, logo) bağlı kısımlarını da öğrenin; gecikmelerin çoğu bu malzemelerin geç gelmesinden kaynaklanır.</p>\n\n<h2>7. SEO\'ya hazır mı olacak?</h2>\n<p>Bir sitenin Google\'da bulunabilmesi için baştan doğru kurulması gerekir: her sayfa için başlık ve açıklama alanları, site haritası, hızlı açılma, mobil uyum, temiz adres yapısı. Bunların teslimde hazır olup olmayacağını ve Search Console kurulumunun yapılıp yapılmayacağını sorun. Bu, \"Google\'da ilk sıra garantisi\" ile aynı şey değildir; o garantiyi kimse veremez.</p>\n\n<h2>8. Mobilde nasıl görünecek?</h2>\n<p>Ziyaretçilerin büyük kısmı telefondan gelir. Taslağı telefonda da görmek isteyin; menü, formlar ve butonlar parmakla rahat kullanılabilmeli.</p>\n\n<h2>9. Yayından sonra sorun çıkarsa ne olacak?</h2>\n<p>Site çökerse, bir form çalışmazsa ya da bir güncelleme sorun çıkarırsa kime, nasıl ulaşacaksınız ve ne kadar sürede dönüş alacaksınız? Bakım ve destek bir pakete bağlıysa kapsamını yazılı olarak isteyin.</p>\n\n<h2>10. Daha önce yaptığınız işleri görebilir miyim?</h2>\n<p>Referans siteleri bizzat açıp telefonda ve bilgisayarda gezin. Hızlı açılıyorlar mı, güncel mi, iletişim formları çalışıyor mu? Mümkünse bir referans müşteriyle de konuşun.</p>\n\n<h2>Kısa özet</h2>\n<ul>\n  <li>Alan adı ve site sizin adınıza olsun.</li>\n  <li>Fiyata nelerin dahil olduğunu ve ikinci yıl maliyetini netleştirin.</li>\n  <li>Revizyon sayısı, takvim ve destek koşulları yazılı olsun.</li>\n  <li>SEO altyapısı ve mobil uyum teslimde hazır olsun.</li>\n</ul>\n<p>Bizim planlarımızda bu soruların cevapları açıkça yazılı: fiyatlar KDV dahil, alan adı sizin adınıza, ilk yıl bakım dahil. <a href=\"{{url:/web-tasarim}}\">Web tasarım planlarını karşılaştırın</a> ya da doğrudan <a href=\"{{url:/iletisim}}\">teklif isteyin</a>.</p>', '', '', 'Web Sitesi Yaptırmak İstiyorum: Sormanız Gereken 10 Soru', '', 'Web sitesi yaptırmadan önce firmaya hangi soruları sormalısınız? Sahiplik, fiyat, süre, SEO ve destek konusunda sonradan sürpriz yaşamamak için kontrol listesi.', '', 'draft', NULL, '2026-12-17 17:25:03'),
(6, 'hazir-e-ticaret-paketi-mi-ozel-e-ticaret-sitesi-mi', NULL, 'E-ticaret', 'Hazır e-ticaret paketi mi, size özel e-ticaret sitesi mi?', '', 'İki yolun da avantajları var. Maliyet, esneklik, sahiplik ve SEO açısından karşılaştırma ve hangi durumda hangisinin mantıklı olduğu.', '', '<p>Online satışa başlarken ilk kararlardan biri altyapı seçimidir: Aylık ücretle kullanılan hazır bir e-ticaret paketi mi, yoksa size özel kodlanan bir site mi? İki yolun da doğru olduğu durumlar var. Bu yazıda farkları tarafsız şekilde karşılaştırıyor ve karar verirken sormanız gereken soruları sıralıyoruz.</p>\n\n<h2>Hazır e-ticaret paketi nedir?</h2>\n<p>Hazır paketler (SaaS e-ticaret platformları), mağazanızı bir platformun altyapısı üzerinde kurduğunuz hizmetlerdir. Tema seçer, ürünlerinizi girer ve kısa sürede satışa başlarsınız. Sunucu, güncelleme ve güvenlik platformun sorumluluğundadır. Karşılığında paket ücreti ödersiniz; bazı paketlerde satış başına komisyon da olabilir.</p>\n\n<h2>Size özel e-ticaret sitesi nedir?</h2>\n<p>Mağazanın tasarımı ve yazılımı işinize göre geliştirilir ve size teslim edilir. Aylık platform kirası ödemezsiniz; hosting ve bakım için yıllık bir maliyetiniz olur. Kod ve veriler size ait olduğu için başka bir firmaya ya da sunucuya taşıyabilirsiniz.</p>\n\n<h2>Karşılaştırma</h2>\n<table>\n  <tr><th></th><th>Hazır paket</th><th>Size özel site</th></tr>\n  <tr><td>Başlangıç maliyeti</td><td>Düşük</td><td>Daha yüksek (bir kerelik)</td></tr>\n  <tr><td>Süren maliyet</td><td>Aylık/yıllık paket ücreti, bazen satış komisyonu</td><td>Yıllık hosting ve bakım</td></tr>\n  <tr><td>Kuruluş süresi</td><td>Kısa</td><td>Birkaç hafta</td></tr>\n  <tr><td>Tasarım</td><td>Platform temalarıyla sınırlı</td><td>Tamamen size göre</td></tr>\n  <tr><td>Özel ihtiyaçlar</td><td>Platformun sunduğu modüller kadar</td><td>İhtiyaca göre geliştirilir</td></tr>\n  <tr><td>Sahiplik ve taşınabilirlik</td><td>Platforma bağlı</td><td>Kod ve veriler sizde</td></tr>\n  <tr><td>SEO kontrolü</td><td>Platformun izin verdiği kadar</td><td>Tam kontrol</td></tr>\n  <tr><td>Teknik sorumluluk</td><td>Platformda</td><td>Bakım yapan firmada</td></tr>\n</table>\n\n<h2>Hazır paket ne zaman daha mantıklı?</h2>\n<ul>\n  <li>Fikrinizi hızlıca denemek ve küçük bir bütçeyle başlamak istiyorsanız</li>\n  <li>Ürün sayınız az ve standart bir mağaza yapısı yeterliyse</li>\n  <li>Tasarımda ve işleyişte özel bir beklentiniz yoksa</li>\n</ul>\n\n<h2>Size özel site ne zaman daha mantıklı?</h2>\n<ul>\n  <li>Satışlarınız büyüdükçe aylık ücret ve komisyonların toplamı ciddi bir maliyete dönüşüyorsa</li>\n  <li>Ürünlerinizin standart dışı bir yapısı varsa (ör. kişiye özel ürünler, teslim tarihi/saat seçimi, bölgeye göre fiyat)</li>\n  <li>Markanıza özgü bir tasarım ve kullanıcı deneyimi istiyorsanız</li>\n  <li>SEO\'yu sonuna kadar kontrol etmek ve içerik yapısını serbestçe kurmak istiyorsanız</li>\n  <li>Altyapınızın bir platformun fiyat ve kural değişikliklerine bağlı olmasını istemiyorsanız</li>\n</ul>\n\n<h2>Karar vermeden önce hesaplayın</h2>\n<p>Sadece ilk ayın maliyetine değil, <strong>3 yıllık toplam maliyete</strong> bakın: paket ücretleri, ek modüller, tema, varsa satış komisyonu ve tahmini cironuz üzerinden hesaplanan komisyon tutarı. Aynı hesabı size özel site için kuruluş + 3 yıl bakım olarak yapın. Her iki yolda da sanal POS sağlayıcısının işlem komisyonunun geçerli olduğunu unutmayın.</p>\n<p>Ayrıca şu soruların cevabını mutlaka alın: Platformdan ayrılmak isterseniz ürün, müşteri ve sipariş verilerinizi dışa aktarabilecek misiniz? Alan adınız kimin adına kayıtlı?</p>\n\n<h2>Sonuç</h2>\n<p>Hazır paket hızlı başlangıç için, size özel site ise büyüme, esneklik ve sahiplik için güçlüdür. Doğru seçim; bütçenize, ürün yapınıza ve 2–3 yıllık planınıza bağlıdır.</p>\n<p>Size özel e-ticaret sitesinin neleri kapsadığını ve iki yolun yan yana karşılaştırmasını <a href=\"{{url:/web-tasarim/e-ticaret-sitesi}}\">E-ticaret sitesi</a> sayfamızda bulabilirsiniz. Hangisinin size uygun olduğunu birlikte hesaplamak isterseniz <a href=\"{{url:/iletisim}}\">bize yazın</a>.</p>', '', '', 'Hazır E-ticaret Paketi mi, Özel E-ticaret Sitesi mi?', '', 'Hazır e-ticaret paketleri ile size özel kodlanan e-ticaret sitesi arasındaki farklar: maliyet, esneklik, sahiplik ve SEO. Hangisinin size uygun olduğunu nasıl anlarsınız?', '', 'draft', NULL, '2026-12-17 17:25:03'),
(7, 'kurumsal-web-sitesinde-olmasi-gerekenler', NULL, 'Web Tasarım', 'Kurumsal web sitesinde olması gerekenler: 12 maddelik kontrol listesi', '', 'Kurumsal siteniz ilk izlenimi belirliyor. Güven veren, Google\'da bulunabilen ve ziyaretçiyi müşteriye dönüştüren bir site için olmazsa olmazlar.', '', '<p>Bir müşteri sizinle çalışmaya karar vermeden önce büyük ihtimalle web sitenize bakar. Kurumsal site, bu ilk izlenimi oluşturur: \"Bu firma güvenilir mi, ne yapıyor, benim işimi yapabilir mi, nasıl ulaşırım?\" Aşağıdaki 12 madde, bu sorulara cevap veren bir kurumsal sitenin temel parçalarıdır.</p>\n\n<h2>İçerik ve sayfalar</h2>\n<h3>1. Ne yaptığınızı ilk ekranda anlatan bir ana sayfa</h3>\n<p>Ziyaretçi birkaç saniye içinde ne iş yaptığınızı, kime hizmet verdiğinizi ve bir sonraki adımı (teklif al, ara) anlamalı. Genel sloganlar yerine somut bir cümle daha etkilidir.</p>\n<h3>2. Her hizmet için ayrı sayfa</h3>\n<p>Tüm hizmetleri tek sayfada sıralamak yerine her biri için ayrı bir sayfa hazırlayın. Hem ziyaretçi aradığını daha kolay bulur hem de Google her hizmeti ayrı aramalarda gösterebilir.</p>\n<h3>3. Hakkımızda</h3>\n<p>Kim olduğunuzu, ne kadar süredir bu işi yaptığınızı ve nasıl çalıştığınızı anlatın. Gerçek fotoğraflar, stok görsellerden çok daha fazla güven verir.</p>\n<h3>4. Referanslar ve örnek işler</h3>\n<p>Çalıştığınız firmalar, tamamladığınız projeler ve (izin aldığınız) müşteri yorumları, söylediklerinizin kanıtıdır.</p>\n<h3>5. Sık sorulan sorular</h3>\n<p>Müşterilerin telefonda en sık sorduğu soruları sitede cevaplayın. Fiyat, süre, çalışma şekli gibi konular burada netleşirse daha hazırlıklı müşterilerle görüşürsünüz.</p>\n<h3>6. Kolay ulaşılabilir iletişim bilgileri</h3>\n<p>Telefon, e-posta, WhatsApp, adres ve harita. İletişim formu kısa olsun; gereksiz alanlar formu dolduran sayısını düşürür. Telefon numarası mobilde tek dokunuşla aranabilmeli.</p>\n\n<h2>Teknik altyapı</h2>\n<h3>7. Mobil uyum ve hız</h3>\n<p>Sitenin telefonda hızlı açılması ve rahat kullanılması artık temel bir beklenti. Yavaş açılan sayfalar hem ziyaretçi kaybettirir hem de Google sıralamasını olumsuz etkiler.</p>\n<h3>8. SSL sertifikası</h3>\n<p>Adres çubuğundaki kilit simgesi. Olmadığında tarayıcılar \"güvenli değil\" uyarısı gösterir.</p>\n<h3>9. SEO altyapısı</h3>\n<p>Her sayfa için ayrı başlık ve açıklama, anlamlı adresler (ör. /hizmetler/muhasebe), site haritası ve yapılandırılmış veri. Bunlar baştan doğru kurulmazsa sonradan düzeltmek daha zahmetlidir.</p>\n<h3>10. Yönetim paneli</h3>\n<p>Metinleri, fotoğrafları, hizmetleri ve duyuruları teknik bilgi gerekmeden kendinizin güncelleyebilmesi. Güncel olmayan bir site, ziyaretçiye \"bu firma hâlâ çalışıyor mu?\" sorusunu sordurur.</p>\n\n<h2>Güven ve yasal gereklilikler</h2>\n<h3>11. KVKK ve çerez metinleri</h3>\n<p>İletişim formuyla kişisel veri topluyorsanız aydınlatma metni; analiz veya reklam kodları kullanıyorsanız çerez onayı gerekir. Metinleri işinize göre bir hukukçuya kontrol ettirin.</p>\n<h3>12. Ölçüm</h3>\n<p>Google Search Console ve Google Analytics ile sitenizin kaç kişiye ulaştığını, hangi aramalarla bulunduğunuzu ve hangi sayfaların teklif getirdiğini takip edin. Ölçmediğiniz şeyi geliştiremezsiniz.</p>\n\n<h2>Yabancı müşterileriniz varsa</h2>\n<p>Yabancı müşterilerle çalışıyorsanız sitenin İngilizce sürümünü düşünün. Sürümler arasında doğru teknik bağlantılar (hreflang) kurulursa Google her ziyaretçiye kendi dilindeki sayfayı gösterir.</p>\n\n<h2>Kontrol listesi</h2>\n<ul>\n  <li>Ana sayfa ne yaptığınızı ilk ekranda anlatıyor</li>\n  <li>Her hizmetin ayrı sayfası var</li>\n  <li>Hakkımızda, referanslar ve SSS hazır</li>\n  <li>İletişim bilgileri her sayfadan bir tıkla ulaşılabilir</li>\n  <li>Site mobilde hızlı, SSL aktif</li>\n  <li>SEO altyapısı ve yönetim paneli var</li>\n  <li>KVKK/çerez metinleri ve ölçüm araçları kurulu</li>\n</ul>\n<p>Bu maddelerin tamamı <a href=\"{{url:/web-tasarim/kurumsal-web-sitesi}}\">Kurumsal Site</a> paketimizde baştan kurulu gelir. Mevcut sitenizde eksik olanları birlikte değerlendirmek isterseniz <a href=\"{{url:/iletisim}}\">bize yazın</a>.</p>', '', '', 'Kurumsal Web Sitesinde Olması Gerekenler (12 Madde)', '', 'İyi bir kurumsal web sitesinde hangi sayfalar ve özellikler olmalı? Güven veren, bulunabilen ve müşteri getiren bir site için 12 maddelik kontrol listesi.', '', 'draft', NULL, '2026-12-17 17:25:03'),
(8, 'seo-ajansi-secerken-dikkat-edilmesi-gerekenler', NULL, 'SEO', 'SEO ajansı seçerken dikkat edilmesi gerekenler', '', '\"En iyi SEO ajansı\" herkes için aynı değil. İşinize uygun ajansı seçmek için sormanız gereken sorular ve dikkat etmeniz gereken uyarı işaretleri.', '', '<p>SEO, sonuçları aylar içinde görülen ve dışarıdan bakınca ne yapıldığı kolayca anlaşılmayan bir iştir. Bu yüzden SEO ajansı seçmek, diğer hizmetleri seçmekten daha zordur. \"En iyi SEO ajansı\" herkes için aynı değildir; önemli olan işinizi anlayan, şeffaf çalışan ve ilerlemeyi ölçülebilir şekilde gösteren ekibi bulmaktır.</p>\n\n<h2>Uzak durmanız gereken vaatler</h2>\n<ul>\n  <li><strong>\"Google\'da ilk sıra garantisi\":</strong> Sıralamayı Google belirler; hiçbir firma belirli bir sırayı garanti edemez.</li>\n  <li><strong>\"Bir haftada sonuç\":</strong> Kalıcı SEO sonuçları genellikle aylar alır. Çok hızlı sonuç vaadi, kurallara aykırı yöntemlerin işareti olabilir.</li>\n  <li><strong>\"Binlerce backlink\":</strong> Toplu ve kalitesiz bağlantılar fayda yerine zarar getirebilir.</li>\n  <li><strong>\"Ne yaptığımız ticari sır\":</strong> Hangi işlerin yapıldığını açıklamayan bir çalışmanın değerini ölçemezsiniz.</li>\n</ul>\n\n<h2>Sormanız gereken sorular</h2>\n<h3>1. İlk ay ne yapacaksınız?</h3>\n<p>İyi bir ajans önce sitenizi analiz eder: teknik sorunlar, içerik eksikleri, rakipler ve hedef aramalar. Bu analizin sonucunu ve buna göre bir iş planını sizinle paylaşmalıdır.</p>\n<h3>2. Hangi aramaları hedefleyeceksiniz ve neden?</h3>\n<p>Hedef kelimeler sizin işinize gerçekten müşteri getirecek aramalar olmalı. Yüksek hacimli ama alakasız aramalarda görünmek, ziyaretçi sayısını artırır ama teklif getirmez.</p>\n<h3>3. Raporlarda neler olacak?</h3>\n<p>Aylık raporda en az şunları görmelisiniz: yapılan işler, hedef aramalardaki ilerleme, Google\'dan gelen ziyaretçi sayısı ve mümkünse bu ziyaretçilerden gelen talepler (form, telefon). Raporun verisi Google Search Console ve Analytics gibi sizin de erişebildiğiniz kaynaklardan gelmeli.</p>\n<h3>4. Siteme kim, ne tür değişiklikler yapacak?</h3>\n<p>SEO çoğu zaman sitede teknik düzenleme gerektirir. Ajansın bu değişiklikleri kendisinin mi yapacağı, yoksa sizin yazılımcınızdan mı isteyeceği baştan netleşmeli. Sitenin altyapısını (özel kodlu, WordPress vb.) bilen bir ekip işi hızlandırır.</p>\n<h3>5. Yerel SEO yapıyor musunuz?</h3>\n<p>Belirli bir bölgede hizmet veriyorsanız Google İşletme Profili ve harita sonuçları sizin için en az web sitesi kadar önemlidir. Ajansın bu konuda deneyimli olup olmadığını sorun.</p>\n<h3>6. Sözleşme ve çıkış koşulları neler?</h3>\n<p>Asgari süre, fiyat ve iptal koşulları yazılı olsun. Çalışma bittiğinde yapılan içeriklerin ve hesapların (Search Console, Analytics, İşletme Profili) sizde kalacağından emin olun. Bu hesapların sahibi her zaman siz olmalısınız; ajansa yalnızca erişim yetkisi verin.</p>\n\n<h2>Fiyatı nasıl değerlendirmeli?</h2>\n<p>SEO fiyatları; sitenin büyüklüğüne, sektördeki rekabete ve yapılacak işin kapsamına göre değişir. Çok düşük fiyatlı paketlerde genellikle yalnızca otomatik raporlar ya da toplu bağlantı çalışması yapılır. Fiyatı karşılaştırırken \"ayda kaç saat, hangi işler\" sorusunu sorun.</p>\n\n<h2>Referansları kontrol edin</h2>\n<p>Ajansın çalıştığı sitelerin Google\'daki durumuna kendiniz bakın. Mümkünse bir referans müşteriyle konuşup çalışma şekli ve iletişim hakkında bilgi alın.</p>\n\n<h2>Özet</h2>\n<ul>\n  <li>Garanti ve çok hızlı sonuç vaatlerinden uzak durun.</li>\n  <li>Analiz, iş planı ve aylık raporu baştan isteyin.</li>\n  <li>Hedef kelimelerin işinize müşteri getireceğinden emin olun.</li>\n  <li>Hesapların sahibi siz olun.</li>\n</ul>\n<p>Biz SEO çalışmasında sıralama garantisi vermiyor, yaptığımız işleri ve sonuçları her ay raporluyoruz. Aylık ve yıllık paket fiyatlarımız sitede yazılı: <a href=\"{{url:/seo}}\">SEO hizmeti</a>.</p>', '', '', 'SEO Ajansı Nasıl Seçilir? Dikkat Edilmesi Gerekenler', '', 'En iyi SEO ajansı hangisi? Doğru SEO firmasını seçmek için sormanız gereken sorular, raporlama, sözleşme ve uzak durmanız gereken vaatler.', '', 'draft', NULL, '2026-12-17 17:25:03');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `schema_migrations`
--

DROP TABLE IF EXISTS `schema_migrations`;
CREATE TABLE IF NOT EXISTS `schema_migrations` (
  `name` varchar(190) COLLATE utf8mb4_general_ci NOT NULL,
  `applied_at` datetime NOT NULL,
  PRIMARY KEY (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `schema_migrations`
--

INSERT INTO `schema_migrations` (`name`, `applied_at`) VALUES
('001_collation_general_ci.php', '2026-12-15 15:27:08'),
('002_media_fields.php', '2026-12-15 15:27:08'),
('003_faqs_by_language.php', '2026-12-15 15:27:08'),
('004_legacy_reference_images.php', '2026-12-15 15:27:08'),
('005_service_page_faqs.php', '2026-12-15 16:09:08'),
('006_first_blog_drafts.php', '2026-12-17 17:25:03'),
('007_message_attribution.php', '2026-12-17 17:25:03'),
('008_blog_drafts_2.php', '2026-12-17 17:25:03');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `settings`
--

DROP TABLE IF EXISTS `settings`;
CREATE TABLE IF NOT EXISTS `settings` (
  `k` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `v` text COLLATE utf8mb4_general_ci NOT NULL,
  PRIMARY KEY (`k`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `settings`
--

INSERT INTO `settings` (`k`, `v`) VALUES
('cookie_banner', '1'),
('db_migration', '008_blog_drafts_2.php'),
('db_migration_note', 'Veritabanı güncellendi: 006_first_blog_drafts.php, 007_message_attribution.php, 008_blog_drafts_2.php'),
('fx_enabled', '1'),
('site_address_en', 'Maltepe, Istanbul, Turkey'),
('site_address_tr', 'Maltepe, İstanbul'),
('site_email', 'alperenbayer@gmail.com'),
('site_phone', '0534 450 61 23'),
('site_phone_intl', '+905344506123'),
('site_whatsapp', '905344506123');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `site_references`
--

DROP TABLE IF EXISTS `site_references`;
CREATE TABLE IF NOT EXISTS `site_references` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `sort` int NOT NULL DEFAULT '0',
  `domain` varchar(190) COLLATE utf8mb4_general_ci NOT NULL,
  `url` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `sector_tr` varchar(190) COLLATE utf8mb4_general_ci NOT NULL DEFAULT '',
  `sector_en` varchar(190) COLLATE utf8mb4_general_ci NOT NULL DEFAULT '',
  `work_tr` varchar(190) COLLATE utf8mb4_general_ci NOT NULL DEFAULT '',
  `work_en` varchar(190) COLLATE utf8mb4_general_ci NOT NULL DEFAULT '',
  `description_tr` text COLLATE utf8mb4_general_ci,
  `description_en` text COLLATE utf8mb4_general_ci,
  `is_ecommerce` tinyint(1) NOT NULL DEFAULT '0',
  `image` varchar(255) COLLATE utf8mb4_general_ci NOT NULL DEFAULT '',
  `show_home` tinyint(1) NOT NULL DEFAULT '1',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `site_references`
--

INSERT INTO `site_references` (`id`, `sort`, `domain`, `url`, `sector_tr`, `sector_en`, `work_tr`, `work_en`, `description_tr`, `description_en`, `is_ecommerce`, `image`, `show_home`, `is_active`) VALUES
(1, 1, 'beykozcicekcilik.com', 'https://www.beykozcicekcilik.com/tr', 'Çiçekçilik', 'Florist', 'Tasarım + SEO + yerel SEO', 'Design + SEO + local SEO', NULL, NULL, 1, '', 1, 1),
(2, 2, 'beykozcelenk.com', 'https://www.beykozcelenk.com/tr', 'Çiçek / çelenk', 'Florist / wreaths', 'Tasarım + SEO + yerel SEO', 'Design + SEO + local SEO', NULL, NULL, 1, '', 1, 1),
(3, 3, 'rivacicek.com', 'https://rivacicek.com/', 'Çiçekçilik', 'Florist', 'Tasarım + SEO + yerel SEO', 'Design + SEO + local SEO', NULL, NULL, 1, '', 1, 1),
(4, 4, 'fethiyecicekevi.com', 'https://www.fethiyecicekevi.com/tr', 'Çiçekçilik', 'Florist', 'Tasarım + SEO + yerel SEO', 'Design + SEO + local SEO', NULL, NULL, 1, '', 1, 1),
(5, 5, 'crealizyum.com', 'https://crealizyum.com/', 'Kurumsal eğitim ve danışmanlık', 'Corporate training and consulting', 'Tasarım + SEO', 'Design + SEO', NULL, NULL, 0, '', 1, 1),
(6, 6, 'turperesttransfer.com', 'https://www.turperesttransfer.com/', 'Transfer / turizm', 'Transfer / tourism', 'Tasarım + SEO', 'Design + SEO', '', '', 0, 'de3ecf600d2dd245.webp', 1, 1);

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `email` varchar(190) COLLATE utf8mb4_general_ci NOT NULL,
  `password_hash` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `name` varchar(120) COLLATE utf8mb4_general_ci NOT NULL DEFAULT '',
  `created_at` datetime NOT NULL,
  `last_login_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `users`
--

INSERT INTO `users` (`id`, `email`, `password_hash`, `name`, `created_at`, `last_login_at`) VALUES
(1, 'alperenbayer@gmail.com', '$2y$10$A9q1u947gtdstWz6vtKfSe6y1fPBHkilltrZHCV8Jn16iPntYDqc6', 'Alperen', '2026-12-15 01:50:53', '2026-12-15 01:51:06');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

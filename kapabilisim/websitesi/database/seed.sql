-- KAPA Bilişim — başlangıç içerikleri (tekrar çalıştırılırsa mevcut kayıtlar korunur)
SET NAMES utf8mb4 COLLATE utf8mb4_general_ci;

INSERT IGNORE INTO settings (k, v) VALUES
('site_phone', '0534 450 61 23'),
('site_phone_intl', '+905344506123'),
('site_whatsapp', '905344506123'),
('site_email', 'alperenbayer@gmail.com'),
('site_address_tr', 'Maltepe, İstanbul'),
('site_address_en', 'Maltepe, Istanbul, Turkey'),
('fx_enabled', '1'),
('cookie_banner', '1');

-- Web sitesi planları
INSERT IGNORE INTO plans (grp, code, sort, name_tr, name_en, audience_tr, audience_en, price, price_from, meta_tr, meta_en, features_tr, features_en, note_tr, note_en, highlight) VALUES
('web', 'kisisel', 1, 'Kişisel Site', 'Personal Website',
 'Serbest çalışan, danışman, sanatçı, doktor, avukat.', 'Freelancers, consultants, artists, doctors, lawyers.',
 25000, 0, '~12 gün · 3 revizyon', '~12 days · 3 revision rounds',
 '5 sayfa, 1 dil\nBlog ve portfolyo modülü\nYönetim paneli\nTemel teknik SEO altyapısı\nİletişim formu, WhatsApp butonu',
 '5 pages, 1 language\nBlog and portfolio\nAdmin panel\nTechnical SEO basics\nContact form, WhatsApp button',
 'Ekstra sayfa talebiniz varsa lütfen bize iletin. Sayfanın içeriğine ve işlevine göre sayfa başına 2.000 – 5.000 TL ek ücret uygulanır.',
 'Extra pages cost 2,000 – 5,000 TRY each, depending on content and functionality.', 0),
('web', 'kurumsal', 2, 'Kurumsal Site', 'Business Website',
 'Şirketler, KOBİ''ler, hizmet işletmeleri.', 'Companies, SMEs, service businesses.',
 45000, 1, '~17 gün · 5 revizyon', '~17 days · 5 revision rounds',
 'Sınırsız sayfa ve hizmet (panelden)\n2 dil: Türkçe + İngilizce\nBlog, referans ve SSS modülleri\nHarita ve birden fazla şube/adres desteği\nSearch Console + Analytics kurulumu',
 'Unlimited pages and services\nTurkish + English\nBlog, references, FAQ\nMap and multiple locations\nSearch Console + Analytics setup',
 '', '', 1),
('web', 'eticaret', 3, 'E-ticaret Sitesi', 'E-commerce Website',
 'Online ürün satmak isteyen işletmeler.', 'Businesses selling online.',
 100000, 1, '~27 gün · 5 revizyon', '~27 days · 5 revision rounds',
 'Kurumsal Site''nin tüm özellikleri\nÜrün, kategori, varyant ve stok yönetimi\nSepet, üyelik, sipariş takibi\nSeçtiğiniz sanal POS ile kredi kartı\nKupon ve kargo ayarları\nÜrünlerinizin Google Alışveriş''te görünmesi için otomatik ürün listesi',
 'Everything in Business\nProducts, variants, stock\nCart, accounts, order tracking\nTurkish virtual POS of your choice\nCoupons and shipping settings\nAutomatic product feed for Google Shopping',
 'Aylık kira yok, satış komisyonu yok. Site sizin.', 'No monthly fee, no commission. The store is yours.', 0);

-- Bakım paketleri
INSERT IGNORE INTO plans (grp, code, sort, name_tr, name_en, price, period_tr, period_en, price_alt, price_other, meta_tr, meta_en, features_tr, features_en, highlight) VALUES
('maintenance', 'temel-bakim', 1, 'Temel Bakım', 'Basic Maintenance', 25000, '/ yıl', '/ year', NULL, NULL,
 'KAPA''dan site yaptıranlara ilk yıl ücretsiz', 'Free for the first year with our websites',
 'Alan adı + hosting yenileme (bedeli dahil)\nGüncellemeler, yedekleme, güvenlik takibi\nSite çökerse müdahale\nİçerik değişikliklerini panelden siz yaparsınız',
 'Domain + hosting renewal (fee included)\nUpdates, backups, security monitoring\nIntervention if the site goes down\nYou edit content in the admin panel', 0),
('maintenance', 'tam-destek', 2, 'Tam Destek', 'Full Support', 8000, '/ ay', '/ month', 80000, 10000,
 'veya yıllık 80.000 TL · KAPA müşterilerine', 'or 80,000 TRY / year · for our website clients',
 'Temel Bakım''ın tamamı\nİçerik ve tasarım değişiklikleri ekstra ücretsiz\nHata düzeltme ve küçük geliştirmeler\nAnlık dönüş',
 'Everything in Basic Maintenance\nContent and design changes at no extra cost\nBug fixes and small improvements\nInstant response', 1);

-- SEO paketleri
INSERT IGNORE INTO plans (grp, code, sort, name_tr, name_en, price, period_tr, period_en, price_alt, meta_tr, meta_en) VALUES
('seo', 'seo-aylik', 1, 'SEO (aylık)', 'SEO (monthly)', 10000, '/ ay', '/ month', NULL, 'Aylık rapor dahil', 'Monthly report included'),
('seo', 'seo-yillik', 2, 'SEO (yıllık)', 'SEO (yearly)', 100000, '/ yıl', '/ year', NULL, 'Aylığa göre 20.000 TL avantajlı', 'Save 20,000 TRY compared to monthly');

-- Referanslar
INSERT IGNORE INTO site_references (id, sort, domain, url, sector_tr, sector_en, work_tr, work_en, is_ecommerce) VALUES
(1, 1, 'beykozcicekcilik.com', 'https://www.beykozcicekcilik.com/tr', 'Çiçekçilik', 'Florist', 'Tasarım + SEO + yerel SEO', 'Design + SEO + local SEO', 1),
(2, 2, 'beykozcelenk.com', 'https://www.beykozcelenk.com/tr', 'Çiçek / çelenk', 'Florist / wreaths', 'Tasarım + SEO + yerel SEO', 'Design + SEO + local SEO', 1),
(3, 3, 'rivacicek.com', 'https://rivacicek.com/', 'Çiçekçilik', 'Florist', 'Tasarım + SEO + yerel SEO', 'Design + SEO + local SEO', 1),
(4, 4, 'fethiyecicekevi.com', 'https://www.fethiyecicekevi.com/tr', 'Çiçekçilik', 'Florist', 'Tasarım + SEO + yerel SEO', 'Design + SEO + local SEO', 1),
(5, 5, 'crealizyum.com', 'https://crealizyum.com/', 'Kurumsal eğitim ve danışmanlık', 'Corporate training and consulting', 'Tasarım + SEO', 'Design + SEO', 0),
(6, 6, 'turperesttransfer.com', 'https://www.turperesttransfer.com/', 'Transfer / turizm', 'Transfer / tourism', 'Tasarım + SEO', 'Design + SEO', 0);

-- Sık sorulan sorular
INSERT INTO faqs (page_key, lang, sort, question, answer) VALUES
('home', 'tr', 1, 'Google''da 1. sırayı garanti ediyor musunuz?', 'Hayır. Google''ın sıralama kararlarını hiçbir firma garanti edemez. Doğru yöntemlerle görünürlüğünüzü artırmayı ve ilerlemeyi aylık raporlarla göstermeyi taahhüt ederiz.'),
('home', 'tr', 2, 'Web sitem ne kadar sürede hazır olur?', 'Taslak tasarım yaklaşık 7 günde hazırlanır. Onayınızdan sonraki geliştirme süresi Kişisel Site''de yaklaşık 5, Kurumsal Site''de 10, E-ticaret Sitesi''nde 20 gündür.'),
('home', 'tr', 3, 'Alan adı kimin adına kayıtlı olacak?', 'Alan adı sizin adınıza satın alınır. Siteniz ve alan adınız her zaman size aittir.'),
('home', 'tr', 4, 'İkinci yıldan itibaren ne olacak?', 'Yıllık 25.000 TL''lik Temel Bakım ile alan adı, hosting ve bakım devam eder. Yenilemeleri biz yaparız. Paketi yenilemezseniz yenileme tarihinden önce sizi arayıp hatırlatırız.'),
('web', 'tr', 1, 'Hangi planı seçmeliyim?', 'Kendinizi veya işinizi tanıtmak için Kişisel Site, şirket olarak hizmetlerinizi anlatmak için Kurumsal Site, online satış için E-ticaret Sitesi uygundur. Emin değilseniz arayın, birlikte karar verelim.'),
('web', 'tr', 2, 'E-ticaret sitesi için aylık kira veya komisyon ödeyecek miyim?', 'Hayır. Site size aittir. Yalnızca kullandığınız sanal POS''un kendi işlem komisyonu geçerlidir.'),
('web', 'tr', 3, 'Planımı sonradan yükseltebilir miyim?', 'Evet. Örneğin Kurumsal Site''nize sonradan mağaza ekleyebiliriz. Aradaki fark üzerinden fiyatlandırılır.'),
('web', 'tr', 4, 'Ödemeyi nasıl yapabilirim?', 'Havale veya EFT ile ödeme yapabilirsiniz.'),
('pricing', 'tr', 1, 'Web tasarım fiyatları neden bu kadar farklı?', 'Piyasada birkaç bin liradan yüz bin liranın üzerine kadar teklif görebilirsiniz. Fark; hazır tema mı özel kod mu kullanıldığından, bakımın, hostingin ve SEO altyapısının dahil olup olmamasından gelir. Bizim fiyatlarımıza ilk yıl alan adı, hosting ve bakım dahildir.'),
('pricing', 'tr', 2, 'Fiyatlara KDV dahil mi?', 'Evet, tüm fiyatlarımız KDV dahildir.'),
('pricing', 'tr', 3, 'Ödemeyi nasıl yapabilirim?', 'Havale veya EFT ile.'),
('home', 'en', 1, 'How do we communicate?', 'By email. Send us your project details and we will reply with our questions and a written proposal.'),
('home', 'en', 2, 'Where are you based?', 'In Maltepe, on the Asian side of Istanbul. We work with companies across Turkey and abroad, mostly remotely.'),
('home', 'en', 3, 'How do we pay?', 'By bank transfer (EFT/wire). All prices include Turkish VAT (KDV).'),
('web', 'en', 1, 'Which plan is right for us?', 'Personal Website for individuals and freelancers, Business Website for companies presenting their services in Turkish and English, E-commerce Website for selling online.'),
('web', 'en', 2, 'Why does the price say "from"?', 'The number of pages and special modules affect the final price. You get a fixed quote after our first meeting.'),
('web', 'en', 3, 'What happens after the first year?', 'Basic Maintenance continues at 25,000 TRY per year, covering domain, hosting, updates and backups.'),
('pricing', 'en', 1, 'Are prices fixed?', 'Prices marked "from" depend on scope. You get a fixed written quote before any work starts.'),
('pricing', 'en', 2, 'Is VAT included?', 'Yes. All prices include Turkish VAT (KDV).'),
('pricing', 'en', 3, 'How do we pay?', 'By bank transfer (EFT/wire).');

-- Sayfa başlık ve açıklamaları (SEO)
INSERT IGNORE INTO pages_meta (page_key, title_tr, title_en, description_tr, description_en) VALUES
('home', 'İstanbul Web Tasarım ve SEO | KAPA Bilişim', 'Web Design Istanbul for International Businesses | KAPA Bilişim',
 'İşletmenize özel PHP ile kodlanan, hızlı, mobil uyumlu ve SEO altyapısı hazır web siteleri. Maltepe, İstanbul. Fiyatlar KDV dahil ve sitede.',
 'Custom-coded websites, SEO and maintenance for international businesses in Turkey. Bilingual sites, KVKK pages included. Based in Istanbul.'),
('web', 'Web Sitesi Tasarımı: Kişisel, Kurumsal, E-ticaret Planları | KAPA Bilişim', 'Website Development in Turkey: Plans and Prices | KAPA Bilişim',
 'Kişisel site 25.000 TL, kurumsal site 45.000 TL''den, e-ticaret sitesi 100.000 TL''den. İlk yıl alan adı, hosting ve bakım dahil.',
 'Personal, business and e-commerce websites, custom-coded. Domain, hosting and maintenance included for the first year.'),
('pricing', 'Web Tasarım Fiyatları 2026 | KAPA Bilişim', 'Website Design Cost in Turkey | KAPA Bilişim',
 'Web tasarım, SEO ve bakım fiyatlarımız KDV dahil olarak tek sayfada. Kişisel site 25.000 TL, kurumsal site 45.000 TL''den başlayan fiyatlarla.',
 'All our prices on one page, in Turkish lira with approximate euro and dollar amounts. Turkish VAT included.'),
('contact', 'İletişim ve Teklif | KAPA Bilişim', 'Contact | KAPA Bilişim',
 'Projenizi anlatın, size dönelim. Telefon, WhatsApp ve e-posta ile ulaşabilirsiniz. Maltepe, İstanbul.',
 'Tell us about your project by email and we will get back to you with a written proposal.');

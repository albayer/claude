<?php
/**
 * Hizmet sayfalarının sık sorulan soruları (tasarım taslağındaki metinler).
 * Sayfada hiç soru yoksa eklenir; admin'de düzenlediğiniz sorulara dokunmaz.
 */
return function (PDO $pdo): void {
    $faqs = [
        'personal' => ['tr' => [
            ['Sonradan sayfa ekleyebilir miyim?', 'Evet. Sayfa başına 2.000 – 5.000 TL ek ücretle eklenir. Çok sayfaya ihtiyacınız olursa Kurumsal Site daha uygun olabilir.'],
            ['Blog yazılarımı kendim yazabilir miyim?', 'Evet. Yönetim panelinden istediğiniz kadar yazı ekleyebilirsiniz.'],
            ['İkinci yıldan itibaren ne olacak?', "Yıllık 25.000 TL'lik Temel Bakım ile alan adı, hosting ve bakım devam eder. Yenilemezseniz yenileme tarihinden önce sizi arayıp hatırlatırız."],
        ]],
        'business' => ['tr' => [
            ['Fiyat neden "başlayan" olarak belirtiliyor?', 'Sayfa sayısı ve özel modüller (rezervasyon, teklif formu gibi) fiyatı etkiler. Görüşmeden sonra net fiyat verilir.'],
            ['İngilizce içerikleri kim hazırlıyor?', 'İngilizce çeviriler, yönetim paneline bağlanan DeepL ile yapılır. Bunun için adınıza ücretsiz bir DeepL API hesabı açılır. Ücretsiz hesabın aylık 500.000 karakter çeviri sınırı vardır; bu sınır çoğu kurumsal site için yeterlidir. Çevirileri panelden kontrol edip düzeltebilirsiniz.'],
            ['Sonradan mağaza ekleyebilir miyim?', "Evet. Kurumsal Site'nize sonradan mağaza ekleyebiliriz. Aradaki fark üzerinden fiyatlandırılır."],
            ['İkinci yıldan itibaren ne olacak?', "Yıllık 25.000 TL'lik Temel Bakım ile alan adı, hosting ve bakım devam eder. Yenilemezseniz yenileme tarihinden önce sizi arayıp hatırlatırız."],
        ]],
        'ecommerce' => [
            'tr' => [
                ['Aylık kira veya komisyon ödeyecek miyim?', "Hayır. Site size aittir. Yalnızca kullandığınız sanal POS'un kendi işlem komisyonu geçerlidir."],
                ['Fiyat neden "başlayan" olarak belirtiliyor?', 'Ürün sayısı, özel alanlar ve entegrasyonlar fiyatı etkiler. Görüşmeden sonra net fiyat verilir.'],
                ["Sanal POS'u kim açıyor?", 'Hangi sağlayıcıyla çalışmak isterseniz hesabı siz açarsınız, entegrasyonu biz yaparız.'],
            ],
            'en' => [
                ['Will I pay a monthly fee or commission?', "No. The store belongs to you. Only your payment provider's own transaction fee applies."],
                ['Why does the price say "from"?', 'The number of products, custom fields and integrations affect the price. You get a fixed quote after we talk.'],
                ['Who opens the virtual POS account?', 'You open an account with the payment provider you choose (for example iyzico, PayTR or your bank). We do the integration.'],
            ],
        ],
        'seo' => [
            'tr' => [
                ["SEO'nun sonuçlarını ne zaman görürüm?", 'Teknik düzeltmelerin etkisi birkaç hafta içinde görülmeye başlayabilir. Kalıcı sıralama artışları sektörün rekabetine göre genellikle 3-6 ay sürer.'],
                ['Sitemi başka bir firma yaptı, yine de çalışabilir misiniz?', 'Evet. Özel kodlanmış veya WordPress, mevcut sitenizi analiz eder, altyapısına uygun çalışırız.'],
                ['Aylık ve yıllık paket arasındaki fark nedir?', 'İçerik aynıdır. Yıllık pakette toplam 20.000 TL avantaj sağlarsınız.'],
            ],
            'en' => [
                ['When will I see results?', 'Technical fixes can show an effect within a few weeks. Lasting ranking improvements usually take 3–6 months, depending on competition.'],
                ['Another company built my website. Can you still work on it?', 'Yes. We work on custom-coded and WordPress sites and adapt to the existing setup.'],
            ],
        ],
        'software' => ['tr' => [
            ['Kaynak kod bana mı ait olacak?', 'Evet. Kaynak kod size teslim edilir.'],
            ['Fiyat nasıl belirleniyor?', 'İhtiyaç analizinden sonra proje bazlı teklif verilir.'],
        ], 'en' => [
            ['Will I own the source code?', 'Yes. The source code is delivered to you.'],
            ['How is the price set?', 'Each project is quoted after a needs analysis.'],
        ]],
        'bugfix' => ['tr' => [
            ['WordPress sitelerde de çalışıyor musunuz?', 'Evet. Özel PHP ile yazılmış sitelerde de WordPress sitelerde de sorunu tespit edip gideririz.'],
            ['Ne kadar sürede düzeltiyorsunuz?', 'Sorunun büyüklüğüne göre aynı gün veya birkaç gün içinde.'],
        ]],
        'support' => ['tr' => [
            ['Sitemi başka firma yaptı, destek alabilir miyim?', "Evet. Özel PHP ve WordPress sitelere destek veriyoruz. Tam Destek bu durumda aylık 10.000 TL veya yıllık 100.000 TL'dir."],
            ['Paketi almazsam alan adım ne olacak?', 'Alan adı sizin adınızadır. Yenileme tarihinden önce sizi arayıp hatırlatırız, yenilemeyi siz yaparsınız.'],
        ], 'en' => [
            ['Another company built my website. Can you maintain it?', 'Yes. We maintain custom PHP and WordPress sites. In that case Full Support is 10,000 TRY per month or 100,000 TRY per year.'],
            ['What happens to my domain if I do not take a package?', 'The domain is registered in your name. We remind you before the renewal date and you renew it yourself.'],
        ]],
        'anadolu' => ['tr' => [
            ['Yüz yüze nerede görüşüyoruz?', "Anadolu Yakası'nda bir kahve eşliğinde buluşuyoruz. İsterseniz iş yerinize de geliriz."],
            ["Anadolu Yakası dışındaysam çalışabilir miyiz?", 'Evet. Türkiye geneli ve yurt dışına uzaktan, online toplantılarla hizmet veriyoruz.'],
        ]],
    ];

    $count = $pdo->prepare('SELECT COUNT(*) FROM faqs WHERE page_key = ? AND lang = ?');
    $ins   = $pdo->prepare('INSERT INTO faqs (page_key, lang, sort, question, answer, is_active) VALUES (?, ?, ?, ?, ?, 1)');
    foreach ($faqs as $page => $byLang) {
        foreach ($byLang as $lang => $rows) {
            $count->execute([$page, $lang]);
            if ((int) $count->fetchColumn() > 0) {
                continue;
            }
            foreach ($rows as $i => [$q, $a]) {
                $ins->execute([$page, $lang, $i + 1, $q, $a]);
            }
        }
    }
};

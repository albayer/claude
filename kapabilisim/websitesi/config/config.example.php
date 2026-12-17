<?php
/**
 * KAPA Bilişim — yapılandırma örneği
 *
 * KURULUM: Bu dosyayı aynı klasöre "config.php" adıyla kopyalayın ve değerleri düzenleyin.
 * config.php git'e eklenmez. Şifre ve anahtarları bu örnek dosyaya yazmayın.
 *
 * API anahtarları (DeepL, EVDS) ve takip kodları (GA4, GTM, Pixel) burada DEĞİL,
 * admin paneli > Ayarlar > Entegrasyonlar bölümünden girilir.
 */
return [
    'db' => [
        'host'    => 'localhost',
        'port'    => 3306,
        'name'    => 'kapabilisim',
        'user'    => 'root',
        'pass'    => '',
        'charset' => 'utf8mb4',
        'collation' => 'utf8mb4_general_ci',
    ],

    // Sitenin tam adresi, sonunda "/" olmadan.
    // Yerel (WAMP): http://localhost/claude/kapabilisim/websitesi
    // Canlı:        https://www.kapabilisim.com
    'base_url' => 'http://localhost/claude/kapabilisim/websitesi',

    // Geliştirme sırasında true, canlıda MUTLAKA false.
    'debug' => true,

    'default_lang' => 'tr',
    'timezone'     => 'Europe/Istanbul',
];

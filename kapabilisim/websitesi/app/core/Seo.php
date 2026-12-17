<?php
/**
 * SEO yardımcıları: sayfa kayıtları, başlık/açıklama, canonical, hreflang, JSON-LD.
 * Başlık ve açıklamalar admin panelinden (pages_meta tablosu) düzenlenebilir.
 */
final class Seo
{
    /**
     * Sitedeki sayfalar ve her dildeki yolları.
     * Yeni sayfa eklerken buraya da ekleyin (sitemap ve hreflang buradan üretilir).
     */
    public const PAGES = [
        'home'    => ['tr' => '/',            'en' => '/en'],
        'web'     => ['tr' => '/web-tasarim', 'en' => '/en/web-design'],
        'pricing' => ['tr' => '/fiyatlar',    'en' => '/en/pricing'],
        'personal'  => ['tr' => '/web-tasarim/kisisel-web-sitesi'],
        'business'  => ['tr' => '/web-tasarim/kurumsal-web-sitesi'],
        'ecommerce' => ['tr' => '/web-tasarim/e-ticaret-sitesi', 'en' => '/en/ecommerce-website'],
        'seo'       => ['tr' => '/seo',             'en' => '/en/seo-services'],
        'software'  => ['tr' => '/ozel-yazilim',    'en' => '/en/custom-software'],
        'bugfix'    => ['tr' => '/web-sitesi-hata-duzeltme'],
        'support'   => ['tr' => '/teknik-destek',   'en' => '/en/website-maintenance'],
        'anadolu'   => ['tr' => '/anadolu-yakasi-web-tasarim'],
        'about'     => ['tr' => '/hakkimizda',      'en' => '/en/about'],
        'references' => ['tr' => '/referanslar', 'en' => '/en/references'],
        'blog'    => ['tr' => '/blog',        'en' => '/en/blog'],
        'contact' => ['tr' => '/iletisim',    'en' => '/en/contact'],
        'kvkk'    => ['tr' => '/kvkk-aydinlatma-metni'],
        'privacy' => ['tr' => '/gizlilik-politikasi', 'en' => '/en/privacy-policy'],
        'cookies' => ['tr' => '/cerez-politikasi',    'en' => '/en/cookie-policy'],
    ];

    /** Admin panelinde görünen sayfa adları */
    public const NAMES = [
        'home' => 'Ana sayfa', 'web' => 'Web Tasarım (planlar)', 'pricing' => 'Fiyatlar',
        'personal' => 'Kişisel Site', 'business' => 'Kurumsal Site', 'ecommerce' => 'E-ticaret Sitesi',
        'seo' => 'SEO', 'software' => 'Özel Yazılım', 'bugfix' => 'Hata Düzeltme', 'support' => 'Teknik Destek',
        'anadolu' => 'Anadolu Yakası', 'about' => 'Hakkımızda', 'references' => 'Referanslar', 'blog' => 'Blog',
        'contact' => 'İletişim', 'kvkk' => 'KVKK aydınlatma metni', 'privacy' => 'Gizlilik politikası', 'cookies' => 'Çerez politikası',
    ];

    /** Blog yazısı gibi PAGES dışındaki sayfaların dil adresleri */
    private static ?array $paths = null;
    private static string $image = '';
    private static string $ogType = 'website';

    private static string $key = '';
    private static array $meta = ['title' => '', 'description' => ''];
    private static array $jsonLd = [];
    private static bool $noindex = false;

    public static function page(string $key, string $defaultTitle, string $defaultDescription): void
    {
        self::$key = $key;
        $lang = Lang::current();
        $row  = null;
        try {
            $row = Database::one('SELECT * FROM pages_meta WHERE page_key = ?', [$key]);
        } catch (Throwable $e) {
            // tablo yoksa varsayılanlar kullanılır
        }
        self::$meta = [
            'title'       => ($row['title_' . $lang] ?? '') ?: $defaultTitle,
            'description' => ($row['description_' . $lang] ?? '') ?: $defaultDescription,
        ];
    }

    public static function noindex(): void
    {
        self::$noindex = true;
    }

    public static function title(): string
    {
        return self::$meta['title'] ?: 'KAPA Bilişim';
    }

    public static function key(): string
    {
        return self::$key;
    }

    public static function pathFor(string $key, string $lang): ?string
    {
        return self::PAGES[$key][$lang] ?? null;
    }

    /** Dinamik sayfa: Seo::paths(['tr' => '/blog/x', 'en' => '/en/blog/y']) */
    public static function paths(array $paths): void
    {
        self::$paths = array_filter($paths);
    }

    /** Geçerli sayfanın dil adresleri */
    public static function currentPaths(): array
    {
        if (self::$paths !== null) {
            return self::$paths;
        }
        return self::PAGES[self::$key] ?? [];
    }

    /** Dil değiştiricinin gideceği adres: sayfanın çevirisi yoksa null */
    public static function alternatePath(string $lang): ?string
    {
        return self::currentPaths()[$lang] ?? null;
    }

    public static function image(string $absoluteUrl, string $type = 'website'): void
    {
        self::$image  = $absoluteUrl;
        self::$ogType = $type;
    }

    public static function addJsonLd(array $data): void
    {
        self::$jsonLd[] = $data;
    }

    /** <head> içine basılacak etiketler */
    public static function head(): string
    {
        $lang = Lang::current();
        $out  = [];
        $out[] = '<title>' . e(self::title()) . '</title>';
        if (self::$meta['description'] !== '') {
            $out[] = '<meta name="description" content="' . e(self::$meta['description']) . '">';
        }
        if (self::$noindex) {
            $out[] = '<meta name="robots" content="noindex, nofollow">';
        }
        $paths = self::currentPaths();
        if (isset($paths[$lang])) {
            $out[] = '<link rel="canonical" href="' . e(absolute_url($paths[$lang])) . '">';
            if (count($paths) > 1) {
                foreach ($paths as $l => $path) {
                    $out[] = '<link rel="alternate" hreflang="' . $l . '" href="' . e(absolute_url($path)) . '">';
                }
                $out[] = '<link rel="alternate" hreflang="x-default" href="' . e(absolute_url($paths['tr'] ?? $paths[$lang])) . '">';
            }
            $out[] = '<meta property="og:url" content="' . e(absolute_url($paths[$lang])) . '">';
        }
        $image = self::$image;
        if ($image === '' && ($og = Settings::get('og_image')) !== '') {
            $image = Upload::absoluteUrl('brand', $og);
        }
        if ($image !== '') {
            $out[] = '<meta property="og:image" content="' . e($image) . '">';
            $out[] = '<meta name="twitter:card" content="summary_large_image">';
        }
        $favicon = Settings::get('favicon');
        if ($favicon !== '') {
            $out[] = '<link rel="icon" href="' . e(Upload::url('brand', $favicon)) . '">';
        }
        $out[] = '<meta property="og:type" content="' . e(self::$ogType) . '">';
        $out[] = '<meta property="og:title" content="' . e(self::title()) . '">';
        $out[] = '<meta property="og:description" content="' . e(self::$meta['description']) . '">';
        $out[] = '<meta property="og:locale" content="' . ($lang === 'en' ? 'en_US' : 'tr_TR') . '">';

        $gsc = Settings::get('gsc_verification');
        if ($gsc !== '') {
            $out[] = '<meta name="google-site-verification" content="' . e($gsc) . '">';
        }

        foreach (self::$jsonLd as $data) {
            $out[] = '<script type="application/ld+json">' . json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . '</script>';
        }
        return implode("\n", $out) . "\n";
    }

    /** İşletme bilgisi (her sayfada) */
    public static function organization(): array
    {
        return [
            '@context'  => 'https://schema.org',
            '@type'     => 'ProfessionalService',
            'name'      => 'KAPA Bilişim',
            'url'       => absolute_url('/'),
            'telephone' => Settings::get('site_phone_intl', '+905344506123'),
            'email'     => Settings::get('site_email'),
            'address'   => [
                '@type'           => 'PostalAddress',
                'addressLocality' => 'Maltepe',
                'addressRegion'   => 'İstanbul',
                'addressCountry'  => 'TR',
            ],
            'areaServed' => ['TR', 'Worldwide'],
        ];
    }

    /** Hizmet sayfaları için Service yapılandırılmış verisi */
    public static function service(string $name, string $description): array
    {
        return [
            '@context'    => 'https://schema.org',
            '@type'       => 'Service',
            'name'        => $name,
            'description' => $description,
            'provider'    => ['@type' => 'ProfessionalService', 'name' => 'KAPA Bilişim', 'url' => absolute_url('/')],
            'areaServed'  => ['@type' => 'Country', 'name' => 'Türkiye'],
        ];
    }

    public static function faq(array $faqs): ?array
    {
        if (!$faqs) {
            return null;
        }
        return [
            '@context'   => 'https://schema.org',
            '@type'      => 'FAQPage',
            'mainEntity' => array_map(fn ($f) => [
                '@type'          => 'Question',
                'name'           => $f['question'],
                'acceptedAnswer' => ['@type' => 'Answer', 'text' => (string) $f['answer']],
            ], $faqs),
        ];
    }

    public static function breadcrumb(array $items): array
    {
        $list = [];
        $i = 1;
        foreach ($items as $name => $path) {
            $list[] = ['@type' => 'ListItem', 'position' => $i++, 'name' => $name, 'item' => absolute_url($path)];
        }
        return ['@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => $list];
    }
}

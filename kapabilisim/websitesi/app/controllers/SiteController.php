<?php
/**
 * Genel sayfalar.
 * İçerik metinleri şablonlarda (templates/pages/*.tr.php / *.en.php),
 * fiyat, SSS ve referanslar veritabanında.
 */
final class SiteController
{
    private static function view(string $page, array $data = []): void
    {
        $lang = Lang::current();
        Seo::addJsonLd(Seo::organization());
        View::render("pages/$page.$lang", $data);
    }

    public static function home(): void
    {
        $en = Lang::is('en');
        Seo::page('home',
            $en ? 'Web Design Istanbul for International Businesses | KAPA Bilişim' : 'İstanbul Web Tasarım ve SEO | KAPA Bilişim',
            $en ? 'Custom-coded websites, SEO and maintenance for international businesses in Turkey.' : 'İşletmenize özel kodlanan, hızlı ve SEO altyapısı hazır web siteleri. Maltepe, İstanbul.'
        );
        $faqs = self::faqsFor('home');
        if ($ld = Seo::faq($faqs)) {
            Seo::addJsonLd($ld);
        }
        self::view('home', [
            'plans'      => Content::plans('web'),
            'references' => Content::references($en ? 3 : 6, true),
            'faqs'       => $faqs,
        ]);
    }

    public static function plans(): void
    {
        $en = Lang::is('en');
        Seo::page('web',
            $en ? 'Website Development in Turkey: Plans and Prices | KAPA Bilişim' : 'Web Sitesi Tasarımı: Planlar | KAPA Bilişim',
            $en ? 'Personal, business and e-commerce websites, custom-coded.' : 'Kişisel, kurumsal ve e-ticaret siteleri. İlk yıl alan adı, hosting ve bakım dahil.'
        );
        $faqs = self::faqsFor('web');
        if ($ld = Seo::faq($faqs)) {
            Seo::addJsonLd($ld);
        }
        Seo::addJsonLd(Seo::breadcrumb([
            $en ? 'Home' : 'Ana sayfa'   => Seo::pathFor('home', Lang::current()),
            $en ? 'Web Design' : 'Web Tasarım' => Seo::pathFor('web', Lang::current()),
        ]));
        self::view('plans', [
            'plans'       => Content::plans('web'),
            'maintenance' => Content::plans('maintenance'),
            'faqs'        => $faqs,
        ]);
    }

    public static function pricing(): void
    {
        $en = Lang::is('en');
        Seo::page('pricing',
            $en ? 'Website Design Cost in Turkey | KAPA Bilişim' : 'Web Tasarım Fiyatları | KAPA Bilişim',
            $en ? 'All our prices on one page.' : 'Web tasarım, SEO ve bakım fiyatlarımız KDV dahil olarak tek sayfada.'
        );
        $faqs = self::faqsFor('pricing');
        if ($ld = Seo::faq($faqs)) {
            Seo::addJsonLd($ld);
        }
        self::view('pricing', [
            'plans'       => Content::plans('web'),
            'maintenance' => Content::plans('maintenance'),
            'seo'         => Content::plans('seo'),
            'faqs'        => $faqs,
        ]);
    }

    public static function references(): void
    {
        $en = Lang::is('en');
        Seo::page('references',
            $en ? 'Our Work: Websites We Built | KAPA Bilişim' : 'Referanslar: Yaptığımız Web Siteleri | KAPA Bilişim',
            $en ? 'E-commerce and business websites we designed, coded and optimised for search.' : 'Tasarımını, yazılımını ve SEO çalışmasını yaptığımız e-ticaret ve kurumsal siteler.'
        );
        Seo::addJsonLd(Seo::breadcrumb([
            t('breadcrumb.home') => Seo::pathFor('home', Lang::current()),
            t('nav.references')  => Seo::pathFor('references', Lang::current()),
        ]));
        self::view('references', ['references' => Content::references()]);
    }

    public static function blog(): void
    {
        $en = Lang::is('en');
        Seo::page('blog',
            $en ? 'Blog: Websites, SEO and Software | KAPA Bilişim' : 'Blog: Web Tasarım, SEO ve Yazılım | KAPA Bilişim',
            $en ? 'Practical articles on websites, SEO and software for businesses.' : 'İşletmeler için web sitesi, SEO ve yazılım üzerine pratik yazılar.'
        );
        Seo::addJsonLd(Seo::breadcrumb([
            t('breadcrumb.home') => Seo::pathFor('home', Lang::current()),
            'Blog'               => Seo::pathFor('blog', Lang::current()),
        ]));
        self::view('blog', ['posts' => Content::posts()]);
    }

    public static function post(string $slug): void
    {
        $en   = Lang::is('en');
        // Giriş yapmış admin taslakları ve ileri tarihli yazıları önizleyebilir
        $post = Content::post($slug, Auth::check());
        if (!$post) {
            not_found();
        }
        $preview = $post['status'] !== 'published' || !$post['published_at'] || strtotime((string) $post['published_at']) > time();
        if ($preview) {
            Seo::noindex();
            $post['published_at'] = $post['published_at'] ?: date('Y-m-d H:i:s');
        }
        $title = Lang::field($post, 'title');
        Seo::page('', (Lang::field($post, 'meta_title') ?: $title) . ' | KAPA Bilişim', Lang::field($post, 'meta_desc') ?: strip_tags(Lang::field($post, 'excerpt')));
        $paths = ['tr' => '/blog/' . $post['slug_tr']];
        if ($post['title_en'] !== '' && (string) $post['slug_en'] !== '') {
            $paths['en'] = '/en/blog/' . $post['slug_en'];
        }
        Seo::paths($paths);
        $image = Upload::absoluteUrl('posts', $post['cover_image']);
        Seo::image($image, 'article');

        $path = $paths[Lang::current()];
        Seo::addJsonLd(array_filter([
            '@context'         => 'https://schema.org',
            '@type'            => 'BlogPosting',
            'headline'         => $title,
            'datePublished'    => date('c', strtotime((string) $post['published_at'])),
            'dateModified'     => date('c', strtotime((string) ($post['updated_at'] ?: $post['published_at']))),
            'image'            => $image ?: null,
            'mainEntityOfPage' => absolute_url($path),
            'inLanguage'       => $en ? 'en' : 'tr',
            'author'           => ['@type' => 'Organization', 'name' => 'KAPA Bilişim', 'url' => absolute_url('/')],
            'publisher'        => ['@type' => 'Organization', 'name' => 'KAPA Bilişim'],
        ]));
        Seo::addJsonLd(Seo::breadcrumb([
            t('breadcrumb.home') => Seo::pathFor('home', Lang::current()),
            'Blog'               => Seo::pathFor('blog', Lang::current()),
            $title               => $path,
        ]));
        self::view('post', ['preview' => $preview, 'post' => $post, 'related' => array_values(array_filter(Content::posts(4), fn ($p) => (int) $p['id'] !== (int) $post['id']))]);
    }

    /**
     * Hizmet ve kurumsal sayfalar: [anahtar => [TR başlık, TR açıklama, EN başlık, EN açıklama, breadcrumb TR, breadcrumb EN, üst sayfa]]
     */
    private const SIMPLE = [
        'personal'  => ['Kişisel Web Sitesi Tasarımı | KAPA Bilişim', 'Serbest çalışan, danışman, doktor ve avukatlar için size özel kodlanan 5 sayfalık kişisel web sitesi. 25.000 TL, KDV ve ilk yıl bakım dahil.', '', '', 'Kişisel Site', '', 'web'],
        'business'  => ['Kurumsal Web Tasarım | KAPA Bilişim', 'Türkçe + İngilizce, yönetim panelli, SEO altyapısı baştan kurulu kurumsal web sitesi. Hazır tema yok, size özel kod.', '', '', 'Kurumsal Site', '', 'web'],
        'ecommerce' => ['E-ticaret Sitesi: Aylık Kira Yok, Site Sizin | KAPA Bilişim', 'Size özel kodlanan e-ticaret sitesi: aylık kira ve platform komisyonu yok. Seçtiğiniz sanal POS, ürün ve sipariş yönetimi.', 'E-commerce Website in Turkey: Your Own Store | KAPA Bilişim', 'A custom-coded online store in Turkey: no monthly platform fee, no commission. Turkish virtual POS of your choice.', 'E-ticaret Sitesi', 'E-commerce', 'web'],
        'seo'       => ['SEO Hizmeti: Aylık Raporlu, Garantisiz, Şeffaf | KAPA Bilişim', 'Teknik SEO, içerik, yerel SEO ve aylık rapor. Aylık 10.000 TL, KDV dahil. Sıralama garantisi vermiyoruz, ilerlemeyi ölçüyoruz.', 'SEO Agency in Istanbul | KAPA Bilişim', 'Technical SEO, bilingual keyword work and local SEO for businesses in Turkey, with a monthly report.', 'SEO', 'SEO', null],
        'software'  => ['Özel Yazılım Geliştirme (PHP) | KAPA Bilişim', 'Yönetim paneli, rezervasyon, sipariş ve teklif sistemleri, API entegrasyonları. Kaynak kod sizin, proje bazlı fiyat.', 'Custom Software Development in Turkey | KAPA Bilişim', 'Web-based software in PHP built for your workflow: admin panels, booking systems, integrations. You get the source code.', 'Özel Yazılım', 'Custom software', null],
        'bugfix'    => ['Web Sitesi Hata Düzeltme: PHP ve WordPress | KAPA Bilişim', 'Açılmayan site, beyaz ekran, 500/503 hataları, çalışmayan form, yavaşlık. Özel PHP ve WordPress sitelerde hızlı tespit ve düzeltme.', '', '', 'Hata Düzeltme', '', null],
        'support'   => ['Web Sitesi Bakım ve Teknik Destek | KAPA Bilişim', 'Alan adı ve hosting yenileme, güncelleme, yedekleme ve düzeltmeler. Temel Bakım yıllık 25.000 TL, Tam Destek aylık 8.000 TL.', 'Website Maintenance Packages | KAPA Bilişim', 'Domain and hosting renewals, updates, backups and fixes for custom PHP and WordPress websites in Turkey.', 'Teknik Destek', 'Website maintenance', null],
        'anadolu'   => ['Anadolu Yakası Web Tasarım: Maltepe | KAPA Bilişim', 'Maltepe merkezli web tasarım, SEO ve teknik destek. Kadıköy, Kartal, Pendik, Ataşehir ve tüm Anadolu Yakası\'nda yüz yüze görüşme.', '', '', 'Anadolu Yakası Web Tasarım', '', null],
        'about'     => ['Hakkımızda | KAPA Bilişim', 'Web tasarım, yazılım ve SEO alanında 15 yılı aşkın tecrübeye sahip yazılım ekibi. Maltepe, İstanbul.', 'About Us | KAPA Bilişim', 'A software team with over 15 years of experience in web design, development and SEO, based in Istanbul.', 'Hakkımızda', 'About', null],
        'kvkk'      => ['KVKK Aydınlatma Metni | KAPA Bilişim', 'KAPA Bilişim kişisel verilerin işlenmesine ilişkin aydınlatma metni.', '', '', 'KVKK aydınlatma metni', '', null],
        'privacy'   => ['Gizlilik Politikası | KAPA Bilişim', 'KAPA Bilişim web sitesi gizlilik politikası.', 'Privacy Policy | KAPA Bilişim', 'Privacy policy of the KAPA Bilişim website.', 'Gizlilik politikası', 'Privacy policy', null],
        'cookies'   => ['Çerez Politikası | KAPA Bilişim', 'KAPA Bilişim web sitesinde kullanılan çerezler ve tercihlerinizi nasıl yönetebileceğiniz.', 'Cookie Policy | KAPA Bilişim', 'Cookies used on the KAPA Bilişim website and how to manage your preferences.', 'Çerez politikası', 'Cookie policy', null],
    ];

    private static function simple(string $key): void
    {
        $en = Lang::is('en');
        [$tTr, $dTr, $tEn, $dEn, $bTr, $bEn, $parent] = self::SIMPLE[$key];
        if ($en && Seo::pathFor($key, 'en') === null) {
            not_found();
        }
        Seo::page($key, $en ? $tEn : $tTr, $en ? $dEn : $dTr);
        $faqs = self::faqsFor($key);
        if ($ld = Seo::faq($faqs)) {
            Seo::addJsonLd($ld);
        }
        $crumbs = [t('breadcrumb.home') => Seo::pathFor('home', Lang::current())];
        if ($parent) {
            $crumbs[$en ? 'Web Design' : 'Web Tasarım'] = Seo::pathFor($parent, Lang::current());
        }
        $crumbs[$en ? $bEn : $bTr] = Seo::pathFor($key, Lang::current());
        Seo::addJsonLd(Seo::breadcrumb($crumbs));
        if (in_array($key, ['seo', 'support', 'software', 'bugfix'], true)) {
            Seo::addJsonLd(Seo::service($en ? $bEn : $bTr, $en ? $dEn : $dTr));
        }
        self::view($key, [
            'faqs'        => $faqs,
            'plan'        => in_array($key, ['personal', 'business', 'ecommerce'], true) ? Content::plan(['personal' => 'kisisel', 'business' => 'kurumsal', 'ecommerce' => 'eticaret'][$key]) : null,
            'maintenance' => $key === 'support' ? Content::plans('maintenance') : [],
            'seoPlans'    => $key === 'seo' ? Content::plans('seo') : [],
            'references'  => match ($key) {
                'ecommerce' => array_values(array_filter(Content::references(), fn ($r) => (int) $r['is_ecommerce'] === 1)),
                'anadolu'   => array_values(array_filter(Content::references(), fn ($r) => stripos($r['domain'], 'beykoz') !== false)),
                default     => [],
            },
        ]);
    }

    public static function personal(): void  { self::simple('personal'); }
    public static function business(): void  { self::simple('business'); }
    public static function ecommerce(): void { self::simple('ecommerce'); }
    public static function seo(): void       { self::simple('seo'); }
    public static function software(): void  { self::simple('software'); }
    public static function bugfix(): void    { self::simple('bugfix'); }
    public static function support(): void   { self::simple('support'); }
    public static function anadolu(): void   { self::simple('anadolu'); }
    public static function about(): void     { self::simple('about'); }
    public static function kvkk(): void      { self::simple('kvkk'); }
    public static function privacy(): void   { self::simple('privacy'); }
    public static function cookies(): void   { self::simple('cookies'); }

    /** Sayfanın geçerli dildeki soruları */
    private static function faqsFor(string $key): array
    {
        return Content::faqs($key);
    }

    public static function contact(): void
    {
        $en = Lang::is('en');
        Seo::page('contact',
            $en ? 'Contact | KAPA Bilişim' : 'İletişim ve Teklif | KAPA Bilişim',
            $en ? 'Tell us about your project by email.' : 'Projenizi anlatın, size dönelim.'
        );
        $faqs = self::faqsFor('contact');
        if ($ld = Seo::faq($faqs)) {
            Seo::addJsonLd($ld);
        }
        $data = [
            'errors'  => $_SESSION['_errors'] ?? [],
            'success' => flash('contact_success'),
            'faqs'    => $faqs,
        ];
        unset($_SESSION['_errors']);
        self::view('contact', $data);
        unset($_SESSION['_old']);
    }

    public static function contactSubmit(): void
    {
        Csrf::verify();
        $en     = Lang::is('en');
        $back   = page_url('contact');
        $errors = [];

        // Bot tuzağı: gizli alan doluysa sessizce başarılı göster
        if (post('website') !== '') {
            flash('contact_success', '1');
            redirect($back);
        }

        $data = [
            'name'    => mb_substr(post('name'), 0, 120),
            'company' => mb_substr(post('company'), 0, 160),
            'email'   => mb_substr(post('email'), 0, 190),
            'phone'   => mb_substr(post('phone'), 0, 40),
            'service' => mb_substr(post('service'), 0, 80),
            'body'    => mb_substr(post('message'), 0, 5000),
        ];

        if ($data['name'] === '') {
            $errors[] = $en ? 'Please enter your name.' : 'Lütfen adınızı yazın.';
        }
        if ($en && !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Please enter a valid email address.';
        }
        if (!$en && $data['email'] === '' && $data['phone'] === '') {
            $errors[] = 'Size dönebilmemiz için telefon veya e-posta yazın.';
        }
        if ($data['email'] !== '' && !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = $en ? 'Please enter a valid email address.' : 'E-posta adresi geçerli değil.';
        }
        if (mb_strlen($data['body']) < 10) {
            $errors[] = $en ? 'Please tell us a little about your project.' : 'Lütfen projenizi kısaca anlatın.';
        }
        if (empty($_POST['kvkk'])) {
            $errors[] = $en ? 'Please confirm the privacy notice.' : 'Lütfen KVKK aydınlatma metnini onaylayın.';
        }
        $recent = (int) Database::value('SELECT COUNT(*) FROM messages WHERE ip = ? AND created_at > (NOW() - INTERVAL 1 HOUR)', [client_ip()]);
        if ($recent >= 5) {
            $errors[] = $en ? 'Too many messages. Please try again later or email us.' : 'Çok fazla mesaj gönderildi. Lütfen daha sonra tekrar deneyin veya bizi arayın.';
        }

        if ($errors) {
            $_SESSION['_errors'] = $errors;
            $_SESSION['_old']    = $data + ['message' => $data['body']];
            redirect($back . '#form');
        }

        Database::insert('messages', $data + [
            'lang'         => Lang::current(),
            'ip'           => client_ip(),
            // Dönüşüm takibi: yalnızca site içi yol ve dış kaynağın alan adı saklanır
            'landing_page' => self::cleanPath(post('landing_page')),
            'source_page'  => self::cleanPath(post('source_page')),
            'referrer'     => mb_substr((string) preg_replace('/[^a-z0-9.\-]/', '', strtolower(post('referrer'))), 0, 190),
            'created_at'   => date('Y-m-d H:i:s'),
        ]);
        flash('contact_success', '1');
        redirect($back . '#form');
    }

    /** Formdan gelen sayfa yolunu temizler: yalnızca "/..." biçimi, sorgu dizesi yok */
    private static function cleanPath(string $path): string
    {
        $path = (string) parse_url($path, PHP_URL_PATH);
        $base = App::basePath();
        if ($base !== '' && strpos($path, $base) === 0) {
            $path = substr($path, strlen($base)) ?: '/';
        }
        return preg_match('#^/[A-Za-z0-9/_\-.]*$#', $path) ? mb_substr($path, 0, 255) : '';
    }

    public static function sitemap(): void
    {
        header('Content-Type: application/xml; charset=utf-8');
        $xml  = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">' . "\n";
        foreach (Seo::PAGES as $paths) {
            foreach ($paths as $path) {
                $xml .= "  <url>\n    <loc>" . e(absolute_url($path)) . "</loc>\n";
                foreach (count($paths) > 1 ? $paths : [] as $l => $p) {
                    $xml .= '    <xhtml:link rel="alternate" hreflang="' . $l . '" href="' . e(absolute_url($p)) . '"/>' . "\n";
                }
                $xml .= "  </url>\n";
            }
        }
        // Blog yazıları
        foreach (Database::all("SELECT slug_tr, slug_en, title_en, COALESCE(updated_at, published_at) AS mod_at FROM posts WHERE status = 'published' AND published_at <= NOW()") as $p) {
            $paths = ['tr' => '/blog/' . $p['slug_tr']];
            if ($p['title_en'] !== '' && (string) $p['slug_en'] !== '') {
                $paths['en'] = '/en/blog/' . $p['slug_en'];
            }
            foreach ($paths as $path) {
                $xml .= "  <url>\n    <loc>" . e(absolute_url($path)) . "</loc>\n    <lastmod>" . date('Y-m-d', strtotime((string) $p['mod_at'])) . "</lastmod>\n";
                if (count($paths) > 1) {
                    foreach ($paths as $l => $pp) {
                        $xml .= '    <xhtml:link rel="alternate" hreflang="' . $l . '" href="' . e(absolute_url($pp)) . '"/>' . "\n";
                    }
                }
                $xml .= "  </url>\n";
            }
        }
        $xml .= '</urlset>';
        echo $xml;
    }

    public static function robots(): void
    {
        header('Content-Type: text/plain; charset=utf-8');
        echo "User-agent: *\n";
        echo 'Disallow: ' . url('/admin') . "\n";
        echo 'Disallow: ' . url('/install.php') . "\n";
        echo "\nSitemap: " . absolute_url('/sitemap.xml') . "\n";
    }
}

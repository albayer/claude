<?php
/**
 * Admin — içerik yönetimi: referanslar, SSS, blog, logo / favicon / paylaşım görseli.
 */
final class AdminContentController
{
    /** SSS'lerin bağlanabileceği sayfalar (Seo::PAGES anahtarları) */
    public const FAQ_PAGES = [
        'home'      => 'Ana sayfa',
        'web'       => 'Web Tasarım (planlar)',
        'personal'  => 'Kişisel Site',
        'business'  => 'Kurumsal Site',
        'ecommerce' => 'E-ticaret Sitesi',
        'pricing'   => 'Fiyatlar',
        'seo'       => 'SEO',
        'software'  => 'Özel Yazılım',
        'bugfix'    => 'Hata Düzeltme',
        'support'   => 'Teknik Destek',
        'anadolu'   => 'Anadolu Yakası',
        'contact'   => 'İletişim',
    ];

    private static function back(string $path, string $message): void
    {
        flash('admin', $message);
        redirect(url($path));
    }

    /** "Kaydet ve İngilizceye çevir" butonuna basıldıysa boş EN alanlarını doldurur */
    private static function maybeTranslate(array $data, array $pairs, array &$notes): array
    {
        if (empty($_POST['translate'])) {
            return $data;
        }
        [$data, $count, $err] = Deepl::fillEnglish($data, $pairs);
        $notes[] = $err !== null ? 'Hata: ' . $err : ($count ? "$count alan DeepL ile İngilizceye çevrildi, kontrol edin." : 'Çevrilecek boş İngilizce alan yoktu.');
        return $data;
    }

    // --- Referanslar -------------------------------------------------------

    public static function references(): void
    {
        AdminController::guard();
        AdminController::view('references', [
            'rows' => Database::all('SELECT * FROM site_references ORDER BY sort, id'),
        ]);
    }

    public static function referenceEdit(string $id = ''): void
    {
        AdminController::guard();
        $row = $id === '' ? null : Database::one('SELECT * FROM site_references WHERE id = ?', [(int) $id]);
        if ($id !== '' && !$row) {
            not_found();
        }
        $row ??= [
            'id' => 0, 'domain' => '', 'url' => 'https://', 'sector_tr' => '', 'sector_en' => '', 'work_tr' => '', 'work_en' => '',
            'description_tr' => '', 'description_en' => '', 'is_ecommerce' => 0, 'image' => '', 'show_home' => 1, 'is_active' => 1,
            'sort' => (int) Database::value('SELECT COALESCE(MAX(sort), 0) + 1 FROM site_references'),
        ];
        AdminController::view('reference-edit', ['r' => $row]);
    }

    public static function referenceSave(): void
    {
        AdminController::guard();
        $id  = (int) post('id', '0');
        $old = $id ? Database::one('SELECT * FROM site_references WHERE id = ?', [$id]) : null;
        if ($id && !$old) {
            not_found();
        }
        $url = post('url');
        $domain = post('domain');
        if ($domain === '' && $url !== '') {
            $domain = preg_replace('/^www\./', '', (string) parse_url($url, PHP_URL_HOST));
        }
        $data = [
            'domain'         => mb_substr($domain, 0, 190),
            'url'            => mb_substr($url, 0, 255),
            'sector_tr'      => mb_substr(post('sector_tr'), 0, 190),
            'sector_en'      => mb_substr(post('sector_en'), 0, 190),
            'work_tr'        => mb_substr(post('work_tr'), 0, 190),
            'work_en'        => mb_substr(post('work_en'), 0, 190),
            'description_tr' => post('description_tr'),
            'description_en' => post('description_en'),
            'is_ecommerce'   => empty($_POST['is_ecommerce']) ? 0 : 1,
            'show_home'      => empty($_POST['show_home']) ? 0 : 1,
            'is_active'      => empty($_POST['is_active']) ? 0 : 1,
            'sort'           => (int) post('sort', '0'),
        ];
        $back = $id ? "/admin/referanslar/$id" : '/admin/referanslar/yeni';
        if ($data['domain'] === '' || !filter_var($data['url'], FILTER_VALIDATE_URL) || !preg_match('#^https?://#i', $data['url'])) {
            self::back($back, 'Hata: Site adresi (https:// ile) ve alan adı zorunlu.');
        }
        $notes = [];
        $data  = self::maybeTranslate($data, ['sector_tr' => 'sector_en', 'work_tr' => 'work_en', 'description_tr' => 'description_en'], $notes);

        // Görsel
        $image = $old['image'] ?? '';
        if (!empty($_POST['image_remove']) && $image !== '') {
            Upload::delete('references', $image);
            $image = '';
        }
        if (Upload::present('image')) {
            [$file, $err] = Upload::image('image', 'references', 1600);
            if ($err) {
                $notes[] = 'Hata: Görsel yüklenmedi — ' . $err;
            } else {
                Upload::delete('references', $image);
                $image = $file;
            }
        }
        $data['image'] = $image;

        if ($id) {
            Database::update('site_references', $data, 'id = ?', [$id]);
        } else {
            $id = Database::insert('site_references', $data);
        }
        self::back("/admin/referanslar/$id", self::message('Referans kaydedildi.', $notes));
    }

    public static function referenceDelete(string $id): void
    {
        AdminController::guard();
        $row = Database::one('SELECT image FROM site_references WHERE id = ?', [(int) $id]);
        if ($row) {
            Upload::delete('references', $row['image']);
            Database::query('DELETE FROM site_references WHERE id = ?', [(int) $id]);
        }
        self::back('/admin/referanslar', 'Referans silindi.');
    }

    // --- SSS ---------------------------------------------------------------

    public static function faqs(): void
    {
        AdminController::guard();
        AdminController::view('faqs', [
            'rows'  => Database::all('SELECT * FROM faqs ORDER BY page_key, lang DESC, sort, id'),
            'pages' => self::FAQ_PAGES,
        ]);
    }

    public static function faqEdit(string $id = ''): void
    {
        AdminController::guard();
        $row = $id === '' ? null : Database::one('SELECT * FROM faqs WHERE id = ?', [(int) $id]);
        if ($id !== '' && !$row) {
            not_found();
        }
        $page = array_key_exists((string) ($_GET['sayfa'] ?? ''), self::FAQ_PAGES) ? $_GET['sayfa'] : 'home';
        $lang = ($_GET['dil'] ?? '') === 'en' ? 'en' : 'tr';
        $row ??= [
            'id' => 0, 'page_key' => $page, 'lang' => $lang, 'question' => '', 'answer' => '', 'is_active' => 1,
            'sort' => (int) Database::value('SELECT COALESCE(MAX(sort), 0) + 1 FROM faqs WHERE page_key = ? AND lang = ?', [$page, $lang]),
        ];
        AdminController::view('faq-edit', ['f' => $row, 'pages' => self::FAQ_PAGES]);
    }

    public static function faqSave(): void
    {
        AdminController::guard();
        $id   = (int) post('id', '0');
        $data = [
            'page_key'  => array_key_exists(post('page_key'), self::FAQ_PAGES) ? post('page_key') : 'home',
            'lang'      => post('lang') === 'en' ? 'en' : 'tr',
            'question'  => mb_substr(post('question'), 0, 255),
            'answer'    => post('answer'),
            'sort'      => (int) post('sort', '0'),
            'is_active' => empty($_POST['is_active']) ? 0 : 1,
        ];
        if ($data['question'] === '' || $data['answer'] === '') {
            self::back($id ? "/admin/sss/$id" : '/admin/sss/yeni', 'Hata: Soru ve cevap boş olamaz.');
        }
        if ($id) {
            Database::update('faqs', $data, 'id = ?', [$id]);
        } else {
            $id = Database::insert('faqs', $data);
        }
        self::back("/admin/sss/$id", 'Soru kaydedildi.');
    }

    public static function faqDelete(string $id): void
    {
        AdminController::guard();
        Database::query('DELETE FROM faqs WHERE id = ?', [(int) $id]);
        self::back('/admin/sss', 'Soru silindi.');
    }

    /** Türkçe sorunun İngilizce kopyasını DeepL ile oluşturur (gizli olarak; kontrol edip yayınlarsınız) */
    public static function faqTranslate(string $id): void
    {
        AdminController::guard();
        $f = Database::one("SELECT * FROM faqs WHERE id = ? AND lang = 'tr'", [(int) $id]);
        if (!$f) {
            not_found();
        }
        [$data, , $err] = Deepl::fillEnglish(
            ['q_tr' => $f['question'], 'a_tr' => $f['answer'], 'q_en' => '', 'a_en' => ''],
            ['q_tr' => 'q_en', 'a_tr' => 'a_en']
        );
        if ($err) {
            self::back('/admin/sss', 'Hata: ' . $err);
        }
        $newId = Database::insert('faqs', [
            'page_key' => $f['page_key'], 'lang' => 'en', 'sort' => $f['sort'],
            'question' => mb_substr($data['q_en'], 0, 255), 'answer' => $data['a_en'], 'is_active' => 0,
        ]);
        self::back("/admin/sss/$newId", 'İngilizce kopya oluşturuldu ve gizli kaydedildi. Metni kontrol edip "Sitede göster"i işaretleyin.');
    }

    // --- Blog --------------------------------------------------------------

    public static function posts(): void
    {
        AdminController::guard();
        AdminController::view('posts', [
            'rows' => Database::all('SELECT id, title_tr, title_en, slug_tr, status, published_at, cover_image FROM posts ORDER BY COALESCE(published_at, updated_at) DESC, id DESC'),
        ]);
    }

    public static function postEdit(string $id = ''): void
    {
        AdminController::guard();
        $row = $id === '' ? null : Database::one('SELECT * FROM posts WHERE id = ?', [(int) $id]);
        if ($id !== '' && !$row) {
            not_found();
        }
        $row ??= [
            'id' => 0, 'slug_tr' => '', 'slug_en' => '', 'category' => '', 'title_tr' => '', 'title_en' => '',
            'excerpt_tr' => '', 'excerpt_en' => '', 'body_tr' => '', 'body_en' => '', 'cover_image' => '',
            'meta_title_tr' => '', 'meta_title_en' => '', 'meta_desc_tr' => '', 'meta_desc_en' => '',
            'status' => 'draft', 'published_at' => null,
        ];
        AdminController::view('post-edit', ['p' => $row]);
    }

    public static function postSave(): void
    {
        AdminController::guard();
        $id  = (int) post('id', '0');
        $old = $id ? Database::one('SELECT * FROM posts WHERE id = ?', [$id]) : null;
        if ($id && !$old) {
            not_found();
        }
        $back = $id ? "/admin/blog/$id" : '/admin/blog/yeni';
        $data = [
            'title_tr'      => mb_substr(post('title_tr'), 0, 255),
            'title_en'      => mb_substr(post('title_en'), 0, 255),
            'category'      => mb_substr(post('category'), 0, 60),
            'excerpt_tr'    => post('excerpt_tr'),
            'excerpt_en'    => post('excerpt_en'),
            'body_tr'       => (string) ($_POST['body_tr'] ?? ''),
            'body_en'       => (string) ($_POST['body_en'] ?? ''),
            'meta_title_tr' => mb_substr(post('meta_title_tr'), 0, 255),
            'meta_title_en' => mb_substr(post('meta_title_en'), 0, 255),
            'meta_desc_tr'  => mb_substr(post('meta_desc_tr'), 0, 320),
            'meta_desc_en'  => mb_substr(post('meta_desc_en'), 0, 320),
            'status'        => post('status') === 'published' ? 'published' : 'draft',
            'updated_at'    => date('Y-m-d H:i:s'),
        ];
        if ($data['title_tr'] === '') {
            self::back($back, 'Hata: Türkçe başlık zorunlu.');
        }
        $notes = [];
        $data  = self::maybeTranslate($data, [
            'title_tr' => 'title_en', 'excerpt_tr' => 'excerpt_en', 'body_tr' => 'body_en',
            'meta_title_tr' => 'meta_title_en', 'meta_desc_tr' => 'meta_desc_en',
        ], $notes);

        // Adresler (slug): boşsa başlıktan üretilir, çakışırsa sonuna sayı eklenir
        $data['slug_tr'] = self::uniqueSlug('slug_tr', slugify(post('slug_tr') ?: $data['title_tr']), $id);
        $slugEn = slugify(post('slug_en') ?: $data['title_en']);
        $data['slug_en'] = $slugEn === '' ? null : self::uniqueSlug('slug_en', $slugEn, $id);
        if ($data['slug_tr'] === '') {
            self::back($back, 'Hata: Başlıktan adres üretilemedi, "Adres (TR)" alanını doldurun.');
        }

        // Yayın tarihi
        $pub = post('published_at');
        $data['published_at'] = $pub !== '' && strtotime($pub) ? date('Y-m-d H:i:s', strtotime($pub))
            : ($data['status'] === 'published' ? ($old['published_at'] ?? date('Y-m-d H:i:s')) : ($old['published_at'] ?? null));

        // Kapak görseli
        $cover = $old['cover_image'] ?? '';
        if (!empty($_POST['cover_remove']) && $cover !== '') {
            Upload::delete('posts', $cover);
            $cover = '';
        }
        if (Upload::present('cover')) {
            [$file, $err] = Upload::image('cover', 'posts', 1600);
            if ($err) {
                $notes[] = 'Hata: Kapak görseli yüklenmedi — ' . $err;
            } else {
                Upload::delete('posts', $cover);
                $cover = $file;
            }
        }
        $data['cover_image'] = $cover;

        if ($id) {
            Database::update('posts', $data, 'id = ?', [$id]);
        } else {
            $id = Database::insert('posts', $data);
        }
        self::back("/admin/blog/$id", self::message('Yazı kaydedildi.', $notes));
    }

    public static function postDelete(string $id): void
    {
        AdminController::guard();
        $row = Database::one('SELECT cover_image FROM posts WHERE id = ?', [(int) $id]);
        if ($row) {
            Upload::delete('posts', $row['cover_image']);
            Database::query('DELETE FROM posts WHERE id = ?', [(int) $id]);
        }
        self::back('/admin/blog', 'Yazı silindi.');
    }

    private static function uniqueSlug(string $col, string $slug, int $id): string
    {
        if ($slug === '') {
            return '';
        }
        $try = $slug;
        for ($i = 2; Database::value("SELECT COUNT(*) FROM posts WHERE $col = ? AND id <> ?", [$try, $id]); $i++) {
            $try = $slug . '-' . $i;
        }
        return $try;
    }

    // --- Logo, favicon, paylaşım görseli ----------------------------------

    private const BRAND = [
        'logo'       => ['Logo (açık zemin — üst menü)', 'Yatay logo; PNG veya WebP, şeffaf arka plan önerilir. En fazla 600 px genişliğe küçültülür.', 600, false, true],
        'logo_light' => ['Logo (koyu zemin — alt bilgi ve koyu tema)', 'Beyaz/açık renkli logo. Alt bilgide ve ziyaretçinin cihazı koyu moddayken üst menüde kullanılır. Boşsa normal logo kullanılır.', 600, false, true],
        'favicon'    => ['Favicon (tarayıcı sekmesi ikonu)', 'Kare görsel, en az 192×192 px PNG ya da ICO.', 512, true, false],
        'about_photo' => ['Hakkımızda sayfası fotoğrafı', 'Ekip veya çalışma ortamı fotoğrafı. Yüklenmezse sayfada fotoğraf alanı gösterilmez. Yatay, en az 1200 px.', 1600, false, true],
        'local_photo' => ['Anadolu Yakası sayfası fotoğrafı', 'Maltepe / çalışma fotoğrafı. Yüklenmezse gösterilmez.', 1600, false, true],
        'og_image'   => ['Paylaşım görseli', 'WhatsApp, LinkedIn, Facebook\'ta link paylaşıldığında görünür. 1200×630 px önerilir.', 1200, false, true],
    ];

    public static function brand(): void
    {
        AdminController::guard();
        $values = [];
        foreach (array_keys(self::BRAND) as $k) {
            $values[$k] = Settings::get($k);
        }
        AdminController::view('brand', ['items' => self::BRAND, 'values' => $values]);
    }

    public static function brandSave(): void
    {
        AdminController::guard();
        $notes = [];
        foreach (self::BRAND as $key => [$label, , $maxW, $ico, $webp]) {
            $current = Settings::get($key);
            if (!empty($_POST[$key . '_remove']) && $current !== '') {
                Upload::delete('brand', $current);
                Settings::set($key, '');
                $current = '';
            }
            if (Upload::present($key)) {
                [$file, $err] = Upload::image($key, 'brand', $maxW, $ico, $webp);
                if ($err) {
                    $notes[] = "Hata: $label yüklenmedi — $err";
                    continue;
                }
                Upload::delete('brand', $current);
                Settings::set($key, $file);
            }
        }
        self::back('/admin/gorunum', self::message('Görseller kaydedildi.', $notes));
    }

    /** Hata notu varsa mesajı "Hata:" ile başlatır (kırmızı gösterilsin) */
    private static function message(string $ok, array $notes): string
    {
        if (!$notes) {
            return $ok;
        }
        $hasError = (bool) array_filter($notes, fn ($n) => strpos($n, 'Hata') === 0);
        $text = $ok . ' ' . implode(' ', array_map(fn ($n) => preg_replace('/^Hata: /', '', $n), $notes));
        return $hasError ? 'Hata: ' . $text : $text;
    }
}

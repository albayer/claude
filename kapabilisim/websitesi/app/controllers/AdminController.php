<?php
/**
 * Admin paneli (/admin). Tüm sayfalar giriş gerektirir, tüm POST'lar CSRF korumalıdır.
 */
final class AdminController
{

    public static function view(string $template, array $data = []): void
    {
        Seo::page('', 'Yönetim Paneli | KAPA Bilişim', '');
        Seo::noindex();
        header('X-Robots-Tag: noindex, nofollow');
        View::render('admin/' . $template, $data + ['flash' => flash('admin')], 'admin/layout');
    }

    public static function guard(): void
    {
        Auth::require();
        if (($note = Settings::get('db_migration_note')) !== '') {
            Settings::set('db_migration_note', '');
            flash('admin', $note);
        }
        if (is_post()) {
            Csrf::verify();
        }
    }

    // --- Giriş -------------------------------------------------------------

    public static function login(): void
    {
        if (Auth::check()) {
            redirect(url('/admin'));
        }
        Seo::page('', 'Giriş | KAPA Bilişim', '');
        Seo::noindex();
        View::render('admin/login', ['error' => flash('login_error'), 'email' => old('email')], null);
        unset($_SESSION['_old']);
    }

    public static function loginSubmit(): void
    {
        Csrf::verify();
        $ip = client_ip();
        if (Auth::isLocked($ip)) {
            flash('login_error', 'Çok fazla hatalı deneme. 15 dakika sonra tekrar deneyin.');
            redirect(url('/admin/giris'));
        }
        if (Auth::attempt(post('email'), (string) ($_POST['password'] ?? ''), $ip)) {
            redirect(url('/admin'));
        }
        $_SESSION['_old'] = ['email' => post('email')];
        flash('login_error', 'E-posta veya şifre hatalı.');
        redirect(url('/admin/giris'));
    }

    public static function logout(): void
    {
        Csrf::verify();
        Auth::logout();
        redirect(url('/admin/giris'));
    }

    // --- Pano --------------------------------------------------------------

    public static function dashboard(): void
    {
        self::guard();
        self::view('dashboard', [
            'unread'   => (int) Database::value('SELECT COUNT(*) FROM messages WHERE is_read = 0'),
            'messages' => Database::all('SELECT id, name, service, created_at, is_read FROM messages ORDER BY created_at DESC LIMIT 5'),
            'fx'       => Fx::enabled() ? Fx::current() : null,
            // Son 90 günde mesaj getiren sayfalar (formdan önceki sayfa, yoksa giriş sayfası)
            'sources'  => Database::all(
                "SELECT COALESCE(NULLIF(source_page, ''), NULLIF(landing_page, ''), '(bilinmiyor)') AS page, COUNT(*) AS n
                   FROM messages WHERE created_at > (NOW() - INTERVAL 90 DAY)
                  GROUP BY page ORDER BY n DESC LIMIT 10"
            ),
            'checks'   => [
                'Google Analytics 4'  => Settings::has('ga4_id'),
                'Google Tag Manager'  => Settings::has('gtm_id'),
                'Search Console'      => Settings::has('gsc_verification'),
                'Meta Pixel'          => Settings::has('meta_pixel_id'),
                'DeepL'               => Settings::has('deepl_api_key'),
                'TCMB EVDS'           => Settings::has('evds_api_key'),
            ],
        ]);
    }

    // --- Mesajlar ----------------------------------------------------------

    public static function messages(): void
    {
        self::guard();
        self::view('messages', [
            'messages' => Database::all('SELECT id, lang, name, email, phone, service, created_at, is_read FROM messages ORDER BY created_at DESC LIMIT 200'),
        ]);
    }

    public static function message(string $id): void
    {
        self::guard();
        $msg = Database::one('SELECT * FROM messages WHERE id = ?', [(int) $id]);
        if (!$msg) {
            not_found();
        }
        if ((int) $msg['is_read'] === 0) {
            Database::query('UPDATE messages SET is_read = 1 WHERE id = ?', [(int) $id]);
        }
        self::view('message', ['msg' => $msg]);
    }

    // --- Planlar ve fiyatlar ----------------------------------------------

    public static function plans(): void
    {
        self::guard();
        self::view('plans', ['plans' => Database::all('SELECT * FROM plans ORDER BY FIELD(grp, "web", "maintenance", "seo"), sort, id')]);
    }

    public static function planEdit(string $id): void
    {
        self::guard();
        $plan = Database::one('SELECT * FROM plans WHERE id = ?', [(int) $id]);
        if (!$plan) {
            not_found();
        }
        self::view('plan-edit', ['plan' => $plan]);
    }

    public static function planSave(string $id): void
    {
        self::guard();
        $plan = Database::one('SELECT id FROM plans WHERE id = ?', [(int) $id]);
        if (!$plan) {
            not_found();
        }
        $num = fn (string $k) => post($k) === '' ? null : (float) str_replace(['.', ','], ['', '.'], post($k));
        $data = [
            'name_tr'     => post('name_tr'),
            'name_en'     => post('name_en'),
            'audience_tr' => post('audience_tr'),
            'audience_en' => post('audience_en'),
            'price'       => $num('price') ?? 0,
            'price_from'  => empty($_POST['price_from']) ? 0 : 1,
            'period_tr'   => post('period_tr'),
            'period_en'   => post('period_en'),
            'price_alt'   => $num('price_alt'),
            'price_other' => $num('price_other'),
            'meta_tr'     => post('meta_tr'),
            'meta_en'     => post('meta_en'),
            'features_tr' => post('features_tr'),
            'features_en' => post('features_en'),
            'note_tr'     => post('note_tr'),
            'note_en'     => post('note_en'),
            'highlight'   => empty($_POST['highlight']) ? 0 : 1,
            'is_active'   => empty($_POST['is_active']) ? 0 : 1,
            'sort'        => (int) post('sort', '0'),
            'updated_at'  => date('Y-m-d H:i:s'),
        ];
        if ($data['name_tr'] === '') {
            flash('admin', 'Hata: Türkçe ad boş olamaz.');
            redirect(url('/admin/planlar/' . (int) $id));
        }
        Database::update('plans', $data, 'id = ?', [(int) $id]);
        flash('admin', 'Kaydedildi.');
        redirect(url('/admin/planlar/' . (int) $id));
    }

    // --- SEO başlıkları ----------------------------------------------------

    public static function seo(): void
    {
        self::guard();
        $rows = [];
        foreach (Database::all('SELECT * FROM pages_meta') as $r) {
            $rows[$r['page_key']] = $r;
        }
        self::view('seo', ['pages' => Seo::PAGES, 'rows' => $rows]);
    }

    public static function seoSave(): void
    {
        self::guard();
        foreach (array_keys(Seo::PAGES) as $key) {
            $in = $_POST['meta'][$key] ?? null;
            if (!is_array($in)) {
                continue;
            }
            $vals = [];
            foreach (['title_tr', 'title_en', 'description_tr', 'description_en'] as $f) {
                $vals[$f] = mb_substr(trim((string) ($in[$f] ?? '')), 0, $f[0] === 't' ? 255 : 320);
            }
            Database::query(
                'INSERT INTO pages_meta (page_key, title_tr, title_en, description_tr, description_en, updated_at) VALUES (?, ?, ?, ?, ?, NOW())
                 ON DUPLICATE KEY UPDATE title_tr = VALUES(title_tr), title_en = VALUES(title_en), description_tr = VALUES(description_tr), description_en = VALUES(description_en), updated_at = NOW()',
                [$key, $vals['title_tr'], $vals['title_en'], $vals['description_tr'], $vals['description_en']]
            );
        }
        flash('admin', 'SEO bilgileri kaydedildi.');
        redirect(url('/admin/seo'));
    }

    // --- Ayarlar ve entegrasyonlar ----------------------------------------

    private const TEXT_SETTINGS = [
        'site_phone', 'site_phone_intl', 'site_whatsapp', 'site_email', 'site_address_tr', 'site_address_en', 'legal_name', 'legal_address',
        'ga4_id', 'gtm_id', 'meta_pixel_id', 'gsc_verification', 'fx_usd_manual', 'fx_eur_manual',
    ];

    public static function settings(): void
    {
        self::guard();
        $values = [];
        foreach (self::TEXT_SETTINGS as $k) {
            $values[$k] = Settings::get($k);
        }
        self::view('settings', [
            'v'          => $values,
            'fxEnabled'  => Settings::get('fx_enabled', '1') === '1',
            'cookie'     => Settings::get('cookie_banner', '1') === '1',
            'deeplMask'  => Settings::masked('deepl_api_key'),
            'evdsMask'   => Settings::masked('evds_api_key'),
            'deeplUsage' => Deepl::configured() ? Deepl::usage() : null,
            'fx'         => Fx::current(),
            'fxLast'     => Database::one('SELECT rate_date, fetched_at FROM fx_rates WHERE source = "evds" ORDER BY rate_date DESC LIMIT 1'),
        ]);
    }

    public static function settingsSave(): void
    {
        self::guard();
        $patterns = [
            'ga4_id'        => '/^G-[A-Z0-9]{4,20}$/',
            'gtm_id'        => '/^GTM-[A-Z0-9]{4,12}$/',
            'meta_pixel_id' => '/^\d{6,20}$/',
        ];
        $errors = [];
        foreach (self::TEXT_SETTINGS as $k) {
            $val = post($k);
            if ($k === 'gsc_verification' && preg_match('/content="([^"]+)"/', $val, $m)) {
                $val = $m[1]; // tüm meta etiketi yapıştırıldıysa yalnızca kodu al
            }
            if ($val !== '' && isset($patterns[$k]) && !preg_match($patterns[$k], strtoupper($val))) {
                $errors[] = $k;
                continue;
            }
            if (isset($patterns[$k])) {
                $val = strtoupper($val);
            }
            Settings::set($k, $val);
        }
        if (post('fx_usd_manual') !== '' || post('fx_eur_manual') !== '') {
            Settings::set('fx_manual_date', date('Y-m-d'));
        }
        Settings::set('fx_enabled', empty($_POST['fx_enabled']) ? '0' : '1');
        Settings::set('cookie_banner', empty($_POST['cookie_banner']) ? '0' : '1');

        foreach (['deepl_api_key', 'evds_api_key'] as $secret) {
            if (!empty($_POST[$secret . '_clear'])) {
                Settings::set($secret, '');
                if ($secret === 'deepl_api_key') {
                    Settings::set('deepl_usage', '');
                }
            } elseif (post($secret) !== '') {
                Settings::set($secret, post($secret));
                if ($secret === 'deepl_api_key') {
                    Settings::set('deepl_usage', '');
                }
                if ($secret === 'evds_api_key') {
                    Settings::set('fx_last_attempt', '0');
                    Settings::set('fx_last_success', '');
                }
            }
        }
        $labels = ['ga4_id' => 'GA4 ölçüm kimliği (G-XXXXXXX)', 'gtm_id' => 'GTM kapsayıcı kimliği (GTM-XXXXXX)', 'meta_pixel_id' => 'Meta Pixel ID (yalnızca rakam)'];
        flash('admin', $errors
            ? 'Kaydedildi, ancak şu alanların biçimi hatalı olduğu için kaydedilmedi: ' . implode(', ', array_map(fn ($k) => $labels[$k], $errors))
            : 'Ayarlar kaydedildi.');
        redirect(url('/admin/ayarlar'));
    }

    public static function deeplTest(): void
    {
        self::guard();
        [$ok, $msg] = Deepl::test();
        flash('admin', ($ok ? '' : 'Hata: ') . $msg);
        redirect(url('/admin/ayarlar#deepl'));
    }

    public static function fxRefresh(): void
    {
        self::guard();
        if (!Settings::has('evds_api_key')) {
            flash('admin', 'Hata: EVDS API anahtarı girilmemiş.');
        } else {
            flash('admin', Fx::refresh() ? 'Kurlar TCMB EVDS\'den güncellendi.' : 'Hata: EVDS\'den kur alınamadı. Anahtarı kontrol edin (ayrıntı: storage/logs/app.log).');
        }
        redirect(url('/admin/ayarlar#kur'));
    }
}

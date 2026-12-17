<?php
/**
 * Genel yardımcı fonksiyonlar.
 */

/** HTML çıktısı için kaçışlama. Şablonlarda her değişken bununla basılır. */
function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Site içi URL: url('/web-tasarim') -> /claude/kapabilisim/websitesi/web-tasarim */
function url(string $path = '/'): string
{
    $path = '/' . ltrim($path, '/');
    return App::basePath() . ($path === '/' ? '/' : $path);
}

/** Tam adres (canonical, sitemap için) */
function absolute_url(string $path = '/'): string
{
    $path = '/' . ltrim($path, '/');
    return App::baseUrl() . ($path === '/' ? '/' : $path);
}

/** Kayıtlı sayfanın mevcut dildeki adresi: page_url('web') */
function page_url(string $key, ?string $lang = null): string
{
    $path = Seo::pathFor($key, $lang ?? Lang::current()) ?? '/';
    return url($path);
}

function asset(string $path): string
{
    $file = App::root('assets/' . ltrim($path, '/'));
    $v    = is_file($file) ? '?v=' . filemtime($file) : '';
    return url('/assets/' . ltrim($path, '/')) . $v;
}

function t(string $key, array $replace = []): string
{
    return Lang::t($key, $replace);
}

function redirect(string $to, int $code = 303): void
{
    header('Location: ' . $to, true, $code);
    exit;
}

function not_found(): void
{
    http_response_code(404);
    Seo::page('', Lang::is('en') ? 'Page not found | KAPA Bilişim' : 'Sayfa bulunamadı | KAPA Bilişim', '');
    Seo::noindex();
    View::render('pages/404');
    exit;
}

function flash(string $key, ?string $message = null): ?string
{
    if ($message !== null) {
        $_SESSION['_flash'][$key] = $message;
        return null;
    }
    $value = $_SESSION['_flash'][$key] ?? null;
    unset($_SESSION['_flash'][$key]);
    return $value;
}

/** Form hatasından sonra eski değeri geri basmak için */
function old(string $key, string $default = ''): string
{
    return (string) ($_SESSION['_old'][$key] ?? $default);
}

function client_ip(): string
{
    return (string) ($_SERVER['REMOTE_ADDR'] ?? '0.0.0.0');
}

/** Fiyat biçimi: TR "25.000 TL", EN "25,000 TRY" */
function money($amount): string
{
    $amount = (float) $amount;
    return Lang::is('en')
        ? number_format($amount, 0, '.', ',') . ' TRY'
        : number_format($amount, 0, ',', '.') . ' TL';
}

/** Satır satır yazılmış metni diziye çevirir (özellik listeleri için) */
function lines(string $text): array
{
    return array_values(array_filter(array_map('trim', preg_split('/\R/u', $text)), 'strlen'));
}

function is_post(): bool
{
    return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
}

function post(string $key, string $default = ''): string
{
    return trim((string) ($_POST[$key] ?? $default));
}

/** WhatsApp bağlantısı */
function whatsapp_url(): string
{
    $num = preg_replace('/\D/', '', Settings::get('site_whatsapp', '905344506123'));
    return 'https://wa.me/' . $num;
}

function tel_url(): string
{
    return 'tel:' . preg_replace('/[^\d+]/', '', Settings::get('site_phone_intl', '+905344506123'));
}

/** Adres için kısa ad: "Web Tasarım Fiyatları" -> "web-tasarim-fiyatlari" */
function slugify(string $text): string
{
    $map  = ['ç' => 'c', 'Ç' => 'c', 'ğ' => 'g', 'Ğ' => 'g', 'ı' => 'i', 'I' => 'i', 'İ' => 'i', 'ö' => 'o', 'Ö' => 'o', 'ş' => 's', 'Ş' => 's', 'ü' => 'u', 'Ü' => 'u'];
    $text = strtr($text, $map);
    $text = strtolower((string) preg_replace('/[^A-Za-z0-9]+/', '-', $text));
    return trim(substr($text, 0, 120), '-');
}

/** Düz metni paragraflara çevirir; içinde HTML etiketi varsa olduğu gibi bırakır (admin içeriği) */
function rich_text(string $text): string
{
    if ($text === '' || preg_match('/<(p|h2|h3|ul|ol|div|img|table)\b/i', $text)) {
        return $text;
    }
    $parts = preg_split('/\R{2,}/', trim($text)) ?: [];
    return implode("\n", array_map(fn ($p) => '<p>' . nl2br(e(trim($p))) . '</p>', $parts));
}

/** Tarih: 15 Aralık 2026 / December 15, 2026 */
function human_date(?string $datetime): string
{
    if (!$datetime) {
        return '';
    }
    $ts = strtotime($datetime);
    if (Lang::is('en')) {
        return date('F j, Y', $ts);
    }
    $months = ['Ocak', 'Şubat', 'Mart', 'Nisan', 'Mayıs', 'Haziran', 'Temmuz', 'Ağustos', 'Eylül', 'Ekim', 'Kasım', 'Aralık'];
    return date('j', $ts) . ' ' . $months[(int) date('n', $ts) - 1] . ' ' . date('Y', $ts);
}

/** Yazı içindeki {{url:/yol}} işaretlerini sitenin gerçek adresine çevirir (yerelde ve canlıda doğru çalışsın) */
function content_links(string $html): string
{
    return (string) preg_replace_callback('/\{\{url:(\/[^}\s"]*)\}\}/', fn ($m) => e(url($m[1])), $html);
}

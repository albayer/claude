<?php
/**
 * Site ayarları (settings tablosu). Gizli değerler (API anahtarları) şifrelenerek saklanır.
 * Şifreleme anahtarı kurulumda storage/app.key dosyasına üretilir.
 */
final class Settings
{
    /** Şifreli saklanan anahtarlar */
    public const SECRETS = ['deepl_api_key', 'evds_api_key'];

    private static ?array $cache = null;

    private static function load(): void
    {
        if (self::$cache === null) {
            self::$cache = [];
            foreach (Database::all('SELECT k, v FROM settings') as $row) {
                self::$cache[$row['k']] = $row['v'];
            }
        }
    }

    public static function get(string $key, string $default = ''): string
    {
        self::load();
        $value = self::$cache[$key] ?? null;
        if ($value === null || $value === '') {
            return $default;
        }
        if (in_array($key, self::SECRETS, true)) {
            return self::decrypt($value) ?? $default;
        }
        return $value;
    }

    public static function set(string $key, string $value): void
    {
        self::load();
        $stored = ($value !== '' && in_array($key, self::SECRETS, true)) ? self::encrypt($value) : $value;
        Database::query(
            'INSERT INTO settings (k, v) VALUES (?, ?) ON DUPLICATE KEY UPDATE v = VALUES(v)',
            [$key, $stored]
        );
        self::$cache[$key] = $stored;
    }

    public static function has(string $key): bool
    {
        return self::get($key) !== '';
    }

    /** Panelde göstermek için maskeli değer: ••••••3f2a */
    public static function masked(string $key): string
    {
        $v = self::get($key);
        return $v === '' ? '' : str_repeat('•', 6) . substr($v, -4);
    }

    // --- şifreleme ---------------------------------------------------------

    private static function appKey(): string
    {
        $file = App::root('storage/app.key');
        if (!is_file($file)) {
            throw new RuntimeException('storage/app.key bulunamadı. install.php ile kurulum yapın.');
        }
        return base64_decode(trim((string) file_get_contents($file)));
    }

    private static function encrypt(string $plain): string
    {
        $iv     = random_bytes(12);
        $tag    = '';
        $cipher = openssl_encrypt($plain, 'aes-256-gcm', self::appKey(), OPENSSL_RAW_DATA, $iv, $tag);
        return 'enc:' . base64_encode($iv . $tag . $cipher);
    }

    private static function decrypt(string $stored): ?string
    {
        if (strpos($stored, 'enc:') !== 0) {
            return $stored;
        }
        $raw = base64_decode(substr($stored, 4));
        if ($raw === false || strlen($raw) < 29) {
            return null;
        }
        $plain = openssl_decrypt(substr($raw, 28), 'aes-256-gcm', self::appKey(), OPENSSL_RAW_DATA, substr($raw, 0, 12), substr($raw, 12, 16));
        return $plain === false ? null : $plain;
    }
}

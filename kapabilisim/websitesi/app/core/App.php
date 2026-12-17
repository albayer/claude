<?php
/**
 * Uygulama kapsayıcısı: yapılandırma ve temel yollar.
 */
final class App
{
    private static array $config = [];

    public static function init(array $config): void
    {
        self::$config = $config;
    }

    /** Nokta notasyonuyla yapılandırma değeri: App::config('db.host') */
    public static function config(string $key, $default = null)
    {
        $value = self::$config;
        foreach (explode('.', $key) as $part) {
            if (!is_array($value) || !array_key_exists($part, $value)) {
                return $default;
            }
            $value = $value[$part];
        }
        return $value;
    }

    public static function debug(): bool
    {
        return (bool) self::config('debug', false);
    }

    public static function root(string $path = ''): string
    {
        return rtrim(BASE_PATH . '/' . ltrim($path, '/'), '/');
    }

    /** Sitenin kök URL'i (sonunda / yok). */
    public static function baseUrl(): string
    {
        return rtrim((string) self::config('base_url', ''), '/');
    }

    /** URL yolunun base kısmı, ör. "/claude/kapabilisim/websitesi" */
    public static function basePath(): string
    {
        $path = parse_url(self::baseUrl(), PHP_URL_PATH) ?: '';
        return rtrim($path, '/');
    }

    public static function log(string $message): void
    {
        $line = '[' . date('Y-m-d H:i:s') . '] ' . $message . PHP_EOL;
        @file_put_contents(self::root('storage/logs/app.log'), $line, FILE_APPEND);
    }
}

<?php
/**
 * Dil yönetimi. URL "/en" ile başlıyorsa İngilizce, değilse Türkçe.
 * Arayüz metinleri lang/tr.php ve lang/en.php dosyalarındadır.
 */
final class Lang
{
    public const SUPPORTED = ['tr', 'en'];

    private static string $current = 'tr';
    private static array $strings = [];

    public static function detectFromPath(string $path): string
    {
        return (bool) preg_match('#^/en(/|$)#', $path) ? 'en' : 'tr';
    }

    public static function set(string $lang): void
    {
        self::$current = in_array($lang, self::SUPPORTED, true) ? $lang : 'tr';
        $file = App::root('lang/' . self::$current . '.php');
        self::$strings = is_file($file) ? require $file : [];
    }

    public static function current(): string
    {
        return self::$current;
    }

    public static function is(string $lang): bool
    {
        return self::$current === $lang;
    }

    public static function t(string $key, array $replace = []): string
    {
        $text = self::$strings[$key] ?? $key;
        foreach ($replace as $k => $v) {
            $text = str_replace('{' . $k . '}', (string) $v, $text);
        }
        return $text;
    }

    /** Veritabanı satırından dile göre alan: field($row, 'name') -> name_tr / name_en */
    public static function field(array $row, string $name): string
    {
        $value = $row[$name . '_' . self::$current] ?? '';
        if ($value === '' && self::$current !== 'tr') {
            $value = $row[$name . '_tr'] ?? '';   // İngilizce boşsa Türkçeye düş
        }
        return (string) $value;
    }
}

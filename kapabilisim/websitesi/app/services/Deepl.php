<?php
/**
 * DeepL API entegrasyonu (Türkçe → İngilizce çeviri).
 *
 * - Anahtar ":fx" ile bitiyorsa ücretsiz plan sunucusu (api-free.deepl.com), değilse Pro (api.deepl.com).
 * - Kimlik doğrulama: "Authorization: DeepL-Auth-Key <anahtar>" başlığı.
 * - Kullanım bilgisi günde bir kez çekilip saklanır. Panelde not gösterilir:
 *   "Kullanılan karakter sayısı bir önceki güne aittir. DeepL anlık veri yayınlamamaktadır."
 */
final class Deepl
{
    public static function configured(): bool
    {
        return Settings::has('deepl_api_key');
    }

    private static function base(string $key): string
    {
        return substr($key, -3) === ':fx' ? 'https://api-free.deepl.com' : 'https://api.deepl.com';
    }

    private static function headers(string $key): array
    {
        return ['Authorization: DeepL-Auth-Key ' . $key];
    }

    /** ['count' => int, 'limit' => int, 'checked_at' => 'Y-m-d H:i'] veya null */
    public static function usage(bool $force = false): ?array
    {
        $cached = json_decode(Settings::get('deepl_usage'), true);
        if (!$force && is_array($cached) && substr((string) ($cached['checked_at'] ?? ''), 0, 10) === date('Y-m-d')) {
            return $cached;
        }
        $key = Settings::get('deepl_api_key');
        if ($key === '') {
            return null;
        }
        // Başarısız denemeden sonra en fazla saatte bir tekrar dene (panel yavaşlamasın)
        if (!$force && (time() - (int) Settings::get('deepl_usage_attempt', '0')) < 3600) {
            return is_array($cached) ? $cached : null;
        }
        Settings::set('deepl_usage_attempt', (string) time());
        $res = http_get(self::base($key) . '/v2/usage', self::headers($key), 8);
        if ($res['status'] !== 200) {
            App::log('DeepL usage hata: HTTP ' . $res['status']);
            return is_array($cached) ? $cached : null;
        }
        $json = json_decode((string) $res['body'], true);
        $data = [
            'count'      => (int) ($json['character_count'] ?? 0),
            'limit'      => (int) ($json['character_limit'] ?? 0),
            'checked_at' => date('Y-m-d H:i'),
        ];
        Settings::set('deepl_usage', json_encode($data));
        return $data;
    }

    /** Bağlantı testi: [bool başarılı, string mesaj] */
    public static function test(): array
    {
        $key = Settings::get('deepl_api_key');
        if ($key === '') {
            return [false, 'DeepL API anahtarı girilmemiş.'];
        }
        $res = http_get(self::base($key) . '/v2/usage', self::headers($key), 8);
        if ($res['status'] === 200) {
            self::usage(true);
            return [true, 'DeepL bağlantısı başarılı.'];
        }
        if ($res['status'] === 403) {
            return [false, 'DeepL anahtarı geçersiz (403).'];
        }
        return [false, 'DeepL yanıt vermedi (HTTP ' . $res['status'] . ').'];
    }

    /** HTML veya düz metni Türkçeden İngilizceye çevirir. Hata durumunda null. */
    /**
     * Boş İngilizce alanları Türkçeden çevirir.
     * @param array $pairs ['title_tr' => 'title_en', ...]
     * @return array{0: array, 1: int, 2: ?string} [veri, çevrilen alan sayısı, hata]
     */
    public static function fillEnglish(array $data, array $pairs): array
    {
        if (!self::configured()) {
            return [$data, 0, 'DeepL API anahtarı girilmemiş (Ayarlar > DeepL).'];
        }
        $count = 0;
        foreach ($pairs as $tr => $en) {
            if (trim((string) ($data[$en] ?? '')) !== '' || trim((string) ($data[$tr] ?? '')) === '') {
                continue;
            }
            $out = self::translate((string) $data[$tr]);
            if ($out === null) {
                return [$data, $count, 'DeepL çeviri yapamadı (ayrıntı: storage/logs/app.log).'];
            }
            $data[$en] = $out;
            $count++;
        }
        Settings::set('deepl_usage', ''); // kullanım göstergesi yenilensin
        return [$data, $count, null];
    }

    public static function translate(string $text, string $target = 'EN-US'): ?string
    {
        $key = Settings::get('deepl_api_key');
        if ($key === '' || trim($text) === '') {
            return null;
        }
        $res = http_post(self::base($key) . '/v2/translate', [
            'text'         => $text,
            'source_lang'  => 'TR',
            'target_lang'  => $target,
            'tag_handling' => 'html',
        ], self::headers($key), 20);
        if ($res['status'] !== 200) {
            App::log('DeepL translate hata: HTTP ' . $res['status']);
            return null;
        }
        $json = json_decode((string) $res['body'], true);
        return $json['translations'][0]['text'] ?? null;
    }
}

<?php
/**
 * Döviz kuru modülü (TCMB EVDS3).
 *
 * Öncelik sırası:
 *   1. EVDS API anahtarı varsa: kurlar günde en fazla bir kez EVDS'den çekilir (6 saatte bir deneme).
 *   2. Anahtar yoksa ya da EVDS yanıt vermezse: son başarıyla çekilen kur (fx_rates tablosu).
 *   3. O da yoksa: admin panelindeki manuel kur.
 *   4. Hiçbiri yoksa: null (sitede yalnızca TL gösterilir, hata verilmez).
 *
 * EVDS3: https://evds3.tcmb.gov.tr/igmevdsms-dis/  — anahtar "key" HTTP başlığında gönderilir.
 * Seriler: TP.DK.USD.S.YTL (USD döviz satış), TP.DK.EUR.S.YTL (EUR döviz satış)
 */
final class Fx
{
    private const ENDPOINT     = 'https://evds3.tcmb.gov.tr/igmevdsms-dis/';
    private const SERIES_USD   = 'TP.DK.USD.S.YTL';
    private const SERIES_EUR   = 'TP.DK.EUR.S.YTL';
    private const RETRY_HOURS  = 6;

    private static $current = false;

    public static function enabled(): bool
    {
        return Settings::get('fx_enabled', '1') === '1';
    }

    /** ['usd' => 34.12, 'eur' => 36.40, 'date' => '2026-12-14', 'source' => 'evds'|'manual'] veya null */
    public static function current(): ?array
    {
        if (self::$current !== false) {
            return self::$current;
        }
        self::$current = null;
        if (!self::enabled()) {
            return null;
        }

        if (Settings::has('evds_api_key') && self::shouldRefresh()) {
            self::refresh();
        }

        $row = Database::one('SELECT rate_date, usd, eur, source FROM fx_rates ORDER BY rate_date DESC, id DESC LIMIT 1');
        if ($row && (float) $row['usd'] > 0 && (float) $row['eur'] > 0) {
            return self::$current = ['usd' => (float) $row['usd'], 'eur' => (float) $row['eur'], 'date' => $row['rate_date'], 'source' => $row['source']];
        }

        $usd = (float) str_replace(',', '.', Settings::get('fx_usd_manual'));
        $eur = (float) str_replace(',', '.', Settings::get('fx_eur_manual'));
        if ($usd > 0 && $eur > 0) {
            return self::$current = ['usd' => $usd, 'eur' => $eur, 'date' => Settings::get('fx_manual_date', date('Y-m-d')), 'source' => 'manual'];
        }
        return null;
    }

    /** TL tutarının yaklaşık EUR/USD karşılığı */
    public static function convert(float $tl): ?array
    {
        $fx = self::current();
        if (!$fx) {
            return null;
        }
        return [
            'eur'  => self::round($tl / $fx['eur']),
            'usd'  => self::round($tl / $fx['usd']),
            'date'   => $fx['date'],
            'source' => $fx['source'],
        ];
    }

    private static function round(float $v): int
    {
        return $v >= 1000 ? (int) (round($v / 10) * 10) : (int) round($v);
    }

    private static function shouldRefresh(): bool
    {
        $lastOk  = Settings::get('fx_last_success');
        $lastTry = (int) Settings::get('fx_last_attempt', '0');
        if ($lastOk === date('Y-m-d')) {
            return false;
        }
        return (time() - $lastTry) > self::RETRY_HOURS * 3600;
    }

    /** EVDS'den son 10 günün kurunu çeker, en son dolu günü kaydeder. Başarıda true. */
    public static function refresh(): bool
    {
        Settings::set('fx_last_attempt', (string) time());
        $key = Settings::get('evds_api_key');
        if ($key === '') {
            return false;
        }
        $url = self::ENDPOINT . 'series=' . self::SERIES_USD . '-' . self::SERIES_EUR
            . '&startDate=' . date('d-m-Y', strtotime('-10 days'))
            . '&endDate=' . date('d-m-Y')
            . '&type=json';

        $result = http_get($url, ['key: ' . $key, 'Accept: application/json'], 8);
        if ($result['status'] !== 200) {
            App::log('EVDS hata: HTTP ' . $result['status'] . ' ' . substr((string) $result['body'], 0, 200));
            return false;
        }
        $json  = json_decode((string) $result['body'], true);
        $items = $json['items'] ?? [];
        $usdField = str_replace('.', '_', self::SERIES_USD);
        $eurField = str_replace('.', '_', self::SERIES_EUR);

        $latest = null;
        foreach ($items as $item) {
            $usd = isset($item[$usdField]) ? (float) $item[$usdField] : 0;
            $eur = isset($item[$eurField]) ? (float) $item[$eurField] : 0;
            if ($usd > 0 && $eur > 0) {
                $latest = ['date' => $item['Tarih'] ?? '', 'usd' => $usd, 'eur' => $eur];
            }
        }
        if (!$latest) {
            App::log('EVDS: yanıtta kur bulunamadı.');
            return false;
        }
        $d = DateTime::createFromFormat('d-m-Y', $latest['date']) ?: new DateTime();
        Database::query(
            'INSERT INTO fx_rates (rate_date, usd, eur, source, fetched_at) VALUES (?, ?, ?, "evds", NOW())
             ON DUPLICATE KEY UPDATE usd = VALUES(usd), eur = VALUES(eur), source = "evds", fetched_at = NOW()',
            [$d->format('Y-m-d'), $latest['usd'], $latest['eur']]
        );
        Settings::set('fx_last_success', date('Y-m-d'));
        self::$current = false;
        return true;
    }
}

/** Basit cURL GET. ['status' => int, 'body' => string] */
function http_get(string $url, array $headers = [], int $timeout = 8): array
{
    if (!function_exists('curl_init')) {
        return ['status' => 0, 'body' => 'cURL eklentisi yok'];
    }
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER     => $headers,
        CURLOPT_TIMEOUT        => $timeout,
        CURLOPT_CONNECTTIMEOUT => 5,
        CURLOPT_FOLLOWLOCATION => false,
    ]);
    $body   = curl_exec($ch);
    $status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error  = curl_error($ch);
    curl_close($ch);
    return ['status' => $status, 'body' => $body === false ? $error : $body];
}

/** Basit cURL POST (form). */
function http_post(string $url, array $fields, array $headers = [], int $timeout = 15): array
{
    if (!function_exists('curl_init')) {
        return ['status' => 0, 'body' => 'cURL eklentisi yok'];
    }
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => http_build_query($fields),
        CURLOPT_HTTPHEADER     => $headers,
        CURLOPT_TIMEOUT        => $timeout,
        CURLOPT_CONNECTTIMEOUT => 5,
    ]);
    $body   = curl_exec($ch);
    $status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error  = curl_error($ch);
    curl_close($ch);
    return ['status' => $status, 'body' => $body === false ? $error : $body];
}

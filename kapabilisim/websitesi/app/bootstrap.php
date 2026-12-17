<?php
/**
 * Uygulama başlatma: yapılandırma, hata ayarları, oturum, sınıflar.
 */
declare(strict_types=1);

define('BASE_PATH', dirname(__DIR__));

$configFile = BASE_PATH . '/config/config.php';
if (!is_file($configFile)) {
    http_response_code(500);
    exit('config/config.php bulunamadı. config/config.example.php dosyasını config.php adıyla kopyalayıp düzenleyin.');
}

require BASE_PATH . '/app/core/App.php';
App::init(require $configFile);

date_default_timezone_set((string) App::config('timezone', 'Europe/Istanbul'));
mb_internal_encoding('UTF-8');

if (App::debug()) {
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
} else {
    error_reporting(E_ALL);
    ini_set('display_errors', '0');
    ini_set('log_errors', '1');
    ini_set('error_log', BASE_PATH . '/storage/logs/php-error.log');
}

foreach (['Database', 'Migrator', 'Router', 'Lang', 'Settings', 'Csrf', 'Auth', 'View', 'Seo'] as $class) {
    require BASE_PATH . '/app/core/' . $class . '.php';
}
require BASE_PATH . '/app/core/helpers.php';
require BASE_PATH . '/app/services/Fx.php';
require BASE_PATH . '/app/services/Deepl.php';
require BASE_PATH . '/app/services/Content.php';
require BASE_PATH . '/app/services/Upload.php';

if (session_status() !== PHP_SESSION_ACTIVE && PHP_SAPI !== 'cli') {
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || strpos(App::baseUrl(), 'https://') === 0;
    session_name('kapa_sid');
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => App::basePath() . '/',
        'secure'   => $https,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

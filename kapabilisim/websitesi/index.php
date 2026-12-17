<?php
/**
 * KAPA Bilişim — ön denetleyici. Tüm istekler buradan geçer (.htaccess).
 */
require __DIR__ . '/app/bootstrap.php';

if (!is_file(App::root('storage/installed.lock'))) {
    redirect(url('/install.php'), 302);
}

$path = Router::currentPath();
Lang::set(Lang::detectFromPath($path));

$router = new Router();
require App::root('app/routes.php');

// Bekleyen veritabanı güncellemeleri (yalnızca yeni dosya varsa çalışır)
try {
    $latest = Migrator::latest();
    if ($latest !== '' && Settings::get('db_migration') !== $latest) {
        [$applied, $error] = Migrator::run();
        if ($error === null) {
            Settings::set('db_migration', $latest);
        }
        if ($applied || $error) {
            // Admin paneline ilk girişte gösterilir
            Settings::set('db_migration_note', $error
                ? 'Hata: Veritabanı güncellemesi yapılamadı — ' . $error
                : 'Veritabanı güncellendi: ' . implode(', ', $applied));
        }
    }
} catch (Throwable $e) {
    App::log('Migration kontrolü: ' . $e->getMessage());
}

try {
    $router->dispatch($_SERVER['REQUEST_METHOD'] ?? 'GET', $path);
} catch (Throwable $e) {
    App::log($e->getMessage() . ' @ ' . $e->getFile() . ':' . $e->getLine());
    http_response_code(500);
    if (App::debug()) {
        echo '<pre>' . e($e) . '</pre>';
    } else {
        echo Lang::is('en') ? 'An error occurred. Please try again later.' : 'Bir hata oluştu. Lütfen daha sonra tekrar deneyin.';
    }
}

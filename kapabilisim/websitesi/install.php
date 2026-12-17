<?php
/**
 * KAPA Bilişim — tek seferlik kurulum
 *
 * 1. config/config.example.php dosyasını config/config.php olarak kopyalayın, veritabanı bilgilerini girin.
 * 2. phpMyAdmin'de boş bir veritabanı oluşturun (ör. "kapabilisim", utf8mb4_general_ci).
 * 3. Tarayıcıda bu dosyayı açın: http://localhost/claude/kapabilisim/websitesi/install.php
 * 4. Kurulum bitince bu dosyayı silin (kilit dosyası sayesinde tekrar çalışmaz, ama silmek daha güvenli).
 */
require __DIR__ . '/app/bootstrap.php';

$lock   = App::root('storage/installed.lock');
$errors = [];
$done   = false;

function install_page(string $title, string $body): void
{
    echo '<!doctype html><html lang="tr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex">'
        . '<title>' . e($title) . '</title><link rel="stylesheet" href="' . e(asset('css/admin.css')) . '"></head>'
        . '<body class="auth"><main class="auth-box"><h1>' . e($title) . '</h1>' . $body . '</main></body></html>';
    exit;
}

if (is_file($lock)) {
    install_page('Kurulum tamamlanmış', '<p>Bu site zaten kurulmuş. Kurulum kilitli olduğu için bu sayfa bir daha çalışmaz (kilit: <code>storage/installed.lock</code>).</p><p><a class="btn" href="' . e(url('/admin/giris')) . '">Admin girişi</a></p>');
}

// 1) Veritabanı bağlantısı
try {
    Database::pdo();
} catch (Throwable $e) {
    install_page('Veritabanına bağlanılamadı', '<p>config/config.php içindeki veritabanı bilgilerini kontrol edin ve veritabanının oluşturulduğundan emin olun.</p><pre>' . e($e->getMessage()) . '</pre>');
}

if (is_post()) {
    Csrf::verify();
    $email = post('email');
    $pass  = (string) ($_POST['password'] ?? '');
    $pass2 = (string) ($_POST['password2'] ?? '');
    $name  = post('name');

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Geçerli bir e-posta adresi girin.';
    }
    if (mb_strlen($pass) < 10) {
        $errors[] = 'Şifre en az 10 karakter olmalı.';
    }
    if ($pass !== $pass2) {
        $errors[] = 'Şifreler eşleşmiyor.';
    }

    if (!$errors) {
        try {
            // 2) Şifreleme anahtarı
            $keyFile = App::root('storage/app.key');
            if (!is_file($keyFile)) {
                file_put_contents($keyFile, base64_encode(random_bytes(32)));
            }
            // 3) Tablolar ve başlangıç içerikleri
            $pdo = Database::pdo();
            $pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES, true);
            $pdo->exec((string) file_get_contents(App::root('database/schema.sql')));
            $pdo->exec((string) file_get_contents(App::root('database/seed.sql')));
            $pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
            // Güncellemeler yeni şemada da güvenle çalışır (yapı değişiklikleri kendini kontrol eder, veri ekleyenler veri ekler)
            [, $migErr] = Migrator::run();
            if ($migErr) {
                throw new RuntimeException('Veritabanı güncellemesi: ' . $migErr);
            }

            // 4) Admin kullanıcısı
            if ((int) Database::value('SELECT COUNT(*) FROM users') === 0) {
                Auth::createUser($email, $pass, $name);
            }
            file_put_contents($lock, date('c'));
            $done = true;
        } catch (Throwable $e) {
            $errors[] = 'Kurulum hatası: ' . $e->getMessage();
        }
    }
}

if ($done) {
    install_page('Kurulum tamamlandı', '<p>Tablolar oluşturuldu, başlangıç içerikleri yüklendi ve admin kullanıcısı eklendi.</p><p><strong>Şimdi <code>install.php</code> dosyasını silin.</strong></p><p><a class="btn" href="' . e(url('/admin/giris')) . '">Admin girişine git</a> <a class="btn btn-ghost" href="' . e(url('/')) . '">Siteyi aç</a></p>');
}

$errHtml = $errors ? '<div class="alert alert-error"><ul><li>' . implode('</li><li>', array_map('e', $errors)) . '</li></ul></div>' : '';
install_page('KAPA Bilişim kurulumu', $errHtml . '
<p>Veritabanı bağlantısı başarılı. Admin hesabınızı oluşturun.</p>
<form method="post" class="form">' . Csrf::field() . '
<label>Adınız<input type="text" name="name" value="' . e(post('name')) . '" autocomplete="name"></label>
<label>E-posta<input type="email" name="email" required value="' . e(post('email')) . '" autocomplete="username"></label>
<label>Şifre (en az 10 karakter)<input type="password" name="password" required minlength="10" autocomplete="new-password"></label>
<label>Şifre (tekrar)<input type="password" name="password2" required minlength="10" autocomplete="new-password"></label>
<button class="btn" type="submit">Kurulumu tamamla</button>
</form>');

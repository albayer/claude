<?php
/**
 * Admin girişi. Şifreler password_hash ile saklanır.
 * Kaba kuvvet koruması: aynı IP'den 15 dakikada 5 hatalı denemeden sonra giriş kilitlenir.
 */
final class Auth
{
    private const MAX_ATTEMPTS = 5;
    private const WINDOW_MIN   = 15;

    public static function user(): ?array
    {
        $id = $_SESSION['admin_id'] ?? null;
        if (!$id) {
            return null;
        }
        static $user = null;
        if ($user === null) {
            $user = Database::one('SELECT id, email, name FROM users WHERE id = ?', [$id]);
        }
        return $user;
    }

    public static function check(): bool
    {
        return self::user() !== null;
    }

    public static function require(): void
    {
        if (!self::check()) {
            redirect(url('/admin/giris'));
        }
    }

    public static function isLocked(string $ip): bool
    {
        $count = (int) Database::value(
            'SELECT COUNT(*) FROM login_attempts WHERE ip = ? AND attempted_at > (NOW() - INTERVAL ' . self::WINDOW_MIN . ' MINUTE)',
            [$ip]
        );
        return $count >= self::MAX_ATTEMPTS;
    }

    public static function attempt(string $email, string $password, string $ip): bool
    {
        $user = Database::one('SELECT id, password_hash FROM users WHERE email = ?', [mb_strtolower(trim($email))]);
        if ($user && password_verify($password, $user['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['admin_id'] = (int) $user['id'];
            Database::query('DELETE FROM login_attempts WHERE ip = ?', [$ip]);
            Database::query('UPDATE users SET last_login_at = NOW() WHERE id = ?', [$user['id']]);
            if (password_needs_rehash($user['password_hash'], PASSWORD_DEFAULT)) {
                Database::query('UPDATE users SET password_hash = ? WHERE id = ?', [password_hash($password, PASSWORD_DEFAULT), $user['id']]);
            }
            return true;
        }
        Database::insert('login_attempts', ['ip' => $ip, 'attempted_at' => date('Y-m-d H:i:s')]);
        return false;
    }

    public static function logout(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
        }
        session_destroy();
    }

    public static function createUser(string $email, string $password, string $name = ''): int
    {
        return Database::insert('users', [
            'email'         => mb_strtolower(trim($email)),
            'password_hash' => password_hash($password, PASSWORD_DEFAULT),
            'name'          => $name,
            'created_at'    => date('Y-m-d H:i:s'),
        ]);
    }
}

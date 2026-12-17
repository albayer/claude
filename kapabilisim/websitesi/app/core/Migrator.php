<?php
/**
 * Veritabanı güncellemeleri (migration).
 *
 * database/migrations/ altındaki dosyalar ad sırasıyla bir kez çalışır:
 *   001_ad.php  → function (PDO $pdo): void { ... } döndürür
 *   002_ad.sql  → düz SQL
 * Çalışanlar schema_migrations tablosuna yazılır. Admin paneline her girişte
 * bekleyen güncellemeler otomatik uygulanır; elle bir şey yapmanız gerekmez.
 *
 * Yeni kurulumda schema.sql zaten son hâli içerdiği için install.php tüm
 * dosyaları "uygulandı" olarak işaretler.
 */
final class Migrator
{
    private static function dir(): string
    {
        return App::root('database/migrations');
    }

    private static function ensureTable(): void
    {
        Database::pdo()->exec(
            'CREATE TABLE IF NOT EXISTS schema_migrations (
                name        VARCHAR(190) PRIMARY KEY,
                applied_at  DATETIME NOT NULL
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci'
        );
    }

    /** @return string[] dosya adları */
    private static function files(): array
    {
        $files = array_map('basename', glob(self::dir() . '/*') ?: []);
        $files = array_values(array_filter($files, fn ($f) => (bool) preg_match('/^\d{3}_[a-z0-9_]+\.(php|sql)$/', $f)));
        sort($files, SORT_STRING);
        return $files;
    }

    /** En son migration dosyasının adı */
    public static function latest(): string
    {
        $files = self::files();
        return $files ? (string) end($files) : '';
    }

    /** @return string[] bekleyen dosyalar */
    public static function pending(): array
    {
        self::ensureTable();
        $done = array_column(Database::all('SELECT name FROM schema_migrations'), 'name');
        return array_values(array_diff(self::files(), $done));
    }

    /**
     * Bekleyenleri uygular.
     * @return array{0: string[], 1: ?string} [uygulananlar, hata mesajı]
     */
    public static function run(): array
    {
        $applied = [];
        foreach (self::pending() as $file) {
            $path = self::dir() . '/' . $file;
            $pdo  = Database::pdo();
            try {
                if (substr($file, -4) === '.php') {
                    $fn = require $path;
                    $fn($pdo);
                } else {
                    $pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES, true);
                    $pdo->exec((string) file_get_contents($path));
                    $pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
                }
            } catch (Throwable $e) {
                $pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
                App::log("Migration hatası ($file): " . $e->getMessage());
                return [$applied, "$file: " . $e->getMessage()];
            }
            Database::query('INSERT INTO schema_migrations (name, applied_at) VALUES (?, NOW())', [$file]);
            $applied[] = $file;
        }
        return [$applied, null];
    }

    /** Yeni kurulum: hepsini uygulanmış say */
    public static function markAllApplied(): void
    {
        self::ensureTable();
        foreach (self::files() as $file) {
            Database::query('INSERT IGNORE INTO schema_migrations (name, applied_at) VALUES (?, NOW())', [$file]);
        }
    }

    /** Yardımcı: tabloda sütun var mı */
    public static function hasColumn(PDO $pdo, string $table, string $column): bool
    {
        $st = $pdo->prepare('SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND COLUMN_NAME = ?');
        $st->execute([$table, $column]);
        return (int) $st->fetchColumn() > 0;
    }
}

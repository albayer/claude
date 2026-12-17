<?php
/**
 * Veritabanını ve tüm tabloları utf8mb4_general_ci karşılaştırmasına çevirir.
 */
return function (PDO $pdo): void {
    $db = (string) $pdo->query('SELECT DATABASE()')->fetchColumn();
    $pdo->exec('ALTER DATABASE `' . str_replace('`', '', $db) . '` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci');

    $tables = $pdo->query(
        "SELECT DISTINCT t.TABLE_NAME
           FROM information_schema.TABLES t
           LEFT JOIN information_schema.COLUMNS c
             ON c.TABLE_SCHEMA = t.TABLE_SCHEMA AND c.TABLE_NAME = t.TABLE_NAME
          WHERE t.TABLE_SCHEMA = DATABASE() AND t.TABLE_TYPE = 'BASE TABLE'
            AND (t.TABLE_COLLATION <> 'utf8mb4_general_ci'
                 OR (c.COLLATION_NAME IS NOT NULL AND c.COLLATION_NAME <> 'utf8mb4_general_ci'))"
    )->fetchAll(PDO::FETCH_COLUMN);

    foreach ($tables as $table) {
        $pdo->exec('ALTER TABLE `' . str_replace('`', '', $table) . '` CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci');
    }
};

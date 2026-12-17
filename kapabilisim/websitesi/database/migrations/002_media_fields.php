<?php
/**
 * Referanslara açıklama ve "ana sayfada göster" alanı, blog yazılarına kapak görseli.
 */
return function (PDO $pdo): void {
    $add = [
        'site_references' => [
            'description_tr' => "ALTER TABLE site_references ADD description_tr TEXT NULL AFTER work_en",
            'description_en' => "ALTER TABLE site_references ADD description_en TEXT NULL AFTER description_tr",
            'show_home'      => "ALTER TABLE site_references ADD show_home TINYINT(1) NOT NULL DEFAULT 1 AFTER image",
        ],
        'posts' => [
            'cover_image' => "ALTER TABLE posts ADD cover_image VARCHAR(255) NOT NULL DEFAULT '' AFTER body_en",
        ],
    ];
    foreach ($add as $table => $cols) {
        foreach ($cols as $col => $sql) {
            if (!Migrator::hasColumn($pdo, $table, $col)) {
                $pdo->exec($sql);
            }
        }
    }
};

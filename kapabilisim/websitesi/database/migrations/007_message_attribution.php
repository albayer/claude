<?php
/**
 * Dönüşüm takibi: iletişim mesajının hangi sayfadan geldiği.
 * landing_page: ziyaretçinin siteye ilk girdiği sayfa
 * source_page:  formdan önce okuduğu son yazı / hizmet sayfası
 * referrer:     siteye geldiği dış kaynak (ör. google.com)
 */
return function (PDO $pdo): void {
    $cols = [
        'landing_page' => "ALTER TABLE messages ADD landing_page VARCHAR(255) NOT NULL DEFAULT '' AFTER ip",
        'source_page'  => "ALTER TABLE messages ADD source_page VARCHAR(255) NOT NULL DEFAULT '' AFTER landing_page",
        'referrer'     => "ALTER TABLE messages ADD referrer VARCHAR(190) NOT NULL DEFAULT '' AFTER source_page",
    ];
    foreach ($cols as $col => $sql) {
        if (!Migrator::hasColumn($pdo, 'messages', $col)) {
            $pdo->exec($sql);
        }
    }
};

<?php
/**
 * SSS: Türkçe ve İngilizce sorular ayrı kayıt olur (lang sütunu).
 * Önceden aynı satırda farklı TR ve EN sorular duruyordu; admin'de yönetmek zordu.
 */
return function (PDO $pdo): void {
    if (Migrator::hasColumn($pdo, 'faqs', 'lang')) {
        return;
    }
    $pdo->exec("ALTER TABLE faqs
        ADD lang CHAR(2) NOT NULL DEFAULT 'tr' AFTER page_key,
        ADD question VARCHAR(255) NOT NULL DEFAULT '' AFTER sort,
        ADD answer TEXT NULL AFTER question");
    $pdo->exec("UPDATE faqs SET lang = 'tr', question = question_tr, answer = answer_tr");

    $rows = $pdo->query("SELECT page_key, sort, question_en, answer_en, is_active FROM faqs WHERE question_en <> ''")->fetchAll(PDO::FETCH_ASSOC);
    $ins  = $pdo->prepare("INSERT INTO faqs (page_key, lang, sort, question, answer, question_tr, answer_tr, is_active) VALUES (?, 'en', ?, ?, ?, '', '', ?)");
    foreach ($rows as $r) {
        $ins->execute([$r['page_key'], $r['sort'], $r['question_en'], (string) $r['answer_en'], $r['is_active']]);
    }

    $pdo->exec('ALTER TABLE faqs DROP question_tr, DROP answer_tr, DROP question_en, DROP answer_en, DROP INDEX idx_page, ADD INDEX idx_page (page_key, lang, sort)');
};

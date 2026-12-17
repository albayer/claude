<?php
/**
 * Görseller artık assets/uploads/references/ altında. Daha önce elle
 * assets/img/references/ klasörüne konmuş ve veritabanına adı yazılmış
 * görselleri yeni klasöre kopyalar (eski dosyaya dokunmaz).
 */
return function (PDO $pdo): void {
    $old = App::root('assets/img/references');
    $new = Upload::dir('references');
    foreach ($pdo->query("SELECT image FROM site_references WHERE image <> ''")->fetchAll(PDO::FETCH_COLUMN) as $file) {
        $file = basename((string) $file);
        if (is_file("$old/$file") && !is_file("$new/$file")) {
            if (!is_dir($new)) {
                mkdir($new, 0775, true);
            }
            copy("$old/$file", "$new/$file");
        }
    }
};

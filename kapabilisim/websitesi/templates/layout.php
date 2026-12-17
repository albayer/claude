<?php
/** Genel sayfa iskeleti. $content: sayfanın gövdesi */
$lang = Lang::current();
?>
<!doctype html>
<html lang="<?= e($lang) ?>">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="color-scheme" content="light dark">
<meta name="theme-color" content="#F6F8FB" media="(prefers-color-scheme: light)">
<meta name="theme-color" content="#0A111F" media="(prefers-color-scheme: dark)">
<?php View::partial('theme-head'); ?>
<?= Seo::head() ?>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Manrope:wght@600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= e(asset('css/site.css')) ?>">
<?php View::partial('tracking-head') ?>
</head>
<body>
<?php View::partial('tracking-body') ?>
<a class="skip-link" href="#main"><?= $lang === 'en' ? 'Skip to content' : 'İçeriğe geç' ?></a>
<?php View::partial('header') ?>
<main id="main">
<?= $content ?>
</main>
<?php View::partial('footer') ?>
<?php View::partial('cookie') ?>
<script src="<?= e(asset('js/theme.js')) ?>" defer></script>
<script src="<?= e(asset('js/site.js')) ?>" defer></script>
</body>
</html>

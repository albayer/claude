<!doctype html>
<html lang="tr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="color-scheme" content="light dark">
<?php View::partial('theme-head'); ?>
<?= Seo::head() ?>
<link rel="stylesheet" href="<?= e(asset('css/admin.css')) ?>">
</head>
<body class="auth">
<main class="auth-box">
  <div style="display:flex;justify-content:space-between;align-items:center;gap:12px"><h1>KAPA Panel</h1><?php View::partial('theme-toggle'); ?></div>
  <?php if (!empty($error)): ?><div class="alert alert-error" role="alert"><?= e($error) ?></div><?php endif; ?>
  <form method="post" action="<?= e(url('/admin/giris')) ?>" class="form">
    <?= Csrf::field() ?>
    <label>E-posta<input type="email" name="email" required autocomplete="username" value="<?= e($email ?? '') ?>"></label>
    <label>Şifre<input type="password" name="password" required autocomplete="current-password"></label>
    <button type="submit" class="btn">Giriş yap</button>
  </form>
</main>
<script src="<?= e(asset('js/theme.js')) ?>" defer></script>
</body>
</html>

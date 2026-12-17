<?php
$path = Router::currentPath();
$menu = [
    '/admin'          => 'Pano',
    '/admin/mesajlar' => 'Mesajlar',
    '/admin/planlar'  => 'Planlar ve fiyatlar',
    '/admin/referanslar' => 'Referanslar',
    '/admin/blog'     => 'Blog',
    '/admin/sss'      => 'Sık sorulan sorular',
    '/admin/seo'      => 'SEO başlıkları',
    '/admin/gorunum'  => 'Logo ve görseller',
    '/admin/ayarlar'  => 'Ayarlar ve entegrasyonlar',
];
$unread = (int) Database::value('SELECT COUNT(*) FROM messages WHERE is_read = 0');
$user   = Auth::user();
?>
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
<body>
<div class="admin">
  <aside class="admin-side">
    <a class="admin-logo" href="<?= e(url('/admin')) ?>"><span>K</span> KAPA Panel</a>
    <nav aria-label="Yönetim menüsü">
      <?php foreach ($menu as $href => $label):
          $active = $href === '/admin' ? $path === '/admin' : strpos($path, $href) === 0; ?>
        <a href="<?= e(url($href)) ?>"<?= $active ? ' aria-current="page"' : '' ?>><?= e($label) ?><?php if ($href === '/admin/mesajlar' && $unread): ?> <span class="pill"><?= $unread ?></span><?php endif; ?></a>
      <?php endforeach; ?>
    </nav>
    <div class="admin-side-foot">
      <?php View::partial('theme-toggle', ['class' => 'theme-toggle-wide']); ?>
      <a href="<?= e(url('/')) ?>" target="_blank" rel="noopener">Siteyi aç ↗</a>
      <form method="post" action="<?= e(url('/admin/cikis')) ?>"><?= Csrf::field() ?><button type="submit" class="linklike">Çıkış (<?= e($user['email'] ?? '') ?>)</button></form>
    </div>
  </aside>
  <main class="admin-main">
    <?php if (!empty($flash)): ?>
      <div class="alert <?= strpos($flash, 'Hata') === 0 ? 'alert-error' : 'alert-success' ?>" role="status"><?= e($flash) ?></div>
    <?php endif; ?>
    <?= $content ?>
  </main>
</div>
<script src="<?= e(asset('js/theme.js')) ?>" defer></script>
</body>
</html>

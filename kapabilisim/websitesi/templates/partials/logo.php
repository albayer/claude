<?php /** @var bool $light  koyu zemin (footer) için */
$light = !empty($light);
$file  = $light ? (Settings::get('logo_light') ?: Settings::get('logo')) : Settings::get('logo');
?>
<a class="logo<?= $light ? ' logo-light' : '' ?>" href="<?= e(page_url('home')) ?>" aria-label="KAPA Bilişim">
  <?php if ($file !== ''): ?>
    <?php $dark = Settings::get('logo_light'); ?>
    <img class="logo-img<?= !$light && $dark !== '' ? ' logo-for-light' : '' ?>" src="<?= e(Upload::url('brand', $file)) ?>" alt="KAPA Bilişim" height="40">
    <?php if (!$light && $dark !== ''): ?><img class="logo-img logo-for-dark" src="<?= e(Upload::url('brand', $dark)) ?>" alt="KAPA Bilişim" height="40"><?php endif; ?>
  <?php else: ?>
    <span class="logo-mark" aria-hidden="true">K</span>
    <span class="logo-text">KAPA <span>Bilişim</span></span>
  <?php endif; ?>
</a>

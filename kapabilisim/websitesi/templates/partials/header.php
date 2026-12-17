<?php
$lang    = Lang::current();
$current = Seo::key();
$nav = [
    'web'        => t('nav.web'),
    'seo'        => t('nav.seo'),
    'software'   => t('nav.software'),
    'support'    => t('nav.support'),
    'pricing'    => t('nav.pricing'),
    'references' => t('nav.references'),
    'contact'    => t('nav.contact'),
];
$other     = $lang === 'en' ? 'tr' : 'en';
// Sayfanın diğer dildeki karşılığı; yoksa (ör. çevrilmemiş blog yazısı) o dilin blog/ana sayfası
$otherPath = Seo::alternatePath($other)
    ?? (strpos(Router::currentPath(), $lang === 'en' ? '/en/blog' : '/blog') === 0 ? Seo::pathFor('blog', $other) : null)
    ?? Seo::pathFor('home', $other);
?>
<header class="site-header">
  <div class="wrap header-row">
    <?php View::partial('logo'); ?>
    <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="site-nav" aria-label="<?= e(t('nav.menu')) ?>">
      <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
    </button>
    <nav id="site-nav" class="site-nav" aria-label="<?= e(t('nav.menu')) ?>">
      <?php foreach ($nav as $key => $label): if (!Seo::pathFor($key, $lang)) { continue; } ?>
        <a href="<?= e(page_url($key)) ?>"<?= $key === $current ? ' aria-current="page"' : '' ?>><?= e($label) ?></a>
      <?php endforeach; ?>
      <?php View::partial('theme-toggle'); ?>
      <a class="lang-switch" href="<?= e(url($otherPath)) ?>" hreflang="<?= $other ?>" lang="<?= $other ?>" title="<?= e(t('lang.switch_label')) ?>"><?= e(t('lang.switch')) ?></a>
      <a class="btn btn-primary btn-sm" href="<?= e(page_url('contact')) ?>"><?= e(t('cta.quote')) ?></a>
    </nav>
  </div>
</header>

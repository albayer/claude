<?php
$lang = Lang::current();
$en   = $lang === 'en';
/** Sütunlardaki bağlantılar: yalnızca sitede var olan sayfalar listelenir */
$link = function (string $key, string $label): string {
    $path = Seo::pathFor($key, Lang::current());
    return $path ? '<li><a href="' . e(url($path)) . '">' . e($label) . '</a></li>' : '';
};
?>
<footer class="site-footer">
  <div class="wrap footer-grid">
    <div class="footer-brand">
      <?php View::partial('logo', ['light' => true]); ?>
      <p><?= e(t('footer.about')) ?></p>
      <ul class="footer-contact">
        <?php if (!$en): ?><li><a class="strong" href="<?= e(tel_url()) ?>"><?= e(Settings::get('site_phone')) ?></a></li><?php endif; ?>
        <li><a href="mailto:<?= e(Settings::get('site_email')) ?>"><?= e(Settings::get('site_email')) ?></a></li>
        <li><a href="<?= e(whatsapp_url()) ?>" rel="noopener" target="_blank">WhatsApp: <?= e($en ? '+90 534 450 61 23' : Settings::get('site_phone')) ?></a></li>
        <li><?= e(Settings::get($en ? 'site_address_en' : 'site_address_tr')) ?></li>
      </ul>
    </div>
    <nav aria-label="<?= e(t('footer.web')) ?>">
      <h2><?= e(t('footer.web')) ?></h2>
      <ul>
        <?= $link('web', $en ? 'Website plans' : 'Planlar') ?>
        <?= $link('personal', $en ? 'Personal Website' : 'Kişisel Site') ?>
        <?= $link('business', $en ? 'Business Website' : 'Kurumsal Site') ?>
        <?= $link('ecommerce', $en ? 'E-commerce Website' : 'E-ticaret Sitesi') ?>
        <?= $link('pricing', $en ? 'Pricing' : 'Fiyatlar') ?>
      </ul>
    </nav>
    <nav aria-label="<?= e(t('footer.services')) ?>">
      <h2><?= e(t('footer.services')) ?></h2>
      <ul>
        <?= $link('seo', 'SEO') ?>
        <?= $link('software', $en ? 'Custom software' : 'Özel Yazılım') ?>
        <?= $link('bugfix', 'Hata Düzeltme') ?>
        <?= $link('support', $en ? 'Website maintenance' : 'Teknik Destek') ?>
        <?= $link('anadolu', 'Anadolu Yakası Web Tasarım') ?>
      </ul>
    </nav>
    <nav aria-label="<?= e(t('footer.company')) ?>">
      <h2><?= e(t('footer.company')) ?></h2>
      <ul>
        <?= $link('about', $en ? 'About' : 'Hakkımızda') ?>
        <?= $link('references', $en ? 'References' : 'Referanslar') ?>
        <?= $link('blog', 'Blog') ?>
        <?= $link('contact', $en ? 'Contact' : 'İletişim') ?>
        <li><a href="<?= e(page_url('home', $en ? 'tr' : 'en')) ?>"><?= e(t('lang.switch_label')) ?></a></li>
      </ul>
    </nav>
  </div>
  <div class="footer-bottom">
    <div class="wrap footer-bottom-row">
      <span><?= e(t('footer.copy', ['year' => date('Y')])) ?></span>
      <span class="footer-legal">
        <?php if (!$en): ?><a href="<?= e(page_url('kvkk')) ?>"><?= e(t('footer.kvkk')) ?></a><?php endif; ?>
        <a href="<?= e(page_url('privacy')) ?>"><?= e(t('footer.privacy')) ?></a>
        <a href="<?= e(page_url('cookies')) ?>"><?= e(t('footer.cookies')) ?></a>
      </span>
    </div>
  </div>
</footer>

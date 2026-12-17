<?php
/** @var string $title  @var string $text */
$en = Lang::is('en');
?>
<section class="cta">
  <div class="wrap cta-row">
    <div style="flex:1 1 480px;min-width:0">
      <h2><?= e($title) ?></h2>
      <p><?= e($text ?? ($en ? 'Send us an email with a few details about your project. We reply by email.' : 'Arayın veya WhatsApp\'tan yazın.')) ?></p>
    </div>
    <div class="btn-row">
      <?php if ($en): ?>
        <a class="btn btn-light" href="<?= e(page_url('contact')) ?>">Get a quote</a>
        <a class="btn btn-ghost-dark" href="mailto:<?= e(Settings::get('site_email')) ?>">Email us</a>
      <?php else: ?>
        <a class="btn btn-light" href="<?= e(tel_url()) ?>"><?= e(Settings::get('site_phone')) ?></a>
        <a class="btn btn-ghost-dark" href="<?= e(whatsapp_url()) ?>" target="_blank" rel="noopener">WhatsApp'tan yazın</a>
      <?php endif; ?>
    </div>
  </div>
</section>

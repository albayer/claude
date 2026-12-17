<?php /** @var array $seoPlans  @var array $faqs */
$by = array_column($seoPlans, null, 'code');
$m  = $by['seo-aylik'] ?? null;
$y  = $by['seo-yillik'] ?? null;
$fx = $m ? Fx::convert((float) $m['price']) : null;
ob_start(); ?>
<div class="plan">
  <h3>SEO service</h3>
  <?php if ($m): ?><p class="plan-price"><?= e(money($m['price'])) ?> <small style="display:inline">/ month</small>
    <?php if ($fx): ?><span class="fx">≈ €<?= e(number_format($fx['eur'])) ?> · $<?= e(number_format($fx['usd'])) ?><?= $fx['source'] === 'evds' ? ' · ' . e(t('fx.note')) : '' ?></span><?php endif; ?></p><?php endif; ?>
  <?php if ($y): ?><p class="plan-meta">or <?= e(money($y['price'])) ?> / year<?= $m ? ' (save ' . e(money($m['price'] * 12 - $y['price'])) . ')' : '' ?> · Turkish VAT included</p><?php endif; ?>
  <ul><li>Custom PHP and WordPress sites</li><li>Local SEO included</li><li>Monthly report</li></ul>
</div>
<?php $side = ob_get_clean();
View::partial('page-hero', [
    'crumbs'  => ['Home' => page_url('home'), 'SEO' => null],
    'title'   => 'SEO agency in Istanbul: be found where your customers search',
    'lead'    => 'Technical SEO, content and local SEO for Turkish and English searches. Every month you get a clear report of what we did and what changed.',
    'buttons' => [['Request a free review', page_url('contact'), 'primary', false]],
    'side'    => $side,
]); ?>

<section class="section">
  <div class="wrap">
    <h2 class="section-title" style="margin-bottom:32px">What we do</h2>
    <div class="grid grid-sm">
      <div class="card"><h3>Technical SEO</h3><p>Speed, mobile, indexing, sitemaps, structured data.</p></div>
      <div class="card"><h3>Bilingual keywords</h3><p>What your customers type in Turkish and in English.</p></div>
      <div class="card"><h3>Local SEO</h3><p>Google Business Profile and Maps for Istanbul searches.</p></div>
      <div class="card"><h3>Monthly report</h3><p>Rankings, traffic and the work done, in a written report.</p></div>
    </div>
  </div>
</section>

<section class="section section-white">
  <div class="wrap">
    <div class="callout">
      <h2>We don't guarantee rankings</h2>
      <p>No one can guarantee a first place on Google. Offers that do are the most common trap in SEO. We commit to doing the right work and showing the progress every month.</p>
    </div>
  </div>
</section>

<?php View::partial('faq', ['faqs' => $faqs]); ?>
<?php View::partial('cta', ['title' => 'Let\'s review your website\'s SEO']); ?>

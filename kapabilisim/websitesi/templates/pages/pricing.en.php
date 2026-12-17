<?php
/** @var array $plans  @var array $maintenance  @var array $seo  @var array $faqs */
$fxCell = function (float $tl): string {
    $fx = Fx::convert($tl);
    return $fx ? '≈ €' . number_format($fx['eur']) . ' / $' . number_format($fx['usd']) : '—';
};
$rate = Fx::current();
?>
<section class="hero" style="padding-bottom:56px">
  <div class="wrap">
    <p class="breadcrumb"><a href="<?= e(page_url('home')) ?>">Home</a> / Pricing</p>
    <h1 style="font-size:48px">Website design cost in Turkey: our prices</h1>
    <p class="hero-lead" style="margin-bottom:0">All prices are in Turkish lira and include Turkish VAT (KDV).<?php if ($rate): ?> Euro and dollar amounts are approximate<?= $rate['source'] === 'evds' ? ', at the Central Bank of Turkey (CBRT) rate of ' . e(date('d.m.Y', strtotime($rate['date']))) : '' ?>.<?php endif; ?></p>
  </div>
</section>

<section class="section section-white">
  <div class="wrap">
    <h2 class="section-title" style="margin-bottom:28px">Websites</h2>
    <div class="table-wrap">
      <table class="t">
        <thead><tr><th scope="col" style="width:40%">Plan</th><th scope="col" style="width:30%">Price (TRY, VAT incl.)</th><th scope="col" style="width:30%">Approx. EUR / USD</th></tr></thead>
        <tbody>
          <?php foreach ($plans as $p): $l = Content::priceLabel($p); ?>
            <tr><th scope="row"><?= e($p['name_en']) ?></th><td><strong><?= e($l['prefix'] . $l['price']) ?></strong></td><td><?= e($fxCell((float) $p['price'])) ?></td></tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</section>

<section class="section">
  <div class="wrap">
    <h2 class="section-title" style="margin-bottom:28px">SEO and maintenance</h2>
    <div class="table-wrap">
      <table class="t">
        <thead><tr><th scope="col" style="width:40%">Service</th><th scope="col" style="width:30%">Price (TRY, VAT incl.)</th><th scope="col" style="width:30%">Approx. EUR / USD</th></tr></thead>
        <tbody>
          <?php foreach (array_merge($seo, $maintenance) as $p): ?>
            <tr><th scope="row"><?= e($p['name_en']) ?></th><td><strong><?= e(money($p['price']) . ' ' . $p['period_en']) ?></strong></td><td><?= e($fxCell((float) $p['price'])) ?></td></tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <p class="note">Custom software and bug fixing are quoted per project.</p>
  </div>
</section>

<?php View::partial('faq', ['faqs' => $faqs, 'white' => true]); ?>
<?php View::partial('cta', ['title' => 'Get a fixed quote']); ?>

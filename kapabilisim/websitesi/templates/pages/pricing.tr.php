<?php /** @var array $plans  @var array $maintenance  @var array $seo  @var array $faqs */ ?>
<section class="hero" style="padding-bottom:56px">
  <div class="wrap">
    <p class="breadcrumb"><a href="<?= e(page_url('home')) ?>">Ana sayfa</a> / Fiyatlar</p>
    <h1 style="font-size:48px">Web tasarım fiyatları ve tüm hizmet ücretlerimiz</h1>
    <p class="hero-lead" style="margin-bottom:0">Tüm fiyatlarımız KDV dahildir ve burada açıkça yazılıdır.</p>
  </div>
</section>

<section class="section section-white">
  <div class="wrap">
    <h2 class="section-title">Web sitesi planları</h2>
    <p class="section-lead">İlk yıl alan adı, hosting ve Temel Bakım tüm planlarda dahil.</p>
    <div class="table-wrap">
      <table class="t">
        <thead><tr><th scope="col" style="width:30%">Plan</th><th scope="col" style="width:24%">Fiyat</th><th scope="col" style="width:46%">Kapsam</th></tr></thead>
        <tbody>
          <?php foreach ($plans as $p): $l = Content::priceLabel($p); ?>
            <tr><th scope="row"><a href="<?= e(page_url('web')) ?>"><?= e($p['name_tr']) ?></a></th><td><strong><?= e($l['price'] . $l['suffix']) ?></strong></td><td><?= e($p['meta_tr']) ?></td></tr>
          <?php endforeach; ?>
          <tr><th scope="row">Ek sayfa (Kişisel Site)</th><td>2.000 – 5.000 TL</td><td>Sayfa başına, içeriğe göre</td></tr>
        </tbody>
      </table>
    </div>
  </div>
</section>

<section class="section">
  <div class="wrap">
    <h2 class="section-title" style="margin-bottom:28px">SEO</h2>
    <div class="table-wrap">
      <table class="t">
        <thead><tr><th scope="col" style="width:34%">Paket</th><th scope="col" style="width:33%">Fiyat</th><th scope="col" style="width:33%">Not</th></tr></thead>
        <tbody>
          <?php foreach ($seo as $p): ?>
            <tr><th scope="row"><?= e($p['name_tr']) ?></th><td><strong><?= e(money($p['price']) . ' ' . $p['period_tr']) ?></strong></td><td><?= e($p['meta_tr']) ?></td></tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</section>

<section class="section section-white">
  <div class="wrap">
    <h2 class="section-title" style="margin-bottom:28px">Bakım ve teknik destek</h2>
    <div class="table-wrap">
      <table class="t">
        <thead><tr><th scope="col" style="width:34%">Paket</th><th scope="col" style="width:33%">KAPA müşterisi</th><th scope="col" style="width:33%">Sitesi başka yerde yapılmış</th></tr></thead>
        <tbody>
          <?php foreach ($maintenance as $p): ?>
            <tr>
              <th scope="row"><?= e($p['name_tr']) ?></th>
              <td><strong><?= e(money($p['price']) . ' ' . $p['period_tr']) ?></strong><?= $p['code'] === 'temel-bakim' ? ' (ilk yıl ücretsiz)' : '' ?><?php if ($p['price_alt']): ?><br><span class="muted">veya <?= e(money($p['price_alt'])) ?> / yıl</span><?php endif; ?></td>
              <td><strong><?= e(money($p['price_other'] ?: $p['price']) . ' ' . $p['period_tr']) ?></strong><?php if ($p['price_other']): ?><br><span class="muted">veya <?= e(money($p['price_other'] * 10)) ?> / yıl</span><?php endif; ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</section>

<section class="section">
  <div class="wrap">
    <h2 class="section-title">Proje bazlı hizmetler</h2>
    <p class="section-lead">İhtiyaç analizinden sonra net fiyat verilir.</p>
    <div class="grid">
      <a class="card" href="<?= e(page_url('software')) ?>"><h3>Özel yazılım</h3><p>Yönetim panelleri, rezervasyon, sipariş sistemleri, entegrasyonlar.</p><span class="card-link">Özel yazılım →</span></a>
      <a class="card" href="<?= e(page_url('bugfix')) ?>"><h3>Hata düzeltme</h3><p>Sorun tespit edildikten sonra fiyat ve süre bildirilir.</p><span class="card-link">Hata düzeltme →</span></a>
    </div>
  </div>
</section>

<?php View::partial('faq', ['faqs' => $faqs, 'white' => true]); ?>
<?php View::partial('cta', ['title' => 'Size özel teklif alın']); ?>

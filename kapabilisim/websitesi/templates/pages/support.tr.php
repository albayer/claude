<?php /** @var array $maintenance  @var array $faqs */
$tam = null;
foreach ($maintenance as $m) { if ($m['code'] === 'tam-destek') { $tam = $m; } }
View::partial('page-hero', [
    'crumbs'  => ['Ana sayfa' => page_url('home'), 'Teknik Destek' => null],
    'title'   => 'Web sitesi bakım ve teknik destek',
    'lead'    => 'Sitenizin teknik tarafıyla siz uğraşmayın. Alan adı ve hosting yenilemelerini, güncellemeleri, yedeklemeyi ve düzeltmeleri biz takip ediyoruz. Sorun çıktığında muhatabınız belli.',
    'buttons' => [['Paket seçin', page_url('contact'), 'primary', false]],
]); ?>

<section class="section">
  <div class="wrap">
    <div class="grid" style="max-width:860px">
      <?php foreach ($maintenance as $m) { View::partial('plan-card', ['plan' => $m, 'show_features' => true, 'cta_url' => page_url('contact'), 'cta_label' => 'Bu paketi seçin']); } ?>
    </div>
    <?php if ($tam && $tam['price_other']): ?>
      <p class="note">Sitesi başka yerde yapılmış müşteriler için Tam Destek: aylık <?= e(money($tam['price_other'])) ?> veya yıllık <?= e(money($tam['price_other'] * 10)) ?> (KDV dahil).</p>
    <?php endif; ?>
  </div>
</section>

<section class="section section-white">
  <div class="wrap">
    <h2 class="section-title">Paketleri karşılaştırın</h2>
    <div class="table-wrap" style="margin-top:28px">
      <table class="t">
        <thead><tr><th scope="col" style="width:44%">Kapsam</th><th scope="col" style="width:28%">Temel Bakım</th><th scope="col" style="width:28%">Tam Destek</th></tr></thead>
        <tbody>
          <tr><th scope="row">Alan adı ve hosting yenileme (bedeli dahil)</th><td>✓</td><td>✓</td></tr>
          <tr><th scope="row">Yazılım ve güvenlik güncellemeleri</th><td>✓</td><td>✓</td></tr>
          <tr><th scope="row">Düzenli yedekleme</th><td>✓</td><td>✓</td></tr>
          <tr><th scope="row">Güvenlik ve erişilebilirlik takibi</th><td>✓</td><td>✓</td></tr>
          <tr><th scope="row">Site çökerse müdahale</th><td>✓</td><td>✓</td></tr>
          <tr><th scope="row">İçerik değişiklikleri</th><td>Kendiniz panelden yaparsınız</td><td>✓</td></tr>
          <tr><th scope="row">Tasarım değişiklikleri</th><td>—</td><td>Ekstra ücretsiz, biz yaparız*</td></tr>
          <tr><th scope="row">Hata düzeltme ve küçük geliştirmeler</th><td>—</td><td>✓</td></tr>
          <tr><th scope="row">Dönüş süresi</th><td>Birkaç saat içinde, öncelikli</td><td>Anlık</td></tr>
        </tbody>
      </table>
    </div>
    <p class="note">* Sitenin baştan kurgulanması veya bu büyüklükte yeni işler hariç.</p>
  </div>
</section>

<?php View::partial('faq', ['faqs' => $faqs]); ?>
<?php View::partial('cta', ['title' => 'Hangi paket size uygun, konuşalım']); ?>

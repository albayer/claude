<?php /** @var array $seoPlans  @var array $faqs */
$by = array_column($seoPlans, null, 'code');
$m  = $by['seo-aylik'] ?? null;
$y  = $by['seo-yillik'] ?? null;
ob_start(); ?>
<div class="plan">
  <h3>SEO hizmeti</h3>
  <?php if ($m): ?><p class="plan-price"><?= e(money($m['price'])) ?> <small style="display:inline">/ ay · KDV dahil</small></p><?php endif; ?>
  <?php if ($y): ?><p class="plan-meta">Yıllık <?= e(money($y['price'])) ?><?= $m ? ' (' . e(money($m['price'] * 12 - $y['price'])) . ' avantajlı)' : '' ?></p><?php endif; ?>
  <ul><li>Özel PHP ve WordPress siteler</li><li>Yerel SEO dahil</li><li>Aylık rapor</li></ul>
</div>
<?php $side = ob_get_clean();
View::partial('page-hero', [
    'crumbs'  => ['Ana sayfa' => page_url('home'), 'SEO' => null],
    'title'   => 'SEO hizmeti: müşterilerinizin aradığı yerde görünün',
    'lead'    => 'Sitenizin teknik altyapısını, içeriğini ve Google\'daki görünürlüğünü analiz ediyor, eksikleri düzeltiyoruz. Her ay ne yaptığımızı ve sonuçları raporluyoruz.',
    'buttons' => [['Ücretsiz ön analiz isteyin', page_url('contact'), 'primary', false]],
    'side'    => $side,
]); ?>

<section class="section">
  <div class="wrap">
    <h2 class="section-title" style="margin-bottom:32px">Neler yapıyoruz?</h2>
    <div class="grid">
      <div class="card"><h3>Teknik SEO</h3><p>Hız, mobil uyum, indekslenme sorunları, site haritası, yapılandırılmış veri.</p></div>
      <div class="card"><h3>İçerik ve kelime çalışması</h3><p>Müşterilerinizin Google'a ne yazdığını bulur, sayfalarınızı buna göre düzenleriz.</p></div>
      <div class="card"><h3>Yerel SEO</h3><p>Google Haritalar ve İşletme Profili ile bölgenizdeki aramalarda öne çıkın.</p></div>
      <div class="card"><h3>E-ticaret SEO</h3><p>Kategori ve ürün sayfaları, ürün yapılandırılmış verisi, Google Alışveriş.</p></div>
      <div class="card"><h3>Hatalı SEO'nun düzeltilmesi</h3><p>Daha önce yanlış kurgulanmış çalışmaları tespit edip düzeltiriz.</p></div>
      <div class="card"><h3>Aylık rapor</h3><p>Hangi aramalarda nereye geldiğinizi ve kaç ziyaretçi kazandığınızı görürsünüz.</p></div>
    </div>
  </div>
</section>

<section class="section section-white">
  <div class="wrap">
    <h2 class="section-title">Garanti vermiyoruz, ölçüyoruz</h2>
    <p class="section-lead">Google'da 1. sırayı hiçbir firma garanti edemez. "İlk sayfa garantisi" veren teklifler en sık karşılaşılan tuzaktır.</p>
    <ol class="steps">
      <li><p class="num">1</p><h3>Tanışma</h3><p>Hedeflerinizi ve sitenizi konuşuruz.</p></li>
      <li><p class="num">2</p><h3>Analiz</h3><p>Teknik ve içerik eksiklerini çıkarırız.</p></li>
      <li><p class="num">3</p><h3>Düzeltme</h3><p>Eksikleri adım adım düzeltip yayına alırız.</p></li>
      <li><p class="num">4</p><h3>Sürekli çalışma</h3><p>Aylık veya yıllık paketle çalışma ve raporlama devam eder.</p></li>
    </ol>
  </div>
</section>

<section class="section">
  <div class="wrap">
    <div class="callout">
      <h2>Yerel SEO</h2>
      <p>Bölgenizde hizmet veriyorsanız müşterileriniz sizi "yakınımdaki" aramalarda ve Google Haritalar'da arar. Google İşletme Profilinizi düzenler, sitenizi bölgenize göre kurgular, yorum ve konum bilgilerinizi tutarlı hale getiririz. Çiçekçi referanslarımızda yerel SEO çalışması yaptık. <a href="<?= e(page_url('anadolu')) ?>">Anadolu Yakası'ndaysanız →</a></p>
    </div>
  </div>
</section>

<?php View::partial('faq', ['faqs' => $faqs, 'white' => true]); ?>
<?php View::partial('cta', ['title' => 'Sitenizin SEO durumunu konuşalım']); ?>

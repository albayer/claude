<?php /** @var array $plans  @var array $maintenance  @var array $faqs */ ?>
<section class="hero" style="padding-bottom:56px">
  <div class="wrap">
    <p class="breadcrumb"><a href="<?= e(page_url('home')) ?>">Ana sayfa</a> / Web Tasarım</p>
    <h1 style="max-width:820px;font-size:48px">Web sitesi tasarımı: size uygun planı seçin</h1>
    <p class="hero-lead" style="margin-bottom:0;max-width:720px">Üç plan, tek yaklaşım: hazır tema yok, size özel kod. Tüm planlarda ilk yıl alan adı, hosting ve Temel Bakım dahil. Fiyatlar KDV dahildir.</p>
  </div>
</section>

<section class="section" style="padding-bottom:24px">
  <div class="wrap grid">
    <?php foreach ($plans as $plan) {
        View::partial('plan-card', ['plan' => $plan, 'show_features' => true, 'cta_url' => page_url('contact'), 'cta_label' => 'Teklif alın']);
    } ?>
  </div>
</section>

<section class="section" style="padding-top:32px">
  <div class="wrap">
    <div class="included">
      <h2>Tüm planlarda dahil</h2>
      <ul>
        <li>Size özel tasarım, mobil uyum</li><li>Yönetim paneli</li><li>İlk yıl alan adı + hosting</li><li>İlk yıl Temel Bakım</li>
        <li>Alan adı sizin adınıza</li><li>SSL sertifikası</li><li>KVKK ve gizlilik sayfaları</li><li>Temel teknik SEO altyapısı</li>
      </ul>
    </div>
  </div>
</section>

<section class="section section-white">
  <div class="wrap">
    <h2 class="section-title">Planları karşılaştırın</h2>
    <p class="section-lead">Hangi planın neyi içerdiği tek tabloda.</p>
    <div class="table-wrap">
      <table class="t">
        <thead><tr><th scope="col" style="width:40%">Özellik</th>
          <?php foreach ($plans as $p): ?><th scope="col" style="width:20%"><?= e($p['name_tr']) ?></th><?php endforeach; ?>
        </tr></thead>
        <tbody>
          <tr><th scope="row">Fiyat (KDV dahil)</th><?php foreach ($plans as $p): $l = Content::priceLabel($p); ?><td><strong><?= e($l['price'] . $l['suffix']) ?></strong></td><?php endforeach; ?></tr>
          <tr><th scope="row">Sayfa sayısı</th><td>5</td><td>Sınırsız</td><td>Sınırsız + mağaza</td></tr>
          <tr><th scope="row">Dil</th><td>1</td><td>2 (TR + EN)</td><td>2 (TR + EN)</td></tr>
          <tr><th scope="row">Blog, referans/portfolyo</th><td>✓</td><td>✓</td><td>✓</td></tr>
          <tr><th scope="row">SSS modülü</th><td>—</td><td>✓</td><td>✓</td></tr>
          <tr><th scope="row">Harita ve birden fazla şube/adres desteği</th><td>—</td><td>✓</td><td>✓</td></tr>
          <tr><th scope="row">Search Console + Analytics kurulumu</th><td>—</td><td>✓</td><td>✓</td></tr>
          <tr><th scope="row">Ürün, stok, sepet, sipariş yönetimi</th><td>—</td><td>—</td><td>✓</td></tr>
          <tr><th scope="row">Sanal POS entegrasyonu</th><td>—</td><td>—</td><td>✓</td></tr>
          <tr><th scope="row">Revizyon hakkı</th><td>3</td><td>5</td><td>5</td></tr>
          <tr><th scope="row">Yaklaşık süre</th><td>~12 gün</td><td>~17 gün</td><td>~27 gün</td></tr>
        </tbody>
      </table>
    </div>
    <p class="note">E-ticaret planına şu an dahil değil: kargo entegrasyonu, e-fatura / muhasebe entegrasyonu, pazaryeri (Trendyol, Hepsiburada) entegrasyonu.</p>
  </div>
</section>

<section class="section">
  <div class="wrap">
    <h2 class="section-title">Bakım ve destek seçenekleri</h2>
    <p class="section-lead">İlk yıl Temel Bakım her planda ücretsiz. Sonraki yıllarda dilediğiniz paketi seçin.</p>
    <div class="table-wrap">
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
        <tfoot><tr><th scope="row">Fiyat (KDV dahil)</th>
          <?php foreach ($maintenance as $m): $l = Content::priceLabel($m); ?>
            <td><strong><?= e($l['price'] . ' ' . $l['period']) ?></strong><?php if ($m['price_alt']): ?><br><span class="muted" style="font-size:14px">veya yıllık <?= e(money($m['price_alt'])) ?></span><?php endif; ?></td>
          <?php endforeach; ?>
        </tr></tfoot>
      </table>
    </div>
    <p class="note">* Sitenin baştan kurgulanması veya bu büyüklükte yeni işler hariç.</p>
  </div>
</section>

<?php View::partial('faq', ['faqs' => $faqs, 'white' => true]); ?>

<?php View::partial('cta', ['title' => 'Planınızı birlikte seçelim', 'text' => 'Arayın veya WhatsApp\'tan yazın, ihtiyacınıza uygun planı birlikte belirleyelim.']); ?>

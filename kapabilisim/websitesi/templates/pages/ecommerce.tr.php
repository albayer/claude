<?php /** @var array $plan  @var array $faqs  @var array $references */
View::partial('page-hero', [
    'crumbs'  => ['Ana sayfa' => page_url('home'), 'Web Tasarım' => page_url('web'), 'E-ticaret Sitesi' => null],
    'title'   => 'E-ticaret sitesi: aylık kira ödemediğiniz, size ait bir mağaza',
    'lead'    => 'Hazır e-ticaret paketlerinde her ay kira, bazılarında satış komisyonu ödersiniz. Size özel kodlanan e-ticaret sitesinde site sizindir: aylık kira yok, platform komisyonu yok.',
    'buttons' => [['Teklif alın', page_url('contact'), 'primary', false], ['Planları karşılaştırın', page_url('web'), 'outline', false]],
    'plan'    => $plan,
]); ?>

<section class="section">
  <div class="wrap">
    <h2 class="section-title">Hazır paket mi, size ait site mi?</h2>
    <p class="section-lead">Karar vermeden önce iki yolu yan yana koyun.</p>
    <div class="table-wrap">
      <table class="t">
        <thead><tr><th scope="col" style="width:34%"></th><th scope="col" style="width:33%">Hazır e-ticaret paketi</th><th scope="col" style="width:33%">KAPA ile size ait site</th></tr></thead>
        <tbody>
          <tr><th scope="row">Aylık ücret</th><td>Her ay paket ücreti</td><td class="yes">Yok (yalnızca yıllık bakım)</td></tr>
          <tr><th scope="row">Satış komisyonu</th><td>Pakete göre değişir</td><td class="yes">Yok</td></tr>
          <tr><th scope="row">Tasarım</th><td>Platformun temalarıyla sınırlı</td><td class="yes">Size özel</td></tr>
          <tr><th scope="row">Kodun sahibi</th><td>Platform</td><td class="yes">Siz</td></tr>
          <tr><th scope="row">Başka yere taşıma</th><td>Zor, çoğu zaman yeniden kurulum</td><td class="yes">Kod ve veriler sizde</td></tr>
          <tr><th scope="row">SEO kontrolü</th><td>Platformun izin verdiği kadar</td><td class="yes">Tam kontrol</td></tr>
        </tbody>
      </table>
    </div>
    <p class="note">Her iki yolda da sanal POS sağlayıcısının kendi işlem komisyonu geçerlidir.</p>
  </div>
</section>

<section class="section section-white">
  <div class="wrap">
    <h2 class="section-title" style="margin-bottom:32px">Mağazanızda neler var?</h2>
    <div class="grid">
      <div class="card"><h3>Ürün ve kategori yönetimi</h3><p>Varyant (beden, renk), stok takibi, toplu fiyat güncelleme.</p></div>
      <div class="card"><h3>Sepet ve üyelik</h3><p>Üye veya misafir alışverişi, sipariş geçmişi.</p></div>
      <div class="card"><h3>Sipariş yönetimi</h3><p>Siparişleri panelden takip edin, durumlarını güncelleyin.</p></div>
      <div class="card"><h3>Sanal POS</h3><p>iyzico, PayTR veya bankanızın POS'u: hangisini açarsanız entegre ederiz.</p></div>
      <div class="card"><h3>Kupon ve kargo ayarları</h3><p>İndirim kodları, kargo ücreti ve ücretsiz kargo limiti.</p></div>
      <div class="card"><h3>Google Alışveriş</h3><p>Ürünlerinizin Google Alışveriş'te görünmesi için otomatik ürün listesi.</p></div>
    </div>
  </div>
</section>

<?php if ($references): ?>
<section class="section">
  <div class="wrap">
    <h2 class="section-title">E-ticaret referanslarımız</h2>
    <p class="section-lead">Hepsinde tasarım, SEO ve yerel SEO.</p>
    <?php View::partial('references', ['references' => $references]); ?>
  </div>
</section>
<?php endif; ?>

<section class="section<?= $references ? ' section-white' : '' ?>" style="padding-top:<?= $references ? '80px' : '0' ?>">
  <div class="wrap">
    <div class="callout">
      <h2>Şu an pakete dahil olmayanlar</h2>
      <p>Kargo entegrasyonu (otomatik gönderi oluşturma), e-fatura / muhasebe entegrasyonu, pazaryeri entegrasyonu (Trendyol, Hepsiburada). İhtiyacınız varsa görüşmede konuşalım.</p>
    </div>
  </div>
</section>

<?php View::partial('faq', ['faqs' => $faqs, 'white' => !$references]); ?>
<?php View::partial('cta', ['title' => 'E-ticaret sitenizi konuşalım']); ?>

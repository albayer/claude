<?php /** @var array $faqs */
View::partial('page-hero', [
    'crumbs'  => ['Ana sayfa' => page_url('home'), 'Özel Yazılım' => null],
    'title'   => 'Özel yazılım geliştirme: işinize tam uyan web tabanlı yazılımlar',
    'lead'    => 'Hazır paketlerin karşılamadığı işler için PHP ile size özel yazılım geliştiriyoruz. Kullanmadığınız özelliklere para ödemezsiniz, kaynak kod sizin olur.',
    'buttons' => [['Teklif alın', page_url('contact'), 'primary', false]],
]); ?>

<section class="section">
  <div class="wrap">
    <h2 class="section-title" style="margin-bottom:32px">Neler geliştiriyoruz?</h2>
    <div class="grid">
      <div class="card"><h3>Yönetim panelleri</h3><p>Firmanıza özel içerik, kullanıcı ve veri yönetimi.</p></div>
      <div class="card"><h3>Rezervasyon ve randevu sistemleri</h3><p>Takvim, hatırlatma ve ödeme adımlarıyla.</p></div>
      <div class="card"><h3>Sipariş ve teklif sistemleri</h3><p>Müşteri talebinden faturaya kadar takip.</p></div>
      <div class="card"><h3>Müşteri takip araçları</h3><p>Müşteri kartları, görüşme notları, raporlar.</p></div>
      <div class="card"><h3>API entegrasyonları</h3><p>Mevcut sistemlerinizi birbirine bağlarız.</p></div>
      <div class="card"><h3>Mevcut siteye yeni özellik</h3><p>Sitenizin kodunu inceleyip ihtiyacınız olan özelliği ekleriz.</p></div>
    </div>
  </div>
</section>

<section class="section section-white">
  <div class="wrap">
    <h2 class="section-title">Nasıl çalışıyoruz?</h2>
    <p class="section-lead">Her proje farklı olduğu için fiyat, ihtiyaç analizinden sonra proje bazlı verilir.</p>
    <ol class="steps">
      <li><p class="num">1</p><h3>İhtiyaç analizi</h3><p>Ne yapılacağını ve kapsamı birlikte netleştiririz.</p></li>
      <li><p class="num">2</p><h3>Teklif ve plan</h3><p>Net fiyat ve zaman planı.</p></li>
      <li><p class="num">3</p><h3>Geliştirme</h3><p>Ara teslimlerle ilerleriz, siz de görürsünüz.</p></li>
      <li><p class="num">4</p><h3>Test ve teslim</h3><p>Birlikte test eder, teslim ederiz.</p></li>
      <li><p class="num">5</p><h3>Destek</h3><p>Teslimden sonraki 1 hafta içinde düzeltilmesini istediğiniz 5 maddeyi bildirirsiniz. Bunlar yapıldıktan sonra 1 ay boyunca yazılımın çalışmasında çıkan sorunlara müdahale ederiz.</p></li>
    </ol>
  </div>
</section>

<?php View::partial('faq', ['faqs' => $faqs]); ?>
<?php View::partial('cta', ['title' => 'Projenizi anlatın']); ?>

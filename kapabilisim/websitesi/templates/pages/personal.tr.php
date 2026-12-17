<?php /** @var array $plan  @var array $faqs */
View::partial('page-hero', [
    'crumbs'  => ['Ana sayfa' => page_url('home'), 'Web Tasarım' => page_url('web'), 'Kişisel Site' => null],
    'title'   => 'Kişisel web sitesi tasarımı: kendinizi ve işinizi profesyonelce tanıtın',
    'lead'    => 'Serbest çalışanlar, danışmanlar, sanatçılar, doktorlar ve avukatlar için size özel kodlanan, 5 sayfalık kişisel web sitesi. Bir yıl bakım ve hosting dahil.',
    'buttons' => [['Teklif alın', page_url('contact'), 'primary', false], ['Planları karşılaştırın', page_url('web'), 'outline', false]],
    'plan'    => $plan,
]); ?>

<section class="section">
  <div class="wrap">
    <h2 class="section-title" style="margin-bottom:32px">Kimler için?</h2>
    <div class="grid grid-sm">
      <div class="card"><h3>Serbest çalışanlar</h3><p>Tasarımcı, yazılımcı, çevirmen, fotoğrafçı: işlerinizi portfolyoda gösterin.</p></div>
      <div class="card"><h3>Danışmanlar ve eğitmenler</h3><p>Uzmanlığınızı, hizmetlerinizi ve yazılarınızı tek yerde toplayın.</p></div>
      <div class="card"><h3>Doktorlar, avukatlar, psikologlar</h3><p>Hastalarınızın ve danışanlarınızın sizi güvenle bulabileceği bir adres.</p></div>
      <div class="card"><h3>Sanatçılar</h3><p>Eserleriniz, sergileriniz ve iletişim bilgileriniz için sade bir vitrin.</p></div>
    </div>
  </div>
</section>

<section class="section section-white">
  <div class="wrap">
    <h2 class="section-title">5 sayfanın içeriği</h2>
    <p class="section-lead">Blog yazıları ve yasal sayfalar 5 sayfaya dahil değildir.</p>
    <ol class="steps">
      <li><p class="num">1</p><h3>Ana sayfa</h3><p>Kısa tanıtım, öne çıkan hizmetler veya işler, yorum alanı, iletişim butonu.</p></li>
      <li><p class="num">2</p><h3>Hakkımda</h3><p>Hikayeniz, uzmanlık alanlarınız, eğitim ve sertifikalar, fotoğrafınız.</p></li>
      <li><p class="num">3</p><h3>Hizmetler veya Portfolyo</h3><p>Birini seçersiniz. Panelden istediğiniz kadar hizmet veya çalışma eklenir.</p></li>
      <li><p class="num">4</p><h3>Blog</h3><p>Yazı listesi ve yazı sayfaları. Sınırsız yazı.</p></li>
      <li><p class="num">5</p><h3>İletişim</h3><p>Form, telefon, WhatsApp, e-posta, sosyal medya, isteğe bağlı harita.</p></li>
    </ol>
    <p class="note" style="margin-top:28px">Ekstra sayfa talebiniz varsa lütfen bize iletin. Sayfanın içeriğine ve işlevine göre sayfa başına 2.000 – 5.000 TL ek ücret uygulanır.</p>
  </div>
</section>

<section class="section">
  <div class="wrap split">
    <div>
      <h2 class="section-title">Hazır site kurucuyla kendim yapsam?</h2>
      <p class="section-lead">Hazır site kurucular hızlı başlamak için iyidir. Size özel bir site ise şu farkları getirir:</p>
    </div>
    <div class="features">
      <div><h3>Size özel tasarım</h3><p>Binlerce sitede kullanılan bir şablon yerine, size ait bir görünüm.</p></div>
      <div><h3>Tam SEO kontrolü</h3><p>Sayfa başlıkları, açıklamalar, site haritası ve hız baştan doğru kurulur.</p></div>
      <div><h3>Alan adı ve site sizin</h3><p>Platforma bağlı kalmazsınız. Alan adı sizin adınıza alınır.</p></div>
      <div><h3>Bakım dahil</h3><p>İlk yıl güncelleme, yedekleme ve güvenlik takibi bizden.</p></div>
    </div>
  </div>
</section>

<?php View::partial('faq', ['faqs' => $faqs, 'white' => true]); ?>
<?php View::partial('cta', ['title' => 'Kişisel sitenizi konuşalım']); ?>

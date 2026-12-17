<?php /** @var array $plan  @var array $faqs */
View::partial('page-hero', [
    'crumbs'  => ['Ana sayfa' => page_url('home'), 'Web Tasarım' => page_url('web'), 'Kurumsal Site' => null],
    'title'   => 'Kurumsal web tasarım: şirketinizi doğru anlatan, size ait bir site',
    'lead'    => 'Hizmetlerinizi, referanslarınızı ve kurumsal kimliğinizi anlatan; Türkçe ve İngilizce, yönetim panelli, SEO altyapısı baştan kurulu kurumsal web sitesi. Hazır tema yok, size özel kod.',
    'buttons' => [['Teklif alın', page_url('contact'), 'primary', false], ['Planları karşılaştırın', page_url('web'), 'outline', false]],
    'plan'    => $plan,
]); ?>

<section class="section">
  <div class="wrap">
    <h2 class="section-title" style="margin-bottom:32px">Kurumsal sitenizde neler var?</h2>
    <div class="grid">
      <div class="card"><h3>Sınırsız sayfa ve hizmet</h3><p>Her hizmetiniz için ayrı sayfa. Yenilerini panelden kendiniz eklersiniz.</p></div>
      <div class="card"><h3>Türkçe + İngilizce</h3><p>İki dil, Google'ın doğru dili göstermesi için hreflang etiketleriyle.</p></div>
      <div class="card"><h3>Blog, referans ve SSS</h3><p>Uzmanlığınızı gösteren içerikler ve müşteri sorularına hazır cevaplar.</p></div>
      <div class="card"><h3>Harita ve birden fazla şube/adres</h3><p>Her şubenizin adresi, telefonu ve haritası ayrı ayrı gösterilir.</p></div>
      <div class="card"><h3>Search Console ve Analytics</h3><p>Sitenizin Google'daki performansını ve ziyaretçilerinizi baştan ölçeriz.</p></div>
      <div class="card"><h3>Yönetim paneli</h3><p>Metin, görsel, hizmet ve yazıları teknik bilgi gerekmeden güncellersiniz.</p></div>
    </div>
  </div>
</section>

<section class="section section-white">
  <div class="wrap">
    <h2 class="section-title">Yaklaşık 17 günde yayında</h2>
    <p class="section-lead">Taslak üzerinde 5 revizyon hakkınız var. Yayından sonra içeriği panelden siz yönetirsiniz.</p>
    <ol class="steps">
      <li><p class="num">1–2</p><h3>Tanışma ve kimlik analizi</h3><p>Hedeflerinizi, hizmetlerinizi ve müşterilerinizi konuşuruz.</p></li>
      <li><p class="num">3</p><h3>Sektör araştırması</h3><p>Sektörünüzdeki siteleri ve Google'da neyin arandığını inceleriz.</p></li>
      <li><p class="num">4</p><h3>Taslak tasarım · 7 gün</h3><p>Taslağı sunarız, birlikte son halini veririz.</p></li>
      <li><p class="num">5</p><h3>Geliştirme ve yayın · 10 gün</h3><p>Kodlar, içerikleri yerleştirir, siteyi yayına alırız.</p></li>
    </ol>
  </div>
</section>

<?php View::partial('faq', ['faqs' => $faqs]); ?>
<?php View::partial('cta', ['title' => 'Kurumsal sitenizi konuşalım']); ?>

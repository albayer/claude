<?php /** @var array $faqs */
View::partial('page-hero', [
    'crumbs'  => ['Ana sayfa' => page_url('home'), 'Hata Düzeltme' => null],
    'title'   => 'Web sitesi hata düzeltme: siteniz çalışmıyorsa müşteri kaybediyorsunuz',
    'lead'    => 'Açılmayan sayfalar, çalışmayan formlar, beyaz ekran, yavaşlık. Özel PHP ve WordPress sitelerde sorunu tespit edip düzeltiyoruz. Sitenizi başka firma yapmış olsa bile.',
    'buttons' => [['Sorununuzu anlatın', page_url('contact'), 'primary', false], ['WhatsApp\'tan yazın', whatsapp_url(), 'outline', true]],
]); ?>

<section class="section">
  <div class="wrap">
    <h2 class="section-title" style="margin-bottom:32px">Sık çözdüğümüz sorunlar</h2>
    <div class="grid">
      <div class="card"><h3>Site açılmıyor</h3><p>Sunucu, alan adı, veritabanı bağlantısı veya kod kaynaklı sorunlar.</p></div>
      <div class="card"><h3>Beyaz ekran ve kritik hata</h3><p>WordPress'te "sitede kritik bir hata oluştu" ve boş sayfa hataları.</p></div>
      <div class="card"><h3>503, 500, 404 hataları</h3><p>Sunucu ve yönlendirme hataları.</p></div>
      <div class="card"><h3>Form çalışmıyor</h3><p>İletişim formundan mesaj gelmiyorsa her gün müşteri kaçıyor olabilir.</p></div>
      <div class="card"><h3>Site çok yavaş</h3><p>Yavaş siteler hem ziyaretçiyi hem Google sıralamanızı kaybettirir.</p></div>
      <div class="card"><h3>Eski PHP sürümü</h3><p>Hosting PHP'yi güncelleyince bozulan siteleri yeni sürüme uyarlarız.</p></div>
    </div>
  </div>
</section>

<section class="section section-white">
  <div class="wrap">
    <h2 class="section-title">Nasıl ilerliyoruz?</h2>
    <p class="section-lead">Fiyat, sorun tespit edildikten sonra proje bazlı bildirilir. Onayınız olmadan işe başlanmaz.</p>
    <ol class="steps">
      <li><p class="num">1</p><h3>Sorunu bildirin</h3><p>Telefon, WhatsApp veya form ile.</p></li>
      <li><p class="num">2</p><h3>Tespit</h3><p>Siteye erişip sorunun kaynağını buluruz.</p></li>
      <li><p class="num">3</p><h3>Fiyat ve süre</h3><p>Net fiyatı ve süreyi bildiririz.</p></li>
      <li><p class="num">4</p><h3>Düzeltme ve test</h3><p>Onayınızla düzeltir, test eder, size raporlarız.</p></li>
    </ol>
  </div>
</section>

<section class="section">
  <div class="wrap">
    <div class="callout">
      <h2>Sorunlar tekrar etmesin</h2>
      <p>Düzeltmeden sonra güncelleme, yedekleme ve takip için Temel Bakım veya Tam Destek paketlerine bakın. <a href="<?= e(page_url('support')) ?>">Teknik destek paketleri →</a></p>
    </div>
  </div>
</section>

<?php View::partial('faq', ['faqs' => $faqs, 'white' => true]); ?>
<?php View::partial('cta', ['title' => 'Sitenizdeki sorunu anlatın']); ?>

<?php
$photo = Settings::get('about_photo');
View::partial('page-hero', [
    'crumbs' => ['Ana sayfa' => page_url('home'), 'Hakkımızda' => null],
    'title'  => 'Hakkımızda',
    'lead'   => 'KAPA Bilişim, web tasarım, yazılım ve SEO alanında 15 yılı aşkın tecrübeye sahip bir yazılım ekibidir. Maltepe, İstanbul\'dan Türkiye geneline ve yurt dışına hizmet veriyoruz.',
    'side'   => $photo !== '' ? '<img class="photo" src="' . e(Upload::url('brand', $photo)) . '" alt="KAPA Bilişim ekibi" width="800" height="450">' : null,
]); ?>

<section class="section">
  <div class="wrap split">
    <div><h2 class="section-title">Biz kimiz?</h2></div>
    <div class="text-block">
      <p>15 yılı aşkın süredir PHP ile web siteleri ve web tabanlı yazılımlar geliştiriyor, bu sitelerin Google'da bulunabilmesi için SEO çalışmaları yapıyoruz.</p>
      <p>Odaklı bir ekibiz. Projenizi baştan sona aynı ekip tasarlar, kodlar ve destekler. Sizinle konuşan kişi, sitenizi yazan kişidir; aradaki aktarımlarda bilgi kaybolmaz.</p>
    </div>
  </div>
  <div class="wrap split" style="margin-top:48px">
    <div><h2 class="section-title">Hedefimiz</h2></div>
    <div class="text-block">
      <p>İşletmelerin internette doğru ve güvenilir şekilde temsil edilmesi. Bir web sitesinin sadece iyi görünmesi yetmez; bulunması, hızlı açılması ve müşteri getirmesi gerekir.</p>
      <p>Bunu şeffaf fiyat, net takvim ve ulaşılabilir destekle yapıyor, çalıştığımız her işletmeyle uzun soluklu bir ilişki kurmayı hedefliyoruz.</p>
    </div>
  </div>
  <div class="wrap">
    <div class="stats">
      <div><strong>15+ yıl</strong><span>sektör tecrübesi</span></div>
      <div><strong>Tek ekipte</strong><span>tasarım · yazılım · SEO · destek</span></div>
      <div><strong>Maltepe, İstanbul</strong><span>merkezli; Türkiye geneli ve yurt dışı</span></div>
    </div>
  </div>
</section>

<section class="section section-white">
  <div class="wrap">
    <h2 class="section-title" style="margin-bottom:32px">Nasıl çalışıyoruz?</h2>
    <div class="features">
      <div><h3>Hazır tema yok</h3><p>Her siteyi ihtiyaca göre PHP ile kodluyoruz.</p></div>
      <div><h3>SEO işin başından</h3><p>Siteyi kuran ve SEO'sunu yapan aynı ekip.</p></div>
      <div><h3>Şeffaf fiyat</h3><p>Fiyatlarımız KDV dahil ve sitede yazılı.</p></div>
      <div><h3>Sıralama garantisi yok</h3><p>Kimsenin veremeyeceği sözü vermiyoruz; ilerlemeyi raporluyoruz.</p></div>
      <div><h3>Siteniz size ait</h3><p>Alan adı sizin adınıza, kod sizde.</p></div>
      <div><h3>Ulaşılabiliriz</h3><p>Telefon, WhatsApp, e-posta ve yüz yüze.</p></div>
    </div>
  </div>
</section>

<section class="section">
  <div class="wrap">
    <h2 class="section-title">Kimin için çalışıyoruz?</h2>
    <p class="section-lead">Sektör ayırmıyoruz. Bireysel ve kurumsal herkesle çalışıyoruz.</p>
    <div class="grid grid-sm">
      <a class="card" href="<?= e(page_url('web')) ?>"><h3>Sitesi olmayanlar</h3><p>İlk web sitesini yaptırmak isteyenler.</p><span class="card-link">Planlar →</span></a>
      <a class="card" href="<?= e(page_url('seo')) ?>"><h3>Sitesi müşteri getirmeyenler</h3><p>Google'da bulunamayan siteler için SEO.</p><span class="card-link">SEO →</span></a>
      <a class="card" href="<?= e(page_url('bugfix')) ?>"><h3>Sitesi eski veya bozuk olanlar</h3><p>Yenileme, hata düzeltme ve bakım.</p><span class="card-link">Hata düzeltme →</span></a>
      <a class="card" href="<?= e(page_url('support')) ?>"><h3>Eski firmasına ulaşamayanlar</h3><p>Sitenizi devralır, bakımını üstleniriz.</p><span class="card-link">Teknik destek →</span></a>
    </div>
  </div>
</section>

<?php View::partial('cta', ['title' => 'Tanışalım']); ?>

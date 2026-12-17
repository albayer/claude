<?php /** @var array $faqs  @var array $references */
$photo = Settings::get('local_photo');
View::partial('page-hero', [
    'crumbs'  => ['Ana sayfa' => page_url('home'), 'Anadolu Yakası Web Tasarım' => null],
    'title'   => 'Anadolu Yakası web tasarım: Maltepe\'den, yüz yüze görüşerek',
    'lead'    => 'Maltepe\'deyiz. Anadolu Yakası\'ndaki işletmelerle tanışma ve taslak toplantılarını yüz yüze yapabiliyoruz. Web sitesi, SEO ve teknik destek tek elden.',
    'buttons' => [['Görüşme ayarlayın', page_url('contact'), 'primary', false], ['Planları inceleyin', page_url('web'), 'outline', false]],
    'side'    => $photo !== '' ? '<img class="photo" src="' . e(Upload::url('brand', $photo)) . '" alt="KAPA Bilişim, Maltepe" width="800" height="450">' : null,
]); ?>

<section class="section">
  <div class="wrap">
    <h2 class="section-title" style="margin-bottom:32px">Neden yerel bir web tasarımcı?</h2>
    <div class="grid grid-sm">
      <div class="card"><h3>Yüz yüze tanışma</h3><p>Markanızı ve işinizi ekran başında değil, karşılıklı konuşarak anlarız.</p></div>
      <div class="card"><h3>Taslağı birlikte inceleme</h3><p>7 günde hazırlanan taslağı isterseniz yan yana oturup üzerinden geçeriz.</p></div>
      <div class="card"><h3>Yerel SEO deneyimi</h3><p>Müşterileriniz "Kadıköy çiçekçi", "Maltepe diş hekimi" gibi bölge adlarıyla arar. Sitenizi buna göre kurarız.</p></div>
      <div class="card"><h3>Sorun çıktığında ulaşılabilir</h3><p>Aynı yakadayız. Telefonla, WhatsApp'tan veya yüz yüze.</p></div>
    </div>
  </div>
</section>

<section class="section section-white">
  <div class="wrap">
    <h2 class="section-title">Hizmet verdiğimiz bölgeler</h2>
    <p class="section-lead" style="margin-bottom:0">Maltepe merkezli çalışıyoruz. Anadolu Yakası'nın tüm ilçelerine yüz yüze, Türkiye geneli ve yurt dışına uzaktan hizmet veriyoruz.</p>
    <ul class="chips">
      <?php foreach (['Maltepe', 'Kartal', 'Kadıköy', 'Pendik', 'Tuzla', 'Ataşehir', 'Üsküdar', 'Ümraniye', 'Çekmeköy', 'Sancaktepe', 'Sultanbeyli', 'Beykoz'] as $d): ?><li><?= e($d) ?></li><?php endforeach; ?>
    </ul>
  </div>
</section>

<?php if ($references): ?>
<section class="section">
  <div class="wrap">
    <h2 class="section-title">Anadolu Yakası'ndan referanslar</h2>
    <p class="section-lead">Beykoz'daki iki işletmenin sitelerini tasarladık, yerel SEO çalışmalarını yaptık.</p>
    <?php View::partial('references', ['references' => $references]); ?>
  </div>
</section>
<?php endif; ?>

<section class="section<?= $references ? ' section-white' : '' ?>">
  <div class="wrap">
    <h2 class="section-title" style="margin-bottom:32px">Hizmetlerimiz</h2>
    <div class="grid">
      <a class="card" href="<?= e(page_url('web')) ?>"><h3>Web tasarımı</h3><p>Kişisel, kurumsal ve e-ticaret siteleri. <?= e(money(Content::plan('kisisel')['price'] ?? 25000)) ?>'den başlayan.</p><span class="card-link">Planlar →</span></a>
      <a class="card" href="<?= e(page_url('seo')) ?>"><h3>SEO ve yerel SEO</h3><p>Bölgenizdeki aramalarda ve Google Haritalar'da görünürlük.</p><span class="card-link">SEO →</span></a>
      <a class="card" href="<?= e(page_url('support')) ?>"><h3>Teknik destek</h3><p>Bakım, güncelleme, hata düzeltme.</p><span class="card-link">Paketler →</span></a>
    </div>
  </div>
</section>

<?php View::partial('faq', ['faqs' => $faqs, 'white' => !$references]); ?>
<?php View::partial('cta', ['title' => 'Anadolu Yakası\'ndaysanız tanışalım']); ?>

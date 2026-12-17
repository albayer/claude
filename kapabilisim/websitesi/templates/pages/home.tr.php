<?php
/** @var array $plans  @var array $references  @var array $faqs */
$check = '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>';
?>
<section class="hero">
  <div class="wrap hero-grid">
    <div class="hero-main">
      <p class="badge">Maltepe, İstanbul · Türkiye geneli ve yurt dışı</p>
      <h1>İstanbul web tasarım ve SEO: size özel kodlanan, Google'da bulunan siteler</h1>
      <p class="hero-lead">Hazır tema yok. İşletmenize özel PHP ile kodlanan, hızlı, mobil uyumlu ve SEO altyapısı baştan kurulu web siteleri. Yönetim paneliyle içeriğinizi kendiniz güncellersiniz.</p>
      <div class="btn-row">
        <a class="btn btn-primary" href="<?= e(page_url('web')) ?>">Planları inceleyin</a>
        <a class="btn btn-outline" href="<?= e(whatsapp_url()) ?>" target="_blank" rel="noopener">WhatsApp'tan yazın</a>
      </div>
      <ul class="checks">
        <li><?= $check ?>Alan adı sizin adınıza</li>
        <li><?= $check ?>İlk yıl bakım dahil</li>
        <li><?= $check ?>7 günde taslak tasarım</li>
        <li><?= $check ?>KDV dahil, şeffaf fiyat</li>
      </ul>
    </div>
    <div class="hero-side" aria-hidden="true">
      <div style="background:var(--ink);border-radius:16px;padding:20px">
        <div style="display:flex;gap:6px;margin-bottom:16px"><span style="width:10px;height:10px;border-radius:50%;background:#3A4A66"></span><span style="width:10px;height:10px;border-radius:50%;background:#3A4A66"></span><span style="width:10px;height:10px;border-radius:50%;background:#3A4A66"></span></div>
        <div style="background:#16264A;border-radius:10px;padding:20px;font:13px/1.8 ui-monospace,Menlo,monospace;color:#9FB3D9;overflow:hidden">
          <div><span style="color:#7EA2FF">&lt;title&gt;</span><span style="color:#fff">Kurumsal Web Tasarım | Firmanız</span><span style="color:#7EA2FF">&lt;/title&gt;</span></div>
          <div><span style="color:#7EA2FF">&lt;meta</span> name="description" content="…"<span style="color:#7EA2FF">&gt;</span></div>
          <div><span style="color:#7EA2FF">&lt;link</span> rel="alternate" hreflang="en"<span style="color:#7EA2FF">&gt;</span></div>
          <div><span style="color:#7EA2FF">&lt;script</span> type="application/ld+json"<span style="color:#7EA2FF">&gt;</span></div>
        </div>
        <div style="background:#fff;border-radius:10px;padding:20px;margin-top:16px">
          <div style="display:flex;justify-content:space-between;align-items:baseline;margin-bottom:12px"><span style="font-weight:600;font-size:14px">Organik ziyaretçi</span><span style="font-size:13px;color:var(--muted)">örnek grafik</span></div>
          <svg width="100%" height="120" viewBox="0 0 400 120" preserveAspectRatio="none"><path d="M0 110 L50 104 L100 98 L150 90 L200 76 L250 64 L300 44 L350 32 L400 14 L400 120 L0 120 Z" fill="#EAF0FF"/><path d="M0 110 L50 104 L100 98 L150 90 L200 76 L250 64 L300 44 L350 32 L400 14" fill="none" stroke="#2457F5" stroke-width="3"/></svg>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="section">
  <div class="wrap">
    <h2 class="section-title">Hizmetlerimiz</h2>
    <p class="section-lead">Tasarım, yazılım, SEO ve teknik destek tek elden. Sorun çıktığında muhatabınız belli.</p>
    <div class="grid">
      <a class="card" href="<?= e(page_url('web')) ?>"><h3>Web Tasarımı</h3><p>Kişisel, kurumsal ve e-ticaret siteleri. Size özel kod, yönetim paneli ve SEO altyapısı.</p><span class="card-link">25.000 TL'den başlayan →</span></a>
      <a class="card" href="<?= e(page_url('seo')) ?>"><h3>SEO</h3><p>Teknik altyapı, içerik ve yerel SEO ile doğru aramalarda görünürlük. Her ay şeffaf rapor.</p><span class="card-link">Aylık 10.000 TL →</span></a>
      <a class="card" href="<?= e(page_url('software')) ?>"><h3>Özel Yazılım</h3><p>Yönetim panelleri, rezervasyon ve sipariş sistemleri, entegrasyonlar. İşinize tam uyan PHP yazılımlar.</p><span class="card-link">Teklif alın →</span></a>
      <a class="card" href="<?= e(page_url('bugfix')) ?>"><h3>Hata Düzeltme</h3><p>Açılmayan sayfalar, çalışmayan formlar, yavaşlık. Özel PHP ve WordPress sitelerde hızlı çözüm.</p><span class="card-link">Teklif alın →</span></a>
      <a class="card" href="<?= e(page_url('support')) ?>"><h3>Teknik Destek</h3><p>Alan adı ve hosting yenileme, güncelleme, yedekleme. Temel Bakım veya Tam Destek.</p><span class="card-link">Yıllık 25.000 TL'den →</span></a>
      <div class="card card-dark"><h3>Hangisine ihtiyacınız var?</h3><p>Arayın, birlikte karar verelim.</p><a href="<?= e(tel_url()) ?>"><?= e(Settings::get('site_phone')) ?></a></div>
    </div>
  </div>
</section>

<section class="section section-white">
  <div class="wrap">
    <h2 class="section-title">Web sitesi planları</h2>
    <p class="section-lead">Tüm planlarda ilk yıl alan adı, hosting ve Temel Bakım dahil. Fiyatlar KDV dahil.</p>
    <div class="grid">
      <?php foreach ($plans as $plan) { View::partial('plan-card', ['plan' => $plan, 'show_features' => false]); } ?>
    </div>
    <p style="margin:28px 0 0"><a class="btn btn-outline btn-sm" href="<?= e(page_url('web')) ?>">Planları karşılaştırın →</a></p>
  </div>
</section>

<section class="section">
  <div class="wrap split">
    <div>
      <h2 class="section-title">Neden KAPA Bilişim?</h2>
      <p class="muted" style="font-size:18px;margin:0">Web sitesi yaptıran işletmelerin en sık yaşadığı sorunlara göre çalışıyoruz: uzayan işler, ulaşılamayan firmalar, kısıtlı paneller.</p>
    </div>
    <div class="features">
      <div><h3>Hazır tema yok, size özel kod</h3><p>Şişkin tema ve eklentiler yerine ihtiyaca göre PHP ile kodlanır: daha hızlı, daha güvenli.</p></div>
      <div><h3>SEO işin başından</h3><p>SEO sonradan eklenmez, altyapıya baştan yerleştirilir.</p></div>
      <div><h3>Net takvim</h3><p>7 günde taslak tasarım, onayınızdan sonra plana göre 5–20 günde teslim.</p></div>
      <div><h3>Siteniz ve alan adınız size ait</h3><p>Alan adı sizin adınıza alınır. Bizden ayrılsanız bile hiçbir şey kaybetmezsiniz.</p></div>
      <div><h3>Tek elden çözüm</h3><p>Tasarım, yazılım, hosting ve destek aynı yerde. Kimse topu başkasına atmaz.</p></div>
      <div><h3>Sıralama garantisi vermiyoruz</h3><p>Google'da 1. sırayı kimse garanti edemez. Biz ilerlemeyi aylık raporla gösteririz.</p></div>
    </div>
  </div>
</section>

<section class="section section-white">
  <div class="wrap">
    <h2 class="section-title" style="margin-bottom:40px">Nasıl çalışıyoruz?</h2>
    <ol class="steps">
      <li><p class="num">01</p><h3>Tanışma</h3><p>Taleplerinizi dinliyoruz.</p></li>
      <li><p class="num">02</p><h3>Kimlik analizi</h3><p>Markanızı, hedef kitlenizi ve hedeflerinizi çıkarıyoruz.</p></li>
      <li><p class="num">03</p><h3>Sektör araştırması</h3><p>Sektörünüzdeki siteleri inceliyoruz.</p></li>
      <li><p class="num">04</p><h3>Taslak · 7 gün</h3><p>Taslağı sunuyoruz, birlikte son halini veriyoruz.</p></li>
      <li><p class="num">05</p><h3>Geliştirme ve yayın</h3><p>Onaydan sonra kodlayıp yayına alıyoruz.</p></li>
    </ol>
  </div>
</section>

<section class="section">
  <div class="wrap">
    <h2 class="section-title">Referanslar</h2>
    <p class="section-lead">Tüm projelerde tasarım ve SEO. E-ticaret sitelerinde yerel SEO.</p>
    <?php View::partial('references', ['references' => $references]); ?>
    <p class="more-link"><a href="<?= e(page_url('references')) ?>">Tüm referanslar →</a></p>
  </div>
</section>

<?php View::partial('faq', ['faqs' => $faqs, 'white' => true]); ?>

<?php View::partial('cta', ['title' => 'Projenizi konuşalım', 'text' => 'Maltepe\'deyiz, Anadolu Yakası\'nda yüz yüze görüşebiliriz. Türkiye geneli ve yurt dışına uzaktan hizmet veriyoruz.']); ?>

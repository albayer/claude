<?php /** @var array $references */ ?>
<section class="hero page-hero">
  <div class="wrap">
    <p class="breadcrumb"><a href="<?= e(page_url('home')) ?>">Ana sayfa</a> / Referanslar</p>
    <h1>Referanslar: tasarladığımız ve kodladığımız siteler</h1>
    <p class="hero-lead">Tüm projelerde tasarım, yazılım ve SEO bizden. E-ticaret sitelerinde yerel SEO çalışması da yaptık.</p>
  </div>
</section>
<section class="section">
  <div class="wrap">
    <?php if ($references): View::partial('references', ['references' => $references, 'detailed' => true]); else: ?>
      <p class="muted">Referanslar yakında eklenecek.</p>
    <?php endif; ?>
  </div>
</section>
<?php View::partial('cta', ['title' => 'Sıradaki proje sizinki olsun']); ?>

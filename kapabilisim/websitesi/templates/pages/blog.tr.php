<?php /** @var array $posts */ ?>
<section class="hero page-hero">
  <div class="wrap">
    <p class="breadcrumb"><a href="<?= e(page_url('home')) ?>">Ana sayfa</a> / Blog</p>
    <h1>Blog: web tasarım, SEO ve yazılım üzerine</h1>
    <p class="hero-lead">İşletmenizin web sitesi ve Google görünürlüğü için pratik bilgiler.</p>
  </div>
</section>
<section class="section">
  <div class="wrap">
    <?php if ($posts): ?>
      <div class="grid"><?php foreach ($posts as $p) { View::partial('post-card', ['p' => $p]); } ?></div>
    <?php else: ?>
      <p class="muted">İlk yazılarımız yakında burada.</p>
    <?php endif; ?>
  </div>
</section>
<?php View::partial('cta', ['title' => 'Sorunuz mu var?']); ?>

<?php /** @var array $posts */ ?>
<section class="hero page-hero">
  <div class="wrap">
    <p class="breadcrumb"><a href="<?= e(page_url('home')) ?>">Home</a> / Blog</p>
    <h1>Blog: websites, SEO and software</h1>
    <p class="hero-lead">Practical notes for businesses running a website in Turkey.</p>
  </div>
</section>
<section class="section">
  <div class="wrap">
    <?php if ($posts): ?>
      <div class="grid"><?php foreach ($posts as $p) { View::partial('post-card', ['p' => $p]); } ?></div>
    <?php else: ?>
      <p class="muted">Articles coming soon.</p>
    <?php endif; ?>
  </div>
</section>
<?php View::partial('cta', ['title' => 'Have a question?']); ?>

<?php /** @var array $references */ ?>
<section class="hero page-hero">
  <div class="wrap">
    <p class="breadcrumb"><a href="<?= e(page_url('home')) ?>">Home</a> / References</p>
    <h1>Our work: websites we designed and built</h1>
    <p class="hero-lead">Design, code and SEO by our team. Local SEO for the e-commerce projects.</p>
  </div>
</section>
<section class="section">
  <div class="wrap">
    <?php if ($references): View::partial('references', ['references' => $references, 'detailed' => true]); else: ?>
      <p class="muted">Projects coming soon.</p>
    <?php endif; ?>
  </div>
</section>
<?php View::partial('cta', ['title' => 'Tell us about your project']); ?>

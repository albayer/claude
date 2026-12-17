<?php /** @var array $plans  @var array $maintenance  @var array $faqs */ ?>
<section class="hero" style="padding-bottom:56px">
  <div class="wrap">
    <p class="breadcrumb"><a href="<?= e(page_url('home')) ?>">Home</a> / Web Design</p>
    <h1 style="max-width:820px;font-size:48px">Website development in Turkey: choose your plan</h1>
    <p class="hero-lead" style="margin-bottom:0;max-width:720px">Three plans, one approach: no ready-made themes, custom code. Domain, hosting and Basic Maintenance are included for the first year in every plan.</p>
  </div>
</section>

<section class="section">
  <div class="wrap">
    <div class="grid">
      <?php foreach ($plans as $plan) {
          View::partial('plan-card', ['plan' => $plan, 'show_features' => true, 'cta_url' => page_url('contact'), 'cta_label' => 'Get a quote']);
      } ?>
    </div>
  </div>
</section>

<section class="section section-white">
  <div class="wrap">
    <h2 class="section-title">Included in every plan</h2>
    <div class="grid grid-sm" style="margin-top:28px">
      <div class="card"><h3>Custom design</h3><p>Built for your brand, mobile-friendly.</p></div>
      <div class="card"><h3>First year included</h3><p>Domain, hosting and Basic Maintenance.</p></div>
      <div class="card"><h3>Your domain, your code</h3><p>The domain is registered in your name.</p></div>
      <div class="card"><h3>KVKK pages</h3><p>Privacy notice, privacy and cookie policy.</p></div>
    </div>
  </div>
</section>

<section class="section">
  <div class="wrap">
    <h2 class="section-title">Maintenance after the first year</h2>
    <div class="grid" style="margin-top:28px">
      <?php foreach ($maintenance as $m) { View::partial('plan-card', ['plan' => $m, 'show_features' => true]); } ?>
    </div>
  </div>
</section>

<section class="section section-white">
  <div class="wrap">
    <h2 class="section-title">English translations</h2>
    <p class="section-lead" style="margin:0">Translations are made with DeepL, connected to your admin panel. You review and publish them.</p>
  </div>
</section>

<?php View::partial('faq', ['faqs' => $faqs]); ?>

<?php View::partial('cta', ['title' => 'Let\'s choose the right plan together']); ?>

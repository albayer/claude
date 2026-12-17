<?php
$photo = Settings::get('about_photo');
View::partial('page-hero', [
    'crumbs' => ['Home' => page_url('home'), 'About' => null],
    'title'  => 'About KAPA Bilişim',
    'lead'   => 'A software team with over 15 years of experience in web design, development and SEO, based in Maltepe, Istanbul. We work with businesses across Turkey and abroad.',
    'side'   => $photo !== '' ? '<img class="photo" src="' . e(Upload::url('brand', $photo)) . '" alt="KAPA Bilişim team" width="800" height="450">' : null,
]); ?>

<section class="section">
  <div class="wrap split">
    <div><h2 class="section-title">Who we are</h2></div>
    <div class="text-block">
      <p>For more than 15 years we have been building websites and web-based software in PHP, and doing the SEO work that helps those sites get found on Google.</p>
      <p>We are a focused team. The same people design, build and support your project from start to finish, so nothing gets lost between hand-overs.</p>
    </div>
  </div>
  <div class="wrap">
    <div class="stats">
      <div><strong>15+ years</strong><span>in the industry</span></div>
      <div><strong>One team</strong><span>design · development · SEO · support</span></div>
      <div><strong>Istanbul</strong><span>serving Turkey and abroad</span></div>
    </div>
  </div>
</section>

<section class="section section-white">
  <div class="wrap">
    <h2 class="section-title" style="margin-bottom:32px">How we work</h2>
    <div class="features">
      <div><h3>No ready-made themes</h3><p>Every site is coded in PHP for its purpose.</p></div>
      <div><h3>SEO from day one</h3><p>The team that builds the site also does its SEO.</p></div>
      <div><h3>Clear prices</h3><p>Prices include Turkish VAT and are published on the site.</p></div>
      <div><h3>No ranking guarantees</h3><p>We don't promise what no one can deliver; we report progress.</p></div>
      <div><h3>Your site is yours</h3><p>The domain is registered in your name and you get the code.</p></div>
      <div><h3>Written communication</h3><p>We work with international clients by email, so every decision is on record.</p></div>
    </div>
  </div>
</section>

<?php View::partial('cta', ['title' => 'Tell us about your project']); ?>

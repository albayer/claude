<?php /** @var array $plans  @var array $references  @var array $faqs */ ?>
<section class="hero">
  <div class="wrap hero-grid">
    <div class="hero-main">
      <h1>Web design in Istanbul for international businesses in Turkey</h1>
      <p class="hero-lead">Custom-coded websites, SEO and maintenance for international businesses. Turkish and English content, Turkish data protection (KVKK) pages and local payment options handled for you.</p>
      <div class="btn-row">
        <a class="btn btn-primary" href="<?= e(page_url('contact')) ?>">Get a quote</a>
        <a class="btn btn-outline" href="<?= e(page_url('web')) ?>">See website plans</a>
      </div>
    </div>
    <div class="hero-side">
      <div class="contact-side" style="gap:12px">
        <h2>Why foreign companies work with us</h2>
        <ul style="margin:0;padding-left:20px;display:flex;flex-direction:column;gap:6px;color:#DCE4F2">
          <li>Clear, written communication by email</li>
          <li>Bilingual sites (TR + EN) as standard</li>
          <li>KVKK notice and cookie consent included</li>
          <li>Transparent prices, Turkish VAT included</li>
          <li>The domain is registered in your name</li>
        </ul>
      </div>
    </div>
  </div>
</section>

<section class="section section-white">
  <div class="wrap">
    <h2 class="section-title" style="margin-bottom:32px">What we do</h2>
    <div class="grid">
      <a class="card" href="<?= e(page_url('web')) ?>"><h3>Website design</h3><p>Personal, business and e-commerce websites, custom-coded with an admin panel.</p><span class="card-link">Plans →</span></a>
      <a class="card" href="<?= e(page_url('ecommerce')) ?>"><h3>E-commerce</h3><p>Your own online store with Turkish payment providers, no monthly platform fee.</p><span class="card-link">E-commerce →</span></a>
      <a class="card" href="<?= e(page_url('seo')) ?>"><h3>SEO</h3><p>Be found on Google in Turkish and English, including local SEO in Istanbul.</p><span class="card-link">SEO →</span></a>
      <a class="card" href="<?= e(page_url('support')) ?>"><h3>Website maintenance</h3><p>Updates, backups, domain and hosting renewals, fixes.</p><span class="card-link">Packages →</span></a>
      <a class="card" href="<?= e(page_url('software')) ?>"><h3>Custom software</h3><p>Admin panels, booking and ordering systems, integrations in PHP.</p><span class="card-link">Custom software →</span></a>
      <a class="card" href="<?= e(page_url('pricing')) ?>"><h3>Pricing</h3><p>Every price on one page, in Turkish lira with euro and dollar equivalents.</p><span class="card-link">Pricing →</span></a>
    </div>
  </div>
</section>

<section class="section">
  <div class="wrap">
    <h2 class="section-title">Doing business in Turkey: what your website needs</h2>
    <p class="section-lead">A website for the Turkish market has a few local requirements that agencies abroad often miss.</p>
    <div class="grid grid-sm">
      <div class="card"><h3>Turkish content</h3><p>Your Turkish customers search in Turkish. We set up both languages with correct hreflang tags.</p></div>
      <div class="card"><h3>KVKK compliance pages</h3><p>Privacy notice and cookie consent under Turkey's data protection law.</p></div>
      <div class="card"><h3>Local payments</h3><p>Integration with the Turkish virtual POS provider of your choice.</p></div>
      <div class="card"><h3>Local search</h3><p>Google Business Profile and local SEO for Istanbul searches.</p></div>
    </div>
  </div>
</section>

<section class="section section-white">
  <div class="wrap">
    <h2 class="section-title">Website plans</h2>
    <p class="section-lead">Domain, hosting and Basic Maintenance included for the first year. Prices include Turkish VAT.</p>
    <div class="grid">
      <?php foreach ($plans as $plan) { View::partial('plan-card', ['plan' => $plan, 'show_features' => false]); } ?>
    </div>
  </div>
</section>

<section class="section">
  <div class="wrap">
    <h2 class="section-title">Selected projects</h2>
    <p class="section-lead">Design and SEO for businesses in Turkey.</p>
    <?php View::partial('references', ['references' => $references]); ?>
    <p class="more-link"><a href="<?= e(page_url('references')) ?>">All projects →</a></p>
  </div>
</section>

<?php View::partial('faq', ['faqs' => $faqs, 'white' => true]); ?>

<?php View::partial('cta', ['title' => 'Tell us about your project']); ?>

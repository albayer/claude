<?php /** @var array $maintenance  @var array $faqs */
$tam = null;
foreach ($maintenance as $m) { if ($m['code'] === 'tam-destek') { $tam = $m; } }
View::partial('page-hero', [
    'crumbs'  => ['Home' => page_url('home'), 'Website maintenance' => null],
    'title'   => 'Website maintenance packages',
    'lead'    => 'Stop worrying about the technical side of your website. We take care of domain and hosting renewals, updates, backups and fixes, and you always know who to contact.',
    'buttons' => [['Choose a package', page_url('contact'), 'primary', false]],
]); ?>

<section class="section">
  <div class="wrap">
    <div class="grid" style="max-width:860px">
      <?php foreach ($maintenance as $m) { View::partial('plan-card', ['plan' => $m, 'show_features' => true, 'cta_url' => page_url('contact'), 'cta_label' => 'Choose this package']); } ?>
    </div>
    <?php if ($tam && $tam['price_other']): ?>
      <p class="note">Websites built by another company: Full Support is <?= e(money($tam['price_other'])) ?> per month or <?= e(money($tam['price_other'] * 10)) ?> per year. We maintain custom PHP and WordPress sites.</p>
    <?php endif; ?>
  </div>
</section>

<section class="section section-white">
  <div class="wrap">
    <h2 class="section-title">Compare packages</h2>
    <div class="table-wrap" style="margin-top:28px">
      <table class="t">
        <thead><tr><th scope="col" style="width:44%">Scope</th><th scope="col" style="width:28%">Basic Maintenance</th><th scope="col" style="width:28%">Full Support</th></tr></thead>
        <tbody>
          <tr><th scope="row">Domain and hosting renewal (fee included)</th><td>✓</td><td>✓</td></tr>
          <tr><th scope="row">Software and security updates</th><td>✓</td><td>✓</td></tr>
          <tr><th scope="row">Regular backups</th><td>✓</td><td>✓</td></tr>
          <tr><th scope="row">Intervention if the site goes down</th><td>✓</td><td>✓</td></tr>
          <tr><th scope="row">Content changes</th><td>You, via the admin panel</td><td>✓</td></tr>
          <tr><th scope="row">Design changes</th><td>—</td><td>At no extra cost*</td></tr>
          <tr><th scope="row">Bug fixes and small improvements</th><td>—</td><td>✓</td></tr>
          <tr><th scope="row">Response time</th><td>Within a few hours, priority</td><td>Instant</td></tr>
        </tbody>
      </table>
    </div>
    <p class="note">* Except a full redesign or new work of similar scale.</p>
  </div>
</section>

<?php View::partial('faq', ['faqs' => $faqs]); ?>
<?php View::partial('cta', ['title' => 'Which package fits you?']); ?>

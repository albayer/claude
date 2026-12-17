<?php /** @var array $plan  @var array $faqs  @var array $references */
View::partial('page-hero', [
    'crumbs'  => ['Home' => page_url('home'), 'Web Design' => page_url('web'), 'E-commerce' => null],
    'title'   => 'E-commerce website in Turkey: your own store, no monthly platform fee',
    'lead'    => 'Hosted shop platforms charge a monthly fee and sometimes a commission on every sale. A custom-coded store belongs to you: no rent, no platform commission.',
    'buttons' => [['Get a quote', page_url('contact'), 'primary', false]],
    'plan'    => $plan,
]); ?>

<section class="section">
  <div class="wrap">
    <h2 class="section-title">Hosted platform or your own store?</h2>
    <div class="table-wrap" style="margin-top:28px">
      <table class="t">
        <thead><tr><th scope="col" style="width:34%"></th><th scope="col" style="width:33%">Hosted shop platform</th><th scope="col" style="width:33%">Your own store with KAPA</th></tr></thead>
        <tbody>
          <tr><th scope="row">Monthly fee</th><td>Every month</td><td class="yes">None (annual maintenance only)</td></tr>
          <tr><th scope="row">Sales commission</th><td>Depends on plan</td><td class="yes">None</td></tr>
          <tr><th scope="row">Design</th><td>Limited to platform themes</td><td class="yes">Fully custom</td></tr>
          <tr><th scope="row">Code ownership</th><td>The platform</td><td class="yes">You</td></tr>
          <tr><th scope="row">SEO control</th><td>As far as the platform allows</td><td class="yes">Full control</td></tr>
        </tbody>
      </table>
    </div>
    <p class="note">In both cases, your payment provider's own transaction fee applies.</p>
  </div>
</section>

<?php if ($references): ?>
<section class="section section-white">
  <div class="wrap">
    <h2 class="section-title">E-commerce projects</h2>
    <p class="section-lead">Design, SEO and local SEO in each.</p>
    <?php View::partial('references', ['references' => $references]); ?>
  </div>
</section>
<?php endif; ?>

<section class="section">
  <div class="wrap">
    <div class="callout">
      <h2>Not included at the moment</h2>
      <p>Shipping integration, e-invoice / accounting integration, marketplace integration (Trendyol, Hepsiburada). Ask us if you need them.</p>
    </div>
  </div>
</section>

<?php View::partial('faq', ['faqs' => $faqs, 'white' => true]); ?>
<?php View::partial('cta', ['title' => 'Let\'s talk about your store']); ?>

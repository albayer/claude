<?php /** @var array $faqs */
View::partial('page-hero', [
    'crumbs'  => ['Home' => page_url('home'), 'Custom software' => null],
    'title'   => 'Custom software development in Turkey',
    'lead'    => 'When off-the-shelf tools don\'t fit, we build web-based software in PHP for your exact workflow. You get the source code.',
    'buttons' => [['Describe your project', page_url('contact'), 'primary', false]],
]); ?>

<section class="section">
  <div class="wrap">
    <h2 class="section-title" style="margin-bottom:32px">What we build</h2>
    <div class="grid grid-sm">
      <div class="card"><h3>Admin panels</h3><p>Content, users and data management built around your company.</p></div>
      <div class="card"><h3>Booking systems</h3><p>Calendars, reminders and payments.</p></div>
      <div class="card"><h3>Ordering and quoting</h3><p>From customer request to invoice.</p></div>
      <div class="card"><h3>API integrations</h3><p>Connecting the systems you already use.</p></div>
    </div>
  </div>
</section>

<section class="section section-white">
  <div class="wrap">
    <h2 class="section-title">How we work</h2>
    <p class="section-lead">Each project is quoted after a needs analysis.</p>
    <ol class="steps">
      <li><p class="num">1</p><h3>Needs analysis</h3><p>We define the scope together.</p></li>
      <li><p class="num">2</p><h3>Quote and plan</h3><p>A fixed price and timeline.</p></li>
      <li><p class="num">3</p><h3>Development</h3><p>Step-by-step delivery you can follow.</p></li>
      <li><p class="num">4</p><h3>Testing and handover</h3><p>Source code delivered to you.</p></li>
      <li><p class="num">5</p><h3>Support</h3><p>Report up to 5 revision items within 1 week of handover. After those, we fix any operational issue for 1 month.</p></li>
    </ol>
  </div>
</section>

<?php View::partial('faq', ['faqs' => $faqs]); ?>
<?php View::partial('cta', ['title' => 'Tell us what you need']); ?>

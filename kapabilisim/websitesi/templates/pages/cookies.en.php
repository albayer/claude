<?php
View::partial('page-hero', ['crumbs' => ['Home' => page_url('home'), 'Cookie policy' => null], 'title' => 'Cookie policy', 'lead' => 'Which cookies our website uses and how to change your choice.']); ?>
<section class="section section-white legal">
  <div class="wrap wrap-narrow prose">
    <p class="updated">Last updated: <?= e(human_date('2026-12-15')) ?></p>
    <table>
      <tr><th>Type</th><th>Purpose</th><th>Consent</th></tr>
      <tr><td>Essential</td><td>Form security (session and security token), remembering your cookie and theme choice</td><td>Not required</td></tr>
      <tr><td>Form source (browser session storage)</td><td>The address of the page you landed on and the page you viewed before the form. Deleted when you close the tab; sent to us only if you submit the form.</td><td>Not required</td></tr>
      <tr><td>Analytics (Google Analytics, Google Tag Manager)</td><td>Measuring which pages are visited and how the site is used</td><td>Only with your consent</td></tr>
      <tr><td>Advertising (Meta Pixel)</td><td>Measuring the performance of our ads</td><td>Only with your consent</td></tr>
    </table>
    <p>Unless you accept, analytics and advertising scripts are not loaded at all. Your choice is stored in your browser.</p>
    <h2>Change your choice</h2>
    <p><button type="button" class="btn btn-outline btn-sm" data-consent-reset data-done="Your choice has been reset">Change my cookie choice</button></p>
    <p>You can also delete or block cookies in your browser settings. If you block essential cookies, the contact form may not work.</p>
    <p>More details: <a href="<?= e(page_url('privacy')) ?>">privacy policy</a>.</p>
  </div>
</section>

<?php require App::root('templates/partials/legal-vars.php');
View::partial('page-hero', ['crumbs' => ['Home' => page_url('home'), 'Privacy policy' => null], 'title' => 'Privacy policy', 'lead' => 'How we use and protect your information when you visit our website or contact us.']); ?>
<section class="section section-white legal">
  <div class="wrap wrap-narrow prose">
    <p class="updated">Last updated: <?= e(human_date('2026-12-15')) ?></p>
    <h2>Data controller</h2>
    <p><?= e($legalName) ?>, <?= e($legalAddr) ?>. Contact: <a href="mailto:<?= e($legalMail) ?>"><?= e($legalMail) ?></a>. We process personal data under Turkey's Personal Data Protection Law No. 6698 (KVKK).</p>
    <h2>What we collect</h2>
    <ul>
      <li><strong>Contact form:</strong> name, email, phone, company, your message, time of submission and IP address, plus the page you viewed before the form, the page you first landed on and the name of the site that referred you (e.g. google.com).</li>
      <li><strong>Email and messaging:</strong> the contact details and content of our correspondence.</li>
      <li><strong>Website use:</strong> standard server logs; analytics and advertising data only if you accept cookies.</li>
    </ul>
    <h2>Why we use it</h2>
    <p>To reply to your request, prepare quotes, deliver our services, keep legally required records and protect the site against abuse. Legal bases: entering into or performing a contract, legal obligations and our legitimate interests. Analytics and advertising cookies are used only with your consent, which you can withdraw at any time.</p>
    <h2>Sharing and international transfers</h2>
    <p>We share data only with service providers needed to run our business (hosting, email), our accountant and authorities where the law requires. If you accept cookies, usage data is sent to Google (Analytics, Tag Manager) and Meta (Pixel), whose servers may be outside Turkey. Transfers abroad follow the conditions of Article 9 of the KVKK.</p>
    <h2>Retention</h2>
    <p>Contact form messages are kept for up to 2 years after your request is closed. Client records are kept for the periods required by law (for example, tax law).</p>
    <h2>Your rights</h2>
    <p>You can ask whether we process your data, request a copy, correction or deletion, learn who it was shared with, and object to processing. Email us at <a href="mailto:<?= e($legalMail) ?>"><?= e($legalMail) ?></a>; we reply within 30 days, free of charge.</p>
    <p>See also our <a href="<?= e(page_url('cookies')) ?>">cookie policy</a>.</p>
  </div>
</section>

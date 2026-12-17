<?php /** @var array $errors  @var ?string $success */ ?>
<section class="hero" style="padding-bottom:56px">
  <div class="wrap">
    <p class="breadcrumb"><a href="<?= e(page_url('home')) ?>">Home</a> / Contact</p>
    <h1 style="font-size:48px">Contact us</h1>
    <p class="hero-lead" style="margin-bottom:0">Tell us briefly about your project and we'll get back to you by email.</p>
  </div>
</section>

<section class="section" id="form">
  <div class="wrap split">
    <form class="form-card" method="post" action="<?= e(page_url('contact')) ?>#form" novalidate>
      <?= Csrf::field() ?>
      <h2 class="section-title" style="font-size:26px;margin:0">Request a quote</h2>
      <?php if ($success): ?>
        <div class="alert alert-success" role="status" data-conversion="lead">Thank you. We have received your message and will reply by email.</div>
      <?php endif; ?>
      <?php if ($errors): ?>
        <div class="alert alert-error" role="alert"><ul><?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul></div>
      <?php endif; ?>
      <div class="form-grid">
        <label class="field">Full name<input type="text" name="name" required maxlength="120" autocomplete="name" value="<?= e(old('name')) ?>"></label>
        <label class="field">Company<input type="text" name="company" maxlength="160" autocomplete="organization" value="<?= e(old('company')) ?>"></label>
        <label class="field">Email<input type="email" name="email" required maxlength="190" autocomplete="email" value="<?= e(old('email')) ?>"></label>
        <label class="field">Phone (optional)<input type="tel" name="phone" maxlength="40" autocomplete="tel" value="<?= e(old('phone')) ?>"></label>
      </div>
      <label class="field">Service
        <select name="service">
          <?php foreach (['Personal Website', 'Business Website', 'E-commerce Website', 'SEO', 'Custom Software', 'Maintenance'] as $s): ?>
            <option<?= old('service') === $s ? ' selected' : '' ?>><?= e($s) ?></option>
          <?php endforeach; ?>
        </select>
      </label>
      <label class="field">Message<textarea name="message" rows="5" required maxlength="5000"><?= e(old('message')) ?></textarea></label>
      <div class="hp" aria-hidden="true"><label>Website<input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
      <input type="hidden" name="landing_page" data-attr="landing"><input type="hidden" name="source_page" data-attr="source"><input type="hidden" name="referrer" data-attr="referrer">
      <label class="check"><input type="checkbox" name="kvkk" value="1" required><span>I have read the <a href="<?= e(page_url('privacy')) ?>" target="_blank">privacy notice (KVKK)</a> and agree to my data being processed for this request.</span></label>
      <div><button type="submit" class="btn btn-primary">Send</button></div>
    </form>
    <div class="contact-side">
      <h2>Reach us directly</h2>
      <a class="big" style="font-size:20px" href="mailto:<?= e(Settings::get('site_email')) ?>"><?= e(Settings::get('site_email')) ?></a>
      <a href="<?= e(whatsapp_url()) ?>" target="_blank" rel="noopener">WhatsApp: +90 534 450 61 23</a>
      <span style="color:var(--on-dark)"><?= e(Settings::get('site_address_en')) ?></span>
    </div>
  </div>
</section>

<?php View::partial('faq', ['faqs' => $faqs ?? []]); ?>

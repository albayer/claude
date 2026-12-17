<?php /** @var array $errors  @var ?string $success */ ?>
<section class="hero" style="padding-bottom:56px">
  <div class="wrap">
    <p class="breadcrumb"><a href="<?= e(page_url('home')) ?>">Ana sayfa</a> / İletişim</p>
    <h1 style="font-size:48px">İletişim ve teklif</h1>
    <p class="hero-lead" style="margin-bottom:0">Projenizi kısaca anlatın, size dönelim. Dilerseniz doğrudan arayın veya WhatsApp'tan yazın.</p>
  </div>
</section>

<section class="section" id="form">
  <div class="wrap split">
    <form class="form-card" method="post" action="<?= e(page_url('contact')) ?>#form" novalidate>
      <?= Csrf::field() ?>
      <h2 class="section-title" style="font-size:26px;margin:0">Teklif formu</h2>
      <?php if ($success): ?>
        <div class="alert alert-success" role="status" data-conversion="lead">Mesajınız alındı. En kısa sürede size dönüş yapacağız.</div>
      <?php endif; ?>
      <?php if ($errors): ?>
        <div class="alert alert-error" role="alert"><ul><?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul></div>
      <?php endif; ?>
      <div class="form-grid">
        <label class="field">Adınız soyadınız<input type="text" name="name" required maxlength="120" autocomplete="name" value="<?= e(old('name')) ?>"></label>
        <label class="field">Telefon<input type="tel" name="phone" maxlength="40" autocomplete="tel" value="<?= e(old('phone')) ?>"></label>
        <label class="field">E-posta<input type="email" name="email" maxlength="190" autocomplete="email" value="<?= e(old('email')) ?>"></label>
        <label class="field">İlgilendiğiniz hizmet
          <select name="service">
            <?php foreach (['Kişisel Site', 'Kurumsal Site', 'E-ticaret Sitesi', 'SEO', 'Özel Yazılım', 'Hata Düzeltme', 'Teknik Destek'] as $s): ?>
              <option<?= old('service') === $s ? ' selected' : '' ?>><?= e($s) ?></option>
            <?php endforeach; ?>
          </select>
        </label>
      </div>
      <label class="field">Mesajınız<textarea name="message" rows="5" required maxlength="5000"><?= e(old('message')) ?></textarea></label>
      <div class="hp" aria-hidden="true"><label>Web siteniz<input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
      <input type="hidden" name="landing_page" data-attr="landing"><input type="hidden" name="source_page" data-attr="source"><input type="hidden" name="referrer" data-attr="referrer">
      <label class="check"><input type="checkbox" name="kvkk" value="1" required><span><a href="<?= e(page_url('kvkk')) ?>" target="_blank">KVKK aydınlatma metnini</a> okudum, bilgilerimin bu talep için işlenmesini kabul ediyorum.</span></label>
      <div><button type="submit" class="btn btn-primary">Gönder</button></div>
    </form>
    <div class="contact-side">
      <h2>Doğrudan ulaşın</h2>
      <a class="big" href="<?= e(tel_url()) ?>"><?= e(Settings::get('site_phone')) ?></a>
      <a href="<?= e(whatsapp_url()) ?>" target="_blank" rel="noopener">WhatsApp: <?= e(Settings::get('site_phone')) ?></a>
      <a href="mailto:<?= e(Settings::get('site_email')) ?>"><?= e(Settings::get('site_email')) ?></a>
      <span style="color:var(--on-dark)"><?= e(Settings::get('site_address_tr')) ?></span>
      <p style="margin:12px 0 0;color:var(--on-dark);font-size:14px">Yabancı müşterilerle e-posta üzerinden iletişim kuruyoruz. <a href="<?= e(page_url('contact', 'en')) ?>" style="color:#fff">English contact page →</a></p>
    </div>
  </div>
</section>

<?php View::partial('faq', ['faqs' => $faqs ?? []]); ?>

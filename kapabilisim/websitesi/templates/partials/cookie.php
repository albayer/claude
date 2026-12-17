<?php if (Settings::get('cookie_banner', '1') === '1'): ?>
<div class="cookie-banner" id="cookie-banner" role="dialog" aria-live="polite" aria-label="<?= e(t('cookie.more')) ?>" hidden>
  <p><?= e(t('cookie.text')) ?> <a href="<?= e(page_url('cookies')) ?>"><?= e(t('cookie.more')) ?></a></p>
  <div class="cookie-actions">
    <button type="button" class="btn btn-outline btn-sm" data-consent="reject"><?= e(t('cookie.reject')) ?></button>
    <button type="button" class="btn btn-primary btn-sm" data-consent="accept"><?= e(t('cookie.accept')) ?></button>
  </div>
</div>
<?php endif; ?>

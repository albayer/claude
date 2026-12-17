<?php /** @var array $faqs */ if (empty($faqs)) { return; } ?>
<section class="section<?= !empty($white) ? ' section-white' : '' ?>">
  <div class="wrap faq">
    <h2 class="section-title" style="margin-bottom:28px"><?= e(t('faq.title')) ?></h2>
    <?php foreach ($faqs as $f): ?>
      <details>
        <summary><?= e($f['question']) ?></summary>
        <p><?= nl2br(e((string) $f['answer'])) ?></p>
      </details>
    <?php endforeach; ?>
  </div>
</section>

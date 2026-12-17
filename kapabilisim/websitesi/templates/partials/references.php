<?php /** @var array $references  @var bool $detailed */
$en = Lang::is('en');
?>
<div class="grid">
  <?php foreach ($references as $r): $desc = Lang::field($r, 'description'); ?>
    <a class="ref" href="<?= e($r['url']) ?>" target="_blank" rel="noopener">
      <div class="ref-img">
        <?php if ($r['image'] !== ''): ?>
          <img src="<?= e(Upload::url('references', $r['image'])) ?>" alt="<?= e($r['domain'] . ($en ? ' website' : ' web sitesi')) ?>" loading="lazy" width="640" height="400">
        <?php else: ?>
          <span class="ref-placeholder"><?= e($r['domain']) ?></span>
        <?php endif; ?>
        <span class="ref-visit" aria-hidden="true"><?= $en ? 'Visit site ↗' : 'Siteyi gör ↗' ?></span>
      </div>
      <div class="ref-body">
        <h3><?= e($r['domain']) ?></h3>
        <p><?= e(Lang::field($r, 'sector')) ?><?= (int) $r['is_ecommerce'] === 1 ? ($en ? ' · E-commerce' : ' · E-ticaret') : '' ?></p>
        <p class="ref-work"><?= e(Lang::field($r, 'work')) ?></p>
        <?php if (!empty($detailed) && $desc !== ''): ?><p class="ref-desc"><?= e($desc) ?></p><?php endif; ?>
      </div>
    </a>
  <?php endforeach; ?>
</div>

<?php
/**
 * Alt sayfa üst bölümü.
 * @var array  $crumbs   ['Ana sayfa' => url, 'Web Tasarım' => url, 'Kişisel Site' => null]
 * @var string $title
 * @var string $lead
 * @var array  $buttons  [[etiket, url, 'primary'|'outline', dış bağlantı mı], ...]
 * @var ?array $plan     yandaki fiyat kartı (plans satırı)
 * @var ?string $side    yandaki serbest HTML
 */
$buttons = $buttons ?? [];
?>
<section class="hero page-hero">
  <div class="wrap<?= !empty($plan) || !empty($side) ? ' hero-grid' : '' ?>">
    <div class="hero-main">
      <p class="breadcrumb">
        <?php $i = 0; foreach ($crumbs as $label => $href): ?>
          <?= $i++ ? ' / ' : '' ?><?php if ($href): ?><a href="<?= e($href) ?>"><?= e($label) ?></a><?php else: ?><?= e($label) ?><?php endif; ?>
        <?php endforeach; ?>
      </p>
      <h1><?= e($title) ?></h1>
      <p class="hero-lead"><?= e($lead) ?></p>
      <?php if ($buttons): ?>
        <div class="btn-row" style="margin-top:28px">
          <?php foreach ($buttons as [$label, $href, $style, $external]): ?>
            <a class="btn btn-<?= e($style) ?>" href="<?= e($href) ?>"<?= $external ? ' target="_blank" rel="noopener"' : '' ?>><?= e($label) ?></a>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
    <?php if (!empty($plan)): ?>
      <div class="hero-side hero-plan"><?php View::partial('plan-card', ['plan' => $plan, 'show_features' => true, 'detail' => false]); ?></div>
    <?php elseif (!empty($side)): ?>
      <div class="hero-side hero-plan"><?= $side ?></div>
    <?php endif; ?>
  </div>
</section>

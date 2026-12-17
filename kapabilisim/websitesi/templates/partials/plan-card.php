<?php
/** @var array $plan  plans tablosundan bir satır
 *  @var string $cta_label
 *  @var string $cta_url
 *  @var bool   $show_features */
$p   = Content::priceLabel($plan);
$fx  = Lang::is('en') ? Fx::convert((float) $plan['price']) : null;
$note = Lang::field($plan, 'note');
// Plan detay sayfası (varsa ve bu kart o sayfada değilse)
$detailKey  = ['kisisel' => 'personal', 'kurumsal' => 'business', 'eticaret' => 'ecommerce'][$plan['code']] ?? null;
$detailPath = ($detail ?? true) && $detailKey ? Seo::pathFor($detailKey, Lang::current()) : null;
?>
<div class="plan<?= (int) $plan['highlight'] === 1 ? ' plan-highlight' : '' ?>">
  <div>
    <h3><?= e(Lang::field($plan, 'name')) ?></h3>
    <?php if (Lang::field($plan, 'audience') !== ''): ?><p class="plan-audience"><?= e(Lang::field($plan, 'audience')) ?></p><?php endif; ?>
  </div>
  <p class="plan-price">
    <?php if ($p['prefix']): ?><small style="display:inline;margin:0"><?= e($p['prefix']) ?></small><?php endif; ?>
    <?= e($p['price']) ?><?= $p['period'] !== '' ? ' <small style="display:inline">' . e($p['period']) . '</small>' : '' ?>
    <?php if ($p['suffix']): ?><small><?= e($p['suffix']) ?></small><?php endif; ?>
    <?php if ($fx): ?><span class="fx">≈ €<?= e(number_format($fx['eur'])) ?> · $<?= e(number_format($fx['usd'])) ?><?= $fx['source'] === 'evds' ? ' · ' . e(t('fx.note')) . ', ' . e(date('d.m.Y', strtotime($fx['date']))) : '' ?></span><?php endif; ?>
  </p>
  <?php if (Lang::field($plan, 'meta') !== ''): ?><p class="plan-meta"><?= e(Lang::field($plan, 'meta')) ?></p><?php endif; ?>
  <?php if (!empty($show_features)): ?>
    <ul>
      <?php foreach (lines(Lang::field($plan, 'features')) as $f): ?><li><?= e($f) ?></li><?php endforeach; ?>
    </ul>
    <?php if ($note !== ''): ?><p class="plan-note<?= $plan['code'] === 'eticaret' ? ' plan-note-accent' : '' ?>"><?= e($note) ?></p><?php endif; ?>
  <?php endif; ?>
  <?php if ($detailPath): ?><a class="plan-detail" href="<?= e(url($detailPath)) ?>"><?= Lang::is('en') ? 'Details' : 'Ayrıntılar' ?> →</a><?php endif; ?>
  <?php if (!empty($cta_url)): ?>
    <a class="btn <?= (int) $plan['highlight'] === 1 ? 'btn-primary' : 'btn-outline' ?>" href="<?= e($cta_url) ?>"><?= e($cta_label ?? t('cta.quote')) ?></a>
  <?php endif; ?>
</div>

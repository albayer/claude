<?php /** @var array $p */
$href = Lang::is('en') ? url('/en/blog/' . $p['slug_en']) : url('/blog/' . $p['slug_tr']);
?>
<a class="post-card" href="<?= e($href) ?>">
  <div class="post-img">
    <?php if ($p['cover_image'] !== ''): ?>
      <img src="<?= e(Upload::url('posts', $p['cover_image'])) ?>" alt="" loading="lazy" width="800" height="450">
    <?php else: ?>
      <span aria-hidden="true">K</span>
    <?php endif; ?>
  </div>
  <div class="post-body">
    <p class="post-meta"><?= e($p['category'] !== '' ? $p['category'] . ' · ' : '') ?><time datetime="<?= e(date('Y-m-d', strtotime((string) $p['published_at']))) ?>"><?= e(human_date($p['published_at'])) ?></time></p>
    <h3><?= e(Lang::field($p, 'title')) ?></h3>
    <?php if (($ex = Lang::field($p, 'excerpt')) !== ''): ?><p><?= e($ex) ?></p><?php endif; ?>
    <span class="card-link"><?= Lang::is('en') ? 'Read more →' : 'Devamını oku →' ?></span>
  </div>
</a>

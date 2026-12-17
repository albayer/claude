<?php /** @var array $post  @var array $related */
$en = Lang::is('en');
?>
<?php if (!empty($preview)): ?>
  <div class="preview-bar">Taslak önizleme: bu yazı yayında değil, yalnızca siz görüyorsunuz. <a href="<?= e(url('/admin/blog/' . $post['id'])) ?>">Düzenle / yayınla →</a></div>
<?php endif; ?>
<article>
  <header class="hero page-hero post-hero">
    <div class="wrap wrap-narrow">
      <p class="breadcrumb"><a href="<?= e(page_url('home')) ?>"><?= e(t('breadcrumb.home')) ?></a> / <a href="<?= e(page_url('blog')) ?>">Blog</a></p>
      <p class="post-meta"><?= e($post['category'] !== '' ? $post['category'] . ' · ' : '') ?><time datetime="<?= e(date('Y-m-d', strtotime((string) $post['published_at']))) ?>"><?= e(human_date($post['published_at'])) ?></time></p>
      <h1><?= e(Lang::field($post, 'title')) ?></h1>
      <?php if (($ex = Lang::field($post, 'excerpt')) !== ''): ?><p class="hero-lead"><?= e($ex) ?></p><?php endif; ?>
    </div>
  </header>
  <div class="section section-white post-section">
    <div class="wrap wrap-narrow">
      <?php if ($post['cover_image'] !== ''): ?>
        <img class="post-cover" src="<?= e(Upload::url('posts', $post['cover_image'])) ?>" alt="" width="1600" height="900">
      <?php endif; ?>
      <div class="prose"><?= content_links(rich_text(Lang::field($post, 'body'))) ?></div>
    </div>
  </div>
</article>
<?php if ($related): ?>
<section class="section">
  <div class="wrap">
    <h2 class="section-title"><?= $en ? 'More articles' : 'Diğer yazılar' ?></h2>
    <div class="grid" style="margin-top:28px"><?php foreach (array_slice($related, 0, 3) as $p) { View::partial('post-card', ['p' => $p]); } ?></div>
  </div>
</section>
<?php endif; ?>
<?php View::partial('cta', ['title' => $en ? 'Tell us about your project' : 'Projenizi konuşalım']); ?>

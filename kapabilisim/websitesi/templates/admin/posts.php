<?php /** @var array $rows */ ?>
<div class="page-head">
  <h1>Blog</h1>
  <a class="btn" href="<?= e(url('/admin/blog/yeni')) ?>">+ Yeni yazı</a>
</div>
<p class="muted">Yayındaki yazılar /blog sayfasında ve sitemap.xml'de görünür. İngilizce başlığı olan yazılar /en/blog'da da yayınlanır.</p>
<section class="panel">
  <?php if (!$rows): ?>
    <p class="muted">Henüz yazı yok. İlk yazı için anahtar kelime listesindeki bilgi amaçlı aramalar (ör. "web sitesi ne kadar", "SEO nedir") iyi başlangıçtır.</p>
  <?php else: ?>
  <table class="table">
    <thead><tr><th>Kapak</th><th>Başlık</th><th>EN</th><th>Durum</th><th>Tarih</th><th></th></tr></thead>
    <tbody>
      <?php foreach ($rows as $p): ?>
        <tr>
          <td><?php if ($p['cover_image'] !== ''): ?><img class="thumb" src="<?= e(Upload::url('posts', $p['cover_image'])) ?>" alt=""><?php else: ?><span class="thumb thumb-empty">—</span><?php endif; ?></td>
          <td><strong><?= e($p['title_tr']) ?></strong><br><span class="small muted">/blog/<?= e($p['slug_tr']) ?></span></td>
          <td><?= $p['title_en'] !== '' ? '✓' : '—' ?></td>
          <td><span class="tag <?= $p['status'] === 'published' ? 'tag-ok' : '' ?>"><?= $p['status'] === 'published' ? 'Yayında' : 'Taslak' ?></span></td>
          <td class="small"><?= e($p['published_at'] ? date('d.m.Y', strtotime($p['published_at'])) : '') ?></td>
          <td><a class="btn btn-sm" href="<?= e(url('/admin/blog/' . $p['id'])) ?>">Düzenle</a></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  <?php endif; ?>
</section>

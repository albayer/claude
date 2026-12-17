<?php /** @var array $rows */ ?>
<div class="page-head">
  <h1>Referanslar</h1>
  <a class="btn" href="<?= e(url('/admin/referanslar/yeni')) ?>">+ Yeni referans</a>
</div>
<p class="muted">Ana sayfada "Ana sayfada göster" işaretli olanlar (TR'de ilk 6, EN'de ilk 3), Referanslar sayfasında yayındaki tümü görünür. Sıra numarası küçük olan önce gelir.</p>
<section class="panel">
  <?php if (!$rows): ?>
    <p class="muted">Henüz referans yok.</p>
  <?php else: ?>
  <table class="table">
    <thead><tr><th>Görsel</th><th>Site</th><th>Sektör</th><th>Sıra</th><th>Durum</th><th></th></tr></thead>
    <tbody>
      <?php foreach ($rows as $r): ?>
        <tr>
          <td><?php if ($r['image'] !== ''): ?><img class="thumb" src="<?= e(Upload::url('references', $r['image'])) ?>" alt=""><?php else: ?><span class="thumb thumb-empty">Görsel yok</span><?php endif; ?></td>
          <td><strong><?= e($r['domain']) ?></strong><br><a href="<?= e($r['url']) ?>" target="_blank" rel="noopener" class="small">Siteyi aç ↗</a></td>
          <td><?= e($r['sector_tr']) ?><?= (int) $r['is_ecommerce'] ? ' · E-ticaret' : '' ?></td>
          <td><?= (int) $r['sort'] ?></td>
          <td>
            <span class="tag <?= (int) $r['is_active'] ? 'tag-ok' : '' ?>"><?= (int) $r['is_active'] ? 'Yayında' : 'Gizli' ?></span>
            <?php if ((int) $r['show_home']): ?><span class="tag">Ana sayfa</span><?php endif; ?>
          </td>
          <td><a class="btn btn-sm" href="<?= e(url('/admin/referanslar/' . $r['id'])) ?>">Düzenle</a></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  <?php endif; ?>
</section>

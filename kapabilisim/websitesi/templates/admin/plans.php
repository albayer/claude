<?php /** @var array $plans */
$groups = ['web' => 'Web sitesi planları', 'maintenance' => 'Bakım paketleri', 'seo' => 'SEO paketleri'];
?>
<h1>Planlar ve fiyatlar</h1>
<p class="muted">Fiyatlar KDV dahil TL olarak girilir. Değişiklikler sitede hemen görünür.</p>
<?php foreach ($groups as $grp => $title): ?>
  <section class="panel">
    <h2><?= e($title) ?></h2>
    <table class="table">
      <thead><tr><th>Ad</th><th>Fiyat</th><th>Durum</th><th></th></tr></thead>
      <tbody>
        <?php foreach ($plans as $p): if ($p['grp'] !== $grp) { continue; } ?>
          <tr>
            <td><?= e($p['name_tr']) ?></td>
            <td><?= e(number_format((float) $p['price'], 0, ',', '.')) ?> TL <?= e($p['period_tr']) ?><?= (int) $p['price_from'] ? " ('den başlayan)" : '' ?></td>
            <td><?= (int) $p['is_active'] ? 'Yayında' : 'Gizli' ?></td>
            <td><a class="btn btn-sm" href="<?= e(url('/admin/planlar/' . $p['id'])) ?>">Düzenle</a></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </section>
<?php endforeach; ?>

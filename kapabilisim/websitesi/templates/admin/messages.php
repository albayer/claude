<?php /** @var array $messages */ ?>
<h1>Mesajlar</h1>
<?php if (!$messages): ?>
  <p class="muted">Henüz mesaj yok. İletişim formundan gelen talepler burada listelenir.</p>
<?php else: ?>
  <table class="table">
    <thead><tr><th>Ad</th><th>İletişim</th><th>Hizmet</th><th>Kaynak sayfa</th><th>Dil</th><th>Tarih</th></tr></thead>
    <tbody>
      <?php foreach ($messages as $m): ?>
        <tr class="<?= (int) $m['is_read'] === 0 ? 'unread' : '' ?>">
          <td><a href="<?= e(url('/admin/mesajlar/' . $m['id'])) ?>"><?= e($m['name']) ?></a></td>
          <td><?= e($m['phone'] ?: $m['email']) ?></td>
          <td><?= e($m['service']) ?></td>
          <td class="small"><?= e(($m['source_page'] ?? '') ?: ($m['landing_page'] ?? '') ?: '—') ?></td>
          <td><?= e(strtoupper($m['lang'])) ?></td>
          <td><?= e(date('d.m.Y H:i', strtotime($m['created_at']))) ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
<?php endif; ?>

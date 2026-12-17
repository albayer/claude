<?php /** @var int $unread @var array $messages @var ?array $fx @var array $checks @var array $sources */ ?>
<h1>Pano</h1>
<div class="cards">
  <a class="stat" href="<?= e(url('/admin/mesajlar')) ?>"><strong><?= $unread ?></strong><span>okunmamış mesaj</span></a>
  <div class="stat">
    <?php if ($fx): ?>
      <strong>$ <?= e(number_format($fx['usd'], 2, ',', '.')) ?> · € <?= e(number_format($fx['eur'], 2, ',', '.')) ?></strong>
      <span><?= $fx['source'] === 'manual' ? 'Manuel kur' : 'TCMB kuru' ?> · <?= e(date('d.m.Y', strtotime($fx['date']))) ?></span>
    <?php else: ?>
      <strong>—</strong><span>Döviz kuru yok (İngilizce sayfalarda yalnızca TL görünür)</span>
    <?php endif; ?>
  </div>
</div>

<section class="panel">
  <h2>Mesaj getiren sayfalar <small class="muted">son 90 gün</small></h2>
  <?php if (empty($sources)): ?>
    <p class="muted">Henüz kaynak bilgisi olan mesaj yok. Form gönderildikçe, ziyaretçinin formdan önce okuduğu yazı veya hizmet sayfası burada sayılır.</p>
  <?php else: ?>
    <table class="table"><thead><tr><th>Sayfa</th><th style="width:90px">Mesaj</th></tr></thead><tbody>
      <?php foreach ($sources as $s): ?><tr><td><?= e($s['page']) ?></td><td><?= (int) $s['n'] ?></td></tr><?php endforeach; ?>
    </tbody></table>
  <?php endif; ?>
</section>

<section class="panel">
  <h2>Entegrasyonlar</h2>
  <ul class="checklist">
    <?php foreach ($checks as $name => $ok): ?>
      <li class="<?= $ok ? 'ok' : 'missing' ?>"><?= $ok ? '✓' : '○' ?> <?= e($name) ?><?= $ok ? '' : ' — girilmemiş' ?></li>
    <?php endforeach; ?>
  </ul>
  <p><a href="<?= e(url('/admin/ayarlar')) ?>">Ayarlara git →</a></p>
</section>

<section class="panel">
  <h2>Son mesajlar</h2>
  <?php if (!$messages): ?>
    <p class="muted">Henüz mesaj yok.</p>
  <?php else: ?>
    <table class="table">
      <thead><tr><th>Ad</th><th>Hizmet</th><th>Tarih</th></tr></thead>
      <tbody>
        <?php foreach ($messages as $m): ?>
          <tr class="<?= (int) $m['is_read'] === 0 ? 'unread' : '' ?>">
            <td><a href="<?= e(url('/admin/mesajlar/' . $m['id'])) ?>"><?= e($m['name']) ?></a></td>
            <td><?= e($m['service']) ?></td>
            <td><?= e(date('d.m.Y H:i', strtotime($m['created_at']))) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>
</section>

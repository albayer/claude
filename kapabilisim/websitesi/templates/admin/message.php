<?php /** @var array $msg */ ?>
<p><a href="<?= e(url('/admin/mesajlar')) ?>">← Mesajlar</a></p>
<h1><?= e($msg['name']) ?></h1>
<section class="panel">
  <dl class="dl">
    <dt>Tarih</dt><dd><?= e(date('d.m.Y H:i', strtotime($msg['created_at']))) ?></dd>
    <dt>Hizmet</dt><dd><?= e($msg['service']) ?></dd>
    <?php if ($msg['company'] !== ''): ?><dt>Şirket</dt><dd><?= e($msg['company']) ?></dd><?php endif; ?>
    <?php if ($msg['phone'] !== ''): ?><dt>Telefon</dt><dd><a href="tel:<?= e(preg_replace('/[^\d+]/', '', $msg['phone'])) ?>"><?= e($msg['phone']) ?></a></dd><?php endif; ?>
    <?php if ($msg['email'] !== ''): ?><dt>E-posta</dt><dd><a href="mailto:<?= e($msg['email']) ?>"><?= e($msg['email']) ?></a></dd><?php endif; ?>
    <dt>Dil</dt><dd><?= $msg['lang'] === 'en' ? 'İngilizce form' : 'Türkçe form' ?></dd>
    <?php if (($msg['source_page'] ?? '') !== ''): ?><dt>Formdan önceki sayfa</dt><dd><a href="<?= e(url($msg['source_page'])) ?>" target="_blank" rel="noopener"><?= e($msg['source_page']) ?></a></dd><?php endif; ?>
    <?php if (($msg['landing_page'] ?? '') !== ''): ?><dt>Siteye giriş sayfası</dt><dd><a href="<?= e(url($msg['landing_page'])) ?>" target="_blank" rel="noopener"><?= e($msg['landing_page']) ?></a></dd><?php endif; ?>
    <?php if (array_key_exists('referrer', $msg)): ?><dt>Nereden geldi</dt><dd><?= e($msg['referrer'] !== '' ? $msg['referrer'] : 'Doğrudan / bilinmiyor') ?></dd><?php endif; ?>
  </dl>
  <h2>Mesaj</h2>
  <p class="pre"><?= e($msg['body']) ?></p>
</section>

<?php /** @var array $items @var array $values */ ?>
<h1>Logo ve görseller</h1>
<p class="muted">Logo yüklenmezse sitede "K · KAPA Bilişim" yazı logosu görünür.</p>
<form method="post" enctype="multipart/form-data" class="form">
  <?= Csrf::field() ?>
  <?php foreach ($items as $key => [$label, $help, , $ico]): $cur = $values[$key]; ?>
    <section class="panel">
      <h2><?= e($label) ?></h2>
      <div class="upload-row">
        <div class="preview<?= $key === 'logo_light' ? ' preview-dark' : '' ?><?= in_array($key, ['og_image', 'about_photo', 'local_photo'], true) ? ' preview-wide' : '' ?><?= $key === 'favicon' ? ' preview-square' : '' ?>">
          <?php if ($cur !== ''): ?><img src="<?= e(Upload::url('brand', $cur)) ?>" alt=""><?php else: ?><span>Yüklenmedi</span><?php endif; ?>
        </div>
        <div class="upload-fields">
          <label><?= e($help) ?>
            <input type="file" name="<?= e($key) ?>" accept="image/png,image/webp,image/jpeg<?= $ico ? ',image/x-icon,.ico' : '' ?>">
          </label>
          <?php if ($cur !== ''): ?><label class="inline"><input type="checkbox" name="<?= e($key) ?>_remove" value="1"> Kaldır</label><?php endif; ?>
        </div>
      </div>
    </section>
  <?php endforeach; ?>
  <div class="sticky-save"><button class="btn" type="submit">Kaydet</button></div>
</form>

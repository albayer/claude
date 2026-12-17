<?php /** @var array $r */
$f = fn (string $k) => e((string) ($r[$k] ?? ''));
$isNew = (int) $r['id'] === 0;
?>
<p><a href="<?= e(url('/admin/referanslar')) ?>">← Referanslar</a></p>
<h1><?= $isNew ? 'Yeni referans' : $f('domain') ?></h1>
<form method="post" action="<?= e(url('/admin/referanslar/kaydet')) ?>" enctype="multipart/form-data" class="form panel">
  <?= Csrf::field() ?>
  <input type="hidden" name="id" value="<?= (int) $r['id'] ?>">

  <fieldset>
    <legend>Ekran görüntüsü</legend>
    <div class="upload-row">
      <div class="preview preview-wide">
        <?php if ($r['image'] !== ''): ?><img src="<?= e(Upload::url('references', $r['image'])) ?>" alt=""><?php else: ?><span>Görsel yok</span><?php endif; ?>
      </div>
      <div class="upload-fields">
        <label>Yeni görsel seç <small>JPG, PNG veya WebP · en fazla 5 MB · 1600×1000 px (16:10) önerilir. Otomatik küçültülür ve WebP'ye çevrilir.</small>
          <input type="file" name="image" accept="image/jpeg,image/png,image/webp">
        </label>
        <?php if ($r['image'] !== ''): ?>
          <label class="inline"><input type="checkbox" name="image_remove" value="1"> Mevcut görseli kaldır</label>
        <?php endif; ?>
      </div>
    </div>
  </fieldset>

  <div class="cols">
    <label>Site adresi <small>https:// ile</small><input name="url" type="url" value="<?= $f('url') ?>" required></label>
    <label>Görünen ad <small>boşsa adresten alınır, ör. rivacicek.com</small><input name="domain" value="<?= $f('domain') ?>"></label>
    <label>Sektör (TR)<input name="sector_tr" value="<?= $f('sector_tr') ?>" placeholder="Çiçekçilik"></label>
    <label>Sektör (EN)<input name="sector_en" value="<?= $f('sector_en') ?>" placeholder="Florist"></label>
    <label>Yapılan iş (TR)<input name="work_tr" value="<?= $f('work_tr') ?>" placeholder="Tasarım + SEO + yerel SEO"></label>
    <label>Yapılan iş (EN)<input name="work_en" value="<?= $f('work_en') ?>" placeholder="Design + SEO + local SEO"></label>
    <label>Kısa açıklama (TR) <small>Referanslar sayfasında görünür, isteğe bağlı</small><textarea name="description_tr" rows="3"><?= $f('description_tr') ?></textarea></label>
    <label>Kısa açıklama (EN)<textarea name="description_en" rows="3"><?= $f('description_en') ?></textarea></label>
    <label>Sıra<input name="sort" type="number" value="<?= $f('sort') ?>"></label>
  </div>
  <label class="inline"><input type="checkbox" name="is_ecommerce" value="1"<?= (int) $r['is_ecommerce'] ? ' checked' : '' ?>> E-ticaret sitesi</label>
  <label class="inline"><input type="checkbox" name="show_home" value="1"<?= (int) $r['show_home'] ? ' checked' : '' ?>> Ana sayfada göster</label>
  <label class="inline"><input type="checkbox" name="is_active" value="1"<?= (int) $r['is_active'] ? ' checked' : '' ?>> Sitede göster</label>
  <div class="btn-row sticky-save">
    <button class="btn" type="submit">Kaydet</button>
    <button class="btn btn-ghost" type="submit" name="translate" value="1" title="Boş olan İngilizce alanları DeepL ile doldurur">Kaydet + boş EN alanlarını çevir</button>
  </div>
</form>
<?php if (!$isNew): ?>
<form method="post" action="<?= e(url('/admin/referanslar/' . $r['id'] . '/sil')) ?>" onsubmit="return confirm('Bu referans ve görseli silinsin mi?')">
  <?= Csrf::field() ?><button class="btn btn-danger btn-sm" type="submit">Referansı sil</button>
</form>
<?php endif; ?>

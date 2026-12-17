<?php /** @var array $plan */
$f = fn (string $k) => e((string) ($plan[$k] ?? ''));
$n = fn (string $k) => $plan[$k] === null ? '' : e(rtrim(rtrim((string) $plan[$k], '0'), '.'));
?>
<p><a href="<?= e(url('/admin/planlar')) ?>">← Planlar</a></p>
<h1><?= $f('name_tr') ?></h1>
<form method="post" class="form panel">
  <?= Csrf::field() ?>
  <div class="cols">
    <label>Ad (TR)<input name="name_tr" value="<?= $f('name_tr') ?>" required></label>
    <label>Ad (EN)<input name="name_en" value="<?= $f('name_en') ?>"></label>
    <label>Kime uygun (TR)<input name="audience_tr" value="<?= $f('audience_tr') ?>"></label>
    <label>Kime uygun (EN)<input name="audience_en" value="<?= $f('audience_en') ?>"></label>
  </div>
  <fieldset>
    <legend>Fiyat (KDV dahil, TL — yalnızca rakam, ör. 45000)</legend>
    <div class="cols">
      <label>Fiyat<input name="price" inputmode="numeric" value="<?= $n('price') ?>" required></label>
      <label>Dönem (TR) <small>ör. "/ ay", "/ yıl" — tek seferlikse boş</small><input name="period_tr" value="<?= $f('period_tr') ?>"></label>
      <label>Dönem (EN)<input name="period_en" value="<?= $f('period_en') ?>"></label>
      <label>Alternatif fiyat <small>ör. yıllık ödeme</small><input name="price_alt" inputmode="numeric" value="<?= $n('price_alt') ?>"></label>
      <label>Diğer müşteri fiyatı <small>sitesi başka yerde yapılmış</small><input name="price_other" inputmode="numeric" value="<?= $n('price_other') ?>"></label>
    </div>
    <label class="inline"><input type="checkbox" name="price_from" value="1"<?= (int) $plan['price_from'] ? ' checked' : '' ?>> "…'den başlayan" olarak göster</label>
  </fieldset>
  <div class="cols">
    <label>Kısa bilgi (TR) <small>ör. "~17 gün · 5 revizyon"</small><input name="meta_tr" value="<?= $f('meta_tr') ?>"></label>
    <label>Kısa bilgi (EN)<input name="meta_en" value="<?= $f('meta_en') ?>"></label>
    <label>Özellikler (TR) <small>her satıra bir madde</small><textarea name="features_tr" rows="7"><?= $f('features_tr') ?></textarea></label>
    <label>Özellikler (EN)<textarea name="features_en" rows="7"><?= $f('features_en') ?></textarea></label>
    <label>Not (TR)<textarea name="note_tr" rows="3"><?= $f('note_tr') ?></textarea></label>
    <label>Not (EN)<textarea name="note_en" rows="3"><?= $f('note_en') ?></textarea></label>
  </div>
  <div class="cols">
    <label>Sıra<input name="sort" type="number" value="<?= $f('sort') ?>"></label>
  </div>
  <label class="inline"><input type="checkbox" name="highlight" value="1"<?= (int) $plan['highlight'] ? ' checked' : '' ?>> Öne çıkar (mavi çerçeve)</label>
  <label class="inline"><input type="checkbox" name="is_active" value="1"<?= (int) $plan['is_active'] ? ' checked' : '' ?>> Sitede göster</label>
  <div><button class="btn" type="submit">Kaydet</button></div>
</form>

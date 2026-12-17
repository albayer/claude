<?php /** @var array $f @var array $pages */
$isNew = (int) $f['id'] === 0;
?>
<p><a href="<?= e(url('/admin/sss')) ?>">← Sık sorulan sorular</a></p>
<h1><?= $isNew ? 'Yeni soru' : 'Soruyu düzenle' ?></h1>
<form method="post" action="<?= e(url('/admin/sss/kaydet')) ?>" class="form panel">
  <?= Csrf::field() ?>
  <input type="hidden" name="id" value="<?= (int) $f['id'] ?>">
  <div class="cols">
    <label>Sayfa
      <select name="page_key">
        <?php foreach ($pages as $k => $label): ?><option value="<?= e($k) ?>"<?= $f['page_key'] === $k ? ' selected' : '' ?>><?= e($label) ?></option><?php endforeach; ?>
      </select>
    </label>
    <label>Dil
      <select name="lang">
        <option value="tr"<?= $f['lang'] === 'tr' ? ' selected' : '' ?>>Türkçe</option>
        <option value="en"<?= $f['lang'] === 'en' ? ' selected' : '' ?>>İngilizce</option>
      </select>
    </label>
    <label>Sıra<input name="sort" type="number" value="<?= (int) $f['sort'] ?>"></label>
  </div>
  <label>Soru<input name="question" value="<?= e($f['question']) ?>" required maxlength="255"></label>
  <label>Cevap <small>Düz metin. Google'da sıralama garantisi veren ifade kullanmayın.</small><textarea name="answer" rows="6" required><?= e((string) $f['answer']) ?></textarea></label>
  <label class="inline"><input type="checkbox" name="is_active" value="1"<?= (int) $f['is_active'] ? ' checked' : '' ?>> Sitede göster</label>
  <div><button class="btn" type="submit">Kaydet</button></div>
</form>
<?php if (!$isNew): ?>
<form method="post" action="<?= e(url('/admin/sss/' . $f['id'] . '/sil')) ?>" onsubmit="return confirm('Bu soru silinsin mi?')">
  <?= Csrf::field() ?><button class="btn btn-danger btn-sm" type="submit">Soruyu sil</button>
</form>
<?php endif; ?>

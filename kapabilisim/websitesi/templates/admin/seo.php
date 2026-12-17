<?php /** @var array $pages  @var array $rows */
$names = Seo::NAMES;
?>
<h1>SEO başlıkları</h1>
<p class="muted">Başlık 50–60, açıklama 140–160 karakter civarında olmalı. Boş bırakılan alan için sayfanın varsayılan metni kullanılır.</p>
<form method="post" class="form">
  <?= Csrf::field() ?>
  <?php foreach ($pages as $key => $paths): $r = $rows[$key] ?? []; ?>
    <section class="panel">
      <h2><?= e($names[$key] ?? $key) ?> <small class="muted"><?= e(implode(' · ', $paths)) ?></small></h2>
      <div class="cols">
        <label>Başlık (TR)<input name="meta[<?= e($key) ?>][title_tr]" maxlength="255" value="<?= e($r['title_tr'] ?? '') ?>" data-count></label>
        <?php if (isset($paths['en'])): ?><label>Başlık (EN)<input name="meta[<?= e($key) ?>][title_en]" maxlength="255" value="<?= e($r['title_en'] ?? '') ?>" data-count></label><?php endif; ?>
        <label>Açıklama (TR)<textarea name="meta[<?= e($key) ?>][description_tr]" maxlength="320" rows="3" data-count><?= e($r['description_tr'] ?? '') ?></textarea></label>
        <?php if (isset($paths['en'])): ?><label>Açıklama (EN)<textarea name="meta[<?= e($key) ?>][description_en]" maxlength="320" rows="3" data-count><?= e($r['description_en'] ?? '') ?></textarea></label><?php endif; ?>
      </div>
    </section>
  <?php endforeach; ?>
  <div><button class="btn" type="submit">Kaydet</button></div>
</form>
<script>
document.querySelectorAll('[data-count]').forEach(function (el) {
  var out = document.createElement('small');
  out.className = 'muted';
  el.parentNode.appendChild(out);
  var upd = function () { out.textContent = el.value.length + ' karakter'; };
  el.addEventListener('input', upd); upd();
});
</script>

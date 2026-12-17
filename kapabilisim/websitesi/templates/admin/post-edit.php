<?php /** @var array $p */
$f = fn (string $k) => e((string) ($p[$k] ?? ''));
$isNew = (int) $p['id'] === 0;
$pub = $p['published_at'] ? date('Y-m-d\TH:i', strtotime($p['published_at'])) : '';
?>
<p><a href="<?= e(url('/admin/blog')) ?>">← Blog</a></p>
<div class="page-head">
  <h1><?= $isNew ? 'Yeni yazı' : $f('title_tr') ?></h1>
  <?php if (!$isNew): ?><a href="<?= e(url('/blog/' . $p['slug_tr'])) ?>" target="_blank" rel="noopener"><?= $p['status'] === 'published' ? 'Yazıyı aç ↗' : 'Önizle ↗' ?></a><?php endif; ?>
</div>
<form method="post" action="<?= e(url('/admin/blog/kaydet')) ?>" enctype="multipart/form-data" class="form">
  <?= Csrf::field() ?>
  <input type="hidden" name="id" value="<?= (int) $p['id'] ?>">

  <section class="panel form">
    <div class="cols">
      <label>Durum
        <select name="status">
          <option value="draft"<?= $p['status'] !== 'published' ? ' selected' : '' ?>>Taslak (sitede görünmez)</option>
          <option value="published"<?= $p['status'] === 'published' ? ' selected' : '' ?>>Yayında</option>
        </select>
      </label>
      <label>Yayın tarihi <small>boşsa yayınlandığı an; ileri tarih verirseniz o gün görünür</small><input type="datetime-local" name="published_at" value="<?= e($pub) ?>"></label>
      <label>Kategori <small>ör. SEO, Web Tasarım</small><input name="category" value="<?= $f('category') ?>"></label>
    </div>
    <fieldset>
      <legend>Kapak görseli</legend>
      <div class="upload-row">
        <div class="preview preview-wide">
          <?php if ($p['cover_image'] !== ''): ?><img src="<?= e(Upload::url('posts', $p['cover_image'])) ?>" alt=""><?php else: ?><span>Görsel yok</span><?php endif; ?>
        </div>
        <div class="upload-fields">
          <label>Görsel seç <small>JPG, PNG veya WebP · en fazla 5 MB · 1600×900 px önerilir. Paylaşımlarda da bu görsel çıkar.</small>
            <input type="file" name="cover" accept="image/jpeg,image/png,image/webp">
          </label>
          <?php if ($p['cover_image'] !== ''): ?><label class="inline"><input type="checkbox" name="cover_remove" value="1"> Mevcut görseli kaldır</label><?php endif; ?>
        </div>
      </div>
    </fieldset>
  </section>

  <div class="lang-cols">
    <section class="panel form">
      <h2>Türkçe</h2>
      <label>Başlık<input name="title_tr" value="<?= $f('title_tr') ?>" required></label>
      <label>Adres <small>boşsa başlıktan üretilir</small><span class="prefix-input"><span>/blog/</span><input name="slug_tr" value="<?= $f('slug_tr') ?>"></span></label>
      <label>Özet <small>listede ve aramada görünür, 1–2 cümle</small><textarea name="excerpt_tr" rows="3"><?= $f('excerpt_tr') ?></textarea></label>
      <label>İçerik <small>Düz metin yazabilirsiniz (boş satır = yeni paragraf) ya da HTML kullanabilirsiniz: &lt;h2&gt;, &lt;p&gt;, &lt;ul&gt;, &lt;a&gt;… Site içi link için href="{{url:/seo}}" yazın; adres yerelde ve canlıda doğru oluşur.</small><textarea name="body_tr" rows="18" class="mono"><?= $f('body_tr') ?></textarea></label>
      <label>SEO başlığı <small>boşsa yazı başlığı kullanılır</small><input name="meta_title_tr" value="<?= $f('meta_title_tr') ?>" maxlength="255"></label>
      <label>SEO açıklaması <small>150–160 karakter</small><textarea name="meta_desc_tr" rows="2" maxlength="320"><?= $f('meta_desc_tr') ?></textarea></label>
    </section>
    <section class="panel form">
      <h2>İngilizce <small class="muted">(boşsa yazı yalnızca Türkçe yayınlanır)</small></h2>
      <label>Title<input name="title_en" value="<?= $f('title_en') ?>"></label>
      <label>Adres<span class="prefix-input"><span>/en/blog/</span><input name="slug_en" value="<?= $f('slug_en') ?>"></span></label>
      <label>Excerpt<textarea name="excerpt_en" rows="3"><?= $f('excerpt_en') ?></textarea></label>
      <label>Content<textarea name="body_en" rows="18" class="mono"><?= $f('body_en') ?></textarea></label>
      <label>SEO title<input name="meta_title_en" value="<?= $f('meta_title_en') ?>" maxlength="255"></label>
      <label>SEO description<textarea name="meta_desc_en" rows="2" maxlength="320"><?= $f('meta_desc_en') ?></textarea></label>
    </section>
  </div>

  <div class="btn-row sticky-save">
    <button class="btn" type="submit">Kaydet</button>
    <button class="btn btn-ghost" type="submit" name="translate" value="1" title="Boş olan İngilizce alanları DeepL ile doldurur">Kaydet + boş EN alanlarını DeepL ile çevir</button>
  </div>
</form>
<?php if (!$isNew): ?>
<form method="post" action="<?= e(url('/admin/blog/' . $p['id'] . '/sil')) ?>" onsubmit="return confirm('Bu yazı ve kapak görseli silinsin mi?')" style="margin-top:16px">
  <?= Csrf::field() ?><button class="btn btn-danger btn-sm" type="submit">Yazıyı sil</button>
</form>
<?php endif; ?>

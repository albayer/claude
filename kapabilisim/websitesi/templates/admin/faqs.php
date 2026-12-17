<?php /** @var array $rows @var array $pages */
$by = [];
foreach ($rows as $r) { $by[$r['page_key']][$r['lang']][] = $r; }
?>
<div class="page-head">
  <h1>Sık sorulan sorular</h1>
  <a class="btn" href="<?= e(url('/admin/sss/yeni')) ?>">+ Yeni soru</a>
</div>
<p class="muted">Sorular sayfanın altında görünür ve Google için FAQ yapılandırılmış verisi olarak eklenir. Türkçe ve İngilizce sorular ayrı kayıtlardır; İngilizce sayfada yalnızca İngilizce sorular görünür. Türkçe bir sorunun yanındaki "EN kopyası" butonu DeepL ile çevirip gizli bir İngilizce kayıt oluşturur.</p>
<?php foreach ($pages as $key => $label): ?>
  <section class="panel">
    <h2><?= e($label) ?></h2>
    <?php foreach (['tr' => 'Türkçe', 'en' => 'İngilizce'] as $lang => $langLabel): $list = $by[$key][$lang] ?? []; ?>
      <h3 class="sub"><?= $langLabel ?> <a class="small" href="<?= e(url('/admin/sss/yeni?sayfa=' . $key . '&dil=' . $lang)) ?>">+ ekle</a></h3>
      <?php if (!$list): ?>
        <p class="muted small">Soru yok.</p>
      <?php else: ?>
      <table class="table">
        <tbody>
          <?php foreach ($list as $f): ?>
            <tr>
              <td style="width:48px"><?= (int) $f['sort'] ?></td>
              <td><?= e($f['question']) ?></td>
              <td style="width:90px"><span class="tag <?= (int) $f['is_active'] ? 'tag-ok' : '' ?>"><?= (int) $f['is_active'] ? 'Yayında' : 'Gizli' ?></span></td>
              <td class="actions">
                <a class="btn btn-sm" href="<?= e(url('/admin/sss/' . $f['id'])) ?>">Düzenle</a>
                <?php if ($lang === 'tr'): ?>
                  <form method="post" action="<?= e(url('/admin/sss/' . $f['id'] . '/cevir')) ?>"><?= Csrf::field() ?><button class="btn btn-sm btn-ghost" type="submit" title="DeepL ile İngilizce kopya oluştur">EN kopyası</button></form>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
      <?php endif; ?>
    <?php endforeach; ?>
  </section>
<?php endforeach; ?>

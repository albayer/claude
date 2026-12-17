<?php
/** @var array $v @var bool $fxEnabled @var bool $cookie @var string $deeplMask @var string $evdsMask
 *  @var ?array $deeplUsage @var ?array $fx @var ?array $fxLast */
?>
<h1>Ayarlar ve entegrasyonlar</h1>
<p class="muted">Anahtarlar şifrelenerek veritabanında saklanır ve burada maskeli gösterilir. Bir alan boşsa o özellik sitede kapalı kalır.</p>

<form method="post" class="form" autocomplete="off">
  <?= Csrf::field() ?>

  <section class="panel">
    <h2>İletişim bilgileri</h2>
    <div class="cols">
      <label>Telefon (görünen)<input name="site_phone" value="<?= e($v['site_phone']) ?>"></label>
      <label>Telefon (uluslararası, +90…)<input name="site_phone_intl" value="<?= e($v['site_phone_intl']) ?>"></label>
      <label>WhatsApp numarası (90… şeklinde)<input name="site_whatsapp" value="<?= e($v['site_whatsapp']) ?>"></label>
      <label>E-posta<input type="email" name="site_email" value="<?= e($v['site_email']) ?>"></label>
      <label>Adres (TR)<input name="site_address_tr" value="<?= e($v['site_address_tr']) ?>"></label>
      <label>Adres (EN)<input name="site_address_en" value="<?= e($v['site_address_en']) ?>"></label>
      <label>Ticari unvan <small>KVKK ve gizlilik metinlerinde "veri sorumlusu" olarak geçer. Boşsa "KAPA Bilişim" yazılır.</small><input name="legal_name" value="<?= e($v['legal_name'] ?? '') ?>" placeholder="Ad Soyad – KAPA Bilişim"></label>
      <label>Açık adres <small>KVKK metninde yazılır. Boşsa "Maltepe, İstanbul" yazılır.</small><input name="legal_address" value="<?= e($v['legal_address'] ?? '') ?>"></label>
    </div>
  </section>

  <section class="panel">
    <h2>Takip kodları</h2>
    <p class="muted">Kodlar, ziyaretçi çerez bandında "Kabul et" demeden yüklenmez (KVKK). Admin olarak giriş yaptığınızda kendi ziyaretleriniz sayılmaz.</p>
    <div class="cols">
      <label>Google Analytics 4 ölçüm kimliği<input name="ga4_id" placeholder="G-XXXXXXXXXX" value="<?= e($v['ga4_id']) ?>"></label>
      <label>Google Tag Manager kapsayıcı kimliği<input name="gtm_id" placeholder="GTM-XXXXXXX" value="<?= e($v['gtm_id']) ?>"></label>
      <label>Meta Pixel ID<input name="meta_pixel_id" placeholder="123456789012345" value="<?= e($v['meta_pixel_id']) ?>"></label>
      <label>Google Search Console doğrulama kodu <small>Meta etiketinin tamamını da yapıştırabilirsiniz</small><input name="gsc_verification" value="<?= e($v['gsc_verification']) ?>"></label>
    </div>
    <p class="muted">GA4'ü GTM içinden yönetiyorsanız GA4 alanını boş bırakın, aksi halde ziyaretler iki kez sayılır.</p>
    <label class="inline"><input type="checkbox" name="cookie_banner" value="1"<?= $cookie ? ' checked' : '' ?>> Çerez onay bandını göster (önerilir)</label>
  </section>

  <section class="panel" id="deepl">
    <h2>DeepL (İngilizce çeviri)</h2>
    <div class="cols">
      <label>DeepL API anahtarı <?php if ($deeplMask): ?><small>Kayıtlı: <?= e($deeplMask) ?> — değiştirmek için yeni anahtar girin</small><?php endif; ?>
        <input type="password" name="deepl_api_key" autocomplete="new-password" placeholder="<?= $deeplMask ? 'Değiştirmek istemiyorsanız boş bırakın' : 'xxxxxxxx-xxxx-…:fx' ?>">
      </label>
    </div>
    <?php if ($deeplMask): ?><label class="inline"><input type="checkbox" name="deepl_api_key_clear" value="1"> Kayıtlı anahtarı sil</label><?php endif; ?>
    <?php if ($deeplUsage): ?>
      <?php $pct = $deeplUsage['limit'] > 0 ? min(100, round($deeplUsage['count'] / $deeplUsage['limit'] * 100)) : 0; ?>
      <div class="usage">
        <div class="usage-bar"><span style="width:<?= (int) $pct ?>%"></span></div>
        <p><strong><?= e(number_format($deeplUsage['count'], 0, ',', '.')) ?></strong> karakter kullanıldı
          <?php if ($deeplUsage['limit'] > 0 && $deeplUsage['limit'] < 1000000000000): ?>
            / <?= e(number_format($deeplUsage['limit'], 0, ',', '.')) ?> · kalan <strong><?= e(number_format(max(0, $deeplUsage['limit'] - $deeplUsage['count']), 0, ',', '.')) ?></strong>
          <?php else: ?>
            · sınır yok (kullandıkça öde)
          <?php endif; ?>
        </p>
        <p class="muted">Kullanılan karakter sayısı bir önceki güne aittir. DeepL anlık veri yayınlamamaktadır.<br>Son kontrol: <?= e(date('d.m.Y H:i', strtotime($deeplUsage['checked_at']))) ?></p>
      </div>
    <?php endif; ?>
  </section>

  <section class="panel" id="kur">
    <h2>Döviz kuru (TCMB EVDS)</h2>
    <p class="muted">İngilizce sayfalarda TL fiyatların yanında yaklaşık EUR/USD karşılığı gösterilir. Öncelik: EVDS → son çekilen kur → manuel kur. Hiçbiri yoksa yalnızca TL görünür.</p>
    <label class="inline"><input type="checkbox" name="fx_enabled" value="1"<?= $fxEnabled ? ' checked' : '' ?>> EUR/USD karşılıklarını göster</label>
    <div class="cols">
      <label>EVDS API anahtarı <?php if ($evdsMask): ?><small>Kayıtlı: <?= e($evdsMask) ?></small><?php endif; ?>
        <input type="password" name="evds_api_key" autocomplete="new-password" placeholder="<?= $evdsMask ? 'Değiştirmek istemiyorsanız boş bırakın' : 'evds3.tcmb.gov.tr > Profilim > API Key' ?>">
      </label>
    </div>
    <?php if ($evdsMask): ?><label class="inline"><input type="checkbox" name="evds_api_key_clear" value="1"> Kayıtlı anahtarı sil</label><?php endif; ?>
    <div class="cols">
      <label>Manuel USD kuru (1 USD = ? TL)<input name="fx_usd_manual" inputmode="decimal" value="<?= e($v['fx_usd_manual']) ?>"></label>
      <label>Manuel EUR kuru (1 EUR = ? TL)<input name="fx_eur_manual" inputmode="decimal" value="<?= e($v['fx_eur_manual']) ?>"></label>
    </div>
    <p>
      <?php if ($fx): ?>
        Kullanılan kur: <strong>1 USD = <?= e(number_format($fx['usd'], 4, ',', '.')) ?> TL · 1 EUR = <?= e(number_format($fx['eur'], 4, ',', '.')) ?> TL</strong>
        (<?= $fx['source'] === 'manual' ? 'manuel' : 'TCMB EVDS' ?>, <?= e(date('d.m.Y', strtotime($fx['date']))) ?>)
      <?php else: ?>
        Şu an kullanılabilir kur yok.
      <?php endif; ?>
      <?php if ($fxLast): ?><br><span class="muted">Son EVDS çekimi: <?= e(date('d.m.Y H:i', strtotime($fxLast['fetched_at']))) ?></span><?php endif; ?>
    </p>
  </section>

  <div class="sticky-save"><button class="btn" type="submit">Ayarları kaydet</button></div>
</form>

<div class="panel">
  <h2>Bağlantı testleri</h2>
  <div class="btn-row">
    <form method="post" action="<?= e(url('/admin/ayarlar/deepl-test')) ?>"><?= Csrf::field() ?><button class="btn btn-ghost" type="submit">DeepL bağlantısını test et</button></form>
    <form method="post" action="<?= e(url('/admin/ayarlar/kur-guncelle')) ?>"><?= Csrf::field() ?><button class="btn btn-ghost" type="submit">Kurları EVDS'den şimdi güncelle</button></form>
  </div>
</div>

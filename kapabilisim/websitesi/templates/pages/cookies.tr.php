<?php require App::root('templates/partials/legal-vars.php');
View::partial('page-hero', ['crumbs' => ['Ana sayfa' => page_url('home'), 'Çerez politikası' => null], 'title' => 'Çerez politikası', 'lead' => 'Sitemizde hangi çerezlerin kullanıldığı ve tercihinizi nasıl değiştirebileceğiniz.']); ?>
<section class="section section-white legal">
  <div class="wrap wrap-narrow prose">
    <p class="updated">Son güncelleme: <?= e(human_date('2026-12-15')) ?></p>
    <h2>Çerez nedir?</h2>
    <p>Çerezler, ziyaret ettiğiniz sitenin tarayıcınıza kaydettiği küçük metin dosyalarıdır. Bazıları sitenin çalışması için gereklidir, bazıları ise yalnızca onayınızla kullanılır.</p>
    <h2>Kullandığımız çerezler</h2>
    <table>
      <tr><th>Tür</th><th>Ne işe yarar</th><th>Onay</th></tr>
      <tr><td>Zorunlu</td><td>Formların güvenliği (oturum ve güvenlik anahtarı), çerez ve tema tercihinizin hatırlanması</td><td>Gerekmez</td></tr>
      <tr><td>Form kaynağı (tarayıcı oturum deposu)</td><td>Siteye girdiğiniz ve formdan önce baktığınız sayfanın adresi. Sekmeyi kapatınca silinir; yalnızca formu gönderirseniz mesajınızla birlikte bize ulaşır.</td><td>Gerekmez</td></tr>
      <tr><td>Analiz (Google Analytics, Google Tag Manager)</td><td>Hangi sayfaların ziyaret edildiğini ve sitenin nasıl kullanıldığını ölçmek</td><td>Yalnızca onayınızla</td></tr>
      <tr><td>Reklam (Meta Pixel)</td><td>Reklamlarımızın performansını ölçmek</td><td>Yalnızca onayınızla</td></tr>
    </table>
    <p>Onay vermediğiniz sürece analiz ve reklam kodları sayfaya hiç yüklenmez. Çerez tercihiniz tarayıcınızda saklanır.</p>
    <h2>Tercihinizi değiştirin</h2>
    <p><button type="button" class="btn btn-outline btn-sm" data-consent-reset data-done="Tercihiniz sıfırlandı">Çerez tercihimi değiştir</button></p>
    <p>Ayrıca tarayıcınızın ayarlarından çerezleri silebilir veya engelleyebilirsiniz. Zorunlu çerezleri engellerseniz iletişim formu çalışmayabilir.</p>
    <p>Kişisel verilerinizle ilgili ayrıntılar için <a href="<?= e(page_url('kvkk')) ?>">KVKK aydınlatma metni</a>ne bakabilirsiniz.</p>
  </div>
</section>

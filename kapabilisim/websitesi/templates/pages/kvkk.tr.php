<?php require App::root('templates/partials/legal-vars.php');
View::partial('page-hero', ['crumbs' => ['Ana sayfa' => page_url('home'), 'KVKK aydınlatma metni' => null], 'title' => 'KVKK aydınlatma metni', 'lead' => '6698 sayılı Kişisel Verilerin Korunması Kanunu kapsamında, web sitemiz ve iletişim kanallarımız üzerinden işlenen kişisel verilere ilişkin bilgilendirme.']); ?>
<section class="section section-white legal">
  <div class="wrap wrap-narrow prose">
    <p class="updated">Son güncelleme: <?= e(human_date('2026-12-15')) ?></p>

    <h2>1. Veri sorumlusu</h2>
    <p>Kişisel verileriniz, veri sorumlusu sıfatıyla <strong><?= e($legalName) ?></strong> (<?= e($legalAddr) ?>) tarafından aşağıda açıklanan kapsamda işlenmektedir. İletişim: <a href="mailto:<?= e($legalMail) ?>"><?= e($legalMail) ?></a></p>

    <h2>2. İşlenen kişisel veriler</h2>
    <table>
      <tr><th>Kanal</th><th>Veriler</th></tr>
      <tr><td>İletişim formu</td><td>Ad soyad, e-posta, telefon, firma adı, mesaj içeriği, gönderim tarihi, IP adresi; formu göndermeden önce baktığınız sayfa, siteye ilk girdiğiniz sayfa ve sitemize geldiğiniz sitenin adı (ör. google.com)</td></tr>
      <tr><td>Telefon, WhatsApp, e-posta</td><td>Ad soyad, telefon numarası, e-posta adresi, yazışma içeriği</td></tr>
      <tr><td>Web sitesi kullanımı</td><td>IP adresi, tarayıcı ve cihaz bilgisi, ziyaret edilen sayfalar; onay vermeniz hâlinde analiz ve reklam çerezleriyle toplanan kullanım verileri (bkz. <a href="<?= e(page_url('cookies')) ?>">Çerez politikası</a>)</td></tr>
      <tr><td>Müşteri ilişkisi</td><td>Teklif, sözleşme, fatura ve proje süreçlerinde paylaştığınız kimlik, iletişim ve finansal bilgiler</td></tr>
    </table>

    <h2>3. İşleme amaçları</h2>
    <ul>
      <li>Teklif ve bilgi taleplerinize cevap vermek, sizinle iletişim kurmak</li>
      <li>Hizmet sözleşmesini kurmak ve yürütmek; web sitesi, SEO, yazılım ve destek hizmetlerini sunmak</li>
      <li>Fatura ve muhasebe kayıtlarını tutmak, yasal yükümlülükleri yerine getirmek</li>
      <li>Web sitesinin güvenliğini sağlamak, kötüye kullanımı (ör. spam form gönderimi) engellemek</li>
      <li>Hangi sayfalarımızın ziyaretçilere faydalı olduğunu anlamak için talebin hangi sayfadan geldiğini görmek</li>
      <li>Onay vermeniz hâlinde web sitesinin kullanımını ölçmek ve reklam performansını değerlendirmek</li>
    </ul>

    <h2>4. Hukuki sebepler ve toplama yöntemi</h2>
    <p>Verileriniz; web sitesindeki form, e-posta, telefon, WhatsApp ve çerezler aracılığıyla elektronik ortamda toplanır. İşleme, KVKK m.5/2 kapsamında <strong>bir sözleşmenin kurulması veya ifasıyla doğrudan ilgili olması</strong> (c), <strong>hukuki yükümlülüğün yerine getirilmesi</strong> (ç) ve temel hak ve özgürlüklerinize zarar vermemek kaydıyla <strong>meşru menfaatimiz</strong> (f) hukuki sebeplerine dayanır. Analiz ve reklam çerezleri yalnızca <strong>açık rızanız</strong> (m.5/1) ile kullanılır; rızanızı dilediğiniz zaman geri alabilirsiniz.</p>

    <h2>5. Aktarım</h2>
    <p>Verileriniz; hizmetin yürütülmesi için barındırma (hosting) ve e-posta hizmeti sağlayıcılarına, yasal yükümlülükler kapsamında mali müşavirimize ve yetkili kamu kurumlarına aktarılabilir. Onay vermeniz hâlinde çerezler aracılığıyla toplanan kullanım verileri Google (Analytics, Tag Manager) ve Meta (Pixel) hizmetlerine iletilir; bu hizmetlerin sunucuları yurt dışında bulunabilir. Yurt dışına aktarım, KVKK m.9'da öngörülen şartlar (uygun güvenceler veya açık rızanız gibi arızi aktarım hâlleri) çerçevesinde yapılır.</p>

    <h2>6. Saklama süresi</h2>
    <p>İletişim formu mesajları, talebiniz sonuçlandıktan sonra en fazla 2 yıl saklanır. Müşteri ilişkisi kapsamındaki kayıtlar, ilgili mevzuatta öngörülen süreler (ör. vergi mevzuatı) boyunca saklanır. Süre sonunda veriler silinir, yok edilir veya anonim hâle getirilir.</p>

    <h2>7. Haklarınız (KVKK m.11)</h2>
    <p>Kişisel verilerinizin işlenip işlenmediğini öğrenme, işlenmişse bilgi talep etme, işlenme amacını ve amacına uygun kullanılıp kullanılmadığını öğrenme, aktarıldığı üçüncü kişileri bilme, eksik veya yanlış işlenmişse düzeltilmesini, şartları oluşmuşsa silinmesini veya yok edilmesini ve bu işlemlerin aktarılan üçüncü kişilere bildirilmesini isteme, otomatik sistemlerle analiz edilmesi sonucu aleyhinize bir sonuca itiraz etme ve kanuna aykırı işleme nedeniyle zarara uğramanız hâlinde zararın giderilmesini talep etme haklarına sahipsiniz.</p>

    <h2>8. Başvuru</h2>
    <p>Taleplerinizi <a href="mailto:<?= e($legalMail) ?>"><?= e($legalMail) ?></a> adresine e-posta ile veya yazılı olarak <?= e($legalAddr) ?> adresine iletebilirsiniz. Başvurunuz en geç 30 gün içinde ücretsiz olarak sonuçlandırılır.</p>
  </div>
</section>

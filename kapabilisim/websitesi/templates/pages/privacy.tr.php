<?php require App::root('templates/partials/legal-vars.php');
View::partial('page-hero', ['crumbs' => ['Ana sayfa' => page_url('home'), 'Gizlilik politikası' => null], 'title' => 'Gizlilik politikası', 'lead' => 'Web sitemizi ziyaret ettiğinizde ve bizimle iletişime geçtiğinizde bilgilerinizi nasıl kullandığımız ve koruduğumuz.']); ?>
<section class="section section-white legal">
  <div class="wrap wrap-narrow prose">
    <p class="updated">Son güncelleme: <?= e(human_date('2026-12-15')) ?></p>
    <h2>Kısaca</h2>
    <ul>
      <li>Yalnızca sizinle iletişim kurmak ve hizmet vermek için gereken bilgileri topluyoruz.</li>
      <li>Bilgilerinizi satmıyor, reklam amacıyla üçüncü kişilerle paylaşmıyoruz.</li>
      <li>Analiz ve reklam çerezleri yalnızca onay verirseniz çalışır.</li>
    </ul>
    <h2>Topladığımız bilgiler</h2>
    <p>İletişim formunu doldurduğunuzda adınızı, e-posta adresinizi, telefonunuzu, firma adınızı ve mesajınızı; kötüye kullanımı önlemek için IP adresinizi kaydederiz. Mesajınızla birlikte, formu göndermeden önce baktığınız sayfayı, siteye ilk girdiğiniz sayfayı ve geldiğiniz sitenin adını da kaydederiz; böylece hangi içeriklerimizin faydalı olduğunu görürüz. Sunucumuz, her web sitesinde olduğu gibi, güvenlik ve hata takibi için standart erişim kayıtları tutar.</p>
    <h2>Bilgileri nasıl kullanıyoruz?</h2>
    <p>Talebinize cevap vermek, teklif hazırlamak, sözleşme kapsamındaki işleri yürütmek ve yasal yükümlülüklerimizi yerine getirmek için. Ayrıntılı bilgi: <a href="<?= e(page_url('kvkk')) ?>">KVKK aydınlatma metni</a>.</p>
    <h2>Çerezler ve takip kodları</h2>
    <p>Sitemiz, çerez bandında onay vermeniz hâlinde Google Analytics, Google Tag Manager ve Meta Pixel kullanabilir. Onay vermezseniz bu kodlar yüklenmez. Ayrıntılar ve tercihinizi değiştirmek için: <a href="<?= e(page_url('cookies')) ?>">Çerez politikası</a>.</p>
    <h2>Güvenlik</h2>
    <p>Site trafiği SSL ile şifrelenir. Yönetim paneline erişim şifre ve deneme sınırıyla korunur; hassas ayarlar veritabanında şifreli saklanır.</p>
    <h2>Dış bağlantılar</h2>
    <p>Sitemizdeki referans ve diğer dış bağlantıların gizlilik uygulamalarından ilgili siteler sorumludur.</p>
    <h2>İletişim</h2>
    <p><?= e($legalName) ?> · <?= e($legalAddr) ?> · <a href="mailto:<?= e($legalMail) ?>"><?= e($legalMail) ?></a></p>
  </div>
</section>

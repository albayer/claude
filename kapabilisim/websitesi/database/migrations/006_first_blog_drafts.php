<?php
/**
 * İlk blog yazıları — TASLAK olarak eklenir, admin onayı olmadan yayınlanmaz.
 * Aynı adresli yazı zaten varsa eklenmez (admin'de düzenlediklerinize dokunmaz).
 * Site içi linkler {{url:/yol}} biçiminde; sayfada gerçek adrese çevrilir.
 */
return function (PDO $pdo): void {
    $posts = [];

    // 1) Hedef: "e ticaret sitesi kurmak için gerekenler", "e ticaret sitesi kurma maliyeti", "eticaret sitesi kurulumu"
    $posts[] = [
        'slug_tr'       => 'e-ticaret-sitesi-kurmak-icin-gerekenler',
        'category'      => 'E-ticaret',
        'title_tr'      => 'E-ticaret sitesi kurmak için gerekenler: başlamadan önce kontrol listesi',
        'meta_title_tr' => 'E-ticaret Sitesi Kurmak İçin Gerekenler (Kontrol Listesi)',
        'meta_desc_tr'  => 'E-ticaret sitesi açmadan önce yasal, teknik ve operasyonel olarak neler hazır olmalı? Maliyet kalemleriyle birlikte adım adım kontrol listesi.',
        'excerpt_tr'    => 'Satışa başlamadan önce yasal kayıtlardan sanal POS\'a, ürün fotoğraflarından kargoya kadar hazırlamanız gerekenler ve bütçenizi oluşturan kalemler.',
        'body_tr'       => <<<'HTML'
<p>E-ticaret sitesi açmak çoğu zaman "bir site yaptırayım, satışa başlayayım" diye düşünülür. Oysa site, işin yalnızca bir parçası. Satışa başlamadan önce yasal kayıtların, ödeme altyapısının, ürün içeriklerinin ve kargo düzeninin de hazır olması gerekir. Bu yazıda, sıfırdan bir e-ticaret sitesi kuracak işletmeler için başlamadan önce kontrol etmeniz gerekenleri sırayla topladık.</p>

<h2>1. Yasal hazırlık</h2>
<p>İnternetten satış yapmak, mağazada satış yapmakla aynı yükümlülükleri ve bunlara ek olarak e-ticarete özgü kuralları getirir.</p>
<ul>
  <li><strong>Vergi kaydı:</strong> Şahıs şirketi mi, limited şirket mi olacağınıza ciro beklentinize göre mali müşavirinizle karar verin. Fatura kesebilir durumda olmadan satışa başlamayın.</li>
  <li><strong>ETBİS kaydı:</strong> Kendi sitesi üzerinden satış yapan işletmelerin Ticaret Bakanlığı'nın Elektronik Ticaret Bilgi Sistemi'ne (ETBİS) kayıt olması gerekir. Kayıt e-Devlet üzerinden yapılır ve ücretsizdir.</li>
  <li><strong>Mesafeli satış sözleşmesi ve ön bilgilendirme formu:</strong> Müşteri ödeme yapmadan önce bu metinleri görmeli ve onaylamalıdır. Tüketicinin, gerekçe göstermeden 14 gün içinde cayma hakkı vardır; iade sürecinizi buna göre planlayın.</li>
  <li><strong>KVKK ve çerez metinleri:</strong> Üyelik, sipariş ve iletişim formlarında topladığınız kişisel veriler için aydınlatma metni; analiz ve reklam kodları kullanacaksanız çerez onayı gerekir.</li>
</ul>
<p class="tip">Mevzuat zaman zaman değişiyor; Mesafeli Sözleşmeler Yönetmeliği'nde de 2026'da yürürlüğe giren değişiklikler oldu. Sözleşme metinlerinizi hazır bir şablondan kopyalamak yerine işinize göre bir avukata, vergi tarafını mali müşavirinize kontrol ettirin.</p>

<h2>2. Ödeme altyapısı: sanal POS</h2>
<p>Kartla ödeme almak için bir sanal POS hesabına ihtiyacınız var. İki yol vardır: bankanızın sanal POS'u ya da iyzico, PayTR gibi ödeme kuruluşları. Ödeme kuruluşları genellikle daha hızlı açılır; bankalar ise işlem hacminize göre daha uygun komisyon sunabilir. Karar verirken şunlara bakın:</p>
<ul>
  <li>İşlem başına komisyon ve varsa sabit ücretler</li>
  <li>Paranın hesabınıza geçme süresi</li>
  <li>Taksit seçenekleri ve taksit komisyonları</li>
  <li>3D Secure ve iade işlemlerinin nasıl yapıldığı</li>
</ul>
<p>Hesabı siz açarsınız; sitenin bu hesaba bağlanmasını (entegrasyon) site yapan firma yapar. Havale/EFT ve kapıda ödemeyi de ek seçenek olarak sunabilirsiniz.</p>

<h2>3. Teknik altyapı</h2>
<ul>
  <li><strong>Alan adı:</strong> Kısa, akılda kalan ve markanızla aynı bir alan adı seçin. Alan adının <em>sizin adınıza</em> kayıtlı olduğundan emin olun; firma değiştirdiğinizde sorun yaşamazsınız.</li>
  <li><strong>Hosting:</strong> Ürün ve ziyaretçi sayınıza uygun, düzenli yedek alan bir sunucu.</li>
  <li><strong>SSL sertifikası:</strong> Adres çubuğunda kilit simgesi. Ödeme alan bir sitede zorunludur.</li>
  <li><strong>Mobil uyum:</strong> Ziyaretçilerin büyük kısmı telefondan gelir; sepet ve ödeme adımları telefonda rahat kullanılmalıdır.</li>
</ul>

<h2>4. Altyapı seçimi: hazır paket mi, size ait site mi?</h2>
<p>Hazır e-ticaret paketleri hızlı başlamak için kullanışlıdır; karşılığında her ay paket ücreti ödersiniz, tasarım ve özellikler platformun sunduklarıyla sınırlı kalır. Size özel kodlanan bir sitede ise aylık kira yoktur, tasarım ve SEO tamamen sizin kontrolünüzdedir, kod ve veriler sizde kalır. Hangisinin size uygun olduğu; ürün sayınıza, bütçenize ve büyüme planınıza bağlıdır. İki yolu yan yana karşılaştırdığımız sayfa: <a href="{{url:/web-tasarim/e-ticaret-sitesi}}">E-ticaret sitesi</a>.</p>

<h2>5. Ürün içerikleri</h2>
<p>Sitenin satıp satmayacağını büyük ölçüde ürün sayfaları belirler. Yayına almadan önce şunları hazırlayın:</p>
<ul>
  <li><strong>Fotoğraflar:</strong> Aynı arka plan ve ışıkta, birden fazla açıdan çekilmiş net fotoğraflar.</li>
  <li><strong>Açıklamalar:</strong> Üretici metnini kopyalamak yerine kendi açıklamanız. Ölçü, malzeme, kullanım ve bakım bilgisi müşterinin sorusunu baştan cevaplar; Google'da da kopya içerikten daha iyi sonuç verir.</li>
  <li><strong>Kategori yapısı:</strong> Müşterinin aradığı ürünü iki tıklamada bulabileceği sade bir yapı.</li>
  <li><strong>Fiyat, stok ve varyantlar:</strong> Beden, renk gibi seçeneklerin her biri için stok bilgisi.</li>
</ul>

<h2>6. Kargo ve iade düzeni</h2>
<p>Bir veya birkaç kargo firmasıyla anlaşma yapın; gönderi ücretini, ücretsiz kargo limitinizi ve teslim sürenizi netleştirin. İade edilen ürünün nasıl geri geleceğini ve paranın ne kadar sürede iade edileceğini sitede açıkça yazın. Bu bilgiler hem yasal zorunluluk hem de güven meselesidir.</p>

<h2>7. Maliyet kalemleri</h2>
<p>"E-ticaret sitesi kurma maliyeti" sorusunun tek bir cevabı yok, ama bütçeyi oluşturan kalemler bellidir:</p>
<ul>
  <li><strong>Kuruluş:</strong> Site tasarımı ve yazılımı (bir kerelik) ya da hazır paket (aylık/yıllık)</li>
  <li><strong>Yıllık sabitler:</strong> Alan adı, hosting, bakım ve güncellemeler</li>
  <li><strong>İşlem başına:</strong> Sanal POS komisyonu, kargo</li>
  <li><strong>Pazarlama:</strong> SEO, reklam, ürün fotoğrafı ve içerik üretimi</li>
</ul>
<p>Bizim size özel e-ticaret sitesi paketimizin güncel fiyatı ve kapsamı <a href="{{url:/fiyatlar}}">Fiyatlar</a> sayfasında yazılı; alan adı, hosting ve ilk yıl bakım pakete dahildir.</p>

<h2>8. Yayından sonra</h2>
<p>Site açıldıktan sonra iş bitmez. Google Search Console ile sitenizin Google'da nasıl göründüğünü, Google Analytics ile ziyaretçilerin nereden gelip ne yaptığını takip edin. Ürün ve kategori sayfalarını arama motorları için düzenlemek (<a href="{{url:/seo}}">e-ticaret SEO</a>), reklam bütçenizi verimli kullanmanızı da sağlar.</p>

<h2>Kısa kontrol listesi</h2>
<ul>
  <li>Vergi kaydı ve fatura altyapısı hazır</li>
  <li>ETBİS kaydı yapıldı</li>
  <li>Mesafeli satış sözleşmesi, ön bilgilendirme formu, iade, KVKK ve çerez metinleri hukukçu kontrolünden geçti</li>
  <li>Sanal POS hesabı açıldı</li>
  <li>Alan adı sizin adınıza kayıtlı, SSL aktif</li>
  <li>Ürün fotoğrafları, açıklamaları ve stokları girildi</li>
  <li>Kargo anlaşması ve iade süreci netleşti</li>
  <li>Search Console ve Analytics kuruldu</li>
</ul>
<p>E-ticaret sitenizi planlıyorsanız ihtiyaçlarınızı birlikte konuşalım: <a href="{{url:/iletisim}}">Teklif alın</a>.</p>
HTML,
    ];

    // 2) Hedef: "arama motoru optimizasyonu", "seo çalışması", "seo danışmanlığı" (bilgi amaçlı)
    $posts[] = [
        'slug_tr'       => 'seo-nedir-arama-motoru-optimizasyonu-rehberi',
        'category'      => 'SEO',
        'title_tr'      => 'SEO nedir? İşletmeler için arama motoru optimizasyonu rehberi',
        'meta_title_tr' => 'SEO Nedir? Arama Motoru Optimizasyonu Rehberi',
        'meta_desc_tr'  => 'SEO (arama motoru optimizasyonu) nedir, nasıl çalışır, ne kadar sürede sonuç verir? İşletme sahipleri için teknik terimlere boğulmadan anlatım.',
        'excerpt_tr'    => 'Arama motoru optimizasyonunun ne olduğunu, hangi çalışmalardan oluştuğunu ve sonuçların neden zaman aldığını sade bir dille anlattık.',
        'body_tr'       => <<<'HTML'
<p>SEO (Search Engine Optimization), Türkçesiyle arama motoru optimizasyonu, web sitenizin Google gibi arama motorlarında ilgili aramalarda daha görünür olması için yapılan çalışmaların tamamıdır. Reklamdan farkı şudur: Reklam verdiğiniz sürece görünürsünüz; SEO ile kazandığınız görünürlük ise tıklama başına ödeme yapmadan devam eder.</p>

<h2>Google bir sayfayı nasıl sıralar?</h2>
<p>Basitleştirirsek üç adım vardır:</p>
<ol>
  <li><strong>Tarama:</strong> Google'ın botları sitenizdeki sayfaları bağlantılar ve site haritası üzerinden bulur.</li>
  <li><strong>Dizine ekleme:</strong> Bulunan sayfaların içeriği anlaşılır ve Google'ın dizinine kaydedilir.</li>
  <li><strong>Sıralama:</strong> Biri arama yaptığında Google, dizindeki sayfalardan o aramaya en uygun ve en güvenilir olanları sıralar.</li>
</ol>
<p>SEO çalışması bu üç adımın her birinde sitenizin önündeki engelleri kaldırmak ve sayfalarınızı aramaya en iyi cevap haline getirmektir.</p>

<h2>SEO'nun üç ayağı</h2>
<h3>1. Teknik SEO</h3>
<p>Sitenin Google tarafından sorunsuz taranıp anlaşılabilmesi: hızlı açılma, mobil uyum, doğru site haritası, kırık bağlantıların olmaması, aynı içeriğin birden fazla adreste görünmemesi, sayfa başlıkları ve yapılandırılmış veri. Teknik sorunlar varsa en iyi içerik bile hak ettiği yere çıkamaz.</p>
<h3>2. İçerik</h3>
<p>Müşterilerinizin Google'a gerçekte ne yazdığını bulmak (anahtar kelime araştırması) ve her önemli arama için o aramaya cevap veren bir sayfa hazırlamak. Örneğin "kurumsal web sitesi fiyatları" arayan biri fiyat görmek ister; o kişiye yalnızca hizmet tanıtımı yapan bir sayfa yetmez.</p>
<h3>3. Güvenilirlik ve bağlantılar</h3>
<p>Başka sitelerin sizden bahsetmesi, sektör dizinleri ve basında yer almak, Google'a sitenizin güvenilir olduğunu gösteren işaretlerdir. Burada nicelikten çok nitelik önemlidir; satın alınan toplu bağlantılar fayda yerine zarar getirebilir.</p>

<h2>Yerel SEO</h2>
<p>Belirli bir bölgede hizmet veriyorsanız müşterileriniz "yakınımdaki diş hekimi", "Kadıköy çiçekçi" gibi aramalar yapar. Bu aramalarda Google Haritalar sonuçları öne çıkar. Google İşletme Profili, müşteri yorumları ve sitenizdeki konum bilgileri burada belirleyicidir. Ayrıntısını <a href="{{url:/blog/google-haritalar-yerel-seo-rehberi}}">Google Haritalar yerel SEO rehberimizde</a> anlattık.</p>

<h2>SEO ne kadar sürede sonuç verir?</h2>
<p>Teknik düzeltmelerin etkisi birkaç hafta içinde görülmeye başlayabilir. Kalıcı sıralama artışları ise sektörün rekabetine ve sitenin başlangıç durumuna göre genellikle 3–6 ay sürer. Rekabetin yüksek olduğu aramalarda bu süre daha uzun olabilir.</p>
<p class="tip">Google'da belirli bir sırayı hiçbir firma garanti edemez; sıralamayı Google belirler. "İlk sayfa garantisi" veren tekliflere temkinli yaklaşın. Doğru soru "hangi işleri yapacaksınız ve ilerlemeyi nasıl raporlayacaksınız?" olmalıdır.</p>

<h2>Kendi başınıza neler yapabilirsiniz?</h2>
<ul>
  <li><strong>Google Search Console</strong> hesabı açıp sitenizi ekleyin. Hangi aramalarda göründüğünüzü ve hangi sayfalarda sorun olduğunu ücretsiz gösterir.</li>
  <li>Her sayfanın başlığının (title) ve açıklamasının o sayfayı doğru anlattığından emin olun.</li>
  <li>Müşterilerinizin en sık sorduğu soruları sitenizde cevaplayın.</li>
  <li>Google İşletme Profilinizi eksiksiz doldurun ve güncel tutun.</li>
  <li>Sitenizin telefonda hızlı açılıp açılmadığını kontrol edin.</li>
</ul>

<h2>Ne zaman profesyonel destek almalı?</h2>
<p>Sitenizin teknik altyapısında sorun varsa, rekabetin yüksek olduğu bir sektördeyseniz ya da düzenli içerik ve takip için vaktiniz yoksa SEO'yu bir uzmana bırakmak daha verimli olur. Bizim SEO çalışmamızda teknik düzeltmeler, içerik ve kelime çalışması, yerel SEO ve aylık rapor yer alır: <a href="{{url:/seo}}">SEO hizmeti</a>.</p>
HTML,
    ];

    // 3) Hedef: "wordpress kritik hata", "wordpress hata", "web sitesi açılmıyor", "wordpress hata ayıklama"
    $posts[] = [
        'slug_tr'       => 'wordpress-kritik-hata-cozumu',
        'category'      => 'Teknik destek',
        'title_tr'      => 'WordPress "Bu sitede kritik bir hata oluştu" hatası: nedenleri ve adım adım çözüm',
        'meta_title_tr' => 'WordPress Kritik Hata: Nedenleri ve Adım Adım Çözüm',
        'meta_desc_tr'  => 'WordPress sitenizde "kritik bir hata oluştu" mesajı mı çıkıyor? Hatanın kaynağını bulmak ve siteyi yeniden açmak için adım adım yapmanız gerekenler.',
        'excerpt_tr'    => 'Sitenizin yerinde beyaz bir sayfa ve "kritik bir hata oluştu" yazısı mı var? Hatanın nereden geldiğini bulup siteyi güvenle yeniden açmanın yolları.',
        'body_tr'       => <<<'HTML'
<p>WordPress sitenize girdiğinizde yalnızca "Bu sitede kritik bir hata oluştu" yazısı görüyorsanız, sitenin çalıştırdığı PHP kodlarından biri ölümcül bir hata vermiş demektir. Çoğu zaman sebep bir eklenti, tema ya da sunucu ayarıdır. İyi haber: verileriniz genellikle yerinde durur ve sorun doğru adımlarla çözülebilir.</p>

<p class="tip"><strong>Başlamadan önce:</strong> Dosyalarda değişiklik yapmadan önce hosting panelinizden sitenin dosyalarının ve veritabanının yedeğini alın. Emin olmadığınız bir adımı atlamak, yanlış bir değişiklik yapmaktan iyidir.</p>

<h2>1. Yönetici e-postanızı kontrol edin</h2>
<p>WordPress, kritik bir hata oluştuğunda sitenin yönetici e-posta adresine bir bildirim gönderir. Bu e-postada hatanın hangi eklenti veya temadan kaynaklandığı ve <strong>kurtarma modu</strong> bağlantısı yer alır. Bağlantıyla yönetim paneline girip sorunlu eklentiyi devre dışı bırakabilirsiniz. E-posta gelmediyse spam klasörüne de bakın.</p>

<h2>2. Son yaptığınız değişikliği hatırlayın</h2>
<p>Hata çoğunlukla bir değişiklikten hemen sonra ortaya çıkar: bir eklentinin veya temanın güncellenmesi, yeni bir eklenti kurulması, WordPress çekirdeğinin güncellenmesi ya da hosting firmasının PHP sürümünü yükseltmesi. Neyin değiştiğini bilmek, aramayı çok kısaltır.</p>

<h2>3. Hata kaydını açın</h2>
<p>Hatanın tam olarak nerede olduğunu görmek için WordPress'in hata ayıklama kaydını açabilirsiniz. Hosting panelinizdeki dosya yöneticisinden veya FTP ile sitenin ana klasöründeki <code>wp-config.php</code> dosyasını açın. <code>/* That's all, stop editing! */</code> satırından önce şunları ekleyin (aynı tanımlar dosyada zaten varsa onların değerini değiştirin):</p>
<pre><code>define( 'WP_DEBUG', true );
define( 'WP_DEBUG_LOG', true );
define( 'WP_DEBUG_DISPLAY', false );</code></pre>
<p>Sayfayı yeniden açın. Hata kaydı <code>wp-content/debug.log</code> dosyasına yazılır. Dosyanın sonundaki "PHP Fatal error" satırı, hatanın hangi dosyadan geldiğini gösterir. Yol içinde <code>/plugins/eklenti-adi/</code> geçiyorsa sorun o eklentidedir, <code>/themes/</code> geçiyorsa temadadır.</p>
<p class="tip">Sorun çözüldükten sonra <code>WP_DEBUG</code> değerini tekrar <code>false</code> yapın ve <code>debug.log</code> dosyasını silin. Bu dosya ziyaretçilerin görmemesi gereken teknik bilgiler içerebilir.</p>

<h2>4. Eklentileri devre dışı bırakın</h2>
<p>Yönetim paneline giremiyorsanız eklentileri dosya üzerinden kapatabilirsiniz: <code>wp-content/plugins</code> klasörünün adını örneğin <code>plugins-kapali</code> yapın. WordPress eklentileri bulamayınca hepsini devre dışı bırakır. Site açılırsa sorun eklentilerdedir: klasörün adını eski haline getirin, ardından eklentileri panelden tek tek açarak hangisinin hataya yol açtığını bulun.</p>

<h2>5. Temayı kontrol edin</h2>
<p>Hata kaydı temayı gösteriyorsa, <code>wp-content/themes</code> içindeki aktif temanın klasör adını geçici olarak değiştirin. Sitede WordPress'in varsayılan temalarından biri (ör. Twenty Twenty-Five) kuruluysa WordPress ona geçer. Temanızda kod değişikliği yaptıysanız, sorun genellikle <code>functions.php</code> dosyasına eklenen bir satırdadır.</p>

<h2>6. PHP sürümünü kontrol edin</h2>
<p>Hosting firmaları zaman zaman PHP sürümünü yükseltir. Eski bir eklenti veya tema yeni PHP sürümüyle uyumsuzsa site aniden çalışmaz hale gelebilir. Hosting panelinizden PHP sürümünü görebilirsiniz. Kalıcı çözüm eklentiyi/temayı güncellemek ya da uyumlu hale getirmektir; eski PHP sürümüne geri dönmek yalnızca geçici bir çözümdür, çünkü eski sürümler güvenlik güncellemesi almaz.</p>

<h2>7. Bellek sınırına takılıyor olabilirsiniz</h2>
<p>Hata kaydında "Allowed memory size ... exhausted" yazıyorsa site, kendisine ayrılan belleği aşıyor demektir. <code>wp-config.php</code> dosyasına şu satırı ekleyerek sınırı yükseltmeyi deneyebilirsiniz:</p>
<pre><code>define( 'WP_MEMORY_LIMIT', '256M' );</code></pre>
<p>Hosting paketinizin izin verdiği sınır bundan düşükse hosting firmanızla görüşmeniz gerekir.</p>

<h2>8. Yedekten geri dönün</h2>
<p>Hiçbir adım sonuç vermediyse ve hata oluşmadan önceki bir yedeğiniz varsa, siteyi o yedeğe geri döndürmek en hızlı çözüm olabilir. Ardından güncellemeleri tek tek, her birinden sonra siteyi kontrol ederek yeniden yapın.</p>

<h2>Bir daha yaşamamak için</h2>
<ul>
  <li>Güncellemelerden önce yedek alın; mümkünse güncellemeleri önce bir test kopyasında deneyin.</li>
  <li>Kullanmadığınız eklentileri silin; az eklenti, daha az hata ihtimali demektir.</li>
  <li>Uzun süredir güncellenmeyen eklentilerin yerine bakımı devam eden alternatifler kullanın.</li>
  <li>Düzenli yedekleme ve güncelleme takibini bir bakım planına bağlayın.</li>
</ul>
<p>Siteniz hâlâ açılmıyorsa ya da bu adımlarla uğraşmak istemiyorsanız, sorunu tespit edip düzeltelim: <a href="{{url:/web-sitesi-hata-duzeltme}}">Web sitesi hata düzeltme</a>. Sorunların tekrar etmemesi için <a href="{{url:/teknik-destek}}">bakım paketlerimize</a> de göz atabilirsiniz.</p>
HTML,
    ];

    // 4) Hedef: "google haritalar seo", ilçe + "web tasarım" aramalarını destekler
    $posts[] = [
        'slug_tr'       => 'google-haritalar-yerel-seo-rehberi',
        'category'      => 'Yerel SEO',
        'title_tr'      => "Google Haritalar'da daha görünür olmak: yerel SEO rehberi",
        'meta_title_tr' => "Google Haritalar SEO: Yerel Aramalarda Görünür Olmak",
        'meta_desc_tr'  => "Google Haritalar'da ve \"yakınımdaki\" aramalarında öne çıkmak için İşletme Profili, yorumlar ve web sitesinde yapmanız gerekenler.",
        'excerpt_tr'    => "Müşterileriniz sizi \"yakınımdaki\" aramalarında ve Google Haritalar'da arıyor. Google'ın yerel sıralamada neye baktığı ve görünürlüğünüzü artırmak için yapabilecekleriniz.",
        'body_tr'       => <<<'HTML'
<p>"Yakınımdaki eczane", "Maltepe diş hekimi", "Kadıköy çiçekçi"… Bölgesel hizmet veren bir işletmeyseniz müşterilerinizin büyük kısmı sizi bu tür aramalarla bulur. Bu aramalarda sonuçların en üstünde genellikle bir harita ve altında birkaç işletme görünür. Bu alanda yer almak için yapılan çalışmalara <strong>yerel SEO</strong> denir.</p>

<h2>Google yerel sonuçları neye göre sıralar?</h2>
<p>Google'ın kendi açıklamasına göre yerel sonuçlarda üç ana etken vardır:</p>
<ul>
  <li><strong>Alaka:</strong> İşletme profilinizin, yapılan aramayla ne kadar örtüştüğü. Bunu profilinizdeki bilgilerin eksiksiz ve doğru olması belirler.</li>
  <li><strong>Mesafe:</strong> İşletmenizin, arama yapan kişiye ya da aramada belirtilen konuma uzaklığı.</li>
  <li><strong>Bilinirlik:</strong> İşletmenizin ne kadar tanındığı. İnternetteki bağlantılar, haberler, dizinler ile Google yorumlarının sayısı ve puanı bu değerlendirmeye girer.</li>
</ul>
<p>Mesafeyi değiştiremezsiniz; ama alaka ve bilinirlik tamamen sizin çalışmanıza bağlıdır. Google ayrıca yerel sıralamanın para ödeyerek veya talep ederek iyileştirilemeyeceğini açıkça belirtir. Bu yüzden "Haritalar'da ilk sıra garantisi" teklif edenlere temkinli yaklaşın.</p>

<h2>1. Google İşletme Profilinizi açın ve doğrulayın</h2>
<p>Her şey Google İşletme Profili ile başlar. Profilinizi açın, Google'ın istediği yöntemle doğrulayın ve şu bilgileri eksiksiz doldurun:</p>
<ul>
  <li><strong>Ana kategori:</strong> İşinizi en doğru anlatan kategori. Bu, en önemli alanlardan biridir; ek kategorileri yalnızca gerçekten sunduğunuz hizmetler için ekleyin.</li>
  <li><strong>Adres veya hizmet bölgesi:</strong> Müşteri ziyaret eden bir yeriniz yoksa adresinizi gizleyip hizmet verdiğiniz ilçeleri belirtebilirsiniz.</li>
  <li><strong>Çalışma saatleri:</strong> Bayram ve tatil günleri için özel saatleri de güncelleyin.</li>
  <li><strong>Telefon ve web sitesi</strong></li>
  <li><strong>Hizmetler ve açıklama:</strong> Ne yaptığınızı müşterinin kullandığı kelimelerle anlatın.</li>
  <li><strong>Fotoğraflar:</strong> İş yeriniz, ekibiniz, ürünleriniz ve yaptığınız işler.</li>
</ul>

<h2>2. Bilgileriniz her yerde aynı olsun</h2>
<p>İşletme adınız, adresiniz ve telefonunuz; web sitenizde, İşletme Profilinizde, sosyal medya hesaplarınızda ve sektör dizinlerinde aynı yazılmalıdır. "Cad." ile "Caddesi" gibi küçük farklar sorun değildir, ama eski adresler veya farklı telefon numaraları Google'ın kafasını karıştırır.</p>

<h2>3. Yorum toplayın ve cevaplayın</h2>
<p>Yorumların sayısı ve puanı yerel sıralamada etkilidir; ayrıca müşterilerin karar verirken ilk baktığı yerdir.</p>
<ul>
  <li>Memnun müşterilerinizden yorum isteyin. İşletme Profilinizdeki "yorum iste" bağlantısını mesajla gönderebilirsiniz.</li>
  <li>Olumlu olumsuz her yoruma kibar ve kısa bir cevap verin. Olumsuz yorumlara verilen sakin bir cevap, sonraki müşteriler için güven işaretidir.</li>
  <li>Sahte yorum satın almayın ve indirim karşılığı yorum istemeyin. Google'ın kurallarına aykırıdır; yorumların silinmesine ve profilin kısıtlanmasına yol açabilir.</li>
</ul>

<h2>4. Web sitenizi bölgenize göre kurgulayın</h2>
<p>İşletme Profili tek başına yetmez; Google, profilinizdeki web sitesine de bakar.</p>
<ul>
  <li>İletişim sayfanızda açık adres, telefon ve harita olsun.</li>
  <li>Birden fazla ilçeye hizmet veriyorsanız hizmet verdiğiniz bölgeleri anlatan bir sayfa hazırlayın. Örneğin bizim <a href="{{url:/anadolu-yakasi-web-tasarim}}">Anadolu Yakası</a> sayfamız bu amaçla hazırlandı.</li>
  <li>Sitenizde işletme bilgilerinizi yapılandırılmış veriyle (LocalBusiness) işaretleyin; Google bilgileri daha kolay anlar.</li>
  <li>Site telefonda hızlı açılmalı; yerel aramaların çoğu telefondan yapılır.</li>
</ul>

<h2>5. Profilinizi canlı tutun</h2>
<p>Kampanyalarınızı, yeni ürünlerinizi ve duyurularınızı İşletme Profilinizde gönderi olarak paylaşın, yeni fotoğraflar ekleyin, müşterilerin sorduğu sorulara cevap verin. Güncel tutulan bir profil hem müşteriye hem Google'a işletmenin aktif olduğunu gösterir.</p>

<h2>Sonuçları nasıl takip edersiniz?</h2>
<p>İşletme Profilinizin "Performans" bölümü; profilinizin kaç kez görüntülendiğini, hangi aramalarla bulunduğunuzu, kaç kişinin aradığını, yol tarifi aldığını ve sitenize tıkladığını gösterir. Bu verileri ayda bir kontrol etmek, hangi çalışmanın işe yaradığını görmenizi sağlar.</p>

<p>Yerel SEO çalışmasını bizim yapmamızı isterseniz İşletme Profilinizi düzenler, sitenizi bölgenize göre kurgular ve sonuçları aylık raporlarız: <a href="{{url:/seo}}">SEO hizmeti</a>.</p>
HTML,
    ];

    $exists = $pdo->prepare('SELECT COUNT(*) FROM posts WHERE slug_tr = ?');
    $insert = $pdo->prepare(
        "INSERT INTO posts (slug_tr, slug_en, category, title_tr, title_en, excerpt_tr, excerpt_en, body_tr, body_en, cover_image,
                            meta_title_tr, meta_title_en, meta_desc_tr, meta_desc_en, status, published_at, updated_at)
         VALUES (?, NULL, ?, ?, '', ?, '', ?, '', '', ?, '', ?, '', 'draft', NULL, NOW())"
    );
    foreach ($posts as $p) {
        $exists->execute([$p['slug_tr']]);
        if ((int) $exists->fetchColumn() > 0) {
            continue;
        }
        $insert->execute([$p['slug_tr'], $p['category'], $p['title_tr'], $p['excerpt_tr'], $p['body_tr'], $p['meta_title_tr'], $p['meta_desc_tr']]);
    }
};

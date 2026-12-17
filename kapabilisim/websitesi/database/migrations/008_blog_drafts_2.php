<?php
/**
 * Blog taslakları (2. grup) — TASLAK olarak eklenir, admin onayı olmadan yayınlanmaz.
 * Aynı adresli yazı varsa eklenmez. Site içi linkler {{url:/yol}} biçiminde.
 */
return function (PDO $pdo): void {
    $posts = [];

    // 5) Hedef: "web sitesi yaptırmak istiyorum", "internet sitesi yaptırmak istiyorum", "web sitesi yaptırmak isteyenler"
    $posts[] = [
        'slug_tr'       => 'web-sitesi-yaptirmadan-once-sorulacak-sorular',
        'category'      => 'Web Tasarım',
        'title_tr'      => 'Web sitesi yaptırmak istiyorum: başlamadan önce sormanız gereken 10 soru',
        'meta_title_tr' => 'Web Sitesi Yaptırmak İstiyorum: Sormanız Gereken 10 Soru',
        'meta_desc_tr'  => 'Web sitesi yaptırmadan önce firmaya hangi soruları sormalısınız? Sahiplik, fiyat, süre, SEO ve destek konusunda sonradan sürpriz yaşamamak için kontrol listesi.',
        'excerpt_tr'    => 'Teklifleri karşılaştırırken yalnızca fiyata bakmak yanıltıcı olabilir. Sözleşmeden önce netleştirmeniz gereken 10 soru ve doğru cevapları.',
        'body_tr'       => <<<'HTML'
<p>Web sitesi yaptırmaya karar verdiğinizde birkaç firmadan teklif alırsınız ve çoğu zaman en kolay karşılaştırılan şey fiyat olur. Oysa aynı fiyatın arkasında çok farklı işler olabilir. Sonradan "bunu bilmiyordum" dememek için, karar vermeden önce şu 10 soruyu sorun.</p>

<h2>1. Alan adı ve site kimin adına olacak?</h2>
<p>Alan adı (ör. firmaniz.com) <strong>sizin adınıza</strong> kayıtlı olmalı. Firma adına kayıtlı bir alan adı, ileride firma değiştirmek istediğinizde ciddi sorun çıkarabilir. Aynı şekilde sitenin dosyalarının ve içeriğinin size ait olduğu, gerektiğinde size teslim edileceği yazılı olarak belirtilmeli.</p>

<h2>2. Fiyata neler dahil?</h2>
<p>Teklif sadece tasarımı mı kapsıyor, yoksa alan adı, hosting, SSL sertifikası, içerik girişi ve ilk yıl bakım da dahil mi? KDV dahil mi? İkinci yıldan itibaren ne ödeyeceğinizi de şimdiden sorun; düşük kuruluş fiyatı, yüksek yıllık ücretlerle telafi ediliyor olabilir.</p>

<h2>3. Hazır tema mı, size özel tasarım mı?</h2>
<p>Hazır temalar hızlı ve ekonomiktir; ancak aynı görünüm başka sitelerde de kullanılıyor olabilir ve temanın sınırlarına bağlı kalırsınız. Size özel tasarımda görünüm ve işleyiş işinize göre kurgulanır. İkisi de doğru seçim olabilir; önemli olan ne aldığınızı bilmek.</p>

<h2>4. Siteyi kendim güncelleyebilecek miyim?</h2>
<p>Metin, fotoğraf, hizmet, blog yazısı eklemek için her seferinde firmaya mı yazacaksınız, yoksa bir yönetim paneliniz olacak mı? Panel varsa, kullanımını size gösterecekler mi?</p>

<h2>5. Kaç revizyon hakkım var?</h2>
<p>Taslak tasarım üzerinde kaç kez değişiklik isteyebileceğiniz baştan belli olmalı. Sınırsız revizyon vaadi kulağa hoş gelse de süreci belirsizleştirir; belirli sayıda ve net bir revizyon süreci daha sağlıklıdır.</p>

<h2>6. Site ne kadar sürede hazır olur?</h2>
<p>Takvimi adım adım sorun: tanışma, taslak, geliştirme, yayın. Sürenin sizin tarafınızdan beklenen işlere (içerik, fotoğraf, logo) bağlı kısımlarını da öğrenin; gecikmelerin çoğu bu malzemelerin geç gelmesinden kaynaklanır.</p>

<h2>7. SEO'ya hazır mı olacak?</h2>
<p>Bir sitenin Google'da bulunabilmesi için baştan doğru kurulması gerekir: her sayfa için başlık ve açıklama alanları, site haritası, hızlı açılma, mobil uyum, temiz adres yapısı. Bunların teslimde hazır olup olmayacağını ve Search Console kurulumunun yapılıp yapılmayacağını sorun. Bu, "Google'da ilk sıra garantisi" ile aynı şey değildir; o garantiyi kimse veremez.</p>

<h2>8. Mobilde nasıl görünecek?</h2>
<p>Ziyaretçilerin büyük kısmı telefondan gelir. Taslağı telefonda da görmek isteyin; menü, formlar ve butonlar parmakla rahat kullanılabilmeli.</p>

<h2>9. Yayından sonra sorun çıkarsa ne olacak?</h2>
<p>Site çökerse, bir form çalışmazsa ya da bir güncelleme sorun çıkarırsa kime, nasıl ulaşacaksınız ve ne kadar sürede dönüş alacaksınız? Bakım ve destek bir pakete bağlıysa kapsamını yazılı olarak isteyin.</p>

<h2>10. Daha önce yaptığınız işleri görebilir miyim?</h2>
<p>Referans siteleri bizzat açıp telefonda ve bilgisayarda gezin. Hızlı açılıyorlar mı, güncel mi, iletişim formları çalışıyor mu? Mümkünse bir referans müşteriyle de konuşun.</p>

<h2>Kısa özet</h2>
<ul>
  <li>Alan adı ve site sizin adınıza olsun.</li>
  <li>Fiyata nelerin dahil olduğunu ve ikinci yıl maliyetini netleştirin.</li>
  <li>Revizyon sayısı, takvim ve destek koşulları yazılı olsun.</li>
  <li>SEO altyapısı ve mobil uyum teslimde hazır olsun.</li>
</ul>
<p>Bizim planlarımızda bu soruların cevapları açıkça yazılı: fiyatlar KDV dahil, alan adı sizin adınıza, ilk yıl bakım dahil. <a href="{{url:/web-tasarim}}">Web tasarım planlarını karşılaştırın</a> ya da doğrudan <a href="{{url:/iletisim}}">teklif isteyin</a>.</p>
HTML,
    ];

    // 6) Hedef: "hazır e ticaret sitesi", "eticaret paketleri", "en iyi e ticaret paketleri"
    $posts[] = [
        'slug_tr'       => 'hazir-e-ticaret-paketi-mi-ozel-e-ticaret-sitesi-mi',
        'category'      => 'E-ticaret',
        'title_tr'      => 'Hazır e-ticaret paketi mi, size özel e-ticaret sitesi mi?',
        'meta_title_tr' => 'Hazır E-ticaret Paketi mi, Özel E-ticaret Sitesi mi?',
        'meta_desc_tr'  => 'Hazır e-ticaret paketleri ile size özel kodlanan e-ticaret sitesi arasındaki farklar: maliyet, esneklik, sahiplik ve SEO. Hangisinin size uygun olduğunu nasıl anlarsınız?',
        'excerpt_tr'    => 'İki yolun da avantajları var. Maliyet, esneklik, sahiplik ve SEO açısından karşılaştırma ve hangi durumda hangisinin mantıklı olduğu.',
        'body_tr'       => <<<'HTML'
<p>Online satışa başlarken ilk kararlardan biri altyapı seçimidir: Aylık ücretle kullanılan hazır bir e-ticaret paketi mi, yoksa size özel kodlanan bir site mi? İki yolun da doğru olduğu durumlar var. Bu yazıda farkları tarafsız şekilde karşılaştırıyor ve karar verirken sormanız gereken soruları sıralıyoruz.</p>

<h2>Hazır e-ticaret paketi nedir?</h2>
<p>Hazır paketler (SaaS e-ticaret platformları), mağazanızı bir platformun altyapısı üzerinde kurduğunuz hizmetlerdir. Tema seçer, ürünlerinizi girer ve kısa sürede satışa başlarsınız. Sunucu, güncelleme ve güvenlik platformun sorumluluğundadır. Karşılığında paket ücreti ödersiniz; bazı paketlerde satış başına komisyon da olabilir.</p>

<h2>Size özel e-ticaret sitesi nedir?</h2>
<p>Mağazanın tasarımı ve yazılımı işinize göre geliştirilir ve size teslim edilir. Aylık platform kirası ödemezsiniz; hosting ve bakım için yıllık bir maliyetiniz olur. Kod ve veriler size ait olduğu için başka bir firmaya ya da sunucuya taşıyabilirsiniz.</p>

<h2>Karşılaştırma</h2>
<table>
  <tr><th></th><th>Hazır paket</th><th>Size özel site</th></tr>
  <tr><td>Başlangıç maliyeti</td><td>Düşük</td><td>Daha yüksek (bir kerelik)</td></tr>
  <tr><td>Süren maliyet</td><td>Aylık/yıllık paket ücreti, bazen satış komisyonu</td><td>Yıllık hosting ve bakım</td></tr>
  <tr><td>Kuruluş süresi</td><td>Kısa</td><td>Birkaç hafta</td></tr>
  <tr><td>Tasarım</td><td>Platform temalarıyla sınırlı</td><td>Tamamen size göre</td></tr>
  <tr><td>Özel ihtiyaçlar</td><td>Platformun sunduğu modüller kadar</td><td>İhtiyaca göre geliştirilir</td></tr>
  <tr><td>Sahiplik ve taşınabilirlik</td><td>Platforma bağlı</td><td>Kod ve veriler sizde</td></tr>
  <tr><td>SEO kontrolü</td><td>Platformun izin verdiği kadar</td><td>Tam kontrol</td></tr>
  <tr><td>Teknik sorumluluk</td><td>Platformda</td><td>Bakım yapan firmada</td></tr>
</table>

<h2>Hazır paket ne zaman daha mantıklı?</h2>
<ul>
  <li>Fikrinizi hızlıca denemek ve küçük bir bütçeyle başlamak istiyorsanız</li>
  <li>Ürün sayınız az ve standart bir mağaza yapısı yeterliyse</li>
  <li>Tasarımda ve işleyişte özel bir beklentiniz yoksa</li>
</ul>

<h2>Size özel site ne zaman daha mantıklı?</h2>
<ul>
  <li>Satışlarınız büyüdükçe aylık ücret ve komisyonların toplamı ciddi bir maliyete dönüşüyorsa</li>
  <li>Ürünlerinizin standart dışı bir yapısı varsa (ör. kişiye özel ürünler, teslim tarihi/saat seçimi, bölgeye göre fiyat)</li>
  <li>Markanıza özgü bir tasarım ve kullanıcı deneyimi istiyorsanız</li>
  <li>SEO'yu sonuna kadar kontrol etmek ve içerik yapısını serbestçe kurmak istiyorsanız</li>
  <li>Altyapınızın bir platformun fiyat ve kural değişikliklerine bağlı olmasını istemiyorsanız</li>
</ul>

<h2>Karar vermeden önce hesaplayın</h2>
<p>Sadece ilk ayın maliyetine değil, <strong>3 yıllık toplam maliyete</strong> bakın: paket ücretleri, ek modüller, tema, varsa satış komisyonu ve tahmini cironuz üzerinden hesaplanan komisyon tutarı. Aynı hesabı size özel site için kuruluş + 3 yıl bakım olarak yapın. Her iki yolda da sanal POS sağlayıcısının işlem komisyonunun geçerli olduğunu unutmayın.</p>
<p>Ayrıca şu soruların cevabını mutlaka alın: Platformdan ayrılmak isterseniz ürün, müşteri ve sipariş verilerinizi dışa aktarabilecek misiniz? Alan adınız kimin adına kayıtlı?</p>

<h2>Sonuç</h2>
<p>Hazır paket hızlı başlangıç için, size özel site ise büyüme, esneklik ve sahiplik için güçlüdür. Doğru seçim; bütçenize, ürün yapınıza ve 2–3 yıllık planınıza bağlıdır.</p>
<p>Size özel e-ticaret sitesinin neleri kapsadığını ve iki yolun yan yana karşılaştırmasını <a href="{{url:/web-tasarim/e-ticaret-sitesi}}">E-ticaret sitesi</a> sayfamızda bulabilirsiniz. Hangisinin size uygun olduğunu birlikte hesaplamak isterseniz <a href="{{url:/iletisim}}">bize yazın</a>.</p>
HTML,
    ];

    // 7) Hedef: "kurumsal web sitesinde olması gerekenler" (bilgi), destek: "kurumsal web sitesi kurma"
    $posts[] = [
        'slug_tr'       => 'kurumsal-web-sitesinde-olmasi-gerekenler',
        'category'      => 'Web Tasarım',
        'title_tr'      => 'Kurumsal web sitesinde olması gerekenler: 12 maddelik kontrol listesi',
        'meta_title_tr' => 'Kurumsal Web Sitesinde Olması Gerekenler (12 Madde)',
        'meta_desc_tr'  => 'İyi bir kurumsal web sitesinde hangi sayfalar ve özellikler olmalı? Güven veren, bulunabilen ve müşteri getiren bir site için 12 maddelik kontrol listesi.',
        'excerpt_tr'    => 'Kurumsal siteniz ilk izlenimi belirliyor. Güven veren, Google\'da bulunabilen ve ziyaretçiyi müşteriye dönüştüren bir site için olmazsa olmazlar.',
        'body_tr'       => <<<'HTML'
<p>Bir müşteri sizinle çalışmaya karar vermeden önce büyük ihtimalle web sitenize bakar. Kurumsal site, bu ilk izlenimi oluşturur: "Bu firma güvenilir mi, ne yapıyor, benim işimi yapabilir mi, nasıl ulaşırım?" Aşağıdaki 12 madde, bu sorulara cevap veren bir kurumsal sitenin temel parçalarıdır.</p>

<h2>İçerik ve sayfalar</h2>
<h3>1. Ne yaptığınızı ilk ekranda anlatan bir ana sayfa</h3>
<p>Ziyaretçi birkaç saniye içinde ne iş yaptığınızı, kime hizmet verdiğinizi ve bir sonraki adımı (teklif al, ara) anlamalı. Genel sloganlar yerine somut bir cümle daha etkilidir.</p>
<h3>2. Her hizmet için ayrı sayfa</h3>
<p>Tüm hizmetleri tek sayfada sıralamak yerine her biri için ayrı bir sayfa hazırlayın. Hem ziyaretçi aradığını daha kolay bulur hem de Google her hizmeti ayrı aramalarda gösterebilir.</p>
<h3>3. Hakkımızda</h3>
<p>Kim olduğunuzu, ne kadar süredir bu işi yaptığınızı ve nasıl çalıştığınızı anlatın. Gerçek fotoğraflar, stok görsellerden çok daha fazla güven verir.</p>
<h3>4. Referanslar ve örnek işler</h3>
<p>Çalıştığınız firmalar, tamamladığınız projeler ve (izin aldığınız) müşteri yorumları, söylediklerinizin kanıtıdır.</p>
<h3>5. Sık sorulan sorular</h3>
<p>Müşterilerin telefonda en sık sorduğu soruları sitede cevaplayın. Fiyat, süre, çalışma şekli gibi konular burada netleşirse daha hazırlıklı müşterilerle görüşürsünüz.</p>
<h3>6. Kolay ulaşılabilir iletişim bilgileri</h3>
<p>Telefon, e-posta, WhatsApp, adres ve harita. İletişim formu kısa olsun; gereksiz alanlar formu dolduran sayısını düşürür. Telefon numarası mobilde tek dokunuşla aranabilmeli.</p>

<h2>Teknik altyapı</h2>
<h3>7. Mobil uyum ve hız</h3>
<p>Sitenin telefonda hızlı açılması ve rahat kullanılması artık temel bir beklenti. Yavaş açılan sayfalar hem ziyaretçi kaybettirir hem de Google sıralamasını olumsuz etkiler.</p>
<h3>8. SSL sertifikası</h3>
<p>Adres çubuğundaki kilit simgesi. Olmadığında tarayıcılar "güvenli değil" uyarısı gösterir.</p>
<h3>9. SEO altyapısı</h3>
<p>Her sayfa için ayrı başlık ve açıklama, anlamlı adresler (ör. /hizmetler/muhasebe), site haritası ve yapılandırılmış veri. Bunlar baştan doğru kurulmazsa sonradan düzeltmek daha zahmetlidir.</p>
<h3>10. Yönetim paneli</h3>
<p>Metinleri, fotoğrafları, hizmetleri ve duyuruları teknik bilgi gerekmeden kendinizin güncelleyebilmesi. Güncel olmayan bir site, ziyaretçiye "bu firma hâlâ çalışıyor mu?" sorusunu sordurur.</p>

<h2>Güven ve yasal gereklilikler</h2>
<h3>11. KVKK ve çerez metinleri</h3>
<p>İletişim formuyla kişisel veri topluyorsanız aydınlatma metni; analiz veya reklam kodları kullanıyorsanız çerez onayı gerekir. Metinleri işinize göre bir hukukçuya kontrol ettirin.</p>
<h3>12. Ölçüm</h3>
<p>Google Search Console ve Google Analytics ile sitenizin kaç kişiye ulaştığını, hangi aramalarla bulunduğunuzu ve hangi sayfaların teklif getirdiğini takip edin. Ölçmediğiniz şeyi geliştiremezsiniz.</p>

<h2>Yabancı müşterileriniz varsa</h2>
<p>Yabancı müşterilerle çalışıyorsanız sitenin İngilizce sürümünü düşünün. Sürümler arasında doğru teknik bağlantılar (hreflang) kurulursa Google her ziyaretçiye kendi dilindeki sayfayı gösterir.</p>

<h2>Kontrol listesi</h2>
<ul>
  <li>Ana sayfa ne yaptığınızı ilk ekranda anlatıyor</li>
  <li>Her hizmetin ayrı sayfası var</li>
  <li>Hakkımızda, referanslar ve SSS hazır</li>
  <li>İletişim bilgileri her sayfadan bir tıkla ulaşılabilir</li>
  <li>Site mobilde hızlı, SSL aktif</li>
  <li>SEO altyapısı ve yönetim paneli var</li>
  <li>KVKK/çerez metinleri ve ölçüm araçları kurulu</li>
</ul>
<p>Bu maddelerin tamamı <a href="{{url:/web-tasarim/kurumsal-web-sitesi}}">Kurumsal Site</a> paketimizde baştan kurulu gelir. Mevcut sitenizde eksik olanları birlikte değerlendirmek isterseniz <a href="{{url:/iletisim}}">bize yazın</a>.</p>
HTML,
    ];

    // 8) Hedef: "en iyi seo ajansı", "en iyi seo firması", "seo ajansı nasıl seçilir"
    $posts[] = [
        'slug_tr'       => 'seo-ajansi-secerken-dikkat-edilmesi-gerekenler',
        'category'      => 'SEO',
        'title_tr'      => 'SEO ajansı seçerken dikkat edilmesi gerekenler',
        'meta_title_tr' => 'SEO Ajansı Nasıl Seçilir? Dikkat Edilmesi Gerekenler',
        'meta_desc_tr'  => 'En iyi SEO ajansı hangisi? Doğru SEO firmasını seçmek için sormanız gereken sorular, raporlama, sözleşme ve uzak durmanız gereken vaatler.',
        'excerpt_tr'    => '"En iyi SEO ajansı" herkes için aynı değil. İşinize uygun ajansı seçmek için sormanız gereken sorular ve dikkat etmeniz gereken uyarı işaretleri.',
        'body_tr'       => <<<'HTML'
<p>SEO, sonuçları aylar içinde görülen ve dışarıdan bakınca ne yapıldığı kolayca anlaşılmayan bir iştir. Bu yüzden SEO ajansı seçmek, diğer hizmetleri seçmekten daha zordur. "En iyi SEO ajansı" herkes için aynı değildir; önemli olan işinizi anlayan, şeffaf çalışan ve ilerlemeyi ölçülebilir şekilde gösteren ekibi bulmaktır.</p>

<h2>Uzak durmanız gereken vaatler</h2>
<ul>
  <li><strong>"Google'da ilk sıra garantisi":</strong> Sıralamayı Google belirler; hiçbir firma belirli bir sırayı garanti edemez.</li>
  <li><strong>"Bir haftada sonuç":</strong> Kalıcı SEO sonuçları genellikle aylar alır. Çok hızlı sonuç vaadi, kurallara aykırı yöntemlerin işareti olabilir.</li>
  <li><strong>"Binlerce backlink":</strong> Toplu ve kalitesiz bağlantılar fayda yerine zarar getirebilir.</li>
  <li><strong>"Ne yaptığımız ticari sır":</strong> Hangi işlerin yapıldığını açıklamayan bir çalışmanın değerini ölçemezsiniz.</li>
</ul>

<h2>Sormanız gereken sorular</h2>
<h3>1. İlk ay ne yapacaksınız?</h3>
<p>İyi bir ajans önce sitenizi analiz eder: teknik sorunlar, içerik eksikleri, rakipler ve hedef aramalar. Bu analizin sonucunu ve buna göre bir iş planını sizinle paylaşmalıdır.</p>
<h3>2. Hangi aramaları hedefleyeceksiniz ve neden?</h3>
<p>Hedef kelimeler sizin işinize gerçekten müşteri getirecek aramalar olmalı. Yüksek hacimli ama alakasız aramalarda görünmek, ziyaretçi sayısını artırır ama teklif getirmez.</p>
<h3>3. Raporlarda neler olacak?</h3>
<p>Aylık raporda en az şunları görmelisiniz: yapılan işler, hedef aramalardaki ilerleme, Google'dan gelen ziyaretçi sayısı ve mümkünse bu ziyaretçilerden gelen talepler (form, telefon). Raporun verisi Google Search Console ve Analytics gibi sizin de erişebildiğiniz kaynaklardan gelmeli.</p>
<h3>4. Siteme kim, ne tür değişiklikler yapacak?</h3>
<p>SEO çoğu zaman sitede teknik düzenleme gerektirir. Ajansın bu değişiklikleri kendisinin mi yapacağı, yoksa sizin yazılımcınızdan mı isteyeceği baştan netleşmeli. Sitenin altyapısını (özel kodlu, WordPress vb.) bilen bir ekip işi hızlandırır.</p>
<h3>5. Yerel SEO yapıyor musunuz?</h3>
<p>Belirli bir bölgede hizmet veriyorsanız Google İşletme Profili ve harita sonuçları sizin için en az web sitesi kadar önemlidir. Ajansın bu konuda deneyimli olup olmadığını sorun.</p>
<h3>6. Sözleşme ve çıkış koşulları neler?</h3>
<p>Asgari süre, fiyat ve iptal koşulları yazılı olsun. Çalışma bittiğinde yapılan içeriklerin ve hesapların (Search Console, Analytics, İşletme Profili) sizde kalacağından emin olun. Bu hesapların sahibi her zaman siz olmalısınız; ajansa yalnızca erişim yetkisi verin.</p>

<h2>Fiyatı nasıl değerlendirmeli?</h2>
<p>SEO fiyatları; sitenin büyüklüğüne, sektördeki rekabete ve yapılacak işin kapsamına göre değişir. Çok düşük fiyatlı paketlerde genellikle yalnızca otomatik raporlar ya da toplu bağlantı çalışması yapılır. Fiyatı karşılaştırırken "ayda kaç saat, hangi işler" sorusunu sorun.</p>

<h2>Referansları kontrol edin</h2>
<p>Ajansın çalıştığı sitelerin Google'daki durumuna kendiniz bakın. Mümkünse bir referans müşteriyle konuşup çalışma şekli ve iletişim hakkında bilgi alın.</p>

<h2>Özet</h2>
<ul>
  <li>Garanti ve çok hızlı sonuç vaatlerinden uzak durun.</li>
  <li>Analiz, iş planı ve aylık raporu baştan isteyin.</li>
  <li>Hedef kelimelerin işinize müşteri getireceğinden emin olun.</li>
  <li>Hesapların sahibi siz olun.</li>
</ul>
<p>Biz SEO çalışmasında sıralama garantisi vermiyor, yaptığımız işleri ve sonuçları her ay raporluyoruz. Aylık ve yıllık paket fiyatlarımız sitede yazılı: <a href="{{url:/seo}}">SEO hizmeti</a>.</p>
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

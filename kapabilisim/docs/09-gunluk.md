# 09 — Günlük

> En yeni kayıt en üstte. Her iş bitiminde güncellenir.

---

## 17.12.2026 — 18. tur

- Proje kılavuzu yazıldı: `KILAVUZ.md` (kullanım, admin, SEO, kelime stratejisi, blog akışı, aylık görev, dönüşüm ölçümü, entegrasyonlar, güvenlik/yedekleme, sorun giderme).
- GitHub deposu: gizli dosyaların (`config.php`, `storage/app.key`, uploads, loglar) depoda olmadığı doğrulandı. LF/CRLF uyarısı zararsız.

---

## 16.12.2026 — 17. tur (içerik planı ve otomasyon)

- **[ONAY BEKLİYOR] 4 yeni blog taslağı** (migration 008): web sitesi yaptırmadan önce 10 soru, hazır e-ticaret paketi mi özel site mi, kurumsal sitede olması gerekenler, SEO ajansı seçerken dikkat edilecekler.
- **İçerik planı:** `10-icerik-plani.md` — 12 haftalık takvim (salı, haftada 1), öncelik puanı, kelime eşleme kuralı, dönüşüm ölçümü, yazım kuralları.
- **Dönüşüm takibi:** Mesajlara giriş sayfası, formdan önceki sayfa ve dış kaynak kaydediliyor (migration 007); admin panoda "Mesaj getiren sayfalar". GA4/GTM tanımlıysa `generate_lead`, `click_phone`, `click_whatsapp`, `click_email` olayları gidiyor. KVKK/gizlilik/çerez metinleri buna göre güncellendi.
- **Aylık zamanlanmış görev:** "KAPA blog içerik planı (aylık)" — her ayın 20'si 09:37. Sonraki ayın taslaklarını migration olarak ekler, planı ve günlüğü günceller; 3 ayda bir Keyword Planner verisini yeniler.

---

## 16.12.2026 — 16. tur (ilk blog yazıları)

**[ONAY BEKLİYOR] 4 blog yazısı taslak olarak eklendi** (migration 006; admin > Blog'da "Taslak"):
| Yazı | Hedef aramalar | Bağlandığı sayfa |
|---|---|---|
| E-ticaret sitesi kurmak için gerekenler | e ticaret sitesi kurmak için gerekenler, e ticaret sitesi kurma maliyeti (100–1B) | /web-tasarim/e-ticaret-sitesi, /fiyatlar |
| SEO nedir? | arama motoru optimizasyonu, seo çalışması (100–1B) | /seo |
| WordPress kritik hata çözümü | wordpress kritik hata, web sitesi açılmıyor (10–100, düşük rekabet) | /web-sitesi-hata-duzeltme, /teknik-destek |
| Google Haritalar yerel SEO | google haritalar seo (100–1B) | /seo, /anadolu-yakasi-web-tasarim |

- Yasal bilgiler (ETBİS, 14 gün cayma, mesafeli sözleşme) genel tutuldu, avukat/mali müşavir kontrolü önerildi.
- Admin giriş yapmışken taslaklar sitede önizlenebilir (sarı bant, noindex). Yazı içi linkler `{{url:/yol}}` biçiminde.

**Sıradaki yazı adayları:** web sitesi yaptırmadan önce sorulacak sorular, hazır e-ticaret paketi mi özel site mi, kurumsal web sitesinde olması gerekenler, aylık SEO fiyatları neye göre değişir.

---

## 15.12.2026 — 15. tur (aşama 2)

**Kullanıcı geri bildirimi:** Yeni görünüm beğenildi. Koyu modda renkler, gölgeler ve link stilleri bozuluyordu.

**Yapılanlar:**
- Kendi koyu tema renkleri eklendi (tarayıcının zorla koyulaştırması devre dışı kalır).
- Kalan tüm hizmet sayfaları, Hakkımızda ve yasal sayfalar kodlandı (TR + EN karşılıkları). Metinler tasarım taslağından.
- Hizmet sayfalarının SSS'leri veritabanına eklendi (migration 005). install.php artık güncellemeleri de çalıştırıyor.
- Ana sayfa ve Fiyatlar'daki hizmet kartları yeni sayfalara bağlandı; plan kartlarına "Ayrıntılar" linki.

**[ONAY BEKLİYOR] Yasal metinler:** KVKK aydınlatma metni, gizlilik ve çerez politikası taslak. Site yayına alınmadan önce kullanıcı (tercihen bir hukukçu) kontrol etmeli. Varsayımlar: iletişim mesajları en fazla 2 yıl saklanır; mali müşavire aktarım var; başvuru e-postayla. Admin > Ayarlar'da ticari unvan ve açık adres doldurulmalı.

**Yeni EN sayfası:** /en/about (tasarımda yoktu; yabancı müşteriler için eklendi, "e-posta ile yazılı iletişim" vurgusu var).

**Ek (aynı gün):** Tarayıcı açık temaya alınsa da site koyu kalıyordu (tarayıcı her zaman "koyu" bildiriyor olabilir). Siteye ve admin'e tema düğmesi eklendi (Sistem/Açık/Koyu), admin paneline koyu tema eklendi.

**Sıradaki adım:** Kullanıcı kontrolü; ardından canlıya hazırlık (hosting, alan adı, Search Console, sitemap gönderimi) ve ilk blog yazıları.

---

## 15.12.2026 — 14. tur (aşama 1b)

**Kullanıcı geri bildirimi:** Veritabanı general_ci oluşturuldu ama tablolar unicode_ci kuruldu. Site çok beyaz/parlak, hover yok. Referanslara görsel eklenemiyor.

**Yapılanlar:**
- Migration sistemi + tüm tabloları general_ci'ye çeviren güncelleme. Mevcut kurulum sitenin ilk açılışında otomatik güncellenir.
- SSS yapısı değişti: TR ve EN sorular ayrı kayıt (`lang` sütunu). Önceden aynı satırda farklı sorular duruyordu.
- Görsel yükleme altyapısı; admin'de Referanslar, Blog, SSS, Logo ve görseller modülleri; DeepL ile çeviri butonu.
- /referanslar ve /blog sayfaları (TR + EN).
- Tasarım yumuşatıldı (koyu hero, kırık beyaz zemin, hover efektleri).
- Kullanıcının elle koyduğu `assets/img/references/turperest.png` için: veritabanında adı yazılıysa yeni klasöre kopyalanır (migration 004). Yazılı değilse admin > Referanslar'dan yüklenmeli.
- Test: eski (unicode_ci) veritabanında otomatik dönüşüm, sıfırdan kurulum, tüm sayfalar, yükleme (sahte görsel reddi dahil), blog TR/EN, SSS, logo/favicon.

**Not:** Tasarım tuvali (Claude Design) yeni renklere güncellenmedi; site kodu esas alınıyor.

**Sıradaki adım:** Aşama 2: Kişisel/Kurumsal/E-ticaret, SEO, Özel Yazılım, Hata Düzeltme, Teknik Destek, Anadolu Yakası, Hakkımızda sayfaları ve KVKK/gizlilik/çerez metinleri.

---

## 14.12.2026 — 13. tur (PHP aşama 1)

**Tasarım:** İngilizce sayfalardan "We speak English" ifadeleri kaldırıldı; yabancı müşteri iletişimi e-posta üzerinden (CTA: "Email us"). TR iletişim sayfasındaki İngilizce notu da güncellendi.

**Kod (websitesi\ — 60 dosya):** Starter kit çekirdeği + TR/EN Ana sayfa, Planlar, Fiyatlar, İletişim + admin paneli. Ayrıntı ve kurulum: `05-web-sitesi.md`.
- Test ortamında (PHP 8.3 + MariaDB) uçtan uca test edildi: kurulum, tüm sayfalar, form doğrulama, CSRF, admin girişi ve kilitleme, plan/SEO/ayar kaydetme, şifreli anahtarlar, manuel kur ile EUR/USD gösterimi, takip kodlarının çerez onayına bağlı yüklenmesi.
- DeepL ve EVDS gerçek bağlantısı test ortamından yapılamadı (ağ kısıtı). Kullanıcının bilgisayarında "test et" butonlarıyla denenecek.
- Not: EN sayfalardaki fiyatların yanındaki EUR/USD, tasarım taslağında yer tutucuydu; kodda kur modülü dolduruyor (EVDS → son kur → manuel → yoksa yalnızca TL).

**Kullanıcıdan beklenen:** Kurulum adımları (05-web-sitesi.md > Kurulum).

**Sıradaki adım:** Aşama 2 — kalan sayfalar ve admin'de SSS/referans/blog yönetimi, DeepL çeviri butonu.

---

## 14.12.2026 — 12. tur (İngilizce sayfalar)

- DeepL: Ücretsiz API planı 500.000 karakter. Kullanıcının gördüğü 1 milyon karakter, deepl.com fiyat sayfasındaki çevirmen uygulamasının Team planına (kullanıcı başı) ait görünüyor. Kullanıcı hesabındaki planı kontrol edecek. Panel sınırı DeepL'den okuyacağı için kod etkilenmez.
- Hakkımızda: "Küçük ve odaklı bir ekibiz" → "Odaklı bir ekibiz".
- İngilizce taslaklar: HeaderEN/FooterEN bileşenleri + 8 sayfa (Home, Web Design, E-commerce, SEO, Maintenance, Custom Software, Pricing, Contact). TR menü ve footer'daki "EN/English" bağlantıları İngilizce ana sayfaya gidiyor.
- İngilizce sayfalarda fiyatlar TRY + "≈ €[EUR] · $[USD]" yer tutucusu (kur modülü dolduracak).
- Paket adları EN: Personal / Business / E-commerce Website, Basic Maintenance / Full Support.

**Sıradaki adım:** PHP kodlama (starter kit iskeleti, veritabanı şeması, admin paneli).

---

## 14.12.2026 — 11. tur

- GTM ve EVDS admin paneli entegrasyonlarında standart (GTM artık "isteğe bağlı" değil).
- DeepL kullanım göstergesine not: "Kullanılan karakter sayısı bir önceki güne aittir. DeepL anlık veri yayınlamamaktadır."
- Özel yazılım revizesi: 5 madde.
- Hakkımızda: "Biz kimiz" ve "Hedefimiz" metinleri yazıldı (15+ yıl tecrübe, ekip olarak).
- Not: `websitesi\` klasöründe henüz PHP kodu yoktu; silinen `_tasarim-taslagi` yalnızca tasarım dosyalarının kopyasıydı.

---

## 14.12.2026 — 10. tur

**Alınan kararlar**
- Yeni projelerde MD dosyalarını Claude başlangıçta oluşturur → `C:\wamp64\www\claude\CLAUDE.md` (çalışma alanı kuralları) yazıldı.
- Site kodları doğrudan `websitesi\` içine yazılacak. `_tasarim-taslagi` klasörü silindi (taslak tuvalde duruyor).
- Kurumsal Site: **45.000 TL'den başlayan** (ana sayfa ve plan kartı da güncellendi).
- İngilizce çeviri: admin paneline bağlı DeepL API. Ücretsiz plan aylık 500.000 karakter.
- Admin paneline entegrasyon alanları: DeepL, GA4, Search Console, Meta Pixel, (GTM), EVDS.
- Özel yazılım: kaynak kod müşteriye verilir. Destek paketi yoksa: 1 hafta içinde 3–5 revize maddesi + 1 ay çalışma garantisi.
- Yüz yüze görüşme: ofis yok; kahvede/yemekte, talep edilirse müşterinin iş yerinde.

**Tasarım güncellemeleri:** Ana sayfa, Planlar, Kurumsal Site, Özel Yazılım, Anadolu Yakası.

**Açık sorular**

**Sıradaki adımlar**
1. İngilizce sayfalar (8 sayfa)
2. PHP kodlama: starter kit klasör yapısı, veritabanı şeması

---

## 14.12.2026 — 9. tur (klasör yapısı + tüm sayfa taslakları)

**Klasör yapısı değişti**
- Proje `C:\wamp64\www\claude\kapabilisim\` altına taşındı: `docs\` (MD, veri) ve `websitesi\` (site dosyaları). `CLAUDE.md` proje kökünde.
- Boş Proje Bilgi Formu tüm projelerde kullanılacağı için `C:\wamp64\www\claude\_sablon\` altına alındı.
- Eski boş `C:\wamp64\www\claude\docs` klasörü silme izni olmadığı için kaldı (kullanıcı silebilir).

**Kullanıcının tuvalde yaptığı değişiklikler (karar olarak işlendi)**
- Kurumsal Site fiyatı karşılaştırma tablosunda "45.000 TL'den başlayan" yapıldı. `[KARAR BEKLİYOR: Ana sayfa ve plan kartında hâlâ 60.000 TL yazıyor]`
- Dönüş süresi: Temel Bakım "birkaç saat içinde, öncelikli", Tam Destek "anlık".

**Tasarım**
- Ortak Header ve Footer bileşenleri oluşturuldu (footer 4 sütunlu).
- Planlar sayfası: "Harita ve birden fazla şube/adres desteği", "Ürünlerinizin Google Alışveriş'te görünmesi için otomatik ürün listesi".
- 13 yeni sayfa taslağı: Kişisel Site, Kurumsal Site, E-ticaret Sitesi, SEO, Özel Yazılım, Hata Düzeltme, Teknik Destek, Fiyatlar, Anadolu Yakası, Referanslar, Hakkımızda, Blog, İletişim.
- Taslak kopyası: `websitesi\_tasarim-taslagi\`

**Sayfalarda doldurulacak yerler**
- Hakkımızda: kuruluş yılı ve hikaye
- Kurumsal Site SSS: İngilizce içerikleri kim hazırlıyor?
- Özel Yazılım: teslim sonrası destek süresi/kapsamı, kaynak kodun sahipliği
- Anadolu Yakası SSS: yüz yüze görüşme nerede yapılıyor?

**Sıradaki adımlar**
1. Kullanıcı yeni sayfaları inceleyecek, açık soruları cevaplayacak.
2. İngilizce sayfalar (8 sayfa, bkz. 06-seo.md)
3. PHP kodlama: starter kit klasör yapısı, veritabanı şeması

---

## 14.12.2026 — 8. tur (tasarım taslağı)

**Yapılanlar**
- Tasarım taslağı oluşturuldu (Claude tasarım tuvali): https://claude.ai/artifact/Wxx6kuJXgq9XNKot8WYmBJ
  - Ana sayfa: hero ("İstanbul web tasarım ve SEO"), hizmetler, plan özeti, neden KAPA, süreç, referanslar, SSS, iletişim.
  - Web Tasarımı — Planlar: 3 plan kartı, "tüm planlarda dahil", karşılaştırma tablosu, Kişisel Site'nin 5 sayfası, bakım ve destek tablosu, SSS.
- Görsel dil: lacivert (#0E1B33) + mavi vurgu (#2457F5), başlıklar Manrope, metin Inter. Logo yerine geçici "K" işareti.
- Referans kartlarında ekran görüntüsü alanları boş (kullanıcı sürükleyip bırakabilir).

**Sıradaki adımlar**
1. Kullanıcı taslağı inceleyip geri bildirim verecek (tuvalde doğrudan düzenleme veya yorum).
2. Onaydan sonra: starter kit klasör yapısı, veritabanı şeması, PHP kodlama.

---

## 14.12.2026 — 7. tur

**Alınan kararlar**
- Bakım tablosu: "İçerik değişiklikleri" (Temel: müşteri panelden / Tam: ✓) ve "Tasarım değişiklikleri" (Temel: — / Tam: ekstra ücretsiz) olarak ayrıldı.
- "Hacklenme" ifadesi site metinlerinden kaldırıldı (01-marka.md'ye kural eklendi).
- Paket adı: **Tam Destek** kalıyor.
- Kişisel Site ek sayfa: sayfa başı 2.000 – 5.000 TL (plan sayfasında not olarak).
- İngilizce sayfalarda EUR/USD karşılığı gösterilecek. Kaynak TCMB EVDS (API anahtarı), yoksa önbellek, yoksa manuel kur.

**Yapılanlar**
- `01`, `02`, `05`, `06` güncellendi. `05`'e döviz kuru modülü tanımı eklendi.

**Kullanıcıdan beklenen**
- EVDS3 hesabı açılıp API anahtarı alınacak (anahtar sohbete veya MD dosyalarına yazılmayacak, admin panelinden girilecek).

**Sıradaki adımlar**
1. Tasarım taslağı (ana sayfa + web tasarım planları sayfası)
2. Starter kit klasör yapısı ve veritabanı şeması

---

## 14.12.2026 — 6. tur

**Alınan kararlar**
- Plan fiyatları onaylandı, **Kişisel Site 25.000 TL**'ye düşürüldü. Kurumsal 60.000, E-ticaret 100.000 TL'den başlayan.
- Planlar sayfasında Temel Bakım ve Tam Destek kapsamları yan yana listelenecek.
- E-ticaret: Sanal POS müşterinin seçtiği sağlayıcı. Kargo / e-fatura / pazaryeri şimdilik dahil değil.
- SEO öncelikleri: Maltepe / Anadolu Yakası güçlü; fiyatlar ve SEO hizmeti sürekli; e-ticaret görünür; İngilizce odak (gelen iş ölçütü).
- Google İşletme Profili: kullanıcı en kısa sürede açacak.
- Alan adı henüz yok, proje önce yerelde.

**Yapılanlar**
- `02`: Kişisel Site 5 sayfa içeriği, bakım paketleri karşılaştırması, e-ticaret kapsamı.
- `06`: Öncelik tablosu, İngilizce sayfa yapısı ve kelime eşleştirmesi.

**Açık sorular**
- "Tam Destek" adı sitede "Gelişmiş Bakım" olarak mı geçsin?
- Kişisel Site'de ek sayfa fiyatı?
- (İsteğe bağlı) İngilizce sayfalarda EUR/USD karşılığı?

**Sıradaki adımlar**
1. Tasarım taslağı (ana sayfa + web tasarım planları sayfası)
2. Starter kit klasör yapısı ve veritabanı şeması

---

## 14.12.2026 — 5. tur

**Alınan kararlar**
- Web tasarımı 3 plana ayrıldı: Kişisel Site, Kurumsal Site, E-ticaret Sitesi.
- İngilizce site Türkiye'deki yabancı firmaları hedefleyecek.
- Google İşletme Profili site yayına girince oluşturulacak.
- Kelime → sayfa eşleştirmesi kullanıcı tarafından onaylandı.

**Yapılanlar**
- `02`: Hizmet 1, 3 plan olarak yeniden yazıldı (içerik, fiyat önerisi, SSS).
- İngilizce kelime araştırması (Türkiye, İngilizce): 302 kelime, hacim çok düşük → İngilizce site güven sayfası olarak kurgulanacak.
- Google ilk sayfa rakip analizi: 11 kelime → `04-rakipler.md`.
- `05`: Sayfa yapısı ve URL'ler kesinleşti. `06`: Eşleştirme 3 plana göre güncellendi.

**Claude önerileri** `[KARAR BEKLİYOR]`
- Plan fiyatları: Kişisel 35.000, Kurumsal 60.000, E-ticaret 100.000 TL'den başlayan.
- Dizin/platform profilleri (Armut, Clutch, Sortlist, Semrush Agencies).

**Açık sorular**
- Plan içerikleri ve fiyatların onayı
- E-ticaret: sanal POS, kargo, e-fatura, pazaryeri entegrasyonları
- Alan adı (kapabilisim.com?) alındı mı?

**Sıradaki adımlar**
1. Tasarım taslağı (ana sayfa + plan sayfası)
2. Starter kit klasör yapısı ve veritabanı şeması

---

## 14.12.2026 — 4. tur (anahtar kelime araştırması)

**Yapılanlar**
- Google Ads hesabı (KAPA Bilişim, 779-994-7109) kullanıcı tarafından tamamlandı, Keyword Planner çalıştı.
- İki tur kelime araştırması yapıldı: 943 + 629 kelime. Ham veriler `docs/veri/` klasörüne kaydedildi.
- `06-seo.md` yazıldı: bulgular, kelime → sayfa eşleştirmesi, blog fikirleri.
- `05-web-sitesi.md` sayfa yapısına Fiyatlar, Anadolu Yakası ve (onaya bağlı) E-ticaret sayfaları eklendi.

**Açık sorular**
- E-ticaret sitesi ayrı hizmet olarak sunulacak mı? Fiyatı?
- İngilizce site hangi ülkelere hitap edecek?
- Google İşletme Profili var mı?
- Kelime → sayfa eşleştirmesinin onayı

**Sıradaki adımlar**
1. Detaylı rakip analizi (ana kelimelerde ilk sayfa)
2. Sayfa yapısının kesinleşmesi → tasarım taslağı

---

## 14.12.2026 — 3. tur

**Alınan kararlar**
- Teknik destek iki kademeli: **Temel Bakım yıllık 25.000 TL** + Tam Destek (mevcut fiyatlar).
- Web tasarım paketine **ilk yıl Temel Bakım dahil**.

**Keyword Planner denemesi**
- Chrome bağlandı. Google Ads'te iki hesap var:
  - ALBAY Bilişim (333-047-5741): **yönetici (MCC) hesabı**. Keyword Planner yönetici hesapta çalışmıyor, altında müşteri hesabı yok.
  - Google Ads hesabı (779-994-7109): **kurulumu yarım**. Açılınca kurulum (kampanya/fatura) ekranı çıkıyor. Bu adımı kullanıcının tamamlaması gerekiyor.

**Sıradaki adımlar**
1. Kullanıcı 779-994-7109 hesabının kurulumunu tamamlayacak (kampanyasız, uzman modu).
2. Bu arada: detaylı rakip analizi ve anahtar kelime listesi taslağı (hacimsiz).

---

## 14.12.2026 — 2. tur

**Yapılanlar**
- Teknik destek kapsamı ve alan adı sahipliği `02` ve `03` dosyalarına işlendi.
- Teknik destek fiyatı için piyasa araştırması yapıldı, iki kademeli paket önerildi.
- Keyword Planner denemesi: Chrome eklentisi bağlı değildi, araştırma yapılamadı.

**Alınan kararlar**
- Teknik destekte değişiklikler için ekstra ücret yok (siteyi baştan kurgulama hariç). Dönüş birkaç saat içinde. Alan adı + hosting yenileme bedeli dahil.
- Alan adı müşteri adına satın alınır.

**Claude'un teknik destek fiyat önerisi** `[KARAR BEKLİYOR]`
- **Temel Bakım** (yeni, düşük fiyatlı): Alan adı + hosting yenileme, güncellemeler, yedekleme, güvenlik takibi, arıza müdahalesi. İçerik değişikliği yok (müşteri panelden kendisi yapar).
- **Tam Destek** (mevcut fiyatlar): Temel Bakım + sınırsız değişiklik ve öncelikli dönüş.
- Web tasarım paketine ilk yıl Temel Bakım dahil edilir. İkinci yıldan itibaren yenileme olarak satılır.

**Sıradaki adımlar**
1. Kullanıcının fiyat önerisi hakkındaki kararı
2. Keyword Planner araştırması (Chrome eklentisi bağlanınca veya yerleşik tarayıcıda)

---

## 14.12.2026

**Yapılanlar**
- Teknik Destek, Hizmet 5 olarak `02-urunler-hizmetler.md` dosyasına eklendi (fiyatlar + kapsam önerisi).
- `03-hedef-kitle.md` dolduruldu: tetikleyici durumlar, müşteri çekinceleri (internet araştırması), pazar fiyat konumu.
- `04-rakipler.md` dolduruldu: rakip kategorileri. Detaylı rakip analizi anahtar kelime aşamasına bırakıldı.
- Bilgisayardaki çalışma ortamı (device_bash) artık çalışıyor.

**Alınan kararlar**
- Teknik destek: KAPA'dan site yaptıranlara aylık 8.000 / yıllık 80.000 TL. Doğrudan alanlara aylık 10.000 / yıllık 100.000 TL.
- Hedef kitlede sektör kısıtı yok. Hedefleme, müşterinin yaşadığı soruna göre yapılacak.
- Müşteri edinme kanalı: tavsiyeden internete geçiş.

**Açık sorular**
- Teknik destek kapsamı (aylık saat/talep sınırı, dönüş süresi, yenileme bedeli dahil mi?)
- Alan adı müşteri adına mı kaydediliyor?
- Tüm `[ONAY BEKLİYOR]` metinlerin onayı

**Sıradaki adımlar**
1. Anahtar kelime araştırması + detaylı rakip analizi (Google Keyword Planner gerekiyor)
2. Sayfa yapısının kesinleşmesi
3. Tasarım taslağı

---

## 13.12.2026 — 3. tur

**Yapılanlar**
- Açık 4 soru cevaplandı, `02-urunler-hizmetler.md` güncellendi.

**Alınan kararlar**
- Alan adı + hosting ilk yıl dahil. Sonraki yıllarda: teknik destek alan müşteride yenilemeyi KAPA yapar, almayan müşteri aranıp hatırlatılır.
- PHP programlama ve hata düzeltme: proje bazlı teklif.
- WordPress sitelere de SEO ve hata düzeltme hizmeti veriliyor.
- E-ticaret referansları: dört çiçekçi sitesi (yerel SEO yapıldı).

**Açık sorular**
- Teknik destek ayrı bir paket mi? Fiyatı ve kapsamı?
- Tüm `[ONAY BEKLİYOR]` metinlerin onayı

**Sıradaki adımlar**
1. Formun 3 (hedef kitle) ve 4 (rakipler) bölümleri
2. Anahtar kelime araştırması → sayfa yapısının kesinleşmesi
3. Tasarım taslağı

---

## 13.12.2026 — 2. tur

**Yapılanlar**
- Kullanıcının 8 soruya verdiği cevaplar işlendi: `01-marka.md`, `02-urunler-hizmetler.md`, `05-web-sitesi.md`, `CLAUDE.md` güncellendi.
- Hizmet 3 (PHP Programlama) ve Hizmet 4 (Hata Düzeltme ve Bakım) için açıklama, fayda, süreç ve SSS taslakları yazıldı.
- Referans tablosu dolduruldu (Crealizyum'un sektörü siteden doğrulandı).

**Alınan kararlar**
- Fiyatlar KDV dahil ve sitede görünecek. Admin panelinden düzenlenebilir olacak.
- SEO: aylık 10.000 TL / yıllık 100.000 TL.
- Web tasarımı: alan adı + hosting dahil, 5 revizyon hakkı. Ödeme havale/EFT.
- Mevcut site yok, sıfırdan yapılacak. Yerel PHP 8.3.14.

**Açık sorular**
- Alan adı/hosting dahilliğinin süresi (ilk yıl mı?)
- Hizmet 3 ve 4'ün fiyatlandırması
- WordPress sitelere SEO / hata düzeltme hizmeti veriliyor mu?
- Tüm `[ONAY BEKLİYOR]` metinlerin onayı

**Sıradaki adımlar**
1. Formun 3 (hedef kitle) ve 4 (rakipler) bölümleri
2. Anahtar kelime araştırması → sayfa yapısının kesinleşmesi
3. Tasarım taslağı

---

## 13.12.2026

**Yapılanlar**
- Proje başlatıldı: KAPA Bilişim (kendi işi).
- Proje bilgi formu (0, 1, 2. bölümler) alındı, `00-proje-bilgi-formu.md` olarak saklandı.
- `01-marka.md` ve `02-urunler-hizmetler.md` dolduruldu. Hizmet açıklamaları, SSS'ler, SEO faydaları ve farklılaştırıcı özellikler Claude tarafından yazıldı, `[ONAY BEKLİYOR]` olarak işaretlendi.
- `CLAUDE.md` oluşturuldu.

**Alınan kararlar**
- Altyapı: Core PHP + MySQL, özel admin paneli. Yerel ortam: WAMP.
- Search Console, pixel, Google Ads ve Meta reklamları sonraya bırakıldı.
- Kapsam şimdilik: web sitesi + admin paneli + SEO.

**Sıradaki adımlar**
1. Kullanıcı `[ONAY BEKLİYOR]` ve `[SORULACAK]` maddelerini cevaplayacak.
2. Formun 3 (hedef kitle), 4 (rakipler), 5 (web sitesi) ve 6 (SEO) bölümleri.
3. Anahtar kelime araştırması → sayfa yapısının kesinleşmesi.
4. Tasarım taslağı.

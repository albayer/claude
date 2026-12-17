# 10 — İçerik planı (blog)

Bu dosya blog takviminin tek kaynağıdır. Aylık otomatik görev bu dosyayı okur, sıradaki yazıları **taslak** olarak hazırlar ve tabloyu günceller. Elle değişiklik yapabilirsiniz; görev sizin değişikliklerinize uyar.

Son güncelleme: 16.12.2026

## Yayın kuralları

- **Sıklık:** Haftada 1 yazı. Gün: **salı**, saat 10:00. Düzenli tempo, ara ara toplu yayından daha iyidir.
- **Yayın sırası:** Aşağıdaki "Öncelik" puanına göre. Önce teklif getirme ihtimali yüksek olanlar.
- **Yayına almadan önce kontrol:**
  1. Kullanıcı yazıyı okudu ve onayladı ([ONAY BEKLİYOR] kalkar).
  2. Yazıdaki bilgiler (özellikle yasal/teknik) doğru ve güncel.
  3. Kapak görseli yüklendi (1600×900, paylaşımlarda da kullanılır).
  4. Yazının bağlandığı hizmet sayfası ve iletişim linki çalışıyor.
- **Nasıl planlanır:** Admin > Blog > yazı > Durum "Yayında" + "Yayın tarihi" ileri bir tarih → yazı o gün kendiliğinden yayına girer.
- **Mevsimsellik:** E-ticaret yazıları kasım indirim dönemi ve yılbaşından 6–8 hafta önce yayında olmalı.

## Öncelik puanı (her yazı için)

| Ölçüt | Puan |
|---|---|
| İş değeri: yazıyı okuyan kişinin teklif isteme ihtimali | 1–5 |
| Aylık arama hacmi (10–100 = 1, 100–1B = 3, 1B–10B = 4, 10B+ = 5) | 1–5 |
| Rekabet (Yüksek = 1, Orta = 2, Düşük/— = 3) | 1–3 |
| Hizmet sayfasını destekliyor mu (iç link fırsatı) | 0–2 |

**Öncelik = İş değeri × 2 + Hacim + Rekabet + Destek** (en yüksek önce).

## Kelime eşleme kuralı (kanibalizasyon)

- Satın alma niyetli aramalar ("fiyat", "yaptırmak", "ajansı", "firması") **hizmet sayfalarına** aittir (bkz. 06-seo.md). Blog bu aramaları ana hedef yapmaz.
- Blog, bilgi arayan aramaları hedefler: "nedir", "nasıl", "gerekenler", "hata", "seçerken", "mi … mi".
- Her arama tek bir sayfaya bağlanır. Yeni yazıdan önce bu tablo ve 06-seo.md kontrol edilir.

## Dönüşüm ölçümü

- **Admin > Pano > "Mesaj getiren sayfalar":** Her teklif mesajıyla birlikte ziyaretçinin siteye girdiği sayfa, formdan önce okuduğu son sayfa ve geldiği site (ör. google.com) kaydedilir. Blog yazısının asıl başarı ölçüsü budur.
- **GA4 olayları** (çerez onayı + GA4 kimliği varsa): `generate_lead` (form), `click_phone`, `click_whatsapp`, `click_email`. Her olayda `content_source` = formdan önceki sayfa. GA4'te bu dört olay "Önemli etkinlik" (key event) olarak işaretlenmeli.
- **Search Console:** Yazının hangi aramalarda, kaçıncı sırada göründüğü ve tıklama sayısı.
- **Aylık değerlendirme:** Her yazı için gösterim, tıklama, ortalama sıra, mesaj sayısı. 3 ayda gösterimi olmayan yazı yeniden yazılır veya birleştirilir; 2. sayfada (sıra 11–20) olan yazı güncellenir.

## Takvim

Durum: **Taslak** = sitede taslak hazır, onay bekliyor · **Planlandı** = konusu belirlendi, taslağı otomatik görev yazacak · **Yayında**

| # | Yayın | Yazı | Ana kelime (hacim · rekabet) | Niyet | Bağlandığı sayfa | Dönüşüm hedefi | Öncelik | Durum |
|---|---|---|---|---|---|---|---|---|
| 1 | 05.01.2027 | E-ticaret sitesi kurmak için gerekenler | e ticaret sitesi kurmak için gerekenler (100–1B · Orta); kurma maliyeti (100–1B · Orta) | Bilgi → ticari | /web-tasarim/e-ticaret-sitesi, /fiyatlar | E-ticaret teklif formu | 19 | Taslak [ONAY BEKLİYOR] |
| 2 | 12.01.2027 | Web sitesi yaptırmak istiyorum: sormanız gereken 10 soru | web sitesi yaptırmak istiyorum (100–1B · Orta) | Bilgi → ticari | /web-tasarim | Teklif formu | 19 | Taslak [ONAY BEKLİYOR] |
| 3 | 19.01.2027 | WordPress "kritik bir hata oluştu" çözümü | wordpress kritik hata (10–100 · —); web sitesi açılmıyor (10–100 · Düşük) | Sorun çözme | /web-sitesi-hata-duzeltme, /teknik-destek | WhatsApp / telefon | 17 | Taslak [ONAY BEKLİYOR] |
| 4 | 26.01.2027 | Kurumsal web sitesinde olması gerekenler | kurumsal web sitesinde olması gerekenler (uzun kuyruk); kurumsal web sitesi kurma (10–100 · Orta) | Bilgi | /web-tasarim/kurumsal-web-sitesi | Teklif formu | 16 | Taslak [ONAY BEKLİYOR] |
| 5 | 02.02.2027 | Google Haritalar'da görünür olmak: yerel SEO | google haritalar seo (100–1B · Orta) | Bilgi | /seo, /anadolu-yakasi-web-tasarim | SEO ön analiz talebi | 16 | Taslak [ONAY BEKLİYOR] |
| 6 | 09.02.2027 | Hazır e-ticaret paketi mi, özel site mi? | hazır e ticaret sitesi (100–1B · Orta); eticaret paketleri (1B–10B · Orta) | Karşılaştırma | /web-tasarim/e-ticaret-sitesi | E-ticaret teklif formu | 18 | Taslak [ONAY BEKLİYOR] |
| 7 | 16.02.2027 | SEO nedir? Arama motoru optimizasyonu rehberi | arama motoru optimizasyonu (100–1B · Düşük); seo çalışması (100–1B · Orta) | Bilgi | /seo | SEO ön analiz talebi | 14 | Taslak [ONAY BEKLİYOR] |
| 8 | 23.02.2027 | SEO ajansı seçerken dikkat edilmesi gerekenler | en iyi seo ajansı (100–1B · Orta); en iyi seo firması (100–1B · Düşük) | Karşılaştırma | /seo | SEO ön analiz talebi | 17 | Taslak [ONAY BEKLİYOR] |
| 9 | 02.03.2027 | Web sitesi açılmıyor: en sık 7 sebep ve çözümü | web sitesi açılmıyor, internet sitesi açılmıyor (10–100 · Düşük) | Sorun çözme | /web-sitesi-hata-duzeltme | WhatsApp / telefon | 15 | Planlandı |
| 10 | 09.03.2027 | Özel yazılım mı, hazır yazılım mı? | özel yazılım yaptırmak (10–100 · Orta); özel yazılım fiyatları (10–100 · Orta) | Karşılaştırma | /ozel-yazilim | Proje görüşmesi | 15 | Planlandı |
| 11 | 16.03.2027 | Web sitesi bakımı nedir, neden gerekli? | web sitesi güncelleme fiyatları (10–100 · Düşük); wordpress bakım | Bilgi → ticari | /teknik-destek | Bakım paketi talebi | 14 | Planlandı |
| 12 | 23.03.2027 | E-ticaret sitelerinde SEO nasıl yapılır? | e ticaret seo — nasıl yapılır (100–1B · Orta) | Bilgi | /seo, /web-tasarim/e-ticaret-sitesi | SEO ön analiz talebi | 14 | Planlandı |

## Aday havuzu (sonraki aylar için)

- Web sitesi hızlandırma: yavaş açılan sitenin 8 sebebi → /teknik-destek
- Alan adı seçerken dikkat edilecekler → /web-tasarim
- WordPress mi, özel kodlanmış site mi? (wordpress web tasarım 100–1B · Orta) → /web-tasarim
- Google İşletme Profili nasıl açılır, nasıl doğrulanır → /seo
- Kişisel web sitesi: serbest çalışanlar için rehber → /web-tasarim/kisisel-web-sitesi
- İlçe rehberleri (Kadıköy, Kartal, Pendik web tasarım: 100–1B) — **ilçe sayfası mı blog mu kararı kullanıcıya sorulacak** (06-seo: ilçeler /anadolu-yakasi-web-tasarim'da)

## Yazım kuralları (otomatik görev de uyar)

- Ton: 01-marka.md. Sıralama garantisi verilmez; "hacklenme/hacklendi" ve "We speak English" kullanılmaz.
- Fiyat yazılmaz, fiyat sayfasına link verilir (fiyatlar admin'den değişebilir).
- Yasal/vergi konuları genel anlatılır, okuyucu avukat / mali müşavire yönlendirilir; güncel bilgi web'den doğrulanır.
- Rakip firma adı kötüleyici şekilde anılmaz.
- Site içi linkler `{{url:/yol}}` biçiminde; her yazıda en az 1 hizmet sayfası + iletişim linki.
- 700–1.200 kelime, H2/H3 başlıklar, sonunda kısa özet/kontrol listesi ve tek net çağrı.
- Yazılar her zaman **taslak** eklenir; yayın kararı kullanıcınındır.

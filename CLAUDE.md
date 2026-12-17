# CLAUDE.md — Çalışma alanı (tüm projeler)

> Bu klasör (`C:\wamp64\www\claude\`) birden fazla web projesini barındırır.
> Her proje kendi klasöründedir ve kendi `CLAUDE.md` dosyası vardır. Bir projede çalışırken önce o projenin `CLAUDE.md` dosyasını oku.

## Projeler

| Klasör | Proje | Durum |
|---|---|---|
| `kapabilisim\` | KAPA Bilişim (kendi sitemiz) | Tasarım taslağı tamam, kodlama sırada |

## Yeni proje nasıl başlatılır?

Kullanıcı yeni bir proje (müşteri veya kendi işi) bildirdiğinde **MD dosyalarını Claude başlangıçta kendisi oluşturur**:

1. Proje için klasör aç: `C:\wamp64\www\claude\<proje-adi>\` (küçük harf, Türkçe karakter yok, boşluk yok).
2. Bu yapıyı kur:
   ```
   <proje-adi>\
   ├── CLAUDE.md        ← proje kuralları (kapabilisim\CLAUDE.md örnek alınır)
   ├── docs\            ← 00–09 MD dosyaları, veri\ (CSV vb.), diğer belgeler
   └── websitesi\       ← yalnızca web sitesinin kodları
   ```
3. `docs\` içinde 00–09 dosyalarını oluştur (`_sablon\Proje-Bilgi-Formu.md` bölümlerine göre). Bilinmeyen alanları `[SORULACAK]` olarak işaretle.
4. Kullanıcıdan eksik bilgileri sırayla sor (önce marka ve hizmetler, sonra hedef kitle, rakipler, site, SEO). Cevap geldikçe ilgili MD dosyasını güncelle.
5. Kullanıcı formu kendisi doldurup verirse: `docs\00-proje-bilgi-formu.md` olarak olduğu gibi sakla, bilgileri 01–09 dosyalarına dağıt.
6. Her iş sonunda `docs\09-gunluk.md` güncellenir.

## Ortak kurallar

- Şifre, API anahtarı, token **hiçbir** MD dosyasına veya koda yazılmaz. Anahtarlar sitenin admin panelinden girilir.
- Web sitesi kodu sadece `websitesi\` altına, belgeler sadece `docs\` altına.
- `[ONAY BEKLİYOR]` işaretli içerik kullanıcı onaylamadan yayınlanmaz.
- Google sıralama garantisi veren ifade kullanılmaz.

## Paylaşılan dosyalar

- `_sablon\Proje-Bilgi-Formu.md` — kullanıcının isterse dolduracağı boş form.

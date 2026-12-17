# CLAUDE.md — KAPA Bilişim Web Sitesi

> Bu dosya, bu projede çalışan Claude'un (sohbet veya Claude Code) her oturumda **ilk okuduğu** dosyadır.
> Projenin kurallarını, yapısını ve çalışma şeklini tanımlar. Kısa ve güncel tutulur.

## Proje özeti

- **Proje:** KAPA Bilişim kurumsal web sitesi (firma sahibinin kendi işi)
- **Amaç:** Web tasarımı, SEO, PHP programlama ve hata düzeltme hizmetlerini tanıtmak ve müşteri adayı toplamak (form / telefon / WhatsApp)
- **İkincil amaç:** Bu proje, ileride müşteri projelerinde tekrar kullanılacak **starter kit**'in (PHP iskelet + admin paneli + SEO modülü) ilk uygulamasıdır. Kod yazarken tekrar kullanılabilirliği gözet.
- **Diller:** Türkçe (varsayılan) + İngilizce

## Klasör yapısı

```
C:\wamp64\www\claude\
├── CLAUDE.md                ← çalışma alanı kuralları, yeni proje akışı
├── _sablon\                 ← tüm projeler için boş Proje Bilgi Formu
└── kapabilisim\             ← bu proje
    ├── CLAUDE.md             ← bu dosya (Claude Code proje kökünde okur)
    ├── docs\                ← MD dosyaları, araştırma verileri (veri\), diğer belgeler
    └── websitesi\           ← yalnızca web sitesinin kodları (PHP, CSS, JS, görseller), doğrudan bu klasöre
```

- Web sitesi kodu **sadece** `websitesi\` altına yazılır. MD, CSV ve diğer belgeler **sadece** `docs\` altına.

## Önce bunları oku

İşe başlamadan önce ilgili dosyaları oku:

| Dosya | Ne zaman |
|---|---|
| `docs/01-marka.md` | Her işte (ton, iletişim bilgileri) |
| `docs/02-urunler-hizmetler.md` | Sayfa içeriği, metin yazımı |
| `docs/03-hedef-kitle.md` | Metin dili, sayfa kurgusu |
| `docs/04-rakipler.md` | SEO ve tasarım araştırması |
| `docs/05-web-sitesi.md` | Kodlama, sayfa yapısı |
| `docs/06-seo.md` | SEO işleri |
| `docs/09-gunluk.md` | Son durum: en son ne yapıldı, sırada ne var |

`docs/00-proje-bilgi-formu.md` müşterinin doldurduğu ham formdur. Değiştirilmez, kaynak olarak saklanır.

## Teknik yapı

- **Dil:** Core PHP (framework yok), MySQL/MariaDB (PDO)
  - Yerelde PHP 8.3.14. Kod, hostinglerde yaygın olan PHP 8.1+ ile de çalışacak şekilde yazılır (8.2/8.3'e özel sözdizimi kullanılmaz).
- **Yerel ortam:** WAMP, `C:\wamp64\www\claude\kapabilisim\websitesi` → `http://localhost/claude/kapabilisim/websitesi/`
- **Hosting:** Henüz yok. Kod, standart bir paylaşımlı hostingde (cPanel, PHP 8.x, MySQL) çalışacak şekilde yazılır.
- **Ön yüz:** Sade HTML/CSS/JS. Ağır kütüphanelerden kaçın.

Sitenin iç klasör yapısı kodlama aşamasında `docs/05-web-sitesi.md` içinde kesinleşecek.

## Kodlama kuralları

- Tüm veritabanı sorguları PDO **prepared statement** ile yazılır.
- Şifreler `password_hash()` / `password_verify()` ile saklanır.
- Tüm formlarda CSRF token kullanılır. Çıktılar `htmlspecialchars()` ile kaçışlanır.
- Ayarlar (DB bilgileri vb.) git'e girmeyen bir config dosyasında tutulur. Repoya örnek dosya (`config.example.php`) konur.
- Kod ve değişken adları İngilizce, kullanıcıya görünen metinler dil dosyalarından gelir.

## SEO kuralları

- Her sayfada benzersiz `<title>` ve `meta description` bulunur ve admin panelinden düzenlenebilir.
- Temiz URL'ler kullanılır (`/hizmetler/web-tasarimi`). TR/EN için `hreflang` etiketi konur.
- `sitemap.xml` ve `robots.txt` otomatik üretilir.
- Schema.org (JSON-LD): Organization/LocalBusiness, Service, FAQPage, BreadcrumbList.
- Görseller boyutlandırılmış, `alt` metinli ve lazy-load'lu olur.

## Çalışma kuralları

- Tasarım taslağı (Claude tasarım tuvali, referans): https://claude.ai/artifact/Wxx6kuJXgq9XNKot8WYmBJ
- Her iş bitiminde `docs/09-gunluk.md` dosyasına tarih, yapılan iş ve sıradaki adım yazılır.
- Kullanıcıdan yeni bilgi gelince ilgili `docs/` dosyası güncellenir.
- **Asla** şifre, API anahtarı veya token MD dosyalarına ya da koda yazılmaz.
- `[ONAY BEKLİYOR]` işaretli bilgiler kullanıcı onaylamadan sitede yayınlanmaz.
- Google'da sıralama **garantisi** veren hiçbir ifade kullanılmaz.

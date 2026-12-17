-- KAPA Bilişim — veritabanı şeması (MySQL 5.7+ / MariaDB 10.3+)
-- install.php bu dosyayı otomatik çalıştırır.

SET NAMES utf8mb4 COLLATE utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS users (
    id             INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    email          VARCHAR(190) NOT NULL UNIQUE,
    password_hash  VARCHAR(255) NOT NULL,
    name           VARCHAR(120) NOT NULL DEFAULT '',
    created_at     DATETIME NOT NULL,
    last_login_at  DATETIME NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS login_attempts (
    id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    ip            VARCHAR(45) NOT NULL,
    attempted_at  DATETIME NOT NULL,
    INDEX idx_ip_time (ip, attempted_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Genel ayarlar ve entegrasyon anahtarları (gizli olanlar şifreli saklanır)
CREATE TABLE IF NOT EXISTS settings (
    k  VARCHAR(100) PRIMARY KEY,
    v  TEXT NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Sayfa başlık / açıklama (SEO), admin panelinden düzenlenir
CREATE TABLE IF NOT EXISTS pages_meta (
    page_key        VARCHAR(60) PRIMARY KEY,
    title_tr        VARCHAR(255) NOT NULL DEFAULT '',
    title_en        VARCHAR(255) NOT NULL DEFAULT '',
    description_tr  VARCHAR(320) NOT NULL DEFAULT '',
    description_en  VARCHAR(320) NOT NULL DEFAULT '',
    updated_at      DATETIME NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Fiyatlı paketler: web planları, bakım paketleri, SEO paketleri
CREATE TABLE IF NOT EXISTS plans (
    id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    grp           VARCHAR(30) NOT NULL,            -- web | maintenance | seo
    code          VARCHAR(50) NOT NULL UNIQUE,
    sort          INT NOT NULL DEFAULT 0,
    name_tr       VARCHAR(120) NOT NULL,
    name_en       VARCHAR(120) NOT NULL DEFAULT '',
    audience_tr   VARCHAR(255) NOT NULL DEFAULT '',
    audience_en   VARCHAR(255) NOT NULL DEFAULT '',
    price         DECIMAL(12,2) NOT NULL DEFAULT 0,  -- KDV dahil TL
    price_from    TINYINT(1) NOT NULL DEFAULT 0,     -- 1 = "'den başlayan"
    period_tr     VARCHAR(40) NOT NULL DEFAULT '',   -- "/ ay", "/ yıl"
    period_en     VARCHAR(40) NOT NULL DEFAULT '',
    price_alt     DECIMAL(12,2) NULL,                -- ör. yıllık fiyat
    price_other   DECIMAL(12,2) NULL,                -- ör. başka firmanın sitesi için fiyat
    meta_tr       VARCHAR(255) NOT NULL DEFAULT '',  -- "~12 gün · 3 revizyon"
    meta_en       VARCHAR(255) NOT NULL DEFAULT '',
    features_tr   TEXT NULL,                         -- her satır bir madde
    features_en   TEXT NULL,
    note_tr       TEXT NULL,
    note_en       TEXT NULL,
    highlight     TINYINT(1) NOT NULL DEFAULT 0,
    is_active     TINYINT(1) NOT NULL DEFAULT 1,
    updated_at    DATETIME NULL,
    INDEX idx_grp (grp, sort)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS faqs (
    id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    page_key     VARCHAR(60) NOT NULL,
    lang         CHAR(2) NOT NULL DEFAULT 'tr',
    sort         INT NOT NULL DEFAULT 0,
    question     VARCHAR(255) NOT NULL DEFAULT '',
    answer       TEXT NULL,
    is_active    TINYINT(1) NOT NULL DEFAULT 1,
    INDEX idx_page (page_key, lang, sort)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS site_references (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    sort        INT NOT NULL DEFAULT 0,
    domain      VARCHAR(190) NOT NULL,
    url         VARCHAR(255) NOT NULL,
    sector_tr   VARCHAR(190) NOT NULL DEFAULT '',
    sector_en   VARCHAR(190) NOT NULL DEFAULT '',
    work_tr     VARCHAR(190) NOT NULL DEFAULT '',
    work_en     VARCHAR(190) NOT NULL DEFAULT '',
    description_tr TEXT NULL,
    description_en TEXT NULL,
    is_ecommerce TINYINT(1) NOT NULL DEFAULT 0,
    image       VARCHAR(255) NOT NULL DEFAULT '',
    show_home   TINYINT(1) NOT NULL DEFAULT 1,
    is_active   TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- İletişim formundan gelen talepler
CREATE TABLE IF NOT EXISTS messages (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    lang        CHAR(2) NOT NULL DEFAULT 'tr',
    name        VARCHAR(120) NOT NULL,
    company     VARCHAR(160) NOT NULL DEFAULT '',
    email       VARCHAR(190) NOT NULL DEFAULT '',
    phone       VARCHAR(40) NOT NULL DEFAULT '',
    service     VARCHAR(80) NOT NULL DEFAULT '',
    body        TEXT NOT NULL,
    ip          VARCHAR(45) NOT NULL DEFAULT '',
    landing_page VARCHAR(255) NOT NULL DEFAULT '',
    source_page VARCHAR(255) NOT NULL DEFAULT '',
    referrer    VARCHAR(190) NOT NULL DEFAULT '',
    is_read     TINYINT(1) NOT NULL DEFAULT 0,
    created_at  DATETIME NOT NULL,
    INDEX idx_created (created_at),
    INDEX idx_ip (ip, created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- TCMB kurları
CREATE TABLE IF NOT EXISTS fx_rates (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    rate_date   DATE NOT NULL UNIQUE,
    usd         DECIMAL(12,4) NOT NULL,
    eur         DECIMAL(12,4) NOT NULL,
    source      VARCHAR(10) NOT NULL DEFAULT 'evds',
    fetched_at  DATETIME NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Blog yazıları
CREATE TABLE IF NOT EXISTS posts (
    id               INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    slug_tr          VARCHAR(190) NOT NULL UNIQUE,
    slug_en          VARCHAR(190) NULL UNIQUE,
    category         VARCHAR(60) NOT NULL DEFAULT '',
    title_tr         VARCHAR(255) NOT NULL,
    title_en         VARCHAR(255) NOT NULL DEFAULT '',
    excerpt_tr       TEXT NULL,
    excerpt_en       TEXT NULL,
    body_tr          MEDIUMTEXT NULL,
    body_en          MEDIUMTEXT NULL,
    cover_image      VARCHAR(255) NOT NULL DEFAULT '',
    meta_title_tr    VARCHAR(255) NOT NULL DEFAULT '',
    meta_title_en    VARCHAR(255) NOT NULL DEFAULT '',
    meta_desc_tr     VARCHAR(320) NOT NULL DEFAULT '',
    meta_desc_en     VARCHAR(320) NOT NULL DEFAULT '',
    status           VARCHAR(10) NOT NULL DEFAULT 'draft',  -- draft | published
    published_at     DATETIME NULL,
    updated_at       DATETIME NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- Uygulanan veritabanı güncellemeleri (app/core/Migrator.php)
CREATE TABLE IF NOT EXISTS schema_migrations (
    name        VARCHAR(190) PRIMARY KEY,
    applied_at  DATETIME NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

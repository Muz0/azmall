<?php

declare(strict_types=1);

require __DIR__ . '/../bootstrap.php';

if (PHP_SAPI !== 'cli') {
    echo "This script must be run from the command line.\n";
    exit(1);
}

$db = app('db');

if (!$db) {
    echo "Database connection is not configured.\n";
    exit(1);
}

$statements = [

    // ── Users ─────────────────────────────────────────────────────
    <<<SQL
CREATE TABLE IF NOT EXISTS users (
    id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username      VARCHAR(50)  NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role          ENUM('admin','editor') NOT NULL DEFAULT 'editor',
    created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
SQL,

    // ── Blog ──────────────────────────────────────────────────────

    // slug has a UNIQUE constraint — no separate slug index needed.
    // idx_posts_status : countPublished/countDrafts + paginate WHERE status = ?
    // idx_posts_pub    : ORDER BY published_at DESC when filtering published posts
    <<<SQL
CREATE TABLE IF NOT EXISTS posts (
    id                 INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title_az           VARCHAR(255) NOT NULL,
    title_ru           VARCHAR(255) NULL,
    title_en           VARCHAR(255) NULL,
    slug               VARCHAR(255) NOT NULL UNIQUE,
    summary_az         TEXT NULL,
    summary_ru         TEXT NULL,
    summary_en         TEXT NULL,
    content_az         LONGTEXT NOT NULL,
    content_ru         LONGTEXT NULL,
    content_en         LONGTEXT NULL,
    cover_image_az     VARCHAR(255) NULL,
    cover_image_ru     VARCHAR(255) NULL,
    cover_image_en     VARCHAR(255) NULL,
    graphic_content_az VARCHAR(255) NULL,
    graphic_content_ru VARCHAR(255) NULL,
    graphic_content_en VARCHAR(255) NULL,
    author_name        VARCHAR(191) NULL,
    accepts_comments   TINYINT(1) NOT NULL DEFAULT 1,
    status             ENUM('draft','published') NOT NULL DEFAULT 'draft',
    published_at       DATETIME NULL,
    created_at         TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at         TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_posts_status (status),
    INDEX idx_posts_pub    (published_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
SQL,

    <<<SQL
CREATE TABLE IF NOT EXISTS categories (
    id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name       VARCHAR(100) NOT NULL,
    slug       VARCHAR(100) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
SQL,

    // PK (post_id, category_id) covers post_id lookups.
    // idx_pc_category: FK reverse lookup + EXISTS subqueries filtering by category_id.
    <<<SQL
CREATE TABLE IF NOT EXISTS post_category (
    post_id     INT UNSIGNED NOT NULL,
    category_id INT UNSIGNED NOT NULL,
    PRIMARY KEY (post_id, category_id),
    INDEX idx_pc_category (category_id),
    CONSTRAINT fk_post_category_post     FOREIGN KEY (post_id)     REFERENCES posts(id)      ON DELETE CASCADE,
    CONSTRAINT fk_post_category_category FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
SQL,

    // idx_post_created_at  : listByPost ORDER BY + paginate filter by post_id
    // idx_comments_deleted : paginate WHERE is_deleted = ? ORDER BY created_at DESC
    <<<SQL
CREATE TABLE IF NOT EXISTS comments (
    id                INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    post_id           INT UNSIGNED NOT NULL,
    user_id           INT UNSIGNED DEFAULT NULL,
    parent_comment_id INT UNSIGNED DEFAULT NULL,
    author_name       VARCHAR(191) NOT NULL,
    message           TEXT NOT NULL,
    created_at        TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    is_deleted        TINYINT(1) NOT NULL DEFAULT 0,
    INDEX idx_post_created_at  (post_id, created_at),
    INDEX idx_comments_deleted (is_deleted, created_at),
    INDEX idx_user_id          (user_id),
    INDEX idx_parent_comment   (parent_comment_id),
    CONSTRAINT fk_comments_post   FOREIGN KEY (post_id)           REFERENCES posts(id)    ON DELETE CASCADE,
    CONSTRAINT fk_comments_user   FOREIGN KEY (user_id)           REFERENCES users(id)    ON DELETE SET NULL,
    CONSTRAINT fk_comments_parent FOREIGN KEY (parent_comment_id) REFERENCES comments(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
SQL,

    // ── Team ──────────────────────────────────────────────────────

    <<<SQL
CREATE TABLE IF NOT EXISTS team_members (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(191) NOT NULL,
    role        VARCHAR(191) NOT NULL,
    description TEXT NULL,
    photo_url   VARCHAR(255) NOT NULL,
    position    INT UNSIGNED NOT NULL DEFAULT 0,
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at  TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_team_position (position)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
SQL,

    <<<SQL
CREATE TABLE IF NOT EXISTS team_settings (
    id               TINYINT UNSIGNED NOT NULL PRIMARY KEY DEFAULT 1,
    description      TEXT NULL,
    about_title_az   VARCHAR(255) NULL,
    about_title_ru   VARCHAR(255) NULL,
    about_title_en   VARCHAR(255) NULL,
    about_content_az LONGTEXT NULL,
    about_content_ru LONGTEXT NULL,
    about_content_en LONGTEXT NULL,
    updated_at       TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
SQL,

    <<<SQL
ALTER TABLE team_settings ADD COLUMN IF NOT EXISTS about_title_az   VARCHAR(255) NULL;
SQL,
    <<<SQL
ALTER TABLE team_settings ADD COLUMN IF NOT EXISTS about_title_ru   VARCHAR(255) NULL;
SQL,
    <<<SQL
ALTER TABLE team_settings ADD COLUMN IF NOT EXISTS about_title_en   VARCHAR(255) NULL;
SQL,
    <<<SQL
ALTER TABLE team_settings ADD COLUMN IF NOT EXISTS about_content_az LONGTEXT NULL;
SQL,
    <<<SQL
ALTER TABLE team_settings ADD COLUMN IF NOT EXISTS about_content_ru LONGTEXT NULL;
SQL,
    <<<SQL
ALTER TABLE team_settings ADD COLUMN IF NOT EXISTS about_content_en LONGTEXT NULL;
SQL,

    // ── Product catalogue ─────────────────────────────────────────

    // idx_pc_parent : tree() builds hierarchy by parent_id
    // idx_pc_sort   : ORDER BY sort_order ASC, name_az ASC
    <<<SQL
CREATE TABLE IF NOT EXISTS product_categories (
    id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name_az    VARCHAR(255) NOT NULL,
    name_ru    VARCHAR(255) NULL,
    name_en    VARCHAR(255) NULL,
    slug       VARCHAR(255) NOT NULL UNIQUE,
    parent_id  INT UNSIGNED DEFAULT NULL,
    sort_order INT NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_pc_parent (parent_id),
    INDEX idx_pc_sort   (sort_order)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
SQL,

    // slug has a UNIQUE constraint — no separate slug index needed.
    // idx_products_status      : WHERE status = ? (counts, priceRange, allWithCounts subquery)
    // idx_products_status_sort : WHERE status = ? ORDER BY sort_order ASC, created_at DESC
    //                            — covers the default shop/admin listing query in full.
    // idx_products_created_at  : ORDER BY created_at DESC (latest(), sort=newest)
    <<<SQL
CREATE TABLE IF NOT EXISTS products (
    id             INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name_az        VARCHAR(255) NOT NULL,
    name_ru        VARCHAR(255) NULL,
    name_en        VARCHAR(255) NULL,
    slug           VARCHAR(255) NOT NULL UNIQUE,
    description_az TEXT NULL,
    description_ru TEXT NULL,
    description_en TEXT NULL,
    price          DECIMAL(10,2) NOT NULL DEFAULT 0,
    sale_price     DECIMAL(10,2) NULL,
    sku            VARCHAR(100) NULL,
    brand          VARCHAR(255) NULL,
    stock_status   ENUM('in_stock','out_of_stock','preorder') NOT NULL DEFAULT 'in_stock',
    status         ENUM('draft','published') NOT NULL DEFAULT 'draft',
    cover          VARCHAR(500) NULL,
    sort_order     INT NOT NULL DEFAULT 0,
    created_at     TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at     TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_products_status      (status),
    INDEX idx_products_status_sort (status, sort_order, created_at),
    INDEX idx_products_created_at  (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
SQL,

    // PK (product_id, category_id) covers product_id lookups.
    // idx_pcp_category: GROUP BY category_id in countByCategory/allWithCounts
    //                   + WHERE category_id IN (...) in related()
    //                   + FK reverse lookup.
    <<<SQL
CREATE TABLE IF NOT EXISTS product_category_pivot (
    product_id  INT UNSIGNED NOT NULL,
    category_id INT UNSIGNED NOT NULL,
    PRIMARY KEY (product_id, category_id),
    INDEX idx_pcp_category (category_id),
    CONSTRAINT fk_pcp_product  FOREIGN KEY (product_id)  REFERENCES products(id)           ON DELETE CASCADE,
    CONSTRAINT fk_pcp_category FOREIGN KEY (category_id) REFERENCES product_categories(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
SQL,

    <<<SQL
CREATE TABLE IF NOT EXISTS product_images (
    id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    product_id INT UNSIGNED NOT NULL,
    url        VARCHAR(500) NOT NULL,
    sort_order INT NOT NULL DEFAULT 0,
    INDEX idx_pi_product (product_id),
    CONSTRAINT fk_pi_product FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
SQL,

    <<<SQL
CREATE TABLE IF NOT EXISTS product_variants (
    id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    product_id   INT UNSIGNED NOT NULL,
    name_az      VARCHAR(255) NOT NULL,
    name_ru      VARCHAR(255) NULL,
    name_en      VARCHAR(255) NULL,
    sku          VARCHAR(100) NULL,
    price        DECIMAL(10,2) NULL,
    stock_status ENUM('in_stock','out_of_stock') NOT NULL DEFAULT 'in_stock',
    sort_order   INT NOT NULL DEFAULT 0,
    INDEX idx_pv_product (product_id),
    CONSTRAINT fk_pv_product FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
SQL,

    <<<SQL
CREATE TABLE IF NOT EXISTS product_attributes (
    id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    product_id INT UNSIGNED NOT NULL,
    key_az     VARCHAR(255) NOT NULL,
    key_ru     VARCHAR(255) NULL,
    key_en     VARCHAR(255) NULL,
    value_az   VARCHAR(500) NOT NULL,
    value_ru   VARCHAR(500) NULL,
    value_en   VARCHAR(500) NULL,
    sort_order INT NOT NULL DEFAULT 0,
    INDEX idx_pa_product (product_id),
    CONSTRAINT fk_pa_product FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
SQL,

    // ── Site settings ─────────────────────────────────────────────

    // site_name and video_thumbnail are included inline here; ALTER TABLE
    // stubs below keep backward-compat for existing databases.
    <<<SQL
CREATE TABLE IF NOT EXISTS site_settings (
    id                INT UNSIGNED NOT NULL PRIMARY KEY DEFAULT 1,
    site_name         VARCHAR(100) NULL,
    facebook_url      VARCHAR(255) NULL,
    instagram_url     VARCHAR(255) NULL,
    twitter_url       VARCHAR(255) NULL,
    linkedin_url      VARCHAR(255) NULL,
    tiktok_url        VARCHAR(255) NULL,
    telegram_url      VARCHAR(255) NULL,
    youtube_url       VARCHAR(255) NULL,
    whatsapp_phone    VARCHAR(20)  NULL,
    contact_phone     VARCHAR(50)  NULL,
    contact_email     VARCHAR(255) NULL,
    contact_address   TEXT NULL,
    youtube_video_id  VARCHAR(100) NULL,
    google_maps_embed TEXT NULL,
    video_thumbnail   VARCHAR(500) NULL,
    -- SEO
    meta_description  VARCHAR(160) NULL,
    meta_keywords     VARCHAR(500) NULL,
    og_default_image  VARCHAR(500) NULL,
    og_site_name      VARCHAR(100) NULL,
    -- Analytics
    ga4_measurement_id VARCHAR(50) NULL,
    gtm_container_id   VARCHAR(50) NULL,
    fb_pixel_id       VARCHAR(50) NULL,
    updated_at        TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
SQL,

    <<<SQL
ALTER TABLE site_settings ADD COLUMN IF NOT EXISTS site_name       VARCHAR(100) NULL;
SQL,
    <<<SQL
ALTER TABLE site_settings ADD COLUMN IF NOT EXISTS video_thumbnail VARCHAR(500) NULL;
SQL,
    // SEO fields
    <<<SQL
ALTER TABLE site_settings ADD COLUMN IF NOT EXISTS meta_description  VARCHAR(160) NULL;
SQL,
    <<<SQL
ALTER TABLE site_settings ADD COLUMN IF NOT EXISTS meta_keywords     VARCHAR(500) NULL;
SQL,
    <<<SQL
ALTER TABLE site_settings ADD COLUMN IF NOT EXISTS og_default_image  VARCHAR(500) NULL;
SQL,
    <<<SQL
ALTER TABLE site_settings ADD COLUMN IF NOT EXISTS og_site_name      VARCHAR(100) NULL;
SQL,
    // Analytics fields
    <<<SQL
ALTER TABLE site_settings ADD COLUMN IF NOT EXISTS ga4_measurement_id VARCHAR(50) NULL;
SQL,
    <<<SQL
ALTER TABLE site_settings ADD COLUMN IF NOT EXISTS gtm_container_id   VARCHAR(50) NULL;
SQL,
    <<<SQL
ALTER TABLE site_settings ADD COLUMN IF NOT EXISTS fb_pixel_id        VARCHAR(50) NULL;
SQL,

    // ── Banners ───────────────────────────────────────────────────

    // idx_banners_active_sort: WHERE is_active = 1 ORDER BY sort_order ASC, id ASC
    //   — covers both the frontend active() call and admin listing by sort_order.
    <<<SQL
CREATE TABLE IF NOT EXISTS banners (
    id             INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    subtitle_az    VARCHAR(255) NULL,
    subtitle_ru    VARCHAR(255) NULL,
    subtitle_en    VARCHAR(255) NULL,
    title_az       VARCHAR(255) NULL,
    title_ru       VARCHAR(255) NULL,
    title_en       VARCHAR(255) NULL,
    description_az TEXT NULL,
    description_ru TEXT NULL,
    description_en TEXT NULL,
    button_url     VARCHAR(255) NULL,
    button_text_az VARCHAR(100) NULL,
    button_text_ru VARCHAR(100) NULL,
    button_text_en VARCHAR(100) NULL,
    image_path     VARCHAR(500) NULL,
    sort_order     TINYINT UNSIGNED NOT NULL DEFAULT 0,
    is_active      TINYINT(1) NOT NULL DEFAULT 1,
    created_at     TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at     TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_banners_active_sort (is_active, sort_order)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
SQL,

    // ── Orders ────────────────────────────────────────────────────

    // idx_orders_status_created: WHERE status = ? ORDER BY created_at DESC
    // idx_orders_created_at    : ORDER BY created_at DESC without status filter
    <<<SQL
CREATE TABLE IF NOT EXISTS orders (
    id               INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    customer_name    VARCHAR(255) NOT NULL,
    customer_phone   VARCHAR(50)  NOT NULL,
    customer_address TEXT NULL,
    customer_note    TEXT NULL,
    items            JSON NOT NULL,
    total            DECIMAL(10,2) NOT NULL DEFAULT 0,
    status           ENUM('new','confirmed','completed','cancelled') NOT NULL DEFAULT 'new',
    source           ENUM('cart','inquiry') NOT NULL DEFAULT 'cart',
    created_at       TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at       TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_orders_status_created (status, created_at),
    INDEX idx_orders_created_at     (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
SQL,

    // ── Index migrations for existing databases ────────────────────
    // All use IF NOT EXISTS / IF EXISTS — safe to re-run on any database state.
    // Requires MariaDB (XAMPP default) or MySQL 8.0.29+.

    // posts: drop redundant slug index (UNIQUE already creates one),
    //        add status and published_at indexes.
    <<<SQL
ALTER TABLE posts
    DROP  INDEX IF EXISTS idx_posts_slug,
    ADD   INDEX IF NOT EXISTS idx_posts_status (status),
    ADD   INDEX IF NOT EXISTS idx_posts_pub    (published_at);
SQL,

    // post_category: add reverse category_id index.
    <<<SQL
ALTER TABLE post_category
    ADD INDEX IF NOT EXISTS idx_pc_category (category_id);
SQL,

    // comments: add composite for admin paginate without post_id filter.
    <<<SQL
ALTER TABLE comments
    ADD INDEX IF NOT EXISTS idx_comments_deleted (is_deleted, created_at);
SQL,

    // products: drop redundant slug index and narrow sort index,
    //           replace with composite covering the full default ORDER BY.
    <<<SQL
ALTER TABLE products
    DROP INDEX IF EXISTS idx_products_slug,
    DROP INDEX IF EXISTS idx_products_sort,
    ADD  INDEX IF NOT EXISTS idx_products_status_sort (status, sort_order, created_at),
    ADD  INDEX IF NOT EXISTS idx_products_created_at  (created_at);
SQL,

    // product_category_pivot: add category_id for GROUP BY and related() IN clause.
    <<<SQL
ALTER TABLE product_category_pivot
    ADD INDEX IF NOT EXISTS idx_pcp_category (category_id);
SQL,

    // banners: replace narrow sort_order index with composite (is_active, sort_order).
    <<<SQL
ALTER TABLE banners
    DROP INDEX IF EXISTS idx_banners_sort,
    ADD  INDEX IF NOT EXISTS idx_banners_active_sort (is_active, sort_order);
SQL,

    // orders: replace simple status index with composite + standalone created_at.
    <<<SQL
ALTER TABLE orders
    DROP INDEX IF EXISTS idx_orders_status,
    ADD  INDEX IF NOT EXISTS idx_orders_status_created (status, created_at),
    ADD  INDEX IF NOT EXISTS idx_orders_created_at     (created_at);
SQL,

    // team_members: add multilingual name/role columns.
    // The legacy name/role columns remain NOT NULL as source-of-truth for old rows.
    // Backfill copies name → name_az and role → role_az for all pre-existing rows.
    <<<SQL
ALTER TABLE team_members
    ADD COLUMN IF NOT EXISTS name_az VARCHAR(191) NULL,
    ADD COLUMN IF NOT EXISTS name_ru VARCHAR(191) NULL,
    ADD COLUMN IF NOT EXISTS name_en VARCHAR(191) NULL,
    ADD COLUMN IF NOT EXISTS role_az VARCHAR(191) NULL,
    ADD COLUMN IF NOT EXISTS role_ru VARCHAR(191) NULL,
    ADD COLUMN IF NOT EXISTS role_en VARCHAR(191) NULL;
SQL,
    <<<SQL
UPDATE team_members SET name_az = name WHERE name_az IS NULL;
SQL,
    <<<SQL
UPDATE team_members SET role_az = role WHERE role_az IS NULL;
SQL,

    // products: add tags column for search keywords (comma-separated).
    <<<SQL
ALTER TABLE products
    ADD COLUMN IF NOT EXISTS tags VARCHAR(500) NULL AFTER brand;
SQL,

];


try {
    foreach ($statements as $sql) {
        $db->exec($sql);
    }
    echo "Database tables are ready.\n";
} catch (Throwable $exception) {
    echo "Migration failed: " . $exception->getMessage() . "\n";
    exit(1);
}

-- =====================================================
-- CaptSri Maritime Advisory Website - Database Schema
-- Primary: #6DB1BF | Secondary: #301A4B
-- =====================================================

CREATE DATABASE IF NOT EXISTS `captsri_db`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `captsri_db`;

-- -------------------------------------------------------
-- TABLE: admin_users
-- Stores admin login credentials + 2FA secret
-- -------------------------------------------------------
CREATE TABLE IF NOT EXISTS `admin_users` (
  `id`                  INT UNSIGNED      NOT NULL AUTO_INCREMENT,
  `username`            VARCHAR(80)       NOT NULL UNIQUE,
  `email`               VARCHAR(180)      NOT NULL UNIQUE,
  `password_hash`       VARCHAR(255)      NOT NULL,
  `full_name`           VARCHAR(150)      NOT NULL,
  `role`                ENUM('super_admin','editor') NOT NULL DEFAULT 'editor',
  `totp_secret`         VARCHAR(100)      NULL COMMENT 'Base32 TOTP secret for Google/Microsoft Authenticator',
  `totp_enabled`        TINYINT(1)        NOT NULL DEFAULT 0,
  `totp_verified`       TINYINT(1)        NOT NULL DEFAULT 0 COMMENT 'Has user confirmed TOTP setup',
  `backup_codes`        TEXT              NULL COMMENT 'JSON array of hashed backup codes',
  `failed_login_count`  TINYINT UNSIGNED  NOT NULL DEFAULT 0,
  `locked_until`        DATETIME          NULL,
  `last_login`          DATETIME          NULL,
  `last_login_ip`       VARCHAR(45)       NULL,
  `remember_token`      VARCHAR(100)      NULL,
  `is_active`           TINYINT(1)        NOT NULL DEFAULT 1,
  `created_at`          TIMESTAMP         NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`          TIMESTAMP         NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_email` (`email`),
  KEY `idx_username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------------
-- TABLE: admin_sessions
-- -------------------------------------------------------
CREATE TABLE IF NOT EXISTS `admin_sessions` (
  `id`           VARCHAR(128)      NOT NULL,
  `user_id`      INT UNSIGNED      NOT NULL,
  `ip_address`   VARCHAR(45)       NULL,
  `user_agent`   VARCHAR(500)      NULL,
  `payload`      TEXT              NOT NULL,
  `2fa_verified` TINYINT(1)        NOT NULL DEFAULT 0,
  `last_activity` INT UNSIGNED     NOT NULL,
  `created_at`   TIMESTAMP         NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_user_id` (`user_id`),
  KEY `idx_last_activity` (`last_activity`),
  CONSTRAINT `fk_session_user` FOREIGN KEY (`user_id`) REFERENCES `admin_users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------------
-- TABLE: blog_categories
-- -------------------------------------------------------
CREATE TABLE IF NOT EXISTS `blog_categories` (
  `id`          INT UNSIGNED  NOT NULL AUTO_INCREMENT,
  `name`        VARCHAR(120)  NOT NULL,
  `slug`        VARCHAR(130)  NOT NULL UNIQUE,
  `description` TEXT          NULL,
  `color`       VARCHAR(7)    NOT NULL DEFAULT '#6DB1BF',
  `sort_order`  SMALLINT      NOT NULL DEFAULT 0,
  `created_at`  TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------------
-- TABLE: blog_tags
-- -------------------------------------------------------
CREATE TABLE IF NOT EXISTS `blog_tags` (
  `id`         INT UNSIGNED  NOT NULL AUTO_INCREMENT,
  `name`       VARCHAR(80)   NOT NULL,
  `slug`       VARCHAR(90)   NOT NULL UNIQUE,
  `created_at` TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------------
-- TABLE: blog_posts
-- -------------------------------------------------------
CREATE TABLE IF NOT EXISTS `blog_posts` (
  `id`              INT UNSIGNED      NOT NULL AUTO_INCREMENT,
  `author_id`       INT UNSIGNED      NOT NULL,
  `category_id`     INT UNSIGNED      NULL,
  `title`           VARCHAR(300)      NOT NULL,
  `slug`            VARCHAR(320)      NOT NULL UNIQUE,
  `excerpt`         TEXT              NULL,
  `content`         LONGTEXT          NOT NULL,
  `featured_image`  VARCHAR(500)      NULL,
  `meta_title`      VARCHAR(200)      NULL,
  `meta_description` VARCHAR(320)     NULL,
  `meta_keywords`   VARCHAR(300)      NULL,
  `status`          ENUM('draft','published','archived') NOT NULL DEFAULT 'draft',
  `is_featured`     TINYINT(1)        NOT NULL DEFAULT 0,
  `allow_comments`  TINYINT(1)        NOT NULL DEFAULT 1,
  `view_count`      INT UNSIGNED      NOT NULL DEFAULT 0,
  `read_time`       TINYINT UNSIGNED  NOT NULL DEFAULT 1 COMMENT 'Estimated minutes to read',
  `published_at`    DATETIME          NULL,
  `created_at`      TIMESTAMP         NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`      TIMESTAMP         NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_slug` (`slug`),
  KEY `idx_status_published` (`status`, `published_at`),
  KEY `idx_author` (`author_id`),
  KEY `idx_category` (`category_id`),
  KEY `idx_featured` (`is_featured`),
  FULLTEXT KEY `ft_search` (`title`, `excerpt`, `content`),
  CONSTRAINT `fk_post_author`   FOREIGN KEY (`author_id`)   REFERENCES `admin_users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_post_category` FOREIGN KEY (`category_id`) REFERENCES `blog_categories` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------------
-- TABLE: blog_post_tags (pivot)
-- -------------------------------------------------------
CREATE TABLE IF NOT EXISTS `blog_post_tags` (
  `post_id` INT UNSIGNED NOT NULL,
  `tag_id`  INT UNSIGNED NOT NULL,
  PRIMARY KEY (`post_id`, `tag_id`),
  CONSTRAINT `fk_pt_post` FOREIGN KEY (`post_id`) REFERENCES `blog_posts` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_pt_tag`  FOREIGN KEY (`tag_id`)  REFERENCES `blog_tags`  (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------------
-- TABLE: blog_comments
-- -------------------------------------------------------
CREATE TABLE IF NOT EXISTS `blog_comments` (
  `id`         INT UNSIGNED  NOT NULL AUTO_INCREMENT,
  `post_id`    INT UNSIGNED  NOT NULL,
  `parent_id`  INT UNSIGNED  NULL,
  `name`       VARCHAR(120)  NOT NULL,
  `email`      VARCHAR(180)  NOT NULL,
  `website`    VARCHAR(300)  NULL,
  `comment`    TEXT          NOT NULL,
  `status`     ENUM('pending','approved','spam') NOT NULL DEFAULT 'pending',
  `ip_address` VARCHAR(45)   NULL,
  `created_at` TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_post_status` (`post_id`, `status`),
  CONSTRAINT `fk_comment_post`   FOREIGN KEY (`post_id`)   REFERENCES `blog_posts`     (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_comment_parent` FOREIGN KEY (`parent_id`) REFERENCES `blog_comments`  (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------------
-- TABLE: contact_inquiries
-- -------------------------------------------------------
CREATE TABLE IF NOT EXISTS `contact_inquiries` (
  `id`           INT UNSIGNED  NOT NULL AUTO_INCREMENT,
  `name`         VARCHAR(150)  NOT NULL,
  `email`        VARCHAR(180)  NOT NULL,
  `phone`        VARCHAR(30)   NULL,
  `company`      VARCHAR(200)  NULL,
  `service_type` VARCHAR(100)  NULL,
  `subject`      VARCHAR(300)  NOT NULL,
  `message`      TEXT          NOT NULL,
  `status`       ENUM('new','read','replied','closed') NOT NULL DEFAULT 'new',
  `ip_address`   VARCHAR(45)   NULL,
  `created_at`   TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`   TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_status` (`status`),
  KEY `idx_created` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------------
-- TABLE: newsletter_subscribers
-- -------------------------------------------------------
CREATE TABLE IF NOT EXISTS `newsletter_subscribers` (
  `id`              INT UNSIGNED  NOT NULL AUTO_INCREMENT,
  `email`           VARCHAR(180)  NOT NULL UNIQUE,
  `name`            VARCHAR(150)  NULL,
  `is_active`       TINYINT(1)    NOT NULL DEFAULT 1,
  `confirm_token`   VARCHAR(100)  NULL,
  `confirmed_at`    DATETIME      NULL,
  `unsubscribed_at` DATETIME      NULL,
  `created_at`      TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------------
-- TABLE: audit_log
-- -------------------------------------------------------
CREATE TABLE IF NOT EXISTS `audit_log` (
  `id`         BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id`    INT UNSIGNED    NULL,
  `action`     VARCHAR(100)    NOT NULL,
  `table_name` VARCHAR(80)     NULL,
  `record_id`  INT UNSIGNED    NULL,
  `old_values` JSON            NULL,
  `new_values` JSON            NULL,
  `ip_address` VARCHAR(45)     NULL,
  `user_agent` VARCHAR(500)    NULL,
  `created_at` TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_user` (`user_id`),
  KEY `idx_action` (`action`),
  KEY `idx_created` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- SEED DATA
-- =====================================================

-- Default Super Admin (password: Admin@CaptSri2024 — CHANGE IMMEDIATELY)
-- Password hash generated with password_hash('Admin@CaptSri2024', PASSWORD_BCRYPT, ['cost' => 12])
INSERT INTO `admin_users` (`username`, `email`, `password_hash`, `full_name`, `role`, `is_active`)
VALUES (
  'admin',
  'admin@captsri.com',
  '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
  'Capt. A.K. Srivastava',
  'super_admin',
  1
);

-- Blog Categories
INSERT INTO `blog_categories` (`name`, `slug`, `description`, `color`, `sort_order`) VALUES
('Maritime Arbitration',    'maritime-arbitration',    'Articles on arbitration in shipping & maritime law',      '#301A4B', 1),
('Marine Claims',           'marine-claims',           'Marine claims guidance, cargo damage, P&I, H&M',         '#6DB1BF', 2),
('Shipping Advisory',       'shipping-advisory',       'Expert shipping advisory insights and best practices',    '#301A4B', 3),
('Mediation & ADR',         'mediation-adr',           'Mediation, Alternative Dispute Resolution in shipping',  '#6DB1BF', 4),
('Industry Insights',       'industry-insights',       'Global maritime industry news and expert commentary',     '#301A4B', 5);

-- Blog Tags
INSERT INTO `blog_tags` (`name`, `slug`) VALUES
('Arbitration',      'arbitration'),
('LMAA',             'lmaa'),
('DIAC',             'diac'),
('Charter Party',    'charter-party'),
('Cargo Claims',     'cargo-claims'),
('Demurrage',        'demurrage'),
('Marine Insurance', 'marine-insurance'),
('P&I Club',         'pi-club'),
('Mediation',        'mediation'),
('Shipping Law',     'shipping-law'),
('UAE Maritime',     'uae-maritime'),
('Singapore',        'singapore');

-- =====================================================
-- END OF SCHEMA
-- =====================================================

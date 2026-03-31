-- ============================================================
-- Dark Shop — Full Database Schema
-- ============================================================

CREATE DATABASE IF NOT EXISTS `dark_shop`
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE `dark_shop`;

-- ── Users ─────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `users` (
  `id`               INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `name`             VARCHAR(100) NOT NULL,
  `email`            VARCHAR(150) NOT NULL UNIQUE,
  `password`         VARCHAR(255) NOT NULL,
  `role`             ENUM('user','admin') DEFAULT 'user',
  `email_verified`   TINYINT(1) DEFAULT 0,
  `wallet_balance`   DECIMAL(12,2) DEFAULT 0.00,
  `referral_code`    VARCHAR(20) UNIQUE,
  `referred_by`      INT UNSIGNED DEFAULT NULL,
  `status`           ENUM('active','banned') DEFAULT 'active',
  `avatar`           VARCHAR(255) DEFAULT NULL,
  `created_at`       DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`referred_by`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ── Email Verifications ───────────────────────────────────────
CREATE TABLE IF NOT EXISTS `email_verifications` (
  `id`         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `user_id`    INT UNSIGNED NOT NULL,
  `token`      VARCHAR(128) NOT NULL UNIQUE,
  `expires_at` DATETIME NOT NULL,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ── Password Resets ───────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `password_resets` (
  `id`         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `email`      VARCHAR(150) NOT NULL,
  `token`      VARCHAR(128) NOT NULL UNIQUE,
  `expires_at` DATETIME NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ── Categories ────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `categories` (
  `id`         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `name`       VARCHAR(100) NOT NULL,
  `slug`       VARCHAR(120) NOT NULL UNIQUE,
  `icon`       VARCHAR(50) DEFAULT '📦',
  `parent_id`  INT UNSIGNED DEFAULT NULL,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`parent_id`) REFERENCES `categories`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ── Tags ────────────────────────────────────────────────────--
CREATE TABLE IF NOT EXISTS `tags` (
  `id`   INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(60) NOT NULL UNIQUE,
  `slug` VARCHAR(80) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ── Products ──────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `products` (
  `id`             INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `title`          VARCHAR(200) NOT NULL,
  `slug`           VARCHAR(220) NOT NULL UNIQUE,
  `description`    TEXT,
  `category_id`    INT UNSIGNED DEFAULT NULL,
  `price`          DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `sale_price`     DECIMAL(10,2) DEFAULT NULL,
  `type`           ENUM('file','license','subscription') DEFAULT 'file',
  `file_path`      VARCHAR(255) DEFAULT NULL,
  `preview_image`  VARCHAR(255) DEFAULT NULL,
  `preview_video`  VARCHAR(255) DEFAULT NULL,
  `download_limit` INT UNSIGNED DEFAULT NULL COMMENT 'NULL = unlimited',
  `expiry_days`    INT UNSIGNED DEFAULT NULL COMMENT 'NULL = never expires',
  `status`         ENUM('active','draft','inactive') DEFAULT 'active',
  `created_at`     DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`category_id`) REFERENCES `categories`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ── Product Tags (pivot) ─────────────────────────────────────
CREATE TABLE IF NOT EXISTS `product_tags` (
  `product_id` INT UNSIGNED NOT NULL,
  `tag_id`     INT UNSIGNED NOT NULL,
  PRIMARY KEY (`product_id`, `tag_id`),
  FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`tag_id`)     REFERENCES `tags`(`id`)     ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ── Product Reviews ───────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `product_reviews` (
  `id`         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `product_id` INT UNSIGNED NOT NULL,
  `user_id`    INT UNSIGNED NOT NULL,
  `rating`     TINYINT(1) NOT NULL CHECK (`rating` BETWEEN 1 AND 5),
  `review`     TEXT,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`user_id`)    REFERENCES `users`(`id`)    ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ── Orders ────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `orders` (
  `id`               INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `user_id`          INT UNSIGNED NOT NULL,
  `total`            DECIMAL(12,2) NOT NULL,
  `discount`         DECIMAL(10,2) DEFAULT 0.00,
  `coupon_code`      VARCHAR(50)   DEFAULT NULL,
  `status`           ENUM('pending','pending_verification','completed','refunded','cancelled') DEFAULT 'pending',
  `payment_method`   VARCHAR(30)   DEFAULT 'crypto',
  `crypto_coin`      VARCHAR(10)   DEFAULT NULL,
  `payment_address`  VARCHAR(200)  DEFAULT NULL,
  `txid`             VARCHAR(200)  DEFAULT NULL,
  `paid_at`          DATETIME      DEFAULT NULL,
  `created_at`       DATETIME      DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ── Order Items ───────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `order_items` (
  `id`          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `order_id`    INT UNSIGNED NOT NULL,
  `product_id`  INT UNSIGNED NOT NULL,
  `price`       DECIMAL(10,2) NOT NULL,
  `license_key` VARCHAR(100)  DEFAULT NULL,
  FOREIGN KEY (`order_id`)   REFERENCES `orders`(`id`)   ON DELETE CASCADE,
  FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ── Downloads ─────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `downloads` (
  `id`                 INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `order_item_id`      INT UNSIGNED NOT NULL,
  `user_id`            INT UNSIGNED NOT NULL,
  `download_count`     INT UNSIGNED DEFAULT 0,
  `last_downloaded_at` DATETIME DEFAULT NULL,
  `expires_at`         DATETIME DEFAULT NULL,
  FOREIGN KEY (`order_item_id`) REFERENCES `order_items`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`user_id`)       REFERENCES `users`(`id`)       ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ── Transactions ──────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `transactions` (
  `id`         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `user_id`    INT UNSIGNED NOT NULL,
  `order_id`   INT UNSIGNED DEFAULT NULL,
  `amount`     DECIMAL(12,2) NOT NULL,
  `type`       ENUM('purchase','refund','referral','adjustment') NOT NULL,
  `note`       VARCHAR(255) DEFAULT NULL,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`)  REFERENCES `users`(`id`)  ON DELETE CASCADE,
  FOREIGN KEY (`order_id`) REFERENCES `orders`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ── Coupons ───────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `coupons` (
  `id`         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `code`       VARCHAR(50)  NOT NULL UNIQUE,
  `type`       ENUM('percent','fixed') DEFAULT 'percent',
  `value`      DECIMAL(10,2) NOT NULL,
  `min_order`  DECIMAL(10,2) DEFAULT 0.00,
  `max_uses`   INT UNSIGNED DEFAULT 0 COMMENT '0 = unlimited',
  `used_count` INT UNSIGNED DEFAULT 0,
  `expires_at` DATETIME DEFAULT NULL,
  `status`     ENUM('active','inactive') DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ── Crypto Payment Settings ───────────────────────────────────
CREATE TABLE IF NOT EXISTS `crypto_settings` (
  `id`             INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `coin`           VARCHAR(10)  NOT NULL UNIQUE,
  `name`           VARCHAR(50)  NOT NULL,
  `wallet_address` VARCHAR(200) DEFAULT '',
  `api_key`        VARCHAR(255) DEFAULT NULL,
  `enabled`        TINYINT(1)   DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ── Notifications ─────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `notifications` (
  `id`         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `user_id`    INT UNSIGNED NOT NULL,
  `title`      VARCHAR(150) NOT NULL,
  `message`    TEXT NOT NULL,
  `is_read`    TINYINT(1) DEFAULT 0,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ── Site Settings ─────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `site_settings` (
  `key`   VARCHAR(80) NOT NULL PRIMARY KEY,
  `value` TEXT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ── Affiliates ────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `affiliates` (
  `id`               INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `user_id`          INT UNSIGNED NOT NULL,
  `referred_user_id` INT UNSIGNED NOT NULL,
  `commission`       DECIMAL(10,2) DEFAULT 0.00,
  `status`           ENUM('pending','paid') DEFAULT 'pending',
  `created_at`       DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`)          REFERENCES `users`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`referred_user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ── Seed Data ─────────────────────────────────────────────────
INSERT IGNORE INTO `crypto_settings` (`coin`, `name`, `enabled`) VALUES
  ('BTC',  'Bitcoin',  0),
  ('ETH',  'Ethereum', 0),
  ('USDT', 'Tether',   0),
  ('LTC',  'Litecoin', 0),
  ('XMR',  'Monero',   0);

INSERT IGNORE INTO `site_settings` (`key`, `value`) VALUES
  ('site_name',       'Dark Shop'),
  ('site_tagline',    'Your Digital Marketplace'),
  ('site_email',      'admin@darkshop.com'),
  ('maintenance_mode','0'),
  ('referral_percent','5');

INSERT IGNORE INTO `categories` (`name`, `slug`, `icon`) VALUES
  ('Software',    'software',     '💻'),
  ('E-Books',     'ebooks',       '📚'),
  ('Courses',     'courses',      '🎓'),
  ('Gaming',      'gaming',       '🎮'),
  ('Templates',   'templates',    '🎨'),
  ('Security',    'security',     '🔐');

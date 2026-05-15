-- DriveHub — full schema (MySQL 8+). Import: mysql -u root -p drivehub < database/schema.sql

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS post_views;
DROP TABLE IF EXISTS comment_votes;
DROP TABLE IF EXISTS comments;
DROP TABLE IF EXISTS post_votes;
DROP TABLE IF EXISTS reports;
DROP TABLE IF EXISTS notifications;
DROP TABLE IF EXISTS advertisements;
DROP TABLE IF EXISTS site_settings;
DROP TABLE IF EXISTS posts;
DROP TABLE IF EXISTS categories;
DROP TABLE IF EXISTS users;

SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE users (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  email VARCHAR(190) NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  nickname VARCHAR(64) NOT NULL,
  reputation INT NOT NULL DEFAULT 0,
  avatar_path VARCHAR(255) NULL,
  is_admin TINYINT(1) NOT NULL DEFAULT 0,
  banned_until DATETIME NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY uq_users_email (email),
  UNIQUE KEY uq_users_nickname (nickname),
  KEY ix_users_reputation (reputation DESC)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE categories (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  slug VARCHAR(100) NOT NULL,
  name VARCHAR(160) NOT NULL,
  description VARCHAR(500) NULL,
  sort_order INT NOT NULL DEFAULT 0,
  post_count INT UNSIGNED NOT NULL DEFAULT 0,
  UNIQUE KEY uq_categories_slug (slug),
  KEY ix_categories_sort (sort_order)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE posts (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id INT UNSIGNED NOT NULL,
  category_id INT UNSIGNED NOT NULL,
  title VARCHAR(255) NOT NULL,
  slug VARCHAR(180) NOT NULL,
  content MEDIUMTEXT NOT NULL,
  image_path VARCHAR(255) NULL,
  vehicle_brand VARCHAR(80) NULL,
  is_anonymous TINYINT(1) NOT NULL DEFAULT 0,
  view_count INT UNSIGNED NOT NULL DEFAULT 0,
  comment_count INT UNSIGNED NOT NULL DEFAULT 0,
  like_count INT UNSIGNED NOT NULL DEFAULT 0,
  dislike_count INT UNSIGNED NOT NULL DEFAULT 0,
  hot_score DECIMAL(14,6) NOT NULL DEFAULT 0,
  last_activity_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  status ENUM('published','hidden','deleted') NOT NULL DEFAULT 'published',
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  KEY ix_posts_category_created (category_id, created_at DESC),
  KEY ix_posts_hot (hot_score DESC),
  KEY ix_posts_activity (last_activity_at DESC),
  KEY ix_posts_status_created (status, created_at DESC),
  KEY ix_posts_brand (vehicle_brand),
  FULLTEXT KEY ft_posts_title_content (title, content),
  CONSTRAINT fk_posts_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  CONSTRAINT fk_posts_category FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE post_votes (
  user_id INT UNSIGNED NOT NULL,
  post_id INT UNSIGNED NOT NULL,
  vote TINYINT NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (user_id, post_id),
  KEY ix_post_votes_post_time (post_id, created_at),
  CONSTRAINT fk_post_votes_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  CONSTRAINT fk_post_votes_post FOREIGN KEY (post_id) REFERENCES posts(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE comments (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  post_id INT UNSIGNED NOT NULL,
  user_id INT UNSIGNED NOT NULL,
  parent_id INT UNSIGNED NULL,
  content TEXT NOT NULL,
  is_anonymous TINYINT(1) NOT NULL DEFAULT 0,
  like_count INT UNSIGNED NOT NULL DEFAULT 0,
  dislike_count INT UNSIGNED NOT NULL DEFAULT 0,
  depth TINYINT UNSIGNED NOT NULL DEFAULT 0,
  status ENUM('visible','hidden','deleted') NOT NULL DEFAULT 'visible',
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  KEY ix_comments_post_parent (post_id, parent_id, created_at),
  KEY ix_comments_post_popular (post_id, like_count DESC),
  CONSTRAINT fk_comments_post FOREIGN KEY (post_id) REFERENCES posts(id) ON DELETE CASCADE,
  CONSTRAINT fk_comments_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  CONSTRAINT fk_comments_parent FOREIGN KEY (parent_id) REFERENCES comments(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE comment_votes (
  user_id INT UNSIGNED NOT NULL,
  comment_id INT UNSIGNED NOT NULL,
  vote TINYINT NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (user_id, comment_id),
  KEY ix_comment_votes_comment (comment_id),
  CONSTRAINT fk_cv_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  CONSTRAINT fk_cv_comment FOREIGN KEY (comment_id) REFERENCES comments(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE post_views (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  post_id INT UNSIGNED NOT NULL,
  viewed_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  KEY ix_pv_post_time (post_id, viewed_at),
  CONSTRAINT fk_pv_post FOREIGN KEY (post_id) REFERENCES posts(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE reports (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id INT UNSIGNED NOT NULL,
  target_type ENUM('post','comment','user') NOT NULL,
  target_id INT UNSIGNED NOT NULL,
  reason VARCHAR(50) NOT NULL,
  detail TEXT NULL,
  status ENUM('open','reviewed','dismissed') NOT NULL DEFAULT 'open',
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  KEY ix_reports_status (status, created_at DESC),
  CONSTRAINT fk_reports_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE notifications (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id INT UNSIGNED NOT NULL,
  body VARCHAR(500) NOT NULL,
  url VARCHAR(500) NULL,
  read_at DATETIME NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  KEY ix_notifications_user (user_id, read_at, created_at DESC),
  CONSTRAINT fk_notifications_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE site_settings (
  setting_key VARCHAR(100) NOT NULL PRIMARY KEY,
  setting_value MEDIUMTEXT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE advertisements (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  slot VARCHAR(64) NOT NULL,
  title VARCHAR(160) NULL,
  html MEDIUMTEXT NULL,
  image_path VARCHAR(255) NULL,
  link_url VARCHAR(500) NULL,
  active TINYINT(1) NOT NULL DEFAULT 1,
  sort_order INT NOT NULL DEFAULT 0,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  KEY ix_ads_slot_active (slot, active, sort_order)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO categories (slug, name, description, sort_order) VALUES
('general-discussion', 'General Discussion', 'Open garage talk, culture, and community.', 10),
('car-accidents-dashcam', 'Car Accidents / Dashcam', 'Footage, stories, and safety lessons.', 20),
('used-cars', 'Used Cars', 'Buying tips, listings discussion, pricing.', 30),
('domestic-cars', 'Domestic Cars', 'Local brand owners and experiences.', 40),
('imported-cars', 'Imported Cars', 'Import ownership, maintenance, and shops.', 50),
('electric-vehicles', 'Electric Vehicles', 'EV range, charging, winter performance.', 60),
('car-reviews', 'Car Reviews', 'Long-term and real-world reviews.', 70),
('car-maintenance', 'Car Maintenance', 'DIY, costs, dealers vs indies.', 80),
('questions', 'Questions', 'Ask the community — get practical answers.', 90),
('humor-memes', 'Humor / Memes', 'Car memes, laughs, light debate.', 100),
('deals-hot-deals', 'Deals / Hot Deals', 'Tires, insurance, accessories, flash deals.', 110);

INSERT INTO site_settings (setting_key, setting_value) VALUES
('meta_title_suffix', ' | DriveHub — Automotive Community'),
('meta_description_default', 'DriveHub is a high-activity automotive community: real reviews, debates, dashcam stories, EV talk, deals, and maintenance costs.'),
('adsense_client', ''),
('adsense_slot_header', ''),
('adsense_slot_infeed', ''),
('adsense_slot_sidebar', ''),
('og_image', ''),
('ga_id', ''),
('community_operated_notice', ''),
('community_operated_events', '');

-- Default admin: admin@drivehub.local / changeme123 — rotate in production.
INSERT INTO users (email, password_hash, nickname, reputation, is_admin) VALUES (
  'admin@drivehub.local',
  '$2y$10$UtSrFvgx5COPeSdx9jua1ONENN9zAXo8TwiBM2c6O.69ShEuEfzeG',
  'DriveHubAdmin',
  1000,
  1
);

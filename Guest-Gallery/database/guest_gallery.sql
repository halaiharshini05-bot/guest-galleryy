CREATE DATABASE IF NOT EXISTS guest_gallery CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE guest_gallery;

CREATE TABLE visitors (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  visitor_code VARCHAR(20) NOT NULL UNIQUE,
  name VARCHAR(100) NOT NULL,
  pin_hash VARCHAR(255) NOT NULL,
  public_display TINYINT(1) NOT NULL DEFAULT 1,
  show_previous TINYINT(1) NOT NULL DEFAULT 0,
  created_at DATETIME NOT NULL,
  INDEX idx_visitor_code(visitor_code)
) ENGINE=InnoDB;

CREATE TABLE admins (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(80) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  created_at DATETIME NOT NULL
) ENGINE=InnoDB;

CREATE TABLE consents (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  visitor_id BIGINT UNSIGNED NOT NULL,
  public_display TINYINT(1) NOT NULL,
  show_previous TINYINT(1) NOT NULL,
  consented_at DATETIME NOT NULL,
  CONSTRAINT fk_consent_visitor FOREIGN KEY(visitor_id) REFERENCES visitors(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE photos (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  visitor_id BIGINT UNSIGNED NOT NULL,
  stored_path VARCHAR(255) NOT NULL,
  original_name VARCHAR(255) NOT NULL,
  mime_type VARCHAR(80) NOT NULL,
  file_size BIGINT UNSIGNED NOT NULL,
  public_display TINYINT(1) NOT NULL DEFAULT 0,
  created_at DATETIME NOT NULL,
  CONSTRAINT fk_photo_visitor FOREIGN KEY(visitor_id) REFERENCES visitors(id) ON DELETE CASCADE,
  INDEX idx_photo_queue(public_display,created_at,id),
  INDEX idx_photo_visitor(visitor_id)
) ENGINE=InnoDB;

CREATE TABLE deletion_requests (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  photo_id BIGINT UNSIGNED NOT NULL,
  visitor_id BIGINT UNSIGNED NOT NULL,
  status ENUM('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  requested_at DATETIME NOT NULL,
  processed_at DATETIME NULL,
  CONSTRAINT fk_request_photo FOREIGN KEY(photo_id) REFERENCES photos(id) ON DELETE CASCADE,
  CONSTRAINT fk_request_visitor FOREIGN KEY(visitor_id) REFERENCES visitors(id) ON DELETE CASCADE,
  INDEX idx_request_status(status)
) ENGINE=InnoDB;

-- ============================================================
-- Bright-Electric Website – Database Setup
-- Run this once in phpMyAdmin or MySQL CLI
-- ============================================================

CREATE DATABASE IF NOT EXISTS bright_electric
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE bright_electric;

-- Contact form submissions
CREATE TABLE IF NOT EXISTS contact_submissions (
    id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name         VARCHAR(120)  NOT NULL,
    email        VARCHAR(180)  NOT NULL,
    phone        VARCHAR(40)   DEFAULT '',
    services     VARCHAR(255)  DEFAULT '',   -- comma-separated list
    message      TEXT          NOT NULL,
    ip_address   VARCHAR(45)   DEFAULT '',
    submitted_at DATETIME      DEFAULT CURRENT_TIMESTAMP,
    is_read      TINYINT(1)    DEFAULT 0,
    INDEX idx_email (email),
    INDEX idx_submitted (submitted_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ─────────────────────────────────────────────
--  CRUD API — Database Schema
--  Run this once to set up your database
-- ─────────────────────────────────────────────

CREATE DATABASE IF NOT EXISTS crud_api_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE crud_api_db;

CREATE TABLE IF NOT EXISTS products (
    id          INT UNSIGNED    AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(150)    NOT NULL,
    description TEXT,
    price       DECIMAL(10, 2)  NOT NULL DEFAULT 0.00,
    stock       INT             NOT NULL DEFAULT 0,
    category    VARCHAR(100),
    created_at  TIMESTAMP       DEFAULT CURRENT_TIMESTAMP,
    updated_at  TIMESTAMP       DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ── Seed data ──────────────────────────────────
INSERT INTO products (name, description, price, stock, category) VALUES
('Wireless Headphones', 'Premium noise-cancelling over-ear headphones with 30-hr battery.',  89.99,  45, 'Electronics'),
('Mechanical Keyboard',  'TKL layout, Cherry MX red switches, RGB backlit.',                 129.99, 30, 'Electronics'),
('Coffee Grinder',       'Burr grinder with 15 grind settings, stainless steel hopper.',      49.99,  60, 'Kitchen'),
('Desk Lamp',            'LED touch-dimming lamp with USB-C charging port.',                  34.99,  80, 'Home Office'),
('Notebook Set',         'Pack of 3 dot-grid notebooks, 192 pages each.',                     18.99, 120, 'Stationery');

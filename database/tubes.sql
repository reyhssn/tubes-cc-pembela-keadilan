-- tubes.sql : skema dan data awal untuk Database Server
-- Jalankan di VM database:  sudo mysql < tubes.sql
-- SEBELUM dijalankan: ganti data anggota dan GANTI_PASSWORD_DB.

CREATE DATABASE IF NOT EXISTS tubes_db
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE tubes_db;

CREATE TABLE IF NOT EXISTS anggota (
    id    INT AUTO_INCREMENT PRIMARY KEY,
    nama  VARCHAR(100) NOT NULL,
    nim   VARCHAR(20)  NOT NULL UNIQUE,
    peran VARCHAR(60)  NOT NULL
);

CREATE TABLE IF NOT EXISTS users (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    username      VARCHAR(50)  NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    anggota_id    INT NULL,
    FOREIGN KEY (anggota_id) REFERENCES anggota(id)
);

CREATE TABLE IF NOT EXISTS sessions (
    id         VARCHAR(128) PRIMARY KEY,
    data       TEXT         NOT NULL,
    updated_at DATETIME     NOT NULL
);

CREATE TABLE IF NOT EXISTS log_akses (
    id       BIGINT AUTO_INCREMENT PRIMARY KEY,
    server   VARCHAR(60) NOT NULL,
    halaman  VARCHAR(30) NOT NULL,
    ip_klien VARCHAR(45) NOT NULL,
    waktu    DATETIME    NOT NULL,
    INDEX idx_server (server)
);

-- GANTI dengan data asli 4 anggota kelompok
INSERT INTO anggota (nama, nim, peran) VALUES
    ('Tubagus Muchammad Dzaky Nashrullah Sutalaksana ', '102022400167', 'Network dan Load Balancer'),
    ('Rizaldy Ramadhan', '102022430064', 'Web Server'),
    ('Nouvail Bravislampa', '102022400303', 'Database Server'),
    ('Reyhan Omar Al Hassan', '102022400206', 'Aplikasi dan Dokumentasi');

-- Password semua akun demo: Tubes2026 (hash bcrypt)
INSERT INTO users (username, password_hash, anggota_id) VALUES
    ('anggota1', '$2y$10$adE0UEDqed5NKHyUOUlwdOVt6iJ5gP2gEXmhMQkrgzmWpCP67VFre', 1),
    ('anggota2', '$2y$10$adE0UEDqed5NKHyUOUlwdOVt6iJ5gP2gEXmhMQkrgzmWpCP67VFre', 2),
    ('anggota3', '$2y$10$adE0UEDqed5NKHyUOUlwdOVt6iJ5gP2gEXmhMQkrgzmWpCP67VFre', 3),
    ('anggota4', '$2y$10$adE0UEDqed5NKHyUOUlwdOVt6iJ5gP2gEXmhMQkrgzmWpCP67VFre', 4);

-- User khusus aplikasi web: hanya boleh dari subnet web, hak minimal
CREATE USER IF NOT EXISTS 'webapp'@'10.0.1.%' IDENTIFIED BY 'GANTI_PASSWORD_DB';
GRANT SELECT ON tubes_db.anggota TO 'webapp'@'10.0.1.%';
GRANT SELECT ON tubes_db.users TO 'webapp'@'10.0.1.%';
GRANT SELECT, INSERT ON tubes_db.log_akses TO 'webapp'@'10.0.1.%';
GRANT SELECT, INSERT, UPDATE, DELETE ON tubes_db.sessions TO 'webapp'@'10.0.1.%';
FLUSH PRIVILEGES;

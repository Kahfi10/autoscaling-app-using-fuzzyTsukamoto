-- Buat Database
CREATE DATABASE IF NOT EXISTS db_autoscaling;
USE db_autoscaling;

-- Buat Tabel Riwayat dengan struktur lengkap
CREATE TABLE IF NOT EXISTS riwayat (
    id INT AUTO_INCREMENT PRIMARY KEY,
    cpu DECIMAL(5,2) NOT NULL,
    ram DECIMAL(5,2) NOT NULL,
    req INT NOT NULL,
    response_time DECIMAL(8,2) NOT NULL DEFAULT 0,
    error_rate DECIMAL(5,2) NOT NULL DEFAULT 0,
    hasil_z DECIMAL(8,2) NOT NULL,
    keputusan VARCHAR(50) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Verifikasi struktur
DESCRIBE riwayat;

-- Jika tabel sudah ada dengan struktur lama, bisa tambahkan kolom baru dengan:
-- ALTER TABLE riwayat 
-- ADD COLUMN response_time DECIMAL(8,2) DEFAULT 0 COMMENT 'Response time dalam ms' IF NOT EXISTS,
-- ADD COLUMN error_rate DECIMAL(5,2) DEFAULT 0 COMMENT 'Error rate dalam %' IF NOT EXISTS;

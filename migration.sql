-- Migration: Tambah kolom response_time dan error_rate ke tabel riwayat
-- Jalankan di phpMyAdmin atau MySQL CLI

ALTER TABLE riwayat 
ADD COLUMN response_time DECIMAL(8,2) DEFAULT 0 COMMENT 'Response time dalam ms',
ADD COLUMN error_rate DECIMAL(5,2) DEFAULT 0 COMMENT 'Error rate dalam %';

-- Verifikasi struktur tabel baru
DESCRIBE riwayat;

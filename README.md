# Auto-Scaling Intelligence System - Setup Guide

## 🚀 Panduan Setup Aplikasi

### 1. Setup Database

Pilih salah satu cara di bawah ini:

#### **Cara A: Menggunakan File Setup.php (RECOMMENDED)**
1. Buka browser dan akses: `http://localhost/web_tsukamoto/setup.php`
2. Sistem akan otomatis membuat database dan tabel yang diperlukan
3. Anda akan melihat konfirmasi jika setup berhasil

#### **Cara B: Menggunakan PHPMyAdmin**
1. Buka PHPMyAdmin: `http://localhost/phpmyadmin`
2. Buat database baru dengan nama: `db_autoscaling`
3. Import file `migration.sql` ke database tersebut
4. Atau jalankan query di file `migration.sql` secara manual

#### **Cara C: Menggunakan MySQL CLI**
```bash
mysql -u root -p < migration.sql
```

### 2. Verifikasi Database

Setelah setup, pastikan:
- Database `db_autoscaling` sudah ada
- Tabel `riwayat` sudah ada dengan kolom-kolom:
  - `id` (INT, Primary Key, Auto Increment)
  - `cpu` (DECIMAL)
  - `ram` (DECIMAL)
  - `req` (INT)
  - `response_time` (DECIMAL)
  - `error_rate` (DECIMAL)
  - `hasil_z` (DECIMAL)
  - `keputusan` (VARCHAR)
  - `created_at` (TIMESTAMP)

### 3. Mengakses Aplikasi

1. Buka: `http://localhost/web_tsukamoto/`
2. Anda akan melihat Dashboard Auto-Scaling
3. Klik "Mulai Simulasi" untuk memulai

### 4. Fitur Simulasi

**Input Parameter:**
- **CPU Usage (%)**: 0-100
- **RAM Usage (%)**: 0-100
- **Request/Detik**: Jumlah request per second
- **Response Time (ms)**: Waktu respons dalam milidetik
- **Error Rate (%)**: Persentase error (0-100)

**Output:**
- Nilai Z (hasil fuzzy logic)
- Rekomendasi jumlah server yang dibutuhkan
- Status: "Aman" atau "Tambah Server"

Hasil akan otomatis disimpan ke database.

### 5. Troubleshooting

**Error: "Koneksi Gagal"**
- Pastikan MySQL sudah running
- Periksa konfigurasi di `config/database.php`

**Error: "Table riwayat doesn't exist"**
- Jalankan `setup.php`
- Atau import `migration.sql`

**Tombol "Processing..." Terus Menerus**
- Refresh halaman
- Periksa console browser untuk error messages
- Lihat error log di `php_errors.log`

### 6. File Structure

```
web_tsukamoto/
├── index.php                  # Dashboard
├── simulasi.php              # Simulasi & form
├── riwayat.php               # History/riwayat
├── setup.php                 # Setup database
├── migration.sql             # Database migration
├── config/
│   └── database.php          # Konfigurasi database
├── includes/
│   └── FuzzyTsukamoto.php    # Fuzzy logic engine
├── template/
│   ├── header.php
│   ├── sidebar.php
│   └── footer.php
└── assets/
    └── css/
        └── app.css           # Styling
```

### 7. Konfigurasi Database

Edit file `config/database.php` untuk mengubah:
```php
$host = "localhost";     // Host MySQL
$user = "root";          // Username MySQL
$pass = "";              // Password MySQL
$db   = "db_autoscaling"; // Nama database
```

---

**Dibuat dengan ❤️ menggunakan Fuzzy Tsukamoto Logic**

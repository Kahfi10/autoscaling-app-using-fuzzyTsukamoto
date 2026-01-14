# 🚀 Panduan Deploy ke Infinity Free

Aplikasi **Auto-Scaling Intelligence System** sudah siap untuk di-deploy ke hosting gratis Infinity Free!

---

## 📋 Prasyarat (Requirements)

Sebelum mulai, pastikan Anda memiliki:
- ✅ Akun Infinity Free (gratis, buat di https://www.infinityfree.net)
- ✅ File aplikasi ini lengkap
- ✅ FTP client (FileZilla - gratis)
- ✅ Database sudah di-setup lokal

---

## 1️⃣ Membuat Akun Infinity Free

### Step 1.1: Register
1. Kunjungi https://www.infinityfree.net
2. Klik "Sign Up" atau "Get Started"
3. Isi form dengan:
   - Email: email@gmail.com
   - Password: (minimal 8 karakter)
   - Captcha verification
4. Klik "Create My Account"

### Step 1.2: Verifikasi Email
1. Buka email yang dikirim Infinity Free
2. Klik link verifikasi
3. Akun Anda sudah active!

### Step 1.3: Login & Buat Website
1. Login ke Infinity Free control panel
2. Klik "Create New Site"
3. Pilih domain gratis atau custom:
   ```
   Contoh domain gratis:
   - myapp.rf.gd
   - myapp.epizy.com
   - myapp.infinityfreeapp.com
   ```
4. Klik "Create"

### Step 1.4: Catat Detail FTP
Setelah membuat site, Anda akan mendapat:
```
FTP Hostname: ftpxx.infinityfree.net
FTP Username: epiz_xxxxxx
FTP Password: (yang Anda buat)
Database Name: epiz_xxxxxxx_db
Database User: epiz_xxxxxxx
Database Password: (yang Anda buat)
```

**SIMPAN INFORMASI INI! Penting untuk step selanjutnya.**

---

## 2️⃣ Setup Database di Infinity Free

### Step 2.1: Buka Database Manager
1. Di Infinity Free Control Panel, klik "MySQL Databases"
2. Lihat database yang sudah dibuat otomatis
3. Database name: `epiz_xxxxxx_db`

### Step 2.2: Import Database Struktur
1. Klik "phpMyAdmin" untuk akses database
2. Select database Anda
3. Klik tab "Import"
4. Upload file `migration.sql` dari folder aplikasi
5. Klik "Go"

**Database sekarang sudah tersetup dengan tabel `riwayat`**

---

## 3️⃣ Upload File Aplikasi via FTP

### Step 3.1: Download & Setup FileZilla
1. Download FileZilla di https://filezilla-project.org
2. Install di komputer Anda
3. Buka FileZilla

### Step 3.2: Buat Koneksi FTP
Di FileZilla, masukkan:
```
Host: ftpxx.infinityfree.net
Username: epiz_xxxxxx
Password: (password FTP Anda)
Port: 21
```
Klik "Quickconnect"

### Step 3.3: Upload File Aplikasi
1. Di bagian kiri (Local), navigate ke folder aplikasi:
   ```
   c:\xampp\htdocs\web_tsukamoto
   ```

2. Di bagian kanan (Remote), navigate ke:
   ```
   /htdocs/
   ```

3. Upload semua file & folder:
   - ✅ api_detail.php
   - ✅ api_save.php
   - ✅ api_test.php
   - ✅ diagnostic.php
   - ✅ index.php
   - ✅ panduan.php
   - ✅ riwayat.php
   - ✅ rules.php
   - ✅ simulasi.php
   - ✅ assets/ (folder)
   - ✅ config/ (folder)
   - ✅ includes/ (folder)
   - ✅ template/ (folder)

**Cara upload folder:**
- Right-click folder → "Upload"
- FileZilla akan auto-upload isi folder

---

## 4️⃣ Konfigurasi Database di Infinity Free

### Step 4.1: Edit `config/database.php`
File ini perlu disesuaikan dengan database Infinity Free:

```php
<?php
try {
    $db_host = 'localhost';  // Jangan diubah
    $db_user = 'epiz_xxxxxx';  // Ganti dengan username DB Anda
    $db_pass = 'password123';  // Ganti dengan password DB Anda
    $db_name = 'epiz_xxxxxx_db';  // Ganti dengan nama DB Anda
    
    $koneksi = new PDO(
        "mysql:host=$db_host;dbname=$db_name;charset=utf8",
        $db_user,
        $db_pass
    );
    $koneksi->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
} catch(PDOException $e) {
    die("❌ Database Error: " . $e->getMessage());
}
?>
```

### Step 4.2: Update via FTP
1. Di komputer lokal, edit `config/database.php`
2. Ganti username & password sesuai Infinity Free credentials
3. Save file
4. Re-upload ke FTP (replace existing file)

---

## 5️⃣ Test Aplikasi

### Step 5.1: Akses Website
Buka browser, masukkan:
```
https://yourdomain.rf.gd
atau
https://yourdomain.epizy.com
```

### Step 5.2: Lihat Halaman Setup (Optional)
Akses:
```
https://yourdomain.rf.gd/setup.php
```

File ini untuk setup database jika belum ada tabel. Tapi karena sudah import `migration.sql`, seharusnya tidak perlu.

### Step 5.3: Testing Fitur
1. Dashboard - Lihat statistik
2. Simulasi - Input data, hitung
3. Data History - Cek riwayat
4. Documentation - Baca panduan

---

## ⚠️ Infinity Free Limitations & Solusi

### 1. Storage Terbatas (5GB)
```
Anda punya: 5GB space
Aplikasi ini: ~10MB (sangat ringan)
Tersisa: ~4.99GB untuk data
✅ Cukup untuk ribuan record
```

### 2. Bandwidth Terbatas
```
Infinity Free: 100GB/bulan
Aplikasi PHP: ~50KB per request
✅ Cukup untuk ribuan request
```

### 3. CPU/Memory Terbatas
```
⚠️ Tidak masalah untuk aplikasi ringan
⚠️ Response time bisa lambat di peak hours
✅ Fuzzy logic calculation: < 100ms
```

### 4. Subdomain Gratis (Wajib)
```
WAJIB menggunakan subdomain .rf.gd/.epizy.com
❌ TIDAK bisa custom domain gratis
💡 Bisa upgrade ke custom domain (bayar)
```

### 5. Uptime Monitor
```
Infinity Free punya uptime 99.9%
⚠️ Idle timeout: 15 menit = domain sleep
💡 Buka domain untuk "wake up"
```

---

## 🔧 Troubleshooting

### ❌ Error: "Database connection failed"
**Solusi:**
- Cek username & password di `config/database.php`
- Pastikan database sudah di-import `migration.sql`
- Test di phpMyAdmin dulu

### ❌ Error: "404 Not Found"
**Solusi:**
- Pastikan file sudah terupload ke `/htdocs/`
- Buka `https://domain.rf.gd/index.php`
- Check FTP upload status (complete?)

### ❌ Halaman kosong atau blank
**Solusi:**
- Enable error display: tambah di `index.php`:
  ```php
  error_reporting(E_ALL);
  ini_set('display_errors', 1);
  ```
- Check file permissions (644 untuk file, 755 untuk folder)

### ❌ Form tidak bisa submit / AJAX error
**Solusi:**
- Pastikan semua file JavaScript sudah terupload
- Check browser console (F12) untuk error details
- Refresh cache browser (Ctrl+Shift+Delete)

### ❌ File tidak muncul di FTP
**Solusi:**
- Pastikan sedang connect ke FTP yang benar
- Force refresh (F5 di FileZilla)
- Check path: `/htdocs/` (tidak `/home/`)

### ❌ Domain tertidur (showing "Site Parked")
**Solusi:**
- Domain Infinity Free tidur setelah 24 jam tidak diakses
- Buka domain Anda di browser untuk "wake up"
- Tunggu 5-10 menit
- Refresh halaman

---

## 🆙 Upgrade ke Custom Domain (Optional)

Jika ingin domain sendiri (bukan .rf.gd):

### Option 1: Beli Domain + Host Terpisah
```
1. Beli domain di Namecheap/GoDaddy/etc
2. Beli hosting terpisah (bukan Infinity Free)
3. Setup DNS pointing
4. Upload aplikasi ke hosting baru
💰 Biaya: ~$2-5/tahun domain + ~$2-10/bulan hosting
```

### Option 2: Upgrade Infinity Free ke Custom Domain
```
1. Di Infinity Free, ada opsi upgrade
2. Bisa attach domain yang sudah Anda beli
💰 Biaya: Hanya bayar domainnya (di tempat beli domain)
```

---

## 📊 Performance Tips

### 1. Cache Browser
File sudah punya cache busting dengan timestamp:
```php
<link rel="stylesheet" href="assets/css/app.css?v=<?php echo time(); ?>">
```
✅ Otomatis selalu load versi terbaru

### 2. Optimize Database
```sql
-- Di phpMyAdmin, jalankan:
OPTIMIZE TABLE riwayat;
```

### 3. Monitor Storage
```
Di Infinity Free Control Panel:
- Lihat "Disk Usage"
- Delete old data jika perlu
```

---

## 🔒 Security Checklist

- [x] Database password sudah diubah (bukan default)
- [x] File `config/database.php` sudah di-upload
- [x] HTTPS sudah aktif (Infinity Free: free SSL)
- [x] Tidak ada file `.git` yang terupload
- [x] Tidak ada file backup lokal (`.bak`, `.sql`)
- [ ] Setup file `setup.php` - bisa dihapus setelah live (optional)

**Untuk delete setup.php:**
```
1. Buka FTP
2. Navigate ke root domain
3. Right-click setup.php
4. Delete
```

---

## 📱 Testing di Mobile

Setelah deploy:

1. **Di PC:**
   ```
   https://yourdomain.rf.gd
   ```

2. **Di Mobile (same network):**
   ```
   https://yourdomain.rf.gd
   ```

3. **Di Mobile (berbeda network):**
   ```
   Sama, sudah bisa diakses dari mana saja!
   ```

Test fitur hamburger menu, form responsif, etc.

---

## 📈 Monitoring & Maintenance

### Weekly
- [ ] Buka website 1x (cegah domain tidur)
- [ ] Check error logs

### Monthly
- [ ] Check storage usage
- [ ] Backup database (export dari phpMyAdmin)
- [ ] Review data history, hapus jika perlu

### Backup Database
```
1. Buka phpMyAdmin di Infinity Free
2. Select database
3. Export → Download file .sql
4. Simpan aman-aman
```

---

## 🆘 Support & Contact

**Jika ada masalah di Infinity Free:**
- Support: https://www.infinityfree.net/support/
- Chat support: Ada di control panel
- Forum: https://forum.infinityfree.net/

**Untuk masalah aplikasi PHP:**
- Error di `error_log` file
- Check phpMyAdmin untuk database error
- Test di localhost dulu sebelum Infinity Free

---

## ✅ Checklist Deploy Final

Sebelum launch, pastikan:

### Database
- [x] Akun Infinity Free sudah dibuat
- [x] Database sudah dibuat otomatis
- [x] migration.sql sudah di-import
- [x] Tabel `riwayat` sudah ada di phpMyAdmin

### File Upload
- [x] Semua `.php` file sudah terupload
- [x] Folder `assets/`, `config/`, `includes/`, `template/` sudah terupload
- [x] File permissions: 644 (file), 755 (folder)

### Configuration
- [x] `config/database.php` sudah diedit dengan credentials Infinity Free
- [x] Database name, username, password sudah benar

### Testing
- [x] Buka domain Anda, halaman muncul
- [x] Dashboard menampilkan statistik
- [x] Simulasi bisa input data
- [x] Data bisa disimpan & muncul di History
- [x] Mobile responsive (hamburger menu)

### Security
- [x] Database password sudah diubah
- [x] HTTPS aktif (cek padlock di browser)
- [x] File sensitif aman

---

## 🎉 Selamat!

Aplikasi Anda sekarang **LIVE** dan bisa diakses dari internet! 🚀

**Domain Anda:**
```
https://yourdomain.rf.gd
```

**Bagikan ke teman/kolega untuk testing!**

---

## 📞 FAQ

**Q: Berapa lama setup FTP?**
A: Tergantung kecepatan internet. Biasanya 5-15 menit.

**Q: Bisa pakai password kompleks untuk database?**
A: Ya, Infinity Free support password kompleks dengan special characters.

**Q: Kalau lupa credentials FTP?**
A: Lihat di Infinity Free Control Panel → "Manage Domains" → lihat FTP details.

**Q: Bisa restore dari backup?**
A: Ya, export database di phpMyAdmin, edit file SQL, import lagi.

**Q: Domain Infinity Free bisa custom name?**
A: Ya, tapi harus pakai suffix .rf.gd/.epizy.com (tidak bisa sepenuhnya custom).

**Q: Kalau domain .rf.gd mau diganti ke .epizy.com?**
A: Bisa, tapi harus create new site. Lalu migrate data.

---

**Version: 2.0.1**
**Last Updated: 14 January 2026**
**Status: Ready for Production ✅**

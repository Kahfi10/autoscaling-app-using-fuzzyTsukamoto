# 🚀 Quick Deploy Checklist - Infinity Free

Panduan singkat step-by-step untuk deploy aplikasi.

---

## 📋 Fase 1: Setup Akun Infinity Free (5 menit)

- [ ] Register di https://www.infinityfree.net
- [ ] Verifikasi email
- [ ] Login ke dashboard
- [ ] Create New Site
- [ ] Pilih domain (contoh: `myapp.rf.gd`)
- [ ] **Catat FTP credentials:**
  ```
  Hostname: ftpxx.infinityfree.net
  Username: epiz_xxxxxx
  Password: (your_password)
  Database: epiz_xxxxxx_db
  DB User: epiz_xxxxxx
  DB Pass: (db_password)
  ```

---

## 📝 Fase 2: Setup Database (3 menit)

- [ ] Di Infinity Free, buka "MySQL Databases"
- [ ] Lihat database yang otomatis dibuat
- [ ] Klik "phpMyAdmin"
- [ ] Login dengan database credentials
- [ ] Tab "Import"
- [ ] Upload `migration.sql` dari aplikasi
- [ ] Klik "Go"
- [ ] ✅ Database setup selesai

---

## 📤 Fase 3: Upload Aplikasi via FTP (10 menit)

**Download FileZilla:** https://filezilla-project.org

### Setup Koneksi FTP:
```
Host: ftpxx.infinityfree.net
Username: epiz_xxxxxx
Password: (from step 1)
Port: 21
Click: Quickconnect
```

### Upload Files:
```
Local folder:   c:\xampp\htdocs\web_tsukamoto
Remote folder:  /htdocs/

Upload semua:
├── api_*.php
├── *.php (semua file PHP)
├── assets/
├── config/
├── includes/
├── template/
└── migration.sql (optional, sudah di-import)
```

**Tips:** Drag & drop folder langsung ke FTP window.

---

## ⚙️ Fase 4: Edit Konfigurasi (2 menit)

### File: `config/database.php`

**Lokal edit, kemudian re-upload:**

```php
<?php
$db_host = 'localhost';
$db_user = 'epiz_xxxxxx';      // ← Ganti dengan username DB
$db_pass = 'password123';      // ← Ganti dengan password DB
$db_name = 'epiz_xxxxxx_db';   // ← Ganti dengan nama DB
// ... sisanya sama
?>
```

**Upload file yang sudah diedit via FTP.**

---

## ✅ Fase 5: Test & Verifikasi (5 menit)

### Akses Website:
```
https://yourdomain.rf.gd
(atau .epizy.com tergantung pilihan)
```

### Test Fitur:
- [ ] Dashboard muncul
- [ ] Bisa akses semua menu (click hamburger di mobile)
- [ ] Simulasi: input data → hitung → simpan
- [ ] History: lihat data tersimpan
- [ ] Mobile responsive (test di HP)

### Jika ada error:
```
Check: https://yourdomain.rf.gd/index.php
      (lihat error message di halaman)

Paling sering:
1. Database credentials salah di config/database.php
2. File belum terupload lengkap
3. Domain belum "wake up" dari sleep
   → Tunggu 5-10 menit, refresh browser
```

---

## 🎯 Database Credentials Reference

**Dari Infinity Free Control Panel:**
```
Go to: MySQL Databases
Lihat section "New Database"

Anda akan lihat:
- Database name: epiz_1234567_mydb
- Database user: epiz_1234567_myuser
- Password: (yang Anda setting)

Copy semua ini → paste di config/database.php
```

**Testing database connection:**
1. Buka phpMyAdmin di control panel
2. Lihat database name & user
3. Seharusnya bisa login dengan credentials

---

## 🆘 Common Issues & Quick Fixes

| Error | Solusi |
|-------|--------|
| "Database connection failed" | Cek username/password di `config/database.php` |
| "404 Not Found" | Pastikan file terupload ke `/htdocs/` (bukan `/home/`) |
| Halaman kosong/blank | Cek error di browser console (F12) |
| "Site Parked" / tidak bisa akses | Domain sedang tidur, tunggu 10 menit atau buka di browser |
| AJAX error (Simulasi tidak bisa simpan) | Cek network tab (F12), lihat error response |
| Folder tidak terupload | Upload manual 1 per 1, atau cek permissions |

---

## 📱 Testing Hasil Deploy

```
Lokal:     http://localhost/web_tsukamoto/
Live:      https://yourdomain.rf.gd

Seharusnya identik! 
✅ Layout responsive
✅ Database bisa simpan/ambil data
✅ Semua halaman accessible
```

---

## 🔒 Security Reminder

- [x] Change database password dari default
- [x] HTTPS aktif (free SSL from Infinity Free)
- [x] Jangan git push credentials ke GitHub
- [x] Backup database secara berkala

---

## 📞 Quick Support Links

| Bantuan | Link |
|---------|------|
| Infinity Free Support | https://www.infinityfree.net/support/ |
| phpMyAdmin Docs | https://docs.phpmyadmin.net/ |
| FileZilla Help | https://wiki.filezilla-project.org/ |
| Bootstrap Docs | https://getbootstrap.com/docs/ |

---

## ⏱️ Total Waktu Deploy: ~25 menit

```
Setup Akun:      5 min
Database:        3 min
Upload Files:   10 min
Configure:       2 min
Test:            5 min
────────────────────
Total:          25 min ✅
```

---

## 🎉 Setelah Deploy

**Selamat, aplikasi Anda sudah LIVE! 🎊**

Bagikan link:
```
https://yourdomain.rf.gd
```

**Tips untuk jaga uptime:**
- Buka website minimal 1x per minggu (cegah auto-sleep)
- Backup database setiap bulan
- Monitor error logs di phpMyAdmin

---

**Ready to launch? Let's go! 🚀**

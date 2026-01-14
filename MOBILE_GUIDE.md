# 📱 Panduan Penggunaan Mobile

Aplikasi **Auto-Scaling Intelligence System** sekarang fully responsive dan dioptimalkan untuk penggunaan di perangkat mobile!

## ✨ Fitur Mobile

### 1. **Hamburger Menu Navigation** 
- Tekan tombol ☰ di sudut kiri atas untuk membuka menu navigasi
- Sentuh di area konten untuk menutup menu
- Menu otomatis tertutup saat berpindah halaman
- Responsive design yang menyesuaikan dengan ukuran layar

### 2. **Responsive Layout**
- ✅ Sidebar otomatis menyembunyikan di layar < 992px
- ✅ Form input menyesuaikan dengan ukuran layar
- ✅ Table berubah menjadi card layout pada layar sangat kecil
- ✅ Button dan link dengan ukuran yang touch-friendly (min 40-44px)

### 3. **Optimasi Font & Spacing**
- Font size disesuaikan untuk keterbacaan optimal
- Padding dan margin dikurangi untuk efisiensi ruang
- Text hierarchy tetap jelas di semua ukuran

## 📋 Panduan Menggunakan Aplikasi di Mobile

### Halaman Dashboard
1. Tekan tombol hamburger ☰ untuk akses menu
2. Pilih "Dashboard" dari menu
3. Lihat ringkasan statistik dalam bentuk card
4. Klik card untuk melihat detail data

### Halaman Simulasi
1. Dari dashboard, pilih "Simulasi" di menu
2. Scroll ke bawah untuk form input
3. Isi parameter:
   - CPU Usage (%)
   - RAM Usage (%)
   - Request/Detik
   - Response Time (ms)
   - Error Rate (%)
4. Tombol "Hitung & Simpan" atau "Test Calculation"
5. Hasil akan ditampilkan di bawah form

### Halaman Riwayat Data
1. Pilih "Data History" dari menu
2. Tabel riwayat akan ditampilkan
3. Geser ke kanan (swipe) untuk melihat kolom lainnya di layar kecil
4. Tekan tombol delete untuk menghapus data

## 🎯 Tips Penggunaan di Mobile

### Untuk Smartphone (< 576px)
- Gunakan mode potret (portrait) untuk kenyamanan
- Form input sudah dioptimalkan dengan ukuran font 16px
- Tombol-tombol mempunyai ukuran minimum 40x40px untuk mudah diklik

### Untuk Tablet (576px - 992px)
- Bisa menggunakan mode landscape untuk lebih lebar
- Layout akan otomatis menyesuaikan
- Sidebar tetap tersembunyi, buka dengan hamburger menu

### Untuk Desktop (> 992px)
- Sidebar normal selalu tampil di samping
- Hamburger menu tidak tampil
- Full layout experience

## 📱 Breakpoints yang Digunakan

| Ukuran | Perangkat | Fitur Khusus |
|--------|-----------|------------|
| < 576px | Mobile kecil | Font 13px, spacing minimal |
| 576-992px | Mobile besar/Tablet | Font 14px, spacing normal |
| > 992px | Desktop | Font normal, sidebar tetap terlihat |

## ⚙️ Fitur Responsive

### Header
- Hamburger menu button muncul di mobile
- Fixed position untuk akses mudah

### Sidebar
- Bergeser ke kiri di mobile (offscreen)
- Animasi smooth saat membuka/menutup
- Overlay untuk menutup ketika area luar diklik

### Content Area
- Padding responsif sesuai ukuran layar
- Width auto menyesuaikan container
- Margin top pada mobile (untuk hamburger)

### Forms
- Input fields dengan font 16px (mencegah zoom otomatis)
- Touch-friendly dengan padding cukup
- Label yang jelas dan readable

### Tables
- Font size berkurang di mobile
- Padding berkurang untuk efisiensi ruang
- Horizontal scroll untuk kolom yang banyak

### Buttons
- Minimum height 40-44px untuk sentuhan mudah
- Width full pada mobile
- Font size yang readable

## 🔧 Troubleshooting

### Menu tidak tertutup
- Refresh halaman (pull to refresh di mobile)
- Coba tekan hamburger button sekali lagi

### Form terlihat penuh
- Gunakan mode landscape untuk lebih lebar
- Scroll down untuk mengakses semua field

### Tabel terlalu kecil
- Geser ke kanan untuk melihat kolom lainnya
- Gunakan tablet atau desktop untuk pengalaman terbaik

### Text terlalu kecil (di Android)
- Text sudah optimal untuk mobile
- Jika tetap kecil, cek font size di browser settings
- Zoom browser jika diperlukan (akan auto-fit)

## 📊 Contoh Penggunaan Mobile

```
1. Buka aplikasi di smartphone
2. Tekan ☰ untuk buka menu
3. Pilih "Simulasi"
4. Isi form:
   - CPU: 45%
   - RAM: 65%
   - Request: 3500
   - Response Time: 600ms
   - Error Rate: 2%
5. Tekan "Hitung & Simpan"
6. Lihat hasil di layar
7. Buka "Data History" untuk cek riwayat
```

## 🌐 Browser Kompatibilitas

Aplikasi mendukung:
- ✅ Chrome Mobile
- ✅ Firefox Mobile
- ✅ Safari iOS
- ✅ Samsung Internet
- ✅ Edge Mobile

## 💡 Tips Performa

1. **Koneksi Internet**: Pastikan koneksi stabil saat input data
2. **Cache Browser**: Aplikasi sudah menggunakan cache dengan version timestamp
3. **Storage**: Riwayat data disimpan di database, bukan local storage
4. **Battery**: Aplikasi ringan dan hemat baterai

## 📝 Catatan

- Semua data otomatis disimpan saat "Hitung & Simpan"
- Dapat mengakses riwayat kapan saja
- Responsive design tidak mengurangi fungsionalitas
- Sama persis dengan versi desktop

---

**Versi: 2.0.1 | Mobile Optimized ✓**

<?php
include 'template/header.php';
include 'template/sidebar.php';
?>

<h3>📚 Panduan & Basis Pengetahuan</h3>
<p class="text-muted">Dokumentasi cara penggunaan dan logika Fuzzy yang digunakan.</p>
<hr>

<div class="row">
    <div class="col-md-6">
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-primary text-white">
                <i class="bi bi-joystick"></i> Cara Penggunaan Aplikasi
            </div>
            <div class="card-body">
                <ol class="list-group list-group-numbered">
                    <li class="list-group-item">
                        <strong>Input Data</strong>
                        <p class="mb-0 small text-muted">Masuk ke menu <a href="simulasi.php">Simulasi</a>. Masukkan nilai CPU (%), RAM (%), dan Request/Detik sesuai kondisi server saat ini.</p>
                    </li>
                    <li class="list-group-item">
                        <strong>Proses Hitung</strong>
                        <p class="mb-0 small text-muted">Klik tombol "Hitung". Sistem akan memproses menggunakan algoritma Fuzzy Tsukamoto di backend.</p>
                    </li>
                    <li class="list-group-item">
                        <strong>Lihat Keputusan</strong>
                        <p class="mb-0 small text-muted">Sistem akan menampilkan rekomendasi jumlah server yang harus ditambah (Output Crisp) dan status (Aman/Bahaya).</p>
                    </li>
                    <li class="list-group-item">
                        <strong>Cek Riwayat</strong>
                        <p class="mb-0 small text-muted">Semua hasil perhitungan otomatis disimpan. Anda bisa melihat atau menghapusnya di menu <a href="riwayat.php">Riwayat Data</a>.</p>
                    </li>
                </ol>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-header bg-dark text-white">
                <i class="bi bi-info-circle"></i> Tentang Aplikasi
            </div>
            <div class="card-body">
                <p>Aplikasi ini dirancang sebagai simulasi <strong>Sistem Pendukung Keputusan (SPK)</strong> untuk manajemen infrastruktur server (Auto-scaling).</p>
                <p><strong>Metode:</strong> Fuzzy Logic Tsukamoto</p>
                <p><strong>Input:</strong> 3 Variabel (CPU, RAM, Request)</p>
                <p><strong>Output:</strong> Jumlah Penambahan Server (Node)</p>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white fw-bold border-bottom">
                1. Variabel & Himpunan Fuzzy
            </div>
            <div class="card-body p-0">
                <table class="table table-striped mb-0 text-sm">
                    <thead class="table-light">
                        <tr>
                            <th>Variabel</th>
                            <th>Semesta</th>
                            <th>Himpunan (Range)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><strong>CPU</strong></td>
                            <td>0 - 100 %</td>
                            <td>
                                <span class="badge bg-success">Aman (0-80)</span><br>
                                <span class="badge bg-danger">Beban (40-100)</span>
                            </td>
                        </tr>
                        <tr>
                            <td><strong>RAM</strong></td>
                            <td>0 - 100 %</td>
                            <td>
                                <span class="badge bg-success">Aman (0-70)</span><br>
                                <span class="badge bg-danger">Beban (30-100)</span>
                            </td>
                        </tr>
                        <tr>
                            <td><strong>Request</strong></td>
                            <td>0 - 5000+</td>
                            <td>
                                <span class="badge bg-success">Sepi (0-4000)</span><br>
                                <span class="badge bg-danger">Padat (1000-5000)</span>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-header bg-white fw-bold border-bottom">
                2. Basis Aturan (Rule Base)
            </div>
            <div class="card-body">
                <div class="alert alert-secondary small">
                    <i class="bi bi-lightbulb"></i> Logika yang digunakan: <strong>IF - AND - THEN</strong>
                </div>
                <ul class="list-unstyled small">
                    <li class="mb-2 border-bottom pb-2">
                        <strong>[R1]</strong> IF CPU Aman AND RAM Aman AND Req Sepi <br>
                        <i class="bi bi-arrow-return-right text-primary"></i> THEN Tambah <strong>0 Server</strong>
                    </li>
                    <li class="mb-2 border-bottom pb-2">
                        <strong>[R2]</strong> IF CPU Beban AND RAM Aman AND Req Sepi <br>
                        <i class="bi bi-arrow-return-right text-primary"></i> THEN Tambah <strong>2 Server</strong>
                    </li>
                    <li class="mb-2 border-bottom pb-2">
                        <strong>[R3]</strong> IF Request Padat (Tanpa peduli resource) <br>
                        <i class="bi bi-arrow-return-right text-primary"></i> THEN Tambah <strong>5 Server</strong>
                    </li>
                    <li class="mb-0">
                        <strong>[R4]</strong> IF CPU Beban AND RAM Beban AND Req Padat <br>
                        <i class="bi bi-arrow-return-right text-primary"></i> THEN Tambah <strong>10 Server</strong> (Critical)
                    </li>
                </ul>
            </div>
        </div>

    </div>
</div>

<?php include 'template/footer.php'; ?>
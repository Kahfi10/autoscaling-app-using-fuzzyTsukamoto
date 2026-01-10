<?php
include 'config/database.php';
include 'includes/FuzzyTsukamoto.php'; // Panggil otak fuzzy
include 'template/header.php';
include 'template/sidebar.php';

$hasil = null;
$pesan = "";

if (isset($_POST['proses'])) {
    $cpu = $_POST['cpu'];
    $ram = $_POST['ram'];
    $req = $_POST['req'];
    $response_time = $_POST['response_time'];
    $error_rate = $_POST['error_rate'];

    // 1. Hitung dengan 5 variabel
    $fuzzy = new FuzzyTsukamoto();
    $nilai_z = $fuzzy->hitung($cpu, $ram, $req, $response_time, $error_rate);
    
    // 2. Tentukan Keputusan
    $node = round($nilai_z);
    $status = ($node > 0) ? "Tambah Server" : "Aman";

    // 3. Simpan ke Database (5 variabel)
    $sql = "INSERT INTO riwayat (cpu, ram, req, response_time, error_rate, hasil_z, keputusan) VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = $koneksi->prepare($sql);
    $stmt->execute([$cpu, $ram, $req, $response_time, $error_rate, $nilai_z, $status]);

    $pesan = "Berhasil dihitung & disimpan!";
    $hasil = $nilai_z;
}
?>

<div class="page-header">
    <h3><i class="bi bi-cpu-fill text-gradient me-2"></i>Simulasi Auto-Scaling</h3>
    <p>Jalankan simulasi untuk mendapatkan rekomendasi penambahan/pengurangan server</p>
</div>

<!-- Panduan Pengisian -->
<div class="alert alert-light border-primary mb-4 fade-in-up">
    <div class="d-flex align-items-start">
        <div class="bg-primary bg-opacity-10 rounded-3 p-2 me-3">
            <i class="bi bi-lightbulb-fill text-primary fs-4"></i>
        </div>
        <div class="flex-grow-1">
            <h5 class="alert-heading mb-3">
                <i class="bi bi-info-circle me-2"></i>Panduan Pengisian Parameter
            </h5>
            <div class="row g-3 small">
                <div class="col-md-6">
                    <div class="mb-2">
                        <strong class="text-primary">📊 CPU Usage (%)</strong>
                        <p class="mb-1 text-muted">Persentase penggunaan CPU server</p>
                        <ul class="mb-0 ps-3">
                            <li><span class="badge bg-success">0-60%</span> Normal/Rendah</li>
                            <li><span class="badge bg-warning">60-80%</span> Sedang</li>
                            <li><span class="badge bg-danger">80-100%</span> Tinggi</li>
                        </ul>
                    </div>
                    <div class="mb-2">
                        <strong class="text-primary">💾 RAM Usage (%)</strong>
                        <p class="mb-1 text-muted">Persentase penggunaan memori</p>
                        <ul class="mb-0 ps-3">
                            <li><span class="badge bg-success">0-65%</span> Normal/Rendah</li>
                            <li><span class="badge bg-warning">65-85%</span> Sedang</li>
                            <li><span class="badge bg-danger">85-100%</span> Tinggi</li>
                        </ul>
                    </div>
                    <div class="mb-2">
                        <strong class="text-primary">🔄 Request/Detik</strong>
                        <p class="mb-1 text-muted">Jumlah request per detik (RPS)</p>
                        <ul class="mb-0 ps-3">
                            <li><span class="badge bg-success">0-3500</span> Normal/Rendah</li>
                            <li><span class="badge bg-warning">3500-6000</span> Sedang</li>
                            <li><span class="badge bg-danger">>6000</span> Tinggi</li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-2">
                        <strong class="text-primary">⏱️ Response Time (ms)</strong>
                        <p class="mb-1 text-muted">Waktu respons rata-rata sistem</p>
                        <ul class="mb-0 ps-3">
                            <li><span class="badge bg-success">0-500ms</span> Cepat/Normal</li>
                            <li><span class="badge bg-warning">500-1000ms</span> Sedang</li>
                            <li><span class="badge bg-danger">>1000ms</span> Lambat</li>
                        </ul>
                    </div>
                    <div class="mb-2">
                        <strong class="text-primary">⚠️ Error Rate (%)</strong>
                        <p class="mb-1 text-muted">Persentase tingkat error sistem</p>
                        <ul class="mb-0 ps-3">
                            <li><span class="badge bg-success">0-3%</span> Normal/Rendah</li>
                            <li><span class="badge bg-warning">3-6%</span> Sedang</li>
                            <li><span class="badge bg-danger">>6%</span> Tinggi</li>
                        </ul>
                    </div>
                    <div class="mt-3 p-2 bg-light rounded">
                        <small>
                            <strong>💡 Tips:</strong> Masukkan nilai sesuai dengan kondisi server real-time Anda.
                            Sistem akan memberikan rekomendasi berdasarkan kombinasi semua parameter.
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-5">
        <div class="card border-0 shadow-sm">
            <div class="card-header">Parameter Input</div>
            <div class="card-body">
                <form method="POST" id="simulationForm">
                    <div class="mb-3">
                        <label class="form-label">
                            <i class="bi bi-cpu text-primary me-1"></i>CPU Usage (%)
                        </label>
                        <input type="number" name="cpu" class="form-control" required min="0" max="100" placeholder="Contoh: 75">
                        <small class="text-muted">Masukkan nilai 0-100</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">
                            <i class="bi bi-memory text-primary me-1"></i>RAM Usage (%)
                        </label>
                        <input type="number" name="ram" class="form-control" required min="0" max="100" placeholder="Contoh: 80">
                        <small class="text-muted">Masukkan nilai 0-100</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">
                            <i class="bi bi-arrow-repeat text-primary me-1"></i>Request / Detik
                        </label>
                        <input type="number" name="req" class="form-control" required placeholder="Contoh: 5000">
                        <small class="text-muted">Jumlah request per detik (RPS)</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">
                            <i class="bi bi-speedometer2 text-primary me-1"></i>Response Time (ms)
                        </label>
                        <input type="number" name="response_time" class="form-control" required min="0" step="0.01" placeholder="Contoh: 350">
                        <small class="text-muted">Waktu respons dalam milidetik</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">
                            <i class="bi bi-exclamation-triangle text-primary me-1"></i>Error Rate (%)
                        </label>
                        <input type="number" name="error_rate" class="form-control" required min="0" max="100" step="0.01" placeholder="Contoh: 2.5">
                        <small class="text-muted">Persentase error sistem (0-100)</small>
                    </div>
                    <button type="submit" name="proses" class="btn btn-primary w-100 py-3">
                        <i class="bi bi-calculator me-2"></i>Hitung & Simpan Hasil
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-7">
        <?php if ($hasil !== null): ?>
            <div class="alert alert-success border-0 shadow-sm mb-3">
                <i class="bi bi-check-circle me-2"></i><?= $pesan ?>
            </div>
            <div class="card border-0 shadow-lg">
                <div class="card-body text-center p-5">
                    <div class="mb-4">
                        <i class="bi bi-graph-up-arrow fs-1 text-primary mb-3 d-block"></i>
                        <h5 class="text-muted mb-0">Rekomendasi Server</h5>
                    </div>
                    <div class="display-2 fw-bold text-gradient mb-4"><?= number_format($hasil, 2) ?></div>
                    <p class="text-muted mb-4">Unit server yang direkomendasikan</p>
                    <div class="border-top pt-4">
                        <h4 class="<?= ($hasil > 0.5) ? 'text-danger' : 'text-success' ?> mb-0">
                            <?php if ($hasil > 0.5): ?>
                                <i class="bi bi-exclamation-triangle-fill me-2"></i>Perlu Tambah Server
                            <?php else: ?>
                                <i class="bi bi-check-circle-fill me-2"></i>Kondisi Optimal
                            <?php endif; ?>
                        </h4>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <div class="alert alert-info border-0 shadow-sm">
                <div class="d-flex align-items-center">
                    <i class="bi bi-info-circle fs-4 me-3"></i>
                    <div>
                        <strong>Siap untuk simulasi</strong>
                        <p class="mb-0 small">Silakan masukkan data parameter untuk memulai perhitungan</p>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'template/footer.php'; ?>
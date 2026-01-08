<?php
include 'config/database.php';
include 'template/header.php';
include 'template/sidebar.php';

// Query Statistik (5 variabel)
$total = $koneksi->query("SELECT COUNT(*) FROM riwayat")->fetchColumn();
$rata_cpu = $koneksi->query("SELECT AVG(cpu) FROM riwayat")->fetchColumn();
$rata_rt = $koneksi->query("SELECT AVG(response_time) FROM riwayat")->fetchColumn();
$rata_err = $koneksi->query("SELECT AVG(error_rate) FROM riwayat")->fetchColumn();
$danger = $koneksi->query("SELECT COUNT(*) FROM riwayat WHERE keputusan = 'Tambah Server'")->fetchColumn();
?>

<div class="hero mb-4 fade-in-up">
    <span class="badge rounded-pill mb-2"><i class="bi bi-activity me-1"></i> Live Insight</span>
    <h3 class="mb-1">📊 Dashboard Monitoring</h3>
    <p class="text-muted mb-3">Ringkasan aktivitas sistem pakar untuk auto-scaling hari ini.</p>
    <div>
        <a href="simulasi.php" class="btn btn-primary btn-sm me-2" data-bs-toggle="tooltip" data-bs-title="Mulai simulasi baru">
            <i class="bi bi-cpu me-1"></i> Simulasi Baru
        </a>
        <a href="riwayat.php" class="btn btn-outline-secondary btn-sm" data-bs-toggle="tooltip" data-bs-title="Lihat riwayat perhitungan">
            <i class="bi bi-table me-1"></i> Riwayat
        </a>
    </div>
    
  </div>

<div class="row g-3">
    <div class="col-12 col-md-3">
        <div class="card stat-card bg-pastel-blue text-dark mb-2 fade-in-up">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <h6 class="mb-0">Total Simulasi</h6>
                    <i class="bi bi-speedometer2 fs-4 opacity-75"></i>
                </div>
                <div class="mt-2">
                    <div class="display-5"><?= $total ?></div>
                    <div class="small opacity-75">Kali perhitungan</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-3">
        <div class="card stat-card bg-pastel-green text-dark mb-2 fade-in-up" style="transition-delay:.05s">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <h6 class="mb-0">Avg CPU</h6>
                    <i class="bi bi-cpu fs-4 opacity-75"></i>
                </div>
                <div class="mt-2">
                    <div class="display-5"><?= number_format($rata_cpu, 0) ?>%</div>
                    <div class="small opacity-75">Beban rata-rata</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-3">
        <div class="card stat-card bg-pastel-blue text-dark mb-2 fade-in-up" style="transition-delay:.1s">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <h6 class="mb-0">Avg RT</h6>
                    <i class="bi bi-clock-history fs-4 opacity-75"></i>
                </div>
                <div class="mt-2">
                    <div class="display-5"><?= number_format($rata_rt, 0) ?>ms</div>
                    <div class="small opacity-75">Response time</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-3">
        <div class="card stat-card bg-pastel-red text-dark mb-2 fade-in-up" style="transition-delay:.15s">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <h6 class="mb-0">Avg Error</h6>
                    <i class="bi bi-exclamation-triangle fs-4 opacity-75"></i>
                </div>
                <div class="mt-2">
                    <div class="display-5"><?= number_format($rata_err, 1) ?>%</div>
                    <div class="small opacity-75">Error rate</div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mt-2">
    <div class="col-12">
        <div class="card stat-card bg-pastel-red text-dark mb-2 fade-in-up">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="mb-0">Status Bahaya</h6>
                        <div class="mt-1">
                            <div class="display-5 d-inline"><?= $danger ?></div>
                            <span class="small opacity-75 ms-2">kali rekomendasi tambah server</span>
                        </div>
                    </div>
                    <i class="bi bi-shield-exclamation fs-1 opacity-75"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mt-1">
    <div class="col-12 col-md-4">
        <a class="text-decoration-none" href="simulasi.php">
            <div class="card h-100 fade-in-up">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="me-3 text-primary"><i class="bi bi-play-circle-fill fs-2"></i></div>
                        <div>
                            <h6 class="mb-1">Mulai Simulasi</h6>
                            <div class="text-muted small">Hitung keputusan dengan Fuzzy Tsukamoto</div>
                        </div>
                    </div>
                </div>
            </div>
        </a>
    </div>
    <div class="col-12 col-md-4">
        <a class="text-decoration-none" href="riwayat.php">
            <div class="card h-100 fade-in-up" style="transition-delay:.05s">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="me-3 text-success"><i class="bi bi-clock-history fs-2"></i></div>
                        <div>
                            <h6 class="mb-1">Lihat Riwayat</h6>
                            <div class="text-muted small">Pantau data simulasi yang tersimpan</div>
                        </div>
                    </div>
                </div>
            </div>
        </a>
    </div>
    <div class="col-12 col-md-4">
        <a class="text-decoration-none" href="panduan.php">
            <div class="card h-100 fade-in-up" style="transition-delay:.1s">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="me-3 text-warning"><i class="bi bi-journal-text fs-2"></i></div>
                        <div>
                            <h6 class="mb-1">Baca Panduan</h6>
                            <div class="text-muted small">Cara penggunaan dan parameter sistem</div>
                        </div>
                    </div>
                </div>
            </div>
        </a>
    </div>
</div>

<?php include 'template/footer.php'; ?>
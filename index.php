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

<div class="hero mb-4">
    <span class="badge rounded-pill mb-3"><i class="bi bi-activity me-2"></i> Live Monitoring</span>
    <h3 class="mb-3">Dashboard Auto-Scaling</h3>
    <p class="mb-4">Monitor performa server real-time dan dapatkan rekomendasi intelligent untuk scaling otomatis</p>
    <div class="d-flex gap-2" style="flex-wrap: wrap;">
        <a href="simulasi.php" class="btn btn-primary d-inline-flex align-items-center">
            <i class="bi bi-plus-circle me-2"></i> Mulai Simulasi
        </a>
        <a href="riwayat.php" class="btn btn-outline-secondary d-inline-flex align-items-center">
            <i class="bi bi-clock-history me-2"></i> Lihat Riwayat
        </a>
        <a href="setup.php" class="btn btn-outline-info d-inline-flex align-items-center" target="_blank">
            <i class="bi bi-tools me-2"></i> Setup Database
        </a>
    </div>
  </div>

<div class="row mb-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm fade-in-up" style="transition-delay:.2s">
            <div class="card-body">
                <div class="d-flex align-items-start">
                    <div class="bg-primary bg-opacity-10 rounded-3 p-3 me-3 flex-shrink-0">
                        <i class="bi bi-info-circle-fill text-primary fs-3"></i>
                    </div>
                    <div class="flex-grow-1">
                        <h5 class="card-title mb-3">
                            <i class="bi bi-cpu-fill text-primary me-2"></i>Tentang Aplikasi Auto-Scaling
                        </h5>
                        <p class="card-text text-muted mb-3">
                            Aplikasi ini merupakan <strong>Sistem Pakar Auto-Scaling</strong> yang menggunakan metode <strong>Fuzzy Tsukamoto</strong> 
                            untuk memberikan rekomendasi penambahan atau pengurangan server secara otomatis berdasarkan kondisi beban sistem.
                        </p>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <h6 class="text-primary mb-2"><i class="bi bi-gear-fill me-2"></i>Parameter Input</h6>
                                <ul class="small mb-0 ps-3">
                                    <li><strong>CPU Usage (%)</strong> - Persentase penggunaan CPU server</li>
                                    <li><strong>RAM Usage (%)</strong> - Persentase penggunaan memori RAM</li>
                                    <li><strong>Request/Second</strong> - Jumlah permintaan per detik</li>
                                    <li><strong>Response Time (ms)</strong> - Waktu respons rata-rata</li>
                                    <li><strong>Error Rate (%)</strong> - Persentase tingkat error sistem</li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <h6 class="text-success mb-2"><i class="bi bi-check-circle-fill me-2"></i>Keputusan Sistem</h6>
                                <ul class="small mb-0 ps-3">
                                    <li><strong class="text-success">Kurangi Server</strong> - Beban sistem rendah, efisiensi optimal</li>
                                    <li><strong class="text-warning">Pertahankan</strong> - Beban sistem stabil, tidak perlu perubahan</li>
                                    <li><strong class="text-danger">Tambah Server</strong> - Beban sistem tinggi, perlu scale-up</li>
                                </ul>
                                <div class="mt-3 p-2 bg-light rounded">
                                    <small class="text-muted">
                                        <i class="bi bi-lightbulb-fill text-warning me-1"></i>
                                        <strong>Metode Fuzzy Tsukamoto</strong> menggunakan inferensi fuzzy dengan fungsi keanggotaan 
                                        monoton untuk menghasilkan nilai crisp sebagai dasar keputusan.
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-12 col-md-3">
        <div class="card stat-card stat-blue fade-in-up" style="cursor: pointer;" onclick="showDetail('total')">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <h6 class="mb-0">Total Simulasi</h6>
                    <i class="bi bi-speedometer2 fs-3"></i>
                </div>
                <div class="display-5 mb-2"><?= $total ?></div>
                <div class="small">Perhitungan tersimpan</div>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-3">
        <div class="card stat-card stat-green fade-in-up" style="cursor: pointer;" onclick="showDetail('cpu')">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <h6 class="mb-0">Avg CPU</h6>
                    <i class="bi bi-cpu fs-3"></i>
                </div>
                <div class="display-5 mb-2"><?= number_format($rata_cpu, 0) ?>%</div>
                <div class="small">Penggunaan rata-rata</div>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-3">
        <div class="card stat-card stat-yellow fade-in-up" style="cursor: pointer;" onclick="showDetail('response')">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <h6 class="mb-0">Avg RT</h6>
                    <i class="bi bi-clock-history fs-3"></i>
                </div>
                <div class="display-5 mb-2"><?= number_format($rata_rt, 0) ?>ms</div>
                <div class="small">Response time</div>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-3">
        <div class="card stat-card stat-red fade-in-up" style="cursor: pointer;" onclick="showDetail('error')">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <h6 class="mb-0">Avg Error</h6>
                    <i class="bi bi-exclamation-triangle fs-3"></i>
                </div>
                <div class="display-5 mb-2"><?= number_format($rata_err, 1) ?>%</div>
                <div class="small">Tingkat kesalahan</div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mt-2">
    <div class="col-12">
        <div class="card stat-card stat-purple fade-in-up" style="cursor: pointer;" onclick="showDetail('alert')">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="mb-2">Alert Kritis</h6>
                        <div class="d-flex align-items-baseline">
                            <div class="display-5 me-3"><?= $danger ?></div>
                            <span class="small">rekomendasi penambahan server</span>
                        </div>
                    </div>
                    <i class="bi bi-shield-exclamation fs-1"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Detail -->
<div class="modal fade" id="detailModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header border-bottom" style="background: linear-gradient(135deg, #f0f0f0, #e8e8e8);">
                <h5 class="modal-title text-dark" id="detailTitle"></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-dark" id="detailContent" style="max-height: 500px; overflow-y: auto;">
                <div class="text-center p-5">
                    <div class="spinner-border" style="color: #333333;" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function showDetail(type) {
        const modal = new bootstrap.Modal(document.getElementById('detailModal'));
        const titleEl = document.getElementById('detailTitle');
        const contentEl = document.getElementById('detailContent');
        
        const titles = {
            'total': 'Detail Total Simulasi',
            'cpu': 'Detail CPU Usage',
            'response': 'Detail Response Time',
            'error': 'Detail Error Rate',
            'alert': 'Detail Alert Kritis'
        };
        
        titleEl.textContent = titles[type] || 'Detail';
        contentEl.innerHTML = '<div class="text-center p-5"><div class="spinner-border text-primary"></div></div>';
        
        // Fetch data dari API
        fetch('api_detail.php?type=' + encodeURIComponent(type))
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    contentEl.innerHTML = data.html;
                } else {
                    contentEl.innerHTML = '<div class="alert alert-danger">Error: ' + data.message + '</div>';
                }
            })
            .catch(error => {
                contentEl.innerHTML = '<div class="alert alert-danger">Error loading data: ' + error.message + '</div>';
            });
        
        modal.show();
    }
</script><div class="row g-3 mt-1">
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
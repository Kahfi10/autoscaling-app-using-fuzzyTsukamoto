<?php
include 'config/database.php';
include 'includes/FuzzyTsukamoto.php'; // Panggil otak fuzzy
include 'template/header.php';
include 'template/sidebar.php';

$hasil = null;
$pesan = "";
$error = "";
$warning = "";

// Cek apakah tabel riwayat ada
$table_exists = false;
try {
    $checkTable = $koneksi->query("SELECT 1 FROM riwayat LIMIT 1");
    $table_exists = true;
} catch(Exception $e) {
    $table_exists = false;
    $warning = "⚠️ Tabel database belum ada. Buka <a href='setup.php' class='alert-link'>setup.php</a> untuk membuat tabel.";
}

if (isset($_POST['proses']) && $table_exists) {
    try {
        $cpu = floatval($_POST['cpu'] ?? 0);
        $ram = floatval($_POST['ram'] ?? 0);
        $req = intval($_POST['req'] ?? 0);
        $response_time = floatval($_POST['response_time'] ?? 0);
        $error_rate = floatval($_POST['error_rate'] ?? 0);

        // Validasi input
        if ($cpu < 0 || $cpu > 100 || $ram < 0 || $ram > 100 || $req < 0 || $response_time < 0 || $error_rate < 0 || $error_rate > 100) {
            throw new Exception("Input tidak valid. Periksa kembali nilai parameter.");
        }

        // 1. Hitung dengan 5 variabel dan detail kontribusi
        $fuzzy = new FuzzyTsukamoto();
        $detail = $fuzzy->hitungDetail($cpu, $ram, $req, $response_time, $error_rate);
        $nilai_z = $detail['hasil'];
        $kontribusi = $detail['kontribusi'];
        
        // 2. Tentukan Keputusan
        $status = ($nilai_z > 0.5) ? "Tambah Server" : "Aman";

        // 3. Simpan ke Database (5 variabel)
        $sql = "INSERT INTO riwayat (cpu, ram, req, response_time, error_rate, hasil_z, keputusan) VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $koneksi->prepare($sql);
        
        if (!$stmt->execute([$cpu, $ram, $req, $response_time, $error_rate, $nilai_z, $status])) {
            throw new Exception("Gagal menyimpan data ke database: " . implode(", ", $stmt->errorInfo()));
        }

        $pesan = "✓ Berhasil dihitung & disimpan ke database!";
        $hasil = $nilai_z;
    } catch(Exception $e) {
        $error = "❌ " . htmlspecialchars($e->getMessage());
        error_log("Simulasi Error: " . $e->getMessage());
    }
} elseif (isset($_POST['proses']) && !$table_exists) {
    $error = "❌ Tabel database belum ada. Buka setup.php untuk membuat tabel terlebih dahulu.";
}
?>

<div class="page-header">
    <h3><i class="bi bi-cpu-fill text-gradient me-2"></i>Simulasi Auto-Scaling</h3>
    <p>Jalankan simulasi untuk mendapatkan rekomendasi penambahan/pengurangan server</p>
</div>

<?php if (!empty($warning)): ?>
<div class="alert alert-warning border-0 shadow-sm mb-4 alert-dismissible fade show" role="alert">
    <i class="bi bi-exclamation-triangle me-2"></i>
    <?= $warning ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<!-- Panduan Pengisian -->
<div class="alert alert-light border-primary mb-4 fade-in-up">
    <div class="d-flex align-items-start">
        <div class="flex-grow-1">
            <h5 class="alert-heading mb-3">
                <i class="bi bi-info-circle me-2"></i>Panduan Pengisian Parameter
            </h5>
            <div class="row g-3 small">
                <div class="col-md-6">
                    <div class="mb-3">
                        <strong class="text-dark"><i class="bi bi-cpu me-1"></i>CPU Usage (%)</strong>
                        <p class="mb-1 text-dark small">Persentase penggunaan CPU server</p>
                        <ul class="mb-0 ps-3">
                            <li><span class="badge bg-dark bg-opacity-30 mb-1">0-60%</span> Normal/Rendah</li>
                            <li><span class="badge bg-dark bg-opacity-50 mb-1">60-80%</span> Sedang</li>
                            <li><span class="badge bg-dark bg-opacity-80 mb-1">80-100%</span> Tinggi</li>
                        </ul>
                    </div>
                    <div class="mb-3">
                        <strong class="text-dark"><i class="bi bi-hdd me-1"></i>RAM Usage (%)</strong>
                        <p class="mb-1 text-dark small">Persentase penggunaan memori</p>
                        <ul class="mb-0 ps-3">
                            <li><span class="badge bg-dark bg-opacity-30 mb-1">0-65%</span> Normal/Rendah</li>
                            <li><span class="badge bg-dark bg-opacity-50 mb-1">65-85%</span> Sedang</li>
                            <li><span class="badge bg-dark bg-opacity-80 mb-1">85-100%</span> Tinggi</li>
                        </ul>
                    </div>
                    <div class="mb-2">
                        <strong class="text-dark"><i class="bi bi-arrow-repeat me-1"></i>Request/Detik</strong>
                        <p class="mb-1 text-dark small">Jumlah request per detik (RPS)</p>
                        <ul class="mb-0 ps-3">
                            <li><span class="badge bg-dark bg-opacity-30 mb-1">0-3500</span> Normal/Rendah</li>
                            <li><span class="badge bg-dark bg-opacity-50 mb-1">3500-6000</span> Sedang</li>
                            <li><span class="badge bg-dark bg-opacity-80 mb-1">>6000</span> Tinggi</li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <strong class="text-dark"><i class="bi bi-clock-history me-1"></i>Response Time (ms)</strong>
                        <p class="mb-1 text-dark small">Waktu respons rata-rata sistem</p>
                        <ul class="mb-0 ps-3">
                            <li><span class="badge bg-dark bg-opacity-30 mb-1">0-500ms</span> Cepat/Normal</li>
                            <li><span class="badge bg-dark bg-opacity-50 mb-1">500-1000ms</span> Sedang</li>
                            <li><span class="badge bg-dark bg-opacity-80 mb-1">>1000ms</span> Lambat</li>
                        </ul>
                    </div>
                    <div class="mb-3">
                        <strong class="text-dark"><i class="bi bi-exclamation-triangle me-1"></i>Error Rate (%)</strong>
                        <p class="mb-1 text-dark small">Persentase tingkat error sistem</p>
                        <ul class="mb-0 ps-3">
                            <li><span class="badge bg-dark bg-opacity-30 mb-1">0-3%</span> Normal/Rendah</li>
                            <li><span class="badge bg-dark bg-opacity-50 mb-1">3-6%</span> Sedang</li>
                            <li><span class="badge bg-dark bg-opacity-80 mb-1">>6%</span> Tinggi</li>
                        </ul>
                    </div>
                    <div class="mt-3 p-2 bg-light rounded">
                        <small>
                            <strong>Tips:</strong> Masukkan nilai sesuai dengan kondisi server real-time Anda.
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
            <div class="card-header">
                <i class="bi bi-input-cursor me-2"></i>Parameter Input
            </div>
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
                            <i class="bi bi-arrow-repeat text-dark me-1"></i>Request/Detik
                        </label>
                        <input type="number" name="req" class="form-control" required min="0" step="1" placeholder="Contoh: 3333">
                        <small class="text-dark">Jumlah request per detik (RPS)</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">
                            <i class="bi bi-speedometer2 text-dark me-1"></i>Response Time (ms)
                        </label>
                        <input type="number" name="response_time" class="form-control" required min="0" step="0.01" placeholder="Contoh: 350">
                        <small class="text-dark">Waktu respons dalam milidetik</small>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">
                            <i class="bi bi-exclamation-triangle text-dark me-1"></i>Error Rate (%)
                        </label>
                        <input type="number" name="error_rate" class="form-control" required min="0" max="100" step="0.01" placeholder="Contoh: 2.5">
                        <small class="text-dark">Persentase error sistem (0-100)</small>
                    </div>
                    <button type="button" class="btn btn-primary w-100 py-3" id="submitBtn">
                        <i class="bi bi-calculator me-2"></i>Hitung & Simpan Hasil
                    </button>
                    <button type="button" class="btn btn-outline-secondary w-100 py-3 mt-2" id="testBtn">
                        <i class="bi bi-play-circle me-2"></i>Test Hitung (Tanpa Simpan)
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        let processingTimeout = null;

        // Bangun penjelasan keputusan berdasarkan nilai input
        function buildReason(cpu, ram, req, rt, err, nilaiZ) {
            const reasonsHigh = [];
            const reasonsMed = [];

            if (cpu >= 80) reasonsHigh.push(`CPU tinggi (${cpu}% ≥ 80%)`);
            else if (cpu >= 60) reasonsMed.push(`CPU sedang (${cpu}% 60–80%)`);

            if (ram >= 85) reasonsHigh.push(`RAM tinggi (${ram}% ≥ 85%)`);
            else if (ram >= 65) reasonsMed.push(`RAM sedang (${ram}% 65–85%)`);

            if (req >= 6000) reasonsHigh.push(`Traffic tinggi (${req} RPS ≥ 6000)`);
            else if (req >= 3500) reasonsMed.push(`Traffic sedang (${req} RPS 3500–6000)`);

            if (rt >= 1000) reasonsHigh.push(`Response time lambat (${rt} ms ≥ 1000 ms)`);
            else if (rt >= 500) reasonsMed.push(`Response time sedang (${rt} ms 500–1000 ms)`);

            if (err >= 6) reasonsHigh.push(`Error rate tinggi (${err}% ≥ 6%)`);
            else if (err >= 3) reasonsMed.push(`Error rate sedang (${err}% 3–6%)`);

            const perluTambah = nilaiZ > 0.5;

            if (perluTambah) {
                if (reasonsHigh.length) {
                    return `Perlu tambah server karena ${reasonsHigh.join(', ')}.` +
                        (reasonsMed.length ? ` Kondisi sedang: ${reasonsMed.join(', ')}.` : '');
                }
                if (reasonsMed.length) {
                    return `Perlu tambah server karena beberapa metrik berada di level sedang: ${reasonsMed.join(', ')}.`;
                }
                return `Perlu tambah server berdasarkan hasil perhitungan fuzzy (nilai = ${Number(nilaiZ).toFixed(2)}).`;
            }

            // Kondisi optimal
            return `Kondisi optimal karena sebagian besar metrik berada di level rendah/normal: CPU ${cpu}%, RAM ${ram}%, Request ${req} RPS, Response ${rt} ms, Error ${err}%.`;
        }

        function resetButton(buttonId = 'submitBtn') {
            const btn = document.getElementById(buttonId);
            if (btn) {
                btn.disabled = false;
                if (buttonId === 'submitBtn') {
                    btn.innerHTML = '<i class="bi bi-calculator me-2"></i>Hitung & Simpan Hasil';
                } else if (buttonId === 'testBtn') {
                    btn.innerHTML = '<i class="bi bi-play-circle me-2"></i>Test Hitung (Tanpa Simpan)';
                }
            }
            if (processingTimeout) clearTimeout(processingTimeout);
        }

        // Reset buttons on page load
        window.addEventListener('load', function() {
            resetButton('submitBtn');
            resetButton('testBtn');
        });

        // Submit button - AJAX request dengan database save
        document.getElementById('submitBtn').addEventListener('click', function(e) {
            e.preventDefault();
            
            const form = document.getElementById('simulationForm');
            const formData = new FormData(form);
            formData.append('proses', '1');

            // Ambil nilai input untuk penjelasan
            const cpu = parseFloat(formData.get('cpu') || '0');
            const ram = parseFloat(formData.get('ram') || '0');
            const req = parseFloat(formData.get('req') || '0');
            const rt  = parseFloat(formData.get('response_time') || '0');
            const err = parseFloat(formData.get('error_rate') || '0');
            
            const btn = this;
            btn.disabled = true;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Processing...';
            
            fetch('api_save.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Show success result
                    const resultDiv = document.querySelector('.col-md-7');
                    resultDiv.innerHTML = `
                        <div class="alert alert-success border-0 shadow-sm mb-3">
                            <i class="bi bi-check-circle me-2"></i>${data.message}
                        </div>
                        <div class="card border-0 shadow-lg fade-in-up">
                            <div class="card-body text-center p-5">
                                <div class="mb-4">
                                    <i class="bi bi-graph-up-arrow fs-1 text-primary mb-3 d-block"></i>
                                    <h5 class="text-muted mb-0">Hasil Perhitungan</h5>
                                </div>
                                <div class="display-2 fw-bold text-gradient mb-4">${parseFloat(data.nilai_z).toFixed(2)}</div>
                                <p class="text-muted mb-4">Unit server yang direkomendasikan</p>
                                <div class="border-top pt-4">
                                    <h4 class="${data.nilai_z > 0.5 ? 'text-danger' : 'text-success'} mb-0">
                                        ${data.nilai_z > 0.5 
                                            ? '<i class="bi bi-exclamation-triangle-fill me-2"></i>Perlu Tambah Server' 
                                            : '<i class="bi bi-check-circle-fill me-2"></i>Kondisi Optimal'}
                                    </h4>
                                </div>
                                <div class="mt-3 p-3 bg-light rounded text-start">
                                    <h6 class="mb-2"><i class="bi bi-chat-left-text me-2"></i>Alasan Keputusan</h6>
                                    <p class="mb-0 small">${buildReason(cpu, ram, req, rt, err, data.nilai_z)}</p>
                                </div>
                                
                                <!-- Kontribusi Parameter -->
                                <div class="mt-4 p-4 bg-light rounded text-start">
                                    <h6 class="mb-3 text-center"><i class="bi bi-bar-chart-fill me-2"></i>Kontribusi Setiap Parameter</h6>
                                    <div class="row g-2 small">
                                        <div class="col-6">
                                            <div class="d-flex justify-content-between align-items-center mb-2">
                                                <span><i class="bi bi-cpu text-primary me-1"></i>CPU Usage</span>
                                                <strong class="badge bg-dark">${data.kontribusi.cpu}%</strong>
                                            </div>
                                            <div class="d-flex justify-content-between align-items-center mb-2">
                                                <span><i class="bi bi-memory text-primary me-1"></i>RAM Usage</span>
                                                <strong class="badge bg-dark">${data.kontribusi.ram}%</strong>
                                            </div>
                                            <div class="d-flex justify-content-between align-items-center">
                                                <span><i class="bi bi-arrow-repeat text-primary me-1"></i>Request/s</span>
                                                <strong class="badge bg-dark">${data.kontribusi.request}%</strong>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="d-flex justify-content-between align-items-center mb-2">
                                                <span><i class="bi bi-speedometer2 text-primary me-1"></i>Response Time</span>
                                                <strong class="badge bg-dark">${data.kontribusi.response_time}%</strong>
                                            </div>
                                            <div class="d-flex justify-content-between align-items-center mb-2">
                                                <span><i class="bi bi-exclamation-triangle text-primary me-1"></i>Error Rate</span>
                                                <strong class="badge bg-dark">${data.kontribusi.error_rate}%</strong>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="text-center mt-3 pt-2 border-top">
                                        <small class="text-muted">Berdasarkan parameter yang Anda input</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    `;
                } else {
                    alert('❌ Error: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('❌ Request error: ' + error.message);
            })
            .finally(() => {
                resetButton('submitBtn');
            });
        });

        // Test button - AJAX request tanpa database
        document.getElementById('testBtn').addEventListener('click', function(e) {
            e.preventDefault();
            
            const form = document.getElementById('simulationForm');
            const formData = new FormData(form);

            // Ambil nilai input untuk penjelasan
            const cpu = parseFloat(formData.get('cpu') || '0');
            const ram = parseFloat(formData.get('ram') || '0');
            const req = parseFloat(formData.get('req') || '0');
            const rt  = parseFloat(formData.get('response_time') || '0');
            const err = parseFloat(formData.get('error_rate') || '0');
            
            const btn = this;
            btn.disabled = true;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Testing...';
            
            fetch('api_test.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Show result
                    const resultDiv = document.querySelector('.col-md-7');
                    resultDiv.innerHTML = `
                        <div class="alert alert-success border-0 shadow-sm mb-3">
                            <i class="bi bi-check-circle me-2"></i>✓ Test Calculation Success!
                        </div>
                        <div class="card border-0 shadow-lg">
                            <div class="card-body text-center p-5">
                                <div class="mb-4">
                                    <i class="bi bi-graph-up-arrow fs-1 text-primary mb-3 d-block"></i>
                                    <h5 class="text-muted mb-0">Hasil Perhitungan</h5>
                                </div>
                                <div class="display-2 fw-bold text-gradient mb-4">${parseFloat(data.nilai_z).toFixed(2)}</div>
                                <p class="text-muted mb-4">Unit server yang direkomendasikan</p>
                                <div class="border-top pt-4">
                                    <h4 class="${data.nilai_z > 0.5 ? 'text-danger' : 'text-success'} mb-0">
                                        ${data.nilai_z > 0.5 
                                            ? '<i class="bi bi-exclamation-triangle-fill me-2"></i>Perlu Tambah Server' 
                                            : '<i class="bi bi-check-circle-fill me-2"></i>Kondisi Optimal'}
                                    </h4>
                                </div>
                                <div class="mt-3 p-3 bg-light rounded text-start">
                                    <h6 class="mb-2"><i class="bi bi-chat-left-text me-2"></i>Alasan Keputusan</h6>
                                    <p class="mb-0 small">${buildReason(cpu, ram, req, rt, err, data.nilai_z)}</p>
                                </div>
                                
                                <!-- Kontribusi Parameter -->
                                <div class="mt-4 p-4 bg-light rounded text-start">
                                    <h6 class="mb-3 text-center"><i class="bi bi-bar-chart-fill me-2"></i>Kontribusi Setiap Parameter</h6>
                                    <div class="row g-2 small">
                                        <div class="col-6">
                                            <div class="d-flex justify-content-between align-items-center mb-2">
                                                <span><i class="bi bi-cpu text-primary me-1"></i>CPU Usage</span>
                                                <strong class="badge bg-dark">${data.kontribusi.cpu}%</strong>
                                            </div>
                                            <div class="d-flex justify-content-between align-items-center mb-2">
                                                <span><i class="bi bi-memory text-primary me-1"></i>RAM Usage</span>
                                                <strong class="badge bg-dark">${data.kontribusi.ram}%</strong>
                                            </div>
                                            <div class="d-flex justify-content-between align-items-center">
                                                <span><i class="bi bi-arrow-repeat text-primary me-1"></i>Request/s</span>
                                                <strong class="badge bg-dark">${data.kontribusi.request}%</strong>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="d-flex justify-content-between align-items-center mb-2">
                                                <span><i class="bi bi-speedometer2 text-primary me-1"></i>Response Time</span>
                                                <strong class="badge bg-dark">${data.kontribusi.response_time}%</strong>
                                            </div>
                                            <div class="d-flex justify-content-between align-items-center mb-2">
                                                <span><i class="bi bi-exclamation-triangle text-primary me-1"></i>Error Rate</span>
                                                <strong class="badge bg-dark">${data.kontribusi.error_rate}%</strong>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="text-center mt-3 pt-2 border-top">
                                        <small class="text-muted">Berdasarkan parameter yang Anda input</small>
                                    </div>
                                </div>
                                
                                <div class="mt-3 p-3 bg-light rounded small">
                                    <strong>Debug Info:</strong><br>
                                    CPU: ${data.cpu}% | RAM: ${data.ram}% | Request: ${data.req} RPS<br>
                                    Response: ${data.response_time}ms | Error: ${data.error_rate}%
                                </div>
                            </div>
                        </div>
                    `;
                } else {
                    alert('❌ Error: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('❌ Request error: ' + error.message);
            })
            .finally(() => {
                resetButton('testBtn');
            });
        });
    </script>

    <div class="col-md-7">
        <?php if (!empty($error)): ?>
            <div class="alert alert-danger border-0 shadow-sm mb-3 fade-in-up" role="alert">
                <i class="bi bi-exclamation-circle me-2"></i>
                <strong>Terjadi Kesalahan!</strong><br>
                <?= htmlspecialchars($error) ?>
            </div>
        <?php elseif ($hasil !== null): ?>
            <div class="alert alert-success border-0 shadow-sm mb-3 fade-in-up">
                <i class="bi bi-check-circle me-2"></i><?= $pesan ?>
            </div>
            <div class="card border-0 shadow-lg fade-in-up">
                <div class="card-body text-center p-5">
                    <div class="mb-4">
                        <i class="bi bi-graph-up-arrow fs-1 text-dark mb-3 d-block"></i>
                        <h5 class="text-dark mb-0">Hasil Perhitungan</h5>
                    </div>
                    <div class="display-2 fw-bold text-gradient mb-4"><?= number_format($hasil, 2) ?></div>
                    <p class="text-dark mb-4">Unit server yang direkomendasikan</p>
                    <div class="border-top pt-4">
                        <h4 class="<?= ($hasil > 0.5) ? 'text-danger' : 'text-success' ?> mb-0">
                            <?php if ($hasil > 0.5): ?>
                                <i class="bi bi-exclamation-triangle-fill me-2"></i>Perlu Tambah Server
                            <?php else: ?>
                                <i class="bi bi-check-circle-fill me-2"></i>Kondisi Optimal
                            <?php endif; ?>
                        </h4>
                    </div>
                    <?php
                        // Bangun penjelasan keputusan server-side
                        $reasonsHigh = [];
                        $reasonsMed  = [];
                        if ($cpu >= 80) $reasonsHigh[] = "CPU tinggi ({$cpu}% ≥ 80%)"; elseif ($cpu >= 60) $reasonsMed[] = "CPU sedang ({$cpu}% 60–80%)";
                        if ($ram >= 85) $reasonsHigh[] = "RAM tinggi ({$ram}% ≥ 85%)"; elseif ($ram >= 65) $reasonsMed[] = "RAM sedang ({$ram}% 65–85%)";
                        if ($req >= 6000) $reasonsHigh[] = "Traffic tinggi ({$req} RPS ≥ 6000)"; elseif ($req >= 3500) $reasonsMed[] = "Traffic sedang ({$req} RPS 3500–6000)";
                        if ($response_time >= 1000) $reasonsHigh[] = "Response time lambat ({$response_time} ms ≥ 1000 ms)"; elseif ($response_time >= 500) $reasonsMed[] = "Response time sedang ({$response_time} ms 500–1000 ms)";
                        if ($error_rate >= 6) $reasonsHigh[] = "Error rate tinggi ({$error_rate}% ≥ 6%)"; elseif ($error_rate >= 3) $reasonsMed[] = "Error rate sedang ({$error_rate}% 3–6%)";
                        if ($hasil > 0.5) {
                            if (!empty($reasonsHigh)) {
                                $reasonText = 'Perlu tambah server karena ' . implode(', ', $reasonsHigh) . '.';
                                if (!empty($reasonsMed)) $reasonText .= ' Kondisi sedang: ' . implode(', ', $reasonsMed) . '.';
                            } elseif (!empty($reasonsMed)) {
                                $reasonText = 'Perlu tambah server karena beberapa metrik berada di level sedang: ' . implode(', ', $reasonsMed) . '.';
                            } else {
                                $reasonText = 'Perlu tambah server berdasarkan hasil perhitungan fuzzy (nilai = ' . number_format($hasil, 2) . ').';
                            }
                        } else {
                            $reasonText = "Kondisi optimal karena sebagian besar metrik berada di level rendah/normal: CPU {$cpu}%, RAM {$ram}%, Request {$req} RPS, Response {$response_time} ms, Error {$error_rate}%.";
                        }
                    ?>
                    <div class="mt-3 p-3 bg-light rounded text-start">
                        <h6 class="mb-2"><i class="bi bi-chat-left-text me-2"></i>Alasan Keputusan</h6>
                        <p class="mb-0 small"><?= $reasonText ?></p>
                    </div>
                    
                    <!-- Bobot Penentu -->
                    <div class="mt-4 p-4 bg-light rounded text-start">
                        <h6 class="mb-3 text-center"><i class="bi bi-bar-chart-fill me-2"></i>Kontribusi Setiap Parameter</h6>
                        <div class="row g-2 small">
                            <div class="col-6">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span><i class="bi bi-cpu text-primary me-1"></i>CPU Usage</span>
                                    <strong class="badge bg-dark"><?= number_format($kontribusi['cpu'], 1) ?>%</strong>
                                </div>
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span><i class="bi bi-memory text-primary me-1"></i>RAM Usage</span>
                                    <strong class="badge bg-dark"><?= number_format($kontribusi['ram'], 1) ?>%</strong>
                                </div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span><i class="bi bi-arrow-repeat text-primary me-1"></i>Request/s</span>
                                    <strong class="badge bg-dark"><?= number_format($kontribusi['request'], 1) ?>%</strong>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span><i class="bi bi-speedometer2 text-primary me-1"></i>Response Time</span>
                                    <strong class="badge bg-dark"><?= number_format($kontribusi['response_time'], 1) ?>%</strong>
                                </div>
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span><i class="bi bi-exclamation-triangle text-primary me-1"></i>Error Rate</span>
                                    <strong class="badge bg-dark"><?= number_format($kontribusi['error_rate'], 1) ?>%</strong>
                                </div>
                            </div>
                        </div>
                        <div class="text-center mt-3 pt-2 border-top">
                            <small class="text-dark">Berdasarkan parameter yang Anda input</small>
                        </div>
                    </div>
                    
                    <!-- Debug Info -->
                    <div class="mt-3 p-3 bg-light rounded small">
                        <strong>Debug Info:</strong><br>
                        CPU: <?= $cpu ?>% | RAM: <?= $ram ?>% | Request: <?= $req ?> RPS<br>
                        Response: <?= $response_time ?>ms | Error: <?= $error_rate ?>%
                    </div>
                </div>
            </div>
        <?php else: ?>
            <div class="alert alert-info border-0 shadow-sm fade-in-up">
                <div class="d-flex align-items-center">
                    <i class="bi bi-info-circle fs-4 me-3 flex-shrink-0"></i>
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
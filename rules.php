<?php
include 'template/header.php';
include 'template/sidebar.php';
?>

<div class="page-header">
    <h3><i class="bi bi-diagram-3 text-gradient me-2"></i>Basis Aturan (Rule Base)</h3>
    <p>Dokumentasi lengkap semua rules dalam Fuzzy Tsukamoto untuk auto-scaling server</p>
</div>

<!-- 1. Membership Function Visualization -->
<div class="card border-0 shadow-sm mb-4 fade-in-up">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0"><i class="bi bi-graph-up text-white me-2"></i>1. Fungsi Keanggotaan (Membership Function)</h5>
    </div>
    <div class="card-body">
        <p class="text-muted mb-3">Setiap variabel input dibagi menjadi 3 kategori: LOW, MEDIUM, HIGH</p>
        
        <div class="row g-3">
            <!-- CPU -->
            <div class="col-lg-6">
                <h6 class="mb-3"><i class="bi bi-cpu text-primary me-2"></i>CPU Usage (%)</h6>
                <div class="border rounded p-3">
                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-1">
                            <span><strong>LOW</strong>: 35-60%</span>
                            <span class="badge bg-success">Rendah</span>
                        </div>
                        <div class="progress" style="height: 8px;">
                            <div class="progress-bar bg-success" style="width: 100%"></div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-1">
                            <span><strong>MEDIUM</strong>: 62-80%</span>
                            <span class="badge bg-warning">Sedang</span>
                        </div>
                        <div class="progress" style="height: 8px;">
                            <div class="progress-bar bg-warning" style="width: 100%"></div>
                        </div>
                    </div>
                    <div class="mb-0">
                        <div class="d-flex justify-content-between mb-1">
                            <span><strong>HIGH</strong>: 85-100%</span>
                            <span class="badge bg-danger">Tinggi</span>
                        </div>
                        <div class="progress" style="height: 8px;">
                            <div class="progress-bar bg-danger" style="width: 100%"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- RAM -->
            <div class="col-lg-6">
                <h6 class="mb-3"><i class="bi bi-memory text-primary me-2"></i>RAM Usage (%)</h6>
                <div class="border rounded p-3">
                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-1">
                            <span><strong>LOW</strong>: 35-65%</span>
                            <span class="badge bg-success">Rendah</span>
                        </div>
                        <div class="progress" style="height: 8px;">
                            <div class="progress-bar bg-success" style="width: 100%"></div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-1">
                            <span><strong>MEDIUM</strong>: 70-85%</span>
                            <span class="badge bg-warning">Sedang</span>
                        </div>
                        <div class="progress" style="height: 8px;">
                            <div class="progress-bar bg-warning" style="width: 100%"></div>
                        </div>
                    </div>
                    <div class="mb-0">
                        <div class="d-flex justify-content-between mb-1">
                            <span><strong>HIGH</strong>: 90-100%</span>
                            <span class="badge bg-danger">Tinggi</span>
                        </div>
                        <div class="progress" style="height: 8px;">
                            <div class="progress-bar bg-danger" style="width: 100%"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Request/Second -->
            <div class="col-lg-6">
                <h6 class="mb-3"><i class="bi bi-arrow-repeat text-primary me-2"></i>Request/Second (RPS)</h6>
                <div class="border rounded p-3">
                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-1">
                            <span><strong>LOW</strong>: 1500-3500 RPS</span>
                            <span class="badge bg-success">Rendah</span>
                        </div>
                        <div class="progress" style="height: 8px;">
                            <div class="progress-bar bg-success" style="width: 100%"></div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-1">
                            <span><strong>MEDIUM</strong>: 4500-6500 RPS</span>
                            <span class="badge bg-warning">Sedang</span>
                        </div>
                        <div class="progress" style="height: 8px;">
                            <div class="progress-bar bg-warning" style="width: 100%"></div>
                        </div>
                    </div>
                    <div class="mb-0">
                        <div class="d-flex justify-content-between mb-1">
                            <span><strong>HIGH</strong>: 8000+ RPS</span>
                            <span class="badge bg-danger">Tinggi</span>
                        </div>
                        <div class="progress" style="height: 8px;">
                            <div class="progress-bar bg-danger" style="width: 100%"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Response Time -->
            <div class="col-lg-6">
                <h6 class="mb-3"><i class="bi bi-speedometer2 text-primary me-2"></i>Response Time (ms)</h6>
                <div class="border rounded p-3">
                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-1">
                            <span><strong>LOW</strong>: 200-500ms</span>
                            <span class="badge bg-success">Cepat</span>
                        </div>
                        <div class="progress" style="height: 8px;">
                            <div class="progress-bar bg-success" style="width: 100%"></div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-1">
                            <span><strong>MEDIUM</strong>: 800-1500ms</span>
                            <span class="badge bg-warning">Sedang</span>
                        </div>
                        <div class="progress" style="height: 8px;">
                            <div class="progress-bar bg-warning" style="width: 100%"></div>
                        </div>
                    </div>
                    <div class="mb-0">
                        <div class="d-flex justify-content-between mb-1">
                            <span><strong>HIGH</strong>: 1200-2500ms</span>
                            <span class="badge bg-danger">Lambat</span>
                        </div>
                        <div class="progress" style="height: 8px;">
                            <div class="progress-bar bg-danger" style="width: 100%"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Error Rate -->
            <div class="col-lg-6">
                <h6 class="mb-3"><i class="bi bi-exclamation-triangle text-primary me-2"></i>Error Rate (%)</h6>
                <div class="border rounded p-3">
                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-1">
                            <span><strong>LOW</strong>: 1-3%</span>
                            <span class="badge bg-success">Baik</span>
                        </div>
                        <div class="progress" style="height: 8px;">
                            <div class="progress-bar bg-success" style="width: 100%"></div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-1">
                            <span><strong>MEDIUM</strong>: 2-8%</span>
                            <span class="badge bg-warning">Sedang</span>
                        </div>
                        <div class="progress" style="height: 8px;">
                            <div class="progress-bar bg-warning" style="width: 100%"></div>
                        </div>
                    </div>
                    <div class="mb-0">
                        <div class="d-flex justify-content-between mb-1">
                            <span><strong>HIGH</strong>: 6-12%</span>
                            <span class="badge bg-danger">Kritis</span>
                        </div>
                        <div class="progress" style="height: 8px;">
                            <div class="progress-bar bg-danger" style="width: 100%"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- 2. Basis Aturan -->
<div class="card border-0 shadow-sm mb-4 fade-in-up">
    <div class="card-header bg-success text-white">
        <h5 class="mb-0"><i class="bi bi-list-check text-white me-2"></i>2. Basis Aturan (Rule Base)</h5>
    </div>
    <div class="card-body">
        <p class="text-muted mb-4">Logika: IF - AND - THEN menggunakan weighted aggregation</p>
        
        <div class="row g-3">
            <!-- TIER 1 -->
            <div class="col-lg-12">
                <div class="border-start border-success border-5 ps-3 mb-3">
                    <h6 class="text-success mb-2"><i class="bi bi-stars me-2"></i>TIER 1: Kondisi Aman (0-2 Server)</h6>
                </div>
                
                <div class="mb-3 p-3 bg-light rounded">
                    <div class="d-flex align-items-start">
                        <span class="badge bg-success me-2 mt-1">R1</span>
                        <div>
                            <strong>Dominasi LOW - Sistem sangat ringan</strong>
                            <p class="text-muted mb-1 small">IF LOW Score > 0.5 THEN Server = 0.2-0.5</p>
                            <small class="text-secondary">Bobot: Semua metrik mayoritas di level rendah, sistem sangat ringan, minimal/tanpa server tambahan</small>
                        </div>
                    </div>
                </div>

                <div class="mb-3 p-3 bg-light rounded">
                    <div class="d-flex align-items-start">
                        <span class="badge bg-success me-2 mt-1">R1B</span>
                        <div>
                            <strong>Kondisi Normal</strong>
                            <p class="text-muted mb-1 small">IF LOW Score > 0.4 AND MEDIUM Score < 0.4 AND HIGH Score < 0.3 THEN Server = 0.5</p>
                            <small class="text-secondary">Bobot: Kondisi normal/stabil, tidak ada metrik yang mengkhawatirkan</small>
                        </div>
                    </div>
                </div>

                <div class="mb-3 p-3 bg-light rounded">
                    <div class="d-flex align-items-start">
                        <span class="badge bg-success me-2 mt-1">R2</span>
                        <div>
                            <strong>LOW-MEDIUM Transition</strong>
                            <p class="text-muted mb-1 small">IF LOW Score > 0.3 AND MEDIUM Score > 0.3 AND HIGH Score < 0.3 THEN Server = 1.2-1.7</p>
                            <small class="text-secondary">Bobot: Transisi dari beban rendah ke sedang, mulai butuh skalabilitas</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- TIER 2 -->
            <div class="col-lg-12">
                <div class="border-start border-warning border-5 ps-3 mb-3">
                    <h6 class="text-warning mb-2"><i class="bi bi-stars me-2"></i>TIER 2: Kondisi Moderat (2-5 Server)</h6>
                </div>
                
                <div class="mb-3 p-3 bg-light rounded">
                    <div class="d-flex align-items-start">
                        <span class="badge bg-warning text-dark me-2 mt-1">R3</span>
                        <div>
                            <strong>Dominasi MEDIUM - Beban normal</strong>
                            <p class="text-muted mb-1 small">IF MEDIUM Score > 0.5 THEN Server = 2.5-4</p>
                            <small class="text-secondary">Bobot: Beban sistem normal, perlu 2-4 server untuk optimal</small>
                        </div>
                    </div>
                </div>

                <div class="mb-3 p-3 bg-light rounded">
                    <div class="d-flex align-items-start">
                        <span class="badge bg-warning text-dark me-2 mt-1">R4</span>
                        <div>
                            <strong>MEDIUM dengan pengaruh HIGH</strong>
                            <p class="text-muted mb-1 small">IF MEDIUM Score > 0.3 AND HIGH Score > 0.2 THEN Server = 3.5-5</p>
                            <small class="text-secondary">Bobot: Beban mulai tinggi, transisi ke tier 3, perlu 3-5 server</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- TIER 3 -->
            <div class="col-lg-12">
                <div class="border-start border-info border-5 ps-3 mb-3">
                    <h6 class="text-info mb-2"><i class="bi bi-stars me-2"></i>TIER 3: Kondisi Tinggi (5-7 Server)</h6>
                </div>
                
                <div class="mb-3 p-3 bg-light rounded">
                    <div class="d-flex align-items-start">
                        <span class="badge bg-info me-2 mt-1">R5</span>
                        <div>
                            <strong>HIGH mulai dominan</strong>
                            <p class="text-muted mb-1 small">IF HIGH Score > 0.4 THEN Server = 5-7</p>
                            <small class="text-secondary">Bobot: Beban tinggi, perlu scale up ke 5-7 server</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- TIER 4 -->
            <div class="col-lg-12">
                <div class="border-start border-danger border-5 ps-3 mb-3">
                    <h6 class="text-danger mb-2"><i class="bi bi-stars me-2"></i>TIER 4: Kondisi Kritis (7-10 Server)</h6>
                </div>
                
                <div class="mb-3 p-3 bg-light rounded">
                    <div class="d-flex align-items-start">
                        <span class="badge bg-danger me-2 mt-1">R6</span>
                        <div>
                            <strong>Dominasi HIGH - Sistem overload</strong>
                            <p class="text-muted mb-1 small">IF HIGH Score > 0.7 THEN Server = 7.5-10</p>
                            <small class="text-secondary">Bobot: Sistem overload, urgent scale up ke 7-10 server</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- SPECIAL RULES -->
            <div class="col-lg-12">
                <div class="border-start border-danger border-5 ps-3 mb-3">
                    <h6 class="text-danger mb-2"><i class="bi bi-exclamation-triangle-fill me-2"></i>SPECIAL RULES: Penanganan Kondisi Kritis</h6>
                </div>
                
                <div class="mb-3 p-3 bg-light rounded">
                    <div class="d-flex align-items-start">
                        <span class="badge bg-danger me-2 mt-1">R7</span>
                        <div>
                            <strong>Error Rate Tinggi (Emergency Rule)</strong>
                            <p class="text-muted mb-1 small">IF Error Rate HIGH > 0.6 AND Error Rate ≥ 6% THEN Server = 6-8.5</p>
                            <small class="text-secondary">Bobot: Error rate kritis (≥6%), butuh immediate scale up untuk stabilitas sistem</small>
                        </div>
                    </div>
                </div>

                <div class="mb-3 p-3 bg-light rounded">
                    <div class="d-flex align-items-start">
                        <span class="badge bg-danger me-2 mt-1">R8</span>
                        <div>
                            <strong>Response Time Sangat Tinggi (Performance Emergency)</strong>
                            <p class="text-muted mb-1 small">IF Response Time HIGH > 0.7 AND Response Time > 1200ms THEN Server = 5.5-8</p>
                            <small class="text-secondary">Bobot: Performance kritis (>1200ms), user experience terganggu, perlu urgent resource increase</small>
                        </div>
                    </div>
                </div>

                <div class="mb-3 p-3 bg-light rounded">
                    <div class="d-flex align-items-start">
                        <span class="badge bg-danger me-2 mt-1">R9</span>
                        <div>
                            <strong>Traffic Spike (Request Tinggi, Resource OK)</strong>
                            <p class="text-muted mb-1 small">IF Request HIGH > 0.7 AND CPU LOW > 0.4 THEN Server = 3.5-5</p>
                            <small class="text-secondary">Bobot: Traffic spike signifikan tapi CPU masih rendah, perlu preemptive scaling sebelum resource saturated</small>
                        </div>
                    </div>
                </div>

                <div class="mb-0 p-3 bg-light rounded">
                    <div class="d-flex align-items-start">
                        <span class="badge bg-danger me-2 mt-1">R10</span>
                        <div>
                            <strong>Resource Bottleneck (CPU/RAM Tinggi, Request Rendah)</strong>
                            <p class="text-muted mb-1 small">IF (CPU HIGH > 0.5 OR RAM HIGH > 0.5) AND Request LOW > 0.4 THEN Server = 4.5-6</p>
                            <small class="text-secondary">Bobot: Ada bottleneck di CPU/RAM tertentu meski traffic rendah, indikasi inefficiency atau memory leak</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- 3. Proses Inferensi -->
<div class="card border-0 shadow-sm mb-4 fade-in-up">
    <div class="card-header text-white" style="background: linear-gradient(135deg, #404040, #2a2a2a);">
        <h5 class="mb-0"><i class="bi bi-diagram-2 text-white me-2"></i>3. Proses Inferensi & Defuzzifikasi</h5>
    </div>
    <div class="card-body">
        <div class="row g-3">
            <div class="col-lg-6">
                <h6 class="mb-3">Tahap Inferensi</h6>
                <ol class="text-muted small">
                    <li>Hitung derajat keanggotaan (μ) untuk setiap variabel input pada setiap kategori (LOW, MEDIUM, HIGH)</li>
                    <li>Aplikasikan setiap rule dengan operasi AND menggunakan weighted aggregation</li>
                    <li>Hitung α-cut (bobot) untuk setiap rule yang terpicu</li>
                    <li>Tentukan nilai crisp output (z) untuk setiap rule</li>
                </ol>
            </div>
            <div class="col-lg-6">
                <h6 class="mb-3">Tahap Defuzzifikasi</h6>
                <ol class="text-muted small">
                    <li>Hitung Weighted Average dari semua rule yang terpicu</li>
                    <li>Formula: <code>Z = Σ(α × z) / Σα</code></li>
                    <li>Hasil akhir adalah nilai server yang direkomendasikan (0-10)</li>
                    <li>Jika Z > 0.5 → Rekomendasi "Tambah Server"</li>
                    <li>Jika Z ≤ 0.5 → Rekomendasi "Sistem Aman"</li>
                </ol>
            </div>
        </div>

        <div class="mt-3 p-3 bg-light bg-opacity-15 rounded border-start border-dark border-5">
            <h6 class="text-dark mb-2"><i class="bi bi-lightbulb-fill me-2"></i>Weighted Aggregation</h6>
            <p class="mb-2 small text-muted">Sistem menggunakan <strong>weighted geometric mean</strong> untuk menghindari bias terhadap satu variabel:</p>
            <code class="bg-light p-2 rounded d-block mb-2 small">Product = ∏(value^weight)</code>
            <p class="small text-muted mb-0">Ini memastikan semua 5 variabel berkontribusi seimbang dalam keputusan akhir</p>
        </div>
    </div>
</div>

<!-- 4. Bobot Variabel -->
<div class="card border-0 shadow-sm fade-in-up">
    <div class="card-header text-white" style="background: linear-gradient(135deg, #505050, #353535);">
        <h5 class="mb-0"><i class="bi bi-percent text-white me-2"></i>4. Bobot Setiap Variabel</h5>
    </div>
    <div class="card-body">
        <p class="text-muted mb-3">Setiap variabel memiliki bobot dalam aggregate calculation (Total = 1.0)</p>
        
        <div class="row g-3">
            <div class="col-lg-6">
                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-2">
                        <span><strong>CPU Usage</strong></span>
                        <span class="badge bg-dark">25%</span>
                    </div>
                    <div class="progress" style="height: 20px;">
                        <div class="progress-bar" style="width: 25%; background-color: #404040;">25%</div>
                    </div>
                </div>

                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-2">
                        <span><strong>RAM Usage</strong></span>
                        <span class="badge bg-dark">20%</span>
                    </div>
                    <div class="progress" style="height: 20px;">
                        <div class="progress-bar" style="width: 20%; background-color: #505050;">20%</div>
                    </div>
                </div>

                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-2">
                        <span><strong>Request/Second</strong></span>
                        <span class="badge bg-dark">25%</span>
                    </div>
                    <div class="progress" style="height: 20px;">
                        <div class="progress-bar" style="width: 25%; background-color: #404040;">25%</div>
                    </div>
                </div>

                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-2">
                        <span><strong>Response Time</strong></span>
                        <span class="badge bg-dark">20%</span>
                    </div>
                    <div class="progress" style="height: 20px;">
                        <div class="progress-bar" style="width: 20%; background-color: #505050;">20%</div>
                    </div>
                </div>

                <div class="mb-0">
                    <div class="d-flex justify-content-between mb-2">
                        <span><strong>Error Rate</strong></span>
                        <span class="badge bg-dark">10%</span>
                    </div>
                    <div class="progress" style="height: 20px;">
                        <div class="progress-bar" style="width: 10%; background-color: #2a2a2a;">10%</div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="p-3 bg-light rounded mb-3">
                    <h6>Penjelasan Bobot</h6>
                    <ul class="small text-muted mb-0 ps-3">
                        <li><strong>CPU (25%)</strong> - Resource critical, perlu monitoring ketat</li>
                        <li><strong>RAM (20%)</strong> - Penting tapi less critical daripada CPU</li>
                        <li><strong>Request (25%)</strong> - Traffic indicator, sama penting dengan CPU</li>
                        <li><strong>Response Time (20%)</strong> - User experience indicator</li>
                        <li><strong>Error Rate (10%)</strong> - Quality metric, tapi paling urgent jika tinggi</li>
                    </ul>
                </div>

            </div>
        </div>
    </div>
</div>

<?php include 'template/footer.php'; ?>

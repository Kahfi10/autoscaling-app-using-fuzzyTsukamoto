<?php
include 'template/header.php';
include 'template/sidebar.php';
?>

<div class="page-header">
    <h3><i class="bi bi-book-fill text-gradient me-2"></i>Panduan & Basis Pengetahuan</h3>
    <p>Dokumentasi lengkap cara penggunaan dan logika Fuzzy Tsukamoto yang digunakan</p>
</div>

<div class="row g-4">
    <!-- Left Column -->
    <div class="col-lg-6">
        <!-- Cara Penggunaan -->
        <div class="card border-0 shadow-sm mb-4 fade-in-up">
            <div class="card-header text-white" style="background: linear-gradient(135deg, #2a2a2a 0%, #1a1a1a 100%);">
                <h5 class="mb-0"><i class="bi bi-download me-2"></i>Cara Penggunaan Aplikasi</h5>
            </div>
            <div class="card-body">
                <div class="d-flex mb-4 align-items-start">
                    <div class="bg-secondary bg-opacity-20 rounded-circle p-3 me-3 flex-shrink-0" style="min-width: 60px; display: flex; align-items: center; justify-content: center;">
                        <i class="bi bi-1-circle-fill text-dark fs-4"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-2">Input Data</h6>
                        <p class="text-dark mb-0 small">Masuk ke menu <a href="simulasi.php" class="text-decoration-none text-dark">Simulasi</a>. Masukkan nilai CPU (%), RAM (%), Request/Detik, Response Time (ms), dan Error Rate (%) sesuai kondisi server saat ini.</p>
                    </div>
                </div>
                
                <div class="d-flex mb-4 align-items-start">
                    <div class="bg-secondary bg-opacity-20 rounded-circle p-3 me-3 flex-shrink-0" style="min-width: 60px; display: flex; align-items: center; justify-content: center;">
                        <i class="bi bi-2-circle-fill text-dark fs-4"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-2">Proses Hitung</h6>
                        <p class="text-dark mb-0 small">Klik tombol "Hitung & Simpan". Sistem akan memproses menggunakan algoritma Fuzzy Tsukamoto dengan weighted aggregation di backend.</p>
                    </div>
                </div>
                
                <div class="d-flex mb-4 align-items-start">
                    <div class="bg-secondary bg-opacity-20 rounded-circle p-3 me-3 flex-shrink-0" style="min-width: 60px; display: flex; align-items: center; justify-content: center;">
                        <i class="bi bi-3-circle-fill text-dark fs-4"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-2">Lihat Keputusan</h6>
                        <p class="text-dark mb-0 small">Sistem akan menampilkan rekomendasi jumlah server yang harus ditambah/kurangi (Output Crisp) dan status (Optimal/Scale Up).</p>
                    </div>
                </div>
                
                <div class="d-flex mb-0 align-items-start">
                    <div class="bg-secondary bg-opacity-20 rounded-circle p-3 me-3 flex-shrink-0" style="min-width: 60px; display: flex; align-items: center; justify-content: center;">
                        <i class="bi bi-4-circle-fill text-dark fs-4"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-2">Cek Riwayat</h6>
                        <p class="text-dark mb-0 small">Semua hasil perhitungan otomatis disimpan. Anda bisa melihat atau menghapusnya di menu <a href="riwayat.php" class="text-decoration-none text-dark">Data History</a>.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tentang Aplikasi -->
        <div class="card border-0 shadow-sm fade-in-up">
            <div class="card-header text-white" style="background: linear-gradient(135deg, #404040, #2a2a2a);">
                <h5 class="mb-0"><i class="bi bi-info-circle me-2"></i>Tentang Aplikasi</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <p class="mb-2">Aplikasi ini dirancang sebagai simulasi <strong>Sistem Pendukung Keputusan (SPK)</strong> untuk manajemen infrastruktur server dengan auto-scaling intelligent.</p>
                </div>
                
                <div class="row g-3 mb-4">
                    <div class="col-6">
                        <div class="p-3 bg-light rounded border border-2 border-dark">
                            <small class="text-secondary d-block mb-2 fw-bold">Metode</small>
                            <strong class="text-dark d-block">Fuzzy Logic<br>Tsukamoto</strong>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-3 bg-light rounded border border-2 border-dark">
                            <small class="text-secondary d-block mb-2 fw-bold">Input</small>
                            <strong class="text-dark d-block">5 Variabel</strong>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-3 bg-light rounded border border-2 border-dark">
                            <small class="text-secondary d-block mb-2 fw-bold">Output</small>
                            <strong class="text-dark d-block">Server<br>Scaling</strong>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-3 bg-light rounded border border-2 border-dark">
                            <small class="text-secondary d-block mb-2 fw-bold">Agregasi</small>
                            <strong class="text-dark d-block">Weighted<br>Geometric</strong>
                        </div>
                    </div>
                </div>

                <div class="mt-4 p-4 bg-secondary bg-opacity-15 rounded border border-2 border-dark">
                    <h6 class="mb-3 fw-bold text-dark"><i class="bi bi-gear-fill me-2"></i>Fitur Utama</h6>
                    <ul class="mb-0 small ps-3">
                        <li class="mb-2"><strong>Multi-variabel analysis</strong> (CPU, RAM, Request, RT, Error)</li>
                        <li class="mb-2"><strong>Weighted aggregation</strong> untuk hasil yang seimbang</li>
                        <li class="mb-2"><strong>Real-time monitoring</strong> & recommendation</li>
                        <li><strong>Historical data tracking</strong> & analytics</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Right Column -->
    <div class="col-lg-6">
        <!-- Variabel & Himpunan Fuzzy -->
        <div class="card border-0 shadow-sm mb-4 fade-in-up">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-diagram-3 me-2 text-dark"></i>1. Variabel & Himpunan Fuzzy</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead style="background: linear-gradient(135deg, #f0f0f0, #e8e8e8);">
                            <tr>
                                <th class="fw-bold">Variabel</th>
                                <th class="fw-bold">Semesta</th>
                                <th class="fw-bold">Himpunan (Range)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><strong class="text-dark">CPU</strong></td>
                                <td><code>0 - 100%</code></td>
                                <td>
                                    <span class="badge bg-secondary me-1">Aman (0-80)</span><br>
                                    <span class="badge bg-dark">Beban (40-100)</span>
                                </td>
                            </tr>
                            <tr>
                                <td><strong class="text-dark">RAM</strong></td>
                                <td><code>0 - 100%</code></td>
                                <td>
                                    <span class="badge bg-secondary me-1">Aman (0-70)</span><br>
                                    <span class="badge bg-dark">Beban (30-100)</span>
                                </td>
                            </tr>
                            <tr>
                                <td><strong class="text-dark">Request</strong></td>
                                <td><code>0 - 5000+</code></td>
                                <td>
                                    <span class="badge bg-secondary me-1">Sepi (0-4000)</span><br>
                                    <span class="badge bg-dark">Padat (1000-5000)</span>
                                </td>
                            </tr>
                            <tr>
                                <td><strong class="text-dark">Response Time</strong></td>
                                <td><code>0 - 3000+ ms</code></td>
                                <td>
                                    <span class="badge bg-secondary me-1">Cepat (0-500)</span><br>
                                    <span class="badge bg-secondary me-1">Sedang (400-1500)</span><br>
                                    <span class="badge bg-dark">Lambat (1200-2500)</span>
                                </td>
                            </tr>
                            <tr>
                                <td><strong class="text-dark">Error Rate</strong></td>
                                <td><code>0 - 100%</code></td>
                                <td>
                                    <span class="badge bg-secondary me-1">Rendah (0-3)</span><br>
                                    <span class="badge bg-secondary me-1">Sedang (2-8)</span><br>
                                    <span class="badge bg-dark">Tinggi (6-12)</span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Basis Aturan -->
        <div class="card border-0 shadow-sm fade-in-up">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-cpu me-2 text-dark"></i>2. Basis Aturan (Rule Base)</h5>
            </div>
            <div class="card-body">
                <div class="alert alert-light border-start border-dark border-4 mb-4">
                    <i class="bi bi-lightbulb-fill text-dark me-2"></i>
                    <strong>Logika:</strong> IF - AND - THEN menggunakan weighted aggregation
                </div>

                <div class="mb-3 p-3 border-start border-dark border-3 bg-light rounded">
                    <div class="d-flex align-items-start">
                        <span class="badge bg-dark me-2">R1</span>
                        <div class="flex-grow-1">
                            <strong>IF</strong> CPU Aman <strong>AND</strong> RAM Aman <strong>AND</strong> Req Sepi<br>
                            <i class="bi bi-arrow-return-right text-dark ms-2"></i> <strong>THEN</strong> Tambah <span class="badge bg-secondary">0 Server</span>
                        </div>
                    </div>
                </div>

                <div class="mb-3 p-3 border-start border-dark border-3 bg-light rounded">
                    <div class="d-flex align-items-start">
                        <span class="badge bg-dark me-2">R2</span>
                        <div class="flex-grow-1">
                            <strong>IF</strong> CPU Beban <strong>AND</strong> RAM Aman <strong>AND</strong> Req Sepi<br>
                            <i class="bi bi-arrow-return-right text-dark ms-2"></i> <strong>THEN</strong> Tambah <span class="badge bg-secondary">2 Server</span>
                        </div>
                    </div>
                </div>

                <div class="mb-3 p-3 border-start border-dark border-3 bg-light rounded">
                    <div class="d-flex align-items-start">
                        <span class="badge bg-dark me-2">R3</span>
                        <div class="flex-grow-1">
                            <strong>IF</strong> Request Padat (Tanpa peduli resource)<br>
                            <i class="bi bi-arrow-return-right text-dark ms-2"></i> <strong>THEN</strong> Tambah <span class="badge bg-secondary">5 Server</span>
                        </div>
                    </div>
                </div>

                <div class="mb-3 p-3 border-start border-dark border-3 bg-light rounded">
                    <div class="d-flex align-items-start">
                        <span class="badge bg-dark me-2">R4</span>
                        <div class="flex-grow-1">
                            <strong>IF</strong> CPU Beban <strong>AND</strong> RAM Beban <strong>AND</strong> Req Padat<br>
                            <i class="bi bi-arrow-return-right text-dark ms-2"></i> <strong>THEN</strong> Tambah <span class="badge bg-dark">10 Server</span> <span class="badge bg-secondary">Critical</span>
                        </div>
                    </div>
                </div>

                <div class="alert alert-light border-start border-dark border-4 mb-0">
                    <i class="bi bi-info-circle me-2 text-dark"></i>
                    <small><strong>Catatan:</strong> Sistem menggunakan 10+ rules dengan weighted aggregation untuk hasil yang lebih akurat dan tidak bias terhadap satu variabel.</small>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Additional Info Section -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm fade-in-up">
            <div class="card-body p-4">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h5 class="mb-2"><i class="bi bi-stars text-dark me-2"></i>Keunggulan Metode Fuzzy Tsukamoto</h5>
                        <p class="text-muted mb-0">Metode ini menggunakan inferensi fuzzy dengan fungsi keanggotaan monoton untuk menghasilkan nilai crisp yang akurat. Dengan weighted geometric aggregation, sistem dapat memberikan rekomendasi yang seimbang tanpa bias terhadap satu variabel tertentu.</p>
                    </div>
                    <div class="col-md-4 text-center">
                        <div class="bg-dark bg-opacity-10 rounded-3 p-4 d-inline-block">
                            <i class="bi bi-graph-up-arrow text-dark" style="font-size: 3rem;"></i>
                            <p class="mb-0 mt-2 fw-bold text-dark">Intelligent Scaling</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'template/footer.php'; ?>
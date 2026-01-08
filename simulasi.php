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

<h3>🧮 Simulasi Auto-Scaling</h3>
<hr>

<div class="row">
    <div class="col-md-5">
        <div class="card shadow-sm">
            <div class="card-header bg-white">Input Parameter</div>
            <div class="card-body">
                <form method="POST">
                    <div class="mb-3">
                        <label>CPU Usage (%)</label>
                        <input type="number" name="cpu" class="form-control" required min="0" max="100">
                    </div>
                    <div class="mb-3">
                        <label>RAM Usage (%)</label>
                        <input type="number" name="ram" class="form-control" required min="0" max="100">
                    </div>
                    <div class="mb-3">
                        <label>Request / Detik</label>
                        <input type="number" name="req" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Response Time (ms)</label>
                        <input type="number" name="response_time" class="form-control" required min="0" step="0.01" placeholder="cth: 350">
                    </div>
                    <div class="mb-3">
                        <label>Error Rate (%)</label>
                        <input type="number" name="error_rate" class="form-control" required min="0" max="100" step="0.01" placeholder="cth: 2.5">
                    </div>
                    <button type="submit" name="proses" class="btn btn-primary w-100">Hitung & Simpan</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-7">
        <?php if ($hasil !== null): ?>
            <div class="alert alert-success"><?= $pesan ?></div>
            <div class="card text-center border-primary">
                <div class="card-body">
                    <h5>Hasil Rekomendasi</h5>
                    <h1 class="display-3 fw-bold text-primary"><?= number_format($hasil, 2) ?></h1>
                    <p>Unit Server Baru</p>
                    <hr>
                    <h3 class="<?= ($hasil > 0.5) ? 'text-danger' : 'text-success' ?>">
                        <?= ($hasil > 0.5) ? "⚠️ PERLU TAMBAH SERVER" : "✅ KONDISI AMAN" ?>
                    </h3>
                </div>
            </div>
        <?php else: ?>
            <div class="alert alert-info">Silakan masukkan data untuk memulai simulasi.</div>
        <?php endif; ?>
    </div>
</div>

<?php include 'template/footer.php'; ?>
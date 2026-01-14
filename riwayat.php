<?php
include 'config/database.php';
include 'template/header.php';
include 'template/sidebar.php';

// Fitur Hapus
if(isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $koneksi->query("DELETE FROM riwayat WHERE id = $id");
    echo "<script>alert('Data dihapus'); window.location='riwayat.php';</script>";
}

$data = $koneksi->query("SELECT * FROM riwayat ORDER BY id DESC");
?>

<div class="page-header">
    <h3><i class="bi bi-database-fill text-gradient me-2"></i>Riwayat Perhitungan</h3>
    <p>Histori lengkap dari semua simulasi yang telah dijalankan</p>
</div>

<div class="card border-0 shadow-sm fade-in-up">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th><i class="bi bi-clock me-1"></i> Waktu</th>
                        <th><i class="bi bi-cpu me-1"></i> CPU</th>
                        <th><i class="bi bi-memory me-1"></i> RAM</th>
                        <th><i class="bi bi-arrow-repeat me-1"></i> Req/s</th>
                        <th><i class="bi bi-speedometer me-1"></i> RT</th>
                        <th><i class="bi bi-exclamation-triangle me-1"></i> Err</th>
                        <th><i class="bi bi-calculator me-1"></i> Hasil</th>
                        <th><i class="bi bi-flag me-1"></i> Status</th>
                        <th><i class="bi bi-gear me-1"></i> Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $data->fetch(PDO::FETCH_ASSOC)): ?>
                    <tr>
                        <td class="fw-medium"><?= date('d/m/Y H:i', strtotime($row['tanggal'])) ?></td>
                        <td><span class="badge bg-dark bg-opacity-50 text-light"><?= $row['cpu'] ?>%</span></td>
                        <td><span class="badge bg-dark bg-opacity-50 text-light"><?= $row['ram'] ?>%</span></td>
                        <td class="fw-medium text-dark"><?= number_format($row['req']) ?></td>
                        <td class="fw-medium text-dark"><?= number_format($row['response_time'], 0) ?>ms</td>
                        <td class="fw-medium text-dark"><?= number_format($row['error_rate'], 2) ?>%</td>
                        <td class="fw-bold text-dark"><?= number_format($row['hasil_z'], 2) ?></td>
                        <td>
                            <?php if($row['keputusan'] == 'Aman'): ?>
                                <span class="badge bg-dark"><i class="bi bi-check-circle me-1"></i>Optimal</span>
                            <?php else: ?>
                                <span class="badge bg-dark"><i class="bi bi-exclamation-triangle me-1"></i>Scale Up</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="?hapus=<?= $row['id'] ?>" class="btn btn-sm btn-dark" onclick="return confirm('Yakin ingin menghapus data ini?')">
                                <i class="bi bi-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'template/footer.php'; ?>
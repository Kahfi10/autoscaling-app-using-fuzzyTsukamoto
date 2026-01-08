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

<h3>📂 Riwayat Perhitungan</h3>
<p>Data tersimpan dalam database.</p>
<hr>

<div class="card shadow-sm">
    <div class="card-body">
        <table class="table table-bordered table-hover">
            <thead class="table-dark">
                <tr>
                    <th>Waktu</th>
                    <th>CPU(%)</th>
                    <th>RAM(%)</th>
                    <th>Req/s</th>
                    <th>RT(ms)</th>
                    <th>Err(%)</th>
                    <th>Hasil (Z)</th>
                    <th>Keputusan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $data->fetch(PDO::FETCH_ASSOC)): ?>
                <tr>
                    <td><?= $row['tanggal'] ?></td>
                    <td><?= $row['cpu'] ?>%</td>
                    <td><?= $row['ram'] ?>%</td>
                    <td><?= $row['req'] ?></td>
                    <td><?= number_format($row['response_time'], 1) ?></td>
                    <td><?= number_format($row['error_rate'], 2) ?>%</td>
                    <td class="fw-bold"><?= number_format($row['hasil_z'], 2) ?></td>
                    <td>
                        <?php if($row['keputusan'] == 'Aman'): ?>
                            <span class="badge bg-success">Aman</span>
                        <?php else: ?>
                            <span class="badge bg-danger">Tambah Server</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <a href="?hapus=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus?')">Hapus</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'template/footer.php'; ?>
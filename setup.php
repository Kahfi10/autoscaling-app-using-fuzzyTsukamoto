<?php
include 'config/database.php';

try {
    // Periksa apakah tabel riwayat sudah ada
    $checkTable = $koneksi->query("SHOW TABLES LIKE 'riwayat'");
    
    if ($checkTable->rowCount() == 0) {
        // Buat tabel jika belum ada
        $sql = "CREATE TABLE riwayat (
            id INT AUTO_INCREMENT PRIMARY KEY,
            cpu DECIMAL(5,2) NOT NULL,
            ram DECIMAL(5,2) NOT NULL,
            req INT NOT NULL,
            response_time DECIMAL(8,2) NOT NULL DEFAULT 0,
            error_rate DECIMAL(5,2) NOT NULL DEFAULT 0,
            hasil_z DECIMAL(8,2) NOT NULL,
            keputusan VARCHAR(50) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )";
        $koneksi->exec($sql);
        echo "<div class='alert alert-success'>✓ Tabel 'riwayat' berhasil dibuat!</div>";
    } else {
        echo "<div class='alert alert-info'>✓ Tabel 'riwayat' sudah ada.</div>";
    }
    
    // Verifikasi kolom
    $columns = $koneksi->query("DESCRIBE riwayat");
    echo "<div class='card mt-3'><div class='card-body'>";
    echo "<h5>Struktur Tabel Riwayat:</h5>";
    echo "<table class='table table-sm'>";
    echo "<thead><tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th></tr></thead>";
    echo "<tbody>";
    foreach ($columns as $col) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($col['Field']) . "</td>";
        echo "<td>" . htmlspecialchars($col['Type']) . "</td>";
        echo "<td>" . htmlspecialchars($col['Null']) . "</td>";
        echo "<td>" . htmlspecialchars($col['Key']) . "</td>";
        echo "<td>" . htmlspecialchars($col['Default'] ?? '-') . "</td>";
        echo "</tr>";
    }
    echo "</tbody></table>";
    echo "</div></div>";
    
    // Hitung jumlah data
    $count = $koneksi->query("SELECT COUNT(*) as total FROM riwayat")->fetch()['total'];
    echo "<div class='alert alert-info mt-3'>Total data di riwayat: <strong>$count</strong></div>";
    
} catch(Exception $e) {
    echo "<div class='alert alert-danger'>Error: " . htmlspecialchars($e->getMessage()) . "</div>";
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Setup Database</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2>Setup Database Auto-Scaling</h2>
    <?php echo $output ?? ''; ?>
</div>
</body>
</html>

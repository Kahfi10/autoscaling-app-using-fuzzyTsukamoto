<?php
// API untuk save hasil ke database
header('Content-Type: application/json');

try {
    include 'config/database.php';
    include 'includes/FuzzyTsukamoto.php';
    
    $cpu = floatval($_POST['cpu'] ?? 0);
    $ram = floatval($_POST['ram'] ?? 0);
    $req = intval($_POST['req'] ?? 0);
    $response_time = floatval($_POST['response_time'] ?? 0);
    $error_rate = floatval($_POST['error_rate'] ?? 0);
    
    // Validasi
    if ($cpu < 0 || $cpu > 100 || $ram < 0 || $ram > 100 || $error_rate < 0 || $error_rate > 100) {
        throw new Exception("Input tidak valid. Periksa kembali nilai parameter.");
    }
    
    // Hitung dengan detail kontribusi
    $fuzzy = new FuzzyTsukamoto();
    $detail = $fuzzy->hitungDetail($cpu, $ram, $req, $response_time, $error_rate);
    $nilai_z = $detail['hasil'];
    
    // Status
    $status = ($nilai_z > 0.5) ? "Tambah Server" : "Aman";
    
    // Cek database connection
    if (!$koneksi) {
        throw new Exception("Database connection not available");
    }
    
    // Insert ke database
    $sql = "INSERT INTO riwayat (cpu, ram, req, response_time, error_rate, hasil_z, keputusan) VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = $koneksi->prepare($sql);
    
    if (!$stmt) {
        throw new Exception("Database prepare error: " . $koneksi->errorInfo()[2]);
    }
    
    $result = $stmt->execute([$cpu, $ram, $req, $response_time, $error_rate, $nilai_z, $status]);
    
    if (!$result) {
        throw new Exception("Database execute error: " . implode(", ", $stmt->errorInfo()));
    }
    
    echo json_encode([
        'success' => true,
        'message' => '✓ Berhasil dihitung & disimpan!',
        'nilai_z' => round($nilai_z, 4),
        'status' => $status,
        'kontribusi' => [
            'cpu' => round($detail['kontribusi']['cpu'], 2),
            'ram' => round($detail['kontribusi']['ram'], 2),
            'request' => round($detail['kontribusi']['request'], 2),
            'response_time' => round($detail['kontribusi']['response_time'], 2),
            'error_rate' => round($detail['kontribusi']['error_rate'], 2)
        ]
    ]);
    
} catch(Exception $e) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => htmlspecialchars($e->getMessage())
    ]);
    error_log("API Save Error: " . $e->getMessage());
}
?>

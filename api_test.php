<?php
// API untuk test fuzzy calculation (tanpa database)
header('Content-Type: application/json');

try {
    include 'includes/FuzzyTsukamoto.php';
    
    $cpu = floatval($_POST['cpu'] ?? 0);
    $ram = floatval($_POST['ram'] ?? 0);
    $req = intval($_POST['req'] ?? 0);
    $response_time = floatval($_POST['response_time'] ?? 0);
    $error_rate = floatval($_POST['error_rate'] ?? 0);
    
    // Validasi
    if ($cpu < 0 || $cpu > 100 || $ram < 0 || $ram > 100 || $error_rate < 0 || $error_rate > 100) {
        throw new Exception("Input tidak valid");
    }
    
    // Hitung
    $fuzzy = new FuzzyTsukamoto();
    $nilai_z = $fuzzy->hitung($cpu, $ram, $req, $response_time, $error_rate);
    
    echo json_encode([
        'success' => true,
        'nilai_z' => round($nilai_z, 4),
        'cpu' => $cpu,
        'ram' => $ram,
        'req' => $req,
        'response_time' => $response_time,
        'error_rate' => $error_rate,
        'status' => $nilai_z > 0.5 ? 'Tambah Server' : 'Aman'
    ]);
    
} catch(Exception $e) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>

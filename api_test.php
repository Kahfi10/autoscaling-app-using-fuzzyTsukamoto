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
    
    // Hitung dengan detail kontribusi
    $fuzzy = new FuzzyTsukamoto();
    $detail = $fuzzy->hitungDetail($cpu, $ram, $req, $response_time, $error_rate);
    
    echo json_encode([
        'success' => true,
        'nilai_z' => round($detail['hasil'], 4),
        'cpu' => $cpu,
        'ram' => $ram,
        'req' => $req,
        'response_time' => $response_time,
        'error_rate' => $error_rate,
        'status' => $detail['hasil'] > 0.5 ? 'Tambah Server' : 'Aman',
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
        'message' => $e->getMessage()
    ]);
}
?>

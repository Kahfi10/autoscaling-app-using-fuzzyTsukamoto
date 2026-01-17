<?php
// API untuk detail statistik
header('Content-Type: application/json');

try {
    include 'config/database.php';
    
    $type = $_GET['type'] ?? 'total';
    $html = '';
    
    switch($type) {
        case 'total':
            $data = $koneksi->query("SELECT id, cpu, ram, req, response_time, error_rate, hasil_z, keputusan FROM riwayat ORDER BY id DESC LIMIT 100")->fetchAll();
            
            $html = '<div class="table-responsive">';
            $html .= '<table class="table table-sm table-hover">';
            $html .= '<thead style="background: linear-gradient(135deg, #2a2a2a, #404040); color: #ffffff;"><tr><th>No</th><th>CPU</th><th>RAM</th><th>Request</th><th>Response</th><th>Error</th><th>Hasil Z</th><th>Keputusan</th></tr></thead>';
            $html .= '<tbody>';
            
            foreach ($data as $i => $row) {
                $html .= '<tr style="color: #000000 !important; background-color: #ffffff !important;">';
                $html .= '<td class="fw-bold" style="color: #000000 !important;"><span style="color: #000000 !important;">' . ($i + 1) . '</span></td>';
                $html .= '<td class="fw-medium" style="color: #000000 !important;"><span style="color: #000000 !important;">' . number_format($row['cpu'], 1) . '%</span></td>';
                $html .= '<td class="fw-medium" style="color: #000000 !important;"><span style="color: #000000 !important;">' . number_format($row['ram'], 1) . '%</span></td>';
                $html .= '<td class="fw-medium" style="color: #000000 !important;"><span style="color: #000000 !important;">' . $row['req'] . '</span></td>';
                $html .= '<td class="fw-medium" style="color: #000000 !important;"><span style="color: #000000 !important;">' . number_format($row['response_time'], 0) . 'ms</span></td>';
                $html .= '<td class="fw-medium" style="color: #000000 !important;"><span style="color: #000000 !important;">' . number_format($row['error_rate'], 1) . '%</span></td>';
                $html .= '<td style="color: #000000 !important;"><strong style="color: #000000 !important;">' . number_format($row['hasil_z'], 2) . '</strong></td>';
                $html .= '<td><span class="badge bg-dark" style="color: #ffffff !important;">' . $row['keputusan'] . '</span></td>';
                $html .= '</tr>';
            }
            
            $html .= '</tbody></table></div>';
            if (empty($data)) {
                $html = '<div class="alert alert-light border border-2 border-dark"><i class="bi bi-info-circle me-2"></i>Tidak ada data simulasi</div>';
            }
            break;
            
        case 'cpu':
            $stats = $koneksi->query("SELECT 
                COUNT(*) as total,
                MIN(cpu) as min,
                MAX(cpu) as max,
                AVG(cpu) as avg
                FROM riwayat")->fetch();
            
            $ranges = $koneksi->query("SELECT 
                CASE 
                    WHEN cpu < 35 THEN '0-35%'
                    WHEN cpu < 60 THEN '35-60%'
                    WHEN cpu < 85 THEN '60-85%'
                    ELSE '85-100%'
                END as `range`,
                COUNT(*) as count
                FROM riwayat
                GROUP BY `range`
                ORDER BY `range`")->fetchAll();
            
            $html = '<div class="row">';
            $html .= '<div class="col-md-6">';
            $html .= '<h6 style="color: #000000 !important;">Statistik CPU</h6>';
            $html .= '<div class="list-group list-group-sm">';
            $html .= '<div class="list-group-item" style="color: #000000 !important;"><strong>Total Data:</strong> ' . $stats['total'] . '</div>';
            $html .= '<div class="list-group-item" style="color: #000000 !important;"><strong>Min:</strong> ' . number_format($stats['min'], 1) . '%</div>';
            $html .= '<div class="list-group-item" style="color: #000000 !important;"><strong>Max:</strong> ' . number_format($stats['max'], 1) . '%</div>';
            $html .= '<div class="list-group-item" style="color: #000000 !important;"><strong>Rata-rata:</strong> ' . number_format($stats['avg'], 1) . '%</div>';
            $html .= '</div></div>';
            
            $html .= '<div class="col-md-6">';
            $html .= '<h6 style="color: #000000 !important;">Distribusi Range</h6>';
            $html .= '<div class="list-group list-group-sm">';
            foreach ($ranges as $r) {
                $percentage = ($r['count'] / $stats['total']) * 100;
                $html .= '<div class="list-group-item" style="color: #000000 !important;">';
                $html .= '<div class="d-flex justify-content-between mb-1">';
                $html .= '<span style="color: #000000 !important;">' . $r['range'] . '</span>';
                $html .= '<strong style="color: #000000 !important;">' . $r['count'] . ' (' . number_format($percentage, 1) . '%)</strong>';
                $html .= '</div>';
                $html .= '<div class="progress" style="height: 6px;">';
                $html .= '<div class="progress-bar bg-success" style="width: ' . $percentage . '%"></div>';
                $html .= '</div></div>';
            }
            $html .= '</div></div></div>';
            break;
            
        case 'response':
            $stats = $koneksi->query("SELECT 
                COUNT(*) as total,
                MIN(response_time) as min,
                MAX(response_time) as max,
                AVG(response_time) as avg
                FROM riwayat")->fetch();
            
            $html = '<h6 style="color: #000000 !important;">Statistik Response Time (ms)</h6>';
            $html .= '<div class="list-group">';
            $html .= '<div class="list-group-item" style="color: #000000 !important;"><strong>Total Data:</strong> ' . $stats['total'] . '</div>';
            $html .= '<div class="list-group-item" style="color: #000000 !important;"><strong>Min:</strong> ' . number_format($stats['min'], 0) . 'ms</div>';
            $html .= '<div class="list-group-item" style="color: #000000 !important;"><strong>Max:</strong> ' . number_format($stats['max'], 0) . 'ms</div>';
            $html .= '<div class="list-group-item" style="color: #000000 !important;"><strong>Rata-rata:</strong> ' . number_format($stats['avg'], 0) . 'ms</div>';
            $html .= '</div>';
            
            // Status kategori
            $html .= '<h6 class="mt-3" style="color: #000000 !important;">Kategori Kecepatan</h6>';
            $html .= '<div class="alert alert-success mb-2" style="color: #000000 !important;"><strong>Cepat (0-500ms):</strong> Response Time di bawah 500ms</div>';
            $html .= '<div class="alert alert-warning mb-2" style="color: #000000 !important;"><strong>Sedang (500-1000ms):</strong> Response Time antara 500-1000ms</div>';
            $html .= '<div class="alert alert-danger" style="color: #000000 !important;"><strong>Lambat (>1000ms):</strong> Response Time di atas 1000ms</div>';
            break;
            
        case 'error':
            $stats = $koneksi->query("SELECT 
                COUNT(*) as total,
                MIN(error_rate) as min,
                MAX(error_rate) as max,
                AVG(error_rate) as avg
                FROM riwayat")->fetch();
            
            $html = '<h6 style="color: #000000 !important;">Statistik Error Rate (%)</h6>';
            $html .= '<div class="list-group">';
            $html .= '<div class="list-group-item" style="color: #000000 !important;"><strong>Total Data:</strong> ' . $stats['total'] . '</div>';
            $html .= '<div class="list-group-item" style="color: #000000 !important;"><strong>Min:</strong> ' . number_format($stats['min'], 1) . '%</div>';
            $html .= '<div class="list-group-item" style="color: #000000 !important;"><strong>Max:</strong> ' . number_format($stats['max'], 1) . '%</div>';
            $html .= '<div class="list-group-item" style="color: #000000 !important;"><strong>Rata-rata:</strong> ' . number_format($stats['avg'], 1) . '%</div>';
            $html .= '</div>';
            
            // Status kategori
            $html .= '<h6 class="mt-3" style="color: #000000 !important;">Kategori Error</h6>';
            $html .= '<div class="alert alert-success mb-2" style="color: #000000 !important;"><strong>Baik (0-3%):</strong> Error rate rendah</div>';
            $html .= '<div class="alert alert-warning mb-2" style="color: #000000 !important;"><strong>Sedang (3-6%):</strong> Error rate moderat</div>';
            $html .= '<div class="alert alert-danger" style="color: #000000 !important;"><strong>Tinggi (>6%):</strong> Error rate kritis</div>';
            break;
            
        case 'alert':
            $data = $koneksi->query("SELECT id, cpu, ram, req, response_time, error_rate, hasil_z FROM riwayat WHERE keputusan = 'Tambah Server' ORDER BY id DESC LIMIT 100")->fetchAll();
            
            $html = '<h6 class="text-dark">Data yang Memerlukan Penambahan Server</h6>';
            $html .= '<div class="table-responsive">';
            $html .= '<table class="table table-sm table-hover">';
            $html .= '<thead style="background: linear-gradient(135deg, #2a2a2a, #404040); color: #ffffff;"><tr><th>No</th><th>CPU</th><th>RAM</th><th>Request</th><th>Response</th><th>Error</th><th>Hasil Z</th></tr></thead>';
            $html .= '<tbody>';
            
            foreach ($data as $i => $row) {
                $html .= '<tr style="color: #000000 !important; background-color: rgba(220, 38, 38, 0.1) !important;">';
                $html .= '<td class="fw-bold" style="color: #000000 !important;"><span style="color: #000000 !important;">' . ($i + 1) . '</span></td>';
                $html .= '<td class="fw-medium" style="color: #000000 !important;"><span style="color: #000000 !important;">' . number_format($row['cpu'], 1) . '%</span></td>';
                $html .= '<td class="fw-medium" style="color: #000000 !important;"><span style="color: #000000 !important;">' . number_format($row['ram'], 1) . '%</span></td>';
                $html .= '<td class="fw-medium" style="color: #000000 !important;"><span style="color: #000000 !important;">' . $row['req'] . '</span></td>';
                $html .= '<td class="fw-medium" style="color: #000000 !important;"><span style="color: #000000 !important;">' . number_format($row['response_time'], 0) . 'ms</span></td>';
                $html .= '<td class="fw-medium" style="color: #000000 !important;"><span style="color: #000000 !important;">' . number_format($row['error_rate'], 1) . '%</span></td>';
                $html .= '<td style="color: #dc2626 !important;"><strong style="color: #dc2626 !important;">' . number_format($row['hasil_z'], 2) . '</strong></td>';
                $html .= '</tr>';
            }
            
            $html .= '</tbody></table></div>';
            if (empty($data)) {
                $html = '<div class="alert alert-success"><i class="bi bi-check-circle me-2"></i>Sistem dalam kondisi optimal, tidak ada alert kritis</div>';
            }
            break;
    }
    
    echo json_encode([
        'success' => true,
        'html' => $html
    ]);
    
} catch(Exception $e) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => htmlspecialchars($e->getMessage())
    ]);
}
?>

<?php
// Simple diagnostic tool
echo "<!DOCTYPE html>
<html>
<head>
    <title>Database Diagnostic</title>
    <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css' rel='stylesheet'>
    <style>
        body { background: #f8f9fa; padding: 20px; }
        .card { margin: 20px 0; }
        .status-ok { color: #28a745; }
        .status-error { color: #dc3545; }
        code { background: #f5f5f5; padding: 2px 6px; }
    </style>
</head>
<body>
<div class='container'>
<h2>🔍 Diagnostic Tool</h2>
<hr>";

// 1. Check PHP Version
echo "<div class='card'>";
echo "<h5>1️⃣ PHP Version</h5>";
echo "<p><strong>PHP Version:</strong> " . phpversion() . "</p>";
echo "</div>";

// 2. Check MySQL Connection
echo "<div class='card'>";
echo "<h5>2️⃣ Database Connection</h5>";
try {
    include 'config/database.php';
    echo "<p class='status-ok'><i class='bi bi-check-circle'></i> ✓ MySQL Connection OK</p>";
    
    // 3. Check if database exists
    echo "<h6 style='margin-top: 15px;'>Database Info:</h6>";
    $databases = $koneksi->query("SHOW DATABASES")->fetchAll(PDO::FETCH_COLUMN);
    echo "<p><strong>Database Found:</strong> " . (in_array('db_autoscaling', $databases) ? '<span class=\"status-ok\">✓ db_autoscaling</span>' : '<span class=\"status-error\">✗ db_autoscaling NOT FOUND</span>') . "</p>";
    
    // 4. Check if table exists
    echo "<h6>Table Info:</h6>";
    try {
        $tableCheck = $koneksi->query("SELECT TABLE_NAME FROM INFORMATION_SCHEMA.TABLES WHERE TABLE_SCHEMA='db_autoscaling' AND TABLE_NAME='riwayat'")->fetch();
        
        if ($tableCheck) {
            echo "<p class='status-ok'><i class='bi bi-check-circle'></i> ✓ Table <code>riwayat</code> exists</p>";
            
            // 5. Check table structure
            echo "<h6 style='margin-top: 15px;'>Table Columns:</h6>";
            $columns = $koneksi->query("DESCRIBE riwayat")->fetchAll();
            echo "<table class='table table-sm'>";
            echo "<thead><tr><th>Column</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th></tr></thead>";
            echo "<tbody>";
            foreach ($columns as $col) {
                echo "<tr>";
                echo "<td><code>" . htmlspecialchars($col['Field']) . "</code></td>";
                echo "<td>" . htmlspecialchars($col['Type']) . "</td>";
                echo "<td>" . htmlspecialchars($col['Null']) . "</td>";
                echo "<td>" . htmlspecialchars($col['Key']) . "</td>";
                echo "<td>" . htmlspecialchars($col['Default'] ?? '-') . "</td>";
                echo "</tr>";
            }
            echo "</tbody></table>";
            
            // Count rows
            $count = $koneksi->query("SELECT COUNT(*) FROM riwayat")->fetchColumn();
            echo "<p>Total records: <strong>$count</strong></p>";
        } else {
            echo "<p class='status-error'><i class='bi bi-x-circle'></i> ✗ Table <code>riwayat</code> NOT FOUND</p>";
            echo "<div class='alert alert-info'>
                <strong>Action Required:</strong><br>
                • Option 1: <a href='setup.php' class='alert-link'>Click here to run setup.php</a><br>
                • Option 2: Import <code>migration.sql</code> in phpMyAdmin<br>
                • Option 3: Run migration.sql in MySQL CLI
            </div>";
        }
    } catch(Exception $e) {
        echo "<p class='status-error'><i class='bi bi-x-circle'></i> Error checking table: " . htmlspecialchars($e->getMessage()) . "</p>";
    }
    
} catch(Exception $e) {
    echo "<p class='status-error'><i class='bi bi-x-circle'></i> MySQL Connection Failed</p>";
    echo "<div class='alert alert-danger'>";
    echo "<strong>Error:</strong> " . htmlspecialchars($e->getMessage()) . "<br>";
    echo "<strong>Check:</strong> config/database.php settings<br>";
    echo "<strong>Make sure:</strong> MySQL is running and db_autoscaling exists<br>";
    echo "</div>";
}

echo "</div>";

// 6. Check file structure
echo "<div class='card'>";
echo "<h5>3️⃣ File Structure</h5>";
$files = [
    'config/database.php' => 'Database config',
    'includes/FuzzyTsukamoto.php' => 'Fuzzy Logic Engine',
    'simulasi.php' => 'Simulation Page',
    'setup.php' => 'Database Setup',
];

foreach ($files as $file => $desc) {
    $exists = file_exists($file);
    $icon = $exists ? '✓' : '✗';
    $class = $exists ? 'status-ok' : 'status-error';
    echo "<p class='$class'><i>$icon</i> <code>$file</code> - $desc</p>";
}
echo "</div>";

echo "<div class='alert alert-success'>
    <h5>✓ Ready to Use?</h5>
    <p>If all checks pass above, go to <a href='simulasi.php' class='alert-link'>simulasi.php</a> to start simulating!</p>
</div>";

echo "</div>
</body>
</html>";
?>

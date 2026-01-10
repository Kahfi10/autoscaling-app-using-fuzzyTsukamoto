<?php
class FuzzyTsukamoto {
    // Bobot untuk setiap variabel (total = 1.0)
    // Dapat disesuaikan berdasarkan prioritas bisnis
    private $weights = [
        'cpu' => 0.25,          // 25% - Penggunaan CPU
        'ram' => 0.20,          // 20% - Penggunaan RAM
        'request' => 0.25,      // 25% - Traffic/Request
        'response_time' => 0.20, // 20% - Waktu Respons
        'error_rate' => 0.10    // 10% - Tingkat Error
    ];

    // Fungsi Keanggotaan Dasar (monoton untuk LOW/HIGH)
    private function turun($x, $a, $b) {
        if ($x <= $a) return 1.0;
        if ($x >= $b) return 0.0;
        return ($b - $x) / max(1e-9, ($b - $a));
    }
    private function naik($x, $a, $b) {
        if ($x <= $a) return 0.0;
        if ($x >= $b) return 1.0;
        return ($x - $a) / max(1e-9, ($b - $a));
    }
    // Fungsi Keanggotaan Segitiga (untuk MEDIUM)
    private function segitiga($x, $a, $b, $c) {
        if ($x <= $a || $x >= $c) return 0.0;
        if ($x == $b) return 1.0;
        if ($x > $a && $x < $b) return ($x - $a) / max(1e-9, ($b - $a));
        return ($c - $x) / max(1e-9, ($c - $b));
    }

    // Clamp helper agar input tetap pada domain sehat
    private function clamp($x, $min, $max) {
        if ($x < $min) return $min;
        if ($x > $max) return $max;
        return $x;
    }

    // Weighted AND operation - mempertimbangkan bobot
    private function weightedMin($values, $weights) {
        $weighted_sum = 0;
        $weight_sum = 0;
        foreach ($values as $key => $value) {
            $weight = $weights[$key] ?? 0.2;
            $weighted_sum += $value * $weight;
            $weight_sum += $weight;
        }
        return $weight_sum > 0 ? $weighted_sum / $weight_sum : 0;
    }

    // Agregasi menggunakan weighted geometric mean untuk menghindari bias
    private function aggregateMetrics($metrics) {
        $product = 1.0;
        $weight_sum = 0;
        
        foreach ($metrics as $key => $value) {
            $weight = $this->weights[$key] ?? 0.2;
            // Tambahkan epsilon untuk menghindari log(0)
            $safe_value = max(0.001, min(1.0, $value));
            $product *= pow($safe_value, $weight);
            $weight_sum += $weight;
        }
        
        return $product;
    }

    public function hitung($cpu, $ram, $req, $response_time = 0, $error_rate = 0) {
        // Normalisasi dasar
        $cpu = $this->clamp((float)$cpu, 0, 100);
        $ram = $this->clamp((float)$ram, 0, 100);
        $req = max(0.0, (float)$req);
        $response_time = max(0.0, (float)$response_time);
        $error_rate = $this->clamp((float)$error_rate, 0, 100);

        // 1. Fuzzifikasi (LOW, MEDIUM, HIGH)
        // CPU (%)
        $cpu_low  = $this->turun($cpu, 35, 60);
        $cpu_med  = $this->segitiga($cpu, 45, 62, 80);
        $cpu_high = $this->naik($cpu, 70, 85);
        
        // RAM (%)
        $ram_low  = $this->turun($ram, 35, 65);
        $ram_med  = $this->segitiga($ram, 50, 70, 85);
        $ram_high = $this->naik($ram, 70, 90);

        // Request per detik (RPS)
        $req_low  = $this->turun($req, 1500, 3500);
        $req_med  = $this->segitiga($req, 2500, 4500, 6500);
        $req_high = $this->naik($req, 5000, 8000);

        // Response Time (ms)
        $rt_low  = $this->turun($response_time, 200, 500);
        $rt_med  = $this->segitiga($response_time, 400, 800, 1500);
        $rt_high = $this->naik($response_time, 1200, 2500);

        // Error Rate (%)
        $err_low  = $this->turun($error_rate, 1, 3);
        $err_med  = $this->segitiga($error_rate, 2, 5, 8);
        $err_high = $this->naik($error_rate, 6, 12);

        // 2. Hitung skor agregat untuk setiap level (LOW, MED, HIGH)
        // Menggunakan weighted aggregation untuk menghindari dominasi satu variabel
        $low_score = $this->aggregateMetrics([
            'cpu' => $cpu_low,
            'ram' => $ram_low,
            'request' => $req_low,
            'response_time' => $rt_low,
            'error_rate' => $err_low
        ]);

        $med_score = $this->aggregateMetrics([
            'cpu' => $cpu_med,
            'ram' => $ram_med,
            'request' => $req_med,
            'response_time' => $rt_med,
            'error_rate' => $err_med
        ]);

        $high_score = $this->aggregateMetrics([
            'cpu' => $cpu_high,
            'ram' => $ram_high,
            'request' => $req_high,
            'response_time' => $rt_high,
            'error_rate' => $err_high
        ]);

        // 3. Inferensi dengan Rule Base yang lebih seimbang
        $rules = [];

        // === TIER 1: Kondisi Aman (0-2 server) ===
        // R1: Dominasi LOW - sistem sangat ringan
        if ($low_score > 0.6) {
            $alpha = $low_score;
            $z = 0 + ($low_score < 0.8 ? 0.5 : 0); // 0-0.5 server
            $rules[] = ['alpha' => $alpha, 'z' => $z, 'desc' => 'Beban sangat rendah'];
        }

        // R2: LOW-MEDIUM transition
        if ($low_score > 0.3 && $med_score > 0.2) {
            $alpha = min($low_score, $med_score);
            $z = 1.0 + ($med_score * 0.5); // 1-1.5 server
            $rules[] = ['alpha' => $alpha, 'z' => $z, 'desc' => 'Transisi rendah-sedang'];
        }

        // === TIER 2: Kondisi Moderat (2-5 server) ===
        // R3: Dominasi MEDIUM - beban normal
        if ($med_score > 0.5) {
            $alpha = $med_score;
            $z = 2.5 + ($med_score * 1.5); // 2.5-4 server
            $rules[] = ['alpha' => $alpha, 'z' => $z, 'desc' => 'Beban normal'];
        }

        // R4: MEDIUM dengan pengaruh HIGH
        if ($med_score > 0.3 && $high_score > 0.2) {
            $alpha = min($med_score, $high_score) * 1.2; // boost karena kombinasi
            $z = 3.5 + ($high_score * 1.5); // 3.5-5 server
            $rules[] = ['alpha' => min(1, $alpha), 'z' => $z, 'desc' => 'Transisi sedang-tinggi'];
        }

        // === TIER 3: Kondisi Tinggi (5-7 server) ===
        // R5: HIGH mulai dominan
        if ($high_score > 0.4) {
            $alpha = $high_score;
            $z = 5.0 + ($high_score * 2); // 5-7 server
            $rules[] = ['alpha' => $alpha, 'z' => $z, 'desc' => 'Beban tinggi'];
        }

        // === TIER 4: Kondisi Kritis (7-10 server) ===
        // R6: Dominasi HIGH - sistem overload
        if ($high_score > 0.7) {
            $alpha = $high_score * 1.3; // boost untuk kondisi kritis
            $z = 7.5 + ($high_score * 2.5); // 7.5-10 server
            $rules[] = ['alpha' => min(1, $alpha), 'z' => $z, 'desc' => 'Beban sangat tinggi'];
        }

        // === RULES KHUSUS: Penanganan Kondisi Spesifik ===
        // R7: Error rate tinggi (emergency rule)
        if ($err_high > 0.6) {
            $alpha = $err_high * 0.8;
            $z = 7.0 + ($err_high * 3); // 7-10 server
            $rules[] = ['alpha' => $alpha, 'z' => $z, 'desc' => 'Error rate kritis'];
        }

        // R8: Response time sangat tinggi (performance emergency)
        if ($rt_high > 0.7) {
            $alpha = $rt_high * 0.7;
            $z = 6.5 + ($rt_high * 3); // 6.5-9.5 server
            $rules[] = ['alpha' => $alpha, 'z' => $z, 'desc' => 'Response time kritis'];
        }

        // R9: Traffic spike (request tinggi tapi resource ok)
        if ($req_high > 0.7 && $cpu_low > 0.5) {
            $alpha = min($req_high, $cpu_low);
            $z = 4.0 + ($req_high * 2); // 4-6 server
            $rules[] = ['alpha' => $alpha, 'z' => $z, 'desc' => 'Traffic spike'];
        }

        // R10: Resource bottleneck (CPU/RAM tinggi tapi request rendah)
        if (($cpu_high > 0.6 || $ram_high > 0.6) && $req_low > 0.4) {
            $alpha = max($cpu_high, $ram_high) * 0.7;
            $z = 5.0 + (max($cpu_high, $ram_high) * 2); // 5-7 server
            $rules[] = ['alpha' => $alpha, 'z' => $z, 'desc' => 'Resource bottleneck'];
        }

        // 4. Defuzzifikasi dengan Weighted Average
        if (empty($rules)) {
            // Fallback: gunakan skor agregat langsung
            return $low_score * 0 + $med_score * 3 + $high_score * 8;
        }

        $atas = 0.0;
        $bawah = 0.0;
        foreach ($rules as $r) {
            if ($r['alpha'] <= 0) continue;
            $atas  += ($r['alpha'] * $r['z']);
            $bawah +=  $r['alpha'];
        }

        $hasil = ($bawah == 0.0) ? 0.0 : ($atas / $bawah);
        
        // Clamp hasil akhir ke range yang masuk akal (0-10 server)
        return $this->clamp($hasil, 0, 10);
    }
}
?>
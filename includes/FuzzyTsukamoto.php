<?php
class FuzzyTsukamoto {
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

    public function hitung($cpu, $ram, $req, $response_time = 0, $error_rate = 0) {
        // Normalisasi dasar
        $cpu = $this->clamp((float)$cpu, 0, 100);
        $ram = $this->clamp((float)$ram, 0, 100);
        $req = max(0.0, (float)$req);
        $response_time = max(0.0, (float)$response_time);
        $error_rate = $this->clamp((float)$error_rate, 0, 100);

        // 1. Fuzzifikasi (LOW, MEDIUM, HIGH)
        // Parameter dapat disetel sesuai karakteristik sistem produksi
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
        $err_low  = $this->turun($error_rate, 1, 5);
        $err_med  = $this->segitiga($error_rate, 3, 8, 15);
        $err_high = $this->naik($error_rate, 10, 20);

        // Error Rate (%)
        $err_low  = $this->turun($error_rate, 1, 5);
        $err_med  = $this->segitiga($error_rate, 3, 8, 15);
        $err_high = $this->naik($error_rate, 10, 20);

        // 2. Inferensi (Rule Base Diperluas untuk 5 Variabel)
        $rules = [];
        $AND = fn($a,$b) => min($a,$b);
        $OR  = fn($a,$b) => max($a,$b);
        $MIN3 = fn($a,$b,$c) => min($a,$b,$c);
        $MIN4 = fn($a,$b,$c,$d) => min($a,$b,$c,$d);

        // === TIER 1: Kondisi Sangat Aman (0-1 server) ===
        // R1: Semua metrik rendah -> 0 server
        $a1 = $MIN4($cpu_low, $ram_low, $req_low, $rt_low) * (1 + $err_low * 0.2); 
        $z1 = 0;
        $rules[] = ['alpha' => min(1, $a1), 'z' => $z1];

        // R2: Mayoritas rendah tapi response time mulai naik -> 1 server
        $a2 = $MIN3($cpu_low, $ram_low, $req_low) * $rt_med * (1 - $err_high * 0.3);
        $z2 = 1.0;
        $rules[] = ['alpha' => min(1, $a2), 'z' => $z2];

        // === TIER 2: Kondisi Moderat (2-4 server) ===
        // R3: CPU/RAM sedang, traffic rendah, RT baik -> 2 server
        $a3 = $AND($OR($cpu_med, $ram_med), $req_low) * $rt_low;
        $z3 = 2.0;
        $rules[] = ['alpha' => $a3, 'z' => $z3];

        // R4: Traffic sedang, resource rendah, RT sedang -> 2.5 server
        $a4 = $AND($req_med, $MIN3($cpu_low, $ram_low, $rt_med));
        $z4 = 2.5;
        $rules[] = ['alpha' => $a4, 'z' => $z4];

        // R5: CPU/RAM sedang + traffic sedang -> 3.5 server
        $a5 = $MIN3($req_med, $OR($cpu_med, $ram_med), $rt_med);
        $z5 = 3.5;
        $rules[] = ['alpha' => $a5, 'z' => $z5];

        // R6: Error rate mulai naik -> paksa tambah 1 server
        $a6 = $err_med * $OR($cpu_med, $ram_med);
        $z6 = 4.0;
        $rules[] = ['alpha' => $a6, 'z' => $z6];

        // === TIER 3: Kondisi Tinggi (5-7 server) ===
        // R7: Response time tinggi meski resource sedang -> 5 server
        $a7 = $AND($rt_high, $OR($cpu_med, $ram_med)) * (1 - $err_low * 0.2);
        $z7 = 5.0;
        $rules[] = ['alpha' => $a7, 'z' => $z7];

        // R8: Traffic tinggi + resource sedang -> 6 server
        $a8 = $AND($req_high, $OR($cpu_med, $ram_med));
        $z8 = 6.0;
        $rules[] = ['alpha' => $a8, 'z' => $z8];

        // R9: CPU/RAM tinggi tapi traffic rendah -> 6.5 server
        $a9 = $AND($OR($cpu_high, $ram_high), $req_low) * (1 + $rt_med * 0.3);
        $z9 = 6.5;
        $rules[] = ['alpha' => min(1, $a9), 'z' => $z9];

        // R10: Kombinasi resource tinggi + RT sedang -> 7 server
        $a10 = $MIN3($cpu_high, $ram_high, $rt_med);
        $z10 = 7.0;
        $rules[] = ['alpha' => $a10, 'z' => $z10];

        // === TIER 4: Kondisi Kritis (8-10 server) ===
        // R11: Error rate tinggi -> langsung 8 server
        $a11 = $err_high * $OR($cpu_high, $ram_high);
        $z11 = 8.0;
        $rules[] = ['alpha' => $a11, 'z' => $z11];

        // R12: CPU & RAM tinggi + traffic sedang -> 8.5 server
        $a12 = min($cpu_high, $ram_high, $req_med) * (1 + $err_med * 0.2);
        $z12 = 8.5;
        $rules[] = ['alpha' => min(1, $a12), 'z' => $z12];

        // R13: RT tinggi + error tinggi -> 9 server
        $a13 = $AND($rt_high, $err_high);
        $z13 = 9.0;
        $rules[] = ['alpha' => $a13, 'z' => $z13];

        // R14: Traffic tinggi + salah satu resource tinggi + RT tinggi -> 9.5 server
        $a14 = $MIN3($req_high, $OR($cpu_high, $ram_high), $rt_high);
        $z14 = 9.5;
        $rules[] = ['alpha' => $a14, 'z' => $z14];

        // R15: Semua metrik tinggi (overload total) -> 10 server
        $a15 = $MIN4($cpu_high, $ram_high, $req_high, $rt_high) * (1 + $err_high * 0.5);
        $z15 = 10.0;
        $rules[] = ['alpha' => min(1, $a15), 'z' => $z15];

        // === BONUS RULES: Interaksi Error Rate ===
        // R16: Error tinggi + traffic tinggi (DOS/overload) -> 10 server
        $a16 = $AND($err_high, $req_high);
        $z16 = 10.0;
        $rules[] = ['alpha' => $a16, 'z' => $z16];

        // 3. Defuzzifikasi (rata-rata berbobot)
        $atas = 0.0; $bawah = 0.0;
        foreach ($rules as $r) {
            if ($r['alpha'] <= 0) continue;
            $atas  += ($r['alpha'] * $r['z']);
            $bawah +=  $r['alpha'];
        }

        return ($bawah == 0.0) ? 0.0 : ($atas / $bawah);
    }
}
?>
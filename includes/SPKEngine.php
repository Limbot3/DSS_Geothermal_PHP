<?php
// includes/SPKEngine.php

class SPKEngine {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    /**
     * 1. Ambil SEMUA Alternatif
     * Mengekstrak seluruh data kandidat lokasi dari pangkalan data
     */
    public function getAllAlternatives() {
        $stmt = $this->pdo->query("SELECT * FROM alternatif_lokasi");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * 2. Tentukan Atribut Kriteria Fundamental
     * Mendefinisikan orientasi matriks (Cost/Benefit) untuk normalisasi SAW
     */
    public function getCriteria() {
        return [
            'c1' => 'benefit', // Potensi (MWe)
            'c2' => 'benefit', // Suhu Permukaan (°C)
            'c3' => 'benefit', // Suhu Reservoir (°C)
            'c4' => 'benefit'  // Luas Prospek (km²)
        ];
    }

    /**
     * 3. Kalkulasi Pembobotan AHP
     * Mengekstrak Eigen Vector dan menguji Rasio Konsistensi (CR) dari matriks pakar
     */
    public function calculateAHP($matrix) {
        $n = count($matrix);
        $colSums = array_fill(0, $n, 0);

        // Hitung total per kolom
        for ($i = 0; $i < $n; $i++) {
            for ($j = 0; $j < $n; $j++) {
                $colSums[$j] += $matrix[$i][$j];
            }
        }

        // Normalisasi matriks dan dapatkan bobot prioritas (Eigen Vector)
        $weights = array_fill(0, $n, 0);
        for ($i = 0; $i < $n; $i++) {
            for ($j = 0; $j < $n; $j++) {
                $normalizedValue = $matrix[$i][$j] / $colSums[$j];
                $weights[$i] += $normalizedValue;
            }
            $weights[$i] /= $n;
        }

        // Hitung nilai Eigen untuk validasi konsistensi
        $eigenValues = array_fill(0, $n, 0);
        for ($i = 0; $i < $n; $i++) {
            for ($j = 0; $j < $n; $j++) {
                $eigenValues[$i] += $matrix[$i][$j] * $weights[$j];
            }
        }

        // Hitung Lambda Max (λ maks)
        $lambdaMax = 0;
        for ($i = 0; $i < $n; $i++) {
            $lambdaMax += $eigenValues[$i] / $weights[$i];
        }
        $lambdaMax /= $n;

        // Kalkulasi Consistency Index (CI) & Consistency Ratio (CR)
        $ci = ($lambdaMax - $n) / ($n - 1);
        $riArray = [0, 0, 0.58, 0.90, 1.12, 1.24, 1.32, 1.41]; 
        $ri = $riArray[$n - 1];
        
        $cr = ($ri == 0) ? 0 : ($ci / $ri);

        return [
            'weights'       => $weights,
            'cr'            => $cr,
            'is_consistent' => $cr <= 0.1
        ];
    }

    /**
     * 4. Kalkulasi Perankingan SAW (Hibrida Veto Hukum)
     * Melakukan filter regulasi tata ruang dan mengkalkulasi skor preferensi akhir
     */
    public function calculateSAW($alternatives, $criteria, $weights) {
        $normalizedData = [];
        $ranking = [];

        // STRATEGI OPTIMASI: Pisahkan data legal untuk mencari nilai MAX/MIN 
        // agar nilai Veto (0) tidak merusak skala pembagi normalisasi
        $eligibleAlts = array_filter($alternatives, function($alt) {
            $status = strtolower($alt['status_lahan_teks']);
            return strpos($status, 'cagar alam') === false && strpos($status, 'risiko tertinggi') === false;
        });

        if (empty($eligibleAlts)) { 
            $eligibleAlts = $alternatives; 
        } 

        // Ekstraksi nilai Max/Min untuk pembagi matriks (R)
        $extremes = [];
        foreach ($criteria as $key => $type) {
            $values = array_column($eligibleAlts, $key);
            $extremes[$key]['max'] = max($values);
            $extremes[$key]['min'] = min($values);
        }

        // Proses Kalkulasi per Entitas
        foreach ($alternatives as $alt) {
            $status = strtolower($alt['status_lahan_teks']);
            
            // FILTER 1: HUKUMAN VETO MUTLAK
            if (strpos($status, 'cagar alam') !== false || strpos($status, 'risiko tertinggi') !== false) {
                $ranking[] = [
                    'nama_lokasi'       => $alt['nama_lokasi'],
                    'status_lahan_teks' => $alt['status_lahan_teks'], 
                    'skor_akhir'        => 0
                ];
                continue;
            }

            // FILTER 2: Normalisasi untuk lahan aman/bersyarat
            $normRow = [];
            foreach ($criteria as $key => $type) {
                $val = (float)$alt[$key];
                if ($type == 'benefit') {
                    $normRow[$key] = ($extremes[$key]['max'] != 0) ? ($val / $extremes[$key]['max']) : 0;
                } else {
                    $normRow[$key] = ($val != 0) ? ($extremes[$key]['min'] / $val) : 0;
                }
            }
            
            // Kunci ID untuk pemetaan array
            $altId = isset($alt['id']) ? $alt['id'] : $alt['nama_lokasi'];
            $normalizedData[$altId] = $normRow;

            // Hitung V (Skor Referensi Akhir)
            $finalScore = 0;
            $i = 0;
            foreach ($criteria as $key => $type) {
                $finalScore += $normalizedData[$altId][$key] * $weights[$i];
                $i++;
            }

            $ranking[] = [
                'nama_lokasi'       => $alt['nama_lokasi'],
                'status_lahan_teks' => $alt['status_lahan_teks'], 
                'skor_akhir'        => $finalScore
            ];
        }

        // Urutkan klasemen dari Skor Terbesar ke Terkecil (Descending)
        usort($ranking, function($a, $b) {
            return $b['skor_akhir'] <=> $a['skor_akhir'];
        });

        return $ranking;
    }
}
?>
<?php
// process.php
header('Content-Type: application/json');

// Matikan output error HTML bawaan PHP agar tidak merusak format JSON
ini_set('display_errors', 0); 
error_reporting(0);

try {
    // 1. Panggil koneksi dan Engine
    require_once 'includes/config.php';
    
    if (!file_exists('includes/SPKEngine.php')) {
        throw new Exception("File SPKEngine.php tidak ditemukan di dalam folder includes/");
    }
    require_once 'includes/SPKEngine.php';

    // 2. Ambil Input Matriks dari Frontend
    $input = json_decode(file_get_contents('php://input'), true);
    $matrix = $input['matrix'] ?? null;

    if (!$matrix || count($matrix) != 4) {
        throw new Exception("Format matriks AHP tidak valid. Pastikan berukuran 4x4.");
    }

    // 3. Eksekusi Engine
    $engine = new SPKEngine($pdo);
    $alternatives = $engine->getAllAlternatives();
    
    if (empty($alternatives)) {
        throw new Exception("Pangkalan Data kosong. Silakan masuk ke menu Kelola Alternatif untuk mengisi data.");
    }

    // 4. Kalkulasi Hibrida AHP & SAW
    $ahpResult = $engine->calculateAHP($matrix);
    $weights = $ahpResult['weights'];
    
    $criteria = $engine->getCriteria();
    $ranking = $engine->calculateSAW($alternatives, $criteria, $weights);

    // 5. Gabungkan data fundamental, koordinat peta WebGIS, & POLIGON GEOJSON ke hasil ranking
    foreach ($ranking as &$rankItem) {
        foreach ($alternatives as $alt) {
            if ($alt['nama_lokasi'] === $rankItem['nama_lokasi']) {
                $rankItem['c1'] = $alt['c1'];
                $rankItem['c2'] = $alt['c2'];
                $rankItem['c3'] = $alt['c3'];
                $rankItem['c4'] = $alt['c4'];
                $rankItem['latitude'] = $alt['latitude'] ?? null;
                $rankItem['longitude'] = $alt['longitude'] ?? null;
                $rankItem['geojson_data'] = $alt['geojson_data'] ?? null; // Menarik data poligon
                $rankItem['status_lahan_teks'] = $alt['status_lahan_teks'] ?? 'Status Tidak Diketahui';
                break;
            }
        }
    }

    // 6. Kembalikan Output Berhasil
    echo json_encode([
        'status' => 'success',
        'cr' => round($ahpResult['cr'], 3),
        'weights' => $weights,
        'ranking' => $ranking
    ]);

} catch (Throwable $e) {
    echo json_encode([
        'status' => 'error', 
        'message' => 'DIAGNOSA SISTEM: ' . $e->getMessage()
    ]);
}
?>
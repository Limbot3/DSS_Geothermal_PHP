<?php
// save_scenario.php
session_start();
header('Content-Type: application/json');
require_once 'includes/config.php';

// Pastikan hanya user yang login yang bisa menyimpan skenario
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    echo json_encode(['status' => 'error', 'message' => 'Otorisasi ditolak.']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);

if ($input) {
    try {
        $nama_skenario = trim($input['nama_skenario']);
        $matrix_ahp = json_encode($input['matrix']);
        $bobot_ahp = json_encode($input['weights']);
        $cr_value = floatval($input['cr']);
        $hasil_ranking = json_encode($input['ranking']);
        $username = $_SESSION['username'];

        if (empty($nama_skenario)) {
            throw new Exception("Nama skenario wajib diisi.");
        }

        $stmt = $pdo->prepare("INSERT INTO riwayat_simulasi (nama_skenario, matrix_ahp, bobot_ahp, cr_value, hasil_ranking, dieksekusi_oleh) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$nama_skenario, $matrix_ahp, $bobot_ahp, $cr_value, $hasil_ranking, $username]);

        // Catat ke Log Audit
        $userIP = $_SERVER['REMOTE_ADDR'];
        if($userIP == '::1') $userIP = '127.0.0.1';
        $logStmt = $pdo->prepare("INSERT INTO log_aktivitas (username, aksi, ip_address) VALUES (?, ?, ?)");
        $logStmt->execute([$username, "Menyimpan Skenario SPK: $nama_skenario", $userIP]);

        echo json_encode(['status' => 'success', 'message' => 'Skenario berhasil diarsipkan ke Pangkalan Data.']);
    } catch (Exception $e) {
        echo json_encode(['status' => 'error', 'message' => 'Gagal menyimpan: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Data payload kosong.']);
}
?>
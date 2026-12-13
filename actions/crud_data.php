<?php
// actions/crud_data.php
session_start();

// Panggil config (mundur 1 folder menggunakan '../')
require_once '../includes/config.php'; 

// Proteksi Akses Lapis Kedua
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: ../index.php");
    exit;
}

$role = isset($_SESSION['role']) ? $_SESSION['role'] : 'analis';
$username = $_SESSION['username'];

// 1. PROSES TAMBAH DATA (CREATE)
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['tambah_data'])) {
    if ($role === 'eksekutif') {
        $_SESSION['alert_msg'] = '<div class="alert alert-danger bg-danger bg-opacity-10 border-0 text-danger small fw-medium py-2"><i class="bi bi-x-circle me-2"></i> Akses Ditolak: Eksekutif hanya memiliki hak baca (Read-Only).</div>';
    } else {
        $nama = trim($_POST['nama_lokasi']);
        $status = trim($_POST['status_lahan']);
        $c1 = floatval($_POST['c1']);
        $c2 = floatval($_POST['c2']);
        $c3 = floatval($_POST['c3']);
        $c4 = floatval($_POST['c4']);
        
        $lat = !empty($_POST['latitude']) ? floatval($_POST['latitude']) : null;
        $lng = !empty($_POST['longitude']) ? floatval($_POST['longitude']) : null;
        $geojson = !empty($_POST['geojson_data']) ? trim($_POST['geojson_data']) : null;

        try {
            $stmt = $pdo->prepare("INSERT INTO alternatif_lokasi (nama_lokasi, status_lahan_teks, c1, c2, c3, c4, latitude, longitude, geojson_data) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$nama, $status, $c1, $c2, $c3, $c4, $lat, $lng, $geojson]);
            
            $userIP = $_SERVER['REMOTE_ADDR'];
            if($userIP == '::1') $userIP = '127.0.0.1';
            $logStmt = $pdo->prepare("INSERT INTO log_aktivitas (username, aksi, ip_address) VALUES (?, ?, ?)");
            $logStmt->execute([$username, "Menambahkan lokasi baru: $nama", $userIP]);

            $_SESSION['alert_msg'] = '<div class="alert alert-success bg-success bg-opacity-10 border-0 text-success small fw-medium py-2"><i class="bi bi-check-circle me-2"></i> Entitas lokasi berhasil disuntikkan ke dalam sistem.</div>';
        } catch (PDOException $e) {
            $_SESSION['alert_msg'] = '<div class="alert alert-danger bg-danger bg-opacity-10 border-0 text-danger small fw-medium py-2"><i class="bi bi-exclamation-triangle me-2"></i> Kegagalan Sistem: ' . $e->getMessage() . '</div>';
        }
    }
    // Lempar kembali ke halaman data setelah selesai diproses
    header("Location: ../data.php");
    exit;
}

// 2. PROSES HAPUS DATA (DELETE)
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    if ($role !== 'eksekutif') {
        $id = $_GET['delete'];
        
        $stmtCek = $pdo->prepare("SELECT nama_lokasi FROM alternatif_lokasi WHERE id = ?");
        $stmtCek->execute([$id]);
        $dataHapus = $stmtCek->fetch();
        
        if($dataHapus) {
            $stmt = $pdo->prepare("DELETE FROM alternatif_lokasi WHERE id = ?");
            $stmt->execute([$id]);
            
            $userIP = $_SERVER['REMOTE_ADDR'];
            if($userIP == '::1') $userIP = '127.0.0.1';
            $logStmt = $pdo->prepare("INSERT INTO log_aktivitas (username, aksi, ip_address) VALUES (?, ?, ?)");
            $logStmt->execute([$username, "Menghapus lokasi geospasial: " . $dataHapus['nama_lokasi'], $userIP]);
        }
    }
    header("Location: ../data.php");
    exit;
}

// Jika diakses tanpa parameter, kembalikan secara default
header("Location: ../data.php");
exit;
?>
<?php
// actions/auth.php
session_start();

// Panggil config (mundur 1 folder menggunakan '../')
require_once '../includes/config.php'; 

$userIP = $_SERVER['REMOTE_ADDR'];
if($userIP == '::1') $userIP = '127.0.0.1';

// 1. Validasi Request Method
if ($_SERVER["REQUEST_METHOD"] !== "POST" || !isset($_POST['login'])) {
    header("Location: ../index.php");
    exit;
}

// 2. Cek CSRF Token (Anti-Pembajakan)
if (!isset($_POST['csrf_token']) || !isset($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
    $_SESSION['error_msg'] = "Sesi keamanan tidak valid. Silakan muat ulang halaman.";
    header("Location: ../index.php");
    exit;
}

// 3. Inisialisasi Sesi Proteksi Brute-Force
if (!isset($_SESSION['login_attempts'])) { $_SESSION['login_attempts'] = 0; }
if (!isset($_SESSION['lockout_time'])) { $_SESSION['lockout_time'] = 0; }

// 4. Cek Status Blokir
if ($_SESSION['login_attempts'] >= 3) {
    $waktuTunggu = time() - $_SESSION['lockout_time'];
    if ($waktuTunggu < 60) {
        $sisaWaktu = 60 - $waktuTunggu;
        $_SESSION['error_msg'] = "Akses diblokir sementara. Coba lagi dalam $sisaWaktu detik.";
        header("Location: ../index.php");
        exit;
    } else {
        // Reset jika sudah lewat 60 detik
        $_SESSION['login_attempts'] = 0;
        $_SESSION['lockout_time'] = 0;
    }
}

// 5. Eksekusi Verifikasi Kredensial
$username = trim($_POST['username']);
$password = $_POST['password'];

try {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    // Verifikasi hash Bcrypt
    if ($user && password_verify($password, $user['password'])) {
        // LOGIN BERHASIL
        $logStmt = $pdo->prepare("INSERT INTO log_aktivitas (username, aksi, ip_address) VALUES (?, ?, ?)");
        $logStmt->execute([$username, 'Otorisasi Berhasil: Masuk ke Dasbor Sistem', $userIP]);

        $_SESSION['login_attempts'] = 0;
        $_SESSION['loggedin'] = true;
        $_SESSION['username'] = $user['username'];
        $_SESSION['nama_lengkap'] = $user['nama_lengkap'];
        $_SESSION['role'] = $user['role']; 
        
        header("Location: ../dashboard.php"); 
        exit;
    } else {
        // LOGIN GAGAL
        $_SESSION['login_attempts']++;
        
        $aksiGagal = "Otorisasi Ditolak: Kredensial tidak valid (Percobaan " . $_SESSION['login_attempts'] . ")";
        $logStmt = $pdo->prepare("INSERT INTO log_aktivitas (username, aksi, ip_address) VALUES (?, ?, ?)");
        $logStmt->execute([$username ?: 'Unknown', $aksiGagal, $userIP]);

        if ($_SESSION['login_attempts'] >= 3) {
            $_SESSION['lockout_time'] = time();
            $_SESSION['error_msg'] = "Terlalu banyak percobaan. Akses dibekukan sementara.";
        } else {
            $sisa = 3 - $_SESSION['login_attempts'];
            $_SESSION['error_msg'] = "ID Pengguna atau Sandi tidak valid. Sisa percobaan: $sisa.";
        }
        
        header("Location: ../index.php");
        exit;
    }
} catch (Exception $e) {
    $_SESSION['error_msg'] = "Gangguan Server: Gagal memproses otentikasi.";
    header("Location: ../index.php");
    exit;
}
?>
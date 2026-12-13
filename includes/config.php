<?php
// includes/config.php

// Konfigurasi Kredensial Pangkalan Data
$host = 'localhost'; 
$db   = 'marianus1_geothermal';
$user = 'marianus1_geothermal';      
$pass = getenv('DB_PASS') ?: 'YOUR_DB_PASSWORD';          
$port = '3306';      

// Opsi Keamanan PDO Standar Enterprise
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Interupsi sistem segera jika ada query yang salah
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // Ambil data murni dalam format array asosiatif
    PDO::ATTR_EMULATE_PREPARES   => false,                  // MATIKAN emulasi untuk mencegah SQL Injection absolut
    PDO::MYSQL_ATTR_INIT_COMMAND => "SET time_zone = '+07:00'" // Sinkronisasi otomatis MySQL ke zona waktu WIB
];

try {
    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$db;charset=utf8mb4", $user, $pass, $options);
} catch (\PDOException $e) {
    // Mode Produksi: Jangan tampilkan $e->getMessage() secara mentah ke antarmuka pengguna
    die("
        <div style='font-family: sans-serif; text-align: center; margin-top: 15%; color: #334155;'>
            <h1 style='color: #dc2626; font-weight: 800; font-size: 3rem; margin-bottom: 10px;'>503</h1>
            <h2 style='font-weight: 700;'>KONEKSI PANGKALAN DATA TERPUTUS</h2>
            <p>Sistem gagal melakukan jabat tangan (handshake) dengan server MySQL.<br>Silakan periksa layanan daemon atau hubungi Administrator Jaringan.</p>
        </div>
    ");
}
?>
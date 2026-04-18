<?php
// includes/config.php

$host = 'localhost';
$dbname = 'geothermal_db'; // Ganti dengan nama database cPanel Anda nanti
$username = 'root';        // Ganti dengan username cPanel Anda nanti
$password = '';            // Ganti dengan password cPanel Anda nanti

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    die("Koneksi database gagal: " . $e->getMessage());
}
?>
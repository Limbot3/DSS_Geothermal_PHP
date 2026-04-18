<?php
// Mulai sesi
session_start();

// Hapus semua variabel sesi
$_SESSION = array();

// Hancurkan sesi sepenuhnya
session_destroy();

// Arahkan kembali ke halaman login
header("Location: login.php");
exit;
?>
<?php
// patch_security.php
require_once 'includes/config.php';

try {
    $stmt = $pdo->query("SELECT id, username, password FROM users");
    $users = $stmt->fetchAll();
    
    $diubah = 0;
    foreach ($users as $user) {
        // Cek apakah password sudah berbentuk Bcrypt (biasanya diawali dengan $2y$)
        $info = password_get_info($user['password']);
        if ($info['algoName'] === 'unknown') {
            // Jika belum di-hash, kita hash sekarang
            $hashedPassword = password_hash($user['password'], PASSWORD_BCRYPT);
            $updateStmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
            $updateStmt->execute([$hashedPassword, $user['id']]);
            $diubah++;
        }
    }
    
    echo "<h2 style='color: green; font-family: sans-serif;'>Pembaruan Keamanan Berhasil!</h2>";
    echo "<p style='font-family: sans-serif;'>Sebanyak <strong>$diubah</strong> akun berhasil dienkripsi ke format Bcrypt.</p>";
    echo "<p style='font-family: sans-serif;'>Silakan HAPUS file <code>patch_security.php</code> ini dari server Anda untuk mencegah akses tidak sah.</p>";
    
} catch (PDOException $e) {
    echo "<h2 style='color: red; font-family: sans-serif;'>Gagal Memperbarui Database</h2>";
    echo "<p>" . $e->getMessage() . "</p>";
}
?>
<?php
// audit.php
session_start();
require_once 'includes/config.php'; 

date_default_timezone_set('Asia/Jakarta');

// Proteksi Akses
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: index.php");
    exit;
}

$username = isset($_SESSION['username']) ? strtoupper($_SESSION['username']) : 'ADMINISTRATOR';
$role = isset($_SESSION['role']) ? $_SESSION['role'] : 'analis';

// Cek Otorisasi
$isAuthorized = true;
if ($role === 'analis') {
    $isAuthorized = false;
    $userIP = $_SERVER['REMOTE_ADDR'];
    if($userIP == '::1') $userIP = '127.0.0.1';
    
    $logStmt = $pdo->prepare("INSERT INTO log_aktivitas (username, aksi, ip_address) VALUES (?, ?, ?)");
    $logStmt->execute([$_SESSION['username'], "PELANGGARAN AKSES: Mencoba memasuki area Audit Forensik", $userIP]);
}

$logs = [];
if ($isAuthorized) {
    $stmt = $pdo->query("SELECT * FROM log_aktivitas ORDER BY id DESC LIMIT 200");
    $logs = $stmt->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Audit Forensik | SPK Geotermal</title>
    <link rel="icon" type="image/png" href="assets/gambar/favicon.png?v=<?php echo time(); ?>">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    
    <script>if (localStorage.getItem('spk_theme') === 'light') { document.documentElement.setAttribute('data-theme', 'light'); }</script>

    <link rel="stylesheet" href="assets/css/audit.css?v=<?php echo time(); ?>">
</head>
<body>

<div class="container-fluid p-0">
    <div class="row g-0">
        <div class="col-md-2 sidebar p-4">
            <div class="mb-5 mt-2 text-center">
                <div class="avatar-container mb-3 mx-auto">
                    <div class="admin-icon">
                        <i class="bi bi-person-fill"></i>
                    </div>
                    <div class="led-status" title="Sistem Online"></div>
                </div>
                
                <h6 class="fw-bold mb-1 text-uppercase" style="font-size: 0.85rem; color: var(--gov-text);"><?= htmlspecialchars($username); ?></h6>
                <div style="font-size: 0.65rem; color: var(--gov-muted); letter-spacing: 0.5px; text-transform: uppercase;">
                    Role: <?= htmlspecialchars($role); ?>
                </div>
            </div>
            
            <nav class="nav flex-column text-start flex-grow-1">
                <p class="text-uppercase fw-semibold mb-3 px-3" style="font-size: 0.65rem; color: var(--gov-muted); letter-spacing: 1px;">Navigasi Utama</p>
                <a class="nav-link px-3 py-2" href="index.php"><i class="bi bi-house me-2 opacity-75"></i>Beranda Publik</a>
                <a class="nav-link px-3 py-2" href="dashboard.php"><i class="bi bi-grid-1x2 me-2 opacity-75"></i>Panel Eksekutif</a>
                <a class="nav-link px-3 py-2" href="data.php"><i class="bi bi-map me-2 opacity-75"></i>Repositori Lahan</a>
                <a class="nav-link px-3 py-2" href="riwayat.php"><i class="bi bi-journal-text me-2 opacity-75"></i>Arsip Skenario</a>
                <a class="nav-link active px-3 py-2" href="audit.php"><i class="bi bi-shield-check me-2 opacity-75"></i>Audit Keamanan</a>
            </nav>

            <div class="mt-auto text-center">
                <a class="text-danger text-decoration-none logout-link" style="font-size: 0.85rem; font-weight: 600;" href="logout.php">
                    <i class="bi bi-box-arrow-left" style="font-size: 1.1rem;"></i> Keluar Sesi
                </a>
            </div>
        </div>

        <div class="col-md-10 p-4 p-md-5 position-relative">
            <button id="themeToggleBtn" class="floating-theme-btn" title="Ganti Tema Mode"><i class="bi bi-sun" id="themeIcon"></i></button>

            <?php if (!$isAuthorized): ?>
                <div class="d-flex flex-column align-items-center justify-content-center h-100 text-center" style="min-height: 70vh;">
                    <div class="lock-icon">
                        <i class="bi bi-shield-lock-fill"></i>
                    </div>
                    <h2 class="fw-bold mb-2 page-header-title">AKSES DITOLAK</h2>
                    <p class="mb-4 page-header-subtitle" style="max-width: 500px; line-height: 1.6;">
                        Tingkat otorisasi Anda (<strong><?= htmlspecialchars($role) ?></strong>) tidak mencukupi untuk memasuki Pusat Pemantauan Forensik. Upaya penerobosan ini telah dicatat ke dalam server keamanan.
                    </p>
                    <a href="dashboard.php" class="btn btn-gov-primary px-4 py-2 fw-bold" style="border-radius: var(--radius-compact);">
                        <i class="bi bi-arrow-left me-2"></i> Kembali ke Dasbor
                    </a>
                </div>
            
            <?php else: ?>
                <div class="d-flex justify-content-between align-items-end mb-4 pb-3 border-bottom" style="border-color: var(--gov-border) !important;">
                    <div>
                        <h3 class="page-header-title mb-1" style="font-size: 1.6rem; color: var(--gov-text);">Audit Keamanan Forensik</h3>
                        <p class="mb-0 page-header-subtitle" style="font-size: 0.9rem;">Rekam jejak lalu lintas otorisasi dan operasi sistem</p>
                    </div>
                    <button class="btn btn-gov-primary header-btn" onclick="window.print()">
                        <i class="bi bi-printer me-1"></i> Cetak Log
                    </button>
                </div>

                <div class="card solid-card">
                    <div class="card-body p-0">
                        <div class="table-responsive" style="max-height: 65vh; overflow-y: auto;">
                            <table class="table table-dark-custom align-middle mb-0">
                                <thead style="position: sticky; top: 0; background: var(--gov-surface); z-index: 1;">
                                    <tr>
                                        <th width="20%">TIMESTAMP (SERVER)</th>
                                        <th width="20%">ID PENGGUNA</th>
                                        <th width="15%">ALAMAT IP</th>
                                        <th width="45%">DESKRIPSI AKTIVITAS</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if(empty($logs)): ?>
                                        <tr><td colspan="4" class="text-center py-5" style="color: var(--gov-muted);">Tidak ada aktivitas terekam di dalam server.</td></tr>
                                    <?php else: ?>
                                        <?php foreach($logs as $log): 
                                            $aksi = htmlspecialchars($log['aksi']);
                                            $textClass = 'color: var(--gov-text);';
                                            $icon = '<i class="bi bi-info-circle opacity-75 me-2" style="color: var(--gov-muted);"></i>';
                                            
                                            // Deteksi Jenis Log untuk Pewarnaan
                                            if (stripos($aksi, 'Gagal') !== false || stripos($aksi, 'Ditolak') !== false || stripos($aksi, 'PELANGGARAN') !== false || stripos($aksi, 'Menghapus') !== false) {
                                                $textClass = 'color: var(--gov-status-veto); font-weight: 600;';
                                                $icon = '<i class="bi bi-x-octagon-fill me-2" style="color: var(--gov-status-veto);"></i>';
                                            } elseif (stripos($aksi, 'Berhasil') !== false || stripos($aksi, 'Menambahkan') !== false) {
                                                $textClass = 'color: var(--gov-status-safe); font-weight: 500;';
                                                $icon = '<i class="bi bi-check-circle-fill me-2" style="color: var(--gov-status-safe);"></i>';
                                            } elseif (stripos($aksi, 'Menyimpan') !== false) {
                                                $textClass = 'color: var(--gov-brand); font-weight: 500;';
                                                $icon = '<i class="bi bi-cloud-arrow-up-fill me-2" style="color: var(--gov-brand);"></i>';
                                            }
                                        ?>
                                        <tr>
                                            <td class="log-time"><?= date('Y-m-d H:i:s', strtotime($log['waktu'])) ?></td>
                                            <td class="fw-semibold" style="color: var(--gov-text); font-size: 0.9rem;">
                                                <i class="bi bi-person-fill opacity-50 me-1"></i> <?= htmlspecialchars($log['username']) ?>
                                            </td>
                                            <td>
                                                <span class="log-ip"><?= htmlspecialchars($log['ip_address']) ?></span>
                                            </td>
                                            <td style="<?= $textClass ?> font-size: 0.9rem;">
                                                <?= $icon . $aksi ?>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
            
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script src="assets/js/audit.js?v=<?php echo time(); ?>"></script>

</body>
</html>
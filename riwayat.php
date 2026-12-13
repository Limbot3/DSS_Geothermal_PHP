<?php
// riwayat.php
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

// Tarik Data Riwayat Skenario
$stmt = $pdo->query("SELECT * FROM riwayat_simulasi ORDER BY id DESC");
$riwayat_list = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Arsip Skenario | SPK Geotermal</title>
    <link rel="icon" type="image/png" href="assets/gambar/favicon.png?v=<?php echo time(); ?>">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    
    <script>if (localStorage.getItem('spk_theme') === 'light') { document.documentElement.setAttribute('data-theme', 'light'); }</script>

    <link rel="stylesheet" href="assets/css/riwayat.css?v=<?php echo time(); ?>">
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
                <a class="nav-link active px-3 py-2" href="riwayat.php"><i class="bi bi-journal-text me-2 opacity-75"></i>Arsip Skenario</a>
                <?php if($role !== 'analis'): ?>
                <a class="nav-link px-3 py-2" href="audit.php"><i class="bi bi-shield-check me-2 opacity-75"></i>Log Keamanan</a>
                <?php endif; ?>
            </nav>

            <div class="mt-auto text-center">
                <a class="text-danger text-decoration-none logout-link" style="font-size: 0.85rem; font-weight: 600;" href="logout.php">
                    <i class="bi bi-box-arrow-left" style="font-size: 1.1rem;"></i> Keluar Sesi
                </a>
            </div>
        </div>

        <div class="col-md-10 p-4 p-md-5 position-relative">
            <button id="themeToggleBtn" class="floating-theme-btn" title="Ganti Tema Mode"><i class="bi bi-sun" id="themeIcon"></i></button>

            <div class="d-flex justify-content-between align-items-end mb-4 pb-3 border-bottom" style="border-color: var(--gov-border) !important;">
                <div>
                    <h3 class="page-header-title mb-1" style="font-size: 1.5rem; color: var(--gov-text);">Pustaka Arsip Skenario</h3>
                    <p class="mb-0 page-header-subtitle" style="font-size: 0.9rem; color: var(--gov-muted);">Riwayat penyimpanan hasil kalkulasi DSS Hibrida terenkripsi.</p>
                </div>
            </div>

            <div class="card solid-card">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-dark-custom align-middle">
                            <thead>
                                <tr>
                                    <th width="20%">WAKTU EKSEKUSI</th>
                                    <th width="25%">NOMENKLATUR SKENARIO</th>
                                    <th width="15%">EKSEKUTOR</th>
                                    <th width="15%">VALIDITAS (CR)</th>
                                    <th width="25%">PERINGKAT 1 (PEMENANG)</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(empty($riwayat_list)): ?>
                                    <tr><td colspan="5" class="text-center py-5" style="color: var(--gov-muted);">Belum ada skenario yang diarsipkan.</td></tr>
                                <?php else: ?>
                                    <?php foreach($riwayat_list as $row): 
                                        $rankingData = json_decode($row['hasil_ranking'], true);
                                        $pemenang = isset($rankingData[0]['nama_lokasi']) ? $rankingData[0]['nama_lokasi'] : 'Tidak ada data';
                                        $skorPemenang = isset($rankingData[0]['skor_akhir']) ? number_format($rankingData[0]['skor_akhir'], 4) : '0';
                                    ?>
                                    <tr>
                                        <td>
                                            <div style="color: var(--gov-text); font-size: 0.85rem; font-weight: 500;">
                                                <i class="bi bi-calendar-event me-2 opacity-50"></i><?= date('d M Y', strtotime($row['waktu_eksekusi'])) ?>
                                            </div>
                                            <div style="color: var(--gov-muted); font-size: 0.75rem; margin-top: 4px; padding-left: 20px;">
                                                <i class="bi bi-clock me-1 opacity-50"></i><?= date('H:i', strtotime($row['waktu_eksekusi'])) ?> WIB
                                            </div>
                                        </td>
                                        
                                        <td class="fw-semibold" style="color: var(--gov-brand); font-size: 0.95rem;">
                                            <?= htmlspecialchars($row['nama_skenario']) ?>
                                        </td>
                                        
                                        <td>
                                            <span class="badge bg-secondary bg-opacity-10 border border-secondary border-opacity-25" style="color: var(--gov-text); font-weight: 500; font-size: 0.75rem; letter-spacing: 0.5px;">
                                                <i class="bi bi-person me-1"></i> <?= htmlspecialchars($row['dieksekusi_oleh']) ?>
                                            </span>
                                        </td>
                                        
                                        <td>
                                            <?php if($row['cr_value'] <= 0.1): ?>
                                                <div class="d-inline-flex align-items-center text-success" style="font-weight: 600; font-size: 0.9rem;">
                                                    <?= $row['cr_value'] ?> <i class="bi bi-check-circle-fill ms-2" style="font-size: 0.8rem;"></i>
                                                </div>
                                            <?php else: ?>
                                                <div class="d-inline-flex align-items-center text-danger" style="font-weight: 600; font-size: 0.9rem;">
                                                    <?= $row['cr_value'] ?> <i class="bi bi-exclamation-circle-fill ms-2" style="font-size: 0.8rem;"></i>
                                                </div>
                                            <?php endif; ?>
                                        </td>
                                        
                                        <td>
                                            <div style="color: var(--gov-text); font-weight: 600; font-size: 0.9rem;">
                                                <?= $pemenang ?>
                                            </div>
                                            <div style="color: var(--gov-status-safe); font-size: 0.75rem; font-weight: 600; margin-top: 4px;">
                                                Skor Evaluasi: <?= $skorPemenang ?>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script src="assets/js/riwayat.js?v=<?php echo time(); ?>"></script>

</body>
</html>
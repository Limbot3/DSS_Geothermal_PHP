<?php
// data.php
session_start();
require_once 'includes/config.php'; 

// Proteksi Akses
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: index.php");
    exit;
}
$username = isset($_SESSION['username']) ? strtoupper($_SESSION['username']) : 'ADMINISTRATOR';
$role = isset($_SESSION['role']) ? $_SESSION['role'] : 'analis';

// Tangkap pesan notifikasi dari file actions/crud_data.php jika ada
$alertMsg = '';
if (isset($_SESSION['alert_msg'])) {
    $alertMsg = $_SESSION['alert_msg'];
    unset($_SESSION['alert_msg']); // Hapus notifikasi setelah ditampilkan agar tidak menetap
}

// Logika Pencarian Data (Search & Read)
$searchTerm = '';
if (isset($_GET['search']) && !empty(trim($_GET['search']))) {
    $searchTerm = trim($_GET['search']);
    $stmt = $pdo->prepare("SELECT * FROM alternatif_lokasi WHERE nama_lokasi LIKE ? OR status_lahan_teks LIKE ? ORDER BY id DESC");
    $stmt->execute(["%$searchTerm%", "%$searchTerm%"]);
} else {
    $stmt = $pdo->query("SELECT * FROM alternatif_lokasi ORDER BY id DESC");
}
$alternatif_list = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Data Geospasial | SPK Geotermal</title>
    <link rel="icon" type="image/png" href="assets/gambar/favicon.png?v=<?php echo time(); ?>">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    
    <script>if (localStorage.getItem('spk_theme') === 'light') { document.documentElement.setAttribute('data-theme', 'light'); }</script>

    <link rel="stylesheet" href="assets/css/data.css?v=<?php echo time(); ?>">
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
                <a class="nav-link active px-3 py-2" href="data.php"><i class="bi bi-map me-2 opacity-75"></i>Repositori Lahan</a>
                <a class="nav-link px-3 py-2" href="riwayat.php"><i class="bi bi-journal-text me-2 opacity-75"></i>Arsip Skenario</a>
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

            <div class="d-flex flex-wrap justify-content-between align-items-end mb-4 pb-3 border-bottom" style="border-color: var(--gov-border) !important; gap: 15px;">
                <div>
                    <h3 class="page-header-title mb-1" style="font-size: 1.5rem; color: var(--gov-text);">Repositori Geospasial</h3>
                    <p class="mb-0 page-header-subtitle" style="font-size: 0.9rem; color: var(--gov-muted);">Pangkalan data kandidat prospek panas bumi Nusa Tenggara Timur.</p>
                </div>
                
                <div class="d-flex align-items-center gap-2">
                    <form action="" method="GET" class="search-container m-0">
                        <i class="bi bi-search search-icon"></i>
                        <input type="text" name="search" class="form-control form-control-dark w-100" placeholder="Cari Nomenklatur..." value="<?= htmlspecialchars($searchTerm) ?>" style="padding-left: 36px; padding-right: 36px;">
                        <?php if($searchTerm): ?>
                            <a href="data.php" class="search-clear" title="Hapus Pencarian"><i class="bi bi-x"></i></a>
                        <?php endif; ?>
                    </form>

                    <?php if($role !== 'eksekutif'): ?>
                        <button class="btn btn-gov-primary header-btn" data-bs-toggle="modal" data-bs-target="#addDataModal">
                            <i class="bi bi-plus-lg me-1"></i> Tambah Entitas
                        </button>
                    <?php endif; ?>
                </div>
            </div>

            <?= $alertMsg ?>

            <?php if($searchTerm): ?>
                <div class="mb-3 d-flex align-items-center" style="font-size: 0.85rem; color: var(--gov-text);">
                    <span class="me-2">Menampilkan hasil pencarian untuk: <strong style="color: var(--gov-brand);">"<?= htmlspecialchars($searchTerm) ?>"</strong></span>
                    <a href="data.php" class="text-decoration-none" style="color: var(--gov-muted);"><small>(Reset Filter)</small></a>
                </div>
            <?php endif; ?>

            <div class="card solid-card">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-dark-custom align-middle">
                            <thead>
                                <tr>
                                    <th width="5%" class="text-center"># ID</th>
                                    <th>NOMENKLATUR LOKASI</th>
                                    <th>STATUS TATA RUANG</th>
                                    <th class="text-center">POTENSI (MWE)</th>
                                    <th class="text-center">SUHU PERM. (°C)</th>
                                    <th class="text-center">SUHU RES. (°C)</th>
                                    <th class="text-center">LUAS (KM²)</th>
                                    <?php if($role !== 'eksekutif'): ?><th class="text-center" width="8%">AKSI</th><?php endif; ?>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(empty($alternatif_list)): ?>
                                    <tr><td colspan="8" class="text-center py-5" style="color: var(--gov-muted);">Tidak ada data yang ditemukan.</td></tr>
                                <?php else: ?>
                                    <?php foreach($alternatif_list as $alt): ?>
                                    <tr>
                                        <td class="text-center" style="color: var(--gov-muted); font-size: 0.8rem;"><?= $alt['id'] ?></td>
                                        <td>
                                            <div class="fw-semibold" style="color: var(--gov-text); font-size: 0.95rem;"><?= htmlspecialchars($alt['nama_lokasi']) ?></div>
                                            
                                            <div style="font-size: 0.75rem; color: var(--gov-muted); margin-top: 4px; display: flex; gap: 10px; align-items: center;">
                                                <?php if($alt['latitude'] && $alt['longitude']): ?>
                                                    <span>Lat: <?= $alt['latitude'] ?>, Lng: <?= $alt['longitude'] ?></span>
                                                <?php endif; ?>
                                                
                                                <?php if(!empty($alt['geojson_data'])): ?>
                                                    <?php if($alt['latitude'] && $alt['longitude']): ?> <span style="opacity: 0.5;">|</span> <?php endif; ?>
                                                    <span style="color: var(--gov-brand); font-weight: 500;">Area Terdelineasi</span>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                        <td>
                                            <?php 
                                                $dotColor = 'var(--gov-muted)'; 
                                                $statusTextRaw = strtolower($alt['status_lahan_teks']);
                                                if (strpos($statusTextRaw, 'cagar alam') !== false) {
                                                    $dotColor = 'var(--gov-status-veto)'; 
                                                } elseif (strpos($statusTextRaw, 'taman wisata') !== false || strpos($statusTextRaw, 'hutan lindung') !== false) {
                                                    $dotColor = 'var(--gov-status-warning)'; 
                                                } elseif (strpos($statusTextRaw, 'apl') !== false) {
                                                    $dotColor = 'var(--gov-status-safe)'; 
                                                }
                                            ?>
                                            <div class="d-flex align-items-center gap-2">
                                                <div style="width: 8px; height: 8px; border-radius: 50%; background-color: <?php echo $dotColor; ?>;"></div>
                                                <span style="font-size: 0.8rem; color: var(--gov-text); font-weight: 500;"><?= htmlspecialchars($alt['status_lahan_teks']) ?></span>
                                            </div>
                                        </td>
                                        <td class="text-center" style="color: var(--gov-text); font-weight: 500;"><?= $alt['c1'] ?></td>
                                        <td class="text-center" style="color: var(--gov-text); font-weight: 500;"><?= $alt['c2'] ?></td>
                                        <td class="text-center" style="color: var(--gov-text); font-weight: 500;"><?= $alt['c3'] ?></td>
                                        <td class="text-center" style="color: var(--gov-text); font-weight: 500;"><?= $alt['c4'] ?></td>
                                        
                                        <?php if($role !== 'eksekutif'): ?>
                                        <td class="text-center">
                                            <a href="javascript:void(0);" class="text-danger d-inline-block" style="font-size: 1.15rem; transition: transform 0.2s cubic-bezier(0.4, 0, 0.2, 1);" title="Hapus Entitas" onclick="confirmDelete(<?= $alt['id'] ?>, '<?= addslashes(htmlspecialchars($alt['nama_lokasi'])) ?>')" onmouseover="this.style.transform='scale(1.2)'" onmouseout="this.style.transform='scale(1)'">
                                                <i class="bi bi-trash3"></i>
                                            </a>
                                        </td>
                                        <?php endif; ?>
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

<div class="modal fade" id="addDataModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content smooth-modal border-0">
            <div class="modal-header">
                <h5 class="modal-title fw-bold text-uppercase" style="color: var(--gov-text); font-size: 1rem; letter-spacing: 0.5px;">
                    Registrasi Prospek Baru
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" style="filter: var(--close-filter); font-size: 0.8rem;"></button>
            </div>
            
            <form action="actions/crud_data.php" method="POST">
                
                <div class="modal-body p-4 p-md-5">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label class="form-label">Nomenklatur Lokasi</label>
                            <input type="text" name="nama_lokasi" class="form-control form-control-dark" required placeholder="Cth: Wae Pesi">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Klasifikasi Tata Ruang (KLHK)</label>
                            <select name="status_lahan" class="form-control form-control-dark" required>
                                <option value="">Pilih Status Hukum</option>
                                <option value="Area Penggunaan Lain (APL)">Area Penggunaan Lain (APL)</option>
                                <option value="Taman Wisata Alam (TWA)">Taman Wisata Alam (TWA)</option>
                                <option value="Hutan Lindung (HL)">Hutan Lindung (HL)</option>
                                <option value="Kawasan Cagar Alam (Veto)">Kawasan Cagar Alam (Veto Mutlak)</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Potensi (MWe)</label>
                            <input type="number" step="0.01" name="c1" class="form-control form-control-dark" required placeholder="0">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Suhu Perm. (°C)</label>
                            <input type="number" step="0.01" name="c2" class="form-control form-control-dark" required placeholder="0">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Suhu Res. (°C)</label>
                            <input type="number" step="0.01" name="c3" class="form-control form-control-dark" required placeholder="0">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Luas Area (km²)</label>
                            <input type="number" step="0.01" name="c4" class="form-control form-control-dark" required placeholder="0">
                        </div>
                        
                        <div class="col-md-12 border-top pt-4 mt-2" style="border-color: var(--gov-border) !important;">
                            <label class="form-label mb-3" style="color: var(--gov-text);">Data Geospasial Lanjutan</label>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label" style="font-size: 0.65rem;">Latitude (Titik Pusat)</label>
                                    <input type="number" step="any" name="latitude" class="form-control form-control-dark" placeholder="-8.5000">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" style="font-size: 0.65rem;">Longitude (Titik Pusat)</label>
                                    <input type="number" step="any" name="longitude" class="form-control form-control-dark" placeholder="120.4500">
                                </div>
                                <div class="col-12 mt-3">
                                    <label class="form-label" style="font-size: 0.65rem;">Data Poligon (Format GeoJSON Raw)</label>
                                    <textarea name="geojson_data" class="form-control form-control-dark font-monospace" rows="4" placeholder='{"type": "Feature", "geometry": {"type": "Polygon", "coordinates": [...]}}' style="font-size: 12px;"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer justify-content-between">
                    <button type="button" class="btn text-secondary fw-medium" style="font-size: 0.85rem;" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" name="tambah_data" class="btn btn-gov-primary">
                        Simpan Data
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="deleteConfirmModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 380px;">
        <div class="modal-content smooth-modal border-0">
            <div class="modal-body p-4 p-md-5 text-center">
                <h5 class="fw-bold mb-3" style="color: var(--gov-text); font-size: 1.1rem;">Hapus Data?</h5>
                <p class="mb-4" style="font-size: 0.9rem; color: var(--gov-muted); line-height: 1.5;">Anda yakin ingin menghapus permanen data <strong id="deleteLocationName" style="color: var(--gov-text);">Nama Lokasi</strong>?</p>
                
                <div class="d-flex justify-content-center gap-3">
                    <button type="button" class="btn btn-sm btn-outline-secondary fw-medium px-3" data-bs-dismiss="modal" style="font-size: 0.8rem;">Batal</button>
                    <a href="#" id="btnConfirmDelete" class="btn btn-sm text-white px-3" style="font-size: 0.8rem; font-weight: 500; background-color: #dc2626; border-radius: var(--radius-compact); padding: 8px 20px;">Hapus Permanen</a>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script src="assets/js/data.js?v=<?php echo time(); ?>"></script>
<script>
    function confirmDelete(id, namaLokasi) {
        document.getElementById('deleteLocationName').innerText = namaLokasi;
        // Mengubah arah URL eksekusi ke file backend yang baru
        document.getElementById('btnConfirmDelete').href = 'actions/crud_data.php?delete=' + id;
        var deleteModal = new bootstrap.Modal(document.getElementById('deleteConfirmModal'));
        deleteModal.show();
    }
</script>

</body>
</html>
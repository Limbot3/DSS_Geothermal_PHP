<?php
// dashboard.php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: index.php");
    exit;
}

// Ambil data dari sesi
$username = isset($_SESSION['username']) ? strtoupper($_SESSION['username']) : 'ADMINISTRATOR';
$role = isset($_SESSION['role']) ? $_SESSION['role'] : 'analis';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dasbor Eksekutif | SPK Geotermal</title>
    <link rel="icon" type="image/png" href="assets/gambar/favicon.png?v=<?php echo time(); ?>">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    
    <script>if (localStorage.getItem('spk_theme') === 'light') { document.documentElement.setAttribute('data-theme', 'light'); }</script>

    <link rel="stylesheet" href="assets/css/dashboard.css?v=<?php echo time(); ?>">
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
                <a class="nav-link active px-3 py-2" href="dashboard.php"><i class="bi bi-grid-1x2 me-2 opacity-75"></i>Panel Eksekutif</a>
                <a class="nav-link px-3 py-2" href="data.php"><i class="bi bi-map me-2 opacity-75"></i>Repositori Lahan</a>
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
            <div class="kop-surat-print">
                <h2>KEMENTERIAN ENERGI DAN SUMBER DAYA MINERAL REPUBLIK INDONESIA</h2>
                <h1>DIREKTORAT JENDERAL EBTKE</h1>
                <p>Gedung Slamet Bratanata, Jl. Pegangsaan Timur No.1, Menteng, Jakarta Pusat 10320</p>
                <p style="margin-top: 15px; font-weight: bold; font-size: 12pt; border-top: 1px solid #000; padding-top: 5px;">NOTA SINTESIS KELAYAKAN EKSPLORASI GEOTERMAL PROVINSI NTT</p>
                <p style="font-style: italic; margin-top: 2px;">Dicetak oleh Sistem Otomatis pada: <?php echo date('d F Y, H:i'); ?> WIB</p>
            </div>

            <button id="themeToggleBtn" class="floating-theme-btn" title="Ganti Tema Mode"><i class="bi bi-sun" id="themeIcon"></i></button>

            <div class="d-flex justify-content-between align-items-end mb-4 pb-3 border-bottom" style="border-color: var(--gov-border) !important;">
                <div>
                    <h3 class="page-header-title mb-1" style="font-size: 1.6rem; color: var(--gov-text);">DSS Geothermal Analitik</h3>
                    <p class="mb-0 page-header-subtitle" style="font-size: 0.9rem;">Engine Komputasi: Hibrida (Veto Hukum, AHP, SAW)</p>
                </div>
                <div class="text-end text-muted small pe-2 d-none d-md-block" style="color: var(--gov-muted);">
                    <i class="bi bi-hdd-network me-1"></i> Node Server Aktif
                </div>
            </div>

            <div class="yt-tabs">
                <div class="yt-tab active" onclick="switchTab('tab-ringkasan', this)"><i class="bi bi-bar-chart-fill me-1 opacity-75"></i> Ringkasan Eksekutif</div>
                <div class="yt-tab" onclick="switchTab('tab-transparansi', this)"><i class="bi bi-calculator me-1 opacity-75"></i> Transparansi Kalkulasi</div>
            </div>

            <div id="alert-container"></div>

            <div id="tab-ringkasan" class="tab-pane" style="display: block;">
                <div class="row">
                    <div class="col-xl-4 mb-4">
                        <div class="card solid-card h-100">
                            <div class="card-header d-flex align-items-center">
                                <i class="bi bi-gear-wide-connected text-primary me-2"></i>
                                <span class="fw-bold text-uppercase" style="letter-spacing: 0.5px; color: var(--gov-text); font-size: 0.85rem;">Konfigurasi Matriks AHP</span>
                            </div>
                            <div class="card-body">
                                <div class="alert bg-primary bg-opacity-10 border border-primary border-opacity-25 mb-4" style="font-size: 0.8rem; line-height: 1.5; color: var(--gov-brand);">
                                    <i class="bi bi-info-circle me-2"></i> Input dataset perbandingan berpasangan (Pairwise) untuk 4 Kriteria Geotermal.
                                </div>
                                <form id="ahpForm">
                                    <div class="mb-4">
                                        <textarea id="matrixInput" class="form-control form-control-dark font-monospace" rows="8" style="font-size: 12px; resize: none; border-radius: var(--radius-compact);">
[
  [1, 2, 3, 4],
  [0.5, 1, 2, 3],
  [0.333, 0.5, 1, 2],
  [0.25, 0.333, 0.5, 1]
]</textarea>
                                    </div>
                                    <button type="submit" class="btn btn-gov-primary w-100 py-3 fw-bold text-uppercase" id="btnProses">
                                        <i class="bi bi-cpu me-2"></i> Eksekusi Komputasi
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-8 mb-4">
                        <div class="card solid-card h-100">
                            <div class="card-header d-flex align-items-center">
                                <i class="bi bi-list-ol text-warning me-2"></i>
                                <span class="fw-bold text-uppercase" style="letter-spacing: 0.5px; color: var(--gov-text); font-size: 0.85rem;">Output Perankingan Keputusan</span>
                            </div>
                            <div class="card-body d-flex flex-column p-4">
                                <div class="row g-3 mb-4" id="executiveSummary" style="display: none;">
                                    <div class="col-md-4">
                                        <div class="kpi-card" style="border-color: rgba(59, 130, 246, 0.3) !important;">
                                            <p class="text-uppercase mb-1 fw-bold" style="font-size: 0.65rem; color: var(--gov-muted);">Entitas Diuji</p>
                                            <h3 class="fw-bold mb-0" style="color: var(--gov-brand);" id="sumTotal">0</h3>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="kpi-card" style="border-color: rgba(16, 185, 129, 0.3) !important;">
                                            <p class="text-uppercase mb-1 fw-bold" style="font-size: 0.65rem; color: var(--gov-muted);">Rekomendasi Layak</p>
                                            <h3 class="fw-bold mb-0" style="color: #10b981;" id="sumAman">0</h3>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="kpi-card" style="border-color: rgba(239, 68, 68, 0.3) !important;">
                                            <p class="text-uppercase mb-1 fw-bold" style="font-size: 0.65rem; color: var(--gov-muted);">Veto Hukum (Gugur)</p>
                                            <h3 class="fw-bold mb-0" style="color: #ef4444;" id="sumVeto">0</h3>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="table-responsive mb-4" style="max-height: 250px; overflow-y: auto;">
                                    <table class="table table-dark-custom align-middle mb-0" id="resultTable">
                                        <thead>
                                            <tr>
                                                <th width="10%" class="text-center">RANK</th>
                                                <th>ALTERNATIF LOKASI</th>
                                                <th>STATUS TATA RUANG</th>
                                                <th width="20%" class="text-center">SKOR PREFERENSI</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td colspan="4" class="py-5 text-center border-0" style="color: var(--gov-muted);">
                                                    <i class="bi bi-inbox fs-2 d-block mb-2 opacity-50"></i>
                                                    <em>Menunggu transmisi dataset...</em>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                
                                <div class="mt-auto pt-4 border-top" id="barChartContainer" style="display: none; border-color: var(--gov-border) !important;">
                                    <div style="position: relative; height: 200px; width: 100%;"><canvas id="rankingChart"></canvas></div>
                                </div>

                                <div id="mapContainer" class="mt-4 rounded-3 border" style="height: 350px; width: 100%; display: none; overflow: hidden; z-index: 1; border-color: var(--gov-border) !important;">
                                    <div id="geothermalMap" style="height: 100%; width: 100%;"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row" id="reportSection" style="display: none;">
                    <div class="col-12 mb-4">
                        <div class="card solid-card">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <div>
                                    <i class="bi bi-file-text text-primary me-2"></i>
                                    <span class="fw-bold text-uppercase" style="letter-spacing: 0.5px; color: var(--gov-text); font-size: 0.85rem;">Laporan Kesimpulan Eksekutif & Peta Jalan</span>
                                </div>
                            </div>
                            <div class="card-body p-4 p-md-5">
                                <div class="row visual-row border-bottom pb-4 mb-4" style="border-color: var(--gov-border) !important;">
                                    <div class="col-md-6 text-center border-end" style="border-color: var(--gov-border) !important;">
                                        <h6 class="fw-bold text-uppercase mb-3" style="font-size: 0.75rem; letter-spacing: 1px; color: var(--gov-muted);">Proporsi Kelayakan Lahan</h6>
                                        <div style="position: relative; height: 220px; width: 100%; display: flex; justify-content: center;"><canvas id="proportionChart"></canvas></div>
                                    </div>
                                    <div class="col-md-6 text-center" id="fundamentalSection">
                                        <h6 class="fw-bold text-uppercase mb-2" style="font-size: 0.75rem; letter-spacing: 1px; color: var(--gov-brand);">
                                            <i class="bi bi-clipboard-data me-1"></i> Fokus Fundamental <span id="fundTitle" style="color: var(--gov-text);"></span>
                                        </h6>
                                        <div style="position: relative; height: 220px; width: 100%; display: flex; justify-content: center;"><canvas id="fundamentalChart"></canvas></div>
                                        <div id="criteriaPercentages" class="mt-2 d-flex flex-wrap justify-content-center gap-1"></div>
                                    </div>
                                </div>
                                
                                <div class="row narasi-row">
                                    <div class="col-12">
                                        <h6 class="fw-bold text-uppercase mb-4 border-bottom pb-2" style="font-size: 0.85rem; letter-spacing: 1px; color: var(--gov-brand); border-color: var(--gov-border) !important;">I. Nota Sintesis Analisis Multi-Kriteria (AHP-SAW)</h6>
                                        <ul class="rekomendasi-list mb-5" id="recommendationText"></ul>

                                        <h6 class="fw-bold text-uppercase mb-4 mt-5 border-bottom pb-2" style="font-size: 0.85rem; letter-spacing: 1px; color: var(--gov-brand); border-color: var(--gov-border) !important;">II. Peta Jalan (Roadmap) Eksekusi Teknis</h6>
                                        <div class="roadmap-timeline" id="strategyRoadmap"></div>

                                        <div class="tanda-tangan-print">
                                            <p style="margin-bottom: 60px;">Jakarta, <?php echo date('d F Y'); ?><br><b>Analis Sistem Keputusan Geotermal EBTKE</b></p>
                                            <p><b><u><?php echo htmlspecialchars($username); ?></u></b><br>NIP. 19802010 2026 04 1</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="mt-4 pt-3 border-top text-center w-100" style="border-color: var(--gov-border) !important;">
                                    <button class="btn btn-sm btn-outline-primary fw-medium px-4 py-2 me-3" style="border-radius: var(--radius-compact);" onclick="simpanSkenario()">
                                        <i class="bi bi-cloud-arrow-up me-1"></i> Simpan Skenario
                                    </button>
                                    <button class="btn btn-sm btn-outline-secondary fw-medium px-4 py-2" style="border-radius: var(--radius-compact);" onclick="window.print()">
                                        <i class="bi bi-printer me-1"></i> Cetak Dokumen
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div id="tab-transparansi" class="tab-pane" style="display: none;">
                <div class="row">
                    <div class="col-12 mb-4">
                        <div class="card solid-card">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <div><i class="bi bi-check-circle text-success me-2"></i><span class="fw-bold text-uppercase" style="letter-spacing: 0.5px; color: var(--gov-text); font-size: 0.85rem;">1. Validasi Konsistensi & Pembobotan Pakar (AHP)</span></div>
                                <button class="btn btn-sm btn-outline-primary fw-medium px-3" style="border-radius: var(--radius-compact);" onclick="showAHPMatrix()">Lihat Matriks AHP</button>
                            </div>
                            <div class="card-body p-4">
                                <div class="alert bg-success bg-opacity-10 border border-success border-opacity-25 text-success mb-4" id="crAlert" style="font-size: 0.85rem; display: none;"></div>
                                <div class="table-responsive">
                                    <table class="table table-dark-custom align-middle mb-0">
                                        <thead><tr><th class="text-start">KRITERIA (COST/BENEFIT)</th><th class="text-center">BOBOT RELATIF (EIGEN)</th><th class="text-center">PERSENTASE</th></tr></thead>
                                        <tbody id="weightsTbody"><tr><td colspan="3" class="py-4 text-center" style="color: var(--gov-muted);"><em>Silakan eksekusi komputasi terlebih dahulu.</em></td></tr></tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 mb-4">
                        <div class="card solid-card">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <div><i class="bi bi-table text-primary me-2"></i><span class="fw-bold text-uppercase" style="letter-spacing: 0.5px; color: var(--gov-text); font-size: 0.85rem;">2. Matriks Keputusan & Normalisasi (SAW)</span></div>
                                <button class="btn btn-sm btn-outline-primary fw-medium px-3" style="border-radius: var(--radius-compact);" onclick="showSAWMatrix()">Lihat Matriks SAW</button>
                            </div>
                            <div class="card-body p-4">
                                <div class="table-responsive">
                                    <table class="table table-dark-custom align-middle mb-0">
                                        <thead><tr><th>ALTERNATIF LOKASI</th><th class="text-center">C1 (NORM)</th><th class="text-center">C2 (NORM)</th><th class="text-center">C3 (NORM)</th><th class="text-center">C4 (NORM)</th><th class="text-center">SKOR AKHIR (V)</th></tr></thead>
                                        <tbody id="normTbody"><tr><td colspan="6" class="py-4 text-center" style="color: var(--gov-muted);"><em>Silakan eksekusi komputasi terlebih dahulu.</em></td></tr></tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<div class="modal fade" id="validatorModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content smooth-modal border-0">
            <div class="modal-header">
                <h5 class="modal-title fw-bold text-uppercase" style="letter-spacing: 0.5px; color: var(--gov-text); font-size: 1rem;">
                    <i class="bi bi-shield-check text-success me-2"></i> Sertifikat Validasi Pembobotan
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" style="filter: var(--close-filter);"></button>
            </div>
            <div class="modal-body p-4 p-md-5">
                <div class="text-center mb-4">
                    <h6 class="text-uppercase mb-1" style="font-size: 0.75rem; letter-spacing: 1px; color: var(--gov-muted);">Kriteria Analisis Fundamental</h6>
                    <h5 class="fw-bold" style="color: var(--gov-brand);" id="valKriteria">Nama Kriteria</h5>
                </div>
                <div class="row text-center mb-4 border-top border-bottom py-4" style="border-color: var(--gov-border) !important;">
                    <div class="col-6 border-end" style="border-color: var(--gov-border) !important;">
                        <p class="mb-1" style="font-size: 0.7rem; letter-spacing: 1px; color: var(--gov-muted);">BOBOT EIGEN VECTOR</p>
                        <h3 class="fw-bold mb-0" style="color: var(--gov-text);" id="valBobot">0.0000</h3>
                    </div>
                    <div class="col-6">
                        <p class="mb-1" style="font-size: 0.7rem; letter-spacing: 1px; color: var(--gov-muted);">PROPORSI PERSENTASE</p>
                        <h3 class="fw-bold text-success mb-0" id="valPct">0%</h3>
                    </div>
                </div>
                <div class="mb-4">
                    <p class="small mb-3" style="text-align: justify; line-height: 1.8; color: var(--gov-muted);">Nilai bobot ini disintesis secara komputasional menggunakan <strong>Metode Analytic Hierarchy Process (AHP)</strong> yang dipostulatkan oleh Thomas L. Saaty. Pembobotan diekstraksi dari matriks perbandingan berpasangan (<em>Pairwise</em>).</p>
                    <p class="small mb-0" style="text-align: justify; line-height: 1.8; color: var(--gov-muted);">Keabsahan matematis dari nilai ini ditinjau dari Rasio Konsistensi (<em>Consistency Ratio / CR</em>) matriks. Nilai CR saat ini tercatat sebesar <strong id="valCR" style="color: var(--gov-text);">0.000</strong>.</p>
                </div>
                <div id="valStatusBox" class="p-3 text-center rounded bg-success bg-opacity-10 border border-success border-opacity-25 text-success fw-medium text-uppercase" style="font-size: 0.8rem; letter-spacing: 0.5px;">
                    <i class="bi bi-check2-circle me-1"></i> Status: Konsisten & Valid Terverifikasi
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalAHP" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content smooth-modal border-0">
            <div class="modal-header">
                <h5 class="modal-title fw-bold text-uppercase" style="letter-spacing: 0.5px; color: var(--gov-text); font-size: 1rem;">
                    <i class="bi bi-grid-3x3 text-primary me-2"></i> Matriks Perbandingan Berpasangan (AHP)
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" style="filter: var(--close-filter);"></button>
            </div>
            <div class="modal-body p-4">
                <h6 class="small mb-3 text-uppercase fw-bold" style="color: var(--gov-muted);">Langkah 1: Matriks Input & Total Kolom</h6>
                <div class="table-responsive mb-4"><table class="table table-bordered table-dark-custom text-center align-middle mb-0" id="ahpInputTable"></table></div>
                <h6 class="small mb-3 text-uppercase fw-bold" style="color: var(--gov-muted);">Langkah 2: Matriks Normalisasi & Ekstraksi Eigen Vector</h6>
                <div class="table-responsive"><table class="table table-bordered table-dark-custom text-center align-middle mb-0" id="ahpNormTable"></table></div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalSAW" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content smooth-modal border-0">
            <div class="modal-header">
                <h5 class="modal-title fw-bold text-uppercase" style="letter-spacing: 0.5px; color: var(--gov-text); font-size: 1rem;">
                    <i class="bi bi-table text-success me-2"></i> Detail Perhitungan Keputusan (SAW)
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" style="filter: var(--close-filter);"></button>
            </div>
            <div class="modal-body p-4">
                <h6 class="small mb-3 text-uppercase fw-bold" style="color: var(--gov-muted);">Langkah 1: Matriks Keputusan Mentah (X) & Pencarian Max/Min</h6>
                <div class="table-responsive mb-4"><table class="table table-bordered table-dark-custom text-center align-middle mb-0" id="sawRawTable"></table></div>
                <h6 class="small mb-3 text-uppercase fw-bold" style="color: var(--gov-muted);">Langkah 2: Normalisasi (R) * Bobot (W) = Skor Preferensi Akhir (V)</h6>
                <div class="table-responsive"><table class="table table-bordered table-dark-custom text-center align-middle mb-0" id="sawCalcTable"></table></div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="saveScenarioModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content smooth-modal border-0">
            <div class="modal-header">
                <h5 class="modal-title fw-bold text-uppercase" style="letter-spacing: 0.5px; color: var(--gov-text); font-size: 1rem;">
                    <i class="bi bi-cloud-arrow-up text-primary me-2"></i> Pengarsipan Skenario
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" style="filter: var(--close-filter);"></button>
            </div>
            <div class="modal-body p-4">
                <div class="alert bg-warning bg-opacity-10 border border-warning border-opacity-25 text-warning small fw-medium mb-4" style="line-height: 1.6;">
                    <i class="bi bi-info-circle me-2"></i>Sistem akan merekam matriks keputusan fundamental, rasio konsistensi (CR), dan resolusi peringkat akhir ke dalam Pangkalan Data.
                </div>
                <div class="mb-3">
                    <label class="form-label">Nomenklatur Dokumen</label>
                    <input type="text" id="inputNamaSkenario" class="form-control form-control-dark" placeholder="Cth: Resolusi Investasi Geotermal Q3 2026" autocomplete="off">
                </div>
            </div>
            <div class="modal-footer p-3">
                <button type="button" class="btn btn-sm btn-outline-secondary fw-medium px-3" data-bs-dismiss="modal">BATAL</button>
                <button type="button" class="btn btn-sm btn-gov-primary px-4" id="btnConfirmSaveScenario">
                    SIMPAN ARSIP
                </button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script src="assets/js/app.js?v=<?php echo time(); ?>"></script>
<script src="assets/js/dashboard.js?v=<?php echo time(); ?>"></script>

</body>
</html>
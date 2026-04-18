<?php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: login.php");
    exit;
}

$username = isset($_SESSION['username']) ? strtoupper($_SESSION['username']) : 'ADMINISTRATOR';

// 1. Panggil koneksi database dan otak perhitungan AHP
require_once 'includes/config.php';
require_once 'includes/hitung_ahp.php';

// 2. Ambil data mentah dari MySQL
$stmt = $pdo->query("SELECT * FROM data_lokasi");
$data_mentah = $stmt->fetchAll();

// 3. Proses kalkulasi AHP (Sudah diurutkan berdasarkan skor tertinggi)
$data_hasil = hitungSkorAHP($data_mentah);

// Ambil 3 lokasi terbaik untuk diagram
$top3 = array_slice($data_hasil, 0, 3);
$max_score = (!empty($top3)) ? $top3[0]['skor_akhir'] : 1;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Analisis - Sistem Rekomendasi Geothermal</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f5f7fa; min-height: 100vh; display: flex; }
        .sidebar { width: 250px; background: linear-gradient(180deg, #2c3e50 0%, #34495e 100%); box-shadow: 2px 0 10px rgba(0,0,0,0.1); display: flex; flex-direction: column; min-height: 100vh; }
        .admin-section { padding: 20px; text-align: center; border-bottom: 1px solid #34495e; }
        .admin-icon { width: 60px; height: 60px; background: #2ecc71; border-radius: 50%; margin: 0 auto 10px; display: flex; align-items: center; justify-content: center; font-size: 30px; color: white; }
        .admin-title { color: white; font-size: 16px; font-weight: bold; letter-spacing: 1px; word-wrap: break-word; }
        .nav-menu { flex: 1; padding: 20px 0; }
        .nav-item { display: flex; align-items: center; padding: 15px 25px; color: white; text-decoration: none; transition: all 0.3s ease; border-left: 3px solid transparent; }
        .nav-item:hover, .nav-item.active { background: rgba(255,255,255,0.15); border-left-color: #2ecc71; }
        .nav-icon { width: 40px; height: 40px; background: rgba(255,255,255,0.2); border-radius: 8px; margin-right: 15px; display: flex; align-items: center; justify-content: center; font-size: 20px; }
        .main-content { flex: 1; display: flex; flex-direction: column; }
        .result-section { flex: 1; padding: 40px; background: white; }
        .page-title { font-size: 36px; font-weight: bold; color: #34495e; margin-bottom: 30px; }
        .section-title { font-size: 24px; font-weight: bold; color: #2c3e50; margin-bottom: 20px; }
        .preference-table { width: 100%; max-width: 600px; border-collapse: collapse; margin-bottom: 40px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); overflow: hidden; }
        .preference-table th { background: #34495e; color: white; padding: 15px; text-align: center; }
        .preference-table td { padding: 15px; text-align: center; border-bottom: 1px solid #ecf0f1; color: #2c3e50; }
        .ranking-section { background: linear-gradient(135deg, #3498db 0%, #2980b9 100%); padding: 40px; color: white; display: flex; justify-content: space-between; gap: 40px; }
        .ranking-container { flex: 1; }
        .ranking-table { width: 100%; border-collapse: collapse; background: rgba(255,255,255,0.1); border-radius: 10px; overflow: hidden; }
        .ranking-table th, .ranking-table td { padding: 15px; text-align: center; border-bottom: 1px solid rgba(255,255,255,0.2); }
        .chart-container { flex: 1; text-align: center; }
        .chart { width: 300px; height: 250px; margin: 0 auto 30px; display: flex; align-items: end; justify-content: center; gap: 20px; padding: 20px; background: rgba(255,255,255,0.1); border-radius: 15px; }
        .bar { width: 60px; background: linear-gradient(180deg, #2ecc71 0%, #27ae60 100%); border-radius: 5px 5px 0 0; position: relative; transition: height 1s ease-out; }
        .bar::after { content: attr(data-value); position: absolute; top: -25px; left: 50%; transform: translateX(-50%); color: white; font-weight: bold; font-size: 11px; }
        .bar-label { position: absolute; bottom: -25px; left: 50%; transform: translateX(-50%); font-size: 10px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; width: 60px; }
        .download-btn { background: rgba(255,255,255,0.2); color: white; padding: 12px 25px; border: 2px solid white; border-radius: 8px; font-weight: bold; cursor: pointer; text-decoration: none; display: inline-block; transition: 0.3s; }
        .download-btn:hover { background: white; color: #2980b9; }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="admin-section">
            <div class="admin-icon">👤</div>
            <div class="admin-title"><?= htmlspecialchars($username) ?></div>
        </div>
        <nav class="nav-menu">
            <a href="index.php" class="nav-item"><div class="nav-icon">🏠</div><div class="nav-text">HOME</div></a>
            <a href="data.php" class="nav-item"><div class="nav-icon">💾</div><div class="nav-text">INPUT DATA</div></a>
            <a href="hasil.php" class="nav-item active"><div class="nav-icon">📊</div><div class="nav-text">HASIL</div></a>
            <a href="logout.php" class="nav-item"><div class="nav-icon">🚪</div><div class="nav-text">LOG OUT</div></a>
        </nav>
    </div>
    
    <div class="main-content">
        <div class="result-section">
            <h1 class="page-title">HASIL ANALISIS</h1>
            <h2 class="section-title">Nilai Preferensi AHP</h2>
            <table class="preference-table">
                <thead><tr><th>No</th><th>Lokasi Wilayah</th><th>Skor Akhir</th></tr></thead>
                <tbody>
                    <?php if (empty($data_hasil)): ?>
                        <tr><td colspan="3">Tidak ada data untuk dianalisis.</td></tr>
                    <?php else: ?>
                        <?php foreach ($data_hasil as $i => $row): ?>
                            <tr>
                                <td><?= $i + 1 ?></td>
                                <td><strong><?= htmlspecialchars($row['lokasi']) ?></strong></td>
                                <td><?= $row['skor_akhir'] ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        
        <div class="ranking-section">
            <div class="ranking-container">
                <h2 class="section-title" style="color:white;">PERANGKINGAN</h2>
                <table class="ranking-table">
                    <thead><tr><th>Rank</th><th>Lokasi</th><th>Skor</th></tr></thead>
                    <tbody>
                        <?php foreach (array_slice($data_hasil, 0, 5) as $i => $row): ?>
                            <tr>
                                <td>#<?= $i + 1 ?></td>
                                <td><?= htmlspecialchars($row['lokasi']) ?></td>
                                <td><?= $row['skor_akhir'] ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            
            <div class="chart-container">
                <h3 style="margin-bottom:20px;">Diagram Rekomendasi (Top 3)</h3>
                <div class="chart">
                    <?php foreach ($top3 as $row): 
                        $height = ($row['skor_akhir'] / $max_score) * 180;
                    ?>
                        <div class="bar" style="height: <?= $height ?>px;" data-value="<?= $row['skor_akhir'] ?>">
                            <span class="bar-label"><?= htmlspecialchars($row['lokasi']) ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
                <?php 
                    $txt_content = "LAPORAN HASIL AHP GEOTHERMAL\n\n";
                    foreach($data_hasil as $i => $r) {
                        $txt_content .= ($i+1) . ". " . $r['lokasi'] . " : " . $r['skor_akhir'] . "\n";
                    }
                ?>
                <button class="download-btn" onclick="downloadTxt()">⬇️ Unduh Laporan (.txt)</button>
            </div>
        </div>
    </div>

    <script>
        function downloadTxt() {
            const content = <?= json_encode($txt_content) ?>;
            const blob = new Blob([content], { type: 'text/plain' });
            const url = window.URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = 'Laporan_Analisis_AHP.txt';
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
        }
    </script>
</body>
</html>
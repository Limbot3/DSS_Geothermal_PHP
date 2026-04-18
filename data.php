<?php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: login.php");
    exit;
}

$username = isset($_SESSION['username']) ? strtoupper($_SESSION['username']) : 'ADMINISTRATOR';

// 1. Panggil koneksi database dan fungsi AHP
require_once 'includes/config.php';
require_once 'includes/hitung_ahp.php';

// 2. Proses Insert Data Baru jika form dikirim (POST)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['hitung_ahp'])) {
    $lokasi = trim($_POST['lokasi']);
    $patahan = floatval($_POST['patahan']);
    $pemukiman = floatval($_POST['pemukiman']);
    $sumber_air = floatval($_POST['sumber_air']);
    $lahan = floatval($_POST['lahan']);

    if (!empty($lokasi)) {
        $stmt = $pdo->prepare("INSERT INTO data_lokasi (lokasi, patahan, pemukiman, sumber_air, lahan) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$lokasi, $patahan, $pemukiman, $sumber_air, $lahan]);
        
        // Refresh halaman agar form bersih dan data ter-update
        header("Location: data.php");
        exit;
    }
}

// 3. Proses Hapus Data (GET)
if (isset($_GET['hapus'])) {
    $id_hapus = intval($_GET['hapus']);
    $stmt = $pdo->prepare("DELETE FROM data_lokasi WHERE id = ?");
    $stmt->execute([$id_hapus]);
    header("Location: data.php");
    exit;
}

// 4. Ambil seluruh data dari Database
$stmt = $pdo->query("SELECT * FROM data_lokasi");
$data_mentah = $stmt->fetchAll();

// 5. Eksekusi Kalkulasi AHP!
$data_hasil = hitungSkorAHP($data_mentah);

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Administrator - AHP System</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background-color: #2c3e50; color: white; }
        .container { display: flex; min-height: 100vh; }
        .sidebar { width: 200px; background-color: #34495e; padding: 20px; }
        .admin-profile { text-align: center; margin-bottom: 30px; }
        .admin-avatar { width: 60px; height: 60px; background-color: #27ae60; border-radius: 50%; margin: 0 auto 10px; display: flex; align-items: center; justify-content: center; font-size: 24px; }
        .admin-title { font-size: 12px; font-weight: bold; letter-spacing: 1px; word-wrap: break-word; }
        .nav-menu { list-style: none; }
        .nav-item { margin-bottom: 15px; }
        .nav-link { display: flex; align-items: center; padding: 10px; color: #bdc3c7; text-decoration: none; border-radius: 5px; transition: background-color 0.3s; }
        .nav-link:hover, .nav-link.active { background-color: #2c3e50; color: white; }
        .nav-icon { margin-right: 10px; font-size: 16px; }
        .main-content { flex: 1; padding: 0; }
        .input-section { background-color: #ecf0f1; color: #2c3e50; padding: 30px 40px; }
        .section-title { font-size: 32px; font-weight: bold; margin-bottom: 30px; color: #2c3e50; }
        .method-info { background-color: #234861; color: white; padding: 15px; border-radius: 8px; margin-bottom: 25px; text-align: center; }
        .form-group { margin-bottom: 20px; }
        .form-label { display: block; margin-bottom: 8px; font-weight: 500; font-size: 16px; }
        .form-input { width: 100%; padding: 12px 15px; border: 2px solid #bdc3c7; border-radius: 5px; font-size: 14px; background-color: white; }
        .input-container { position: relative; }
        .input-suffix { position: absolute; right: 15px; top: 50%; transform: translateY(-50%); color: #7f8c8d; }
        .calculate-btn { background-color: #34495e; color: white; padding: 15px 30px; border: none; border-radius: 5px; font-weight: bold; cursor: pointer; float: right; margin-top: 20px; display: flex; align-items: center; gap: 10px; transition: background-color 0.3s;}
        .calculate-btn:hover { background-color: #2c3e50; }
        .normalization-section { background-color: #34495e; padding: 40px; color: white; }
        .ahp-matrix-section { background-color: #2c3e50; padding: 20px; margin-bottom: 30px; border-radius: 8px; }
        .ahp-matrix { width: 100%; border-collapse: collapse; margin-bottom: 15px; }
        .ahp-matrix th, .ahp-matrix td { border: 1px solid #4a5f7a; padding: 8px; text-align: center; font-size: 12px; }
        .ahp-matrix th { background-color: #34495e; font-weight: bold; }
        .weight-display { display: flex; justify-content: space-around; margin-top: 15px; }
        .weight-item { text-align: center; padding: 10px; background-color: #34495e; border-radius: 5px; }
        .cr-info { margin-top: 10px; padding: 8px; background-color: #34495e; border-radius: 5px; text-align: center; font-size: 12px; }
        .cr-good { color: #27ae60; }
        .norm-table { width: 100%; border-collapse: collapse; background-color: #2c3e50; border-radius: 8px; overflow: hidden;}
        .norm-table th, .norm-table td { padding: 15px 8px; text-align: center; border: 1px solid #4a5f7a; font-size: 13px;}
        .norm-table th { background-color: #34495e; font-weight: bold; }
        .action-buttons { text-align: center; margin-top: 30px; }
        .check-result-btn { background-color: #27ae60; color: white; padding: 15px 30px; border: none; border-radius: 8px; font-weight: bold; cursor: pointer; display: inline-flex; align-items: center; gap: 10px; text-decoration: none; }
        .delete-btn { background-color: #e74c3c; color: white; padding: 6px 12px; border: none; border-radius: 5px; font-size: 12px; cursor: pointer; text-decoration: none; display: inline-block;}
        .delete-btn:hover { background-color: #c0392b; }
        .rank-gold { color: #f1c40f; font-weight: bold; }
        .rank-silver { color: #95a5a6; font-weight: bold; }
        .rank-bronze { color: #d35400; font-weight: bold; }
    </style>
</head>
<body>
    <div class="container">
        <div class="sidebar">
            <div class="admin-profile">
                <div class="admin-avatar">👤</div>
                <div class="admin-title"><?php echo htmlspecialchars($username); ?></div>
            </div>
            <nav>
                <ul class="nav-menu">
                    <li class="nav-item"><a href="index.php" class="nav-link"><span class="nav-icon">🏠</span><span>HOME</span></a></li>
                    <li class="nav-item"><a href="data.php" class="nav-link active"><span class="nav-icon">💾</span><span>INPUT DATA</span></a></li>
                    <li class="nav-item"><a href="hasil.php" class="nav-link"><span class="nav-icon">📊</span><span>HASIL</span></a></li>
                    <li class="nav-item"><a href="logout.php" class="nav-link"><span class="nav-icon">🚪</span><span>LOG OUT</span></a></li>
                </ul>
            </nav>
        </div>
        
        <div class="main-content">
            <div class="input-section">
                <h1 class="section-title">INPUT DATA - SISTEM AHP</h1>
                <div class="method-info">
                    <h3>🔬 METODE AHP (Analytical Hierarchy Process)</h3>
                </div>

                <form method="POST" action="data.php">
                    <div class="form-group">
                        <label class="form-label">Lokasi Alternatif</label>
                        <input type="text" class="form-input" name="lokasi" placeholder="Masukkan nama lokasi alternatif" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Radius ke Patahan Aktif</label>
                        <div class="input-container">
                            <input type="number" class="form-input" name="patahan" min="0" step="0.1" required>
                            <span class="input-suffix">km</span>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Radius ke Pemukiman</label>
                        <div class="input-container">
                            <input type="number" class="form-input" name="pemukiman" min="0" step="0.1" required>
                            <span class="input-suffix">km</span>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Radius ke Sumber Air</label>
                        <div class="input-container">
                            <input type="number" class="form-input" name="sumber_air" min="0" step="0.1" required>
                            <span class="input-suffix">km</span>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Radius ke Lahan Agraria</label>
                        <div class="input-container">
                            <input type="number" class="form-input" name="lahan" min="0" step="0.1" required>
                            <span class="input-suffix">km</span>
                        </div>
                    </div>
                    
                    <button type="submit" name="hitung_ahp" class="calculate-btn">
                        <span>🧮</span> SIMPAN & HITUNG AHP
                    </button>
                    <div style="clear: both;"></div>
                </form>
            </div>
            
            <div class="normalization-section">
                <div class="ahp-matrix-section">
                    <h3 class="ahp-title">📊 MATRIKS PERBANDINGAN AHP</h3>
                    <table class="ahp-matrix">
                        <thead><tr><th>Kriteria</th><th>Patahan</th><th>Pemukiman</th><th>Sumber Air</th><th>Lahan</th></tr></thead>
                        <tbody>
                            <tr><td><strong>Patahan Aktif</strong></td><td>1</td><td>1/3</td><td>1/5</td><td>3</td></tr>
                            <tr><td><strong>Pemukiman</strong></td><td>3</td><td>1</td><td>2</td><td>4</td></tr>
                            <tr><td><strong>Sumber Air</strong></td><td>5</td><td>1/2</td><td>1</td><td>7</td></tr>
                            <tr><td><strong>Lahan Agraria</strong></td><td>1/3</td><td>1/4</td><td>1/7</td><td>1</td></tr>
                        </tbody>
                    </table>
                    <div class="weight-display">
                        <div class="weight-item"><div class="label">Patahan Aktif</div><div class="value">18.5%</div></div>
                        <div class="weight-item"><div class="label">Pemukiman</div><div class="value">41.2%</div></div>
                        <div class="weight-item"><div class="label">Sumber Air</div><div class="value">26.8%</div></div>
                        <div class="weight-item"><div class="label">Lahan Agraria</div><div class="value">13.5%</div></div>
                    </div>
                    <div class="cr-info"><span class="cr-good">✅ Consistency Ratio: 0.08 (Acceptable - CR < 0.10)</span></div>
                </div>

                <h2 class="norm-title">HASIL ANALISIS AHP</h2>
                <table class="norm-table">
                    <thead>
                        <tr><th>Lokasi</th><th>Patahan</th><th>Pemukiman</th><th>S.Air</th><th>Lahan</th><th>Norm Patahan</th><th>Norm Pemukiman</th><th>Norm S.Air</th><th>Norm Lahan</th><th>Skor AHP</th><th>Ranking</th><th>Aksi</th></tr>
                    </thead>
                    <tbody>
                        <?php if (empty($data_hasil)): ?>
                            <tr><td colspan="12" style="color:#7f8c8d; font-style:italic;">Belum ada data di Database. Silakan input data.</td></tr>
                        <?php else: ?>
                            <?php foreach ($data_hasil as $index => $row): 
                                $ranking = $index + 1;
                                $rankClass = ''; $rankIcon = '';
                                if ($ranking === 1) { $rankClass = 'rank-gold'; $rankIcon = '🥇'; }
                                elseif ($ranking === 2) { $rankClass = 'rank-silver'; $rankIcon = '🥈'; }
                                elseif ($ranking === 3) { $rankClass = 'rank-bronze'; $rankIcon = '🥉'; }
                            ?>
                            <tr>
                                <td><strong><?= htmlspecialchars($row['lokasi']) ?></strong></td>
                                <td><?= $row['patahan'] ?></td>
                                <td><?= $row['pemukiman'] ?></td>
                                <td><?= $row['sumber_air'] ?></td>
                                <td><?= $row['lahan'] ?></td>
                                <td><?= $row['norm_patahan'] ?></td>
                                <td><?= $row['norm_pemukiman'] ?></td>
                                <td><?= $row['norm_sumber_air'] ?></td>
                                <td><?= $row['norm_lahan'] ?></td>
                                <td><strong><?= $row['skor_akhir'] ?></strong></td>
                                <td class="<?= $rankClass ?>"><?= $rankIcon ?> #<?= $ranking ?></td>
                                <td>
                                    <a href="data.php?hapus=<?= $row['id'] ?>" class="delete-btn" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">🗑️ Hapus</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
                <div class="action-buttons">
                    <a href="hasil.php" class="check-result-btn">
                        <span>📊</span> ANALISIS HASIL AHP
                    </a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
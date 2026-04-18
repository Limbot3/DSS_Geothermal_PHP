<?php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: login.php");
    exit;
}

$lokasiAlternatif = "-"; $normPatahan = "-"; $normPemukiman = "-"; $normSumberAir = "-"; $normLahanAgraria = "-"; $showSuccess = false;

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['hitung'])) {
    $lokasiAlternatif = $_POST['lokasiAlternatif'];
    $radiusPatahan = floatval($_POST['radiusPatahan']);
    $radiusPemukiman = floatval($_POST['radiusPemukiman']);
    $radiusSumberAir = floatval($_POST['radiusSumberAir']);
    $radiusLahanAgraria = floatval($_POST['radiusLahanAgraria']);

    $maxPatahan = max($radiusPatahan, 100); $maxPemukiman = max($radiusPemukiman, 100);
    $maxSumberAir = max($radiusSumberAir, 100); $maxLahanAgraria = max($radiusLahanAgraria, 100);

    $normPatahan = number_format($radiusPatahan / $maxPatahan, 3);
    $normPemukiman = number_format($radiusPemukiman / $maxPemukiman, 3);
    $normSumberAir = number_format($radiusSumberAir / $maxSumberAir, 3);
    $normLahanAgraria = number_format($radiusLahanAgraria / $maxLahanAgraria, 3);
    $showSuccess = true;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Input Normalisasi - Sistem Rekomendasi Geothermal</title>
    <style> body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f5f7fa; margin:0; display:flex; min-height:100vh;} .sidebar { width: 250px; background: linear-gradient(180deg, #2c3e50 0%, #34495e 100%); } .nav-menu { padding: 20px 0; } .nav-item { display: flex; align-items: center; padding: 15px 25px; color: white; text-decoration: none; } .main-content { flex: 1; padding: 40px; } .form-group { margin-bottom: 20px; display: flex; align-items: center; } .form-label { width: 300px; } .form-input { flex: 1; height: 50px; padding: 0 15px; border: 2px solid #bdc3c7; border-radius: 8px; } .calculate-btn { background: #34495e; color: white; padding: 15px 30px; border: none; border-radius: 8px; cursor: pointer; float: right; margin-top: 20px;} .normalization-section { margin-top: 50px; background: #34495e; color: white; padding: 20px;} table { width: 100%; border-collapse: collapse; background: rgba(255,255,255,0.1); } th, td { padding: 15px; text-align: center; border: 1px solid rgba(255,255,255,0.2); } </style>
</head>
<body>
    <div class="sidebar">
        <nav class="nav-menu">
            <a href="index.php" class="nav-item">HOME</a>
            <a href="data.php" class="nav-item active">INPUT DATA AHP</a>
            <a href="hasil.php" class="nav-item">HASIL</a>
        </nav>
    </div>
    
    <div class="main-content">
        <h1>INPUT DATA NORMALISASI SEDERHANA</h1>
        <form method="POST" action="input.php">
            <div class="form-group"><label class="form-label">Lokasi Alternatif</label><input type="text" class="form-input" name="lokasiAlternatif" required></div>
            <div class="form-group"><label class="form-label">Radius Patahan (15%)</label><input type="number" class="form-input" name="radiusPatahan" step="0.01" required></div>
            <div class="form-group"><label class="form-label">Radius Pemukiman (40%)</label><input type="number" class="form-input" name="radiusPemukiman" step="0.01" required></div>
            <div class="form-group"><label class="form-label">Radius Sumber Air (25%)</label><input type="number" class="form-input" name="radiusSumberAir" step="0.01" required></div>
            <div class="form-group"><label class="form-label">Radius Lahan (20%)</label><input type="number" class="form-input" name="radiusLahanAgraria" step="0.01" required></div>
            <button type="submit" name="hitung" class="calculate-btn">HITUNG</button>
            <div style="clear: both;"></div>
        </form>

        <div class="normalization-section" id="normalization-section">
            <h2>NORMALISASI</h2>
            <table>
                <thead><tr><th>Lokasi</th><th>Patahan</th><th>Pemukiman</th><th>Sumber Air</th><th>Lahan</th></tr></thead>
                <tbody><tr><td><?php echo $lokasiAlternatif; ?></td><td><?php echo $normPatahan; ?></td><td><?php echo $normPemukiman; ?></td><td><?php echo $normSumberAir; ?></td><td><?php echo $normLahanAgraria; ?></td></tr></tbody>
            </table>
        </div>
    </div>
    <script>
        <?php if($showSuccess): ?>
            document.getElementById('normalization-section').scrollIntoView({ behavior: 'smooth' });
            setTimeout(() => { alert('Normalisasi berhasil dihitung!'); }, 500);
        <?php endif; ?>
    </script>
</body>
</html>
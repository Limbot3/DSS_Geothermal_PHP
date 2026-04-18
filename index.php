<?php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: login.php");
    exit;
}
$username = isset($_SESSION['username']) ? strtoupper($_SESSION['username']) : 'ADMINISTRATOR';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Rekomendasi Kelayakan Pembangunan Geothermal</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: url('assets/gambar/cek.jpg') center center / cover no-repeat fixed; min-height: 100vh; display: flex; }
        .sidebar { width: 250px; background: linear-gradient(180deg, #6a9377 0%, #34495e 100%); box-shadow: 2px 0 10px rgba(0,0,0,0.1); display: flex; flex-direction: column; min-height: 100vh; }
        .admin-section { padding: 20px; text-align: center; border-bottom: 1px solid #34495e; }
        .admin-icon { width: 60px; height: 60px; background: #2ecc71; border-radius: 50%; margin: 0 auto 10px; display: flex; align-items: center; justify-content: center; }
        .admin-icon::before { content: "👤"; font-size: 30px; color: white; }
        .admin-title { color: white; font-size: 16px; font-weight: bold; letter-spacing: 1px; word-wrap: break-word; }
        .nav-menu { flex: 1; padding: 20px 0; }
        .nav-item { display: flex; align-items: center; padding: 15px 25px; color: white; text-decoration: none; transition: all 0.3s ease; border-left: 3px solid transparent; }
        .nav-item:hover { background: rgba(255,255,255,0.1); border-left-color: #2ecc71; }
        .nav-item.active { background: rgba(255,255,255,0.15); border-left-color: #2ecc71; }
        .nav-icon { width: 40px; height: 40px; background: rgba(255,255,255,0.2); border-radius: 8px; margin-right: 15px; display: flex; align-items: center; justify-content: center; font-size: 20px; }
        .nav-text { font-weight: 600; font-size: 14px; letter-spacing: 0.5px; }
        .main-content { flex: 1; padding: 40px; display: flex; align-items: center; justify-content: center; }
        .title-container { text-align: center; background: rgba(255,255,255,0.1); padding: 60px 40px; border-radius: 20px; box-shadow: 0 20px 40px rgba(0,0,0,0.1); backdrop-filter: blur(10px); max-width: 600px; }
        .main-title { font-size: 48px; font-weight: bold; color: #2c3e50; margin-bottom: 20px; line-height: 1.2; text-shadow: 2px 2px 4px rgba(0,0,0,0.1); background: rgba(255, 255, 255, 0.7); padding: 10px; border-radius: 10px; }
        .subtitle { font-size: 20px; color: #2c3e50; margin-bottom: 30px; font-weight: 600; background: rgba(255, 255, 255, 0.7); padding: 5px; border-radius: 5px; display: inline-block; }
        .decorative-line { width: 100px; height: 4px; background: linear-gradient(90deg, #2ecc71, #3498db); margin: 0 auto; border-radius: 2px; }
        @media (max-width: 768px) { body { flex-direction: column; } .sidebar { width: 100%; min-height: auto; } .nav-menu { display: flex; overflow-x: auto; padding: 10px 0; } .nav-item { min-width: 120px; flex-direction: column; text-align: center; padding: 10px; } .nav-icon { margin-right: 0; margin-bottom: 5px; } .main-content { padding: 20px; } .title-container { padding: 40px 20px; } .main-title { font-size: 32px; } }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="admin-section">
            <div class="admin-icon"></div>
            <div class="admin-title"><?php echo htmlspecialchars($username); ?></div>
        </div>
        <nav class="nav-menu">
            <a href="index.php" class="nav-item active"><div class="nav-icon">🏠</div><div class="nav-text">HOME</div></a>
            <a href="data.php" class="nav-item"><div class="nav-icon">💾</div><div class="nav-text">INPUT DATA</div></a>
            <a href="hasil.php" class="nav-item"><div class="nav-icon">📊</div><div class="nav-text">HASIL</div></a>
            <a href="logout.php" class="nav-item"><div class="nav-icon">🚪</div><div class="nav-text">LOG OUT</div></a>
        </nav>
    </div>
    
    <div class="main-content">
        <div class="title-container">
            <h1 class="main-title">SISTEM REKOMENDASI KELAYAKAN PEMBANGUNAN GEOTHERMAL</h1>
            <p class="subtitle">Platform analisis dan evaluasi potensi energi geothermal</p>
            <div class="decorative-line"></div>
        </div>
    </div>

    <script>
        document.querySelectorAll('.nav-item').forEach(item => {
            item.addEventListener('mouseenter', function() { this.style.transform = 'translateX(5px)'; });
            item.addEventListener('mouseleave', function() { this.style.transform = 'translateX(0)'; });
        });
    </script>
</body>
</html>
<?php
// index.php
session_start();

// 1. GENERATE CSRF TOKEN (Anti-Pembajakan Form)
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// 2. Tangkap pesan error dari actions/auth.php jika ada
$errorMessage = "";
if (isset($_SESSION['error_msg'])) {
    $errorMessage = $_SESSION['error_msg'];
    unset($_SESSION['error_msg']); // Hapus setelah ditampilkan
}

$isLoggedIn = isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true;

// Cek status blokir untuk disable input form
$isLocked = false;
if (isset($_SESSION['login_attempts']) && $_SESSION['login_attempts'] >= 3) {
    if (isset($_SESSION['lockout_time']) && (time() - $_SESSION['lockout_time'] < 60)) {
        $isLocked = true;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Resmi | SPK Geothermal NTT</title>
    <link rel="icon" type="image/png" href="assets/gambar/favicon.png?v=<?php echo time(); ?>">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    
    
    <script>
        if (localStorage.getItem('spk_theme') === 'light') {
            document.documentElement.setAttribute('data-theme', 'light');
        }
    </script>

    <link rel="stylesheet" href="assets/css/index.css?v=<?php echo time(); ?>">
</head>
<body>

    <nav class="navbar navbar-expand-lg fixed-top navbar-gov" id="mainNav">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="#">
                <i class="bi bi-shield-check fs-3 me-2" id="navIcon" style="color: #60a5fa; transition: color 0.3s;"></i>
                <div class="d-flex flex-column">
                    <span class="navbar-brand-text lh-1">PORTAL SPK</span>
                    <span class="navbar-brand-subtitle">GEOTHERMAL PROV. NTT</span>
                </div>
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <i class="bi bi-list fs-2" style="color: #64748b;"></i>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item"><a class="nav-link" href="#beranda">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link" href="#informasi">Informasi Sistem</a></li>
                    <li class="nav-item"><a class="nav-link" href="#integrasi">Integrasi Data</a></li>
                    <li class="nav-item ms-lg-3 mt-3 mt-lg-0">
                        <?php if($isLoggedIn): ?>
                            <a class="btn btn-gov-primary py-2 px-4" href="dashboard.php"><i class="bi bi-speedometer2 me-2"></i> Panel Eksekutif</a>
                        <?php else: ?>
                            <button class="btn btn-gov-primary py-2 px-4" data-bs-toggle="modal" data-bs-target="#loginModal"><i class="bi bi-shield-lock-fill me-2"></i> Otorisasi Akses</button>
                        <?php endif; ?>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <section id="beranda" class="hero-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <div class="hero-badge text-uppercase"><i class="bi bi-check2-circle me-1"></i> Sistem Validasi Veto Hukum & Geospasial</div>
                    <h1 class="hero-title">Sistem Pendukung Keputusan Eksplorasi Geothermal</h1>
                    <p class="hero-subtitle">Mendukung transisi energi terbarukan di Nusa Tenggara Timur melalui analisis cerdas berbasis metode Hibrida (AHP-SAW) yang patuh terhadap regulasi tata ruang dan lingkungan hidup</p>
                    <div class="d-flex gap-3">
                        <?php if($isLoggedIn): ?>
                            <a href="dashboard.php" class="btn btn-gov-primary"><i class="bi bi-speedometer2 me-2"></i> Masuk Panel Eksekutif</a>
                        <?php else: ?>
                            <button data-bs-toggle="modal" data-bs-target="#loginModal" class="btn btn-gov-primary"><i class="bi bi-shield-lock-fill me-2"></i> Otorisasi Sistem</button>
                        <?php endif; ?>
                        <a href="#informasi" class="btn btn-gov-outline">Tinjau Modul Teknis</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="informasi" class="informasi-section">
        <div class="container-fluid pe-0 informasi-content"> 
            <div class="row align-items-center">
                <div class="col-lg-5 offset-lg-1 mb-5 mb-lg-0 py-5">
                    <h2 class="section-title-white">Pilar Analisis Keputusan</h2>
                    <div class="section-divider-white"></div>
                    <p class="text-light fs-5 lh-lg" style="opacity: 0.95;">Sistem ini dibangun dengan mengintegrasikan komputasi matematis presisi tinggi dan kepatuhan mutlak terhadap regulasi negara</p>
                    <p class="text-info mt-4 fw-bold" style="font-size: 0.85rem; letter-spacing: 1px;"><i class=""></i> </p>
                </div>
                
                <div class="col-lg-6 py-5 pe-0">
                    <div class="d-flex flex-column gap-3 align-items-end">
                        
                        <div class="pillar-shape shape-1" onclick="triggerChat('hibrida')">
                            <div class="pillar-content">
                                <div class="pillar-icon"><i class="bi bi-cpu"></i></div>
                                <span class="pillar-text">Metode Hibrida Terpadu</span>
                            </div>
                        </div>
                        
                        <div class="pillar-shape shape-2" onclick="triggerChat('veto')">
                            <div class="pillar-content">
                                <div class="pillar-icon"><i class="bi bi-shield-lock"></i></div>
                                <span class="pillar-text">Sistem Veto Hukum</span>
                            </div>
                        </div>
                        
                        <div class="pillar-shape shape-3" onclick="triggerChat('geospasial')">
                            <div class="pillar-content">
                                <div class="pillar-icon"><i class="bi bi-geo-alt"></i></div>
                                <span class="pillar-text">Kalibrasi Geospasial</span>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="integrasi" class="integration-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <span class="badge fw-bold mb-3 px-3 py-2 text-uppercase" style="background: #dbeafe; color: #1d4ed8; border: 1px solid #bfdbfe;">Sumber Data Resmi</span>
                    <h2 class="fw-bold mb-4" style="font-size: 2.5rem; color: #1e3a8a;">Terhubung dengan Geothermal Data Repository</h2>
                    <p class="lh-lg mb-4" style="font-size: 1.05rem; color: #475569;">Sistem ini mengacu pada data geospasial dan teknis mutakhir yang dirilis oleh <strong>Portal GENESIS (Geothermal Energy Information System)</strong> dari Direktorat Jenderal EBTKE, ESDM Republik Indonesia</p>
                    <a href="https://genesis.ebtke.esdm.go.id/gdr/" target="_blank" class="btn btn-gov-primary py-2 px-4 rounded-3 fw-bold text-uppercase" style="letter-spacing: 1px; background: #ffffff; color: #2563eb; border: 2px solid #2563eb;"><i class="bi bi-box-arrow-up-right me-2"></i> Verifikasi Data Geospasial</a>
                </div>
                <div class="col-lg-5 offset-lg-1">
                    <div class="card p-2 rounded-4" style="background: #f8fafc; border: 1px solid #e2e8f0; transform: perspective(1000px) rotateY(-5deg); box-shadow: -15px 15px 30px rgba(0,0,0,0.08);">
                        <div class="d-flex align-items-center px-3 py-2 border-bottom border-light"><div class="d-flex gap-1 me-3"><div class="rounded-circle bg-danger" style="width:12px; height:12px;"></div><div class="rounded-circle bg-warning" style="width:12px; height:12px;"></div><div class="rounded-circle bg-success" style="width:12px; height:12px;"></div></div><div class="bg-white border rounded px-3 py-1 flex-grow-1 text-center" style="font-size: 0.7rem; color: #64748b;">genesis.ebtke.esdm.go.id</div></div>
                        <img src="assets/gambar/genesis.png" alt="Data Geospasial" class="img-fluid rounded-bottom-3 border-top">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer class="gov-footer">
        <div class="container">
            <div class="row mb-4">
                <div class="col-lg-5 pe-lg-5 mb-4">
                    <div class="d-flex align-items-center mb-3"><i class="bi bi-shield-check fs-2 me-2" style="color: #60a5fa;"></i><h5 class="text-white fw-bold mb-0">DSS GEOTHERMAL NTT</h5></div>
                    <p class="small lh-lg mb-0" style="color: #bfdbfe;">Sistem cerdas berbasis web untuk memfasilitasi pengambilan keputusan strategis dalam menentukan prioritas lokasi eksplorasi panas bumi yang ramah lingkungan dan taat regulasi</p>
                </div>
                <div class="col-lg-3 mb-4 footer-links">
                    <h6>TAUTAN AKSES</h6>
                    <a href="#beranda"><i class="bi bi-chevron-right small me-1"></i> Beranda Publik</a>
                    <a href="#" data-bs-toggle="modal" data-bs-target="#loginModal"><i class="bi bi-chevron-right small me-1"></i> Otorisasi Administrator</a>
                    <a href="https://genesis.ebtke.esdm.go.id/gdr/"><i class="bi bi-chevron-right small me-1"></i> Portal ESDM GENESIS</a>
                </div>
                <div class="col-lg-4 mb-4">
                    <h6>HAK KEKAYAAN INTELEKTUAL</h6>
                    <div class="d-flex align-items-start mt-3">
                        <i class="bi bi-c-circle fs-4 me-3" style="color: #60a5fa;"></i>
                        <div><p class="text-white fw-bold mb-1 text-uppercase" style="letter-spacing: 0.5px;">Marianus William Bala Wawin</p><p class="small mb-0" style="color: #bfdbfe;">Program Studi Sistem Informasi<br>Universitas Atma Jaya</p></div>
                    </div>
                </div>
            </div>
            <div class="border-top pt-4 text-center text-md-start d-md-flex justify-content-between align-items-center" style="border-color: rgba(255,255,255,0.1) !important;">
                <p class="mb-0 small">&copy; <?= date('Y') ?> Universitas Atma Jaya. Hak Cipta Dilindungi.</p>
                <p class="mb-0 small mt-2 mt-md-0"><span class="badge px-2 py-1 text-uppercase" style="background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2); letter-spacing: 1px;">Database Secured with Bcrypt</span></p>
            </div>
        </div>
    </footer>

    <button class="chat-toggle-btn" onclick="toggleChat()" id="chatToggleBtn">
        <i class="bi bi-robot"></i>
    </button>

    <div class="chat-widget" id="chatWidget">
        <div class="chat-header">
            <div class="chat-header-info">
                <div class="chat-avatar"><i class="bi bi-robot"></i></div>
                <div>
                    <h6 class="mb-0 fw-bold" style="font-size: 1rem; letter-spacing: 0.5px;">Limbot</h6>
                    <div class="d-flex align-items-center mt-1">
                        <span class="rounded-circle bg-success me-1" style="width: 8px; height: 8px; display: inline-block;"></span>
                        <small style="font-size: 0.65rem; color: #93c5fd; letter-spacing: 0.5px; text-transform: uppercase;">Asisten SPK Geotermal</small>
                    </div>
                </div>
            </div>
            <button type="button" class="btn-close btn-close-white" style="font-size: 0.75rem;" onclick="toggleChat()"></button>
        </div>
        
        <div class="chat-body" id="chatBody">
            <div class="chat-bubble-wrapper wrapper-bot">
                <div class="chat-bot-icon"><i class="bi bi-robot"></i></div>
                <div class="chat-bubble bubble-bot">
                    Salam! Saya adalah <strong>Limbot</strong>, asisten virtual yang terhubung dengan <em>engine</em> matematis SPK Geotermal.<br><br>Klik pilar di sebelah kiri, dan saya akan memberikan detail analisis teknisnya! ⚡
                </div>
            </div>
            
            <div class="typing-indicator" id="typingIndicator">
                <div class="dot"></div><div class="dot"></div><div class="dot"></div>
            </div>
        </div>
        
        <div class="chat-footer">
            <i class="bi bi-cpu me-1"></i> Respon digenerate secara presisi oleh Limbot.
        </div>
    </div>

    <div class="modal fade" id="loginModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
        <div class="modal-dialog modal-dialog-centered" style="max-width: 400px;">
            <div class="modal-content solid-modal border-0">
                <div class="modal-header p-4 border-bottom">
                    <h5 class="modal-title fw-bold text-uppercase" style="letter-spacing: 1px; font-size: 1.05rem; color: #1e3a8a;">
                        <i class="bi bi-shield-lock-fill me-2" style="color: #2563eb;"></i> Otorisasi Sistem
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4 p-md-5">
                    
                    <?php if (!empty($errorMessage)): ?>
                        <div class="alert alert-danger py-2 px-3 small text-center fw-bold rounded-2 mb-4" style="background: #fef2f2; border: 1px solid #fecaca; color: #dc2626;"><i class="bi bi-exclamation-triangle-fill me-2"></i><?= htmlspecialchars($errorMessage); ?></div>
                    <?php endif; ?>

                    <form id="loginForm" method="POST" action="actions/auth.php">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

                        <div class="mb-3 position-relative">
                            <label class="form-label-login text-uppercase d-block mb-2">ID Pengguna</label>
                            <div class="position-relative">
                                <i class="bi bi-person-fill input-icon"></i>
                                <input type="text" class="form-control form-control-login py-2" name="username" placeholder="Masukkan NIP / ID..." required autocomplete="off" <?= ($isLocked) ? 'disabled' : '' ?>>
                            </div>
                        </div>
                        <div class="mb-4 position-relative">
                            <label class="form-label-login text-uppercase d-flex justify-content-between mb-2">Kata Sandi <a href="#" class="text-decoration-none text-capitalize" style="font-size: 0.7rem; color: #2563eb;" onclick="alert('Hubungi Administrator Database Server.');"></a></label>
                            <div class="position-relative">
                                <i class="bi bi-key-fill input-icon"></i>
                                <input type="password" class="form-control form-control-login py-2" name="password" id="password" placeholder="••••••••" required <?= ($isLocked) ? 'disabled' : '' ?>>
                                <i class="bi bi-eye-slash-fill password-toggle" id="toggleIcon" onclick="togglePassword()"></i>
                            </div>
                        </div>
                        <button type="submit" name="login" class="btn btn-gov-primary w-100 py-2 mt-2 rounded-2" style="letter-spacing: 1px;" id="loginBtn" <?= ($isLocked) ? 'disabled' : '' ?>>Verifikasi Kredensial <i class="bi bi-arrow-right ms-2"></i></button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script src="assets/js/index.js?v=<?php echo time(); ?>"></script>
    
    <?php if (!empty($errorMessage)): ?>
    <script> 
        document.addEventListener('DOMContentLoaded', function() { 
            var loginModal = new bootstrap.Modal(document.getElementById('loginModal')); 
            loginModal.show(); 
        }); 
    </script>
    <?php endif; ?>
</body>
</html>
<?php
session_start();
$errorMessage = "";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Simulasi database (Nanti bisa diganti dengan query SELECT ke tabel 'users')
    $validCredentials = [
        'admin' => 'admin123',
        'user' => 'user123',
        'administrator' => 'admin',
        'testuser' => 'testpass'
    ];

    if (array_key_exists($username, $validCredentials) && $validCredentials[$username] === $password) {
        $_SESSION['loggedin'] = true;
        $_SESSION['username'] = $username;
        header("Location: index.php");
        exit;
    } else {
        $errorMessage = "Username atau password salah!";
    }
}

if(isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true){
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Rekomendasi Geothermal</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: url('assets/gambar/cover.jpg') center center / cover no-repeat fixed; min-height: 100vh; display: flex; align-items: center; justify-content: center; position: relative; overflow: hidden; }
        .bg-animation { position: absolute; width: 100%; height: 100%; overflow: hidden; z-index: 1; }
        .floating-shape { position: absolute; background: rgba(255, 255, 255, 0.1); border-radius: 50%; animation: float 6s ease-in-out infinite; }
        .shape1 { width: 80px; height: 80px; top: 20%; left: 10%; animation-delay: 0s; }
        .shape2 { width: 120px; height: 120px; top: 60%; left: 80%; animation-delay: 2s; }
        .shape3 { width: 60px; height: 60px; top: 80%; left: 20%; animation-delay: 4s; }
        .shape4 { width: 100px; height: 100px; top: 10%; left: 70%; animation-delay: 1s; }
        @keyframes float { 0%, 100% { transform: translateY(0px) rotate(0deg); } 50% { transform: translateY(-20px) rotate(180deg); } }
        .login-container { background: rgba(255, 255, 255, 0.2); padding: 50px 40px; border-radius: 20px; box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1); backdrop-filter: blur(20px); width: 100%; max-width: 450px; text-align: center; position: relative; z-index: 2; animation: slideIn 0.8s ease-out; }
        @keyframes slideIn { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
        .logo-section { margin-bottom: 40px; }
        .logo { width: 80px; height: 80px; background: transparent; border-radius: 50%; margin: 0 auto 20px; display: flex; align-items: center; justify-content: center; font-size: 35px; color: white; box-shadow: 0 10px 30px rgba(228, 18, 18, 0.3); animation: pulse 2s infinite; }
        @keyframes pulse { 0% { transform: scale(1); } 50% { transform: scale(1.05); } 100% { transform: scale(1); } }
        .system-subtitle { font-size: 16px; color: #ecf0f1; margin-bottom: 30px; font-weight: 500; }
        .login-form { text-align: left; }
        .form-group { margin-bottom: 25px; position: relative; }
        .form-label { display: block; font-size: 14px; font-weight: 600; color: #ecf0f1; margin-bottom: 8px; }
        .form-input { width: 100%; height: 55px; padding: 0 20px 0 50px; border: 2px solid #e0e6ed; border-radius: 12px; font-size: 16px; transition: all 0.3s ease; background: #f8f9fa; }
        .form-input:focus { outline: none; border-color: #3498db; background: white; box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1); }
        .input-icon { position: absolute; left: 18px; top: 50%; transform: translateY(-50%); font-size: 18px; color: #7f8c8d; transition: color 0.3s ease; }
        .form-input:focus + .input-icon { color: #3498db; }
        .password-toggle { position: absolute; right: 18px; top: 50%; transform: translateY(-50%); cursor: pointer; font-size: 18px; color: #7f8c8d; transition: color 0.3s ease; }
        .password-toggle:hover { color: #3498db; }
        .forgot-password { text-align: right; margin-bottom: 30px; }
        .forgot-password a { color: #ecf0f1; text-decoration: none; font-size: 14px; transition: color 0.3s ease; }
        .forgot-password a:hover { color: #3498db; text-decoration: underline; }
        .login-btn { width: 100%; height: 55px; background: linear-gradient(135deg, #3498db 0%, #2980b9 100%); color: white; border: none; border-radius: 12px; font-size: 18px; font-weight: bold; cursor: pointer; transition: all 0.3s ease; box-shadow: 0 5px 15px rgba(52, 152, 219, 0.3); position: relative; overflow: hidden; }
        .login-btn:hover { transform: translateY(-2px); box-shadow: 0 8px 25px rgba(52, 152, 219, 0.4); }
        .error-message { background: #fee; color: #c33; padding: 12px; border-radius: 8px; margin-bottom: 20px; border-left: 4px solid #e74c3c; display: <?php echo !empty($errorMessage) ? 'block' : 'none'; ?>; }
        @media (max-width: 480px) { .login-container { padding: 30px 25px; margin: 20px; } }
    </style>
</head>
<body>
    <div class="bg-animation">
        <div class="floating-shape shape1"></div>
        <div class="floating-shape shape2"></div>
        <div class="floating-shape shape3"></div>
        <div class="floating-shape shape4"></div>
    </div>

    <div class="login-container">
        <div class="logo-section">
            <div class="logo">🌋</div>
            <p class="system-subtitle">Silakan login untuk mengakses sistem</p>
        </div>

        <div class="error-message" id="errorMessage">
            <?php echo htmlspecialchars($errorMessage); ?>
        </div>

        <form class="login-form" id="loginForm" method="POST" action="login.php">
            <div class="form-group">
                <label class="form-label">Username</label>
                <div style="position: relative;">
                    <input type="text" class="form-input" name="username" id="username" placeholder="Masukkan username" required>
                    <span class="input-icon">👤</span>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Password</label>
                <div style="position: relative;">
                    <input type="password" class="form-input" name="password" id="password" placeholder="Masukkan password" required>
                    <span class="input-icon">🔒</span>
                    <span class="password-toggle" onclick="togglePassword()">👁️</span>
                </div>
            </div>

            <div class="forgot-password">
                <a href="#" onclick="showForgotPassword()">Lupa password?</a>
            </div>

            <button type="submit" name="login" class="login-btn" id="loginBtn">
                <span id="btnText">MASUK</span>
            </button>
        </form>
    </div>

    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const toggleIcon = document.querySelector('.password-toggle');
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.textContent = '🙈';
            } else {
                passwordInput.type = 'password';
                toggleIcon.textContent = '👁️';
            }
        }
        function showForgotPassword() { alert('Fitur lupa password akan segera tersedia.\n\nSilakan hubungi administrator sistem untuk reset password.'); }
        document.querySelectorAll('.form-input').forEach(input => {
            input.addEventListener('focus', function() { this.parentElement.style.transform = 'scale(1.02)'; this.parentElement.style.transition = 'transform 0.2s ease'; });
            input.addEventListener('blur', function() { this.parentElement.style.transform = 'scale(1)'; });
        });
        document.getElementById('loginForm').addEventListener('submit', function() {
            const btn = document.getElementById('loginBtn');
            btn.innerHTML = 'MEMPROSES...';
            btn.style.opacity = '0.8';
        });
    </script>
</body>
</html>
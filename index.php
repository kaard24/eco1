<?php
session_start();
// Jika sudah login, redirect ke menu
if(isset($_SESSION['id_login'])) {
    if($_SESSION['level'] == 'admin') {
        header("location: admin.php");
    } else {
        header("location: menu.php");
    }
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Fashion.hub</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
    /* ===== VARIABLES & RESET ===== */
    :root {
        --cream: #F8F5F0;
        --navy: #1E3A5F;
        --taupe: #8A7F70;
        --light-gray: #E8E5DF;
        --accent: #B8860B;
        --stone: #D1CBC1;
        --white: #FFFFFF;
        --shadow: rgba(30, 58, 95, 0.08);
        --success: #2E7D32;
    }
    
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }
    
    body {
        font-family: 'Inter', 'Segoe UI', sans-serif;
        background-color: var(--cream);
        color: var(--navy);
        line-height: 1.6;
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
        background-image: 
            radial-gradient(circle at 10% 20%, rgba(232, 229, 223, 0.1) 0%, transparent 20%),
            radial-gradient(circle at 90% 80%, rgba(184, 134, 11, 0.05) 0%, transparent 20%);
    }
    
    /* ===== LOGIN CONTAINER ===== */
    .login-container {
        display: flex;
        max-width: 1000px;
        width: 100%;
        background: var(--white);
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 20px 60px rgba(30, 58, 95, 0.15);
        animation: fadeInUp 0.8s ease-out;
    }
    
    /* ===== LEFT PANEL - BRANDING ===== */
    .login-branding {
        flex: 1;
        background: linear-gradient(135deg, var(--navy) 0%, #2C5282 100%);
        color: var(--white);
        padding: 60px 40px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        position: relative;
        overflow: hidden;
    }
    
    .login-branding::before {
        content: '';
        position: absolute;
        top: -50px;
        right: -50px;
        width: 200px;
        height: 200px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.05);
    }
    
    .login-branding::after {
        content: '';
        position: absolute;
        bottom: -80px;
        left: -80px;
        width: 300px;
        height: 300px;
        border-radius: 50%;
        background: rgba(184, 134, 11, 0.08);
    }
    
    .brand-logo {
        font-size: 2.8rem;
        font-weight: 700;
        margin-bottom: 20px;
        letter-spacing: -1px;
        position: relative;
        z-index: 2;
    }
    
    .brand-logo span {
        color: var(--accent);
    }
    
    .brand-tagline {
        font-size: 1.1rem;
        opacity: 0.9;
        margin-bottom: 30px;
        line-height: 1.8;
        max-width: 300px;
        position: relative;
        z-index: 2;
    }
    
    .fashion-icons {
        display: flex;
        gap: 15px;
        margin-top: 30px;
        position: relative;
        z-index: 2;
    }
    
    .fashion-icon {
        width: 40px;
        height: 40px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        transition: all 0.3s;
    }
    
    .fashion-icon:hover {
        background: rgba(255, 255, 255, 0.2);
        transform: translateY(-3px);
    }
    
    /* ===== RIGHT PANEL - LOGIN FORM ===== */
    .login-form-panel {
        flex: 1;
        padding: 60px 50px;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }
    
    .form-header {
        margin-bottom: 40px;
    }
    
    .form-title {
        font-size: 2rem;
        font-weight: 600;
        color: var(--navy);
        margin-bottom: 10px;
    }
    
    .form-subtitle {
        color: var(--taupe);
        font-size: 1rem;
        font-weight: 400;
    }
    
    /* ===== FORM STYLES ===== */
    .form-group {
        margin-bottom: 25px;
        position: relative;
    }
    
    .form-label {
        display: block;
        font-size: 0.9rem;
        font-weight: 500;
        color: var(--navy);
        margin-bottom: 8px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .form-input {
        width: 100%;
        padding: 14px 16px 14px 45px;
        border: 1px solid var(--light-gray);
        border-radius: 8px;
        font-size: 1rem;
        font-family: 'Inter', sans-serif;
        background: var(--cream);
        transition: all 0.3s;
        color: var(--navy);
    }
    
    .form-input:focus {
        outline: none;
        border-color: var(--accent);
        box-shadow: 0 0 0 3px rgba(184, 134, 11, 0.1);
        background: var(--white);
    }
    
    .input-icon {
        position: absolute;
        left: 16px;
        top: 40px;
        color: var(--taupe);
        font-size: 1.1rem;
    }
    
    /* ===== BUTTON ===== */
    .login-btn {
        width: 100%;
        padding: 16px;
        background: var(--navy);
        color: var(--white);
        border: none;
        border-radius: 8px;
        font-size: 1rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        margin-top: 10px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .login-btn:hover {
        background: #152A45;
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(30, 58, 95, 0.2);
    }
    
    .login-btn:active {
        transform: translateY(0);
    }
    
    /* ===== LINK ===== */
    .form-footer {
        margin-top: 30px;
        text-align: center;
        padding-top: 20px;
        border-top: 1px solid var(--light-gray);
    }
    
    .register-link {
        color: var(--accent);
        text-decoration: none;
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.3s;
    }
    
    .register-link:hover {
        color: var(--navy);
        gap: 12px;
    }
    
    /* ===== MESSAGES ===== */
    .message-container {
        margin-bottom: 25px;
    }
    
    .message {
        padding: 12px 16px;
        border-radius: 8px;
        font-size: 0.9rem;
        display: flex;
        align-items: center;
        gap: 10px;
        animation: slideIn 0.5s ease-out;
    }
    
    .message-error {
        background: #FEE2E2;
        color: #991B1B;
        border-left: 4px solid #DC2626;
    }
    
    .message-success {
        background: #D1FAE5;
        color: var(--success);
        border-left: 4px solid #10B981;
    }
    
    /* ===== ANIMATIONS ===== */
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    @keyframes slideIn {
        from {
            opacity: 0;
            transform: translateX(-20px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }
    
    /* ===== RESPONSIVE ===== */
    @media (max-width: 768px) {
        .login-container {
            flex-direction: column;
            max-width: 450px;
        }
        
        .login-branding {
            padding: 40px 30px;
        }
        
        .login-form-panel {
            padding: 40px 30px;
        }
        
        .brand-logo {
            font-size: 2.2rem;
        }
    }
    
    @media (max-width: 480px) {
        body {
            padding: 10px;
        }
        
        .login-branding,
        .login-form-panel {
            padding: 30px 20px;
        }
        
        .form-title {
            font-size: 1.6rem;
        }
    }
    </style>
</head>
<body>
    <div class="login-container">
        <!-- LEFT PANEL - BRANDING -->
        <div class="login-branding">
            <h1 class="brand-logo">FASHION<span>hub</span></h1>
            <p class="brand-tagline">
                Discover premium denim wear with timeless style. 
                Crafted for comfort, designed for fashion.
            </p>
            
            <div class="fashion-icons">
                <div class="fashion-icon">
                    <i class="fas fa-tshirt"></i>
                </div>
                <div class="fashion-icon">
                    <i class="fas fa-ring"></i>
                </div>
                <div class="fashion-icon">
                    <i class="fas fa-shoe-prints"></i>
                </div>
                <div class="fashion-icon">
                    <i class="fas fa-gem"></i>
                </div>
            </div>
        </div>
        
        <!-- RIGHT PANEL - LOGIN FORM -->
        <div class="login-form-panel">
            <div class="form-header">
                <h2 class="form-title">Welcome Back</h2>
                <p class="form-subtitle">Sign in to your account to continue</p>
            </div>
            
            <!-- Messages -->
            <div class="message-container">
                <?php
                if(isset($_GET['pesan'])) {
                    $pesan = $_GET['pesan'];
                    $class = "message-error";
                    $icon = "fas fa-exclamation-circle";
                    $text = "";
                    
                    if($pesan == "gagal"){
                        $text = "Username atau password salah. Silakan coba lagi.";
                    } else if($pesan == "logout"){
                        $class = "message-success";
                        $icon = "fas fa-check-circle";
                        $text = "Anda telah berhasil logout.";
                    } else if($pesan == "belum_login"){
                        $text = "Silakan login terlebih dahulu untuk mengakses halaman.";
                    }
                    
                    if($text) {
                        echo '<div class="message ' . $class . '">';
                        echo '<i class="' . $icon . '"></i>';
                        echo '<span>' . htmlspecialchars($text) . '</span>';
                        echo '</div>';
                    }
                }
                ?>
            </div>
            
            <!-- Login Form -->
            <form action="ceklogin.php" method="POST" id="loginForm">
                <div class="form-group">
                    <label for="username" class="form-label">Username</label>
                    <div class="input-wrapper">
                        <i class="fas fa-user input-icon"></i>
                        <input type="text" 
                               id="username" 
                               name="username" 
                               class="form-input" 
                               placeholder="Enter your username" 
                               required
                               autocomplete="username">
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="password" class="form-label">Password</label>
                    <div class="input-wrapper">
                        <i class="fas fa-lock input-icon"></i>
                        <input type="password" 
                               id="password" 
                               name="password" 
                               class="form-input" 
                               placeholder="Enter your password" 
                               required
                               autocomplete="current-password">
                    </div>
                </div>
                
                <button type="submit" class="login-btn">
                    <i class="fas fa-sign-in-alt"></i>
                    <span>Sign In</span>
                </button>
            </form>
            
            <div class="form-footer">
                <a href="register.php" class="register-link">
                    <span>Don't have an account? Register here</span>
                    <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
    
    <!-- Optional JavaScript Enhancement -->
    <script>
    document.getElementById('loginForm').addEventListener('submit', function(e) {
        const username = document.getElementById('username').value.trim();
        const password = document.getElementById('password').value.trim();
        
        if(!username || !password) {
            e.preventDefault();
            alert('Please fill in all fields');
            return false;
        }
        
        // Add loading state
        const btn = this.querySelector('.login-btn');
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i><span>Signing In...</span>';
        btn.disabled = true;
        
        return true;
    });
    
    // Add focus effects
    const inputs = document.querySelectorAll('.form-input');
    inputs.forEach(input => {
        input.addEventListener('focus', function() {
            this.parentElement.parentElement.classList.add('focused');
        });
        
        input.addEventListener('blur', function() {
            this.parentElement.parentElement.classList.remove('focused');
        });
    });
    </script>
</body>
</html>
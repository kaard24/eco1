<?php
session_start();
// Jika sudah login, redirect sesuai level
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
    <title>Register - Fashion Hub</title>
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
        --error: #DC2626;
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
        padding: 20px;
        background-image: 
            radial-gradient(circle at 90% 10%, rgba(232, 229, 223, 0.1) 0%, transparent 20%),
            radial-gradient(circle at 10% 90%, rgba(184, 134, 11, 0.05) 0%, transparent 20%);
    }
    
    /* ===== HEADER ===== */
    .page-header {
        text-align: center;
        margin-bottom: 40px;
        animation: fadeIn 0.8s ease-out;
    }
    
    .store-logo {
        font-size: 2.5rem;
        font-weight: 700;
        color: var(--navy);
        margin-bottom: 10px;
        letter-spacing: -1px;
    }
    
    .store-logo span {
        color: var(--accent);
    }
    
    .store-tagline {
        color: var(--taupe);
        font-size: 1rem;
        font-weight: 400;
        max-width: 500px;
        margin: 0 auto;
    }
    
    /* ===== MAIN CONTAINER ===== */
    .register-container {
        max-width: 800px;
        margin: 0 auto;
        background: var(--white);
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 20px 60px rgba(30, 58, 95, 0.15);
        animation: fadeInUp 0.8s ease-out;
    }
    
    .register-content {
        display: flex;
        min-height: 600px;
    }
    
    /* ===== LEFT SIDE - INFO ===== */
    .register-info {
        flex: 0 0 300px;
        background: linear-gradient(135deg, var(--navy) 0%, #2C5282 100%);
        color: var(--white);
        padding: 50px 30px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        position: relative;
        overflow: hidden;
    }
    
    .register-info::before {
        content: '';
        position: absolute;
        top: -100px;
        right: -100px;
        width: 300px;
        height: 300px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.05);
    }
    
    .info-title {
        font-size: 1.8rem;
        font-weight: 600;
        margin-bottom: 20px;
        position: relative;
        z-index: 2;
    }
    
    .benefits-list {
        list-style: none;
        margin-bottom: 30px;
        position: relative;
        z-index: 2;
    }
    
    .benefits-list li {
        margin-bottom: 15px;
        display: flex;
        align-items: flex-start;
        gap: 10px;
        font-size: 0.95rem;
        opacity: 0.9;
    }
    
    .benefits-list i {
        color: var(--accent);
        margin-top: 3px;
        flex-shrink: 0;
    }
    
    .member-count {
        background: rgba(255, 255, 255, 0.1);
        padding: 15px;
        border-radius: 10px;
        margin-top: 30px;
        position: relative;
        z-index: 2;
    }
    
    .member-count strong {
        font-size: 1.5rem;
        color: var(--accent);
        display: block;
        margin-bottom: 5px;
    }
    
    /* ===== RIGHT SIDE - FORM ===== */
    .register-form {
        flex: 1;
        padding: 50px 40px;
        overflow-y: auto;
        max-height: 600px;
    }
    
    .form-title {
        font-size: 1.8rem;
        font-weight: 600;
        color: var(--navy);
        margin-bottom: 10px;
    }
    
    .form-subtitle {
        color: var(--taupe);
        font-size: 0.95rem;
        margin-bottom: 30px;
    }
    
    /* ===== FORM STYLES ===== */
    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        margin-bottom: 20px;
    }
    
    .form-group {
        margin-bottom: 20px;
    }
    
    .form-label {
        display: block;
        font-size: 0.85rem;
        font-weight: 500;
        color: var(--navy);
        margin-bottom: 8px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .form-label.required::after {
        content: ' *';
        color: var(--error);
    }
    
    .form-input {
        width: 100%;
        padding: 12px 16px;
        border: 1px solid var(--light-gray);
        border-radius: 8px;
        font-size: 0.95rem;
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
    
    select.form-input {
        appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='%238A7F70' viewBox='0 0 16 16'%3E%3Cpath d='M7.247 11.14 2.451 5.658C1.885 5.013 2.345 4 3.204 4h9.592a1 1 0 0 1 .753 1.659l-4.796 5.48a1 1 0 0 1-1.506 0z'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 12px center;
        background-size: 16px;
        padding-right: 40px;
    }
    
    textarea.form-input {
        min-height: 80px;
        resize: vertical;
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
    
    .message-success {
        background: #D1FAE5;
        color: var(--success);
        border-left: 4px solid #10B981;
    }
    
    .message-error {
        background: #FEE2E2;
        color: var(--error);
        border-left: 4px solid #DC2626;
    }
    
    /* ===== BUTTON ===== */
    .register-btn {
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
        margin-top: 30px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .register-btn:hover {
        background: #152A45;
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(30, 58, 95, 0.2);
    }
    
    /* ===== FOOTER ===== */
    .form-footer {
        margin-top: 25px;
        text-align: center;
        padding-top: 20px;
        border-top: 1px solid var(--light-gray);
    }
    
    .login-link {
        color: var(--accent);
        text-decoration: none;
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.3s;
    }
    
    .login-link:hover {
        color: var(--navy);
        gap: 12px;
    }
    
    /* ===== ANIMATIONS ===== */
    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }
    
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
        .register-content {
            flex-direction: column;
        }
        
        .register-info {
            flex: none;
            padding: 40px 30px;
        }
        
        .register-form {
            padding: 40px 30px;
            max-height: none;
        }
        
        .form-row {
            grid-template-columns: 1fr;
            gap: 0;
        }
    }
    
    @media (max-width: 480px) {
        body {
            padding: 10px;
        }
        
        .store-logo {
            font-size: 2rem;
        }
        
        .register-form {
            padding: 30px 20px;
        }
        
        .register-info {
            padding: 30px 20px;
        }
    }
    
    /* ===== PASSWORD STRENGTH ===== */
    .password-strength {
        margin-top: 5px;
        font-size: 0.8rem;
        color: var(--taupe);
    }
    
    .password-strength.weak { color: #DC2626; }
    .password-strength.medium { color: #F59E0B; }
    .password-strength.strong { color: #10B981; }
    
    /* ===== FORM VALIDATION ===== */
    .form-input:invalid:not(:focus):not(:placeholder-shown) {
        border-color: var(--error);
    }
    
    .form-input:valid:not(:focus):not(:placeholder-shown) {
        border-color: var(--success);
    }
    </style>
</head>
<body>
    <!-- HEADER -->
    <div class="page-header">
        <h1 class="store-logo">FASHION<span>HUB</span></h1>
        <p class="store-tagline">Your premium destination for fashion and style</p>
    </div>
    
    <!-- MAIN CONTAINER -->
    <div class="register-container">
        <div class="register-content">
            <!-- LEFT SIDE - INFORMATION -->
            <div class="register-info">
                <h2 class="info-title">Join Our Fashion Community</h2>
                
                <ul class="benefits-list">
                    <li>
                        <i class="fas fa-check-circle"></i>
                        <span>Exclusive member discounts and early access to sales</span>
                    </li>
                    <li>
                        <i class="fas fa-check-circle"></i>
                        <span>Personalized style recommendations based on your preferences</span>
                    </li>
                    <li>
                        <i class="fas fa-check-circle"></i>
                        <span>Free shipping on orders over Rp 500.000</span>
                    </li>
                    <li>
                        <i class="fas fa-check-circle"></i>
                        <span>Priority customer support and easy returns</span>
                    </li>
                    <li>
                        <i class="fas fa-check-circle"></i>
                        <span>Track your order history and wishlist items</span>
                    </li>
                </ul>
                
                <div class="member-count">
                    <strong>2,500+</strong>
                    <span>Fashion enthusiasts already joined</span>
                </div>
            </div>
            
            <!-- RIGHT SIDE - REGISTRATION FORM -->
            <div class="register-form">
                <div class="form-header">
                    <h2 class="form-title">Create Your Account</h2>
                    <p class="form-subtitle">Fill in your details to join Fashion Hub</p>
                </div>
                
                <!-- Messages -->
                <div class="message-container">
                    <?php
                    if(isset($_GET['pesan'])) {
                        $pesan = $_GET['pesan'];
                        
                        if($pesan == "sukses") {
                            echo '<div class="message message-success">';
                            echo '<i class="fas fa-check-circle"></i>';
                            echo '<span>Registration successful! Please login with your credentials.</span>';
                            echo '</div>';
                        } else if($pesan == "gagal") {
                            echo '<div class="message message-error">';
                            echo '<i class="fas fa-exclamation-circle"></i>';
                            echo '<span>Registration failed! Username or email may already exist.</span>';
                            echo '</div>';
                        }
                    }
                    ?>
                </div>
                
                <!-- Registration Form -->
                <form action="cekregister.php" method="POST" id="registerForm">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="username" class="form-label required">Username</label>
                            <input type="text" 
                                   id="username" 
                                   name="username" 
                                   class="form-input" 
                                   placeholder="Enter your username" 
                                   required
                                   maxlength="50"
                                   autocomplete="username">
                        </div>
                        
                        <div class="form-group">
                            <label for="password" class="form-label required">Password</label>
                            <input type="password" 
                                   id="password" 
                                   name="password" 
                                   class="form-input" 
                                   placeholder="Minimum 6 characters" 
                                   required
                                   minlength="6"
                                   maxlength="50"
                                   autocomplete="new-password">
                            <div id="passwordStrength" class="password-strength"></div>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="email" class="form-label required">Email Address</label>
                            <input type="email" 
                                   id="email" 
                                   name="email" 
                                   class="form-input" 
                                   placeholder="your.email@example.com" 
                                   required
                                   maxlength="50"
                                   autocomplete="email">
                        </div>
                        
                        <div class="form-group">
                            <label for="jenis_kelamin" class="form-label required">Gender</label>
                            <select id="jenis_kelamin" 
                                    name="jenis_kelamin" 
                                    class="form-input" 
                                    required>
                                <option value="">Select Gender</option>
                                <option value="L">Male</option>
                                <option value="P">Female</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="hobi" class="form-label required">Hobbies</label>
                            <input type="text" 
                                   id="hobi" 
                                   name="hobi" 
                                   class="form-input" 
                                   placeholder="e.g., Reading, Sports, Fashion" 
                                   required
                                   maxlength="100">
                        </div>
                        
                        <div class="form-group">
                            <label for="no_hp" class="form-label required">Phone Number</label>
                            <input type="text" 
                                   id="no_hp" 
                                   name="no_hp" 
                                   class="form-input" 
                                   placeholder="0812-3456-7890" 
                                   required
                                   maxlength="15"
                                   pattern="[0-9+\-\s]+">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="pekerjaan" class="form-label required">Occupation</label>
                        <input type="text" 
                               id="pekerjaan" 
                               name="pekerjaan" 
                               class="form-input" 
                               placeholder="e.g., Student, Designer, Engineer" 
                               required
                               maxlength="50">
                    </div>
                    
                    <div class="form-group">
                        <label for="alamat" class="form-label required">Address</label>
                        <textarea id="alamat" 
                                  name="alamat" 
                                  class="form-input" 
                                  placeholder="Enter your complete address" 
                                  required
                                  maxlength="100"
                                  rows="3"></textarea>
                    </div>
                    
                    <button type="submit" class="register-btn">
                        <i class="fas fa-user-plus"></i>
                        <span>Create Account</span>
                    </button>
                </form>
                
                <div class="form-footer">
                    <a href="index.php" class="login-link">
                        <i class="fas fa-arrow-left"></i>
                        <span>Already have an account? Sign in here</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <!-- JavaScript Enhancement -->
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('registerForm');
        const passwordInput = document.getElementById('password');
        const passwordStrength = document.getElementById('passwordStrength');
        
        // Password strength indicator
        passwordInput.addEventListener('input', function() {
            const password = this.value;
            let strength = '';
            let strengthText = '';
            
            if (password.length === 0) {
                strengthText = '';
            } else if (password.length < 6) {
                strength = 'weak';
                strengthText = 'Weak - at least 6 characters required';
            } else if (password.length < 10) {
                strength = 'medium';
                strengthText = 'Medium';
            } else {
                strength = 'strong';
                strengthText = 'Strong';
            }
            
            passwordStrength.textContent = strengthText;
            passwordStrength.className = 'password-strength ' + strength;
        });
        
        // Form submission handling
        form.addEventListener('submit', function(e) {
            let isValid = true;
            const requiredFields = form.querySelectorAll('[required]');
            
            // Simple validation
            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    isValid = false;
                    field.style.borderColor = 'var(--error)';
                } else {
                    field.style.borderColor = '';
                }
            });
            
            // Email validation
            const emailField = document.getElementById('email');
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (emailField.value && !emailRegex.test(emailField.value)) {
                isValid = false;
                emailField.style.borderColor = 'var(--error)';
                alert('Please enter a valid email address');
            }
            
            if (!isValid) {
                e.preventDefault();
                alert('Please fill in all required fields correctly.');
                return false;
            }
            
            // Add loading state
            const btn = this.querySelector('.register-btn');
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i><span>Creating Account...</span>';
            btn.disabled = true;
            
            return true;
        });
        
        // Real-time validation feedback
        const inputs = form.querySelectorAll('.form-input');
        inputs.forEach(input => {
            input.addEventListener('input', function() {
                if (this.value.trim()) {
                    this.style.borderColor = '';
                }
            });
        });
    });
    </script>
</body>
</html>
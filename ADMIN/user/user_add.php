<?php
// admin/user_add.php
include 'koneksi.php';

// Cek login melalui parameter URL
if(!isset($_GET['user']) || !isset($_GET['level'])) {
    header("location: ../index.php?pesan=belum_login");
    exit();
}

$username = $_GET['user'];
$level = $_GET['level'];

// Ambil data user
$user_query = mysqli_query($koneksi, "SELECT * FROM login08 WHERE username='$username'");
$user_data = mysqli_fetch_assoc($user_query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah User - FASHION HUB Admin</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* ===== VARIABLES & RESET ===== */
        :root {
            --primary: #1E3A5F;
            --primary-light: #2b4a7a;
            --primary-dark: #0f2640;
            --secondary: #F8F5F0;
            --accent: #B8860B;
            --accent-light: #d4a83c;
            --text: #333333;
            --text-light: #666666;
            --text-lighter: #999999;
            --success: #10B981;
            --warning: #F59E0B;
            --danger: #EF4444;
            --info: #3B82F6;
            --border: #E5E7EB;
            --sidebar-bg: #0f2640;
            --sidebar-hover: #1a3a5f;
            --shadow: 0 8px 30px rgba(0, 0, 0, 0.08);
            --shadow-light: 0 4px 12px rgba(0, 0, 0, 0.05);
            --radius: 12px;
            --radius-sm: 8px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--secondary);
            color: var(--text);
            line-height: 1.6;
            min-height: 100vh;
            display: flex;
            overflow-x: hidden;
        }

        a {
            text-decoration: none;
            color: inherit;
            transition: all 0.3s ease;
        }

        /* ===== SIDEBAR ===== */
        .sidebar {
            width: 280px;
            background: linear-gradient(180deg, var(--sidebar-bg) 0%, var(--primary) 100%);
            color: white;
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            z-index: 1000;
            box-shadow: 4px 0 20px rgba(0, 0, 0, 0.15);
            transition: transform 0.3s ease;
        }

        .sidebar-header {
            padding: 30px 25px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            text-align: center;
        }

        .brand-logo {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
            margin-bottom: 10px;
        }

        .logo-icon {
            font-size: 36px;
            color: var(--accent);
        }

        .brand-text h1 {
            font-size: 24px;
            font-weight: 700;
            letter-spacing: 0.5px;
            color: white;
        }

        .brand-text p {
            font-size: 13px;
            color: rgba(255, 255, 255, 0.7);
            font-weight: 300;
        }

        .user-profile {
            padding: 25px;
            display: flex;
            align-items: center;
            gap: 15px;
            background: rgba(255, 255, 255, 0.05);
            margin: 20px;
            border-radius: var(--radius-sm);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .profile-avatar {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, var(--accent) 0%, var(--accent-light) 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 20px;
            color: white;
            box-shadow: 0 4px 10px rgba(184, 134, 11, 0.3);
        }

        .profile-info {
            flex: 1;
        }

        .profile-name {
            font-weight: 600;
            font-size: 16px;
            color: white;
            margin-bottom: 4px;
        }

        .profile-role {
            font-size: 13px;
            color: var(--accent);
            background: rgba(184, 134, 11, 0.1);
            padding: 4px 10px;
            border-radius: 12px;
            display: inline-block;
            font-weight: 500;
        }

        .nav-menu {
            list-style: none;
            padding: 0 20px;
            margin-top: 20px;
        }

        .nav-item {
            margin-bottom: 8px;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 15px;
            color: rgba(255, 255, 255, 0.8);
            padding: 15px 20px;
            border-radius: var(--radius-sm);
            transition: all 0.3s ease;
            border-left: 4px solid transparent;
        }

        .nav-link:hover {
            background: var(--sidebar-hover);
            color: white;
            border-left: 4px solid var(--accent);
        }

        .nav-link.active {
            background: linear-gradient(90deg, rgba(184, 134, 11, 0.2) 0%, rgba(184, 134, 11, 0.1) 100%);
            color: white;
            border-left: 4px solid var(--accent);
            font-weight: 600;
        }

        .nav-link i {
            font-size: 18px;
            width: 24px;
            text-align: center;
            color: var(--accent);
        }

        .nav-link.active i {
            color: white;
        }

        .logout-section {
            padding: 30px 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            margin-top: auto;
            position: absolute;
            bottom: 0;
            width: 100%;
        }

        .logout-btn {
            width: 100%;
            padding: 14px;
            background: rgba(239, 68, 68, 0.2);
            color: white;
            border: 2px solid rgba(239, 68, 68, 0.3);
            border-radius: var(--radius-sm);
            font-family: 'Inter', sans-serif;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .logout-btn:hover {
            background: rgba(239, 68, 68, 0.3);
            border-color: rgba(239, 68, 68, 0.5);
            transform: translateY(-2px);
        }

        /* ===== MAIN CONTENT ===== */
        .main-content {
            flex: 1;
            margin-left: 280px;
            padding: 30px;
            min-height: 100vh;
        }

        /* ===== TOP BAR ===== */
        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding: 20px 0;
            border-bottom: 1px solid var(--border);
        }

        .page-title {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .page-title i {
            color: var(--accent);
            font-size: 28px;
            background: rgba(184, 134, 11, 0.1);
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .title-text h2 {
            font-size: 28px;
            font-weight: 700;
            color: var(--primary);
        }

        .title-text p {
            color: var(--text-light);
            font-size: 15px;
            margin-top: 5px;
        }

        .quick-actions {
            display: flex;
            gap: 15px;
        }

        .action-btn {
            padding: 12px 24px;
            background: white;
            color: var(--primary);
            border: 2px solid var(--border);
            border-radius: var(--radius-sm);
            font-family: 'Inter', sans-serif;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .action-btn:hover {
            background: var(--accent);
            color: white;
            border-color: var(--accent);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(184, 134, 11, 0.2);
        }

        /* ===== FORM SECTION ===== */
        .form-section {
            background: white;
            border-radius: var(--radius);
            box-shadow: var(--shadow-light);
            overflow: hidden;
            margin-bottom: 40px;
        }

        .form-header {
            padding: 25px;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            color: white;
            text-align: center;
        }

        .form-header h3 {
            font-size: 22px;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .form-header p {
            font-size: 15px;
            opacity: 0.9;
        }

        .form-body {
            padding: 30px;
        }

        /* Form Grid */
        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
            margin-bottom: 30px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: var(--primary);
            font-size: 14px;
        }

        .form-label.required::after {
            content: " *";
            color: var(--danger);
        }

        .form-control {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid var(--border);
            border-radius: var(--radius-sm);
            font-family: 'Inter', sans-serif;
            font-size: 14px;
            transition: all 0.3s ease;
            background: white;
        }

        .form-control:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(184, 134, 11, 0.1);
            outline: none;
        }

        .form-control:hover {
            border-color: var(--text-lighter);
        }

        select.form-control {
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='%231E3A5F' viewBox='0 0 16 16'%3E%3Cpath d='M7.247 11.14 2.451 5.658C1.885 5.013 2.345 4 3.204 4h9.592a1 1 0 0 1 .753 1.659l-4.796 5.48a1 1 0 0 1-1.506 0z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 16px center;
            background-size: 16px;
            padding-right: 40px;
        }

        textarea.form-control {
            min-height: 100px;
            resize: vertical;
            line-height: 1.5;
        }

        /* Password Strength Indicator */
        .password-strength {
            margin-top: 8px;
            height: 6px;
            border-radius: 3px;
            background: var(--border);
            overflow: hidden;
            position: relative;
        }

        .strength-bar {
            height: 100%;
            width: 0;
            border-radius: 3px;
            transition: all 0.3s ease;
        }

        .strength-text {
            font-size: 12px;
            margin-top: 5px;
            font-weight: 500;
        }

        .weak .strength-bar { background: var(--danger); width: 33%; }
        .medium .strength-bar { background: var(--warning); width: 66%; }
        .strong .strength-bar { background: var(--success); width: 100%; }

        .weak .strength-text { color: var(--danger); }
        .medium .strength-text { color: var(--warning); }
        .strong .strength-text { color: var(--success); }

        /* Validation Messages */
        .validation-message {
            font-size: 12px;
            margin-top: 5px;
            padding: 4px 8px;
            border-radius: 4px;
            display: none;
        }

        .validation-error {
            background: rgba(239, 68, 68, 0.1);
            color: var(--danger);
            border-left: 3px solid var(--danger);
            display: block;
        }

        .validation-success {
            background: rgba(16, 185, 129, 0.1);
            color: var(--success);
            border-left: 3px solid var(--success);
            display: block;
        }

        /* Form Actions */
        .form-actions {
            display: flex;
            gap: 15px;
            justify-content: flex-end;
            padding: 20px 0;
            border-top: 1px solid var(--border);
            margin-top: 20px;
        }

        .btn {
            padding: 14px 28px;
            border-radius: var(--radius-sm);
            font-family: 'Inter', sans-serif;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            border: none;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            color: white;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, var(--primary-light) 0%, var(--primary) 100%);
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(30, 58, 95, 0.2);
        }

        .btn-secondary {
            background: white;
            color: var(--primary);
            border: 2px solid var(--border);
        }

        .btn-secondary:hover {
            background: var(--secondary);
            border-color: var(--primary-light);
            transform: translateY(-2px);
        }

        .btn-back {
            background: transparent;
            color: var(--primary);
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 0;
            margin-top: 20px;
        }

        .btn-back:hover {
            color: var(--accent);
        }

        /* Form Tips */
        .form-tips {
            background: rgba(184, 134, 11, 0.05);
            border: 1px solid rgba(184, 134, 11, 0.2);
            border-radius: var(--radius-sm);
            padding: 20px;
            margin-top: 30px;
        }

        .form-tips h4 {
            color: var(--accent);
            font-size: 16px;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .form-tips ul {
            list-style: none;
            padding-left: 5px;
        }

        .form-tips li {
            margin-bottom: 8px;
            font-size: 13px;
            color: var(--text-light);
            display: flex;
            align-items: flex-start;
            gap: 10px;
        }

        .form-tips li i {
            color: var(--accent);
            font-size: 12px;
            margin-top: 2px;
        }

        /* ===== FOOTER ===== */
        .admin-footer {
            text-align: center;
            padding: 25px 0;
            color: var(--text-light);
            font-size: 14px;
            border-top: 1px solid var(--border);
            margin-top: 40px;
        }

        .footer-logo {
            font-weight: 700;
            color: var(--primary);
            font-size: 18px;
            margin-bottom: 10px;
        }

        .footer-logo span {
            color: var(--accent);
        }

        /* ===== MOBILE MENU BUTTON ===== */
        .mobile-menu-btn {
            display: none;
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 1002;
            background: var(--primary);
            color: white;
            border: none;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            font-size: 20px;
            cursor: pointer;
            box-shadow: var(--shadow);
            transition: all 0.3s ease;
        }

        .mobile-menu-btn:hover {
            background: var(--primary-light);
            transform: scale(1.1);
        }

        /* ===== OVERLAY FOR MOBILE ===== */
        .sidebar-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1000;
        }

        .sidebar-overlay.active {
            display: block;
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 1200px) {
            .sidebar {
                transform: translateX(-100%);
                z-index: 1001;
            }
            
            .main-content {
                margin-left: 0;
            }
            
            .sidebar.active {
                transform: translateX(0);
            }
            
            .mobile-menu-btn {
                display: block;
            }
        }

        @media (max-width: 992px) {
            .main-content {
                padding: 20px;
            }
            
            .top-bar {
                flex-direction: column;
                gap: 20px;
                align-items: flex-start;
            }
            
            .quick-actions {
                width: 100%;
                justify-content: flex-start;
                flex-wrap: wrap;
            }
            
            .form-body {
                padding: 20px;
            }
        }

        @media (max-width: 768px) {
            .form-grid {
                grid-template-columns: 1fr;
            }
            
            .form-actions {
                flex-direction: column;
            }
            
            .btn {
                width: 100%;
                justify-content: center;
            }
        }

        @media (max-width: 576px) {
            .form-header {
                padding: 20px 15px;
            }
            
            .form-header h3 {
                font-size: 18px;
            }
            
            .page-title i {
                width: 50px;
                height: 50px;
                font-size: 24px;
            }
            
            .title-text h2 {
                font-size: 22px;
            }
        }

        /* ===== FORM ANIMATIONS ===== */
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            10%, 30%, 50%, 70%, 90% { transform: translateX(-5px); }
            20%, 40%, 60%, 80% { transform: translateX(5px); }
        }

        .shake {
            animation: shake 0.5s ease-in-out;
            border-color: var(--danger) !important;
        }

        /* Password Toggle */
        .password-toggle {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: var(--text-lighter);
            cursor: pointer;
            font-size: 16px;
        }

        .password-wrapper {
            position: relative;
        }

        .password-wrapper .form-control {
            padding-right: 45px;
        }
    </style>
</head>
<body>
    <!-- MOBILE MENU BUTTON -->
    <button class="mobile-menu-btn" id="mobileMenuBtn">
        <i class="fas fa-bars"></i>
    </button>

    <!-- SIDEBAR OVERLAY -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <!-- SIDEBAR -->
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <div class="brand-logo">
                <div class="logo-icon">
                    <i class="fas fa-crown"></i>
                </div>
                <div class="brand-text">
                    <h1>FASHION HUB</h1>
                    <p>Admin Dashboard</p>
                </div>
            </div>
        </div>
        
        <div class="user-profile">
            <div class="profile-avatar">
                <?php echo strtoupper(substr($user_data['username'], 0, 1)); ?>
            </div>
            <div class="profile-info">
                <div class="profile-name"><?php echo htmlspecialchars($user_data['username']); ?></div>
                <div class="profile-role">
                    <i class="fas fa-user-shield"></i>
                    <?php echo ucfirst($user_data['level']); ?>
                </div>
            </div>
        </div>
        
        <ul class="nav-menu">
            <li class="nav-item">
                <a href="../index.php?user=<?php echo $username; ?>&level=<?php echo $level; ?>" class="nav-link">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="data_user.php?user=<?php echo $username; ?>&level=<?php echo $level; ?>" class="nav-link">
                    <i class="fas fa-users"></i>
                    <span>Data Pengguna</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="user_add.php?user=<?php echo $username; ?>&level=<?php echo $level; ?>" class="nav-link active">
                    <i class="fas fa-user-plus"></i>
                    <span>Tambah User</span>
                </a>
            </li>

            <li class="nav-item">
                <a href="../riwayat.php?user=<?php echo $username; ?>&level=<?php echo $level; ?>" class="nav-link">
                    <i class="fas fa-history"></i>
                    <span>Riwayat Transaksi</span>
                </a>
            </li>
   
        </ul>
        
        <div class="logout-section">
            <a href="../../index.php">
                <button class="logout-btn">
                    <i class="fas fa-sign-out-alt"></i>
                    Logout
                </button>
            </a>
        </div>
    </div>

    <!-- MAIN CONTENT -->
    <div class="main-content">
        <!-- TOP BAR -->
        <div class="top-bar">
            <div class="page-title">
                <i class="fas fa-user-plus"></i>
                <div class="title-text">
                    <h2>Tambah User Baru</h2>
                    <p>Buat akun pengguna atau administrator baru untuk Fashion Hub</p>
                </div>
            </div>
            
            <div class="quick-actions">
                <a href="data_user.php?user=<?php echo $username; ?>&level=<?php echo $level; ?>" class="action-btn">
                    <i class="fas fa-arrow-left"></i>
                    Kembali ke Data User
                </a>
            </div>
        </div>

        <!-- FORM SECTION -->
        <div class="form-section">
            <div class="form-header">
                <h3><i class="fas fa-user-circle"></i> Form Registrasi User Baru</h3>
                <p>Isi semua kolom yang diperlukan dengan informasi yang valid</p>
            </div>

            <div class="form-body">
                <form name="form1" method="post" action="user_aksi.php?user=<?php echo $username; ?>&level=<?php echo $level; ?>" 
                      id="userForm" novalidate>
                    
                    <div class="form-grid">
                        <!-- Username Field -->
                        <div class="form-group">
                            <label class="form-label required">Username</label>
                            <input type="text" name="username" class="form-control" 
                                   placeholder="contoh: johndoe" 
                                   required 
                                   maxlength="50"
                                   onblur="validateUsername(this)">
                            <div id="username-message" class="validation-message"></div>
                        </div>

                        <!-- Password Field -->
                        <div class="form-group">
                            <label class="form-label required">Password</label>
                            <div class="password-wrapper">
                                <input type="password" name="password" id="password" class="form-control" 
                                       placeholder="Minimal 6 karakter" 
                                       required 
                                       minlength="6" 
                                       maxlength="50"
                                       onkeyup="validatePassword(this)">
                                <button type="button" class="password-toggle" onclick="togglePassword()">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                            <div class="password-strength">
                                <div class="strength-bar"></div>
                            </div>
                            <div id="password-message" class="strength-text"></div>
                        </div>

                        <!-- Email Field -->
                        <div class="form-group">
                            <label class="form-label required">Email</label>
                            <input type="email" name="email" class="form-control" 
                                   placeholder="contoh: user@example.com" 
                                   required 
                                   maxlength="50"
                                   onblur="validateEmail(this)">
                            <div id="email-message" class="validation-message"></div>
                        </div>

                        <!-- Gender Field -->
                        <div class="form-group">
                            <label class="form-label required">Jenis Kelamin</label>
                            <select name="jenis_kelamin" class="form-control" required>
                                <option value="">Pilih Jenis Kelamin</option>
                                <option value="L">Laki-laki</option>
                                <option value="P">Perempuan</option>
                            </select>
                            <div id="gender-message" class="validation-message"></div>
                        </div>

                        <!-- Phone Field -->
                        <div class="form-group">
                            <label class="form-label required">Nomor Telepon</label>
                            <input type="text" name="no_hp" class="form-control" 
                                   placeholder="Contoh: 081234567890" 
                                   required 
                                   maxlength="15"
                                   onblur="validatePhone(this)">
                            <div id="phone-message" class="validation-message"></div>
                        </div>

                        <!-- Occupation Field -->
                        <div class="form-group">
                            <label class="form-label required">Pekerjaan</label>
                            <input type="text" name="pekerjaan" class="form-control" 
                                   placeholder="Contoh: Mahasiswa, Karyawan, dll" 
                                   required 
                                   maxlength="50">
                            <div id="occupation-message" class="validation-message"></div>
                        </div>

                        <!-- Hobby Field -->
                        <div class="form-group">
                            <label class="form-label required">Hobi</label>
                            <input type="text" name="hobi" class="form-control" 
                                   placeholder="Contoh: Membaca, Olahraga, Musik" 
                                   required 
                                   maxlength="100">
                            <div id="hobby-message" class="validation-message"></div>
                        </div>

                        <!-- Address Field -->
                        <div class="form-group">
                            <label class="form-label required">Alamat Lengkap</label>
                            <textarea name="alamat" class="form-control" 
                                      placeholder="Masukkan alamat lengkap pengguna" 
                                      required 
                                      maxlength="100" 
                                      rows="3"></textarea>
                            <div id="address-message" class="validation-message"></div>
                        </div>

                        <!-- Level Field -->
                        <div class="form-group">
                            <label class="form-label required">Level Akses</label>
                            <select name="level" class="form-control" required>
                                <option value="">Pilih Level Akses</option>
                                <option value="user">User (Pelanggan)</option>
                                <option value="admin">Admin (Administrator)</option>
                            </select>
                            <div id="level-message" class="validation-message"></div>
                        </div>
                    </div>

                    <!-- Form Tips -->
                    <div class="form-tips">
                        <h4><i class="fas fa-lightbulb"></i> Tips Pengisian Form</h4>
                        <ul>
                            <li><i class="fas fa-check-circle"></i> Gunakan username yang mudah diingat dan unik</li>
                            <li><i class="fas fa-check-circle"></i> Password minimal 6 karakter dengan kombinasi huruf dan angka</li>
                            <li><i class="fas fa-check-circle"></i> Pastikan email yang dimasukkan valid dan aktif</li>
                            <li><i class="fas fa-check-circle"></i> Pilih level "Admin" hanya untuk pengguna dengan akses penuh</li>
                        </ul>
                    </div>

                    <!-- Form Actions -->
                    <div class="form-actions">
                        <button type="reset" class="btn btn-secondary">
                            <i class="fas fa-redo"></i>
                            Reset Form
                        </button>
                        <button type="submit" name="button" class="btn btn-primary">
                            <i class="fas fa-save"></i>
                            Simpan User Baru
                        </button>
                    </div>
                </form>

                <a href="data_user.php?user=<?php echo $username; ?>&level=<?php echo $level; ?>" class="btn-back">
                    <i class="fas fa-arrow-left"></i>
                    Kembali ke Daftar User
                </a>
            </div>
        </div>

        <!-- FOOTER -->
        <footer class="admin-footer">
            <div class="footer-logo">FASHION<span>HUB</span></div>
            <p>&copy; <?php echo date('Y'); ?> Fashion Hub User Management System</p>
        </footer>
    </div>

    <script>
        // Mobile menu functionality
        const mobileMenuBtn = document.getElementById('mobileMenuBtn');
        const sidebar = document.getElementById('sidebar');
        const sidebarOverlay = document.getElementById('sidebarOverlay');
        
        mobileMenuBtn.addEventListener('click', () => {
            sidebar.classList.toggle('active');
            sidebarOverlay.classList.toggle('active');
        });
        
        sidebarOverlay.addEventListener('click', () => {
            sidebar.classList.remove('active');
            sidebarOverlay.classList.remove('active');
        });
        
        // Close sidebar when clicking outside on mobile
        document.addEventListener('click', (e) => {
            if (window.innerWidth <= 1200 && 
                !sidebar.contains(e.target) && 
                e.target !== mobileMenuBtn) {
                sidebar.classList.remove('active');
                sidebarOverlay.classList.remove('active');
            }
        });
        
        // Auto-hide mobile menu button on large screens
        function checkScreenSize() {
            if (window.innerWidth > 1200) {
                sidebar.classList.add('active');
                mobileMenuBtn.style.display = 'none';
                sidebarOverlay.style.display = 'none';
            } else {
                sidebar.classList.remove('active');
                mobileMenuBtn.style.display = 'block';
            }
        }
        
        // Initial check and event listener
        checkScreenSize();
        window.addEventListener('resize', checkScreenSize);

        // Form Validation Functions
        function validateUsername(input) {
            const value = input.value.trim();
            const message = document.getElementById('username-message');
            
            if (value.length < 3) {
                showError(input, message, 'Username harus minimal 3 karakter');
                return false;
            }
            
            if (value.length > 50) {
                showError(input, message, 'Username maksimal 50 karakter');
                return false;
            }
            
            // Check for existing username (simulated)
            if (value.length >= 3) {
                showSuccess(input, message, 'Username tersedia');
                return true;
            }
        }

        function validatePassword(input) {
            const value = input.value;
            const strengthBar = document.querySelector('.strength-bar');
            const strengthContainer = document.querySelector('.password-strength');
            const strengthText = document.getElementById('password-message');
            
            if (value.length === 0) {
                strengthContainer.className = 'password-strength';
                strengthText.textContent = '';
                return;
            }
            
            let strength = 0;
            if (value.length >= 6) strength++;
            if (value.length >= 8) strength++;
            if (/[A-Z]/.test(value)) strength++;
            if (/[0-9]/.test(value)) strength++;
            if (/[^A-Za-z0-9]/.test(value)) strength++;
            
            if (strength <= 2) {
                strengthContainer.className = 'password-strength weak';
                strengthText.textContent = 'Kekuatan password: Lemah';
                strengthText.style.color = 'var(--danger)';
            } else if (strength <= 4) {
                strengthContainer.className = 'password-strength medium';
                strengthText.textContent = 'Kekuatan password: Sedang';
                strengthText.style.color = 'var(--warning)';
            } else {
                strengthContainer.className = 'password-strength strong';
                strengthText.textContent = 'Kekuatan password: Kuat';
                strengthText.style.color = 'var(--success)';
            }
        }

        function validateEmail(input) {
            const value = input.value.trim();
            const message = document.getElementById('email-message');
            const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            
            if (!emailPattern.test(value)) {
                showError(input, message, 'Format email tidak valid');
                return false;
            }
            
            showSuccess(input, message, 'Format email valid');
            return true;
        }

        function validatePhone(input) {
            const value = input.value.trim();
            const message = document.getElementById('phone-message');
            const phonePattern = /^[0-9]{10,15}$/;
            
            if (!phonePattern.test(value)) {
                showError(input, message, 'Nomor telepon harus 10-15 digit angka');
                return false;
            }
            
            showSuccess(input, message, 'Format nomor telepon valid');
            return true;
        }

        function showError(input, messageElement, text) {
            input.classList.add('shake');
            messageElement.textContent = text;
            messageElement.className = 'validation-message validation-error';
            
            setTimeout(() => {
                input.classList.remove('shake');
            }, 500);
        }

        function showSuccess(input, messageElement, text) {
            messageElement.textContent = text;
            messageElement.className = 'validation-message validation-success';
        }

        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const toggleIcon = document.querySelector('.password-toggle i');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.className = 'fas fa-eye-slash';
            } else {
                passwordInput.type = 'password';
                toggleIcon.className = 'fas fa-eye';
            }
        }

        // Form submission validation
        document.getElementById('userForm').addEventListener('submit', function(e) {
            const requiredFields = this.querySelectorAll('[required]');
            let isValid = true;
            
            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    isValid = false;
                    field.classList.add('shake');
                    
                    setTimeout(() => {
                        field.classList.remove('shake');
                    }, 500);
                }
            });
            
            if (!isValid) {
                e.preventDefault();
                alert('Harap isi semua kolom yang diperlukan!');
                return false;
            }
            
            // Additional validation
            const password = document.getElementById('password').value;
            if (password.length < 6) {
                e.preventDefault();
                alert('Password harus minimal 6 karakter!');
                return false;
            }
            
            return true;
        });

        // Real-time validation on input
        document.querySelectorAll('input, select, textarea').forEach(input => {
            input.addEventListener('blur', function() {
                if (this.hasAttribute('required') && !this.value.trim()) {
                    this.classList.add('shake');
                    
                    setTimeout(() => {
                        this.classList.remove('shake');
                    }, 500);
                }
            });
        });
    </script>
</body>
</html>
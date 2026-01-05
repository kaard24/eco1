<?php
// admin/user/data_user.php
include '../koneksi.php';

// Cek login melalui parameter URL
if(!isset($_GET['user']) || !isset($_GET['level'])) {
    header("location: ../../index.php?pesan=belum_login");
    exit();
}

$username = $_GET['user'];
$level = $_GET['level'];

// Ambil data user dengan error handling
$user_query = mysqli_query($koneksi, "SELECT * FROM login08 WHERE username='$username'");

// Cek apakah query berhasil dan data ditemukan
if(!$user_query) {
    die("Query Error: " . mysqli_error($koneksi));
}

$user_data = mysqli_fetch_assoc($user_query);

// Cek apakah user ditemukan
if(!$user_data) {
    echo "<script>
        alert('User tidak ditemukan! Silakan login kembali.');
        window.location.href='../../index.php';
    </script>";
    exit();
}

// Hitung statistik
$total_users = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM login08"))['total'];
$total_admin = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM login08 WHERE level='admin'"))['total'];
$total_regular = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM login08 WHERE level='user'"))['total'];
$male_users = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM login08 WHERE jenis_kelamin='L'"))['total'];
$female_users = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM login08 WHERE jenis_kelamin='P'"))['total'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data User - FASHION HUB Admin</title>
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

        /* ===== STATS GRID ===== */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }

        .stat-card {
            background: white;
            padding: 25px;
            border-radius: var(--radius);
            box-shadow: var(--shadow-light);
            display: flex;
            align-items: center;
            gap: 20px;
            transition: all 0.3s ease;
            border-top: 4px solid var(--accent);
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow);
        }

        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
        }

        .stat-1 { background: linear-gradient(135deg, #D1FAE5 0%, #A7F3D0 100%); color: #065F46; }
        .stat-2 { background: linear-gradient(135deg, #DBEAFE 0%, #93C5FD 100%); color: #1E40AF; }
        .stat-3 { background: linear-gradient(135deg, #FEF3C7 0%, #FDE68A 100%); color: #92400E; }
        .stat-4 { background: linear-gradient(135deg, #FCE7F3 0%, #FBCFE8 100%); color: #9D174D; }
        .stat-5 { background: linear-gradient(135deg, #E0E7FF 0%, #C7D2FE 100%); color: #3730A3; }

        .stat-content {
            flex: 1;
        }

        .stat-value {
            font-size: 32px;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 5px;
        }

        .stat-label {
            font-size: 15px;
            color: var(--text-light);
            font-weight: 500;
        }

        /* ===== USERS SECTION ===== */
        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .section-title {
            font-size: 22px;
            color: var(--primary);
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .section-title i {
            color: var(--accent);
        }

        .view-all {
            display: flex;
            align-items: center;
            gap: 8px;
            color: var(--accent);
            font-weight: 600;
            font-size: 14px;
        }

        .view-all:hover {
            color: var(--primary);
        }

        .users-section {
            background: white;
            border-radius: var(--radius);
            box-shadow: var(--shadow-light);
            overflow: hidden;
            margin-bottom: 40px;
        }

        .users-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
        }

        .users-table thead {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            color: white;
        }

        .users-table th {
            padding: 18px 15px;
            text-align: left;
            font-weight: 600;
            font-size: 14px;
            border-bottom: none;
        }

        .users-table th:first-child {
            border-top-left-radius: var(--radius);
        }

        .users-table th:last-child {
            border-top-right-radius: var(--radius);
        }

        .users-table tbody tr {
            background: white;
            transition: all 0.3s ease;
            border-bottom: 1px solid var(--border);
        }

        .users-table tbody tr:hover {
            background: #f9fafb;
        }

        .users-table tbody tr:last-child {
            border-bottom: none;
        }

        .users-table td {
            padding: 18px 15px;
            vertical-align: middle;
        }

        /* User ID Badge */
        .user-id {
            background: var(--info);
            color: white;
            padding: 6px 12px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 12px;
            font-family: 'Courier New', monospace;
            display: inline-block;
        }

        /* User Info */
        .user-info {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .user-avatar-small {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--accent) 0%, var(--accent-light) 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            font-size: 16px;
        }

        .user-details {
            display: flex;
            flex-direction: column;
        }

        .user-name {
            font-weight: 600;
            color: var(--primary);
            margin-bottom: 3px;
        }

        .user-email {
            font-size: 13px;
            color: var(--text-lighter);
        }

        /* Badge Styles */
        .badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-align: center;
            min-width: 70px;
        }

        .badge-admin {
            background: rgba(184, 134, 11, 0.1);
            color: var(--accent);
            border: 1px solid rgba(184, 134, 11, 0.2);
        }

        .badge-user {
            background: rgba(59, 130, 246, 0.1);
            color: var(--info);
            border: 1px solid rgba(59, 130, 246, 0.2);
        }

        .badge-male {
            background: rgba(59, 130, 246, 0.1);
            color: var(--info);
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .badge-female {
            background: rgba(239, 68, 68, 0.1);
            color: var(--danger);
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        /* Contact Info */
        .contact-info {
            display: flex;
            flex-direction: column;
            gap: 3px;
        }

        .contact-phone {
            color: var(--primary);
            font-weight: 500;
        }

        .contact-email {
            color: var(--text-lighter);
            font-size: 12px;
        }

        /* Truncated Text */
        .truncate-text {
            max-width: 180px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .hobby-text {
            max-width: 150px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            font-size: 13px;
            color: var(--text-light);
        }

        /* Action Buttons */
        .action-buttons {
            display: flex;
            gap: 8px;
        }

        .btn {
            padding: 8px 16px;
            border-radius: var(--radius-sm);
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            border: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .btn-edit {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            color: white;
        }

        .btn-edit:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(30, 58, 95, 0.2);
        }

        .btn-delete {
            background: white;
            color: var(--danger);
            border: 2px solid var(--border);
        }

        .btn-delete:hover {
            background: var(--danger);
            color: white;
            border-color: var(--danger);
        }

        .btn-reset {
            background: var(--warning);
            color: white;
            border: 2px solid var(--warning);
        }

        .btn-reset:hover {
            background: #d97706;
            transform: translateY(-2px);
        }

        .btn-current {
            background: var(--text-lighter);
            color: white;
            border: 2px solid var(--text-lighter);
            cursor: not-allowed;
        }

        /* Empty State */
        .empty-state {
            padding: 60px 20px;
            text-align: center;
            color: var(--text-light);
        }

        .empty-state i {
            font-size: 48px;
            margin-bottom: 20px;
            color: var(--border);
        }

        .empty-state h3 {
            font-size: 18px;
            margin-bottom: 10px;
            color: var(--primary);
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
            
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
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
            
            .users-table {
                display: block;
                overflow-x: auto;
            }
        }

        @media (max-width: 768px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }
            
            .action-buttons {
                flex-direction: column;
            }
            
            .btn {
                width: 100%;
                justify-content: center;
            }
            
            .user-info {
                flex-direction: column;
                align-items: flex-start;
                gap: 5px;
            }
            
            .user-avatar-small {
                width: 35px;
                height: 35px;
                font-size: 14px;
            }
        }

        @media (max-width: 576px) {
            .stat-card {
                padding: 20px;
                flex-direction: column;
                text-align: center;
            }
            
            .stat-icon {
                width: 50px;
                height: 50px;
                font-size: 24px;
            }
            
            .stat-value {
                font-size: 28px;
            }
            
            .users-table th,
            .users-table td {
                padding: 12px 8px;
                font-size: 13px;
            }
            
            .section-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }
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
                <a href="data_user.php?user=<?php echo $username; ?>&level=<?php echo $level; ?>" class="nav-link active">
                    <i class="fas fa-users"></i>
                    <span>Data Pengguna</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="user_add.php?user=<?php echo $username; ?>&level=<?php echo $level; ?>" class="nav-link">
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
                <i class="fas fa-users-cog"></i>
                <div class="title-text">
                    <h2>Data Pengguna</h2>
                    <p>Kelola semua pengguna dan administrator Fashion Hub</p>
                </div>
            </div>
            
            <div class="quick-actions">
                <a href="user_add.php?user=<?php echo $username; ?>&level=<?php echo $level; ?>" class="action-btn">
                    <i class="fas fa-user-plus"></i>
                    Tambah User Baru
                </a>
              
            </div>
        </div>

        <!-- STATISTICS GRID -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon stat-1">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-content">
                    <div class="stat-value"><?php echo $total_users; ?></div>
                    <div class="stat-label">Total Pengguna</div>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon stat-2">
                    <i class="fas fa-user-shield"></i>
                </div>
                <div class="stat-content">
                    <div class="stat-value"><?php echo $total_admin; ?></div>
                    <div class="stat-label">Administrator</div>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon stat-3">
                    <i class="fas fa-user"></i>
                </div>
                <div class="stat-content">
                    <div class="stat-value"><?php echo $total_regular; ?></div>
                    <div class="stat-label">Pengguna Regular</div>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon stat-4">
                    <i class="fas fa-male"></i>
                </div>
                <div class="stat-content">
                    <div class="stat-value"><?php echo $male_users; ?></div>
                    <div class="stat-label">Pengguna Pria</div>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon stat-5">
                    <i class="fas fa-female"></i>
                </div>
                <div class="stat-content">
                    <div class="stat-value"><?php echo $female_users; ?></div>
                    <div class="stat-label">Pengguna Wanita</div>
                </div>
            </div>
        </div>

        <!-- USERS SECTION -->
        <div class="section-header">
            <h3 class="section-title">
                <i class="fas fa-list"></i>
                Daftar Semua Pengguna
            </h3>
            <a href="user_add.php?user=<?php echo $username; ?>&level=<?php echo $level; ?>" class="view-all">
                <span>Tambah User Baru</span>
                <i class="fas fa-arrow-right"></i>
            </a>
        </div>

        <div class="users-section">
            <table class="users-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>User</th>
                        <th>Email & Kontak</th>
                        <th>Jenis Kelamin</th>
                        <th>Pekerjaan</th>
                        <th>Hobi</th>
                        <th>Alamat</th>
                        <th>Level</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql = mysqli_query($koneksi, "SELECT * FROM login08 ORDER BY id_login DESC");
                    $user_count = mysqli_num_rows($sql);
                    
                    if($user_count > 0): 
                        while ($user = mysqli_fetch_array($sql)): 
                    ?>
                        <tr>
                            <td>
                                <span class="user-id">#<?php echo str_pad($user['id_login'], 3, '0', STR_PAD_LEFT); ?></span>
                            </td>
                            <td>
                                <div class="user-info">
                                    <div class="user-avatar-small">
                                        <?php echo strtoupper(substr($user['username'], 0, 1)); ?>
                                    </div>
                                    <div class="user-details">
                                        <div class="user-name"><?php echo htmlspecialchars($user['username']); ?></div>
                                        <div class="user-email"><?php echo htmlspecialchars($user['email']); ?></div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="contact-info">
                                    <span class="contact-phone"><?php echo htmlspecialchars($user['no_hp']); ?></span>
                                    <span class="contact-email"><?php echo htmlspecialchars($user['email']); ?></span>
                                </div>
                            </td>
                            <td>
                                <?php if($user['jenis_kelamin'] == 'L'): ?>
                                    <span class="badge-male">Laki-laki</span>
                                <?php else: ?>
                                    <span class="badge-female">Perempuan</span>
                                <?php endif; ?>
                            </td>
                            <td><?php echo htmlspecialchars($user['pekerjaan']); ?></td>
                            <td>
                                <div class="hobby-text" title="<?php echo htmlspecialchars($user['hobi']); ?>">
                                    <?php echo htmlspecialchars($user['hobi']); ?>
                                </div>
                            </td>
                            <td>
                                <div class="truncate-text" title="<?php echo htmlspecialchars($user['alamat']); ?>">
                                    <?php echo htmlspecialchars($user['alamat']); ?>
                                </div>
                            </td>
                            <td>
                                <?php if($user['level'] == 'admin'): ?>
                                    <span class="badge badge-admin">Admin</span>
                                <?php else: ?>
                                    <span class="badge badge-user">User</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <a href="user_edit.php?id=<?php echo $user['id_login']; ?>&user=<?php echo $username; ?>&level=<?php echo $level; ?>" 
                                       class="btn btn-edit">
                                        <i class="fas fa-edit"></i>
                                        Edit
                                    </a>
                                    
                                    <?php if($user['username'] != $username): ?>
                                        <a href="user_del.php?id=<?php echo $user['id_login']; ?>&user=<?php echo $username; ?>&level=<?php echo $level; ?>" 
                                           class="btn btn-delete"
                                           onclick="return confirm('Apakah Anda yakin ingin menghapus user <?php echo addslashes($user['username']); ?>?')">
                                            <i class="fas fa-trash"></i>
                                            Hapus
                                        </a>
                                    <?php else: ?>
                                        <button class="btn btn-current" disabled>
                                            <i class="fas fa-user-check"></i>
                                            Current
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php 
                        endwhile;
                    else: 
                    ?>
                        <tr>
                            <td colspan="9">
                                <div class="empty-state">
                                    <i class="fas fa-user-slash"></i>
                                    <h3>Tidak Ada Data Pengguna</h3>
                                    <p>Belum ada pengguna terdaftar dalam sistem.</p>
                                    <a href="user_add.php?user=<?php echo $username; ?>&level=<?php echo $level; ?>" 
                                       class="btn btn-edit" 
                                       style="margin-top: 20px;">
                                        <i class="fas fa-user-plus"></i>
                                        Tambah User Pertama
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- FOOTER -->
        <footer class="admin-footer">
            <div class="footer-logo">FASHION<span>HUB</span></div>
            <p>&copy; <?php echo date('Y'); ?> Fashion Hub User Management. Total <?php echo $user_count; ?> pengguna terdaftar.</p>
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
        
        // Table row hover effect enhancement
        document.querySelectorAll('.users-table tbody tr').forEach(row => {
            row.addEventListener('mouseenter', () => {
                row.style.transform = 'translateY(-2px)';
                row.style.boxShadow = '0 4px 12px rgba(0, 0, 0, 0.05)';
            });
            
            row.addEventListener('mouseleave', () => {
                row.style.transform = 'translateY(0)';
                row.style.boxShadow = 'none';
            });
        });
        
        // Confirmation for delete actions
        document.querySelectorAll('.btn-delete').forEach(btn => {
            btn.addEventListener('click', function(e) {
                const username = this.getAttribute('onclick')?.match(/user\s+(.*?)\?/)?.[1] || 'user ini';
                if (!confirm(`Apakah Anda yakin ingin menghapus ${username}?`)) {
                    e.preventDefault();
                }
            });
        });
        
        // Tooltip for truncated text
        document.querySelectorAll('.truncate-text, .hobby-text').forEach(element => {
            element.addEventListener('mouseenter', function() {
                if (this.scrollWidth > this.clientWidth) {
                    this.title = this.textContent;
                }
            });
        });
        
        // Export functionality (placeholder)
        document.querySelectorAll('.action-btn').forEach(btn => {
            if (btn.textContent.includes('Cetak')) {
                btn.addEventListener('click', function(e) {
                    e.preventDefault();
                    alert('Fitur cetak laporan akan segera tersedia!');
                });
            }
        });
    </script>
</body>
</html>
<?php
// TRANSAKSI/riwayat_transaksi.php
session_start();

// Include koneksi
include 'koneksi.php';

// Cek login
if(!isset($_SESSION['user_id'])) {
    if(isset($_GET['user']) && isset($_GET['level'])) {
        $username = $_GET['user'];
        $level = $_GET['level'];
        
        $_SESSION['username'] = $username;
        $_SESSION['level'] = $level;
        
        $query = mysqli_query($koneksi, "SELECT id_login FROM login08 WHERE username='$username'");
        if($row = mysqli_fetch_assoc($query)) {
            $_SESSION['user_id'] = $row['id_login'];
        }
    } else {
        header("location: ../index.php?pesan=belum_login");
        exit();
    }
}

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];
$level = $_SESSION['level'];

// Ambil data user
$user_query = mysqli_query($koneksi, "SELECT * FROM login08 WHERE id_login='$user_id'");
$user_data = mysqli_fetch_assoc($user_query);

// Filter tanggal jika ada
$filter_tanggal = isset($_GET['tanggal']) ? $_GET['tanggal'] : '';
$filter_status = isset($_GET['status']) ? $_GET['status'] : '';

// Query riwayat transaksi dengan filter
$where_clause = "WHERE t.id_login = '$user_id'";
if(!empty($filter_tanggal)) {
    $where_clause .= " AND DATE(t.tanggal_transaksi) = '$filter_tanggal'";
}

$transaksi_query = mysqli_query($koneksi, "
    SELECT t.*, 
           COUNT(d.id_detail) as jumlah_item,
           SUM(d.jumlah) as total_barang
    FROM transaksi08 t 
    LEFT JOIN detail_transaksi08 d ON t.id_transaksi = d.id_transaksi 
    $where_clause
    GROUP BY t.id_transaksi 
    ORDER BY t.tanggal_transaksi DESC
");

// Hitung statistik
$stats_query = mysqli_query($koneksi, "
    SELECT 
        COUNT(*) as total_transaksi,
        SUM(total_harga) as total_pengeluaran,
        AVG(total_harga) as rata_rata
    FROM transaksi08 
    WHERE id_login = '$user_id'
");
$stats = mysqli_fetch_assoc($stats_query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Transaksi - FASHION HUB</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* ===== VARIABLES & RESET ===== */
        :root {
            --primary: #1E3A5F;
            --primary-light: #2b4a7a;
            --secondary: #F8F5F0;
            --accent: #B8860B;
            --accent-light: #d4a83c;
            --text: #333333;
            --text-light: #666666;
            --text-lighter: #999999;
            --success: #10B981;
            --success-light: #D1FAE5;
            --warning: #F59E0B;
            --warning-light: #FEF3C7;
            --info: #3B82F6;
            --info-light: #DBEAFE;
            --border: #E5E7EB;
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
            background: linear-gradient(135deg, #f8f5f0 0%, #f0ede8 100%);
            color: var(--text);
            line-height: 1.6;
            min-height: 100vh;
        }

        a {
            text-decoration: none;
            color: inherit;
            transition: all 0.3s ease;
        }

        /* ===== HEADER ===== */
        .fashion-header {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            color: white;
            padding: 18px 0;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: var(--shadow);
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo-brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .logo-icon {
            font-size: 32px;
            color: var(--accent);
        }

        .logo-text h1 {
            font-size: 24px;
            font-weight: 700;
            letter-spacing: 0.5px;
        }

        .logo-text p {
            font-size: 13px;
            opacity: 0.9;
            font-weight: 300;
            margin-top: 2px;
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .profile-avatar {
            width: 42px;
            height: 42px;
            background: linear-gradient(135deg, var(--accent) 0%, var(--accent-light) 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 18px;
            color: white;
            box-shadow: 0 4px 8px rgba(184, 134, 11, 0.3);
        }

        .profile-info {
            line-height: 1.4;
        }

        .profile-name {
            font-weight: 600;
            font-size: 15px;
        }

        .profile-role {
            font-size: 12px;
            opacity: 0.8;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        /* ===== NAVIGATION ===== */
        .nav-menu {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border-radius: var(--radius-sm);
            padding: 10px;
            margin-top: 15px;
            display: flex;
            gap: 5px;
            justify-content: center;
        }

        .nav-btn {
            background: transparent;
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: var(--radius-sm);
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .nav-btn:hover {
            background: rgba(255, 255, 255, 0.2);
        }

        .nav-btn.active {
            background: var(--accent);
            box-shadow: 0 4px 8px rgba(184, 134, 11, 0.3);
        }

        /* ===== MAIN CONTENT ===== */
        .main-content {
            padding: 30px 0;
            min-height: calc(100vh - 120px);
        }

        /* ===== PAGE HEADER ===== */
        .page-header {
            background: white;
            padding: 25px 30px;
            border-radius: var(--radius);
            box-shadow: var(--shadow-light);
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
            border-left: 5px solid var(--accent);
        }

        .page-title {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .page-title i {
            color: var(--accent);
            font-size: 28px;
        }

        .page-title h2 {
            font-size: 26px;
            font-weight: 700;
            color: var(--primary);
        }

        .page-subtitle {
            color: var(--text-light);
            font-size: 16px;
            font-weight: 400;
            margin-top: 5px;
        }

        /* ===== STATISTICS ===== */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            padding: 25px;
            border-radius: var(--radius);
            box-shadow: var(--shadow-light);
            display: flex;
            align-items: center;
            gap: 20px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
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

        /* ===== FILTER SECTION ===== */
        .filter-section {
            background: white;
            padding: 25px 30px;
            border-radius: var(--radius);
            box-shadow: var(--shadow-light);
            margin-bottom: 30px;
        }

        .filter-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 20px;
            flex-wrap: wrap;
            gap: 15px;
        }

        .filter-title {
            font-size: 20px;
            color: var(--primary);
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .filter-title i {
            color: var(--accent);
        }

        .filter-form {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            align-items: flex-end;
        }

        .form-group {
            margin-bottom: 0;
        }

        .form-label {
            display: block;
            font-size: 15px;
            color: var(--primary);
            font-weight: 600;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .form-label i {
            color: var(--accent);
            font-size: 14px;
        }

        .form-control {
            width: 100%;
            padding: 14px 18px;
            border: 2px solid var(--border);
            border-radius: var(--radius-sm);
            font-family: 'Inter', sans-serif;
            font-size: 15px;
            color: var(--text);
            background-color: white;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(184, 134, 11, 0.1);
        }

        /* ===== BUTTONS ===== */
        .button-group {
            display: flex;
            gap: 15px;
            margin-top: 10px;
        }

        @media (max-width: 768px) {
            .button-group {
                flex-direction: column;
            }
        }

        .btn {
            padding: 14px 24px;
            border-radius: var(--radius-sm);
            font-family: 'Inter', sans-serif;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            border: none;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            text-align: center;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--accent) 0%, var(--accent-light) 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(184, 134, 11, 0.3);
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(184, 134, 11, 0.4);
        }

        .btn-secondary {
            background: white;
            color: var(--primary);
            border: 2px solid var(--border);
        }

        .btn-secondary:hover {
            background-color: #f9fafb;
            border-color: var(--accent);
            color: var(--accent);
        }

        .btn-outline {
            background: transparent;
            color: var(--accent);
            border: 2px solid var(--accent);
        }

        .btn-outline:hover {
            background: var(--accent);
            color: white;
        }

        /* ===== TRANSACTIONS SECTION ===== */
        .transactions-section {
            background: white;
            border-radius: var(--radius);
            box-shadow: var(--shadow-light);
            overflow: hidden;
        }

        .section-header {
            padding: 25px 30px;
            border-bottom: 1px solid var(--border);
            background: linear-gradient(to right, #f9fafb, white);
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

        /* ===== EMPTY STATE ===== */
        .empty-state {
            text-align: center;
            padding: 60px 30px;
        }

        .empty-icon {
            font-size: 80px;
            color: #e5e7eb;
            margin-bottom: 20px;
        }

        .empty-state h3 {
            font-size: 24px;
            color: var(--primary);
            margin-bottom: 15px;
            font-weight: 600;
        }

        .empty-state p {
            color: var(--text-light);
            font-size: 16px;
            margin-bottom: 30px;
            max-width: 500px;
            margin-left: auto;
            margin-right: auto;
            line-height: 1.7;
        }

        /* ===== TRANSACTIONS LIST ===== */
        .transactions-list {
            padding: 0;
        }

        .transaction-card {
            padding: 25px 30px;
            border-bottom: 1px solid var(--border);
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 20px;
        }

        .transaction-card:hover {
            background: #f9fafb;
        }

        .transaction-card:last-child {
            border-bottom: none;
        }

        .transaction-info {
            flex: 1;
            min-width: 300px;
        }

        .transaction-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 15px;
            flex-wrap: wrap;
            gap: 15px;
        }

        .transaction-id {
            background: var(--info-light);
            color: var(--info);
            padding: 8px 16px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 14px;
            font-family: 'Courier New', monospace;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            border: 1px solid #BFDBFE;
        }

        .transaction-date {
            color: var(--text-light);
            font-size: 14px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .transaction-details {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 20px;
            margin-bottom: 15px;
        }

        .detail-item {
            display: flex;
            flex-direction: column;
        }

        .detail-label {
            font-size: 13px;
            color: var(--text-light);
            text-transform: uppercase;
            font-weight: 600;
            margin-bottom: 5px;
        }

        .detail-value {
            font-size: 16px;
            font-weight: 600;
            color: var(--text);
        }

        .detail-value.price {
            color: var(--accent);
            font-size: 20px;
        }

        .payment-method {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 12px;
            background: #f9fafb;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 500;
            color: var(--text);
            border: 1px solid var(--border);
        }

        .payment-method i {
            color: var(--accent);
        }

        .transaction-actions {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        .action-btn {
            padding: 10px 18px;
            border-radius: var(--radius-sm);
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            border: none;
            display: flex;
            align-items: center;
            gap: 8px;
            white-space: nowrap;
        }

        .action-view {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            color: white;
        }

        .action-view:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(30, 58, 95, 0.3);
        }

        .action-print {
            background: white;
            color: var(--primary);
            border: 2px solid var(--border);
        }

        .action-print:hover {
            background: #f9fafb;
            border-color: var(--accent);
            color: var(--accent);
        }

        /* ===== PAGINATION ===== */
        .pagination {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
            padding: 25px 30px;
            background: #f9fafb;
            border-top: 1px solid var(--border);
        }

        .page-btn {
            padding: 10px 18px;
            border: 2px solid var(--border);
            background: white;
            color: var(--text);
            border-radius: var(--radius-sm);
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .page-btn:hover:not(:disabled) {
            background: var(--accent);
            color: white;
            border-color: var(--accent);
        }

        .page-btn.active {
            background: var(--accent);
            color: white;
            border-color: var(--accent);
        }

        .page-btn:disabled {
            background: #f1f5f9;
            color: #94a3b8;
            cursor: not-allowed;
            border-color: #e2e8f0;
        }

        .page-info {
            font-size: 14px;
            color: var(--text-light);
            margin: 0 15px;
        }

        /* ===== FOOTER ===== */
        .fashion-footer {
            text-align: center;
            padding: 30px 0;
            color: var(--text-light);
            font-size: 14px;
            margin-top: 40px;
            border-top: 1px solid var(--border);
            background: white;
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

        .footer-info {
            display: flex;
            justify-content: center;
            gap: 30px;
            margin-top: 15px;
            flex-wrap: wrap;
        }

        .footer-info-item {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .footer-info-item i {
            color: var(--accent);
            font-size: 14px;
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 992px) {
            .header-content {
                flex-direction: column;
                gap: 15px;
            }
            
            .user-profile {
                width: 100%;
                justify-content: center;
            }
            
            .nav-menu {
                overflow-x: auto;
                justify-content: flex-start;
            }
            
            .page-header {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .transaction-card {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .transaction-actions {
                width: 100%;
                justify-content: flex-start;
            }
        }

        @media (max-width: 768px) {
            .container {
                padding: 0 15px;
            }
            
            .page-title h2 {
                font-size: 22px;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
            }
            
            .filter-form {
                grid-template-columns: 1fr;
            }
            
            .transaction-info {
                min-width: 100%;
            }
            
            .transaction-header {
                flex-direction: column;
                align-items: flex-start;
            }
        }

        @media (max-width: 576px) {
            .page-header,
            .filter-section,
            .section-header,
            .transaction-card {
                padding: 20px;
            }
            
            .stat-card {
                padding: 20px;
            }
            
            .stat-value {
                font-size: 28px;
            }
            
            .action-btn {
                padding: 10px 15px;
                font-size: 13px;
            }
            
            .transaction-details {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <!-- HEADER -->
    <header class="fashion-header">
        <div class="container">
            <div class="header-content">
                <div class="logo-brand">
                    <div class="logo-icon">
                        <i class="fas fa-crown"></i>
                    </div>
                    <div class="logo-text">
                        <h1>FASHION HUB</h1>
                        <p>Premium Fashion Store</p>
                    </div>
                </div>
                
                <div class="user-profile">
                    <div class="profile-avatar">
                        <?php echo strtoupper(substr($user_data['username'], 0, 1)); ?>
                    </div>
                    <div class="profile-info">
                        <div class="profile-name"><?php echo $user_data['username']; ?></div>
                        <div class="profile-role">
                            <i class="fas fa-user-circle"></i>
                            <span>Pelanggan</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- NAVIGATION -->
            <div class="nav-menu">
                <a href="index.php?user=<?php echo $username; ?>&level=<?php echo $level; ?>" class="nav-btn">
                    <i class="fas fa-home"></i>
                    Beranda
                </a>
                <a href="data_keranjang.php?user=<?php echo $username; ?>&level=<?php echo $level; ?>" class="nav-btn">
                    <i class="fas fa-shopping-cart"></i>
                    Keranjang
                </a>
                <a href="riwayat_transaksi.php?user=<?php echo $username; ?>&level=<?php echo $level; ?>" class="nav-btn active">
                    <i class="fas fa-history"></i>
                    Riwayat
                </a>
                <a href="profil.php?user=<?php echo $username; ?>&level=<?php echo $level; ?>" class="nav-btn">
                    <i class="fas fa-user"></i>
                    Profil
                </a>
            </div>
        </div>
    </header>

    <!-- MAIN CONTENT -->
    <main class="main-content">
        <div class="container">
            <!-- PAGE HEADER -->
            <div class="page-header">
                <div>
                    <div class="page-title">
                        <i class="fas fa-history"></i>
                        <h2>Riwayat Transaksi</h2>
                    </div>
                    <p class="page-subtitle">
                        Lihat dan kelola semua transaksi pembelian Anda di Fashion Hub
                    </p>
                </div>
                
                <a href="index.php?user=<?php echo $username; ?>&level=<?php echo $level; ?>" class="btn btn-outline">
                    <i class="fas fa-shopping-bag"></i>
                    Lanjut Belanja
                </a>
            </div>

            <!-- STATISTICS -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon stat-1">
                        <i class="fas fa-receipt"></i>
                    </div>
                    <div class="stat-content">
                        <div class="stat-value"><?php echo $stats['total_transaksi'] ?: 0; ?></div>
                        <div class="stat-label">Total Transaksi</div>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon stat-2">
                        <i class="fas fa-money-bill-wave"></i>
                    </div>
                    <div class="stat-content">
                        <div class="stat-value">Rp <?php echo number_format($stats['total_pengeluaran'] ?: 0, 0, ',', '.'); ?></div>
                        <div class="stat-label">Total Pengeluaran</div>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon stat-3">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <div class="stat-content">
                        <div class="stat-value">Rp <?php echo number_format($stats['rata_rata'] ?: 0, 0, ',', '.'); ?></div>
                        <div class="stat-label">Rata-rata per Transaksi</div>
                    </div>
                </div>
            </div>

            <!-- FILTER SECTION -->
            <div class="filter-section">
                <div class="filter-header">
                    <h3 class="filter-title">
                        <i class="fas fa-filter"></i>
                        Filter Transaksi
                    </h3>
                </div>
                
                <form method="GET" action="" class="filter-form">
                    <input type="hidden" name="user" value="<?php echo $username; ?>">
                    <input type="hidden" name="level" value="<?php echo $level; ?>">
                    
                    <div class="form-group">
                        <label class="form-label">
                            <i class="far fa-calendar"></i> Tanggal Transaksi
                        </label>
                        <input type="date" 
                               name="tanggal" 
                               class="form-control" 
                               value="<?php echo $filter_tanggal; ?>"
                               max="<?php echo date('Y-m-d'); ?>">
                    </div>
                    
                    <div class="form-group">
                        <div class="button-group">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-search"></i>
                                Terapkan Filter
                            </button>
                            
                            <a href="riwayat_transaksi.php?user=<?php echo $username; ?>&level=<?php echo $level; ?>" class="btn btn-secondary">
                                <i class="fas fa-redo"></i>
                                Reset Filter
                            </a>
                        </div>
                    </div>
                </form>
            </div>

            <!-- TRANSACTIONS SECTION -->
            <div class="transactions-section">
                <div class="section-header">
                    <h3 class="section-title">
                        <i class="fas fa-clipboard-list"></i>
                        Daftar Transaksi
                    </h3>
                </div>
                
                <?php if(mysqli_num_rows($transaksi_query) == 0): ?>
                    <!-- EMPTY STATE -->
                    <div class="empty-state">
                        <div class="empty-icon">
                            <i class="fas fa-receipt"></i>
                        </div>
                        <h3>Belum Ada Transaksi</h3>
                        <p>
                            Anda belum memiliki riwayat transaksi di Fashion Hub. 
                            Mulai jelajahi koleksi fashion premium kami dan buat transaksi pertama Anda!
                        </p>
                        <a href="index.php?user=<?php echo $username; ?>&level=<?php echo $level; ?>" class="btn btn-primary" style="width: auto; display: inline-block;">
                            <i class="fas fa-shopping-bag"></i>
                            Mulai Belanja Sekarang
                        </a>
                    </div>
                <?php else: ?>
                    <!-- TRANSACTIONS LIST -->
                    <div class="transactions-list">
                        <?php 
                        while($transaksi = mysqli_fetch_assoc($transaksi_query)) { 
                            $tanggal = date('d F Y', strtotime($transaksi['tanggal_transaksi']));
                            $waktu = date('H:i', strtotime($transaksi['tanggal_transaksi']));
                        ?>
                            <div class="transaction-card">
                                <div class="transaction-info">
                                    <div class="transaction-header">
                                        <div class="transaction-id">
                                            <i class="fas fa-hashtag"></i>
                                            #<?php echo str_pad($transaksi['id_transaksi'], 6, '0', STR_PAD_LEFT); ?>
                                        </div>
                                        <div class="transaction-date">
                                            <i class="far fa-calendar"></i>
                                            <?php echo $tanggal; ?>
                                            <i class="far fa-clock" style="margin-left: 15px;"></i>
                                            <?php echo $waktu; ?>
                                        </div>
                                    </div>
                                    
                                    <div class="transaction-details">
                                        <div class="detail-item">
                                            <span class="detail-label">Jumlah Item</span>
                                            <span class="detail-value"><?php echo $transaksi['jumlah_item']; ?> jenis</span>
                                        </div>
                                        <div class="detail-item">
                                            <span class="detail-label">Total Barang</span>
                                            <span class="detail-value"><?php echo $transaksi['total_barang']; ?> pcs</span>
                                        </div>
                                        <div class="detail-item">
                                            <span class="detail-label">Metode Pembayaran</span>
                                            <span class="payment-method">
                                                <i class="fas fa-credit-card"></i>
                                                <?php echo $transaksi['metode_pembayaran']; ?>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                
                                <div style="text-align: right;">
                                    <div class="detail-value price" style="margin-bottom: 15px;">
                                        Rp <?php echo number_format($transaksi['total_harga'], 0, ',', '.'); ?>
                                    </div>
                                    
                                    <div class="transaction-actions">
                                        <a href="hasil_transaksi.php?id_transaksi=<?php echo $transaksi['id_transaksi']; ?>&user=<?php echo $username; ?>&level=<?php echo $level; ?>" 
                                           class="action-btn action-view"
                                           title="Lihat Detail Transaksi">
                                            <i class="fas fa-eye"></i>
                                            Detail
                                        </a>
                                        <a href="cetak.php?id_transaksi=<?php echo $transaksi['id_transaksi']; ?>&user=<?php echo $username; ?>&level=<?php echo $level; ?>" 
                                           class="action-btn action-print"
                                           target="_blank"
                                           title="Cetak Invoice">
                                            <i class="fas fa-print"></i>
                                            Cetak
                                        </a>
                                    </div>
                                </div>
                            </div>
                        <?php } ?>
                    </div>
                    
                    <!-- PAGINATION -->
                    <div class="pagination">
                        <button class="page-btn" disabled>
                            <i class="fas fa-chevron-left"></i>
                            Sebelumnya
                        </button>
                        <span class="page-info">Halaman 1 dari 1</span>
                        <button class="page-btn active">1</button>
                        <button class="page-btn" disabled>
                            Selanjutnya
                            <i class="fas fa-chevron-right"></i>
                        </button>
                    </div>
                <?php endif; ?>
            </div>
            
            <!-- FOOTER -->
            <footer class="fashion-footer">
                <div class="container">
                    <div class="footer-logo">FASHION<span>HUB</span></div>
                    <p>Riwayat transaksi Anda disimpan secara aman untuk referensi dan pembukuan.</p>
                    <div class="footer-info">
                        <div class="footer-info-item">
                            <i class="fas fa-phone"></i>
                            <span>0812-3456-7890</span>
                        </div>
                        <div class="footer-info-item">
                            <i class="fas fa-envelope"></i>
                            <span>support@fashionhub.com</span>
                        </div>
                        <div class="footer-info-item">
                            <i class="fas fa-clock"></i>
                            <span>Support 24/7</span>
                        </div>
                    </div>
                </div>
            </footer>
        </div>
    </main>

    <script>
        // Filter form validation
        document.querySelector('form').addEventListener('submit', function(e) {
            const tanggalInput = document.querySelector('input[name="tanggal"]');
            
            if(tanggalInput.value) {
                const selectedDate = new Date(tanggalInput.value);
                const today = new Date();
                today.setHours(0, 0, 0, 0);
                
                if(selectedDate > today) {
                    e.preventDefault();
                    alert('Tanggal tidak boleh lebih dari hari ini.');
                    tanggalInput.focus();
                    return false;
                }
            }
        });
        
        // Auto-focus on filter input
        document.addEventListener('DOMContentLoaded', function() {
            const tanggalInput = document.querySelector('input[name="tanggal"]');
            if(tanggalInput && !tanggalInput.value) {
                tanggalInput.focus();
            }
            
            // Confirmation before reset filter
            const resetBtn = document.querySelector('.btn-secondary[href*="riwayat_transaksi"]');
            if(resetBtn) {
                resetBtn.addEventListener('click', function(e) {
                    if(!confirm('Apakah Anda yakin ingin menghapus semua filter?')) {
                        e.preventDefault();
                    }
                });
            }
            
            // Animation for stats cards
            const statCards = document.querySelectorAll('.stat-card');
            statCards.forEach((card, index) => {
                setTimeout(() => {
                    card.style.opacity = '0';
                    card.style.transform = 'translateY(20px)';
                    card.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
                    
                    setTimeout(() => {
                        card.style.opacity = '1';
                        card.style.transform = 'translateY(0)';
                    }, 100);
                }, index * 100);
            });
            
            // Export to CSV functionality
            function exportToCSV() {
                alert('Fitur ekspor CSV akan tersedia segera!');
                // Implementasi ekspor CSV bisa ditambahkan di sini
            }
            
            // Add export button if there are transactions
            if(document.querySelector('.transaction-card')) {
                const exportBtn = document.createElement('button');
                exportBtn.className = 'btn btn-secondary';
                exportBtn.innerHTML = '<i class="fas fa-file-export"></i> Export CSV';
                exportBtn.style.marginTop = '20px';
                exportBtn.addEventListener('click', exportToCSV);
                
                const actionsContainer = document.querySelector('.section-header');
                if(actionsContainer) {
                    actionsContainer.appendChild(exportBtn);
                }
            }
        });
        
        // Print functionality
        document.querySelectorAll('.action-print').forEach(btn => {
            btn.addEventListener('click', function(e) {
                // Buka di tab baru untuk print
                window.open(this.href, '_blank');
            });
        });
    </script>
</body>
</html>
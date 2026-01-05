<?php
// admin/index.php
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

// Hitung statistik
$total_barang = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM barang08"))['total'];
$total_user = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM login08"))['total'];
$total_transaksi = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM transaksi08"))['total'];
$total_pendapatan = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT SUM(total_harga) as total FROM transaksi08"))['total'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - FASHION HUB</title>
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

        /* ===== PRODUCTS SECTION ===== */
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

        .products-section {
            background: white;
            border-radius: var(--radius);
            box-shadow: var(--shadow-light);
            overflow: hidden;
            margin-bottom: 40px;
        }

        .products-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
        }

        .products-table thead {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            color: white;
        }

        .products-table th {
            padding: 18px 15px;
            text-align: left;
            font-weight: 600;
            font-size: 14px;
            border-bottom: none;
        }

        .products-table th:first-child {
            border-top-left-radius: var(--radius);
        }

        .products-table th:last-child {
            border-top-right-radius: var(--radius);
        }

        .products-table tbody tr {
            background: white;
            transition: all 0.3s ease;
            border-bottom: 1px solid var(--border);
        }

        .products-table tbody tr:hover {
            background: #f9fafb;
        }

        .products-table tbody tr:last-child {
            border-bottom: none;
        }

        .products-table td {
            padding: 18px 15px;
            vertical-align: middle;
        }

        .product-id {
            background: var(--info);
            color: white;
            padding: 6px 12px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 12px;
            font-family: 'Courier New', monospace;
            display: inline-block;
        }

        .product-image {
            width: 60px;
            height: 60px;
            border-radius: var(--radius-sm);
            object-fit: cover;
            border: 1px solid var(--border);
            background: #f9fafb;
            transition: all 0.3s ease;
        }

        .product-image:hover {
            transform: scale(1.1);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .product-name {
            font-weight: 600;
            color: var(--primary);
            margin-bottom: 5px;
        }

        .product-category {
            display: inline-block;
            background: rgba(184, 134, 11, 0.1);
            color: var(--accent);
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 11px;
            font-weight: 600;
        }

        .product-price {
            font-weight: 700;
            color: var(--accent);
            font-size: 16px;
        }

        .stock-badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-align: center;
            min-width: 60px;
        }

        .stock-high { background: #D1FAE5; color: #065F46; }
        .stock-medium { background: #FEF3C7; color: #92400E; }
        .stock-low { background: #FEE2E2; color: #991B1B; }
        .stock-empty { background: #F3F4F6; color: #6B7280; }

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
        }

        @media (max-width: 768px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }
            
            .products-table {
                display: block;
                overflow-x: auto;
            }
            
            .action-buttons {
                flex-direction: column;
            }
            
            .btn {
                width: 100%;
                justify-content: center;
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
            
            .products-table th,
            .products-table td {
                padding: 12px 8px;
                font-size: 13px;
            }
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
                <div class="profile-name"><?php echo $user_data['username']; ?></div>
                <div class="profile-role">
                    <i class="fas fa-user-shield"></i>
                    <?php echo ucfirst($user_data['level']); ?>
                </div>
            </div>
        </div>
        
        <ul class="nav-menu">
            <li class="nav-item">
                <a href="index.php?user=<?php echo $username; ?>&level=<?php echo $level; ?>" class="nav-link active">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="barang_add.php?user=<?php echo $username; ?>&level=<?php echo $level; ?>" class="nav-link">
                    <i class="fas fa-plus-circle"></i>
                    <span>Tambah Produk</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="user/data_user.php?user=<?php echo $username; ?>&level=<?php echo $level; ?>" class="nav-link">
                    <i class="fas fa-users"></i>
                    <span>Data Pengguna</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="riwayat.php?user=<?php echo $username; ?>&level=<?php echo $level; ?>" class="nav-link">
                    <i class="fas fa-history"></i>
                    <span>Riwayat Transaksi</span>
                </a>
           
        </ul>
        
        <div class="logout-section">
            <a href="../index.php">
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
                <i class="fas fa-tachometer-alt"></i>
                <div class="title-text">
                    <h2>Admin Dashboard</h2>
                    <p>Selamat datang kembali, <?php echo $user_data['username']; ?>!</p>
                </div>
            </div>
            
            <div class="quick-actions">
                <a href="barang_add.php?user=<?php echo $username; ?>&level=<?php echo $level; ?>" class="action-btn">
                    <i class="fas fa-plus"></i>
                    Tambah Produk
                </a>
               
            </div>
        </div>

        <!-- STATISTICS GRID -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon stat-1">
                    <i class="fas fa-tshirt"></i>
                </div>
                <div class="stat-content">
                    <div class="stat-value"><?php echo $total_barang; ?></div>
                    <div class="stat-label">Total Produk</div>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon stat-2">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-content">
                    <div class="stat-value"><?php echo $total_user; ?></div>
                    <div class="stat-label">Total Pengguna</div>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon stat-3">
                    <i class="fas fa-shopping-cart"></i>
                </div>
                <div class="stat-content">
                    <div class="stat-value"><?php echo $total_transaksi; ?></div>
                    <div class="stat-label">Total Transaksi</div>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon stat-4">
                    <i class="fas fa-money-bill-wave"></i>
                </div>
                <div class="stat-content">
                    <div class="stat-value">Rp <?php echo number_format($total_pendapatan ?: 0, 0, ',', '.'); ?></div>
                    <div class="stat-label">Total Pendapatan</div>
                </div>
            </div>
        </div>

        <!-- PRODUCTS SECTION -->
        <div class="section-header">
            <h3 class="section-title">
                <i class="fas fa-boxes"></i>
                Daftar Produk
            </h3>
            <a href="barang_add.php?user=<?php echo $username; ?>&level=<?php echo $level; ?>" class="view-all">
                <span>Tambah Produk Baru</span>
                <i class="fas fa-arrow-right"></i>
            </a>
        </div>

        <div class="products-section">
            <table class="products-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Gambar</th>
                        <th>Nama Produk</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Bahan</th>
                        <th>Ukuran</th>
                        <th>Kategori</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql = mysqli_query($koneksi, "SELECT * FROM barang08 ORDER BY id_barang DESC LIMIT 15");
                    while ($rn = mysqli_fetch_array($sql)) { 
                        // Determine stock badge class
                        $stock_class = '';
                        if($rn['stok_barang'] > 20) {
                            $stock_class = 'stock-high';
                        } elseif($rn['stok_barang'] > 5) {
                            $stock_class = 'stock-medium';
                        } elseif($rn['stok_barang'] > 0) {
                            $stock_class = 'stock-low';
                        } else {
                            $stock_class = 'stock-empty';
                        }
                    ?>
                        <tr>
                            <td>
                                <span class="product-id">#<?php echo str_pad($rn['id_barang'], 4, '0', STR_PAD_LEFT); ?></span>
                            </td>
                            <td>
                                <?php if($rn['gambar_barang']) { ?>
                                    <img src="gambar/<?php echo $rn['gambar_barang']; ?>" 
                                         class="product-image" 
                                         alt="<?php echo htmlspecialchars($rn['nama_barang']); ?>"
                                         onerror="this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNjAiIGhlaWdodD0iNjAiIHZpZXdCb3g9IjAgMCA2MCA2MCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iNjAiIGhlaWdodD0iNjAiIGZpbGw9IiNGM0Y0RjYiLz48dGV4dCB4PSI1MCUiIHk9IjUwJSIgZm9udC1mYW1pbHk9IkFyaWFsIiBmb250LXNpemU9IjEyIiBmaWxsPSIjOTk5OTk5IiB0ZXh0LWFuY2hvcj0ibWlkZGxlIiBkeT0iLjNlbSI+Tm8gSW1hZ2U8L3RleHQ+PC9zdmc+'">
                                <?php } else { ?>
                                    <div style="width:60px; height:60px; display:flex; align-items:center; justify-content:center; background:#f9fafb; border-radius:var(--radius-sm); border:1px solid var(--border);">
                                        <i class="fas fa-tshirt" style="font-size:24px; color:#9ca3af;"></i>
                                    </div>
                                <?php } ?>
                            </td>
                            <td>
                                <div class="product-name"><?php echo $rn['nama_barang']; ?></div>
                                <?php if($rn['kategori_barang']) { ?>
                                    <span class="product-category"><?php echo $rn['kategori_barang']; ?></span>
                                <?php } ?>
                            </td>
                            <td>
                                <div class="product-price">Rp <?php echo number_format($rn['harga_barang'], 0, ',', '.'); ?></div>
                            </td>
                            <td>
                                <span class="stock-badge <?php echo $stock_class; ?>">
                                    <?php echo $rn['stok_barang']; ?> pcs
                                </span>
                            </td>
                            <td><?php echo $rn['bahan_barang'] ?: '-'; ?></td>
                            <td><?php echo $rn['ukuran_barang'] ?: '-'; ?></td>
                            <td>
                                <?php if($rn['kategori_barang']) { ?>
                                    <span style="font-weight:500;"><?php echo $rn['kategori_barang']; ?></span>
                                <?php } else { ?>
                                    <span style="color:var(--text-lighter);">-</span>
                                <?php } ?>
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <a href="barang_edit.php?id=<?php echo $rn['id_barang']; ?>&user=<?php echo $username; ?>&level=<?php echo $level; ?>" 
                                       class="btn btn-edit">
                                        <i class="fas fa-edit"></i>
                                        Edit
                                    </a>
                                    <a href="barang_del.php?id=<?php echo $rn['id_barang']; ?>&user=<?php echo $username; ?>&level=<?php echo $level; ?>" 
                                       class="btn btn-delete"
                                       onclick="return confirm('Apakah Anda yakin ingin menghapus produk ini?')">
                                        <i class="fas fa-trash"></i>
                                        Hapus
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>

        <!-- FOOTER -->
        <footer class="admin-footer">
            <div class="footer-logo">FASHION<span>HUB</span></div>
            <p>&copy; <?php echo date('Y'); ?> Fashion Hub Admin Dashboard. All rights reserved.</p>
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
        document.querySelectorAll('.products-table tbody tr').forEach(row => {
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
                if (!confirm('Apakah Anda yakin ingin menghapus produk ini?')) {
                    e.preventDefault();
                }
            });
        });
        
        // Load more products functionality
        let currentPage = 1;
        const productsPerPage = 15;
        
        function loadMoreProducts() {
            // This function would typically make an AJAX request
            // For now, it's a placeholder for future implementation
            console.log('Loading more products...');
        }
        
        // Add scroll event listener for infinite scroll
        window.addEventListener('scroll', () => {
            const { scrollTop, scrollHeight, clientHeight } = document.documentElement;
            
            if (scrollTop + clientHeight >= scrollHeight - 100) {
                loadMoreProducts();
            }
        });
    </script>
</body>
</html>
<?php
// admin/barang_add.php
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
    <title>Tambah Produk - FASHION HUB Admin</title>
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

        /* ===== PAGE HEADER ===== */
        .page-header {
            background: white;
            padding: 30px;
            border-radius: var(--radius);
            box-shadow: var(--shadow-light);
            margin-bottom: 30px;
            border-left: 5px solid var(--accent);
            text-align: center;
        }

        .page-title {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
            margin-bottom: 10px;
        }

        .page-title i {
            color: var(--accent);
            font-size: 32px;
            background: rgba(184, 134, 11, 0.1);
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .page-title h2 {
            font-size: 28px;
            font-weight: 700;
            color: var(--primary);
        }

        .page-subtitle {
            color: var(--text-light);
            font-size: 16px;
            margin-bottom: 5px;
        }

        /* ===== FORM CONTAINER ===== */
        .form-container {
            background: white;
            padding: 40px;
            border-radius: var(--radius);
            box-shadow: var(--shadow-light);
            max-width: 800px;
            margin: 0 auto;
        }

        /* ===== FORM STYLES ===== */
        .form-section {
            margin-bottom: 35px;
            padding-bottom: 25px;
            border-bottom: 1px solid var(--border);
        }

        .form-section:last-child {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }

        .section-header {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 20px;
        }

        .section-icon {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, var(--accent) 0%, var(--accent-light) 100%);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 18px;
        }

        .section-title {
            font-size: 20px;
            color: var(--primary);
            font-weight: 600;
        }

        .section-subtitle {
            font-size: 14px;
            color: var(--text-light);
            margin-top: 5px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 25px;
        }

        @media (max-width: 768px) {
            .form-grid {
                grid-template-columns: 1fr;
            }
        }

        .form-group {
            margin-bottom: 25px;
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

        .required::after {
            content: " *";
            color: var(--danger);
            font-weight: bold;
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

        .form-control::placeholder {
            color: var(--text-lighter);
        }

        textarea.form-control {
            min-height: 100px;
            resize: vertical;
            line-height: 1.5;
        }

        select.form-control {
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='%231E3A5F' viewBox='0 0 16 16'%3E%3Cpath d='M7.247 11.14 2.451 5.658C1.885 5.013 2.345 4 3.204 4h9.592a1 1 0 0 1 .753 1.659l-4.796 5.48a1 1 0 0 1-1.506 0z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 18px center;
            background-size: 16px;
            cursor: pointer;
        }

        /* ===== FILE UPLOAD ===== */
        .file-upload-container {
            border: 2px dashed var(--border);
            border-radius: var(--radius-sm);
            padding: 30px;
            text-align: center;
            transition: all 0.3s ease;
            background: #f9fafb;
        }

        .file-upload-container:hover {
            border-color: var(--accent);
            background: rgba(184, 134, 11, 0.05);
        }

        .upload-icon {
            font-size: 48px;
            color: var(--accent);
            margin-bottom: 15px;
        }

        .upload-text h4 {
            font-size: 18px;
            color: var(--primary);
            margin-bottom: 8px;
            font-weight: 600;
        }

        .upload-text p {
            color: var(--text-light);
            font-size: 14px;
            margin-bottom: 15px;
        }

        .upload-btn {
            background: white;
            color: var(--primary);
            border: 2px solid var(--border);
            padding: 12px 24px;
            border-radius: var(--radius-sm);
            font-family: 'Inter', sans-serif;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }

        .upload-btn:hover {
            background: var(--accent);
            color: white;
            border-color: var(--accent);
        }

        .file-input {
            display: none;
        }

        .file-preview {
            margin-top: 20px;
            display: none;
        }

        .file-preview.active {
            display: block;
        }

        .preview-image {
            max-width: 200px;
            max-height: 200px;
            border-radius: var(--radius-sm);
            border: 2px solid var(--border);
            object-fit: cover;
            margin-bottom: 10px;
        }

        .file-info {
            font-size: 14px;
            color: var(--text-light);
        }

        /* ===== BUTTONS ===== */
        .button-group {
            display: flex;
            gap: 15px;
            margin-top: 40px;
            padding-top: 30px;
            border-top: 1px solid var(--border);
        }

        @media (max-width: 576px) {
            .button-group {
                flex-direction: column;
            }
        }

        .btn {
            padding: 16px 30px;
            border-radius: var(--radius-sm);
            font-family: 'Inter', sans-serif;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            border: none;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            text-align: center;
            flex: 1;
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
            background: #f9fafb;
            border-color: var(--accent);
            color: var(--accent);
        }

        .btn-danger {
            background: white;
            color: var(--danger);
            border: 2px solid var(--border);
        }

        .btn-danger:hover {
            background: var(--danger);
            color: white;
            border-color: var(--danger);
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

        @media (max-width: 768px) {
            .main-content {
                padding: 20px;
            }
            
            .page-header,
            .form-container {
                padding: 25px;
            }
            
            .page-title {
                flex-direction: column;
                text-align: center;
                gap: 10px;
            }
            
            .page-title h2 {
                font-size: 24px;
            }
        }

        @media (max-width: 576px) {
            .page-header,
            .form-container {
                padding: 20px;
            }
            
            .form-section {
                padding-bottom: 20px;
                margin-bottom: 25px;
            }
            
            .section-title {
                font-size: 18px;
            }
            
            .btn {
                padding: 14px 20px;
                font-size: 15px;
            }
        }
    </style>
</head>
<body>
    <!-- MOBILE MENU BUTTON -->
    <button class="mobile-menu-btn" id="mobileMenuBtn">
        <i class="fas fa-bars"></i>
    </button>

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
                <a href="index.php?user=<?php echo $username; ?>&level=<?php echo $level; ?>" class="nav-link">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="barang_add.php?user=<?php echo $username; ?>&level=<?php echo $level; ?>" class="nav-link active">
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
            </li>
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
        <!-- PAGE HEADER -->
        <div class="page-header">
            <div class="page-title">
                <i class="fas fa-plus-circle"></i>
                <h2>Tambah Produk Baru</h2>
            </div>
            <p class="page-subtitle">Lengkapi form berikut untuk menambahkan produk fashion baru ke katalog Fashion Hub</p>
        </div>

        <!-- FORM CONTAINER -->
        <div class="form-container">
            <form name="form1" method="post" action="barang_aksi.php?user=<?php echo $username; ?>&level=<?php echo $level; ?>" enctype="multipart/form-data" id="productForm" onsubmit="return validateForm()">
                
                <!-- INFORMASI PRODUK -->
                <div class="form-section">
                    <div class="section-header">
                        <div class="section-icon">
                            <i class="fas fa-info-circle"></i>
                        </div>
                        <div>
                            <h3 class="section-title">Informasi Produk</h3>
                            <p class="section-subtitle">Detail dasar tentang produk fashion Anda</p>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label required">
                            <i class="fas fa-tag"></i>
                            Nama Produk
                        </label>
                        <input type="text" 
                               name="nama_barang" 
                               class="form-control" 
                               placeholder="Contoh: Jeans Slim Fit Premium" 
                               required 
                               maxlength="100"
                               id="productName">
                        <div class="error-message" id="nameError"></div>
                    </div>

                    <div class="form-grid">
                        <div class="form-group">
                            <label class="form-label required">
                                <i class="fas fa-money-bill-wave"></i>
                                Harga Produk
                            </label>
                            <!-- Gunakan type="number" tanpa min dan step -->
                            <input type="number" 
                                   name="harga_barang" 
                                   class="form-control" 
                                   placeholder="250000" 
                                   required 
                                   id="productPrice">
                            <div class="error-message" id="priceError"></div>
                        </div>

                        <div class="form-group">
                            <label class="form-label required">
                                <i class="fas fa-box"></i>
                                Stok Produk
                            </label>
                            <input type="number" 
                                   name="stok_barang" 
                                   class="form-control" 
                                   placeholder="50" 
                                   required 
                                   min="0"
                                   id="productStock">
                            <div class="error-message" id="stockError"></div>
                        </div>
                    </div>
                </div>

                <!-- SPESIFIKASI PRODUK -->
                <div class="form-section">
                    <div class="section-header">
                        <div class="section-icon">
                            <i class="fas fa-cogs"></i>
                        </div>
                        <div>
                            <h3 class="section-title">Spesifikasi Produk</h3>
                            <p class="section-subtitle">Detail teknis dan spesifikasi produk</p>
                        </div>
                    </div>
                    
                    <div class="form-grid">
                        <div class="form-group">
                            <label class="form-label required">
                                <i class="fas fa-tshirt"></i>
                                Bahan
                            </label>
                            <select name="bahan_barang" class="form-control" required id="productMaterial">
                                <option value="">Pilih Bahan</option>
                                <option value="Premium Denim">Premium Denim</option>
                                <option value="Stretch Denim">Stretch Denim</option>
                                <option value="Organic Cotton">Organic Cotton</option>
                                <option value="Linen">Linen</option>
                                <option value="Wool">Wool</option>
                                <option value="Silk">Silk</option>
                                <option value="Polyester">Polyester</option>
                                <option value="Cotton Blend">Cotton Blend</option>
                            </select>
                            <div class="error-message" id="materialError"></div>
                        </div>

                        <div class="form-group">
                            <label class="form-label required">
                                <i class="fas fa-ruler"></i>
                                Ukuran
                            </label>
                            <select name="ukuran_barang" class="form-control" required id="productSize">
                                <option value="">Pilih Ukuran</option>
                                <option value="XS">Extra Small (XS)</option>
                                <option value="S">Small (S)</option>
                                <option value="M">Medium (M)</option>
                                <option value="L">Large (L)</option>
                                <option value="XL">Extra Large (XL)</option>
                                <option value="XXL">Double XL (XXL)</option>
                                <option value="28-30">28-30 (Waist)</option>
                                <option value="32-34">32-34 (Waist)</option>
                                <option value="One Size">One Size</option>
                            </select>
                            <div class="error-message" id="sizeError"></div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-folder"></i>
                            Kategori
                        </label>
                        <select name="kategori_barang" class="form-control" id="productCategory">
                            <option value="">Pilih Kategori</option>
                            <option value="Pria">Fashion Pria</option>
                            <option value="Wanita">Fashion Wanita</option>
                            <option value="Anak">Fashion Anak</option>
                            <option value="Casual">Casual Wear</option>
                            <option value="Formal">Formal Wear</option>
                            <option value="Sport">Sport Wear</option>
                            <option value="Jeans">Jeans Collection</option>
                            <option value="T-Shirt">T-Shirt Collection</option>
                            <option value="Outerwear">Outerwear</option>
                            <option value="Accessories">Accessories</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-align-left"></i>
                            Deskripsi Produk
                        </label>
                        <textarea name="deskripsi_barang" 
                                  class="form-control" 
                                  placeholder="Deskripsikan produk fashion Anda secara detail (kualitas, fit, bahan, perawatan, dll.)" 
                                  maxlength="500"
                                  id="productDescription"></textarea>
                        <div class="char-counter" id="charCounter">0/500 karakter</div>
                    </div>
                </div>

                <!-- UPLOAD GAMBAR -->
                <div class="form-section">
                    <div class="section-header">
                        <div class="section-icon">
                            <i class="fas fa-camera"></i>
                        </div>
                        <div>
                            <h3 class="section-title">Gambar Produk</h3>
                            <p class="section-subtitle">Unggah foto produk yang menarik dan berkualitas</p>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label required">
                            <i class="fas fa-image"></i>
                            Gambar Produk
                        </label>
                        
                        <div class="file-upload-container" id="uploadContainer">
                            <div class="upload-icon">
                                <i class="fas fa-cloud-upload-alt"></i>
                            </div>
                            <div class="upload-text">
                                <h4>Seret & Lepas Gambar di Sini</h4>
                                <p>atau klik untuk memilih file</p>
                                <button type="button" class="upload-btn" id="uploadBtn">
                                    <i class="fas fa-folder-open"></i>
                                    Pilih Gambar
                                </button>
                            </div>
                            <input type="file" 
                                   name="gambar_barang" 
                                   class="file-input" 
                                   accept="image/*" 
                                   required
                                   id="productImage">
                            <div class="file-preview" id="filePreview">
                                <img src="" alt="Preview" class="preview-image" id="previewImage">
                                <div class="file-info" id="fileInfo"></div>
                            </div>
                        </div>
                        <div class="error-message" id="imageError"></div>
                        <small style="color: var(--text-light); font-size: 13px; display: block; margin-top: 8px;">
                            Format: JPG, PNG, GIF. Maksimal: 5MB. Rekomendasi: 800x800px
                        </small>
                    </div>
                </div>

                <!-- BUTTONS -->
                <div class="button-group">
                    <a href="index.php?user=<?php echo $username; ?>&level=<?php echo $level; ?>" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i>
                        Kembali ke Dashboard
                    </a>
                    
                    <button type="button" class="btn btn-danger" onclick="resetForm()">
                        <i class="fas fa-redo"></i>
                        Reset Form
                    </button>
                    
                    <button type="submit" name="button" class="btn btn-primary">
                        <i class="fas fa-save"></i>
                        Simpan Produk
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
    // Fungsi sederhana untuk mobile menu
    document.getElementById('mobileMenuBtn').addEventListener('click', function() {
        document.getElementById('sidebar').classList.toggle('active');
    });

    // Preview gambar
    document.getElementById('productImage').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            // Validasi tipe file
            const validTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
            if (!validTypes.includes(file.type)) {
                alert('Hanya file gambar (JPG, PNG, GIF) yang diperbolehkan');
                this.value = '';
                return;
            }
            
            // Validasi ukuran file (5MB max)
            const maxSize = 5 * 1024 * 1024;
            if (file.size > maxSize) {
                alert('Ukuran file maksimal 5MB');
                this.value = '';
                return;
            }
            
            // Tampilkan preview
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('previewImage').src = e.target.result;
                document.getElementById('filePreview').classList.add('active');
                
                const sizeInMB = (file.size / (1024 * 1024)).toFixed(2);
                document.getElementById('fileInfo').innerHTML = 
                    `<strong>${file.name}</strong><br>${(file.type.split('/')[1]).toUpperCase()} | ${sizeInMB} MB`;
            };
            reader.readAsDataURL(file);
        }
    });

    // Upload button click
    document.getElementById('uploadBtn').addEventListener('click', function() {
        document.getElementById('productImage').click();
    });

    // Counter karakter untuk deskripsi
    document.getElementById('productDescription').addEventListener('input', function() {
        const length = this.value.length;
        document.getElementById('charCounter').textContent = `${length}/500 karakter`;
    });

    // Validasi form sederhana
    function validateForm() {
        let isValid = true;
        
        // Reset error messages
        const errorElements = document.querySelectorAll('.error-message');
        errorElements.forEach(el => el.innerHTML = '');
        
        // Validasi nama produk
        const productName = document.getElementById('productName').value.trim();
        if (productName.length < 3) {
            document.getElementById('nameError').innerHTML = 'Nama produk minimal 3 karakter';
            isValid = false;
        }
        
        // Validasi harga
        const productPrice = document.getElementById('productPrice').value.trim();
        if (!productPrice || isNaN(productPrice) || parseInt(productPrice) <= 0) {
            document.getElementById('priceError').innerHTML = 'Harga harus angka yang valid dan lebih dari 0';
            isValid = false;
        }
        
        // Validasi stok
        const productStock = document.getElementById('productStock').value.trim();
        if (!productStock || isNaN(productStock) || parseInt(productStock) < 0) {
            document.getElementById('stockError').innerHTML = 'Stok harus angka yang valid dan tidak negatif';
            isValid = false;
        }
        
        // Validasi bahan
        const productMaterial = document.getElementById('productMaterial').value;
        if (!productMaterial) {
            document.getElementById('materialError').innerHTML = 'Pilih bahan produk';
            isValid = false;
        }
        
        // Validasi ukuran
        const productSize = document.getElementById('productSize').value;
        if (!productSize) {
            document.getElementById('sizeError').innerHTML = 'Pilih ukuran produk';
            isValid = false;
        }
        
        // Validasi gambar
        const productImage = document.getElementById('productImage').files.length;
        if (!productImage) {
            document.getElementById('imageError').innerHTML = 'Gambar produk harus diunggah';
            isValid = false;
        }
        
        if (!isValid) {
            alert('Silakan perbaiki data yang masih salah sebelum menyimpan.');
        }
        
        return isValid;
    }

    // Reset form
    function resetForm() {
        if (confirm('Apakah Anda yakin ingin mengosongkan semua field?')) {
            document.getElementById('productForm').reset();
            document.getElementById('filePreview').classList.remove('active');
            document.getElementById('previewImage').src = '';
            document.getElementById('fileInfo').innerHTML = '';
            document.getElementById('charCounter').textContent = '0/500 karakter';
            
            // Reset error messages
            const errorElements = document.querySelectorAll('.error-message');
            errorElements.forEach(el => el.innerHTML = '');
        }
    }

    // Close sidebar when clicking outside on mobile
    document.addEventListener('click', function(e) {
        const sidebar = document.getElementById('sidebar');
        const mobileBtn = document.getElementById('mobileMenuBtn');
        
        if (window.innerWidth <= 1200) {
            if (!sidebar.contains(e.target) && !mobileBtn.contains(e.target) && sidebar.classList.contains('active')) {
                sidebar.classList.remove('active');
            }
        }
    });
    </script>
</body>
</html>
<?php
// TRANSAKSI/index.php - DASHBOARD USER
session_start();

// Include koneksi dengan path yang benar
include 'koneksi.php';

// Cek login - ganti dengan session
if(!isset($_SESSION['user_id'])) {
    // Coba dari parameter URL jika ada
    if(isset($_GET['user']) && isset($_GET['level'])) {
        $username = $_GET['user'];
        $level = $_GET['level'];
        
        // Simpan ke session
        $_SESSION['username'] = $username;
        $_SESSION['level'] = $level;
        
        // Ambil id user
        $query = mysqli_query($koneksi, "SELECT id_login FROM login08 WHERE username='$username'");
        if($row = mysqli_fetch_assoc($query)) {
            $_SESSION['user_id'] = $row['id_login'];
        }
    } else {
        header("location: ../index.php?pesan=belum_login");
        exit();
    }
}

// Ambil data user dari session
$username = $_SESSION['username'];
$user_id = $_SESSION['user_id'];

// Ambil data user lengkap
$user_query = mysqli_query($koneksi, "SELECT * FROM login08 WHERE id_login='$user_id'");
$user_data = mysqli_fetch_assoc($user_query);

// Ambil jumlah item di keranjang
$keranjang_query = mysqli_query($koneksi, "SELECT SUM(jumlah) as total_items FROM keranjang08 WHERE id_login='$user_id'");
$keranjang_data = mysqli_fetch_assoc($keranjang_query);
$total_items = $keranjang_data['total_items'] ? $keranjang_data['total_items'] : 0;

// Ambil kategori unik
$kategori_query = mysqli_query($koneksi, "SELECT DISTINCT kategori_barang FROM barang08 WHERE kategori_barang IS NOT NULL AND kategori_barang != ''");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shop Collection - Fashion Hub</title>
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
        --success: #10B981;
        --warning: #F59E0B;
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
    }
    
    a {
        text-decoration: none;
        color: inherit;
    }
    
    /* ===== HEADER ===== */
    .site-header {
        background: var(--white);
        border-bottom: 1px solid var(--light-gray);
        position: sticky;
        top: 0;
        z-index: 1000;
        box-shadow: 0 2px 20px rgba(30, 58, 95, 0.08);
    }
    
    .header-content {
        max-width: 1400px;
        margin: 0 auto;
        padding: 15px 30px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    
    .brand-logo {
        display: flex;
        align-items: center;
        gap: 12px;
    }
    
    .logo-icon {
        font-size: 2rem;
        color: var(--accent);
    }
    
    .logo-text h1 {
        font-size: 1.4rem;
        font-weight: 700;
        color: var(--navy);
        letter-spacing: -0.5px;
    }
    
    .logo-text h1 span {
        color: var(--accent);
    }
    
    .logo-text p {
        font-size: 0.75rem;
        color: var(--taupe);
        margin-top: 2px;
        letter-spacing: 0.5px;
    }
    
    /* ===== USER NAVIGATION ===== */
    .user-nav {
        display: flex;
        align-items: center;
        gap: 20px;
    }
    
    .user-profile {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 8px 16px;
        background: rgba(184, 134, 11, 0.05);
        border-radius: 50px;
        transition: all 0.3s;
    }
    
    .user-profile:hover {
        background: rgba(184, 134, 11, 0.1);
    }
    
    .user-avatar {
        width: 40px;
        height: 40px;
        background: linear-gradient(135deg, var(--navy) 0%, #2C5282 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--white);
        font-weight: 600;
        font-size: 1.1rem;
        box-shadow: 0 4px 12px rgba(30, 58, 95, 0.15);
    }
    
    .user-details {
        line-height: 1.4;
    }
    
    .user-name {
        font-size: 0.9rem;
        font-weight: 600;
        color: var(--navy);
    }
    
    .user-status {
        font-size: 0.7rem;
        color: var(--accent);
        background: rgba(184, 134, 11, 0.1);
        padding: 2px 8px;
        border-radius: 10px;
        display: inline-block;
    }
    
    .nav-actions {
        display: flex;
        gap: 10px;
    }
    
    .nav-btn {
        padding: 10px 20px;
        border-radius: 50px;
        font-size: 0.85rem;
        font-weight: 500;
        display: flex;
        align-items: center;
        gap: 8px;
        transition: all 0.3s;
        border: none;
        cursor: pointer;
    }
    
    .cart-btn {
        background: var(--navy);
        color: var(--white);
        position: relative;
    }
    
    .cart-btn:hover {
        background: #152A45;
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(30, 58, 95, 0.2);
    }
    
    .cart-count {
        position: absolute;
        top: -8px;
        right: -8px;
        background: var(--accent);
        color: var(--white);
        width: 22px;
        height: 22px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.7rem;
        font-weight: 600;
        box-shadow: 0 2px 8px rgba(184, 134, 11, 0.3);
    }
    
    .logout-btn {
        background: var(--cream);
        color: var(--navy);
        border: 1px solid var(--light-gray);
    }
    
    .logout-btn:hover {
        background: var(--light-gray);
        border-color: var(--taupe);
    }
    
    /* ===== HERO SECTION ===== */
    .hero-section {
        background: linear-gradient(135deg, rgba(30, 58, 95, 0.9) 0%, rgba(44, 82, 130, 0.85) 100%),
                    url('banner1.jpeg') center/cover;
        color: var(--white);
        padding: 80px 30px;
        margin-bottom: 50px;
        text-align: center;
        position: relative;
        overflow: hidden;
    }
    
    .hero-content {
        max-width: 800px;
        margin: 0 auto;
        position: relative;
        z-index: 2;
    }
    
    .hero-title {
        font-size: 2.8rem;
        font-weight: 300;
        margin-bottom: 15px;
        letter-spacing: -0.5px;
    }
    
    .hero-title strong {
        font-weight: 600;
        color: var(--accent);
    }
    
    .hero-subtitle {
        font-size: 1.1rem;
        color: rgba(255, 255, 255, 0.85);
        margin-bottom: 25px;
        line-height: 1.6;
        max-width: 600px;
        margin-left: auto;
        margin-right: auto;
    }
    
    .hero-welcome {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        background: rgba(255, 255, 255, 0.1);
        padding: 10px 20px;
        border-radius: 50px;
        backdrop-filter: blur(10px);
        margin-bottom: 20px;
    }
    
    /* ===== MAIN CONTENT ===== */
    .main-content {
        max-width: 1400px;
        margin: 0 auto;
        padding: 0 30px 60px;
    }
    
    /* ===== CATEGORY FILTER ===== */
    .category-section {
        margin-bottom: 40px;
    }
    
    .section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }
    
    .section-title {
        font-size: 1.5rem;
        font-weight: 600;
        color: var(--navy);
        display: flex;
        align-items: center;
        gap: 10px;
    }
    
    .section-title i {
        color: var(--accent);
    }
    
    .category-tabs {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
    }
    
    .category-tab {
        padding: 10px 24px;
        background: var(--white);
        border: 1px solid var(--light-gray);
        border-radius: 50px;
        font-size: 0.9rem;
        font-weight: 500;
        color: var(--taupe);
        cursor: pointer;
        transition: all 0.3s;
    }
    
    .category-tab:hover {
        border-color: var(--accent);
        color: var(--accent);
    }
    
    .category-tab.active {
        background: var(--navy);
        color: var(--white);
        border-color: var(--navy);
    }
    
    /* ===== PRODUCT GRID ===== */
    .products-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 30px;
        margin-bottom: 60px;
    }
    
    .product-card {
        background: var(--white);
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 5px 20px var(--shadow);
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        position: relative;
    }
    
    .product-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(30, 58, 95, 0.15);
    }
    
    .product-badge {
        position: absolute;
        top: 15px;
        left: 15px;
        background: var(--accent);
        color: var(--white);
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 0.7rem;
        font-weight: 600;
        letter-spacing: 0.5px;
        z-index: 2;
        text-transform: uppercase;
    }
    
    .product-image-container {
        width: 100%;
        height: 220px;
        overflow: hidden;
        background: var(--cream);
        position: relative;
    }
    
    .product-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.6s cubic-bezier(0.215, 0.610, 0.355, 1);
    }
    
    .product-card:hover .product-image {
        transform: scale(1.08);
    }
    
    .product-overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(to top, rgba(30, 58, 95, 0.7), transparent);
        opacity: 0;
        transition: opacity 0.3s;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .product-card:hover .product-overlay {
        opacity: 1;
    }
    
    .quick-view-btn {
        background: var(--white);
        color: var(--navy);
        border: none;
        padding: 12px 24px;
        border-radius: 50px;
        font-weight: 500;
        cursor: pointer;
        opacity: 0;
        transform: translateY(20px);
        transition: all 0.3s 0.1s;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .product-card:hover .quick-view-btn {
        opacity: 1;
        transform: translateY(0);
    }
    
    .product-info {
        padding: 24px;
    }
    
    .product-header {
        margin-bottom: 12px;
    }
    
    .product-name {
        font-size: 1.1rem;
        font-weight: 600;
        color: var(--navy);
        margin-bottom: 8px;
        line-height: 1.4;
        height: 50px;
        overflow: hidden;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
    }
    
    .product-category {
        font-size: 0.8rem;
        color: var(--taupe);
        display: flex;
        align-items: center;
        gap: 5px;
        margin-bottom: 15px;
    }
    
    .product-price {
        font-size: 1.3rem;
        font-weight: 700;
        color: var(--accent);
        margin-bottom: 15px;
    }
    
    .product-meta {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        padding-bottom: 15px;
        border-bottom: 1px solid var(--light-gray);
    }
    
    .product-size {
        font-size: 0.85rem;
        color: var(--taupe);
        background: var(--cream);
        padding: 4px 12px;
        border-radius: 12px;
    }
    
    .stock-indicator {
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 0.8rem;
        font-weight: 500;
    }
    
    .stock-available { color: var(--success); }
    .stock-low { color: var(--warning); }
    .stock-empty { color: var(--error); }
    
    .product-description {
        font-size: 0.85rem;
        color: var(--taupe);
        line-height: 1.5;
        margin-bottom: 20px;
        height: 60px;
        overflow: hidden;
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
    }
    
    .product-actions {
        width: 100%;
    }
    
    .add-to-cart-btn {
        width: 100%;
        padding: 14px;
        background: var(--navy);
        color: var(--white);
        border: none;
        border-radius: 10px;
        font-size: 0.95rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        letter-spacing: 0.5px;
    }
    
    .add-to-cart-btn:hover {
        background: #152A45;
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(30, 58, 95, 0.2);
    }
    
    .add-to-cart-btn:disabled {
        background: var(--light-gray);
        color: var(--taupe);
        cursor: not-allowed;
        transform: none;
        box-shadow: none;
    }
    
    .add-to-cart-btn:disabled:hover {
        background: var(--light-gray);
        transform: none;
        box-shadow: none;
    }
    
    /* ===== NO PRODUCTS ===== */
    .no-products {
        grid-column: 1 / -1;
        text-align: center;
        padding: 60px 40px;
        background: var(--white);
        border-radius: 16px;
        border: 2px dashed var(--light-gray);
    }
    
    .no-products-icon {
        font-size: 3.5rem;
        color: var(--stone);
        margin-bottom: 20px;
        opacity: 0.5;
    }
    
    .no-products h3 {
        font-size: 1.3rem;
        color: var(--navy);
        margin-bottom: 10px;
        font-weight: 600;
    }
    
    .no-products p {
        color: var(--taupe);
        font-size: 0.95rem;
        max-width: 400px;
        margin: 0 auto;
    }
    
    /* ===== FOOTER ===== */
    .site-footer {
        background: var(--navy);
        color: var(--white);
        padding: 60px 30px 30px;
        margin-top: 80px;
    }
    
    .footer-content {
        max-width: 1400px;
        margin: 0 auto;
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 40px;
        margin-bottom: 40px;
    }
    
    .footer-section h4 {
        font-size: 1.1rem;
        font-weight: 600;
        margin-bottom: 20px;
        color: var(--accent);
    }
    
    .footer-links {
        list-style: none;
    }
    
    .footer-links li {
        margin-bottom: 10px;
    }
    
    .footer-links a {
        color: rgba(255, 255, 255, 0.7);
        font-size: 0.9rem;
        transition: all 0.3s;
    }
    
    .footer-links a:hover {
        color: var(--accent);
        padding-left: 5px;
    }
    
    .contact-info {
        font-size: 0.9rem;
        color: rgba(255, 255, 255, 0.7);
    }
    
    .contact-info i {
        color: var(--accent);
        margin-right: 10px;
        width: 20px;
    }
    
    .footer-bottom {
        text-align: center;
        padding-top: 30px;
        border-top: 1px solid rgba(255, 255, 255, 0.1);
        color: rgba(255, 255, 255, 0.5);
        font-size: 0.85rem;
    }
    
    /* ===== RESPONSIVE ===== */
    @media (max-width: 1024px) {
        .products-grid {
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
        }
    }
    
    @media (max-width: 768px) {
        .header-content {
            flex-direction: column;
            gap: 20px;
            text-align: center;
        }
        
        .user-nav {
            flex-direction: column;
            width: 100%;
        }
        
        .nav-actions {
            width: 100%;
        }
        
        .nav-btn {
            flex: 1;
            justify-content: center;
        }
        
        .hero-title {
            font-size: 2.2rem;
        }
        
        .section-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 15px;
        }
        
        .category-tabs {
            width: 100%;
            overflow-x: auto;
            padding-bottom: 10px;
        }
    }
    
    @media (max-width: 480px) {
        .products-grid {
            grid-template-columns: 1fr;
        }
        
        .hero-title {
            font-size: 1.8rem;
        }
        
        .header-content,
        .main-content {
            padding-left: 20px;
            padding-right: 20px;
        }
        
        .product-image-container {
            height: 180px;
        }
    }
    
    /* ===== ANIMATIONS ===== */
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    .product-card {
        animation: fadeIn 0.6s ease-out;
    }
    </style>
</head>
<body>
    <!-- SITE HEADER -->
    <header class="site-header">
        <div class="header-content">
            <div class="brand-logo">
                <div class="logo-icon">
                    <i class="fas fa-crown"></i>
                </div>
                <div class="logo-text">
                    <h1>FASHION<span>HUB</span></h1>
                    <p>Premium Fashion Destination</p>
                </div>
            </div>
            
            <div class="user-nav">
                <div class="user-profile">
                    <div class="user-avatar">
                        <?php echo strtoupper(substr($user_data['username'], 0, 1)); ?>
                    </div>
                    <div class="user-details">
                        <div class="user-name"><?php echo htmlspecialchars($user_data['username']); ?></div>
                        <div class="user-status">Premium Member</div>
                    </div>
                </div>
                
                <div class="nav-actions">
                    <a href="data_keranjang.php?user=<?php echo urlencode($username); ?>&level=<?php echo urlencode($_SESSION['level']); ?>" 
                       class="nav-btn cart-btn">
                        <i class="fas fa-shopping-bag"></i>
                        Cart
                        <?php if($total_items > 0): ?>
                        <span class="cart-count"><?php echo $total_items; ?></span>
                        <?php endif; ?>
                    </a>
                    
                    <a href="../index.php" class="nav-btn logout-btn">
                        <i class="fas fa-sign-out-alt"></i>
                        Logout
                    </a>
                </div>
            </div>
        </div>
    </header>

    <!-- HERO SECTION -->
    <section class="hero-section">
        <div class="hero-content">
            <div class="hero-welcome">
                <i class="fas fa-gem"></i>
                <span>Welcome back, <?php echo htmlspecialchars($user_data['username']); ?>!</span>
            </div>
            <h1 class="hero-title">Discover <strong>Premium Fashion</strong> Collection</h1>
            <p class="hero-subtitle">Explore our curated selection of high-quality jeans, crafted with premium materials and timeless designs for the modern individual.</p>
        </div>
    </section>

    <!-- MAIN CONTENT -->
    <main class="main-content">
        <!-- CATEGORY FILTER -->
        <section class="category-section">
            <div class="section-header">
                <h2 class="section-title">
                    <i class="fas fa-filter"></i>
                    Shop by Category
                </h2>
            </div>
            
            <div class="category-tabs">
                <button class="category-tab active" onclick="filterCategory('all')">
                    <i class="fas fa-th-large"></i>
                    All Products
                </button>
                <?php while($kategori = mysqli_fetch_assoc($kategori_query)): ?>
                <button class="category-tab" onclick="filterCategory('<?php echo htmlspecialchars($kategori['kategori_barang']); ?>')">
                    <i class="fas fa-tag"></i>
                    <?php echo htmlspecialchars($kategori['kategori_barang']); ?>
                </button>
                <?php endwhile; ?>
            </div>
        </section>

        <!-- PRODUCTS GRID -->
        <section class="products-section">
            <div class="section-header">
                <h2 class="section-title">
                    <i class="fas fa-star"></i>
                    Featured Collection
                </h2>
                <div class="product-count">
                    <span class="count-badge"><?php echo mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM barang08")); ?> Products</span>
                </div>
            </div>
            
            <div class="products-grid" id="productGrid">
                <?php
                // Reset pointer untuk query produk
                $sql = mysqli_query($koneksi, "SELECT * FROM barang08 ORDER BY id_barang DESC");
                
                if(mysqli_num_rows($sql) == 0): ?>
                    <div class="no-products">
                        <div class="no-products-icon">
                            <i class="fas fa-tshirt"></i>
                        </div>
                        <h3>No Products Available</h3>
                        <p>Our collection is currently being updated. Please check back soon for new arrivals.</p>
                    </div>
                <?php else: 
                    while ($product = mysqli_fetch_array($sql)): 
                        $stok = $product['stok_barang'];
                        $stok_class = $stok > 10 ? 'stock-available' : ($stok > 0 ? 'stock-low' : 'stock-empty');
                        $stok_text = $stok > 10 ? 'In Stock' : ($stok > 0 ? 'Low Stock' : 'Out of Stock');
                        
                        $deskripsi = $product['deskripsi_barang'] ? substr($product['deskripsi_barang'], 0, 120) . '...' : 'No description available';
                ?>
                    <div class="product-card" data-category="<?php echo $product['kategori_barang'] ? htmlspecialchars($product['kategori_barang']) : 'uncategorized'; ?>">
                        <?php if($product['kategori_barang']): ?>
                            <div class="product-badge"><?php echo htmlspecialchars($product['kategori_barang']); ?></div>
                        <?php endif; ?>
                        
                        <div class="product-image-container">
                            <?php if($product['gambar_barang']): ?>
                                <img src="../ADMIN/gambar/<?php echo htmlspecialchars($product['gambar_barang']); ?>" 
                                     class="product-image" 
                                     alt="<?php echo htmlspecialchars($product['nama_barang']); ?>"
                                     onerror="this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAwIiBoZWlnaHQ9IjIwMCIgdmlld0JveD0iMCAwIDIwMCAyMDAiIGZpbGw9Im5vbmUiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+PHJlY3Qgd2lkdGg9IjIwMCIgaGVpZ2h0PSIyMDAiIGZpbGw9IiNGM0Y0RjYiLz48dGV4dCB4PSI1MCUiIHk9IjUwJSIgZm9udC1mYW1pbHk9IkFyaWFsIiBmb250LXNpemU9IjE0IiBmaWxsPSIjOTk5OTk5IiB0ZXh0LWFuY2hvcj0ibWlkZGxlIiBkeT0iLjNlbSI+Tm8gSW1hZ2U8L3RleHQ+PC9zdmc+'">
                            <?php else: ?>
                                <div style="width:100%; height:100%; display:flex; align-items:center; justify-content:center; background:var(--cream);">
                                    <div style="text-align:center; color:var(--taupe);">
                                        <i class="fas fa-tshirt" style="font-size:48px; margin-bottom:10px; opacity:0.3;"></i>
                                        <div style="font-size:14px;">No Image</div>
                                    </div>
                                </div>
                            <?php endif; ?>
                            
                            <div class="product-overlay">
                                <button class="quick-view-btn" onclick="quickView(<?php echo $product['id_barang']; ?>)">
                                    <i class="fas fa-eye"></i>
                                    Quick View
                                </button>
                            </div>
                        </div>
                        
                        <div class="product-info">
                            <div class="product-header">
                                <h3 class="product-name" title="<?php echo htmlspecialchars($product['nama_barang']); ?>">
                                    <?php echo htmlspecialchars($product['nama_barang']); ?>
                                </h3>
                                <?php if($product['kategori_barang']): ?>
                                <div class="product-category">
                                    <i class="fas fa-tag"></i>
                                    <?php echo htmlspecialchars($product['kategori_barang']); ?>
                                </div>
                                <?php endif; ?>
                            </div>
                            
                            <div class="product-price">
                                Rp <?php echo number_format($product['harga_barang'], 0, ',', '.'); ?>
                            </div>
                            
                            <div class="product-meta">
                                <span class="product-size">
                                    <i class="fas fa-ruler"></i>
                                    Size: <?php echo $product['ukuran_barang'] ? htmlspecialchars($product['ukuran_barang']) : '-'; ?>
                                </span>
                                <span class="stock-indicator <?php echo $stok_class; ?>">
                                    <i class="fas fa-box"></i>
                                    <?php echo $stok_text; ?>
                                </span>
                            </div>
                            
                            <p class="product-description" title="<?php echo htmlspecialchars($product['deskripsi_barang']); ?>">
                                <?php echo htmlspecialchars($deskripsi); ?>
                            </p>
                            
                            <div class="product-actions">
                                <?php if($stok > 0): ?>
                                    <a href="pilih_barang.php?id=<?php echo $product['id_barang']; ?>&user=<?php echo urlencode($username); ?>&level=<?php echo urlencode($_SESSION['level']); ?>" 
                                       class="add-to-cart-btn" onclick="return confirmAddToCart()">
                                        <i class="fas fa-cart-plus"></i>
                                        Add to Cart
                                    </a>
                                <?php else: ?>
                                    <button class="add-to-cart-btn" disabled>
                                        <i class="fas fa-times-circle"></i>
                                        Out of Stock
                                    </button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endwhile; endif; ?>
            </div>
        </section>
    </main>

    <!-- FOOTER -->
    <footer class="site-footer">
        <div class="footer-content">
            <div class="footer-section">
                <h4>FASHION HUB</h4>
                <p style="color: rgba(255,255,255,0.7); font-size: 0.9rem; margin-bottom: 20px;">
                    Premium fashion destination offering curated collections of high-quality apparel and accessories.
                </p>
                <div class="contact-info">
                    <p><i class="fas fa-map-marker-alt"></i> 123 Fashion Street, Jakarta</p>
                    <p><i class="fas fa-phone"></i> +62 812 3456 7890</p>
                    <p><i class="fas fa-envelope"></i> support@fashionhub.com</p>
                </div>
            </div>
            
            <div class="footer-section">
                <h4>Quick Links</h4>
                <ul class="footer-links">
                    <li><a href="#">New Arrivals</a></li>
                    <li><a href="#">Best Sellers</a></li>
                    <li><a href="#">Men's Collection</a></li>
                    <li><a href="#">Women's Collection</a></li>
                    <li><a href="#">Accessories</a></li>
                </ul>
            </div>
            
            <div class="footer-section">
                <h4>Customer Service</h4>
                <ul class="footer-links">
                    <li><a href="#">Contact Us</a></li>
                    <li><a href="#">Shipping Policy</a></li>
                    <li><a href="#">Return & Exchange</a></li>
                    <li><a href="#">Size Guide</a></li>
                    <li><a href="#">FAQ</a></li>
                </ul>
            </div>
        </div>
        
        <div class="footer-bottom">
            <p>&copy; <?php echo date('Y'); ?> FASHION HUB. All rights reserved. | Designed with <i class="fas fa-heart" style="color: var(--accent);"></i></p>
        </div>
    </footer>

    <!-- JAVASCRIPT -->
    <script>
    // Filter products by category
    function filterCategory(category) {
        const tabs = document.querySelectorAll('.category-tab');
        tabs.forEach(tab => tab.classList.remove('active'));
        event.currentTarget.classList.add('active');
        
        const products = document.querySelectorAll('.product-card');
        products.forEach(product => {
            if(category === 'all' || product.dataset.category === category) {
                product.style.display = 'block';
                setTimeout(() => {
                    product.style.opacity = '1';
                    product.style.transform = 'translateY(0)';
                }, 10);
            } else {
                product.style.opacity = '0';
                product.style.transform = 'translateY(20px)';
                setTimeout(() => {
                    product.style.display = 'none';
                }, 300);
            }
        });
    }
    
    // Confirm add to cart
    function confirmAddToCart() {
        return confirm('Add this item to your shopping cart?');
    }
    
    // Quick view functionality (basic)
    function quickView(productId) {
        alert('Quick view feature for product ID: ' + productId + '\n\nThis would show detailed product information in a modal.');
    }
    
    // Cart count animation
    const cartBtn = document.querySelector('.cart-btn');
    if(cartBtn) {
        cartBtn.addEventListener('click', function(e) {
            const count = this.querySelector('.cart-count');
            if(count) {
                count.style.transform = 'scale(1.2)';
                setTimeout(() => {
                    count.style.transform = 'scale(1)';
                }, 300);
            }
        });
    }
    
    // Initialize product cards with staggered animation
    document.addEventListener('DOMContentLoaded', function() {
        const products = document.querySelectorAll('.product-card');
        products.forEach((product, index) => {
            product.style.animationDelay = `${index * 0.1}s`;
        });
    });
    </script>
</body>
</html>
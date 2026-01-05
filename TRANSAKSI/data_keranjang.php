<?php
// TRANSAKSI/data_keranjang.php
session_start();

// Include koneksi
include 'koneksi.php';

// Cek login via session atau parameter URL
if(!isset($_SESSION['user_id'])) {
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
        header("location: index.php?pesan=belum_login");
        exit();
    }
}

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];
$level = $_SESSION['level'];

// Ambil data user
$user_query = mysqli_query($koneksi, "SELECT * FROM login08 WHERE id_login='$user_id'");
$user_data = mysqli_fetch_assoc($user_query);

// Proses hapus item dari keranjang
if(isset($_GET['hapus'])) {
    $id_keranjang = $_GET['hapus'];
    
    $hapus_query = mysqli_query($koneksi, "DELETE FROM keranjang08 WHERE id_keranjang='$id_keranjang' AND id_login='$user_id'");
    
    if($hapus_query) {
        $success = "Item berhasil dihapus dari keranjang!";
    } else {
        $error = "Gagal menghapus item: " . mysqli_error($koneksi);
    }
    
    header("location: data_keranjang.php?user=$username&level=$level&pesan=item_dihapus");
    exit();
}

// Ambil data keranjang user
$sql = mysqli_query($koneksi, "
    SELECT 
        k.id_keranjang,
        k.id_barang,
        k.jumlah,
        k.subtotal,
        k.tanggal_tambah,
        b.nama_barang,
        b.harga_barang,
        b.stok_barang,
        b.gambar_barang,
        b.ukuran_barang,
        b.kategori_barang
    FROM keranjang08 k
    INNER JOIN barang08 b ON k.id_barang = b.id_barang
    WHERE k.id_login = '$user_id'
    ORDER BY k.tanggal_tambah DESC
");

// Hitung total keseluruhan
$total_query = mysqli_query($koneksi, "
    SELECT SUM(subtotal) as total_keranjang 
    FROM keranjang08 
    WHERE id_login = '$user_id'
");
$total_data = mysqli_fetch_assoc($total_query);
$total_keranjang = $total_data['total_keranjang'] ? $total_data['total_keranjang'] : 0;

// Hitung jumlah item
$jumlah_item_query = mysqli_query($koneksi, "
    SELECT SUM(jumlah) as total_items 
    FROM keranjang08 
    WHERE id_login = '$user_id'
");
$jumlah_item_data = mysqli_fetch_assoc($jumlah_item_query);
$total_items = $jumlah_item_data['total_items'] ? $jumlah_item_data['total_items'] : 0;

// Hitung jumlah item berbeda
$unique_items_query = mysqli_query($koneksi, "
    SELECT COUNT(DISTINCT id_barang) as unique_items 
    FROM keranjang08 
    WHERE id_login = '$user_id'
");
$unique_items_data = mysqli_fetch_assoc($unique_items_query);
$unique_items = $unique_items_data['unique_items'] ? $unique_items_data['unique_items'] : 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart - Fashion Hub</title>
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
        background-image: 
            radial-gradient(circle at 10% 20%, rgba(232, 229, 223, 0.1) 0%, transparent 20%),
            radial-gradient(circle at 90% 80%, rgba(184, 134, 11, 0.05) 0%, transparent 20%);
    }
    
    a {
        text-decoration: none;
        color: inherit;
    }
    
    /* ===== SITE HEADER ===== */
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
        font-size: 1.8rem;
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
    
    /* ===== USER NAV ===== */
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
    
    /* ===== NAV MENU ===== */
    .nav-menu {
        background: var(--navy);
        padding: 15px 30px;
    }
    
    .nav-menu-content {
        max-width: 1400px;
        margin: 0 auto;
        display: flex;
        gap: 10px;
    }
    
    .nav-btn {
        background: rgba(255, 255, 255, 0.1);
        color: var(--white);
        border: none;
        padding: 12px 24px;
        border-radius: 8px;
        font-size: 0.9rem;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.3s;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    
    .nav-btn:hover {
        background: rgba(255, 255, 255, 0.2);
        transform: translateY(-2px);
    }
    
    .nav-btn.active {
        background: var(--accent);
        color: var(--white);
    }
    
    .cart-count {
        background: var(--accent);
        color: var(--white);
        padding: 4px 10px;
        border-radius: 12px;
        font-size: 0.8rem;
        font-weight: 600;
        min-width: 24px;
        text-align: center;
        box-shadow: 0 2px 8px rgba(184, 134, 11, 0.3);
    }
    
    /* ===== MAIN CONTENT ===== */
    .main-content {
        max-width: 1400px;
        margin: 0 auto;
        padding: 30px;
        animation: fadeIn 0.6s ease-out;
    }
    
    /* ===== PAGE HEADER ===== */
    .page-header {
        margin-bottom: 30px;
        text-align: center;
    }
    
    .page-title {
        font-size: 2rem;
        font-weight: 600;
        color: var(--navy);
        margin-bottom: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 15px;
    }
    
    .page-subtitle {
        color: var(--taupe);
        font-size: 1rem;
        margin-bottom: 20px;
    }
    
    /* ===== MESSAGES ===== */
    .message-container {
        margin-bottom: 30px;
        animation: slideIn 0.5s ease-out;
    }
    
    .message {
        padding: 15px 20px;
        border-radius: 12px;
        font-size: 0.95rem;
        display: flex;
        align-items: center;
        gap: 12px;
        max-width: 800px;
        margin: 0 auto;
    }
    
    .message-success {
        background: rgba(16, 185, 129, 0.1);
        color: var(--success);
        border: 1px solid rgba(16, 185, 129, 0.2);
    }
    
    .message-error {
        background: rgba(220, 38, 38, 0.1);
        color: var(--error);
        border: 1px solid rgba(220, 38, 38, 0.2);
    }
    
    /* ===== CART OVERVIEW ===== */
    .cart-overview {
        background: var(--white);
        border-radius: 20px;
        padding: 25px;
        margin-bottom: 30px;
        box-shadow: 0 5px 25px var(--shadow);
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
    }
    
    .overview-card {
        background: var(--cream);
        padding: 20px;
        border-radius: 15px;
        border: 1px solid var(--light-gray);
        transition: all 0.3s;
    }
    
    .overview-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(30, 58, 95, 0.1);
        border-color: var(--accent);
    }
    
    .overview-icon {
        font-size: 1.8rem;
        color: var(--accent);
        margin-bottom: 15px;
    }
    
    .overview-label {
        font-size: 0.85rem;
        color: var(--taupe);
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 8px;
        font-weight: 500;
    }
    
    .overview-value {
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--navy);
    }
    
    .overview-sub {
        font-size: 0.9rem;
        color: var(--taupe);
        margin-top: 5px;
    }
    
    /* ===== CART CONTAINER ===== */
    .cart-container {
        background: var(--white);
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 5px 25px var(--shadow);
        margin-bottom: 40px;
    }
    
    /* ===== EMPTY CART ===== */
    .empty-cart {
        padding: 60px 40px;
        text-align: center;
    }
    
    .empty-cart-icon {
        font-size: 4rem;
        color: var(--stone);
        margin-bottom: 20px;
        opacity: 0.5;
    }
    
    .empty-cart h3 {
        font-size: 1.5rem;
        color: var(--navy);
        margin-bottom: 10px;
        font-weight: 600;
    }
    
    .empty-cart p {
        color: var(--taupe);
        margin-bottom: 25px;
        max-width: 400px;
        margin-left: auto;
        margin-right: auto;
    }
    
    .btn-shopping {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        background: var(--navy);
        color: var(--white);
        padding: 14px 28px;
        border-radius: 12px;
        font-weight: 600;
        transition: all 0.3s;
    }
    
    .btn-shopping:hover {
        background: #152A45;
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(30, 58, 95, 0.2);
    }
    
    /* ===== CART ITEMS ===== */
    .cart-items {
        padding: 0;
    }
    
    .cart-item {
        display: flex;
        padding: 25px;
        border-bottom: 1px solid var(--light-gray);
        transition: all 0.3s;
        align-items: flex-start;
    }
    
    .cart-item:hover {
        background: rgba(184, 134, 11, 0.02);
    }
    
    .cart-item-image {
        flex: 0 0 120px;
        margin-right: 25px;
    }
    
    .product-image {
        width: 120px;
        height: 120px;
        object-fit: cover;
        border-radius: 12px;
        border: 1px solid var(--light-gray);
        background: var(--cream);
        transition: transform 0.3s;
    }
    
    .cart-item:hover .product-image {
        transform: scale(1.05);
    }
    
    .cart-item-content {
        flex: 1;
    }
    
    .cart-item-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 15px;
    }
    
    .item-name {
        font-size: 1.2rem;
        font-weight: 600;
        color: var(--navy);
        margin-bottom: 8px;
    }
    
    .item-category {
        font-size: 0.85rem;
        color: var(--accent);
        background: rgba(184, 134, 11, 0.1);
        padding: 4px 12px;
        border-radius: 20px;
        display: inline-block;
        margin-bottom: 10px;
    }
    
    .item-meta {
        display: flex;
        gap: 15px;
        margin-bottom: 15px;
        font-size: 0.9rem;
        color: var(--taupe);
    }
    
    .item-meta span {
        display: flex;
        align-items: center;
        gap: 5px;
    }
    
    .item-price {
        font-size: 1.1rem;
        font-weight: 600;
        color: var(--navy);
        margin-bottom: 15px;
    }
    
    .price-unit {
        font-size: 0.9rem;
        color: var(--taupe);
        font-weight: 400;
    }
    
    /* ===== QUANTITY CONTROL ===== */
    .quantity-section {
        display: flex;
        align-items: center;
        gap: 20px;
        margin-bottom: 20px;
    }
    
    .quantity-label {
        font-size: 0.9rem;
        font-weight: 500;
        color: var(--navy);
    }
    
    .quantity-control {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    
    .qty-btn {
        width: 36px;
        height: 36px;
        border: 2px solid var(--accent);
        background: var(--white);
        color: var(--accent);
        border-radius: 10px;
        font-size: 1rem;
        font-weight: 600;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s;
    }
    
    .qty-btn:hover {
        background: var(--accent);
        color: var(--white);
        transform: translateY(-2px);
    }
    
    .qty-btn:disabled {
        border-color: var(--light-gray);
        color: var(--light-gray);
        cursor: not-allowed;
    }
    
    .qty-btn:disabled:hover {
        background: var(--white);
        color: var(--light-gray);
        transform: none;
    }
    
    .qty-input {
        width: 60px;
        text-align: center;
        padding: 8px;
        border: 2px solid var(--light-gray);
        border-radius: 10px;
        font-size: 1rem;
        font-weight: 600;
        color: var(--navy);
        transition: all 0.3s;
    }
    
    .qty-input:focus {
        outline: none;
        border-color: var(--accent);
        box-shadow: 0 0 0 3px rgba(184, 134, 11, 0.1);
    }
    
    /* ===== ITEM ACTIONS ===== */
    .item-actions {
        display: flex;
        gap: 10px;
        margin-top: 20px;
    }
    
    .action-btn {
        padding: 10px 20px;
        border-radius: 10px;
        font-size: 0.85rem;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.3s;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        border: none;
        text-decoration: none;
    }
    
    .btn-delete {
        background: rgba(220, 38, 38, 0.1);
        color: var(--error);
        border: 1px solid rgba(220, 38, 38, 0.2);
    }
    
    .btn-delete:hover {
        background: rgba(220, 38, 38, 0.2);
        color: var(--error);
        transform: translateY(-2px);
    }
    
    .btn-checkout {
        background: var(--navy);
        color: var(--white);
    }
    
    .btn-checkout:hover {
        background: #152A45;
        transform: translateY(-2px);
    }
    
    /* ===== ITEM TOTAL ===== */
    .item-total {
        flex: 0 0 200px;
        text-align: right;
        padding-left: 25px;
        border-left: 1px solid var(--light-gray);
    }
    
    .total-label {
        font-size: 0.9rem;
        color: var(--taupe);
        margin-bottom: 5px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .total-amount {
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--accent);
        margin-bottom: 15px;
    }
    
    .stock-info {
        font-size: 0.8rem;
        color: var(--taupe);
        display: flex;
        align-items: center;
        gap: 5px;
        justify-content: flex-end;
    }
    
    .stock-available { color: var(--success); }
    .stock-low { color: var(--warning); }
    .stock-empty { color: var(--error); }
    
    /* ===== CART SUMMARY ===== */
    .cart-summary {
        padding: 30px;
        background: var(--navy);
        color: var(--white);
        border-radius: 20px;
        margin-top: 40px;
        box-shadow: 0 10px 30px rgba(30, 58, 95, 0.3);
    }
    
    .summary-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
        padding-bottom: 20px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }
    
    .summary-title {
        font-size: 1.3rem;
        font-weight: 600;
    }
    
    .summary-total {
        font-size: 2rem;
        font-weight: 700;
        color: var(--accent);
    }
    
    .summary-details {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }
    
    .summary-row {
        display: flex;
        justify-content: space-between;
        padding: 10px 0;
        border-bottom: 1px dashed rgba(255, 255, 255, 0.1);
        font-size: 0.95rem;
    }
    
    .summary-row:last-child {
        border-bottom: none;
        font-weight: 600;
        font-size: 1.1rem;
        color: var(--accent);
        padding-top: 15px;
        margin-top: 10px;
    }
    
    .summary-actions {
        display: flex;
        gap: 15px;
        justify-content: space-between;
    }
    
    .btn-secondary {
        background: rgba(255, 255, 255, 0.1);
        color: var(--white);
        border: 1px solid rgba(255, 255, 255, 0.2);
        padding: 14px 28px;
        border-radius: 12px;
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        gap: 10px;
        transition: all 0.3s;
    }
    
    .btn-secondary:hover {
        background: rgba(255, 255, 255, 0.2);
        transform: translateY(-2px);
    }
    
    .btn-primary {
        background: var(--accent);
        color: var(--white);
        border: none;
        padding: 14px 32px;
        border-radius: 12px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 10px;
        transition: all 0.3s;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .btn-primary:hover {
        background: #9c7510;
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(184, 134, 11, 0.3);
    }
    
    .btn-primary:disabled {
        background: var(--light-gray);
        color: var(--taupe);
        cursor: not-allowed;
        transform: none;
        box-shadow: none;
    }
    
    .btn-primary:disabled:hover {
        background: var(--light-gray);
        transform: none;
        box-shadow: none;
    }
    
    /* ===== ANIMATIONS ===== */
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    @keyframes slideIn {
        from { opacity: 0; transform: translateX(-20px); }
        to { opacity: 1; transform: translateX(0); }
    }
    
    @keyframes pulse {
        0% { transform: scale(1); }
        50% { transform: scale(1.05); }
        100% { transform: scale(1); }
    }
    
    /* ===== RESPONSIVE ===== */
    @media (max-width: 992px) {
        .cart-item {
            flex-direction: column;
        }
        
        .cart-item-image {
            flex: none;
            margin-right: 0;
            margin-bottom: 20px;
            width: 100%;
            text-align: center;
        }
        
        .product-image {
            width: 200px;
            height: 200px;
            margin: 0 auto;
        }
        
        .item-total {
            flex: none;
            text-align: left;
            padding-left: 0;
            border-left: none;
            border-top: 1px solid var(--light-gray);
            padding-top: 20px;
            margin-top: 20px;
            width: 100%;
        }
        
        .summary-actions {
            flex-direction: column;
        }
    }
    
    @media (max-width: 768px) {
        .header-content {
            flex-direction: column;
            gap: 20px;
            text-align: center;
        }
        
        .nav-menu-content {
            flex-direction: column;
        }
        
        .main-content {
            padding: 20px;
        }
        
        .cart-overview {
            grid-template-columns: 1fr;
        }
        
        .cart-item-header {
            flex-direction: column;
            gap: 15px;
        }
        
        .item-meta {
            flex-wrap: wrap;
        }
        
        .quantity-section {
            flex-direction: column;
            align-items: flex-start;
        }
        
        .summary-header {
            flex-direction: column;
            gap: 15px;
            text-align: center;
        }
    }
    
    @media (max-width: 480px) {
        .header-content,
        .nav-menu {
            padding: 15px;
        }
        
        .page-title {
            font-size: 1.5rem;
        }
        
        .product-image {
            width: 150px;
            height: 150px;
        }
        
        .item-actions {
            flex-direction: column;
        }
        
        .action-btn {
            width: 100%;
            justify-content: center;
        }
    }
    </style>
</head>
<body>
    <!-- SITE HEADER -->
    <header class="site-header">
        <div class="header-content">
            <div class="brand-logo">
                <div class="logo-icon">
                    <i class="fas fa-shopping-bag"></i>
                </div>
                <div class="logo-text">
                    <h1>FASHION<span>HUB</span></h1>
                </div>
            </div>
            
            <div class="user-nav">
                <div class="user-profile">
                    <div class="user-avatar">
                        <?php echo strtoupper(substr($user_data['username'], 0, 1)); ?>
                    </div>
                    <div class="user-details">
                        <div class="user-name"><?php echo htmlspecialchars($user_data['username']); ?></div>
                        <div class="user-status">Shopping Cart</div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- NAV MENU -->
        <nav class="nav-menu">
            <div class="nav-menu-content">
                <a href="index.php?user=<?php echo urlencode($username); ?>&level=<?php echo urlencode($level); ?>" class="nav-btn">
                    <i class="fas fa-home"></i>
                    Home
                </a>
                <a href="data_keranjang.php?user=<?php echo urlencode($username); ?>&level=<?php echo urlencode($level); ?>" class="nav-btn active">
                    <i class="fas fa-shopping-cart"></i>
                    My Cart
                    <span class="cart-count"><?php echo $total_items; ?></span>
                </a>
            </div>
        </nav>
    </header>

    <!-- MAIN CONTENT -->
    <main class="main-content">
        <!-- PAGE HEADER -->
        <div class="page-header">
            <h1 class="page-title">
                <i class="fas fa-shopping-cart"></i>
                Shopping Cart
            </h1>
            <p class="page-subtitle">Review and manage your selected items</p>
        </div>

        <!-- MESSAGES -->
        <div class="message-container">
            <?php if(isset($_GET['pesan']) && $_GET['pesan'] == 'item_dihapus'): ?>
                <div class="message message-success">
                    <i class="fas fa-check-circle"></i>
                    <span>Item successfully removed from your cart!</span>
                </div>
            <?php endif; ?>
            
            <?php if(isset($error)): ?>
                <div class="message message-error">
                    <i class="fas fa-exclamation-circle"></i>
                    <span><?php echo $error; ?></span>
                </div>
            <?php endif; ?>
        </div>

        <!-- CART OVERVIEW -->
        <div class="cart-overview">
            <div class="overview-card">
                <div class="overview-icon">
                    <i class="fas fa-box"></i>
                </div>
                <div class="overview-label">Items in Cart</div>
                <div class="overview-value"><?php echo $total_items; ?></div>
                <div class="overview-sub"><?php echo $unique_items; ?> different products</div>
            </div>
            
            <div class="overview-card">
                <div class="overview-icon">
                    <i class="fas fa-calculator"></i>
                </div>
                <div class="overview-label">Cart Total</div>
                <div class="overview-value">Rp <?php echo number_format($total_keranjang, 0, ',', '.'); ?></div>
                <div class="overview-sub">Before shipping & taxes</div>
            </div>
            
            <div class="overview-card">
                <div class="overview-icon">
                    <i class="fas fa-truck"></i>
                </div>
                <div class="overview-label">Delivery</div>
                <div class="overview-value">Free</div>
                <div class="overview-sub">For orders over Rp 500.000</div>
            </div>
            
            <div class="overview-card">
                <div class="overview-icon">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <div class="overview-label">Secure Checkout</div>
                <div class="overview-value">100% Safe</div>
                <div class="overview-sub">SSL encrypted payment</div>
            </div>
        </div>

        <!-- CART CONTAINER -->
        <div class="cart-container">
            <?php if(mysqli_num_rows($sql) == 0): ?>
                <!-- EMPTY CART -->
                <div class="empty-cart">
                    <div class="empty-cart-icon">
                        <i class="fas fa-shopping-cart"></i>
                    </div>
                    <h3>Your Shopping Cart is Empty</h3>
                    <p>Looks like you haven't added any products to your cart yet. Start shopping to find amazing fashion items!</p>
                    <a href="index.php?user=<?php echo urlencode($username); ?>&level=<?php echo urlencode($level); ?>" class="btn-shopping">
                        <i class="fas fa-store"></i>
                        Start Shopping
                    </a>
                </div>
            <?php else: ?>
                <!-- CART ITEMS -->
                <div class="cart-items">
                    <?php 
                    $no = 1;
                    while ($item = mysqli_fetch_array($sql)) { 
                        $stok = $item['stok_barang'];
                        $stok_class = $stok > 10 ? 'stock-available' : ($stok > 0 ? 'stock-low' : 'stock-empty');
                        $stok_icon = $stok > 10 ? 'fa-check-circle' : ($stok > 0 ? 'fa-exclamation-circle' : 'fa-times-circle');
                        $stok_text = $stok > 10 ? 'In Stock' : ($stok > 0 ? 'Low Stock' : 'Out of Stock');
                    ?>
                    <div class="cart-item" data-item-id="<?php echo $item['id_keranjang']; ?>">
                        <!-- PRODUCT IMAGE -->
                        <div class="cart-item-image">
                            <?php if($item['gambar_barang']): ?>
                                <img src="../ADMIN/gambar/<?php echo htmlspecialchars($item['gambar_barang']); ?>" 
                                     class="product-image" 
                                     alt="<?php echo htmlspecialchars($item['nama_barang']); ?>"
                                     onerror="this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMTIwIiBoZWlnaHQ9IjEyMCIgdmlld0JveD0iMCAwIDEyMCAxMjAiIGZpbGw9Im5vbmUiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+PHJlY3Qgd2lkdGg9IjEyMCIgaGVpZ2h0PSIxMjAiIGZpbGw9IiNGM0Y0RjYiLz48dGV4dCB4PSI1MCUiIHk9IjUwJSIgZm9udC1mYW1pbHk9IkFyaWFsIiBmb250LXNpemU9IjEyIiBmaWxsPSIjOTk5OTk5IiB0ZXh0LWFuY2hvcj0ibWlkZGxlIiBkeT0iLjNlbSI+Tm8gSW1hZ2U8L3RleHQ+PC9zdmc+'">
                            <?php else: ?>
                                <div style="width:120px; height:120px; display:flex; align-items:center; justify-content:center; background:var(--cream); border-radius:12px; border:1px solid var(--light-gray); margin:0 auto;">
                                    <i class="fas fa-tshirt" style="font-size:48px; color:var(--stone);"></i>
                                </div>
                            <?php endif; ?>
                        </div>
                        
                        <!-- PRODUCT INFO -->
                        <div class="cart-item-content">
                            <div class="cart-item-header">
                                <div>
                                    <h3 class="item-name"><?php echo htmlspecialchars($item['nama_barang']); ?></h3>
                                    <?php if($item['kategori_barang']): ?>
                                        <div class="item-category"><?php echo htmlspecialchars($item['kategori_barang']); ?></div>
                                    <?php endif; ?>
                                </div>
                            </div>
                            
                            <div class="item-meta">
                                <?php if($item['ukuran_barang']): ?>
                                    <span>
                                        <i class="fas fa-ruler"></i>
                                        Size: <?php echo htmlspecialchars($item['ukuran_barang']); ?>
                                    </span>
                                <?php endif; ?>
                                <span>
                                    <i class="fas fa-box"></i>
                                    Stock: <?php echo $item['stok_barang']; ?>
                                </span>
                                <span>
                                    <i class="fas fa-calendar"></i>
                                    Added: <?php echo date('d M Y', strtotime($item['tanggal_tambah'])); ?>
                                </span>
                            </div>
                            
                            <div class="item-price">
                                Unit Price: <span class="price-unit">Rp <?php echo number_format($item['harga_barang'], 0, ',', '.'); ?></span>
                            </div>
                            
                            <!-- QUANTITY CONTROL -->
                            <div class="quantity-section">
                                <div class="quantity-label">Quantity:</div>
                                <div class="quantity-control">
                                    <button type="button" 
                                            class="qty-btn" 
                                            onclick="updateQuantity(<?php echo $item['id_keranjang']; ?>, -1)"
                                            <?php echo $item['jumlah'] <= 1 ? 'disabled' : ''; ?>>
                                        <i class="fas fa-minus"></i>
                                    </button>
                                    
                                    <input type="number" 
                                           id="qty_<?php echo $item['id_keranjang']; ?>" 
                                           name="jumlah" 
                                           value="<?php echo $item['jumlah']; ?>" 
                                           min="1" 
                                           max="<?php echo $item['stok_barang']; ?>" 
                                           class="qty-input"
                                           onchange="manualUpdateQuantity(<?php echo $item['id_keranjang']; ?>, this.value)">
                                    
                                    <button type="button" 
                                            class="qty-btn" 
                                            onclick="updateQuantity(<?php echo $item['id_keranjang']; ?>, 1)"
                                            <?php echo $item['jumlah'] >= $item['stok_barang'] ? 'disabled' : ''; ?>>
                                        <i class="fas fa-plus"></i>
                                    </button>
                                </div>
                            </div>
                            
                            <!-- ACTIONS -->
                            <div class="item-actions">
                                <a href="keranjang_del.php?id=<?php echo $item['id_keranjang']; ?>&user=<?php echo urlencode($username); ?>&level=<?php echo urlencode($level); ?>" 
                                   class="action-btn btn-delete"
                                   onclick="return confirm('Remove this item from your cart?')">
                                    <i class="fas fa-trash"></i>
                                    Remove
                                </a>
                                
                                <a href="transaksi.php?id_barang=<?php echo $item['id_barang']; ?>&id_keranjang=<?php echo $item['id_keranjang']; ?>&user=<?php echo urlencode($username); ?>&level=<?php echo urlencode($level); ?>" 
                                   class="action-btn btn-checkout"
                                   onclick="return confirm('Proceed to checkout this item?')">
                                    <i class="fas fa-credit-card"></i>
                                    Checkout Item
                                </a>
                            </div>
                        </div>
                        
                        <!-- ITEM TOTAL -->
                        <div class="item-total">
                            <div class="total-label">Item Total</div>
                            <div class="total-amount" id="total_<?php echo $item['id_keranjang']; ?>">
                                Rp <?php echo number_format($item['subtotal'], 0, ',', '.'); ?>
                            </div>
                            <div class="stock-info <?php echo $stok_class; ?>">
                                <i class="fas <?php echo $stok_icon; ?>"></i>
                                <?php echo $stok_text; ?>
                            </div>
                        </div>
                    </div>
                    <?php 
                        $no++;
                    } 
                    ?>
                </div>
                
                <!-- CART SUMMARY -->
                <div class="cart-summary">
                    <div class="summary-header">
                        <div class="summary-title">Order Summary</div>
                        <div class="summary-total">Rp <?php echo number_format($total_keranjang, 0, ',', '.'); ?></div>
                    </div>
                    
                    <div class="summary-details">
                        <div>
                            <div class="summary-row">
                                <span>Subtotal</span>
                                <span>Rp <?php echo number_format($total_keranjang, 0, ',', '.'); ?></span>
                            </div>
                            <div class="summary-row">
                                <span>Shipping</span>
                                <span>Calculated at checkout</span>
                            </div>
                            <div class="summary-row">
                                <span>Estimated Tax</span>
                                <span>Rp 0</span>
                            </div>
                            <div class="summary-row">
                                <span>Order Total</span>
                                <span>Rp <?php echo number_format($total_keranjang, 0, ',', '.'); ?></span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="summary-actions">
                        <a href="index.php?user=<?php echo urlencode($username); ?>&level=<?php echo urlencode($level); ?>" 
                           class="btn-secondary">
                            <i class="fas fa-arrow-left"></i>
                            Continue Shopping
                        </a>
                        
                        <a href="transaksi.php?checkout_all=1&user=<?php echo urlencode($username); ?>&level=<?php echo urlencode($level); ?>" 
                           class="btn-primary"
                           onclick="return confirm('Proceed to checkout all items in your cart?')">
                            <i class="fas fa-lock"></i>
                            Secure Checkout
                        </a>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <!-- JAVASCRIPT -->
    <script>
    // Unit price mapping
    const itemPrices = {
        <?php 
        mysqli_data_seek($sql, 0); // Reset pointer
        while ($item = mysqli_fetch_array($sql)) {
            echo $item['id_keranjang'] . ": " . $item['harga_barang'] . ",";
        }
        ?>
    };
    
    // Update quantity with AJAX-like behavior
    function updateQuantity(itemId, change) {
        const input = document.getElementById('qty_' + itemId);
        let currentValue = parseInt(input.value);
        const maxValue = parseInt(input.max);
        const minValue = parseInt(input.min);
        
        let newValue = currentValue + change;
        
        if (newValue < minValue) newValue = minValue;
        if (newValue > maxValue) newValue = maxValue;
        
        input.value = newValue;
        updateItemTotal(itemId, newValue);
        updateButtonStates(itemId, newValue);
        
        // Add animation
        const btn = event.currentTarget;
        btn.style.animation = 'pulse 0.3s ease';
        setTimeout(() => {
            btn.style.animation = '';
        }, 300);
    }
    
    // Manual quantity update
    function manualUpdateQuantity(itemId, value) {
        const input = document.getElementById('qty_' + itemId);
        let newValue = parseInt(value);
        const maxValue = parseInt(input.max);
        const minValue = parseInt(input.min);
        
        if (isNaN(newValue) || newValue < minValue) {
            newValue = minValue;
            input.value = minValue;
        } else if (newValue > maxValue) {
            newValue = maxValue;
            input.value = maxValue;
        }
        
        updateItemTotal(itemId, newValue);
        updateButtonStates(itemId, newValue);
    }
    
    // Update item total price
    function updateItemTotal(itemId, quantity) {
        const unitPrice = itemPrices[itemId];
        const total = unitPrice * quantity;
        
        const totalElement = document.getElementById('total_' + itemId);
        totalElement.textContent = 'Rp ' + formatNumber(total);
        
        // Update cart total (this would require server-side update in real app)
        // For now, we'll just show a message
        showTempMessage('Update quantity in cart to see new total', 'info');
    }
    
    // Update button states
    function updateButtonStates(itemId, quantity) {
        const input = document.getElementById('qty_' + itemId);
        const maxValue = parseInt(input.max);
        const minValue = parseInt(input.min);
        
        // Find buttons for this item (simplified approach)
        const decreaseBtn = event ? event.currentTarget.parentElement.querySelector('.qty-btn:first-child') : null;
        const increaseBtn = event ? event.currentTarget.parentElement.querySelector('.qty-btn:last-child') : null;
        
        if (decreaseBtn) decreaseBtn.disabled = quantity <= minValue;
        if (increaseBtn) increaseBtn.disabled = quantity >= maxValue;
    }
    
    // Format number with thousand separators
    function formatNumber(num) {
        return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
    }
    
    // Show temporary message
    function showTempMessage(message, type = 'info') {
        const messageContainer = document.querySelector('.message-container');
        
        const messageDiv = document.createElement('div');
        messageDiv.className = `message message-${type}`;
        messageDiv.innerHTML = `
            <i class="fas fa-info-circle"></i>
            <span>${message}</span>
        `;
        
        // Remove any existing temp messages
        const existingTemp = messageContainer.querySelector('.temp-message');
        if (existingTemp) existingTemp.remove();
        
        messageDiv.classList.add('temp-message');
        messageContainer.appendChild(messageDiv);
        
        // Remove after 3 seconds
        setTimeout(() => {
            messageDiv.style.opacity = '0';
            messageDiv.style.transform = 'translateX(-20px)';
            setTimeout(() => {
                messageDiv.remove();
            }, 300);
        }, 3000);
    }
    
    // Cart item hover effects
    document.addEventListener('DOMContentLoaded', function() {
        const cartItems = document.querySelectorAll('.cart-item');
        cartItems.forEach((item, index) => {
            item.style.animationDelay = `${index * 0.1}s`;
            
            // Add click effect
            item.addEventListener('click', function(e) {
                if (!e.target.closest('.action-btn') && !e.target.closest('.qty-btn') && !e.target.closest('.qty-input')) {
                    this.style.transform = 'scale(0.99)';
                    setTimeout(() => {
                        this.style.transform = '';
                    }, 200);
                }
            });
        });
        
        // Initialize button states
        cartItems.forEach(item => {
            const itemId = item.dataset.itemId;
            const input = item.querySelector('.qty-input');
            if (input && itemId) {
                updateButtonStates(itemId, parseInt(input.value));
            }
        });
    });
    
    // Keyboard shortcuts
    document.addEventListener('keydown', function(e) {
        // Ctrl + U to update all quantities
        if (e.ctrlKey && e.key === 'u') {
            e.preventDefault();
            showTempMessage('Update feature would sync quantities with server', 'info');
        }
        
        // Escape to clear messages
        if (e.key === 'Escape') {
            const messages = document.querySelectorAll('.temp-message');
            messages.forEach(msg => msg.remove());
        }
    });
    </script>
</body>
</html>
<?php
// TRANSAKSI/transaksi.php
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

// Cek apakah checkout semua atau per item
$checkout_all = isset($_GET['checkout_all']) && $_GET['checkout_all'] == 1;
$id_keranjang = isset($_GET['id_keranjang']) ? $_GET['id_keranjang'] : null;
$id_barang = isset($_GET['id_barang']) ? $_GET['id_barang'] : null;

// Proses checkout jika form disubmit
if(isset($_POST['btn_checkout'])) {
    $nama_penerima = $_POST['nama_penerima'];
    $alamat_pengiriman = $_POST['alamat_pengiriman'];
    $no_hp_penerima = $_POST['no_hp_penerima'];
    $metode_pembayaran = $_POST['metode_pembayaran'];
    $catatan = $_POST['catatan'];
    
    // Validasi input
    if(empty($nama_penerima) || empty($alamat_pengiriman) || empty($no_hp_penerima)) {
        $error = "Harap lengkapi semua data pengiriman!";
    } else {
        // Mulai transaksi database
        mysqli_begin_transaction($koneksi);
        
        try {
            // Ambil data keranjang yang akan di-checkout
            if($checkout_all) {
                // Ambil semua item di keranjang user - PERBAIKAN: tambah gambar_barang
                $keranjang_query = mysqli_query($koneksi, "
                    SELECT k.*, b.nama_barang, b.harga_barang, b.stok_barang, b.gambar_barang
                    FROM keranjang08 k 
                    INNER JOIN barang08 b ON k.id_barang = b.id_barang 
                    WHERE k.id_login = '$user_id'
                ");
            } else {
                // Ambil item tertentu - PERBAIKAN: tambah gambar_barang
                $keranjang_query = mysqli_query($koneksi, "
                    SELECT k.*, b.nama_barang, b.harga_barang, b.stok_barang, b.gambar_barang
                    FROM keranjang08 k 
                    INNER JOIN barang08 b ON k.id_barang = b.id_barang 
                    WHERE k.id_keranjang = '$id_keranjang' AND k.id_login = '$user_id'
                ");
            }
            
            if(mysqli_num_rows($keranjang_query) == 0) {
                throw new Exception("Tidak ada item untuk di-checkout!");
            }
            
            // Hitung total harga
            $total_harga = 0;
            $items_data = array();
            
            while($item = mysqli_fetch_assoc($keranjang_query)) {
                // Validasi stok
                if($item['jumlah'] > $item['stok_barang']) {
                    throw new Exception("Stok " . $item['nama_barang'] . " tidak cukup!");
                }
                
                $items_data[] = $item;
                $total_harga += $item['subtotal'];
            }
            
            // Insert ke tabel transaksi08
            $insert_transaksi = mysqli_query($koneksi, "
                INSERT INTO transaksi08 
                (id_login, total_harga, metode_pembayaran, nama_penerima, alamat_pengiriman, no_hp_penerima, catatan) 
                VALUES 
                ('$user_id', '$total_harga', '$metode_pembayaran', '$nama_penerima', '$alamat_pengiriman', '$no_hp_penerima', '$catatan')
            ");
            
            if(!$insert_transaksi) {
                throw new Exception("Gagal membuat transaksi!");
            }
            
            $id_transaksi = mysqli_insert_id($koneksi);
            
            // Insert ke detail_transaksi08 dan update stok
            foreach($items_data as $item) {
                // Insert ke detail_transaksi08
                $insert_detail = mysqli_query($koneksi, "
                    INSERT INTO detail_transaksi08 
                    (id_transaksi, id_barang, jumlah, harga_satuan, subtotal) 
                    VALUES 
                    ('$id_transaksi', '{$item['id_barang']}', '{$item['jumlah']}', '{$item['harga_barang']}', '{$item['subtotal']}')
                ");
                
                if(!$insert_detail) {
                    throw new Exception("Gagal menyimpan detail transaksi!");
                }
                
                // Update stok barang
                $stok_baru = $item['stok_barang'] - $item['jumlah'];
                $update_stok = mysqli_query($koneksi, "
                    UPDATE barang08 
                    SET stok_barang = '$stok_baru' 
                    WHERE id_barang = '{$item['id_barang']}'
                ");
                
                if(!$update_stok) {
                    throw new Exception("Gagal update stok barang!");
                }
                
                // Hapus dari keranjang
                $delete_keranjang = mysqli_query($koneksi, "
                    DELETE FROM keranjang08 
                    WHERE id_keranjang = '{$item['id_keranjang']}'
                ");
                
                if(!$delete_keranjang) {
                    throw new Exception("Gagal menghapus dari keranjang!");
                }
            }
            
            // Commit transaksi
            mysqli_commit($koneksi);
            
            // Redirect ke halaman hasil transaksi
            header("location: hasil_transaksi.php?id_transaksi=$id_transaksi&user=$username&level=$level");
            exit();
            
        } catch (Exception $e) {
            // Rollback jika ada error
            mysqli_rollback($koneksi);
            $error = $e->getMessage();
        }
    }
}

// Ambil data untuk ditampilkan di form - PERBAIKAN: tambah gambar_barang
if($checkout_all) {
    // Ambil semua item di keranjang
    $keranjang_query = mysqli_query($koneksi, "
        SELECT k.*, b.nama_barang, b.harga_barang, b.stok_barang, b.gambar_barang
        FROM keranjang08 k 
        INNER JOIN barang08 b ON k.id_barang = b.id_barang 
        WHERE k.id_login = '$user_id'
    ");
    $page_title = "Checkout Semua Item";
} else {
    // Ambil item tertentu
    $keranjang_query = mysqli_query($koneksi, "
        SELECT k.*, b.nama_barang, b.harga_barang, b.stok_barang, b.gambar_barang
        FROM keranjang08 k 
        INNER JOIN barang08 b ON k.id_barang = b.id_barang 
        WHERE k.id_keranjang = '$id_keranjang' AND k.id_login = '$user_id'
    ");
    $page_title = "Checkout Item";
}

// Hitung total
$total_harga = 0;
$items_count = 0;
$items_data = array();

while($item = mysqli_fetch_assoc($keranjang_query)) {
    $items_data[] = $item;
    $total_harga += $item['subtotal'];
    $items_count += $item['jumlah'];
}

// Reset pointer result
mysqli_data_seek($keranjang_query, 0);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - FASHION HUB</title>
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
            --error: #EF4444;
            --warning: #F59E0B;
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
            background-color: var(--secondary);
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

        /* ===== MAIN CONTENT ===== */
        .main-content {
            padding: 30px 0;
            min-height: calc(100vh - 120px);
        }

        /* ===== MESSAGES ===== */
        .message-container {
            margin-bottom: 25px;
        }

        .alert {
            padding: 16px 20px;
            border-radius: var(--radius-sm);
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 14px;
            font-weight: 500;
            animation: slideDown 0.3s ease;
        }

        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .alert-error {
            background-color: #FEE2E2;
            color: var(--error);
            border-left: 4px solid var(--error);
        }

        .alert i {
            font-size: 18px;
        }

        /* ===== PAGE HEADER ===== */
        .page-header {
            background: white;
            padding: 25px 30px;
            border-radius: var(--radius);
            box-shadow: var(--shadow-light);
            margin-bottom: 30px;
            border-left: 5px solid var(--accent);
        }

        .page-title {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 10px;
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
        }

        .highlight {
            color: var(--accent);
            font-weight: 700;
        }

        /* ===== CHECKOUT LAYOUT ===== */
        .checkout-layout {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 30px;
        }

        @media (max-width: 992px) {
            .checkout-layout {
                grid-template-columns: 1fr;
            }
        }

        /* ===== ORDER ITEMS ===== */
        .card {
            background: white;
            border-radius: var(--radius);
            box-shadow: var(--shadow-light);
            overflow: hidden;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow);
        }

        .card-header {
            padding: 20px 30px;
            border-bottom: 1px solid var(--border);
            background: linear-gradient(to right, #f9fafb, white);
        }

        .card-header h3 {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 20px;
            color: var(--primary);
            font-weight: 600;
        }

        .card-header i {
            color: var(--accent);
        }

        .card-body {
            padding: 25px 30px;
        }

        .items-list {
            max-height: 450px;
            overflow-y: auto;
            padding-right: 10px;
        }

        /* Custom Scrollbar */
        .items-list::-webkit-scrollbar {
            width: 6px;
        }

        .items-list::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }

        .items-list::-webkit-scrollbar-thumb {
            background: var(--accent);
            border-radius: 10px;
        }

        .order-item {
            display: flex;
            align-items: center;
            gap: 20px;
            padding: 20px 0;
            border-bottom: 1px solid var(--border);
            transition: all 0.3s ease;
        }

        .order-item:last-child {
            border-bottom: none;
        }

        .order-item:hover {
            background-color: #fafafa;
            border-radius: var(--radius-sm);
            padding: 20px 15px;
            margin: 0 -15px;
        }

        .item-image {
            width: 80px;
            height: 80px;
            border-radius: var(--radius-sm);
            object-fit: cover;
            border: 1px solid var(--border);
            background-color: #f9fafb;
            transition: all 0.3s ease;
        }

        .order-item:hover .item-image {
            transform: scale(1.05);
            border-color: var(--accent);
        }

        .item-details {
            flex: 1;
        }

        .item-name {
            font-size: 17px;
            font-weight: 600;
            color: var(--primary);
            margin-bottom: 8px;
        }

        .item-meta {
            display: flex;
            gap: 20px;
            font-size: 14px;
            color: var(--text-light);
            margin-bottom: 5px;
        }

        .item-meta span {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .item-quantity {
            font-size: 14px;
            color: var(--text);
            font-weight: 500;
        }

        .item-price {
            text-align: right;
            min-width: 120px;
        }

        .item-price-amount {
            font-size: 18px;
            font-weight: 700;
            color: var(--accent);
            margin-bottom: 5px;
        }

        .item-price-label {
            font-size: 12px;
            color: var(--text-lighter);
        }

        /* ===== ORDER SUMMARY ===== */
        .summary-item {
            display: flex;
            justify-content: space-between;
            padding: 15px 0;
            border-bottom: 1px dashed var(--border);
        }

        .summary-item:last-child {
            border-bottom: none;
        }

        .summary-label {
            font-size: 15px;
            color: var(--text-light);
        }

        .summary-value {
            font-size: 15px;
            font-weight: 500;
            color: var(--text);
        }

        .summary-total {
            margin-top: 20px;
            padding-top: 20px;
            border-top: 2px solid var(--border);
            font-size: 20px;
            font-weight: 700;
            color: var(--primary);
        }

        .summary-total .summary-value {
            font-size: 22px;
            color: var(--accent);
        }

        /* ===== CHECKOUT FORM ===== */
        .checkout-form {
            grid-column: 1 / -1;
            margin-top: 20px;
        }

        .form-row {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 25px;
            margin-bottom: 25px;
        }

        @media (max-width: 768px) {
            .form-row {
                grid-template-columns: 1fr;
                gap: 20px;
            }
        }

        .form-group {
            margin-bottom: 20px;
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
            font-size: 16px;
        }

        .required {
            color: var(--error);
        }

        .form-control, .form-select, .form-textarea {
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

        .form-control:focus, .form-select:focus, .form-textarea:focus {
            outline: none;
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(184, 134, 11, 0.1);
        }

        .form-textarea {
            min-height: 100px;
            resize: vertical;
        }

        .form-select {
            cursor: pointer;
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='%231E3A5F' viewBox='0 0 16 16'%3E%3Cpath d='M7.247 11.14 2.451 5.658C1.885 5.013 2.345 4 3.204 4h9.592a1 1 0 0 1 .753 1.659l-4.796 5.48a1 1 0 0 1-1.506 0z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 18px center;
            background-size: 16px;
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
        }

        .btn-primary {
            flex: 1;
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

        /* ===== EMPTY STATE ===== */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            background: white;
            border-radius: var(--radius);
            box-shadow: var(--shadow-light);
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
            max-width: 400px;
            margin-left: auto;
            margin-right: auto;
            line-height: 1.7;
        }

        /* ===== PAYMENT METHODS ===== */
        .payment-options {
            display: flex;
            gap: 15px;
            margin-top: 10px;
            flex-wrap: wrap;
        }

        .payment-option {
            flex: 1;
            min-width: 120px;
        }

        .payment-option input[type="radio"] {
            display: none;
        }

        .payment-option label {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
            padding: 15px;
            border: 2px solid var(--border);
            border-radius: var(--radius-sm);
            cursor: pointer;
            transition: all 0.3s ease;
            text-align: center;
            height: 100%;
        }

        .payment-option label:hover {
            border-color: var(--accent);
            background-color: rgba(184, 134, 11, 0.05);
        }

        .payment-option input[type="radio"]:checked + label {
            border-color: var(--accent);
            background-color: rgba(184, 134, 11, 0.1);
            color: var(--accent);
        }

        .payment-icon {
            font-size: 24px;
            color: var(--primary);
        }

        .payment-option input[type="radio"]:checked + label .payment-icon {
            color: var(--accent);
        }

        .payment-name {
            font-size: 14px;
            font-weight: 600;
        }

        /* ===== FOOTER ===== */
        .fashion-footer {
            text-align: center;
            padding: 25px 0;
            color: var(--text-light);
            font-size: 14px;
            border-top: 1px solid var(--border);
            margin-top: 40px;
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

        .footer-copyright {
            opacity: 0.8;
        }

        /* ===== LOADING OVERLAY ===== */
        .loading-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(30, 58, 95, 0.9);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            z-index: 9999;
            color: white;
            display: none;
        }

        .loading-spinner {
            width: 60px;
            height: 60px;
            border: 4px solid rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            border-top-color: var(--accent);
            animation: spin 1s linear infinite;
            margin-bottom: 20px;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 768px) {
            .container {
                padding: 0 15px;
            }
            
            .header-content {
                flex-direction: column;
                gap: 15px;
            }
            
            .user-profile {
                width: 100%;
                justify-content: center;
            }
            
            .page-title h2 {
                font-size: 22px;
            }
            
            .card-body, .card-header {
                padding: 20px;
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
        </div>
    </header>

    <!-- MAIN CONTENT -->
    <main class="main-content">
        <div class="container">
            <!-- Messages -->
            <div class="message-container">
                <?php if(isset($error)): ?>
                    <div class="alert alert-error">
                        <i class="fas fa-exclamation-circle"></i>
                        <?php echo $error; ?>
                    </div>
                <?php endif; ?>
            </div>

            <?php if(mysqli_num_rows($keranjang_query) == 0): ?>
                <!-- Empty State -->
                <div class="empty-state">
                    <div class="empty-icon">
                        <i class="fas fa-shopping-cart"></i>
                    </div>
                    <h3>Keranjang Anda Kosong</h3>
                    <p>Tidak ada item untuk diproses. Silakan tambahkan produk fashion favorit Anda ke keranjang terlebih dahulu.</p>
                    <a href="index.php?user=<?php echo $username; ?>&level=<?php echo $level; ?>" class="btn btn-secondary" style="width: auto; display: inline-block;">
                        <i class="fas fa-arrow-left"></i>
                        Kembali Belanja
                    </a>
                </div>
            <?php else: ?>
                <!-- Page Header -->
                <div class="page-header">
                    <div class="page-title">
                        <i class="fas fa-credit-card"></i>
                        <h2><?php echo $page_title; ?></h2>
                    </div>
                    <p class="page-subtitle">
                        Silakan lengkapi informasi pengiriman dan pembayaran untuk 
                        <span class="highlight"><?php echo $items_count; ?> item</span> 
                        dengan total 
                        <span class="highlight">Rp <?php echo number_format($total_harga, 0, ',', '.'); ?></span>
                    </p>
                </div>

                <!-- Checkout Layout -->
                <div class="checkout-layout">
                    <!-- Order Items -->
                    <div class="card">
                        <div class="card-header">
                            <h3><i class="fas fa-bag-shopping"></i> Item Pesanan</h3>
                        </div>
                        <div class="card-body">
                            <div class="items-list">
                                <?php 
                                $item_number = 1;
                                while($item = mysqli_fetch_assoc($keranjang_query)) { 
                                ?>
                                    <div class="order-item">
                                        <div class="item-image-container">
                                            <?php if(isset($item['gambar_barang']) && $item['gambar_barang']): ?>
                                                <img src="../ADMIN/gambar/<?php echo $item['gambar_barang']; ?>" 
                                                     class="item-image" 
                                                     alt="<?php echo htmlspecialchars($item['nama_barang']); ?>"
                                                     onerror="this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iODAiIGhlaWdodD0iODAiIHZpZXdCb3g9IjAgMCA4MCA4MCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iODAiIGhlaWdodD0iODAiIGZpbGw9IiNGM0Y0RjYiLz48dGV4dCB4PSI1MCUiIHk9IjUwJSIgZm9udC1mYW1pbHk9IkFyaWFsIiBmb250LXNpemU9IjEyIiBmaWxsPSIjOTk5OTk5IiB0ZXh0LWFuY2hvcj0ibWlkZGxlIiBkeT0iLjNlbSI+Tm8gSW1hZ2U8L3RleHQ+PC9zdmc+'">
                                            <?php else: ?>
                                                <div style="width:80px; height:80px; display:flex; align-items:center; justify-content:center; background:#f9fafb; border-radius:var(--radius-sm); border:1px solid var(--border);">
                                                    <i class="fas fa-tshirt" style="font-size:30px; color:#9ca3af;"></i>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                        <div class="item-details">
                                            <div class="item-name"><?php echo $item['nama_barang']; ?></div>
                                            <div class="item-meta">
                                                <span><i class="fas fa-tag"></i> Rp <?php echo number_format($item['harga_barang'], 0, ',', '.'); ?></span>
                                                <span><i class="fas fa-box"></i> Stok: <?php echo $item['stok_barang']; ?></span>
                                            </div>
                                            <div class="item-quantity">
                                                <i class="fas fa-hashtag"></i> <?php echo $item['jumlah']; ?> unit
                                            </div>
                                        </div>
                                        <div class="item-price">
                                            <div class="item-price-amount">Rp <?php echo number_format($item['subtotal'], 0, ',', '.'); ?></div>
                                            <div class="item-price-label">Subtotal</div>
                                        </div>
                                    </div>
                                <?php 
                                    $item_number++;
                                } 
                                ?>
                            </div>
                        </div>
                    </div>

                    <!-- Order Summary -->
                    <div class="card">
                        <div class="card-header">
                            <h3><i class="fas fa-receipt"></i> Ringkasan Pesanan</h3>
                        </div>
                        <div class="card-body">
                            <div class="summary-item">
                                <span class="summary-label">Jumlah Item</span>
                                <span class="summary-value"><?php echo $items_count; ?> item</span>
                            </div>
                            <div class="summary-item">
                                <span class="summary-label">Total Harga</span>
                                <span class="summary-value">Rp <?php echo number_format($total_harga, 0, ',', '.'); ?></span>
                            </div>
                            <div class="summary-item summary-total">
                                <span class="summary-label">Total Pembayaran</span>
                                <span class="summary-value">Rp <?php echo number_format($total_harga, 0, ',', '.'); ?></span>
                            </div>
                        </div>
                    </div>

                    <!-- Checkout Form -->
                    <form method="POST" action="" class="checkout-form card">
                        <div class="card-header">
                            <h3><i class="fas fa-truck-fast"></i> Informasi Pengiriman & Pembayaran</h3>
                        </div>
                        <div class="card-body">
                            <input type="hidden" name="checkout_type" value="<?php echo $checkout_all ? 'all' : 'single'; ?>">
                            
                            <div class="form-row">
                                <div class="form-group">
                                    <label class="form-label">
                                        <i class="fas fa-user"></i> Nama Penerima <span class="required">*</span>
                                    </label>
                                    <input type="text" 
                                           name="nama_penerima" 
                                           class="form-control" 
                                           value="<?php echo $user_data['username']; ?>"
                                           required
                                           placeholder="Masukkan nama lengkap penerima">
                                </div>
                                
                                <div class="form-group">
                                    <label class="form-label">
                                        <i class="fas fa-phone"></i> No. HP Penerima <span class="required">*</span>
                                    </label>
                                    <input type="tel" 
                                           name="no_hp_penerima" 
                                           class="form-control" 
                                           value="<?php echo $user_data['no_hp'] ?? ''; ?>"
                                           required
                                           placeholder="Contoh: 081234567890">
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label class="form-label">
                                    <i class="fas fa-map-marker-alt"></i> Alamat Pengiriman <span class="required">*</span>
                                </label>
                                <textarea name="alamat_pengiriman" 
                                          class="form-textarea" 
                                          required
                                          placeholder="Masukkan alamat lengkap pengiriman (jalan, nomor, RT/RW, kecamatan, kota, kode pos)"><?php echo $user_data['alamat'] ?? ''; ?></textarea>
                            </div>
                            
                            <div class="form-group">
                                <label class="form-label">
                                    <i class="fas fa-credit-card"></i> Metode Pembayaran <span class="required">*</span>
                                </label>
                                <div class="payment-options">
                                    <div class="payment-option">
                                        <input type="radio" id="cash" name="metode_pembayaran" value="Cash" checked>
                                        <label for="cash">
                                            <i class="fas fa-money-bill-wave payment-icon"></i>
                                            <span class="payment-name">Cash</span>
                                            <span style="font-size:12px; opacity:0.7;">Bayar di Tempat</span>
                                        </label>
                                    </div>
                                    <div class="payment-option">
                                        <input type="radio" id="transfer" name="metode_pembayaran" value="Transfer Bank">
                                        <label for="transfer">
                                            <i class="fas fa-university payment-icon"></i>
                                            <span class="payment-name">Transfer</span>
                                            <span style="font-size:12px; opacity:0.7;">Bank Transfer</span>
                                        </label>
                                    </div>
                                    <div class="payment-option">
                                        <input type="radio" id="ewallet" name="metode_pembayaran" value="E-Wallet">
                                        <label for="ewallet">
                                            <i class="fas fa-wallet payment-icon"></i>
                                            <span class="payment-name">E-Wallet</span>
                                            <span style="font-size:12px; opacity:0.7;">Dana/OVO/GoPay</span>
                                        </label>
                                    </div>
                                    <div class="payment-option">
                                        <input type="radio" id="cod" name="metode_pembayaran" value="COD">
                                        <label for="cod">
                                            <i class="fas fa-truck payment-icon"></i>
                                            <span class="payment-name">COD</span>
                                            <span style="font-size:12px; opacity:0.7;">Cash on Delivery</span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label class="form-label">
                                    <i class="fas fa-sticky-note"></i> Catatan Pesanan (Opsional)
                                </label>
                                <textarea name="catatan" 
                                          class="form-textarea" 
                                          placeholder="Contoh: Warna tertentu, ukuran khusus, atau permintaan lainnya"></textarea>
                            </div>
                            
                            <div class="button-group">
                                <a href="data_keranjang.php?user=<?php echo $username; ?>&level=<?php echo $level; ?>" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left"></i>
                                    Kembali ke Keranjang
                                </a>
                                
                                <button type="submit" name="btn_checkout" class="btn btn-primary" onclick="showLoading()">
                                    <i class="fas fa-lock"></i>
                                    Konfirmasi & Bayar Sekarang
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <!-- FOOTER -->
    <footer class="fashion-footer">
        <div class="container">
            <div class="footer-logo">FASHION<span>HUB</span></div>
            <div class="footer-copyright">
                &copy; <?php echo date('Y'); ?> Fashion Hub. All rights reserved. | Premium Fashion Store
            </div>
        </div>
    </footer>

    <!-- LOADING OVERLAY -->
    <div id="loadingOverlay" class="loading-overlay">
        <div class="loading-spinner"></div>
        <h3 style="color: white; margin-bottom: 10px;">Memproses Pembayaran</h3>
        <p style="color: rgba(255,255,255,0.8);">Harap tunggu sebentar...</p>
    </div>

    <script>
        // Tampilkan loading overlay
        function showLoading() {
            document.getElementById('loadingOverlay').style.display = 'flex';
            return true;
        }
        
        // Konfirmasi sebelum checkout
        document.querySelector('form').addEventListener('submit', function(e) {
            if(!confirm('Apakah Anda yakin data yang dimasukkan sudah benar dan ingin melanjutkan pembayaran?')) {
                e.preventDefault();
                return false;
            }
        });
        
        // Auto-fill alamat jika kosong
        document.addEventListener('DOMContentLoaded', function() {
            const alamatField = document.querySelector('textarea[name="alamat_pengiriman"]');
            const phoneField = document.querySelector('input[name="no_hp_penerima"]');
            
            // Validasi format nomor HP
            if(phoneField) {
                phoneField.addEventListener('blur', function() {
                    const phone = this.value.replace(/\D/g, '');
                    if(phone.length > 0 && (phone.length < 10 || phone.length > 13)) {
                        alert('Nomor HP harus antara 10-13 digit angka');
                        this.focus();
                    }
                });
            }
            
            // Animasi untuk payment options
            const paymentOptions = document.querySelectorAll('.payment-option label');
            paymentOptions.forEach(option => {
                option.addEventListener('click', function() {
                    paymentOptions.forEach(opt => opt.style.transform = 'scale(1)');
                    this.style.transform = 'scale(1.02)';
                });
            });
        });
        
        // Format input harga otomatis (jika ada)
        function formatRupiah(angka) {
            return angka.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
        }
    </script>
</body>
</html>
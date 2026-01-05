<?php
// TRANSAKSI/hasil_transaksi.php
session_start();

// Include koneksi
include 'koneksi.php';

// Cek parameter dan login
if(!isset($_GET['id_transaksi']) || !isset($_GET['user']) || !isset($_GET['level'])) {
    header("location: index.php?pesan=parameter_tidak_lengkap");
    exit();
}

$id_transaksi = $_GET['id_transaksi'];
$username = $_GET['user'];
$level = $_GET['level'];

// Simpan ke session jika belum ada
if(!isset($_SESSION['user_id'])) {
    $_SESSION['username'] = $username;
    $_SESSION['level'] = $level;
    
    $query = mysqli_query($koneksi, "SELECT id_login FROM login08 WHERE username='$username'");
    if($row = mysqli_fetch_assoc($query)) {
        $_SESSION['user_id'] = $row['id_login'];
    }
}

$user_id = $_SESSION['user_id'];

// Ambil data transaksi
$transaksi_query = mysqli_query($koneksi, "
    SELECT t.*, u.username 
    FROM transaksi08 t 
    INNER JOIN login08 u ON t.id_login = u.id_login 
    WHERE t.id_transaksi = '$id_transaksi' AND t.id_login = '$user_id'
");

if(mysqli_num_rows($transaksi_query) == 0) {
    echo "<script>
        alert('Transaksi tidak ditemukan!');
        window.location.href='index.php?user=$username&level=$level';
    </script>";
    exit();
}

$transaksi = mysqli_fetch_assoc($transaksi_query);

// Ambil detail transaksi
$detail_query = mysqli_query($koneksi, "
    SELECT d.*, b.nama_barang, b.gambar_barang 
    FROM detail_transaksi08 d 
    INNER JOIN barang08 b ON d.id_barang = b.id_barang 
    WHERE d.id_transaksi = '$id_transaksi'
");

// Hitung total item
$total_items = 0;
while($detail = mysqli_fetch_assoc($detail_query)) {
    $total_items += $detail['jumlah'];
}
mysqli_data_seek($detail_query, 0);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice - FASHION HUB</title>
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
            background: linear-gradient(135deg, #f8f5f0 0%, #f0ede8 100%);
            color: var(--text);
            line-height: 1.6;
            min-height: 100vh;
            padding: 20px;
        }

        a {
            text-decoration: none;
            color: inherit;
            transition: all 0.3s ease;
        }

        /* ===== CONTAINER ===== */
        .invoice-container {
            max-width: 900px;
            margin: 0 auto;
        }

        /* ===== HEADER ===== */
        .invoice-header {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            color: white;
            padding: 25px 40px;
            border-radius: var(--radius) var(--radius) 0 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: var(--shadow);
        }

        .brand-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .brand-icon {
            font-size: 40px;
            color: var(--accent);
            background: rgba(255, 255, 255, 0.1);
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .brand-text h1 {
            font-size: 28px;
            font-weight: 700;
            letter-spacing: 0.5px;
        }

        .brand-text p {
            font-size: 14px;
            opacity: 0.9;
            font-weight: 300;
            margin-top: 3px;
        }

        .invoice-status {
            text-align: right;
        }

        .status-badge {
            background: var(--accent);
            color: white;
            padding: 8px 20px;
            border-radius: 30px;
            font-weight: 600;
            font-size: 14px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 10px rgba(184, 134, 11, 0.3);
        }

        .invoice-id {
            margin-top: 10px;
            font-size: 14px;
            opacity: 0.9;
        }

        /* ===== SUCCESS MESSAGE ===== */
        .success-section {
            background: white;
            padding: 40px;
            text-align: center;
            border-bottom: 1px solid var(--border);
            animation: fadeIn 0.8s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .success-icon {
            width: 100px;
            height: 100px;
            background: linear-gradient(135deg, var(--success) 0%, #34D399 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 25px;
            font-size: 45px;
            color: white;
            box-shadow: 0 10px 25px rgba(16, 185, 129, 0.3);
        }

        .success-title {
            font-size: 32px;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 10px;
        }

        .success-subtitle {
            font-size: 18px;
            color: var(--text-light);
            margin-bottom: 20px;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }

        .transaction-code {
            background: var(--success-light);
            color: var(--success);
            padding: 10px 25px;
            border-radius: 30px;
            font-weight: 600;
            font-size: 16px;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            border: 2px dashed var(--success);
        }

        /* ===== INVOICE CONTENT ===== */
        .invoice-content {
            background: white;
            padding: 40px;
            border-radius: 0 0 var(--radius) var(--radius);
            box-shadow: var(--shadow);
        }

        /* ===== TRANSACTION DETAILS ===== */
        .details-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            margin-bottom: 40px;
            padding-bottom: 30px;
            border-bottom: 2px solid var(--border);
        }

        @media (max-width: 768px) {
            .details-grid {
                grid-template-columns: 1fr;
            }
        }

        .detail-card {
            background: #f9fafb;
            padding: 20px;
            border-radius: var(--radius-sm);
            border-left: 4px solid var(--accent);
        }

        .detail-label {
            font-size: 13px;
            color: var(--text-light);
            text-transform: uppercase;
            font-weight: 600;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .detail-label i {
            color: var(--accent);
            font-size: 14px;
        }

        .detail-value {
            font-size: 16px;
            color: var(--primary);
            font-weight: 600;
        }

        .detail-value-large {
            font-size: 18px;
        }

        /* ===== ALAMAT & CATATAN ===== */
        .address-note {
            margin-bottom: 30px;
        }

        .address-card {
            background: #f0f9ff;
            border: 1px solid #bae6fd;
            border-radius: var(--radius-sm);
            padding: 20px;
            margin-bottom: 20px;
        }

        .address-card .detail-label {
            color: #0369a1;
        }

        .note-card {
            background: #fffbeb;
            border: 1px solid #fde68a;
            border-radius: var(--radius-sm);
            padding: 20px;
        }

        .note-card .detail-label {
            color: #92400e;
        }

        /* ===== ITEMS TABLE ===== */
        .items-section {
            margin-bottom: 40px;
        }

        .section-title {
            font-size: 22px;
            color: var(--primary);
            margin-bottom: 20px;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .section-title i {
            color: var(--accent);
        }

        .items-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            border-radius: var(--radius-sm);
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }

        .items-table thead {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            color: white;
        }

        .items-table th {
            padding: 18px 15px;
            text-align: left;
            font-weight: 600;
            font-size: 14px;
        }

        .items-table tbody tr {
            background: white;
            transition: all 0.3s ease;
        }

        .items-table tbody tr:hover {
            background: #f9fafb;
        }

        .items-table td {
            padding: 18px 15px;
            border-bottom: 1px solid var(--border);
            vertical-align: middle;
        }

        .item-cell {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .item-image {
            width: 60px;
            height: 60px;
            border-radius: var(--radius-sm);
            object-fit: cover;
            border: 1px solid var(--border);
            background: #f9fafb;
        }

        .item-info h4 {
            font-size: 16px;
            color: var(--primary);
            font-weight: 600;
            margin-bottom: 5px;
        }

        .item-info p {
            font-size: 13px;
            color: var(--text-light);
        }

        .quantity-cell, .price-cell {
            font-weight: 600;
        }

        .price-cell {
            color: var(--accent);
            font-size: 16px;
        }

        .total-cell {
            color: var(--primary);
            font-weight: 700;
            font-size: 16px;
        }

        /* ===== SUMMARY ===== */
        .summary-section {
            background: #f9fafb;
            border-radius: var(--radius-sm);
            padding: 25px;
            border: 1px solid var(--border);
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 0;
            border-bottom: 1px dashed var(--border);
        }

        .summary-row:last-child {
            border-bottom: none;
        }

        .summary-label {
            font-size: 16px;
            color: var(--text);
            font-weight: 500;
        }

        .summary-value {
            font-size: 16px;
            font-weight: 600;
            color: var(--text);
        }

        .summary-total {
            margin-top: 10px;
            padding-top: 15px;
            border-top: 2px solid var(--border);
            font-size: 22px;
            color: var(--primary);
        }

        .summary-total .summary-value {
            font-size: 26px;
            color: var(--accent);
        }

        /* ===== INSTRUCTIONS ===== */
        .instructions-section {
            background: linear-gradient(135deg, #fffbeb 0%, #fef3c7 100%);
            border-radius: var(--radius-sm);
            padding: 25px;
            margin-top: 30px;
            border: 1px solid #fde68a;
        }

        .instructions-title {
            font-size: 20px;
            color: #92400e;
            margin-bottom: 15px;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .instructions-list {
            list-style: none;
            padding-left: 0;
        }

        .instructions-list li {
            padding: 10px 0;
            padding-left: 30px;
            position: relative;
            color: #78350f;
            font-size: 15px;
        }

        .instructions-list li:before {
            content: "→";
            position: absolute;
            left: 0;
            color: var(--accent);
            font-weight: bold;
        }

        /* ===== BUTTONS ===== */
        .button-group {
            display: flex;
            gap: 15px;
            margin-top: 40px;
            justify-content: center;
            flex-wrap: wrap;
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
            min-width: 180px;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(30, 58, 95, 0.3);
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(30, 58, 95, 0.4);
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

        .btn-success {
            background: linear-gradient(135deg, var(--success) 0%, #34D399 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(16, 185, 129, 0.3);
        }

        .btn-success:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(16, 185, 129, 0.4);
        }

        /* ===== FOOTER ===== */
        .invoice-footer {
            text-align: center;
            margin-top: 40px;
            padding-top: 25px;
            color: var(--text-light);
            font-size: 14px;
            border-top: 1px solid var(--border);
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

        /* ===== PRINT STYLES ===== */
        @media print {
            body {
                background: white;
                padding: 0;
            }
            
            .invoice-container {
                max-width: 100%;
                box-shadow: none;
            }
            
            .button-group, .instructions-section {
                display: none;
            }
            
            .invoice-content {
                box-shadow: none;
            }
            
            .success-section {
                padding: 20px 0;
            }
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 768px) {
            body {
                padding: 10px;
            }
            
            .invoice-header {
                flex-direction: column;
                text-align: center;
                gap: 20px;
                padding: 25px 20px;
            }
            
            .invoice-status {
                text-align: center;
            }
            
            .success-section {
                padding: 30px 20px;
            }
            
            .success-title {
                font-size: 26px;
            }
            
            .success-subtitle {
                font-size: 16px;
            }
            
            .invoice-content {
                padding: 25px 20px;
            }
            
            .items-table {
                display: block;
                overflow-x: auto;
            }
            
            .btn {
                min-width: 100%;
            }
            
            .button-group {
                flex-direction: column;
            }
        }

        @media (max-width: 576px) {
            .success-title {
                font-size: 22px;
            }
            
            .brand-text h1 {
                font-size: 24px;
            }
            
            .section-title {
                font-size: 20px;
            }
            
            .items-table th, 
            .items-table td {
                padding: 12px 8px;
                font-size: 14px;
            }
        }
    </style>
</head>
<body>
    <div class="invoice-container">
        <!-- HEADER -->
        <header class="invoice-header">
            <div class="brand-info">
                <div class="brand-icon">
                    <i class="fas fa-crown"></i>
                </div>
                <div class="brand-text">
                    <h1>FASHION HUB</h1>
                    <p>Premium Fashion Store</p>
                </div>
            </div>
            
            <div class="invoice-status">
                <div class="status-badge">
                    <i class="fas fa-check-circle"></i>
                    PEMBAYARAN BERHASIL
                </div>
                <div class="invoice-id">
                    Invoice #<?php echo str_pad($transaksi['id_transaksi'], 6, '0', STR_PAD_LEFT); ?>
                </div>
            </div>
        </header>

        <!-- SUCCESS MESSAGE -->
        <section class="success-section">
            <div class="success-icon">
                <i class="fas fa-check"></i>
            </div>
            <h2 class="success-title">Transaksi Berhasil Diproses!</h2>
            <p class="success-subtitle">
                Terima kasih telah berbelanja di Fashion Hub. Pesanan Anda telah kami terima dan akan segera diproses.
            </p>
            <div class="transaction-code">
                <i class="fas fa-receipt"></i>
                KODE TRANSAKSI: #<?php echo str_pad($transaksi['id_transaksi'], 6, '0', STR_PAD_LEFT); ?>
            </div>
        </section>

        <!-- INVOICE CONTENT -->
        <main class="invoice-content">
            <!-- TRANSACTION DETAILS -->
            <div class="details-grid">
                <div class="detail-card">
                    <div class="detail-label">
                        <i class="far fa-calendar"></i> Tanggal Transaksi
                    </div>
                    <div class="detail-value detail-value-large">
                        <?php echo date('d F Y, H:i', strtotime($transaksi['tanggal_transaksi'])); ?>
                    </div>
                </div>
                
                <div class="detail-card">
                    <div class="detail-label">
                        <i class="fas fa-credit-card"></i> Metode Pembayaran
                    </div>
                    <div class="detail-value detail-value-large">
                        <?php echo $transaksi['metode_pembayaran']; ?>
                    </div>
                </div>
                
                <div class="detail-card">
                    <div class="detail-label">
                        <i class="fas fa-user"></i> Nama Penerima
                    </div>
                    <div class="detail-value">
                        <?php echo $transaksi['nama_penerima']; ?>
                    </div>
                </div>
                
                <div class="detail-card">
                    <div class="detail-label">
                        <i class="fas fa-phone"></i> No. Telepon
                    </div>
                    <div class="detail-value">
                        <?php echo $transaksi['no_hp_penerima']; ?>
                    </div>
                </div>
            </div>

            <!-- ALAMAT & CATATAN -->
            <div class="address-note">
                <div class="address-card">
                    <div class="detail-label">
                        <i class="fas fa-map-marker-alt"></i> Alamat Pengiriman
                    </div>
                    <div class="detail-value">
                        <?php echo nl2br($transaksi['alamat_pengiriman']); ?>
                    </div>
                </div>
                
                <?php if($transaksi['catatan']): ?>
                <div class="note-card">
                    <div class="detail-label">
                        <i class="fas fa-sticky-note"></i> Catatan Khusus
                    </div>
                    <div class="detail-value">
                        <?php echo nl2br($transaksi['catatan']); ?>
                    </div>
                </div>
                <?php endif; ?>
            </div>

            <!-- ITEMS TABLE -->
            <div class="items-section">
                <h3 class="section-title">
                    <i class="fas fa-bag-shopping"></i> Detail Pembelian
                </h3>
                <table class="items-table">
                    <thead>
                        <tr>
                            <th style="width: 50%;">Produk</th>
                            <th style="width: 15%;">Harga</th>
                            <th style="width: 15%;">Jumlah</th>
                            <th style="width: 20%;">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        while($detail = mysqli_fetch_assoc($detail_query)) { 
                        ?>
                            <tr>
                                <td>
                                    <div class="item-cell">
                                        <div class="item-image-container">
                                            <?php if($detail['gambar_barang']): ?>
                                                <img src="../ADMIN/gambar/<?php echo $detail['gambar_barang']; ?>" 
                                                     class="item-image" 
                                                     alt="<?php echo htmlspecialchars($detail['nama_barang']); ?>"
                                                     onerror="this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNjAiIGhlaWdodD0iNjAiIHZpZXdCb3g9IjAgMCA2MCA2MCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iNjAiIGhlaWdodD0iNjAiIGZpbGw9IiNGM0Y0RjYiLz48dGV4dCB4PSI1MCUiIHk9IjUwJSIgZm9udC1mYW1pbHk9IkFyaWFsIiBmb250LXNpemU9IjEyIiBmaWxsPSIjOTk5OTk5IiB0ZXh0LWFuY2hvcj0ibWlkZGxlIiBkeT0iLjNlbSI+Tm8gSW1hZ2U8L3RleHQ+PC9zdmc+'">
                                            <?php else: ?>
                                                <div style="width:60px; height:60px; display:flex; align-items:center; justify-content:center; background:#f9fafb; border-radius:var(--radius-sm); border:1px solid var(--border);">
                                                    <i class="fas fa-tshirt" style="font-size:24px; color:#9ca3af;"></i>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                        <div class="item-info">
                                            <h4><?php echo $detail['nama_barang']; ?></h4>
                                            <p>Kode: #<?php echo $detail['id_barang']; ?></p>
                                        </div>
                                    </div>
                                </td>
                                <td class="price-cell">
                                    Rp <?php echo number_format($detail['harga_satuan'], 0, ',', '.'); ?>
                                </td>
                                <td class="quantity-cell">
                                    <?php echo $detail['jumlah']; ?>
                                </td>
                                <td class="total-cell">
                                    Rp <?php echo number_format($detail['subtotal'], 0, ',', '.'); ?>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>

            <!-- SUMMARY -->
            <div class="summary-section">
                <div class="summary-row">
                    <span class="summary-label">Jumlah Item:</span>
                    <span class="summary-value"><?php echo $total_items; ?> item</span>
                </div>
                <div class="summary-row">
                    <span class="summary-label">Total Harga:</span>
                    <span class="summary-value">Rp <?php echo number_format($transaksi['total_harga'], 0, ',', '.'); ?></span>
                </div>
                <div class="summary-row summary-total">
                    <span class="summary-label">Total Pembayaran:</span>
                    <span class="summary-value">Rp <?php echo number_format($transaksi['total_harga'], 0, ',', '.'); ?></span>
                </div>
            </div>

            <!-- INSTRUCTIONS -->
            <div class="instructions-section">
                <h3 class="instructions-title">
                    <i class="fas fa-info-circle"></i> Instruksi Selanjutnya
                </h3>
                <ul class="instructions-list">
                    <?php if($transaksi['metode_pembayaran'] == 'Transfer Bank'): ?>
                        <li>Silakan transfer ke rekening BCA: 123-456-7890 a.n. Fashion Hub</li>
                        <li>Total transfer: <strong>Rp <?php echo number_format($transaksi['total_harga'], 0, ',', '.'); ?></strong></li>
                        <li>Konfirmasi pembayaran via WhatsApp: 0812-3456-7890 dengan menyertakan kode transaksi</li>
                    <?php elseif($transaksi['metode_pembayaran'] == 'E-Wallet'): ?>
                        <li>Silakan transfer ke Dana/OVO/GoPay: 0812-3456-7890 (Fashion Hub)</li>
                        <li>Total transfer: <strong>Rp <?php echo number_format($transaksi['total_harga'], 0, ',', '.'); ?></strong></li>
                        <li>Konfirmasi pembayaran via WhatsApp: 0812-3456-7890</li>
                    <?php elseif($transaksi['metode_pembayaran'] == 'COD'): ?>
                        <li>Pesanan akan diproses dalam 1x24 jam</li>
                        <li>Kurir akan menghubungi Anda 1 jam sebelum pengiriman</li>
                        <li>Siapkan uang tunai: <strong>Rp <?php echo number_format($transaksi['total_harga'], 0, ',', '.'); ?></strong></li>
                    <?php else: ?>
                        <li>Pesanan akan diproses dalam 1x24 jam</li>
                        <li>Kurir akan menghubungi Anda untuk konfirmasi pengiriman</li>
                        <li>Siapkan uang tunai saat barang diterima</li>
                    <?php endif; ?>
                    <li>Simpan kode transaksi untuk keperluan klaim atau pengecekan</li>
                    <li>Status pengiriman dapat dicek melalui halaman riwayat transaksi</li>
                </ul>
            </div>

            <!-- BUTTONS -->
            <div class="button-group">
                <a href="index.php?user=<?php echo $username; ?>&level=<?php echo $level; ?>" class="btn btn-secondary">
                    <i class="fas fa-home"></i>
                    Kembali Berbelanja
                </a>
                
                <a href="cetak.php?id_transaksi=<?php echo $id_transaksi; ?>&user=<?php echo $username; ?>&level=<?php echo $level; ?>" 
                   class="btn btn-primary" 
                   target="_blank"
                   onclick="window.print(); return false;">
                    <i class="fas fa-print"></i>
                    Cetak Invoice
                </a>
                
                <a href="riwayat_transaksi.php?user=<?php echo $username; ?>&level=<?php echo $level; ?>" class="btn btn-success">
                    <i class="fas fa-history"></i>
                    Lihat Riwayat
                </a>
            </div>

            <!-- FOOTER -->
            <footer class="invoice-footer">
                <div class="footer-logo">FASHION<span>HUB</span></div>
                <p>Terima kasih telah mempercayai Fashion Hub untuk kebutuhan fashion Anda.</p>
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
                        <i class="fas fa-globe"></i>
                        <span>www.fashionhub.com</span>
                    </div>
                </div>
                <p style="margin-top: 20px; font-size: 13px; color: var(--text-lighter);">
                    *Invoice ini sah sebagai bukti pembelian yang dapat digunakan untuk klaim garansi
                </p>
            </footer>
        </main>
    </div>

    <script>
        // Auto scroll ke atas
        window.scrollTo(0, 0);
        
        // Animation untuk success icon
        document.addEventListener('DOMContentLoaded', function() {
            const successIcon = document.querySelector('.success-icon');
            if(successIcon) {
                setTimeout(() => {
                    successIcon.style.transform = 'scale(1.1)';
                    setTimeout(() => {
                        successIcon.style.transform = 'scale(1)';
                    }, 300);
                }, 500);
            }
            
            // Tambahkan efek confetti untuk perayaan transaksi berhasil
            if(typeof confetti === 'function') {
                setTimeout(() => {
                    confetti({
                        particleCount: 100,
                        spread: 70,
                        origin: { y: 0.6 }
                    });
                }, 1000);
            }
            
            // Notifikasi browser
            if ("Notification" in window && Notification.permission === "granted") {
                new Notification("🎉 Transaksi Berhasil!", {
                    body: "Pesanan Anda telah diterima. Kode: #<?php echo str_pad($transaksi['id_transaksi'], 6, '0', STR_PAD_LEFT); ?>",
                    icon: "https://img.icons8.com/color/96/000000/checked--v1.png"
                });
            } else if ("Notification" in window && Notification.permission !== "denied") {
                Notification.requestPermission();
            }
        });
        
        // Fungsi untuk print
        function printInvoice() {
            window.print();
        }
        
        // Simpan invoice sebagai PDF (jika ada jsPDF)
        function saveAsPDF() {
            alert("Fitur save as PDF akan tersedia segera!");
        }
        
        // Share invoice via WhatsApp
        function shareViaWhatsApp() {
            const text = `Halo! Saya baru saja melakukan pembelian di Fashion Hub\n` +
                        `Kode Transaksi: #<?php echo str_pad($transaksi['id_transaksi'], 6, '0', STR_PAD_LEFT); ?>\n` +
                        `Total: Rp <?php echo number_format($transaksi['total_harga'], 0, ',', '.'); ?>\n` +
                        `Terima kasih!`;
            const url = `https://wa.me/?text=${encodeURIComponent(text)}`;
            window.open(url, '_blank');
        }
    </script>
    
    <!-- Confetti Library untuk efek perayaan -->
    <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.5.1/dist/confetti.browser.min.js"></script>
</body>
</html>
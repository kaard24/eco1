<?php
// TRANSAKSI/cetak.php
session_start();

// Include koneksi
include 'koneksi.php';

// Cek parameter
if(!isset($_GET['id_transaksi']) || !isset($_GET['user']) || !isset($_GET['level'])) {
    echo "<script>
        alert('Parameter tidak lengkap!');
        window.close();
    </script>";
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
        window.close();
    </script>";
    exit();
}

$transaksi = mysqli_fetch_assoc($transaksi_query);

// Ambil detail transaksi
$detail_query = mysqli_query($koneksi, "
    SELECT d.*, b.nama_barang 
    FROM detail_transaksi08 d 
    INNER JOIN barang08 b ON d.id_barang = b.id_barang 
    WHERE d.id_transaksi = '$id_transaksi'
");

// Format tanggal Indonesia
function tgl_indo($tanggal) {
    $bulan = array(
        1 => 'Januari',
        'Februari',
        'Maret',
        'April',
        'Mei',
        'Juni',
        'Juli',
        'Agustus',
        'September',
        'Oktober',
        'November',
        'Desember'
    );
    
    $pecahkan = explode('-', date('Y-m-d', strtotime($tanggal)));
    return $pecahkan[2] . ' ' . $bulan[(int)$pecahkan[1]] . ' ' . $pecahkan[1] . ' ' . $pecahkan[0];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Struk - Toko Style Jeans</title>
    <style>
        /* RESET & PRINT STYLES */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        @media print {
            body * {
                visibility: hidden;
            }
            .print-section, .print-section * {
                visibility: visible;
            }
            .print-section {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
            }
            .no-print {
                display: none !important;
            }
            
            @page {
                size: auto;
                margin: 0mm;
            }
        }
        
        body {
            font-family: 'Courier New', monospace;
            font-size: 12px;
            line-height: 1.2;
            background: white;
            color: #000;
            margin: 0;
            padding: 10px;
        }
        
        /* PRINT CONTAINER */
        .print-container {
            max-width: 80mm;
            margin: 0 auto;
            padding: 10px;
            border: 1px dashed #ccc;
        }
        
        /* HEADER RECEIPT */
        .receipt-header {
            text-align: center;
            padding-bottom: 10px;
            border-bottom: 1px dashed #000;
            margin-bottom: 10px;
        }
        
        .store-name {
            font-size: 16px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 3px;
        }
        
        .store-address {
            font-size: 10px;
            margin-bottom: 3px;
        }
        
        .store-contact {
            font-size: 10px;
            margin-bottom: 5px;
        }
        
        .receipt-title {
            font-size: 14px;
            font-weight: bold;
            margin: 8px 0;
            text-transform: uppercase;
        }
        
        /* TRANSACTION INFO */
        .transaction-info {
            margin-bottom: 10px;
            padding-bottom: 8px;
            border-bottom: 1px dashed #000;
        }
        
        .info-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 3px;
        }
        
        .info-label {
            font-weight: bold;
        }
        
        .info-value {
            text-align: right;
        }
        
        /* TABLE STYLES */
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
        }
        
        .items-table th {
            text-align: left;
            padding: 4px 2px;
            border-bottom: 1px dashed #000;
            font-weight: bold;
        }
        
        .items-table td {
            padding: 4px 2px;
            vertical-align: top;
        }
        
        .items-table tr:last-child td {
            border-bottom: 1px dashed #000;
        }
        
        .col-item {
            width: 40%;
        }
        
        .col-qty {
            width: 15%;
            text-align: center;
        }
        
        .col-price {
            width: 20%;
            text-align: right;
        }
        
        .col-total {
            width: 25%;
            text-align: right;
        }
        
        /* SUMMARY */
        .summary-section {
            margin-bottom: 10px;
            padding-bottom: 8px;
            border-bottom: 1px dashed #000;
        }
        
        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 3px;
        }
        
        .total-row {
            font-weight: bold;
            font-size: 13px;
            border-top: 2px solid #000;
            padding-top: 5px;
            margin-top: 5px;
        }
        
        /* CUSTOMER INFO */
        .customer-info {
            margin-bottom: 10px;
            padding-bottom: 8px;
            border-bottom: 1px dashed #000;
        }
        
        .customer-label {
            font-weight: bold;
            margin-bottom: 2px;
            display: block;
        }
        
        .customer-detail {
            margin-bottom: 5px;
        }
        
        /* FOOTER */
        .receipt-footer {
            text-align: center;
            margin-top: 15px;
            padding-top: 10px;
            border-top: 1px dashed #000;
        }
        
        .thank-you {
            font-weight: bold;
            margin-bottom: 5px;
        }
        
        .footer-note {
            font-size: 10px;
            line-height: 1.3;
        }
        
        .barcode-placeholder {
            margin: 10px 0;
            text-align: center;
        }
        
        .barcode {
            font-family: 'Libre Barcode 128', cursive;
            font-size: 24px;
            letter-spacing: 2px;
        }
        
        /* PRINT BUTTONS */
        .print-controls {
            text-align: center;
            margin: 20px auto;
            max-width: 80mm;
            padding: 15px;
            background: #f5f5f5;
            border-radius: 5px;
        }
        
        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
            margin: 0 5px;
            display: inline-block;
            text-decoration: none;
        }
        
        .btn-print {
            background: #2b6cb0;
            color: white;
        }
        
        .btn-print:hover {
            background: #1a3a5f;
        }
        
        .btn-close {
            background: #e53e3e;
            color: white;
        }
        
        .btn-close:hover {
            background: #c53030;
        }
        
        /* RESPONSIVE */
        @media screen and (max-width: 600px) {
            .print-controls {
                position: fixed;
                bottom: 0;
                left: 0;
                right: 0;
                background: white;
                padding: 10px;
                box-shadow: 0 -2px 10px rgba(0,0,0,0.1);
            }
            
            .btn {
                width: 45%;
                margin: 5px 2.5%;
            }
        }
    </style>
    
    <!-- Barcode Font -->
    <link href="https://fonts.googleapis.com/css2?family=Libre+Barcode+128&display=swap" rel="stylesheet">
    
    <script>
        // Auto print ketika halaman dimuat
        window.onload = function() {
            // Auto print setelah 500ms
            setTimeout(function() {
                window.print();
            }, 500);
        };
        
        // Close window setelah print
        window.onafterprint = function() {
            // Optional: Tutup window setelah print
            // setTimeout(function() {
            //     window.close();
            // }, 1000);
        };
    </script>
</head>
<body>
    <!-- PRINT CONTROLS (Hanya tampil di browser) -->
    <div class="print-controls no-print">
        <h3 style="margin-bottom: 15px; color: #1a3a5f;">🖨️ Cetak Struk Transaksi</h3>
        <p style="margin-bottom: 15px; color: #4a5568;">
            Struk akan dicetak otomatis. Pastikan printer sudah tersambung.
        </p>
        <button onclick="window.print()" class="btn btn-print">
            🖨️ Cetak Sekarang
        </button>
        <button onclick="window.close()" class="btn btn-close">
            ✖️ Tutup
        </button>
        <p style="margin-top: 15px; font-size: 12px; color: #718096;">
            Jika tidak otomatis tercetak, klik tombol "Cetak Sekarang"
        </p>
    </div>

    <!-- RECEIPT CONTENT -->
    <div class="print-container print-section">
        <!-- HEADER -->
        <div class="receipt-header">
            <div class="store-name">TOKO STYLE JEANS</div>
            <div class="store-address">Jl. Fashion No. 123, Jakarta</div>
            <div class="store-contact">Telp: 0812-3456-7890</div>
            <div class="receipt-title">STRUK PEMBELIAN</div>
        </div>

        <!-- TRANSACTION INFO -->
        <div class="transaction-info">
            <div class="info-row">
                <span class="info-label">No. Transaksi:</span>
                <span class="info-value">#<?php echo str_pad($transaksi['id_transaksi'], 6, '0', STR_PAD_LEFT); ?></span>
            </div>
            <div class="info-row">
                <span class="info-label">Tanggal:</span>
                <span class="info-value"><?php echo date('d/m/Y H:i', strtotime($transaksi['tanggal_transaksi'])); ?></span>
            </div>
            <div class="info-row">
                <span class="info-label">Kasir:</span>
                <span class="info-value"><?php echo $transaksi['username']; ?></span>
            </div>
            <div class="info-row">
                <span class="info-label">Metode Bayar:</span>
                <span class="info-value"><?php echo $transaksi['metode_pembayaran']; ?></span>
            </div>
        </div>

        <!-- ITEMS TABLE -->
        <table class="items-table">
            <thead>
                <tr>
                    <th class="col-item">Barang</th>
                    <th class="col-qty">Qty</th>
                    <th class="col-price">Harga</th>
                    <th class="col-total">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $total_items = 0;
                while($detail = mysqli_fetch_assoc($detail_query)) { 
                    $total_items += $detail['jumlah'];
                ?>
                    <tr>
                        <td class="col-item"><?php echo substr($detail['nama_barang'], 0, 20); ?><?php echo strlen($detail['nama_barang']) > 20 ? '...' : ''; ?></td>
                        <td class="col-qty"><?php echo $detail['jumlah']; ?></td>
                        <td class="col-price"><?php echo number_format($detail['harga_satuan'], 0, ',', '.'); ?></td>
                        <td class="col-total"><?php echo number_format($detail['subtotal'], 0, ',', '.'); ?></td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>

        <!-- SUMMARY -->
        <div class="summary-section">
            <div class="summary-row">
                <span>Jumlah Item:</span>
                <span><?php echo $total_items; ?> item</span>
            </div>
            <div class="summary-row total-row">
                <span>TOTAL:</span>
                <span>Rp <?php echo number_format($transaksi['total_harga'], 0, ',', '.'); ?></span>
            </div>
        </div>

        <!-- CUSTOMER INFO -->
        <div class="customer-info">
            <div class="customer-detail">
                <span class="customer-label">Pelanggan:</span>
                <?php echo $transaksi['nama_penerima']; ?>
            </div>
            <div class="customer-detail">
                <span class="customer-label">No. HP:</span>
                <?php echo $transaksi['no_hp_penerima']; ?>
            </div>
            <div class="customer-detail">
                <span class="customer-label">Alamat:</span>
                <?php echo substr($transaksi['alamat_pengiriman'], 0, 50); ?><?php echo strlen($transaksi['alamat_pengiriman']) > 50 ? '...' : ''; ?>
            </div>
            <?php if($transaksi['catatan']): ?>
            <div class="customer-detail">
                <span class="customer-label">Catatan:</span>
                <?php echo substr($transaksi['catatan'], 0, 40); ?><?php echo strlen($transaksi['catatan']) > 40 ? '...' : ''; ?>
            </div>
            <?php endif; ?>
        </div>

        <!-- BARCODE -->
        <div class="barcode-placeholder">
            <div class="barcode">*<?php echo str_pad($transaksi['id_transaksi'], 8, '0', STR_PAD_LEFT); ?>*</div>
            <div style="font-size: 10px; margin-top: 3px;"><?php echo str_pad($transaksi['id_transaksi'], 8, '0', STR_PAD_LEFT); ?></div>
        </div>

        <!-- FOOTER -->
        <div class="receipt-footer">
            <div class="thank-you">TERIMA KASIH</div>
            <div class="footer-note">
                Barang yang sudah dibeli tidak dapat ditukar/dikembalikan<br>
                Simpan struk ini sebagai bukti pembelian<br>
                *** STRUK INI SAH ***
            </div>
            <div style="margin-top: 8px; font-size: 9px;">
                Dicetak: <?php echo date('d/m/Y H:i:s'); ?>
            </div>
        </div>
    </div>

    <script>
        // Fungsi untuk print
        function printReceipt() {
            window.print();
        }
        
        // Fungsi untuk close window
        function closeWindow() {
            window.close();
        }
        
        // Keyboard shortcuts
        document.addEventListener('keydown', function(e) {
            // Ctrl+P atau Cmd+P untuk print
            if ((e.ctrlKey || e.metaKey) && e.key === 'p') {
                e.preventDefault();
                window.print();
            }
            // Escape untuk close
            if (e.key === 'Escape') {
                window.close();
            }
        });
        
        // Deteksi setelah print
        if (window.matchMedia) {
            const mediaQueryList = window.matchMedia('print');
            mediaQueryList.addListener(function(mql) {
                if (!mql.matches) {
                    // Setelah selesai print
                    console.log('Selesai mencetak');
                }
            });
        }
    </script>
</body>
</html>
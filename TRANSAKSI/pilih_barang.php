<?php
// TRANSAKSI/pilih_barang.php
session_start();

// Include koneksi
include 'koneksi.php';

// Cek parameter URL
if(!isset($_GET['id']) || !isset($_GET['user']) || !isset($_GET['level'])) {
    header("location: index.php?pesan=parameter_tidak_lengkap");
    exit();
}

$id_barang = $_GET['id'];
$username = $_GET['user'];
$level = $_GET['level'];

// Simpan ke session jika belum ada
if(!isset($_SESSION['user_id'])) {
    $_SESSION['username'] = $username;
    $_SESSION['level'] = $level;
    
    // Ambil id user
    $query = mysqli_query($koneksi, "SELECT id_login FROM login08 WHERE username='$username'");
    if($row = mysqli_fetch_assoc($query)) {
        $_SESSION['user_id'] = $row['id_login'];
    }
}

$user_id = $_SESSION['user_id'];

// Ambil data barang dari barang12
$sql_barang = mysqli_query($koneksi, "SELECT * FROM barang08 WHERE id_barang='$id_barang'");
if(mysqli_num_rows($sql_barang) == 0) {
    echo "<script>
        alert('Barang tidak ditemukan!');
        window.location.href='index.php?user=$username&level=$level';
    </script>";
    exit();
}

$barang = mysqli_fetch_array($sql_barang);

// Proses form jika ada POST
if(isset($_POST['btn_tambah'])) {
    $jumlah = $_POST['jumlah'];
    $id_barang = $_POST['id_barang'];
    
    // Validasi jumlah
    if($jumlah < 1) {
        $error = "Jumlah harus minimal 1";
    } elseif($jumlah > $barang['stok_barang']) {
        $error = "Jumlah melebihi stok yang tersedia!";
    } else {
        // Hitung subtotal
        $subtotal = $jumlah * $barang['harga_barang'];
        
        // Cek apakah barang sudah ada di keranjang user
        $cek_keranjang = mysqli_query($koneksi, "SELECT * FROM keranjang08 
                                                WHERE id_login='$user_id' 
                                                AND id_barang='$id_barang'");
        
        if(mysqli_num_rows($cek_keranjang) > 0) {
            // Update jumlah jika sudah ada
            $data_keranjang = mysqli_fetch_assoc($cek_keranjang);
            $jumlah_baru = $data_keranjang['jumlah'] + $jumlah;
            $subtotal_baru = $jumlah_baru * $barang['harga_barang'];
            
            $update_query = mysqli_query($koneksi, "UPDATE keranjang08 
                                                   SET jumlah='$jumlah_baru', 
                                                       subtotal='$subtotal_baru',
                                                       tanggal_tambah=NOW()
                                                   WHERE id_keranjang='".$data_keranjang['id_keranjang']."'");
            
            if($update_query) {
                $success = "Jumlah barang berhasil ditambahkan ke keranjang!";
            } else {
                $error = "Gagal menambahkan ke keranjang: " . mysqli_error($koneksi);
            }
        } else {
            // Insert baru jika belum ada
            $insert_query = mysqli_query($koneksi, "INSERT INTO keranjang08 
                                                   (id_login, id_barang, jumlah, subtotal) 
                                                   VALUES 
                                                   ('$user_id', '$id_barang', '$jumlah', '$subtotal')");
            
            if($insert_query) {
                $success = "Barang berhasil ditambahkan ke keranjang!";
            } else {
                $error = "Gagal menambahkan ke keranjang: " . mysqli_error($koneksi);
            }
        }
        
        // Jika sukses, redirect setelah 2 detik
        if(isset($success)) {
            echo "<script>
                setTimeout(function() {
                    window.location.href = 'data_keranjang.php?user=$username&level=$level';
                }, 2000);
            </script>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah ke Keranjang - Toko Style Jeans</title>
    <style>
        /* RESET & BASE STYLES */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
            color: #333;
            line-height: 1.6;
            padding: 20px;
            min-height: 100vh;
        }
        
        a {
            text-decoration: none;
            color: inherit;
        }
        
        /* CONTAINER */
        .container {
            max-width: 900px;
            margin: 30px auto;
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        }
        
        /* HEADER */
        .header {
            background-color: #1a3a5f;
            color: white;
            padding: 25px;
            text-align: center;
        }
        
        .header h1 {
            font-size: 24px;
            font-weight: 600;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }
        
        .header p {
            font-size: 15px;
            color: #a0aec0;
        }
        
        /* CONTENT */
        .content {
            padding: 30px;
        }
        
        /* MESSAGES */
        .message-container {
            margin-bottom: 20px;
        }
        
        .alert {
            padding: 12px 15px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 14px;
        }
        
        .alert-success {
            background: #c6f6d5;
            color: #22543d;
            border: 1px solid #9ae6b4;
        }
        
        .alert-error {
            background: #fed7d7;
            color: #742a2a;
            border: 1px solid #fc8181;
        }
        
        /* PRODUCT DETAIL */
        .product-detail {
            display: flex;
            gap: 25px;
            margin-bottom: 25px;
            padding: 20px;
            background: #f8fafc;
            border-radius: 10px;
            border: 1px solid #e2e8f0;
        }
        
        .product-image-container {
            flex: 0 0 200px;
        }
        
        .product-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 8px;
            border: 2px solid white;
            background: #f7fafc;
        }
        
        .product-info {
            flex: 1;
        }
        
        .product-name {
            font-size: 22px;
            color: #1a3a5f;
            margin-bottom: 10px;
            font-weight: 600;
        }
        
        .stock-badge {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 15px;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 15px;
        }
        
        .stock-available {
            background: #c6f6d5;
            color: #22543d;
        }
        
        .stock-low {
            background: #fed7d7;
            color: #742a2a;
        }
        
        .stock-empty {
            background: #e2e8f0;
            color: #4a5568;
        }
        
        .product-price {
            font-size: 24px;
            color: #e53e3e;
            font-weight: 700;
            margin-bottom: 20px;
        }
        
        .product-meta {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
            margin-bottom: 20px;
        }
        
        .meta-item {
            background: white;
            padding: 12px;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
        }
        
        .meta-label {
            font-size: 11px;
            color: #718096;
            text-transform: uppercase;
            font-weight: 600;
            margin-bottom: 5px;
            display: block;
        }
        
        .meta-value {
            font-size: 15px;
            color: #2d3748;
            font-weight: 500;
        }
        
        .product-description {
            color: #4a5568;
            line-height: 1.6;
            padding: 15px;
            background: white;
            border-radius: 8px;
            border-left: 3px solid #2b6cb0;
            font-size: 14px;
        }
        
        /* ORDER FORM */
        .order-form {
            background: #f8fafc;
            padding: 25px;
            border-radius: 10px;
            border: 1px solid #e2e8f0;
        }
        
        .form-title {
            font-size: 18px;
            color: #1a3a5f;
            margin-bottom: 20px;
            font-weight: 600;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-label {
            display: block;
            font-size: 14px;
            color: #4a5568;
            margin-bottom: 8px;
            font-weight: 500;
        }
        
        .input-group {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .quantity-btn {
            width: 36px;
            height: 36px;
            border: 1px solid #2b6cb0;
            background: white;
            color: #2b6cb0;
            border-radius: 8px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s;
        }
        
        .quantity-btn:hover {
            background: #2b6cb0;
            color: white;
        }
        
        .quantity-input {
            width: 70px;
            text-align: center;
            padding: 8px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
        }
        
        .max-stock {
            font-size: 13px;
            color: #718096;
            margin-top: 5px;
            display: block;
        }
        
        /* PRICE PREVIEW */
        .price-preview {
            background: white;
            padding: 15px;
            border-radius: 8px;
            border: 1px dashed #e2e8f0;
            margin-bottom: 20px;
        }
        
        .price-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            font-size: 14px;
        }
        
        .price-total {
            font-size: 18px;
            color: #e53e3e;
            font-weight: 700;
            border-top: 1px solid #e2e8f0;
            padding-top: 10px;
            margin-top: 10px;
        }
        
        /* BUTTONS */
        .button-group {
            display: flex;
            gap: 12px;
            margin-top: 25px;
        }
        
        .btn {
            padding: 12px 25px;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            flex: 1;
        }
        
        .btn-primary {
            background: #2b6cb0;
            color: white;
        }
        
        .btn-primary:hover {
            background: #1a3a5f;
        }
        
        .btn-primary:disabled {
            background: #cbd5e0;
            cursor: not-allowed;
        }
        
        .btn-secondary {
            background: white;
            color: #4a5568;
            border: 1px solid #e2e8f0;
        }
        
        .btn-secondary:hover {
            background: #f7fafc;
            border-color: #cbd5e0;
        }
        
        /* RESPONSIVE */
        @media (max-width: 768px) {
            .product-detail {
                flex-direction: column;
            }
            
            .product-image-container {
                flex: none;
                text-align: center;
            }
            
            .product-image {
                max-width: 250px;
                margin: 0 auto;
            }
            
            .product-meta {
                grid-template-columns: 1fr;
            }
            
            .button-group {
                flex-direction: column;
            }
            
            .container {
                margin: 15px auto;
            }
            
            .content {
                padding: 20px;
            }
        }
        
        @media (max-width: 480px) {
            .header h1 {
                font-size: 20px;
            }
            
            .header p {
                font-size: 14px;
            }
            
            .product-name {
                font-size: 20px;
            }
            
            .product-price {
                font-size: 22px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <h1><span>🛒</span> Tambah ke Keranjang</h1>
            <p>Konfirmasi jumlah pembelian untuk <?php echo $barang['nama_barang']; ?></p>
        </div>
        
        <div class="content">
            <!-- Messages -->
            <div class="message-container">
                <?php if(isset($success)): ?>
                    <div class="alert alert-success">
                        <span>✅</span>
                        <?php echo $success; ?>
                    </div>
                <?php endif; ?>
                
                <?php if(isset($error)): ?>
                    <div class="alert alert-error">
                        <span>⚠️</span>
                        <?php echo $error; ?>
                    </div>
                <?php endif; ?>
            </div>
            
            <!-- Product Detail -->
            <div class="product-detail">
                <div class="product-image-container">
                    <?php if($barang['gambar_barang']): ?>
                        <img src="../ADMIN/gambar/<?php echo $barang['gambar_barang']; ?>" 
                             class="product-image" 
                             alt="<?php echo htmlspecialchars($barang['nama_barang']); ?>"
                             onerror="this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAwIiBoZWlnaHQ9IjIwMCIgdmlld0JveD0iMCAwIDIwMCAyMDAiIGZpbGw9Im5vbmUiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+PHJlY3Qgd2lkdGg9IjIwMCIgaGVpZ2h0PSIyMDAiIGZpbGw9IiNGM0Y0RjYiLz48dGV4dCB4PSI1MCUiIHk9IjUwJSIgZm9udC1mYW1pbHk9IkFyaWFsIiBmb250LXNpemU9IjE0IiBmaWxsPSIjOTk5OTk5IiB0ZXh0LWFuY2hvcj0ibWlkZGxlIiBkeT0iLjNlbSI+Tm8gSW1hZ2U8L3RleHQ+PC9zdmc+'">
                    <?php else: ?>
                        <div style="width:100%; height:200px; display:flex; align-items:center; justify-content:center; background:#f1f5f9; border-radius:8px;">
                            <div style="text-align:center; color:#94a3b8;">
                                <div style="font-size:48px; margin-bottom:10px;">👖</div>
                                <p>No Image Available</p>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
                
                <div class="product-info">
                    <h2 class="product-name"><?php echo $barang['nama_barang']; ?></h2>
                    
                    <?php
                    $stok = $barang['stok_barang'];
                    $stok_class = $stok > 10 ? 'stock-available' : ($stok > 0 ? 'stock-low' : 'stock-empty');
                    $stok_text = $stok > 10 ? 'Stok Tersedia' : ($stok > 0 ? 'Stok Terbatas' : 'Stok Habis');
                    ?>
                    <div class="stock-badge <?php echo $stok_class; ?>">
                        <?php echo $stok_text; ?> (<?php echo $stok; ?> unit)
                    </div>
                    
                    <div class="product-price">
                        Rp <?php echo number_format($barang['harga_barang'], 0, ',', '.'); ?>
                    </div>
                    
                    <div class="product-meta">
                        <div class="meta-item">
                            <span class="meta-label">Kategori</span>
                            <span class="meta-value"><?php echo $barang['kategori_barang'] ?: '-'; ?></span>
                        </div>
                        <div class="meta-item">
                            <span class="meta-label">Bahan</span>
                            <span class="meta-value"><?php echo $barang['bahan_barang']; ?></span>
                        </div>
                        <div class="meta-item">
                            <span class="meta-label">Ukuran</span>
                            <span class="meta-value"><?php echo $barang['ukuran_barang']; ?></span>
                        </div>
                        <div class="meta-item">
                            <span class="meta-label">Kode Produk</span>
                            <span class="meta-value">#<?php echo $barang['id_barang']; ?></span>
                        </div>
                    </div>
                    
                    <?php if($barang['deskripsi_barang']): ?>
                        <div class="product-description">
                            <strong>Deskripsi:</strong><br>
                            <?php echo nl2br(htmlspecialchars($barang['deskripsi_barang'])); ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Order Form -->
            <form method="POST" action="" class="order-form">
                <h3 class="form-title">Pilih Jumlah Pembelian</h3>
                
                <input type="hidden" name="id_barang" value="<?php echo $barang['id_barang']; ?>">
                
                <div class="form-group">
                    <label class="form-label">Jumlah yang dibeli:</label>
                    <div class="input-group">
                        <button type="button" class="quantity-btn" onclick="changeQuantity(-1)">-</button>
                        <input type="number" 
                               name="jumlah" 
                               id="jumlah" 
                               class="quantity-input" 
                               value="1" 
                               min="1" 
                               max="<?php echo $barang['stok_barang']; ?>" 
                               required
                               onchange="calculateTotal()">
                        <button type="button" class="quantity-btn" onclick="changeQuantity(1)">+</button>
                    </div>
                    <span class="max-stock">
                        Maksimal: <?php echo $barang['stok_barang']; ?> unit
                    </span>
                </div>
                
                <!-- Price Preview -->
                <div class="price-preview">
                    <div class="price-row">
                        <span>Harga Satuan:</span>
                        <span id="price-unit">Rp <?php echo number_format($barang['harga_barang'], 0, ',', '.'); ?></span>
                    </div>
                    <div class="price-row">
                        <span>Jumlah:</span>
                        <span id="quantity-display">1 unit</span>
                    </div>
                    <div class="price-row price-total">
                        <span>Total Harga:</span>
                        <span id="total-price">Rp <?php echo number_format($barang['harga_barang'], 0, ',', '.'); ?></span>
                    </div>
                </div>
                
                <!-- Buttons -->
                <div class="button-group">
                    <a href="index.php?user=<?php echo $username; ?>&level=<?php echo $level; ?>" class="btn btn-secondary">
                        <span>←</span>
                        Kembali Belanja
                    </a>
                    
                    <?php if($barang['stok_barang'] > 0): ?>
                        <button type="submit" name="btn_tambah" class="btn btn-primary">
                            <span>🛒</span>
                            Tambah ke Keranjang
                        </button>
                    <?php else: ?>
                        <button type="button" class="btn btn-primary" disabled>
                            <span>⛔</span>
                            Stok Habis
                        </button>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Fungsi untuk mengubah jumlah
        function changeQuantity(change) {
            const input = document.getElementById('jumlah');
            let currentValue = parseInt(input.value);
            const maxValue = parseInt(input.max);
            const minValue = parseInt(input.min);
            
            let newValue = currentValue + change;
            
            if (newValue < minValue) newValue = minValue;
            if (newValue > maxValue) newValue = maxValue;
            
            input.value = newValue;
            calculateTotal();
        }
        
        // Fungsi untuk menghitung total harga
        function calculateTotal() {
            const quantity = parseInt(document.getElementById('jumlah').value);
            const unitPrice = <?php echo $barang['harga_barang']; ?>;
            const total = quantity * unitPrice;
            
            document.getElementById('quantity-display').textContent = quantity + ' unit';
            document.getElementById('total-price').textContent = 'Rp ' + formatNumber(total);
        }
        
        // Format number dengan titik
        function formatNumber(num) {
            return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
        }
        
        // Inisialisasi
        document.addEventListener('DOMContentLoaded', function() {
            calculateTotal();
            
            const form = document.querySelector('form');
            form.addEventListener('submit', function(e) {
                const jumlah = parseInt(document.getElementById('jumlah').value);
                const stok = <?php echo $barang['stok_barang']; ?>;
                
                if (jumlah < 1) {
                    e.preventDefault();
                    alert('Jumlah harus minimal 1');
                    return false;
                }
                
                if (jumlah > stok) {
                    e.preventDefault();
                    alert('Jumlah melebihi stok yang tersedia!');
                    return false;
                }
                
                if (!confirm(`Tambahkan ${jumlah} unit ke keranjang belanja?`)) {
                    e.preventDefault();
                    return false;
                }
            });
        });
    </script>
</body>
</html>
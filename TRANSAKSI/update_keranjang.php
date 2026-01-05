<?php
// TRANSAKSI/update_keranjang.php
session_start();

// Include koneksi
include 'koneksi.php';

// Cek apakah ada POST data
if(!isset($_POST['id_keranjang']) || !isset($_POST['jumlah']) || !isset($_POST['user']) || !isset($_POST['level'])) {
    header("location: data_keranjang.php?pesan=data_tidak_lengkap");
    exit();
}

$id_keranjang = $_POST['id_keranjang'];
$jumlah = $_POST['jumlah'];
$username = $_POST['user'];
$level = $_POST['level'];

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

// Validasi jumlah
if($jumlah < 1) {
    header("location: data_keranjang.php?user=$username&level=$level&pesan=jumlah_minimal_1");
    exit();
}

// Ambil data keranjang untuk validasi
$cek_keranjang = mysqli_query($koneksi, "
    SELECT k.*, b.stok_barang, b.harga_barang 
    FROM keranjang08 k 
    INNER JOIN barang08 b ON k.id_barang = b.id_barang 
    WHERE k.id_keranjang = '$id_keranjang' AND k.id_login = '$user_id'
");

if(mysqli_num_rows($cek_keranjang) == 0) {
    header("location: data_keranjang.php?user=$username&level=$level&pesan=item_tidak_ditemukan");
    exit();
}

$data_keranjang = mysqli_fetch_assoc($cek_keranjang);

// Validasi stok
if($jumlah > $data_keranjang['stok_barang']) {
    header("location: data_keranjang.php?user=$username&level=$level&pesan=stok_tidak_cukup");
    exit();
}

// Hitung subtotal baru
$subtotal_baru = $jumlah * $data_keranjang['harga_barang'];

// Update jumlah dan subtotal di keranjang
$update_query = mysqli_query($koneksi, "
    UPDATE keranjang08 
    SET jumlah = '$jumlah', 
        subtotal = '$subtotal_baru',
        tanggal_tambah = NOW()
    WHERE id_keranjang = '$id_keranjang' AND id_login = '$user_id'
");

if($update_query) {
    header("location: data_keranjang.php?user=$username&level=$level&pesan=jumlah_diupdate");
} else {
    header("location: data_keranjang.php?user=$username&level=$level&pesan=update_gagal&error=" . urlencode(mysqli_error($koneksi)));
}
exit();
?>
<?php
// TRANSAKSI/keranjang_del.php
session_start();
include 'koneksi.php';

// Cek parameter
if(!isset($_GET['id']) || !isset($_GET['user']) || !isset($_GET['level'])) {
    header("location: data_keranjang.php?pesan=parameter_tidak_lengkap");
    exit();
}

$id_keranjang = $_GET['id'];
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

// Hapus item dari keranjang
$hapus_query = mysqli_query($koneksi, "DELETE FROM keranjang08 WHERE id_keranjang='$id_keranjang' AND id_login='$user_id'");

if($hapus_query) {
    header("location: data_keranjang.php?user=$username&level=$level&pesan=item_dihapus");
} else {
    header("location: data_keranjang.php?user=$username&level=$level&pesan=hapus_gagal");
}
exit();
?>
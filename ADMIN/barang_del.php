<?php
// admin/barang_del.php
include 'koneksi.php';

// Cek login melalui parameter URL
if(!isset($_GET['user']) || !isset($_GET['level']) || !isset($_GET['id'])) {
    header("location: ../index.php?pesan=belum_login");
    exit();
}

$username = $_GET['user'];
$level = $_GET['level'];
$id_barang = $_GET['id'];

// Ambil data barang untuk mendapatkan nama gambar
$query_barang = mysqli_query($koneksi, "SELECT * FROM barang08 WHERE id_barang='$id_barang'");
$barang = mysqli_fetch_assoc($query_barang);

if(!$barang) {
    header("location: index.php?user=" . urlencode($username) . "&level=" . urlencode($level) . "&pesan=barang_tidak_ditemukan");
    exit();
}

// Hapus gambar dari folder jika ada
if($barang['gambar_barang'] && file_exists("gambar/" . $barang['gambar_barang'])) {
    unlink("gambar/" . $barang['gambar_barang']);
}

// Query hapus data barang
$query_hapus = mysqli_query($koneksi, "DELETE FROM barang08 WHERE id_barang='$id_barang'");

if($query_hapus) {
    // Redirect dengan pesan sukses
    header("location: index.php?user=" . urlencode($username) . "&level=" . urlencode($level) . "&pesan=hapus_sukses");
} else {
    // Redirect dengan pesan error
    header("location: index.php?user=" . urlencode($username) . "&level=" . urlencode($level) . "&pesan=hapus_gagal");
}

// Tutup koneksi
mysqli_close($koneksi);
?>
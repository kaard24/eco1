<?php
// ADMIN/transaksi_del.php
include 'koneksi.php';

// Cek login admin
if(!isset($_GET['user']) || !isset($_GET['level']) || !isset($_GET['id'])) {
    header("location: ../index.php?pesan=belum_login");
    exit();
}

$username = $_GET['user'];
$level = $_GET['level'];
$id_transaksi = $_GET['id'];

// Cek apakah user adalah admin
if($level !== 'admin') {
    header("location: ../index.php?pesan=bukan_admin");
    exit();
}

// Ambil data admin
$admin_query = mysqli_query($koneksi, "SELECT * FROM login08 WHERE username='$username' AND level='admin'");
$admin_data = mysqli_fetch_assoc($admin_query);

if(!$admin_data) {
    header("location: ../index.php?pesan=admin_tidak_ditemukan");
    exit();
}

// Cek apakah transaksi ada
$transaksi_query = mysqli_query($koneksi, "SELECT * FROM transaksi08 WHERE id_transaksi='$id_transaksi'");
if(mysqli_num_rows($transaksi_query) == 0) {
    // Transaksi tidak ditemukan, redirect ke riwayat
    header("location: riwayat.php?user=$username&level=$level&pesan=transaksi_tidak_ditemukan");
    exit();
}

// Proses penghapusan transaksi
// Mulai transaksi untuk menjaga integritas data
mysqli_begin_transaction($koneksi);

try {
    // 1. Hapus dari detail_transaksi08 terlebih dahulu (foreign key constraint)
    $delete_detail = mysqli_query($koneksi, "DELETE FROM detail_transaksi08 WHERE id_transaksi='$id_transaksi'");
    
    if(!$delete_detail) {
        throw new Exception("Gagal menghapus detail transaksi: " . mysqli_error($koneksi));
    }
    
    // 2. Hapus dari transaksi08
    $delete_transaksi = mysqli_query($koneksi, "DELETE FROM transaksi08 WHERE id_transaksi='$id_transaksi'");
    
    if(!$delete_transaksi) {
        throw new Exception("Gagal menghapus transaksi: " . mysqli_error($koneksi));
    }
    
    // Commit transaksi jika semua berhasil
    mysqli_commit($koneksi);
    
    // Redirect dengan pesan sukses
    header("location: riwayat.php?user=$username&level=$level&pesan=transaksi_dihapus");
    exit();
    
} catch (Exception $e) {
    // Rollback jika ada error
    mysqli_rollback($koneksi);
    
    // Log error (opsional)
    error_log("Error deleting transaction $id_transaksi: " . $e->getMessage());
    
    // Redirect dengan pesan error
    header("location: riwayat.php?user=$username&level=$level&pesan=gagal_hapus");
    exit();
}
?>
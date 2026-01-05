<?php
// admin/user_del.php
include 'koneksi.php';

// Cek login melalui parameter URL
if(!isset($_GET['user']) || !isset($_GET['level']) || !isset($_GET['id'])) {
    header("location: ../index.php?pesan=belum_login");
    exit();
}

$current_user = $_GET['user'];
$current_level = $_GET['level'];
$id_login = $_GET['id'];

// Ambil data user yang akan dihapus
$query_user = mysqli_query($koneksi, "SELECT * FROM login08 WHERE id_login='$id_login'");
$user_to_delete = mysqli_fetch_assoc($query_user);

if(!$user_to_delete) {
    header("location: data_user.php?user=" . urlencode($current_user) . "&level=" . urlencode($current_level) . "&pesan=user_tidak_ditemukan");
    exit();
}

// Cek apakah user mencoba menghapus dirinya sendiri
if($user_to_delete['username'] == $current_user) {
    header("location: data_user.php?user=" . urlencode($current_user) . "&level=" . urlencode($current_level) . "&pesan=hapus_diri_sendiri");
    exit();
}

// Cek apakah user adalah admin terakhir
if($user_to_delete['level'] == 'admin') {
    $count_admin = mysqli_query($koneksi, "SELECT COUNT(*) as total_admin FROM login08 WHERE level='admin'");
    $admin_data = mysqli_fetch_assoc($count_admin);
    
    if($admin_data['total_admin'] <= 1) {
        header("location: data_user.php?user=" . urlencode($current_user) . "&level=" . urlencode($current_level) . "&pesan=admin_terakhir");
        exit();
    }
}

// Query hapus data user
$query_hapus = mysqli_query($koneksi, "DELETE FROM login08 WHERE id_login='$id_login'");

if($query_hapus) {
    // Redirect dengan pesan sukses
    header("location: data_user.php?user=" . urlencode($current_user) . "&level=" . urlencode($current_level) . "&pesan=hapus_sukses");
} else {
    // Redirect dengan pesan error
    header("location: data_user.php?user=" . urlencode($current_user) . "&level=" . urlencode($current_level) . "&pesan=hapus_gagal");
}

// Tutup koneksi
mysqli_close($koneksi);
?>
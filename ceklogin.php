<?php
// ceklogin.php
include 'admin/koneksi.php';

$username = mysqli_real_escape_string($koneksi, $_POST['username']);
$password = md5(mysqli_real_escape_string($koneksi, $_POST['password'])); // Enkripsi MD5 untuk password

// Query untuk memeriksa login
$login = mysqli_query($koneksi, "SELECT * FROM login08 WHERE username='$username' AND password='$password'");
$cek = mysqli_num_rows($login);

if($cek > 0) {
    $data = mysqli_fetch_assoc($login);
    
    // Logic redirect berdasarkan USERNAME
    // Jika username = "admin" maka ke halaman admin
    // Selain itu ke halaman transaksi (user biasa)
    if($username == 'admin') {
        // Redirect ke halaman Admin
        header("location: ADMIN/index.php?user=" . urlencode($username) . "&level=" . $data['level']);
    } else {
        // Redirect ke halaman Transaksi (User biasa)
        header("location: TRANSAKSI/index.php?user=" . urlencode($username) . "&level=" . $data['level']);
    }
    exit();
} else {
    // Login gagal
    header("location: index.php?pesan=gagal");
    exit();
}

// Tutup koneksi
mysqli_close($koneksi);
?>
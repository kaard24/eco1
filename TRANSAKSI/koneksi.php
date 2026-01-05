<?php
// TRANSAKSI/koneksi.php
$host = "localhost";
$user = "root"; // ganti jika berbeda
$pass = ""; // ganti jika ada password
$db   = "fh";

$koneksi = mysqli_connect($host, $user, $pass, $db);

// Cek koneksi
if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// Set charset
mysqli_set_charset($koneksi, "utf8mb4");
?>
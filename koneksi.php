<?php
// admin/koneksi.php
$host = "localhost";
$username = "root";
$password = "";
$database = "fh";

// Membuat koneksi
$koneksi = mysqli_connect($host, $username, $password, $database);

// Cek koneksi
if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// Set charset
mysqli_set_charset($koneksi, "utf8");

// Pesan sukses (bisa dihapus di production)
// echo "Koneksi database berhasil!";
?>
<?php
// cekregister.php
include 'admin/koneksi.php';

// Ambil data dari form
$username = mysqli_real_escape_string($koneksi, $_POST['username']);
$password = md5(mysqli_real_escape_string($koneksi, $_POST['password'])); // Enkripsi MD5
$email = mysqli_real_escape_string($koneksi, $_POST['email']);
$jenis_kelamin = mysqli_real_escape_string($koneksi, $_POST['jenis_kelamin']);
$hobi = mysqli_real_escape_string($koneksi, $_POST['hobi']);
$no_hp = mysqli_real_escape_string($koneksi, $_POST['no_hp']);
$pekerjaan = mysqli_real_escape_string($koneksi, $_POST['pekerjaan']);
$alamat = mysqli_real_escape_string($koneksi, $_POST['alamat']);

// Cek apakah username sudah ada
$cek_username = mysqli_query($koneksi, "SELECT * FROM login08 WHERE username='$username'");
if(mysqli_num_rows($cek_username) > 0) {
    // Username sudah terdaftar
    header("location: register.php?pesan=gagal");
    exit();
}

// Cek apakah email sudah ada
$cek_email = mysqli_query($koneksi, "SELECT * FROM login08 WHERE email='$email'");
if(mysqli_num_rows($cek_email) > 0) {
    // Email sudah terdaftar
    header("location: register.php?pesan=gagal");
    exit();
}

// Query insert data user baru
$query = "INSERT INTO login08 (
    username, 
    password, 
    email, 
    jenis_kelamin, 
    hobi, 
    no_hp, 
    pekerjaan, 
    alamat, 
    level
) VALUES (
    '$username',
    '$password',
    '$email',
    '$jenis_kelamin',
    '$hobi',
    '$no_hp',
    '$pekerjaan',
    '$alamat',
    'user'
)";

// Eksekusi query
if(mysqli_query($koneksi, $query)) {
    // Registrasi berhasil
    header("location: register.php?pesan=sukses");
} else {
    // Registrasi gagal karena error database
    header("location: register.php?pesan=gagal");
}

// Tutup koneksi
mysqli_close($koneksi);
?>
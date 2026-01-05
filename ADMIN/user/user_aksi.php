<?php
// admin/user_aksi.php
include 'koneksi.php';

// Cek login melalui parameter URL
if(!isset($_GET['user']) || !isset($_GET['level'])) {
    header("location: ../index.php?pesan=belum_login");
    exit();
}

$current_user = $_GET['user'];
$current_level = $_GET['level'];

// Ambil data dari form
$username = mysqli_real_escape_string($koneksi, $_POST['username']);
$password = md5(mysqli_real_escape_string($koneksi, $_POST['password'])); // Enkripsi MD5
$email = mysqli_real_escape_string($koneksi, $_POST['email']);
$jenis_kelamin = mysqli_real_escape_string($koneksi, $_POST['jenis_kelamin']);
$hobi = mysqli_real_escape_string($koneksi, $_POST['hobi']);
$no_hp = mysqli_real_escape_string($koneksi, $_POST['no_hp']);
$pekerjaan = mysqli_real_escape_string($koneksi, $_POST['pekerjaan']);
$alamat = mysqli_real_escape_string($koneksi, $_POST['alamat']);
$level = mysqli_real_escape_string($koneksi, $_POST['level']);

// Validasi input
$errors = array();

// Cek apakah username sudah ada
$cek_username = mysqli_query($koneksi, "SELECT * FROM login08 WHERE username='$username'");
if(mysqli_num_rows($cek_username) > 0) {
    $errors[] = "Username sudah terdaftar";
}

// Cek apakah email sudah ada
$cek_email = mysqli_query($koneksi, "SELECT * FROM login08 WHERE email='$email'");
if(mysqli_num_rows($cek_email) > 0) {
    $errors[] = "Email sudah terdaftar";
}

// Cek panjang username
if(strlen($username) < 3) {
    $errors[] = "Username harus minimal 3 karakter";
}

// Cek panjang password (sudah dienkripsi, tapi validasi di form)
if(strlen($_POST['password']) < 6) {
    $errors[] = "Password harus minimal 6 karakter";
}

// Validasi format email
if(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Format email tidak valid";
}

// Validasi nomor HP (hanya angka)
if(!preg_match('/^[0-9]+$/', $no_hp)) {
    $errors[] = "Nomor HP harus berupa angka";
}

// Jika ada error, redirect kembali dengan pesan error
if(!empty($errors)) {
    $error_message = urlencode(implode(", ", $errors));
    header("location: user_add.php?user=" . urlencode($current_user) . "&level=" . urlencode($current_level) . "&pesan=error&detail=" . $error_message);
    exit();
}

// Query insert data user baru
$query = "INSERT INTO login08 (
    username, 
    password, 
    jenis_kelamin, 
    hobi, 
    no_hp, 
    email, 
    pekerjaan, 
    alamat, 
    level
) VALUES (
    '$username',
    '$password',
    '$jenis_kelamin',
    '$hobi',
    '$no_hp',
    '$email',
    '$pekerjaan',
    '$alamat',
    '$level'
)";

// Eksekusi query
if(mysqli_query($koneksi, $query)) {
    // Registrasi berhasil
    header("location: data_user.php?user=" . urlencode($current_user) . "&level=" . urlencode($current_level) . "&pesan=sukses");
} else {
    // Registrasi gagal karena error database
    header("location: user_add.php?user=" . urlencode($current_user) . "&level=" . urlencode($current_level) . "&pesan=error_db");
}

// Tutup koneksi
mysqli_close($koneksi);
?>
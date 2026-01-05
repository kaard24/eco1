<?php
// admin/user_edit_aksi.php
include 'koneksi.php';

// Cek login melalui parameter URL
if(!isset($_GET['user']) || !isset($_GET['level']) || !isset($_GET['id'])) {
    header("location: ../index.php?pesan=belum_login");
    exit();
}

$current_user = $_GET['user'];
$current_level = $_GET['level'];
$id_login = $_GET['id'];

// Ambil data lama untuk referensi
$query_lama = mysqli_query($koneksi, "SELECT * FROM login08 WHERE id_login='$id_login'");
$data_lama = mysqli_fetch_assoc($query_lama);

if(!$data_lama) {
    header("location: data_user.php?user=" . urlencode($current_user) . "&level=" . urlencode($current_level) . "&pesan=user_tidak_ditemukan");
    exit();
}

// Ambil data dari form
$username = mysqli_real_escape_string($koneksi, $_POST['username']);
$email = mysqli_real_escape_string($koneksi, $_POST['email']);
$jenis_kelamin = mysqli_real_escape_string($koneksi, $_POST['jenis_kelamin']);
$hobi = mysqli_real_escape_string($koneksi, $_POST['hobi']);
$no_hp = mysqli_real_escape_string($koneksi, $_POST['no_hp']);
$pekerjaan = mysqli_real_escape_string($koneksi, $_POST['pekerjaan']);
$alamat = mysqli_real_escape_string($koneksi, $_POST['alamat']);
$level = mysqli_real_escape_string($koneksi, $_POST['level']);

// Validasi input
$errors = array();

// Cek apakah username sudah ada (kecuali untuk user yang sama)
if($username != $data_lama['username']) {
    $cek_username = mysqli_query($koneksi, "SELECT * FROM login08 WHERE username='$username' AND id_login != '$id_login'");
    if(mysqli_num_rows($cek_username) > 0) {
        $errors[] = "Username sudah digunakan oleh user lain";
    }
}

// Cek apakah email sudah ada (kecuali untuk user yang sama)
if($email != $data_lama['email']) {
    $cek_email = mysqli_query($koneksi, "SELECT * FROM login08 WHERE email='$email' AND id_login != '$id_login'");
    if(mysqli_num_rows($cek_email) > 0) {
        $errors[] = "Email sudah digunakan oleh user lain";
    }
}

// Cek panjang username
if(strlen($username) < 3) {
    $errors[] = "Username harus minimal 3 karakter";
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
    header("location: user_edit.php?user=" . urlencode($current_user) . "&level=" . urlencode($current_level) . "&id=" . $id_login . "&pesan=error&detail=" . $error_message);
    exit();
}

// Handle password update (opsional)
$password_update = "";
if(!empty($_POST['password'])) {
    $password = mysqli_real_escape_string($koneksi, $_POST['password']);
    if(strlen($password) < 6) {
        header("location: user_edit.php?user=" . urlencode($current_user) . "&level=" . urlencode($current_level) . "&id=" . $id_login . "&pesan=error&detail=" . urlencode("Password harus minimal 6 karakter"));
        exit();
    }
    $password_encrypted = md5($password);
    $password_update = ", password = '$password_encrypted'";
}

// Query update data user
$query = "UPDATE login08 SET 
    username = '$username',
    email = '$email',
    jenis_kelamin = '$jenis_kelamin',
    hobi = '$hobi',
    no_hp = '$no_hp',
    pekerjaan = '$pekerjaan',
    alamat = '$alamat',
    level = '$level'
    $password_update
WHERE id_login = '$id_login'";

// Eksekusi query
if(mysqli_query($koneksi, $query)) {
    // Update berhasil
    $pesan = "edit_sukses";
    
    // Jika mengedit user sendiri, update session parameter
    if($data_lama['username'] == $current_user) {
        $pesan = "edit_sukses_self";
    }
    
    header("location: data_user.php?user=" . urlencode($current_user) . "&level=" . urlencode($current_level) . "&pesan=" . $pesan);
} else {
    // Update gagal
    header("location: user_edit.php?user=" . urlencode($current_user) . "&level=" . urlencode($current_level) . "&id=" . $id_login . "&pesan=error_db");
}

// Tutup koneksi
mysqli_close($koneksi);
?>
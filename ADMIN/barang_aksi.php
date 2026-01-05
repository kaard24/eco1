<?php
// admin/barang_aksi.php
include 'koneksi.php';

// Cek login melalui parameter URL
if(!isset($_GET['user']) || !isset($_GET['level'])) {
    header("location: ../index.php?pesan=belum_login");
    exit();
}

$username = $_GET['user'];
$level = $_GET['level'];

// Cek apakah form telah disubmit
if($_SERVER['REQUEST_METHOD'] != 'POST') {
    header("location: barang_add.php?user=" . urlencode($username) . "&level=" . urlencode($level) . "&pesan=method_salah");
    exit();
}

// Validasi data yang diperlukan
if(empty($_POST['nama_barang']) || empty($_POST['harga_barang']) || empty($_POST['stok_barang']) || 
   empty($_POST['bahan_barang']) || empty($_POST['ukuran_barang']) || empty($_FILES['gambar_barang']['name'])) {
    header("location: barang_add.php?user=" . urlencode($username) . "&level=" . urlencode($level) . "&pesan=data_kosong");
    exit();
}

// Ambil data dari form dan bersihkan
$nama_barang = mysqli_real_escape_string($koneksi, trim($_POST['nama_barang']));
$harga_barang = mysqli_real_escape_string($koneksi, trim($_POST['harga_barang']));
$stok_barang = mysqli_real_escape_string($koneksi, trim($_POST['stok_barang']));
$deskripsi_barang = isset($_POST['deskripsi_barang']) ? mysqli_real_escape_string($koneksi, trim($_POST['deskripsi_barang'])) : "";
$bahan_barang = mysqli_real_escape_string($koneksi, trim($_POST['bahan_barang']));
$ukuran_barang = mysqli_real_escape_string($koneksi, trim($_POST['ukuran_barang']));
$kategori_barang = isset($_POST['kategori_barang']) ? mysqli_real_escape_string($koneksi, trim($_POST['kategori_barang'])) : "";

// Hapus pemisah ribuan jika ada (misal: 150.000 atau 150,000)
$harga_barang = str_replace(['.', ','], '', $harga_barang);

// Validasi numerik untuk harga
if (!is_numeric($harga_barang) || $harga_barang <= 0) {
    header("location: barang_add.php?user=" . urlencode($username) . "&level=" . urlencode($level) . "&pesan=harga_tidak_valid");
    exit();
}

// Validasi numerik untuk stok
if (!is_numeric($stok_barang) || $stok_barang < 0) {
    header("location: barang_add.php?user=" . urlencode($username) . "&level=" . urlencode($level) . "&pesan=stok_tidak_valid");
    exit();
}

// Konversi ke integer
$harga_barang = (int)$harga_barang;
$stok_barang = (int)$stok_barang;

// Pastikan folder gambar ada
$upload_dir = "gambar/";
if(!is_dir($upload_dir)) {
    mkdir($upload_dir, 0777, true);
}

// Proses upload gambar
$gambar_barang = "";
$upload_success = false;
$upload_error = "";

if(isset($_FILES['gambar_barang']) && $_FILES['gambar_barang']['error'] == 0) {
    $file_name = $_FILES['gambar_barang']['name'];
    $file_size = $_FILES['gambar_barang']['size'];
    $file_tmp = $_FILES['gambar_barang']['tmp_name'];
    $file_type = $_FILES['gambar_barang']['type'];
    
    // Ekstrak ekstensi file
    $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
    
    // Ekstensi yang diizinkan
    $allowed_ext = array("jpg", "jpeg", "png", "gif");
    
    // Cek ekstensi file
    if(in_array($file_ext, $allowed_ext)) {
        // Cek ukuran file (maksimal 2MB)
        if($file_size <= 2097152) {
            // Generate nama file unik
            $new_file_name = "jeans_" . uniqid() . "_" . time() . "." . $file_ext;
            $upload_path = $upload_dir . $new_file_name;
            
            // Upload file
            if(move_uploaded_file($file_tmp, $upload_path)) {
                $gambar_barang = $new_file_name;
                $upload_success = true;
            } else {
                $upload_error = "Gagal mengupload gambar.";
            }
        } else {
            $upload_error = "Ukuran gambar terlalu besar. Maksimal 2MB.";
        }
    } else {
        $upload_error = "Format file tidak didukung. Gunakan JPG, JPEG, PNG, atau GIF.";
    }
} else {
    $upload_error = "Terjadi error dalam upload gambar.";
}

// Jika upload gambar berhasil, simpan data ke database
if($upload_success) {
    // Query insert data barang
    $query = "INSERT INTO barang08 (
        gambar_barang,
        nama_barang,
        harga_barang,
        stok_barang,
        deskripsi_barang,
        bahan_barang,
        ukuran_barang,
        kategori_barang
    ) VALUES (
        '$gambar_barang',
        '$nama_barang',
        '$harga_barang',
        '$stok_barang',
        '$deskripsi_barang',
        '$bahan_barang',
        '$ukuran_barang',
        '$kategori_barang'
    )";
    
    // Eksekusi query
    if(mysqli_query($koneksi, $query)) {
        // Redirect ke halaman barang dengan pesan sukses
        header("location: index.php?user=" . urlencode($username) . "&level=" . urlencode($level) . "&pesan=sukses");
        exit();
    } else {
        // Hapus gambar yang sudah diupload jika query gagal
        if(file_exists($upload_dir . $gambar_barang)) {
            unlink($upload_dir . $gambar_barang);
        }
        // Redirect dengan pesan error
        header("location: barang_add.php?user=" . urlencode($username) . "&level=" . urlencode($level) . "&pesan=error_db&detail=" . urlencode(mysqli_error($koneksi)));
        exit();
    }
} else {
    // Redirect dengan pesan error upload
    header("location: barang_add.php?user=" . urlencode($username) . "&level=" . urlencode($level) . "&pesan=error_upload&detail=" . urlencode($upload_error));
    exit();
}

// Tutup koneksi
mysqli_close($koneksi);
?>
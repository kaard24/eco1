<?php
// admin/barang_edit_aksi.php
include 'koneksi.php';

// Cek login melalui parameter URL
if(!isset($_GET['user']) || !isset($_GET['level']) || !isset($_GET['id'])) {
    header("location: ../index.php?pesan=belum_login");
    exit();
}

$username = $_GET['user'];
$level = $_GET['level'];
$id_barang = $_GET['id'];

// Ambil data lama untuk referensi
$query_lama = mysqli_query($koneksi, "SELECT * FROM barang08 WHERE id_barang='$id_barang'");
$data_lama = mysqli_fetch_assoc($query_lama);

if(!$data_lama) {
    header("location: index.php?user=" . urlencode($username) . "&level=" . urlencode($level) . "&pesan=barang_tidak_ditemukan");
    exit();
}

// Ambil data dari form
$nama_barang = mysqli_real_escape_string($koneksi, $_POST['nama_barang']);
$harga_barang = mysqli_real_escape_string($koneksi, $_POST['harga_barang']);
$stok_barang = mysqli_real_escape_string($koneksi, $_POST['stok_barang']);
$deskripsi_barang = mysqli_real_escape_string($koneksi, $_POST['deskripsi_barang']);
$bahan_barang = mysqli_real_escape_string($koneksi, $_POST['bahan_barang']);
$ukuran_barang = mysqli_real_escape_string($koneksi, $_POST['ukuran_barang']);
$kategori_barang = mysqli_real_escape_string($koneksi, $_POST['kategori_barang']);

// Variabel untuk gambar
$gambar_barang = $data_lama['gambar_barang']; // Default: gunakan gambar lama
$upload_success = true;
$upload_error = "";

// Proses upload gambar baru jika ada
if(isset($_FILES['gambar_barang']) && $_FILES['gambar_barang']['error'] == 0 && $_FILES['gambar_barang']['size'] > 0) {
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
            $new_file_name = "jeans_" . uniqid() . "." . $file_ext;
            $upload_path = "gambar/" . $new_file_name;
            
            // Upload file baru
            if(move_uploaded_file($file_tmp, $upload_path)) {
                // Hapus gambar lama jika ada dan bukan default
                if($data_lama['gambar_barang'] && file_exists("gambar/" . $data_lama['gambar_barang'])) {
                    unlink("gambar/" . $data_lama['gambar_barang']);
                }
                $gambar_barang = $new_file_name;
            } else {
                $upload_success = false;
                $upload_error = "Gagal mengupload gambar baru.";
            }
        } else {
            $upload_success = false;
            $upload_error = "Ukuran gambar terlalu besar. Maksimal 2MB.";
        }
    } else {
        $upload_success = false;
        $upload_error = "Format file tidak didukung. Gunakan JPG, JPEG, PNG, atau GIF.";
    }
} elseif(isset($_FILES['gambar_barang']) && $_FILES['gambar_barang']['error'] != 0 && $_FILES['gambar_barang']['error'] != 4) {
    // Error selain "no file uploaded"
    $upload_success = false;
    $upload_error = "Terjadi error dalam upload gambar (Error code: " . $_FILES['gambar_barang']['error'] . ")";
}

// Jika upload berhasil atau tidak ada upload baru, update data ke database
if($upload_success) {
    // Query update data barang
    $query = "UPDATE barang08 SET 
        gambar_barang = '$gambar_barang',
        nama_barang = '$nama_barang',
        harga_barang = '$harga_barang',
        stok_barang = '$stok_barang',
        deskripsi_barang = '$deskripsi_barang',
        bahan_barang = '$bahan_barang',
        ukuran_barang = '$ukuran_barang',
        kategori_barang = '$kategori_barang'
    WHERE id_barang = '$id_barang'";
    
    // Eksekusi query
    if(mysqli_query($koneksi, $query)) {
        // Redirect ke halaman barang dengan pesan sukses
        header("location: index.php?user=" . urlencode($username) . "&level=" . urlencode($level) . "&pesan=edit_sukses");
    } else {
        // Jika query gagal, hapus gambar baru yang sudah diupload (jika ada upload baru)
        if(isset($new_file_name) && $new_file_name != $data_lama['gambar_barang'] && file_exists("gambar/" . $new_file_name)) {
            unlink("gambar/" . $new_file_name);
        }
        // Redirect dengan pesan error database
        header("location: barang_edit.php?user=" . urlencode($username) . "&level=" . urlencode($level) . "&id=" . $id_barang . "&pesan=error_db");
    }
} else {
    // Redirect dengan pesan error upload
    header("location: barang_edit.php?user=" . urlencode($username) . "&level=" . urlencode($level) . "&id=" . $id_barang . "&pesan=error_upload&detail=" . urlencode($upload_error));
}

// Tutup koneksi
mysqli_close($koneksi);
?>
<?php
// Konfigurasi database
$host = "localhost";
$username = "root";
$password = "";
$database = "toko_etalase";

// Membuat koneksi
$conn = mysqli_connect($host, $username, $password, $database);

// Cek koneksi
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Inisialisasi session
session_start();

// Fungsi helper untuk gambar produk
function getProductImage($filename) {
    if (empty($filename)) {
        return 'https://via.placeholder.com/300x200/0d6efd/ffffff?text=Gambar+Produk';
    }
    
    $localPath = 'images/' . $filename;
    if (file_exists($localPath)) {
        return $localPath;
    } else {
        return 'https://via.placeholder.com/300x200/0d6efd/ffffff?text=' . urlencode('Gambar Tidak Tersedia');
    }
}
?>
<?php
include 'config.php';

// Cek apakah admin sudah login
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

$action = isset($_GET['action']) ? $_GET['action'] : (isset($_POST['action']) ? $_POST['action'] : '');

if ($action == 'tambah') {
    // Tambah produk baru
    $nama = $_POST['nama'];
    $deskripsi = $_POST['deskripsi'];
    $harga = $_POST['harga'];
    $kategori = $_POST['kategori'];
    
    // Upload gambar
    $gambar_name = 'default.jpg';
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0) {
        $gambar_name = time() . '_' . $_FILES['gambar']['name'];
        move_uploaded_file($_FILES['gambar']['tmp_name'], 'images/' . $gambar_name);
    }
    
    $sql = "INSERT INTO produk (nama, deskripsi, harga, kategori, gambar) VALUES ('$nama', '$deskripsi', $harga, '$kategori', '$gambar_name')";
    
    if (mysqli_query($conn, $sql)) {
        header('Location: admin.php?status=sukses&pesan=Produk berhasil ditambahkan');
    } else {
        header('Location: admin.php?status=error&pesan=Gagal menambahkan produk');
    }
} elseif ($action == 'edit') {
    // Edit produk
    $id = $_POST['id'];
    $nama = $_POST['nama'];
    $deskripsi = $_POST['deskripsi'];
    $harga = $_POST['harga'];
    $kategori = $_POST['kategori'];
    
    // Jika ada gambar baru diupload
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0) {
        $gambar_name = time() . '_' . $_FILES['gambar']['name'];
        move_uploaded_file($_FILES['gambar']['tmp_name'], 'images/' . $gambar_name);
        $sql = "UPDATE produk SET nama='$nama', deskripsi='$deskripsi', harga=$harga, kategori='$kategori', gambar='$gambar_name' WHERE id=$id";
    } else {
        $sql = "UPDATE produk SET nama='$nama', deskripsi='$deskripsi', harga=$harga, kategori='$kategori' WHERE id=$id";
    }
    
    if (mysqli_query($conn, $sql)) {
        header('Location: admin.php?status=sukses&pesan=Produk berhasil diupdate');
    } else {
        header('Location: admin.php?status=error&pesan=Gagal mengupdate produk');
    }
} elseif ($action == 'hapus') {
    // Hapus produk
    $id = $_GET['id'];
    $sql = "DELETE FROM produk WHERE id=$id";
    
    if (mysqli_query($conn, $sql)) {
        header('Location: admin.php?status=sukses&pesan=Produk berhasil dihapus');
    } else {
        header('Location: admin.php?status=error&pesan=Gagal menghapus produk');
    }
}
?>
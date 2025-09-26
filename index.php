<?php
include 'config.php';

// Ambil data produk dari database
$sql = "SELECT * FROM produk LIMIT 6";
$result = mysqli_query($conn, $sql);
$produk = mysqli_fetch_all($result, MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Toko Etalase - Beranda</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="index.php">Toko Etalase</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="index.php">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="produk.php">Produk</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="pemesanan.php">Pemesanan</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="login.php">Admin</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section bg-light py-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h1 class="display-4 fw-bold">Selamat Datang di Toko Etalase</h1>
                    <p class="lead">Temukan produk terbaik dengan kualitas terjamin dan harga terjangkau.</p>
                    <a href="produk.php" class="btn btn-primary btn-lg">Lihat Produk</a>
                </div>
                <div class="col-md-6">
                    <img src="https://via.placeholder.com/500x300" alt="Toko Etalase" class="img-fluid rounded">
                </div>
            </div>
        </div>
    </section>

    <!-- Produk Unggulan -->
    <section class="produk-section py-5">
        <div class="container">
            <h2 class="text-center mb-5">Produk Unggulan</h2>
            <div class="row">
                <?php foreach($produk as $item): ?>
                <div class="col-md-4 mb-4">
                    <div class="card h-100 shadow-sm">
                        <img src="<?php echo getProductImage($item['gambar']); ?>" class="card-img-top" alt="<?php echo $item['nama']; ?>">
                        <div class="card-body">
                            <h5 class="card-title"><?php echo $item['nama']; ?></h5>
                            <p class="card-text"><?php echo $item['deskripsi']; ?></p>
                            <p class="h5 text-primary">Rp <?php echo number_format($item['harga'], 0, ',', '.'); ?></p>
                        </div>
                        <div class="card-footer">
                            <a href="pemesanan.php?produk=<?php echo $item['id']; ?>" class="btn btn-primary w-100">Pesan Sekarang</a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <div class="text-center mt-4">
                <a href="produk.php" class="btn btn-outline-primary">Lihat Semua Produk</a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-dark text-light py-4">
        <div class="container text-center">
            <p>&copy; 2025 Toko Etalase. All rights reserved.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php
include 'config.php';

// Ambil kategori dari database
$sql_kategori = "SELECT DISTINCT kategori FROM produk WHERE kategori IS NOT NULL";
$result_kategori = mysqli_query($conn, $sql_kategori);
$kategori = mysqli_fetch_all($result_kategori, MYSQLI_ASSOC);

// Filter produk berdasarkan kategori
$where_clause = "";
if (isset($_GET['kategori']) && !empty($_GET['kategori'])) {
    $kategori_filter = $_GET['kategori'];
    $where_clause = " WHERE kategori IN ('" . implode("','", $kategori_filter) . "')";
}

// Ambil semua data produk dari database
$sql = "SELECT * FROM produk" . $where_clause;
$result = mysqli_query($conn, $sql);
$produk = mysqli_fetch_all($result, MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Toko Etalase - Produk</title>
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
                        <a class="nav-link" href="index.php">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="produk.php">Produk</a>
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

    <!-- Filter Kategori -->
    <section class="filter-section py-3 bg-light">
        <div class="container">
            <h5>Filter Kategori</h5>
            <form method="GET" action="produk.php">
                <div class="row">
                    <?php foreach($kategori as $kat): ?>
                    <div class="col-md-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="kategori[]" 
                                   value="<?php echo $kat['kategori']; ?>" 
                                   id="kategori_<?php echo $kat['kategori']; ?>"
                                   <?php echo (isset($_GET['kategori']) && in_array($kat['kategori'], $_GET['kategori'])) ? 'checked' : ''; ?>>
                            <label class="form-check-label" for="kategori_<?php echo $kat['kategori']; ?>">
                                <?php echo ucfirst($kat['kategori']); ?>
                            </label>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <div class="mt-2">
                    <button type="submit" class="btn btn-sm btn-primary">Terapkan Filter</button>
                    <a href="produk.php" class="btn btn-sm btn-secondary">Reset</a>
                </div>
            </form>
        </div>
    </section>

    <!-- Daftar Produk -->
    <section class="produk-section py-5">
        <div class="container">
            <h2 class="text-center mb-5">Semua Produk</h2>
            <div class="row">
                <?php if(count($produk) > 0): ?>
                    <?php foreach($produk as $item): ?>
                    <div class="col-md-4 mb-4">
                        <div class="card h-100 shadow-sm">
                            <img src="images/<?php echo $item['gambar']; ?>" class="card-img-top" alt="<?php echo $item['nama']; ?>">
                            <div class="card-body">
                                <h5 class="card-title"><?php echo $item['nama']; ?></h5>
                                <?php if($item['kategori']): ?>
                                    <span class="badge bg-secondary"><?php echo $item['kategori']; ?></span>
                                <?php endif; ?>
                                <p class="card-text"><?php echo $item['deskripsi']; ?></p>
                                <p class="h5 text-primary">Rp <?php echo number_format($item['harga'], 0, ',', '.'); ?></p>
                            </div>
                            <div class="card-footer">
                                <a href="pemesanan.php?produk=<?php echo $item['id']; ?>" class="btn btn-primary w-100">Pesan Sekarang</a>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-12">
                        <div class="alert alert-info text-center">
                            Tidak ada produk yang ditemukan untuk kategori yang dipilih.
                        </div>
                    </div>
                <?php endif; ?>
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
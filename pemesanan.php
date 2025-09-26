<?php
include 'config.php';

$produk_id = isset($_GET['produk']) ? $_GET['produk'] : null;
$produk_detail = null;

if ($produk_id) {
    $sql = "SELECT * FROM produk WHERE id = $produk_id";
    $result = mysqli_query($conn, $sql);
    $produk_detail = mysqli_fetch_assoc($result);
}

// Proses form pemesanan
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_pemesan = $_POST['nama'];
    $email = $_POST['email'];
    $telepon = $_POST['telepon'];
    $alamat = $_POST['alamat'];
    $produk_id = $_POST['produk_id'];
    $jumlah = $_POST['jumlah'];
    $metode_pembayaran = $_POST['metode_pembayaran'];
    $jenis_pengiriman = $_POST['jenis_pengiriman'];
    $newsletter = isset($_POST['newsletter']) ? 1 : 0;
    $syarat_ketentuan = isset($_POST['syarat_ketentuan']) ? 1 : 0;
    
    // Validasi syarat dan ketentuan
    if (!$syarat_ketentuan) {
        $pesan_error = "Anda harus menyetujui syarat dan ketentuan!";
    } else {
        $sql = "INSERT INTO pesanan (nama_pemesan, email, telepon, alamat, produk_id, jumlah, metode_pembayaran, jenis_pengiriman, newsletter, tanggal_pesan) 
                VALUES ('$nama_pemesan', '$email', '$telepon', '$alamat', $produk_id, $jumlah, '$metode_pembayaran', '$jenis_pengiriman', $newsletter, NOW())";
        
        if (mysqli_query($conn, $sql)) {
            $pesan_sukses = "Pesanan berhasil dikirim! Kami akan menghubungi Anda segera.";
        } else {
            $pesan_error = "Terjadi kesalahan: " . mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Toko Etalase - Pemesanan</title>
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
                        <a class="nav-link" href="produk.php">Produk</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="pemesanan.php">Pemesanan</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="login.php">Admin</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Form Pemesanan -->
    <section class="pemesanan-section py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <h2 class="text-center mb-5">Form Pemesanan</h2>
                    
                    <?php if(isset($pesan_sukses)): ?>
                        <div class="alert alert-success"><?php echo $pesan_sukses; ?></div>
                    <?php endif; ?>
                    
                    <?php if(isset($pesan_error)): ?>
                        <div class="alert alert-danger"><?php echo $pesan_error; ?></div>
                    <?php endif; ?>
                    
                    <form method="POST" action="pemesanan.php">
                        <!-- Data Pribadi -->
                        <div class="mb-3">
                            <label for="nama" class="form-label">Nama Lengkap</label>
                            <input type="text" class="form-control" id="nama" name="nama" required>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                        </div>
                        <div class="mb-3">
                            <label for="telepon" class="form-label">Nomor Telepon</label>
                            <input type="tel" class="form-control" id="telepon" name="telepon" required>
                        </div>
                        <div class="mb-3">
                            <label for="alamat" class="form-label">Alamat Lengkap</label>
                            <textarea class="form-control" id="alamat" name="alamat" rows="3" required></textarea>
                        </div>
                        
                        <!-- Produk -->
                        <?php if($produk_detail): ?>
                        <div class="mb-3">
                            <label class="form-label">Produk yang Dipesan</label>
                            <div class="card">
                                <div class="card-body">
                                    <h5><?php echo $produk_detail['nama']; ?></h5>
                                    <p class="text-primary">Rp <?php echo number_format($produk_detail['harga'], 0, ',', '.'); ?></p>
                                    <input type="hidden" name="produk_id" value="<?php echo $produk_detail['id']; ?>">
                                </div>
                            </div>
                        </div>
                        <?php else: ?>
                        <div class="mb-3">
                            <label for="produk" class="form-label">Pilih Produk</label>
                            <select class="form-select" id="produk" name="produk_id" required>
                                <option value="">-- Pilih Produk --</option>
                                <?php
                                $sql_produk = "SELECT * FROM produk";
                                $result_produk = mysqli_query($conn, $sql_produk);
                                while($row = mysqli_fetch_assoc($result_produk)) {
                                    echo "<option value='{$row['id']}'>{$row['nama']} - Rp " . number_format($row['harga'], 0, ',', '.') . "</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <?php endif; ?>
                        
                        <div class="mb-3">
                            <label for="jumlah" class="form-label">Jumlah</label>
                            <input type="number" class="form-control" id="jumlah" name="jumlah" min="1" value="1" required>
                        </div>

                        <!-- Radio Button: Metode Pembayaran -->
                        <div class="mb-3">
                            <label class="form-label">Metode Pembayaran</label>
                            <div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="metode_pembayaran" id="transfer" value="transfer" checked required>
                                    <label class="form-check-label" for="transfer">
                                        Transfer Bank
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="metode_pembayaran" id="cod" value="cod">
                                    <label class="form-check-label" for="cod">
                                        Cash on Delivery (COD)
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="metode_pembayaran" id="kartu_kredit" value="kartu_kredit">
                                    <label class="form-check-label" for="kartu_kredit">
                                        Kartu Kredit
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- Radio Button: Jenis Pengiriman -->
                        <div class="mb-3">
                            <label class="form-label">Jenis Pengiriman</label>
                            <div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="jenis_pengiriman" id="reguler" value="reguler" checked required>
                                    <label class="form-check-label" for="reguler">
                                        Reguler (3-5 hari) - Rp 15.000
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="jenis_pengiriman" id="express" value="express">
                                    <label class="form-check-label" for="express">
                                        Express (1-2 hari) - Rp 25.000
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="jenis_pengiriman" id="same_day" value="same_day">
                                    <label class="form-check-label" for="same_day">
                                        Same Day Delivery - Rp 40.000
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- Checkbox -->
                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="newsletter" name="newsletter" value="1">
                                <label class="form-check-label" for="newsletter">
                                    Berlangganan newsletter untuk promo dan update produk
                                </label>
                            </div>
                        </div>

                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="syarat_ketentuan" name="syarat_ketentuan" value="1" required>
                                <label class="form-check-label" for="syarat_ketentuan">
                                    Saya menyetujui syarat dan ketentuan yang berlaku
                                </label>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">Kirim Pesanan</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-dark text-light py-4">
        <div class="container text-center">
            <p>&copy; 2023 Toko Etalase. All rights reserved.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
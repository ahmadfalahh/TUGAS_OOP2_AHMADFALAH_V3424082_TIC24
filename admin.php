<?php
include 'config.php';

// Cek apakah admin sudah login
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

// Proses update status pesanan
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_status'])) {
    $pesanan_id = $_POST['pesanan_id'];
    $status = $_POST['status'];
    
    $sql = "UPDATE pesanan SET status = '$status' WHERE id = $pesanan_id";
    if (mysqli_query($conn, $sql)) {
        $pesan_sukses = "Status pesanan berhasil diupdate!";
    }
}

// Ambil data produk dari database
$sql = "SELECT * FROM produk";
$result = mysqli_query($conn, $sql);
$produk = mysqli_fetch_all($result, MYSQLI_ASSOC);

// Ambil data pesanan
$sql_pesanan = "SELECT p.*, pr.nama as nama_produk FROM pesanan p 
                JOIN produk pr ON p.produk_id = pr.id 
                ORDER BY p.tanggal_pesan DESC";
$result_pesanan = mysqli_query($conn, $sql_pesanan);
$pesanan = mysqli_fetch_all($result_pesanan, MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Toko Etalase - Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="index.php">Toko Etalase - Admin</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Kembali ke Toko</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="logout.php">Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Admin Panel -->
    <section class="admin-section py-5">
        <div class="container">
            <?php if(isset($pesan_sukses)): ?>
                <div class="alert alert-success"><?php echo $pesan_sukses; ?></div>
            <?php endif; ?>
            
            <h2 class="text-center mb-5">Panel Admin - Kelola Produk</h2>
            
            <!-- Form Tambah/Edit Produk -->
            <div class="card mb-5">
                <div class="card-header">
                    <h4>Tambah/Edit Produk</h4>
                </div>
                <div class="card-body">
                    <form action="proses-edit.php" method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="id" id="produk_id">
                        <div class="mb-3">
                            <label for="nama" class="form-label">Nama Produk</label>
                            <input type="text" class="form-control" id="nama" name="nama" required>
                        </div>
                        <div class="mb-3">
                            <label for="deskripsi" class="form-label">Deskripsi</label>
                            <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="harga" class="form-label">Harga</label>
                            <input type="number" class="form-control" id="harga" name="harga" required>
                        </div>
                        <div class="mb-3">
                            <label for="kategori" class="form-label">Kategori</label>
                            <input type="text" class="form-control" id="kategori" name="kategori" placeholder="Contoh: elektronik, pakaian, makanan">
                        </div>
                        <div class="mb-3">
                            <label for="gambar" class="form-label">Gambar Produk</label>
                            <input type="file" class="form-control" id="gambar" name="gambar">
                            <small class="text-muted">Biarkan kosong jika tidak ingin mengubah gambar</small>
                        </div>
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <button type="reset" class="btn btn-secondary" id="btn-reset">Reset</button>
                            <button type="submit" class="btn btn-primary" name="action" value="tambah">Tambah Produk</button>
                            <button type="submit" class="btn btn-warning d-none" name="action" value="edit" id="btn-edit">Update Produk</button>
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- Daftar Produk -->
            <h3 class="mb-3">Daftar Produk</h3>
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Gambar</th>
                            <th>Nama</th>
                            <th>Kategori</th>
                            <th>Deskripsi</th>
                            <th>Harga</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($produk as $index => $item): ?>
                        <tr>
                            <td><?php echo $index + 1; ?></td>
                            <td><img src="images/<?php echo $item['gambar']; ?>" alt="<?php echo $item['nama']; ?>" width="50"></td>
                            <td><?php echo $item['nama']; ?></td>
                            <td><?php echo $item['kategori'] ?: '-'; ?></td>
                            <td><?php echo $item['deskripsi']; ?></td>
                            <td>Rp <?php echo number_format($item['harga'], 0, ',', '.'); ?></td>
                            <td>
                                <button class="btn btn-sm btn-warning edit-btn" 
                                        data-id="<?php echo $item['id']; ?>"
                                        data-nama="<?php echo $item['nama']; ?>"
                                        data-deskripsi="<?php echo $item['deskripsi']; ?>"
                                        data-harga="<?php echo $item['harga']; ?>"
                                        data-kategori="<?php echo $item['kategori']; ?>">Edit</button>
                                <a href="proses-edit.php?action=hapus&id=<?php echo $item['id']; ?>" 
                                   class="btn btn-sm btn-danger" 
                                   onclick="return confirm('Yakin ingin menghapus produk ini?')">Hapus</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            
            <!-- Daftar Pesanan dengan Radio Button Status -->
            <h3 class="mb-3 mt-5">Daftar Pesanan</h3>
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Pemesan</th>
                            <th>Produk</th>
                            <th>Jumlah</th>
                            <th>Metode Bayar</th>
                            <th>Pengiriman</th>
                            <th>Tanggal Pesan</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($pesanan as $index => $order): ?>
                        <tr>
                            <td><?php echo $index + 1; ?></td>
                            <td><?php echo $order['nama_pemesan']; ?></td>
                            <td><?php echo $order['nama_produk']; ?></td>
                            <td><?php echo $order['jumlah']; ?></td>
                            <td><?php echo ucfirst($order['metode_pembayaran']); ?></td>
                            <td><?php echo ucfirst($order['jenis_pengiriman']); ?></td>
                            <td><?php echo date('d/m/Y H:i', strtotime($order['tanggal_pesan'])); ?></td>
                            <td>
                                <form method="POST" action="admin.php" class="d-inline">
                                    <input type="hidden" name="pesanan_id" value="<?php echo $order['id']; ?>">
                                    <div class="btn-group" role="group">
                                        <input type="radio" class="btn-check" name="status" id="status_pending_<?php echo $order['id']; ?>" 
                                               value="pending" <?php echo ($order['status'] == 'pending') ? 'checked' : ''; ?>>
                                        <label class="btn btn-sm btn-outline-warning" for="status_pending_<?php echo $order['id']; ?>">Pending</label>

                                        <input type="radio" class="btn-check" name="status" id="status_proses_<?php echo $order['id']; ?>" 
                                               value="proses" <?php echo ($order['status'] == 'proses') ? 'checked' : ''; ?>>
                                        <label class="btn btn-sm btn-outline-info" for="status_proses_<?php echo $order['id']; ?>">Proses</label>

                                        <input type="radio" class="btn-check" name="status" id="status_selesai_<?php echo $order['id']; ?>" 
                                               value="selesai" <?php echo ($order['status'] == 'selesai') ? 'checked' : ''; ?>>
                                        <label class="btn btn-sm btn-outline-success" for="status_selesai_<?php echo $order['id']; ?>">Selesai</label>
                                    </div>
                                    <button type="submit" name="update_status" class="btn btn-sm btn-primary ms-1">Update</button>
                                </form>
                            </td>
                            <td>
                                <span class="badge bg-<?php 
                                    switch($order['status']) {
                                        case 'selesai': echo 'success'; break;
                                        case 'proses': echo 'info'; break;
                                        default: echo 'warning';
                                    }
                                ?>">
                                    <?php echo ucfirst($order['status'] ?: 'pending'); ?>
                                </span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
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
    <script>
        // Script untuk edit produk
        document.querySelectorAll('.edit-btn').forEach(button => {
            button.addEventListener('click', function() {
                const id = this.getAttribute('data-id');
                const nama = this.getAttribute('data-nama');
                const deskripsi = this.getAttribute('data-deskripsi');
                const harga = this.getAttribute('data-harga');
                const kategori = this.getAttribute('data-kategori');
                
                document.getElementById('produk_id').value = id;
                document.getElementById('nama').value = nama;
                document.getElementById('deskripsi').value = deskripsi;
                document.getElementById('harga').value = harga;
                document.getElementById('kategori').value = kategori;
                
                document.querySelector('button[value="tambah"]').classList.add('d-none');
                document.getElementById('btn-edit').classList.remove('d-none');
                
                // Scroll ke form
                document.querySelector('.card').scrollIntoView({ behavior: 'smooth' });
            });
        });
        
        document.getElementById('btn-reset').addEventListener('click', function() {
            document.querySelector('button[value="tambah"]').classList.remove('d-none');
            document.getElementById('btn-edit').classList.add('d-none');
        });
    </script>
</body>
</html>
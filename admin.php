<?php
require_once 'classes/Product.php';

$pbo = new Product();
$dataProduk = $pbo->read();
$title = "Admin Panel | Kelola Produk";
include_once 'templates/header2.php';
?>

<div class="container mt-5">
    <!-- Header Section -->
    <div class="row mb-5">
        <div class="col-md-8">
            <h2 class="fw-bold text-dark">
                <i class="bi bi-window-stack me-2 text-primary"></i>Dashboard Admin
            </h2>
            <p class="text-muted">Kelola semua produk di toko online Anda</p>
        </div>
        <div class="col-md-4 text-end">
            <a href="tambah.php" class="btn btn-primary btn-lg">
                <i class="bi bi-plus-circle me-2"></i>Tambah Produk
            </a>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted small mb-0">Total Produk</p>
                            <h3 class="fw-bold text-primary">
                                <?php
                                $temp = $pbo->read();
                                $count = 0;
                                while($temp->fetch_assoc()) $count++;
                                echo $count;
                                ?>
                            </h3>
                        </div>
                        <i class="bi bi-box-fill fs-1 text-primary opacity-25"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Product Table Section -->
    <div class="card border-0 shadow">
        <div class="card-header bg-light border-bottom">
            <h5 class="fw-bold mb-0">
                <i class="bi bi-table me-2"></i>Daftar Produk
            </h5>
        </div>
        <div class="card-body">
            <?php if($dataProduk && $dataProduk->num_rows > 0): ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr class="table-light">
                                <th class="fw-bold">ID</th>
                                <th class="fw-bold">Gambar</th>
                                <th class="fw-bold">Nama Produk</th>
                                <th class="fw-bold">Kategori</th>
                                <th class="fw-bold">Harga</th>
                                <th class="fw-bold">Deskripsi</th>
                                <th class="fw-bold">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($row = $dataProduk->fetch_assoc()): ?>
                                <tr class="align-middle">
                                    <td class="fw-bold text-muted small">#<?= $row['id_produk'] ?></td>
                                    <td>
                                        <?php 
                                        $gambar = !empty($row['gambar']) ? $row['gambar'] : 'placeholder.jpg';
                                        $gambar_path = 'images/produk/' . $gambar;
                                        ?>
                                        <img src="<?= $gambar_path ?>" alt="<?= htmlspecialchars($row['nama_produk']) ?>" style="max-width: 60px; height: 60px; object-fit: cover; border-radius: 5px;">
                                    </td>
                                    <td>
                                        <span class="fw-bold text-dark"><?= htmlspecialchars($row['nama_produk']) ?></span>
                                    </td>
                                    <td>
                                        <span class="badge bg-info text-dark"><?= htmlspecialchars($row['nama_kategori']) ?></span>
                                    </td>
                                    <td>
                                        <span class="fw-bold text-success"><?= $pbo->formatHarga($row['harga']) ?></span>
                                    </td>
                                    <td>
                                        <span class="text-muted small"><?= substr(htmlspecialchars($row['deskripsi']), 0, 30) ?>...</span>
                                    </td>
                                    <td>
                                        <a href="edit.php?id=<?= $row['id_produk'] ?>" class="btn btn-sm btn-warning me-1" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <a href="delete.php?id=<?= $row['id_produk'] ?>" class="btn btn-sm btn-danger" title="Hapus" onclick="return confirm('Yakin ingin menghapus produk ini?')">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="alert alert-info" role="alert">
                    <i class="bi bi-info-circle me-2"></i>
                    <strong>Tidak ada produk</strong> - Silakan tambahkan produk baru dengan klik tombol "Tambah Produk"
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Footer Info -->
    <div class="row mt-5">
        <div class="col-12">
            <div class="alert alert-light border" role="alert">
                <i class="bi bi-info-circle me-2 text-primary"></i>
                <small class="text-muted">
                    <strong>Tips:</strong> Klik tombol edit untuk mengubah detail produk, atau hapus untuk menghapus produk dari database.
                </small>
            </div>
        </div>
    </div>
</div>

<!-- Additional CSS for better styling -->
<style>
    .card {
        transition: all 0.3s ease;
    }
    
    .card:hover {
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    }

    .btn-sm {
        transition: all 0.2s ease;
    }

    .btn-sm:hover {
        transform: scale(1.1);
    }

    table tbody tr {
        transition: background-color 0.2s ease;
    }

    table tbody tr:hover {
        background-color: #f8f9fa;
    }
</style>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
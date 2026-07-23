<?php
require_once 'classes/Product.php';

$pesan = '';
if(isset($_POST['simpan'])) {
    $p = new Product();
    $gambar = '';
    
    // Proses upload gambar
    if(isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0) {
        $hasil = $p->uploadGambar($_FILES['gambar']);
        if($hasil['status']) {
            $gambar = $hasil['filename'];
        } else {
            $pesan = '<div class="alert alert-danger">' . $hasil['pesan'] . '</div>';
        }
    }
    
    // Jika upload berhasil atau tidak ada gambar, lanjut insert produk
    if(!$pesan) {
        $p->create($_POST['id_kat'], $_POST['nama'], $_POST['harga'], $_POST['desc'], $gambar);
        header("Location: admin.php");
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Produk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
    <form method="POST" enctype="multipart/form-data" class="p-4 border shadow mx-auto" style="max-width: 500px;">
        <h4>Tambah Produk</h4>
        <?= $pesan ?>
        <div class="mb-3">
            <label class="form-label">Nama Produk</label>
            <input type="text" name="nama" class="form-control" placeholder="Nama Produk" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Kategori</label>
            <select name="id_kat" class="form-control" required>
                <option value="1">Hardware</option>
                <option value="2">Software</option>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Harga</label>
            <input type="number" name="harga" class="form-control" placeholder="Harga" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Deskripsi</label>
            <textarea name="desc" class="form-control" placeholder="Deskripsi"></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Gambar Produk</label>
            <input type="file" name="gambar" class="form-control" accept="image/*">
            <small class="text-muted">Format: JPG, PNG, GIF (Max 2MB)</small>
        </div>
        <button name="simpan" class="btn btn-primary w-100">Simpan</button>    
       </form>
</body>
</html>

<?php
include_once __DIR__ . '../../config/Database.php';
include_once __DIR__ . '/ProductInterface.php';
include_once __DIR__ . '/LoggerTrait.php';

class Product extends Database implements ProductInterface {
    use LoggerTrait;
    
    private $upload_dir = 'images/produk/';
    private $max_size = 2097152; // 2MB
    private $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];

    public function hitungPajak() { return 0.11; } // PPN 11%
    public function getStatus() { return "Tersedia"; }

    public function read() {
        return $this->conn->query("SELECT p.*, k.nama_kategori FROM produk p JOIN kategori k ON p.id_kategori = k.id_kategori");
    }

    public function uploadGambar($file) {
        // Validasi file
        if($file['size'] > $this->max_size) {
            return ['status' => false, 'pesan' => 'Ukuran file terlalu besar (Max 2MB)'];
        }
        
        if(!in_array($file['type'], $this->allowed_types)) {
            return ['status' => false, 'pesan' => 'Format file tidak diizinkan. Gunakan JPG, PNG, atau GIF'];
        }
        
        // Buat folder jika belum ada
        if(!is_dir($this->upload_dir)) {
            mkdir($this->upload_dir, 0755, true);
        }
        
        // Generate nama file unik
        $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = uniqid('produk_') . '.' . $ext;
        $filepath = $this->upload_dir . $filename;
        
        // Upload file
        if(move_uploaded_file($file['tmp_name'], $filepath)) {
            return ['status' => true, 'filename' => $filename];
        } else {
            return ['status' => false, 'pesan' => 'Gagal upload gambar'];
        }
    }

    public function create($id_kat, $nama, $harga, $desc, $gambar = 'placeholder.jpg') {
        $res = $this->conn->query("INSERT INTO produk (id_kategori, nama_produk, harga, deskripsi, gambar) VALUES ('$id_kat', '$nama', '$harga', '$desc', '$gambar')");
        if($res) $this->logAction("Produk $nama ditambahkan.");
        return $res;
    }

    public function getById($id) {
        return $this->conn->query("SELECT * FROM produk WHERE id_produk = '$id'")->fetch_assoc();
    }

    public function update($id, $id_kat, $nama, $harga, $desc, $gambar = '') {
        if($gambar) {
            return $this->conn->query("UPDATE produk SET id_kategori='$id_kat', nama_produk='$nama', harga='$harga', deskripsi='$desc', gambar='$gambar' WHERE id_produk='$id'");
        } else {
            return $this->conn->query("UPDATE produk SET id_kategori='$id_kat', nama_produk='$nama', harga='$harga', deskripsi='$desc' WHERE id_produk='$id'");
        }
    }

    public function delete($id) {
        return $this->conn->query("DELETE FROM produk WHERE id_produk = '$id'");
    }

    public function formatHarga($angka) {
        $total = $angka + ($angka * $this->hitungPajak());
        return "Rp " . number_format($total, 0, ',', '.');
    }

    // Method untuk rating produk
    public function updateRating($id, $rating) {
        // Validasi rating 1-5
        if($rating < 1 || $rating > 5) {
            return ['status' => false, 'pesan' => 'Rating harus antara 1-5'];
        }
        
        $result = $this->conn->query("UPDATE produk SET rating = '$rating' WHERE id_produk = '$id'");
        if($result) {
            $this->logAction("Rating produk ID $id diubah menjadi $rating bintang.");
            return ['status' => true, 'pesan' => 'Rating berhasil diupdate'];
        } else {
            return ['status' => false, 'pesan' => 'Gagal update rating'];
        }
    }

    // Method untuk ambil rating produk
    public function getRating($id) {
        $result = $this->conn->query("SELECT rating FROM produk WHERE id_produk = '$id'");
        $data = $result->fetch_assoc();
        return $data['rating'] ?? 0;
    }

    // Method untuk tampilkan bintang rating
    public function displayRating($rating) {
        $stars = '';
        for($i = 1; $i <= 5; $i++) {
            if($i <= $rating) {
                $stars .= '<i class="bi bi-star-fill" style="color: #ffc107;"></i> ';
            } else {
                $stars .= '<i class="bi bi-star" style="color: #ddd;"></i> ';
            }
        }
        return $stars . '(' . $rating . '/5)';
    }
}

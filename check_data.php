<?php
require 'config/Database.php';

class CheckData extends Database {
    public function check() {
        echo "=== TABEL KATEGORI ===\n";
        $result = $this->conn->query("SELECT * FROM kategori");
        while($row = $result->fetch_assoc()) {
            echo "ID: {$row['id_kategori']} | Nama: {$row['nama_kategori']}\n";
        }
        
        echo "\n=== TABEL PRODUK ===\n";
        $result = $this->conn->query("SELECT * FROM produk");
        while($row = $result->fetch_assoc()) {
            echo "ID: {$row['id_produk']} | Nama: {$row['nama_produk']} | Kategori ID: {$row['id_kategori']} | Harga: {$row['harga']}\n";
        }
        
        echo "\n=== HASIL QUERY read() dengan JOIN ===\n";
        $result = $this->conn->query("SELECT p.*, k.nama_kategori FROM produk p JOIN kategori k ON p.id_kategori = k.id_kategori");
        if($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                echo "ID: {$row['id_produk']} | Nama: {$row['nama_produk']} | Kategori: {$row['nama_kategori']}\n";
            }
        } else {
            echo "Tidak ada data yang cocok!\n";
        }
    }
}

$db = new CheckData();
$db->check();
?>

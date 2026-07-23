<?php
require 'config/Database.php';

class SetupGambar extends Database {
    public function setup() {
        // Cek apakah kolom gambar sudah ada
        $result = $this->conn->query("SHOW COLUMNS FROM produk LIKE 'gambar'");
        
        if($result->num_rows == 0) {
            echo "Menambahkan kolom gambar ke database...\n";
            $this->conn->query("ALTER TABLE produk ADD COLUMN gambar VARCHAR(255) DEFAULT 'placeholder.jpg'");
            echo "✅ Kolom gambar sudah ditambahkan!\n";
        } else {
            echo "✅ Kolom gambar sudah ada.\n";
        }
        
        // Update produk yang belum punya gambar
        $this->conn->query("UPDATE produk SET gambar = 'placeholder.jpg' WHERE gambar IS NULL OR gambar = ''");
        
        echo "\n=== DAFTAR PRODUK ===\n";
        $result = $this->conn->query("SELECT id_produk, nama_produk, gambar FROM produk");
        while($row = $result->fetch_assoc()) {
            echo "ID: {$row['id_produk']} | Nama: {$row['nama_produk']} | Gambar: {$row['gambar']}\n";
        }
    }
}

$db = new SetupGambar();
$db->setup();
?>

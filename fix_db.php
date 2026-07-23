<?php
require 'config/Database.php';

class FixDB extends Database {
    public function fixSchema() {
        // Step 1: Drop foreign key
        $sql1 = "ALTER TABLE produk DROP FOREIGN KEY produk_ibfk_1";
        
        // Step 2: Drop UNIQUE key
        $sql2 = "ALTER TABLE produk DROP INDEX id_kategori";
        
        // Step 3: Recreate foreign key tanpa UNIQUE
        $sql3 = "ALTER TABLE produk ADD CONSTRAINT produk_ibfk_1 FOREIGN KEY (id_kategori) REFERENCES kategori (id_kategori)";
        
        if($this->conn->query($sql1)) {
            echo "✅ Step 1: Foreign key dihapus\n";
        } else {
            echo "❌ Error Step 1: " . $this->conn->error . "\n";
            return;
        }
        
        if($this->conn->query($sql2)) {
            echo "✅ Step 2: UNIQUE constraint dihapus\n";
        } else {
            echo "❌ Error Step 2: " . $this->conn->error . "\n";
            return;
        }
        
        if($this->conn->query($sql3)) {
            echo "✅ Step 3: Foreign key recreated\n";
        } else {
            echo "❌ Error Step 3: " . $this->conn->error . "\n";
            return;
        }
        
        echo "\n=== STRUKTUR TABEL SETELAH PERBAIKAN ===\n";
        $result = $this->conn->query("DESCRIBE produk");
        while($row = $result->fetch_assoc()) {
            echo "Field: {$row['Field']} | Key: {$row['Key']}\n";
        }
        echo "\n✅ DATABASE SIAP! Anda sekarang bisa menambah multiple produk dengan kategori yang sama.\n";
    }
}

$db = new FixDB();
$db->fixSchema();
?>

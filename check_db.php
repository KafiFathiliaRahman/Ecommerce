<?php
require 'config/Database.php';

class TestDB extends Database {
    public function checkSchema() {
        echo "=== STRUKTUR TABEL PRODUK ===\n";
        $result = $this->conn->query("DESCRIBE produk");
        while($row = $result->fetch_assoc()) {
            echo "Field: {$row['Field']} | Type: {$row['Type']} | Null: {$row['Null']} | Key: {$row['Key']} | Default: {$row['Default']}\n";
        }
        
        echo "\n=== SHOW CREATE TABLE ===\n";
        $result = $this->conn->query("SHOW CREATE TABLE produk");
        while($row = $result->fetch_assoc()) {
            echo $row['Create Table'] . "\n";
        }
    }
}

$db = new TestDB();
$db->checkSchema();
?>

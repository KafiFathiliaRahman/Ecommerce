<?php
require 'classes/Product.php';
$p = new Product();
$data = $p->read();
echo "Jumlah produk yang ditampilkan: " . $data->num_rows . "\n\n";
echo "Produk:\n";
while($row = $data->fetch_assoc()) {
    echo "- {$row['nama_produk']} ({$row['nama_kategori']}) : " . $p->formatHarga($row['harga']) . "\n";
}
?>

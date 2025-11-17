<?php 
require_once "Produk.php";
//buat objek
$produk = new Product("aplle", 20000);
echo $produk->getNama();
echo "<br>";
echo $produk->getHarga();
?>
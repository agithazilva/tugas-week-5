<?php
require_once "Mobil.php";
require_once "MobilSport.php";
 //objek mibil
 $brio = new mobil("Brio","Honda", 2020);
 echo $brio->infoMobil();

 //objek mobilsport
 $lambo = new mobilSport("Lamborgini", "Lamborgini", 2022);
 echo $lambo->infoMobil();
 echo $lambo->jalankanTurbo();
// $mobilSatu = new Mobil("Brio","Honda","2020");
// $mobilDua = new Mobil("Kijang","Toyota","1990");
// //$mobilSatu->nama = "Brio";
// //$mobilSatu->merk = "Honda";
// //$mobilSatu->warna ="Hitam";
// //$mobilSatu->tahun = "2018";
// //$mobilSatu->kecepatanMaksimal = 1500;

// // menampilkan data mobil
// echo "Nama  : $mobilSatu->nama <br>";
// echo "Merk  : $mobilSatu->merk <br>";
// echo "Warna : $mobilSatu->warna <br>";
// echo "Tahun : $mobilSatu->tahun <br>";
// //echo "KecepatanMaksimal : $mobilSatu->kecepatanMaksimal <br> <br>";

// $mobilSatu->tambahKecepatan();
// $mobilDua = new Mobil();
// ///$mobilDua->nama = "Kijang";
// //$mobilDua->merk= "Toyota";
// //$mobilDua->warna= "Hijau";
// //$mobilDua->tahun = "1990";
// //$mobilDua->kecepatanMaksimal = "1200";

// echo "Nama : $mobilDua->nama <br>";
// echo "Merk : $mobilDua->merk <br>";
// echo "Warna : $mobilDua->warna <br>";
// echo "Tahun : $mobilDua->tahun <br>";
// echo "KecepatanMaksimal : $mobilDua->kecepatanMaksimal <br>";


// //var_dump($mobilSatu); 
// //var_dump($mobilDua);
// ?>.
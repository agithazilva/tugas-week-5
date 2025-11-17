<?php 
class Product {
    //deklarasi variabel
    private string  $nama;
    private string $harga;

    function __construct(string $nama, int $harga)
    {
        $this->nama = $nama;
        $this->harga = $harga;
    }

    public function getNama(): string 
    {
        return $this->nama;

    }
       public function getHarga(): string 
    {
        return $this->harga;

    }
}
?>
<?php

class Toko {
    public $nama;
    public $stok;

    public function __construct($nama, $stok) {
        // Menggunakan $this untuk mengisi properti objek
        $this->nama = $nama;
        $this->stok = $stok;
    }

    public function cekStok() {
        // Menggunakan $this untuk mengakses properti objek saat ini
        return "Stok di " . $this->nama . " tersisa: " . $this->stok;
    }
}

// Membuat objek
$toko1 = new Toko("Toko Maju Jaya", 50);

// Menjalankan method
echo $toko1->cekStok(); 
?>

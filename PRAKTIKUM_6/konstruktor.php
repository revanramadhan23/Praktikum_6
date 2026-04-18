<?php
class mobil {
    public $merk;
    public $warna;

    public function __construct($merk, $warna) {
        $this->merk - $merk;
        $this->warna = $warna;
        echo "Mobil $this->merk dengan warna $this->warna telah dibuat.<br>";
    }

    public function jalankan() {
        echo "Mobil $this->merk sedang berjalan.<br>"; 
    }

    public function __destruct() {
        echo "Mobil $this->merk telah di hentikan dan di hapus dari memori.<br>";
    }
}

$mobil1 = new mobil("Toyota", "Merah");
$mobil1->jalankan();

?>
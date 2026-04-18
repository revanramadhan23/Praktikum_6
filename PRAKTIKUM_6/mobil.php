<?php
class mobil {
    public $warna;
    private $merk;
    protected $ukuran;

    public function __construct($warna, $merk, $ukuran) {
        $this->warna = $warna;
        $this->merk = $merk;
        $this->ukuran = $ukuran;
    }

    public function getMerk() {
        return $this->merk;
    }

}
$mobilbaru = new mobil("Merah", "Toyota", "Sedang");

echo "Warna mobil: " . $mobilbaru->warna;

?>

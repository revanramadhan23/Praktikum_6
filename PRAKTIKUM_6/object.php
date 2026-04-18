<?php
class mobil {
    public $warna;
    
    public function seWarna($warna) {
        $this->warna = $warna;
    }

    public function getWarna() {
        return $this->warna;
    }
}

$mobil1 = new mobil();
$mobil1->setWarna("Merah");

$mobil2 = new mobil();
$mobil2->setWarna("Biru");

echo "Warna mobil pertama: " . $mobil1->getWarna() . "<br>";
echo "Warna mobil kedua: " . $mobil2->getWarna();
?>
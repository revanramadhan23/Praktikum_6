<?php
class mobil {
    public $merk;
    private $kecepatanmaximum;
    protected $jumlahpintu;

    public function __construct ($merk, $kecepatan, $pintu) {
        $this->merk = $merk;
        $this->kecepetanmaximum = $kecepatan;
        $this->jumlahpintu = $pintu;
    }

    public function getkecepatanmaximum () {
        return $this->kecepetanmaximum;
    }

    protected function getjumlahpintu () {
        return $this->jumlahpintu;
    }
}

$mobil1 = new mobil("Toyota", 180, 4);
echo "Merk Mobil: " . $mobil->merk . "<br>";
echo "Kecepatan Maximum" . $mobil1->getkecepatanmaximum() . "km/jam<br>";

?>
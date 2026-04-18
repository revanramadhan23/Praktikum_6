<?php
class mobil {
    public function maju() {
        echo "Mobil bergerak maju";
    }

    public function berhenti() {
        echo "Mobil berhenti";
    }

    public function belok() {
        echo "Mobil berbelok ke " . $arah;
    }
}

$mycar = new mobil();

$mycar->maju();
$mycar->berhenti();
$mycar->belok("kanan");
?>

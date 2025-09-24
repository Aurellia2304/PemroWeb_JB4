<?php

class Resto {
    public function hitungPersenKursiKosong() {
        $totalKursi = 45;
        $kursiTerisi = 28;

        $kursiKosong = $totalKursi - $kursiTerisi;
        $persentaseKursiKosong = ($kursiKosong / $totalKursi) * 100;

        echo "Jumlah kursi yang masih kosong adalah: " . $kursiKosong . " kursi.<br>";
        echo "Persentase kursi yang masih kosong adalah: " . $persentaseKursiKosong . "%.";
    }
}

$resto = new Resto();
echo "=== PERHITUNGAN KURSI RESTO ===<br>";
$resto->hitungPersenKursiKosong();

?>
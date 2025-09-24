<?php
$hargaProduk = 120000;
$diskon = 0.20; // 20%
$batasDiskon = 100000;

echo "=== PROGRAM HITUNG HARGA SETELAH DISKON ===<br><br>";

echo "Harga produk: Rp " . number_format($hargaProduk, 0, ',', '.') . "<br>";
echo "Batas diskon: Rp " . number_format($batasDiskon, 0, ',', '.') . "<br>";
echo "Diskon: " . ($diskon * 100) . "%<br><br>";

if ($hargaProduk > $batasDiskon) {
    $jumlahDiskon = $hargaProduk * $diskon;
    $hargaSetelahDiskon = $hargaProduk - $jumlahDiskon;
    
    echo "Status: <strong>Mendapatkan diskon</strong><br>";
    echo "Jumlah diskon: Rp " . number_format($jumlahDiskon, 0, ',', '.') . "<br>";
    echo "Harga setelah diskon: <strong>Rp " . number_format($hargaSetelahDiskon, 0, ',', '.') . "</strong><br>";
} else {
    $hargaSetelahDiskon = $hargaProduk;
    echo "Status: <strong>Tidak mendapatkan diskon</strong> (harga di bawah batas)<br>";
    echo "Harga yang harus dibayar: <strong>Rp " . number_format($hargaSetelahDiskon, 0, ',', '.') . "</strong><br>";
}

echo "<br><strong>Rincian Perhitungan:</strong><br>";
if ($hargaProduk > $batasDiskon) {
    echo "Diskon = Harga × Persentase Diskon<br>";
    echo "Diskon = Rp " . number_format($hargaProduk, 0, ',', '.') . " × 20%<br>";
    echo "Diskon = Rp " . number_format($hargaProduk, 0, ',', '.') . " × 0.20<br>";
    echo "Diskon = Rp " . number_format($jumlahDiskon, 0, ',', '.') . "<br><br>";
    
    echo "Harga Setelah Diskon = Harga - Diskon<br>";
    echo "Harga Setelah Diskon = Rp " . number_format($hargaProduk, 0, ',', '.') . " - Rp " . number_format($jumlahDiskon, 0, ',', '.') . "<br>";
    echo "Harga Setelah Diskon = Rp " . number_format($hargaSetelahDiskon, 0, ',', '.') . "<br>";
}
?>
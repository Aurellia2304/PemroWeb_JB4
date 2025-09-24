<?php
$dataSiswa = [
    ['Alice', 85],
    ['Bob', 92],
    ['Charlie', 78],
    ['David', 64],
    ['Eva', 90]
];

$totalNilai = 0;
foreach ($dataSiswa as $siswa) {
    $totalNilai += $siswa[1];
}

$rataRata = $totalNilai / count($dataSiswa);

$siswaDiAtasRata = [];
foreach ($dataSiswa as $siswa) {
    if ($siswa[1] > $rataRata) {
        $siswaDiAtasRata[] = $siswa;
    }
}

echo "Daftar Nilai Seluruh Siswa:<br>";
foreach ($dataSiswa as $siswa) {
    echo "{$siswa[0]}: {$siswa[1]}<br>";
}

echo "<br>Rata-rata kelas: " . number_format($rataRata, 2) . "<br><br>";

echo "Daftar Siswa dengan Nilai di Atas Rata-rata:<br>";
foreach ($siswaDiAtasRata as $siswa) {
    echo "{$siswa[0]}: {$siswa[1]}<br>";
}

echo "<br><strong>Detail Perhitungan:</strong><br>";
echo "Total nilai: $totalNilai<br>";
echo "Jumlah siswa: " . count($dataSiswa) . "<br>";
echo "Rata-rata = $totalNilai / " . count($dataSiswa) . " = " . number_format($rataRata, 2) . "<br>";
echo "Siswa di atas rata-rata: " . count($siswaDiAtasRata) . " orang";
?>
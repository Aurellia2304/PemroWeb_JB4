<?php
$nilaiSiswa = [85, 92, 78, 64, 90, 75, 88, 79, 70, 96];

echo "Daftar Nilai Siswa: " . implode(", ", $nilaiSiswa) . "<br>";

sort($nilaiSiswa);
echo "Nilai setelah diurutkan: " . implode(", ", $nilaiSiswa) . "<br>";

$nilaiYangDihitung = array_slice($nilaiSiswa, 2, -2);
echo "Nilai yang dihitung (setelah mengabaikan 2 terendah dan 2 tertinggi): " . implode(", ", $nilaiYangDihitung) . "<br>";

$totalNilai = array_sum($nilaiYangDihitung);
echo "Total nilai: " . $totalNilai . "<br>";

$jumlahNilai = count($nilaiYangDihitung);
$rataRata = $totalNilai / $jumlahNilai;
echo "Rata-rata nilai: " . number_format($rataRata, 2) . "<br>";

echo "<br><strong>Detail Perhitungan:</strong><br>";
echo "2 nilai terendah yang diabaikan: " . $nilaiSiswa[0] . ", " . $nilaiSiswa[1] . "<br>";
echo "2 nilai tertinggi yang diabaikan: " . $nilaiSiswa[count($nilaiSiswa)-2] . ", " . $nilaiSiswa[count($nilaiSiswa)-1] . "<br>";
echo "Jumlah nilai yang dihitung: " . $jumlahNilai . " nilai<br>";
echo "Total nilai: " . $totalNilai . "<br>";
echo "Rata-rata: " . $totalNilai . " / " . $jumlahNilai . " = " . number_format($rataRata, 2);
?>
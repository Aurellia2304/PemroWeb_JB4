<?php
$daftarNilai = [
    'Matematika' => [
        ['Alice', 85],
        ['Bob', 92],
        ['Charlie', 78],
    ],
    'Fisika' => [
        ['Alice', 90],
        ['Bob', 88],
        ['Charlie', 75],
    ],
    'Kimia' => [
        ['Alice', 92],
        ['Bob', 80],
        ['Charlie', 85],
    ],
];

$matakuliah = 'Fisika';

echo "Daftar nilai mahasiswa dalam mata kuliah $matakuliah: <br>";

foreach ($daftarNilai[$matakuliah] as $nilai) {
    echo "Nama: {$nilai[0]}, Nilai: {$nilai[1]} <br>";
}

echo "<br>";

foreach ($daftarNilai as $mataKuliah => $nilaiMahasiswa) {
    echo "Mata kuliah: $mataKuliah <br>";
    foreach ($nilaiMahasiswa as $nilai) {
        echo "- {$nilai[0]}: {$nilai[1]} <br>";
    }
    echo "<br>";
}
?>
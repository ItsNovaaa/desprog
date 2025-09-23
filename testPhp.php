<?php
//  $jumlahlahan = 10;
//  $tanamanperlahan = 5;
//  $buahpertanaman = 10;
//  $jumlahbuha= 0;

// //  while ($jarakSaatIni < $jarakTarget) {
// //      $jarakSaatIni += $peningkatanHarian;
// //      $hari++;
// //  }

//     for ($i = 1 ; $i <= $jumlahlahan; $i++) {
//         $jumlahbuha += ($tanamanperlahan * $buahpertanaman);
//     }

//  echo "Buah yg dipanen $jumlahbuha";

// $skorUjian = [85,92,58,64,90,55,88,79,70,96];
// $totalSkor = 0 ;


// foreach ($skorUjian as $skor) {
//     $totalSkor += $skor;
//     $rataSkor = $totalSkor / count($skorUjian);
// }

// $nilaiTerbesar = max($skorUjian);
// $nilaiTerkcecil = min($skorUjian);
// echo "Total skor ujian: $totalSkor <br>";
// echo "skor ujian terbesar: $nilaiTerbesar<br>";
// echo "skor ujian terkecil: $nilaiTerkcecil<br>";
// echo "Rata Skor: $rataSkor<br>";

// $harga = 120000;
// $diskon = 20/100;

// if ($harga > 100000) {
//     $harga = $harga - ($harga * $diskon);
//     echo "Harga yang dibeli: $harga";
// }

// // <?php
// $poin = 650;

// $dapatHadiah = ($poin > 500) ? "YA" : "TIDAK";

// echo "Total skor pemain adalah: $poin <br>";
// echo "Apakah pemain mendapatkan hadiah tambahan? $dapatHadiah";


// $nilaiMahasiswa = [85,92,78,64,90,55,88,79,70,96];

// $nilaiLulus = [];

// foreach ($nilaiMahasiswa as $nilai) {
//     if ($nilai > 70) {
//         $nilaiLulus[] = $nilai;
//     }
// }

// echo "Nilai Mahasiswa yang lulus: <br> ". implode(', ', $nilaiLulus);

// $daftarkaryan = [
//     ['alice',7],
//     ['bob',3],
//     ['charlie',9],
//     ['david',5],
//     ['eva',6],
// ];

// $karywanpengalamanlima = [];
// foreach ($daftarkaryan as $karyan) {
//     if ($karyan[1] > 5) {
//         $karywanpengalamanlima[] = $karyan[0];
//     }
// }

// echo "Karyan yang memiliki pengalaman yang lebih dari 5 hari: <br>";
// echo implode(', ', $karywanpengalamanlima);

// $daftarNilai = [
//     'matematika' => [
//         ['alice',85],
//         ['bob',92],
//         ['charlie',78],
//     ],
//     'fisika' => [
//         ['alice',90],
//         ['bob',88],
//         ['charlie',75],
//     ],
//     'kimia' => [
//         ['alice',92],
//         ['bob',80],
//         ['charlie',85],
//     ],
// ];

// $mataKuliah = 'fisika';
// echo "Nilai mata kuliah: $mataKuliah <br>";
// echo "Nilai mata kuliah yang diberikan oleh semua: <br>";
// foreach ($daftarNilai[$mataKuliah] as $nilai) {
//     echo $nilai[0] . ' => ' . $nilai[1] . '<br>';
// }



$nilaiSiswa = [
    ['Alice', 85],
    ['Bob', 92],
    ['Charlie', 78],
    ['David', 64],
    ['Eva', 90]
];


$totalNilai = 0;

foreach ($nilaiSiswa as $siswa) {
    $totalNilai += $siswa[1]; 
}

$jumlahSiswa = count($nilaiSiswa);

$rataRata = $totalNilai / $jumlahSiswa;

echo "Nilai rata-rata kelas adalah: " . $rataRata . "\n\n<br>";

echo "Daftar siswa dengan nilai di atas rata-rata:\n";
foreach ($nilaiSiswa as $siswa) {
    if ($siswa[1] > $rataRata) {
        echo $siswa[0] . ": " . $siswa[1] . "\n";
    }
}

?>
<?php

//Data siswa
$siswa = [
    "Raka" => [88, 76, 92],
    "Sinta" => [65, 70, 60],
    "Fajar" => [95, 90, 98],
    "Maya" => [72, 68, 80]
];

//Function menghitung rata-rata
function hitungRata($nilai) {
    return array_sum($nilai) / count($nilai);
}

//Function menentukan grade
function tentukanGrade($rata) {
    if ($rata >= 85) {
        return "A";
    } elseif ($rata >= 75) {
        return "B";
    } elseif ($rata >= 60) {
        return "C";
    } else {
        return "D";
    }
}

$total_kelas = 0;
$jumlah_siswa = count($siswa);

$nilai_tertinggi = 0;
$nama_tertinggi = "";

//Perulangan data siswa
foreach ($siswa as $nama => $nilai) {

    $rata = hitungRata($nilai);
    $grade = tentukanGrade($rata);

    if ($rata >= 75) {
        $status = "Lulus";
    } else {
        $status = "Belum Lulus";
    }

    echo "$nama | ";
    echo number_format($rata, 2) . " | ";
    echo "$grade | $status <br>";

    $total_kelas += $rata;

    if ($rata > $nilai_tertinggi) {
        $nilai_tertinggi = $rata;
        $nama_tertinggi = $nama;
    }
}

//Menghitung rata-rata kelas
$rata_kelas = $total_kelas / $jumlah_siswa;

echo "<br>";
echo "Rata-rata kelas: ";
echo number_format($rata_kelas, 2) . "<br>";

echo "Tertinggi: $nama_tertinggi (";
echo number_format($nilai_tertinggi, 2) . ")";

?>

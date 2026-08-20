<?php

$angka = -90;

if ($angka < 1 || $angka > 100) {
    echo "Angka hanya boleh dari rentang 1 - 100.";
} else {
    if ($angka >= 91 && $angka <= 100) {
        $predikat = "Lulus";
        $grade    = "A";
    } else if ($angka >= 81 && $angka <= 90) {
        $predikat = "Lulus";
        $grade    = "B";
    } else if ($angka >= 71 && $angka <= 80) {
        $predikat = "Lulus";
        $grade    = "C";
    } else {
        $predikat = "Tidak Lulus";
        $grade    = "D";
    }

    echo "Nilai: " . $angka . "<br>";
    echo "Predikat: " . $predikat . "<br>";
    echo "Grade: " . $grade . "<br>";
}

?>
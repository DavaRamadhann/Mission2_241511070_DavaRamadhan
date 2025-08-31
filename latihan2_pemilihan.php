<?php

$nilai = 75;
$keterangan = "";

if ($nilai >= 80) {
    $keterangan = "Sangat Baik (A)";
} elseif ($nilai >= 70) {
    $keterangan = "Baik (B)";
} elseif ($nilai >= 60) {
    $keterangan = "Cukup (C)";
} else {
    $keterangan = "Kurang (D)";
}

echo "<h1>Hasil Penilaian</h1>";
echo "<p>Nilai Anda: " . $nilai . "</p>";
echo "<p>Keterangan: " . $keterangan . "</p>";

?>
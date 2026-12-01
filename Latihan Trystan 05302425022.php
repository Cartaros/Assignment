<?php
$nilai = 95;
$nama = "Trystan";

switch ($nilai) {
    case $nilai >= 85:
        echo "selamat $nama, anda lulus dengan predikat A";
    break;
    case $nilai >= 75:
        echo "selamat $nama, anda lulus dengan predikat B";
    break;
    case $nilai >= 60:
        echo "selamat $nama, anda lulus dengan predikat C";
    break;
    case $nilai >= 40:
        echo "selamat $nama, anda lulus dengan predikat D";
    break;
    case $nilai <= 39:
        echo "$nama, nilai anda tidak mencukupi. Anda mendapatkan predikat E";
    break;
    default:
        echo "Nilai tidak valid";
}
?>
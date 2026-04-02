<?php

echo "<h2>1. Satu Kondisi Positif</h2>";
$hujan = true;

if ($hujan) {
    echo "Topiku akan basah<br>";
}


echo "<h2>2. Satu Kondisi Negatif</h2>";
$topi_kering = false;

if (!$topi_kering) {
    echo "Aku menjemur topiku terlebih dahulu<br>";
}


echo "<h2>3. Dua Kondisi</h2>";
$topi = "kotor";

if ($topi == "kotor") {
    echo "Aku akan mencuci topiku<br>";
} else {
    echo "Aku akan memakai topiku<br>";
}


echo "<h2>4. Lebih dari 2 Kondisi</h2>";
$kondisi = "kotor biasa";

if ($kondisi == "sangat kotor dan berlumpur") {
    echo "Cuci deep clean dan sikat khusus<br>";
} elseif ($kondisi == "kotor dan terkena minyak") {
    echo "Gunakan cairan pembersih khusus<br>";
} elseif ($kondisi == "kotor biasa") {
    echo "Cuci standar<br>";
} elseif ($kondisi == "berdebu") {
    echo "Cukup dilap atau disikat ringan<br>";
} elseif ($kondisi == "bersih") {
    echo "Tidak perlu dicuci<br>";
} else {
    echo "Perlu pengecekan manual<br>";
}


echo "<h2>5. Kondisi Bersarang (Nested)</h2>";
$jenis = "kain";
$kotor = "sedang";

if ($jenis == "kain") {

    if ($kotor == "berat") {
        echo "Cuci dan rendam terlebih dahulu<br>";
    } elseif ($kotor == "sedang") {
        echo "Cuci dengan sabun khusus kain<br>";
    } else {
        echo "Cukup disikat atau dilap<br>";
    }

} elseif ($jenis == "kulit") {

    if ($kotor == "berat") {
        echo "Gunakan pembersih kulit khusus<br>";
    } elseif ($kotor == "sedang") {
        echo "Gunakan leather cleaner<br>";
    } else {
        echo "Lap dengan kain microfiber<br>";
    }

}


echo "<h2>6. Menggunakan AND (&&)</h2>";
$aktivitas = "olahraga";
$cuaca = "panas";

if ($aktivitas == "olahraga" && $cuaca == "panas") {
    echo "Pakai topi olahraga<br>";
} elseif ($aktivitas == "bepergian" && $cuaca == "panas") {
    echo "Pakai topi lebar<br>";
} elseif ($aktivitas == "santai" && $cuaca == "cerah") {
    echo "Pakai topi kasual<br>";
} else {
    echo "Sesuaikan dengan kebutuhan<br>";
}


echo "<h2>7. Menggunakan OR (||)</h2>";
$tempat = "luar";
$kegiatan = "olahraga";

if ($tempat == "luar" && ($kegiatan == "olahraga" || $kegiatan == "jalan-jalan")) {
    echo "Topi dipakai untuk melindungi dari panas<br>";
} elseif ($tempat == "dalam" && ($kegiatan == "bersantai" || $kegiatan == "istirahat")) {
    echo "Topi tidak perlu dipakai<br>";
} else {
    echo "Sesuaikan dengan kebutuhan<br>";
}

?>
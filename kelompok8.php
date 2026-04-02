<?php

// 1. Hanya satu kondisi positif
echo "<h3>1. Hanya satu kondisi positif</h3>";
$kegiatan = "olahraga";
if ($kegiatan == "olahraga") {
    echo "Saya memakai baju olahraga.<br>";
}


// 2. Hanya satu kondisi negatif
echo "<h3>2. Hanya satu kondisi negatif</h3>";
$ukuran_baju = "tidak pas";

if ($ukuran_baju == "tidak pas") {
    echo "Baju tersebut tidak dipakai.<br>";
}


// 3. Dua kondisi
echo "<h3>3. Dua kondisi</h3>";
$baju = "kotor";

if ($baju == "kotor") {
    echo "Baju akan saya cuci.<br>";
} else {
    echo "Baju akan saya pakai.<br>";
}


// 4. Lebih dari 2 kondisi
echo "<h3>4. Lebih dari 2 kondisi</h3>";
$model_baju = "hoodie";

if ($model_baju == "kaos") {
    echo "Dipakai saat santai.<br>";
} elseif ($model_baju == "kemeja") {
    echo "Dipakai saat kegiatan sekolah.<br>";
} elseif ($model_baju == "jaket") {
    echo "Dipakai saat cuaca dingin.<br>";
} elseif ($model_baju == "hoodie") {
    echo "Dipakai saat jalan-jalan.<br>";
} elseif ($model_baju == "seragam") {
    echo "Dipakai saat upacara.<br>";
} elseif ($model_baju == "olahraga") {
    echo "Dipakai saat berolahraga.<br>";
} else {
    echo "Model baju tidak dikenali.<br>";
}


// 5. Kondisi bersarang
echo "<h3>5. Kondisi bersarang</h3>";
$jenis_baju = "jaket";
$cuaca = "hujan";

if ($jenis_baju == "jaket") {

    if ($cuaca == "hujan") {
        echo "Jaket dipakai.<br>";
    } elseif ($cuaca == "dingin") {
        echo "Jaket dipakai agar hangat.<br>";
    } elseif ($cuaca == "panas") {
        echo "Jaket tidak dipakai.<br>";
    }

} elseif ($jenis_baju == "kaos") {

    $kegiatan = "santai";

    if ($kegiatan == "santai") {
        echo "Kaos dipakai di rumah.<br>";
    } elseif ($kegiatan == "olahraga") {
        echo "Kaos bisa dipakai untuk olahraga ringan.<br>";
    }

} else {
    echo "Jenis baju tidak dikenali.<br>";
}


// 6. Menggunakan syarat DAN
echo "<h3>6. Menggunakan syarat DAN</h3>";
$baju_bersih = true;
$kegiatan = "acara penting";

if ($baju_bersih && $kegiatan == "acara penting") {
    echo "Baju dipakai ke acara penting.<br>";
}

if ($baju_bersih && $kegiatan == "santai") {
    echo "Baju dipakai dengan nyaman.<br>";
}


// 7. Menggunakan syarat ATAU
echo "<h3>7. Menggunakan syarat ATAU</h3>";
$kegiatan = "olahraga";

if ($kegiatan == "olahraga" || $kegiatan == "santai") {
    echo "Memakai kaos atau baju olahraga.<br>";
} elseif ($kegiatan == "sekolah" || $kegiatan == "upacara") {
    echo "Memakai seragam sekolah.<br>";
}

?>
<?php
// Function tampil data (pakai while biar beda lagi)
function cetakGame($arr){
    $i = 0;
    while($i < count($arr)){
        echo ($i+1) . ". " . strtoupper($arr[$i]) . "\n";
        $i++;
    }
}

// Data game
$dataGame = [
    'The Witcher 3',
    'Skyrim',
    'GTA V',
    'Red Dead Redemption 2',
    'Cyberpunk 2077',
    'Elden Ring',
    'Minecraft'
];

echo "### DAFTAR GAME ###\n";
cetakGame($dataGame);

echo "\n";

// Cek tipe data (pakai var_dump biar beda gaya)
echo "Pengecekan tipe:\n";
var_dump(is_array($dataGame));
echo "\n\n";

// Hitung jumlah (pakai variabel beda)
$total = count($dataGame);
echo "Total data game: $total\n\n";

// Urutkan manual (pakai asort biar beda lagi)
echo "### SORT ASC (ASORT) ###\n";
asort($dataGame);
cetakGame($dataGame);

echo "\n";

// Ambil nilai unik (meskipun sama, ini nambah variasi)
echo "### UNIQUE DATA ###\n";
$unik = array_unique($dataGame);
cetakGame($unik);

echo "\n";

// Random game (cara beda lagi)
shuffle($dataGame);
$pilihan = current($dataGame);

// Ambil substring tengah (biar beda dari depan/belakang)
$panjang = strlen($pilihan);
$tengah = substr($pilihan, floor($panjang/2)-2, 4);

echo "Game pilihan: $pilihan\n";
echo "Potongan tengah: $tengah\n";
?>
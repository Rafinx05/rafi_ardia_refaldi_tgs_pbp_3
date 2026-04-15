<?php 
// Function untuk menampilkan list
function tampilListGame($games){
    $index = 1;
    foreach($games as $g){
        echo "- Game ke-$index: $g \n";
        $index++;
    }
}

// Data game
$listGame = [
    'The Witcher 3',
    'Skyrim',
    'GTA V',
    'Red Dead Redemption 2',
    'Cyberpunk 2077',
    'Elden Ring',
    'Minecraft'
];

echo "=== LIST GAME === \n";
tampilListGame($listGame);

echo "\n";

// Cek array
echo "Cek tipe data: \n";
if(is_array($listGame)){
    echo "-> Variabel ini bertipe array\n\n";
}else{
    echo "-> Bukan array\n\n";
}

// Hitung jumlah data
$jumlah = count($listGame);
echo "Total game tersedia: $jumlah\n\n";

// Urutkan A-Z
echo "=== SORTING GAME (A-Z) === \n";
sort($listGame);
tampilListGame($listGame);

echo "\n";

// Acak data
echo "=== SHUFFLE GAME === \n";
shuffle($listGame);
tampilListGame($listGame);

echo "\n";

// Ambil 1 game random
$randomGame = $listGame[0];
$potongNama = substr($randomGame, 0, 5);

echo "Game random: $randomGame\n";
echo "5 huruf awal: $potongNama\n";
?>
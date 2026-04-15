<?php 
// Function tampil data (pakai for biar beda)
function showGames($data){
    for($i = 0; $i < count($data); $i++){
        echo "[" . ($i+1) . "] " . $data[$i] . "\n";
    }
}

// Data game
$gamesData = [
    'The Witcher 3',
    'Skyrim',
    'GTA V',
    'Red Dead Redemption 2',
    'Cyberpunk 2077',
    'Elden Ring',
    'Minecraft'
];

echo "===== DATA GAME =====\n";
showGames($gamesData);

echo "\n";

// Validasi array
echo "Validasi data:\n";
echo is_array($gamesData) ? "Data berbentuk array\n\n" : "Bukan array\n\n";

// Jumlah data
echo "Jumlah game: " . count($gamesData) . "\n\n";

// Urutkan Z-A (biar beda dari temenmu)
echo "===== SORT DESC =====\n";
rsort($gamesData);
showGames($gamesData);

echo "\n";

// Balik urutan
echo "===== REVERSE ORDER =====\n";
$dibalik = array_reverse($gamesData);
showGames($dibalik);

echo "\n";

// Ambil random pakai array_rand (beda cara)
$indexRandom = array_rand($gamesData);
$gameAcak = $gamesData[$indexRandom];

// Ambil 3 huruf terakhir (beda dari sebelumnya)
$potongan = substr($gameAcak, -3);

echo "Game terpilih: $gameAcak\n";
echo "3 huruf terakhir: $potongan\n";
?>
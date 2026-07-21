<?php
$databaseHost = 'localhost';
$databaseName = 'perpustakaan';
$databaseUsername = 'root';
$databasePassword = '';

$mysql = mysqli_connect($databaseHost, $databaseUsername, $databasePassword, $databaseName);
if($mysql == TRUE){
}else{
    echo "gagal terhubung";
}

// ponytail: satu fungsi escape dipake semua halaman yang include file ini,
// biar data dari database ga langsung nge-print jadi HTML mentah (celah XSS).
function esc($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
?>         
<?php

$databaseHost = "localhost";
$databaseUsername = "root";
$databasePassword = "";
$databaseName = "php_barang";

//buat koneksi
$mysqli = mysqli_connect(
    $databaseHost,
    $databaseUsername,
    $databasePassword,
    $databaseName
); 

//cek koneksi
if(!$mysqli){
    die("Koneksi Gagal". mysqli_connect_error());
} else{
    // echo "Koneksi Berhasil Selamatttttt..";
}

?>
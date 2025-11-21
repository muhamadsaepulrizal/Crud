<?php 
include_once("../conn/konfigurasi.php");

if(isset($_GET['id'])){
    $id = $_GET['id'];

    //query hapus data
    mysqli_query($mysqli, "DELETE FROM barang WHERE id=$id");

    header("Location: ../index.php");
    exit;
}
?>
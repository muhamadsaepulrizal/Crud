<?php
include_once("../conn/konfigurasi.php");

if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $nama = $_POST['nama'];
    $harga = $_POST['harga'];
    $jumlah = $_POST['jumlah'];
    $gambar_lama = $_POST['gambar_lama'];

    $gambar = $gambar_lama;

    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === 0 && $_FILES['gambar']['name'] != '') {
    $file_extension = pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION);
    $gambar = uniqid() . '.' . $file_extension;

    // pindahkan file baru ke folder uploads
    move_uploaded_file($_FILES['gambar']['tmp_name'], "../uploads/" . $gambar);

    // hapus file lama jika ada
    if (!empty($gambar_lama) && file_exists("../uploads/" . $gambar_lama)) {
        unlink("../uploads/" . $gambar_lama);
    }
    } else {
        // tidak upload gambar baru, tetap pakai gambar lama
        $gambar = $gambar_lama;
    }


    // update data barang
    $result = mysqli_query($mysqli, "UPDATE barang 
        SET nama='$nama', harga='$harga', jumlah='$jumlah', gambar='$gambar' 
        WHERE id=$id");

    header("Location: ../index.php");
    exit;
}

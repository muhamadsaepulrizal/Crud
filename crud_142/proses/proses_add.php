<?php
include_once("../conn/konfigurasi.php");

//jika tombol di klik dibagian button "submit"
if(isset($_POST['submit'])){
    $nama = $_POST['nama'];
    $harga = $_POST['harga'];
    $jumlah  = $_POST['jumlah'];

    $gambar = '';

    //cek adakah foto yang di upload
    if(isset($_FILES['gambar']) && $_FILES['gambar']['name'] != ''){
        //ambil ekstensi dari gambar
        $file_extension = pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION);

        //generate nama gambar (unik)
        $gambar = uniqid() . '.' . $file_extension;

        //pindahkan gambar ke folder upload
        move_uploaded_file($_FILES['gambar']['tmp_name'], "../uploads/" . $gambar);
    }

    //memasukkan data ke database
    $result = mysqli_query($mysqli, "INSERT INTO barang (nama, harga, jumlah, gambar) VALUES('$nama', '$harga', '$jumlah', '$gambar')");

    header("Location: ../index.php");
    exit;
}

?>
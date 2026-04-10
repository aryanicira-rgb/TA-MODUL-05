<?php
include "koneksi.php";

$nama = $_POST['nama'];
$lokasi = $_POST['lokasi'];
$harga = $_POST['harga'];

$nama_file = $_FILES['foto']['name'];
$tmp = $_FILES['foto']['tmp_name'];

move_uploaded_file($tmp,"upload/".$nama_file);

mysqli_query($conn,"INSERT INTO wisata (nama_wisata,lokasi,harga,foto)
VALUES('$nama','$lokasi','$harga','$nama_file')");

header("Location: data_wisata.php");
?>
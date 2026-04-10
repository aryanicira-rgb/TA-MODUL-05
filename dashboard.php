<?php
session_start();

if($_SESSION['status']!="login"){
header("Location: login.php");
}
?>

<h1>Dashboard</h1>

Selamat datang
<?php echo $_COOKIE['user']; ?>

<br><br>

<a href="tambah_wisata.php">Tambah Wisata</a>

<br><br>

<a href="data_wisata.php">Data Wisata</a>
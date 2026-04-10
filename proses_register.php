<?php
include "koneksi.php";

$username = $_POST['username'];
$password = $_POST['password'];

mysqli_query($conn,"INSERT INTO users VALUES(NULL,'$username','$password')");

header("Location: login.php");
?>
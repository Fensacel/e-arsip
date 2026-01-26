<?php

$server = "localhost";
$user = "";
$password = "";
$nama_database = "";

$koneksi = mysqli_connect($server,$user,$password,$nama_database) or die (mysqli_error($koneksi));
?>

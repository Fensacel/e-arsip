<?php

$server = "localhost";
$user = "dbeaver";
$password = "dbpass123";
$nama_database = "arsip";

$koneksi = mysqli_connect($server,$user,$password,$nama_database) or die (mysqli_error($koneksi));
?>
<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_rental_mobils";

$koneksi = mysqli_connect($host, $user, $pass, $db);

// Cek koneksi
if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>
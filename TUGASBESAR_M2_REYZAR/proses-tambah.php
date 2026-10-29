<?php
include 'koneksi.php';

if (isset($_POST['simpan'])) {
    $nama_penyewa = mysqli_real_escape_string($koneksi, $_POST['nama_penyewa']);
    $mobil        = mysqli_real_escape_string($koneksi, $_POST['mobil']);
    $durasi       = (int)$_POST['durasi'];
    $tanggal      = mysqli_real_escape_string($koneksi, $_POST['tanggal']);

    $query = "INSERT INTO tb_rental (nama_penyewa, mobil, durasi, tanggal) VALUES ('$nama_penyewa', '$mobil', '$durasi', '$tanggal')";
    
    if (mysqli_query($koneksi, $query)) {
        header("Location: index.php?status=sukses");
        exit();
    } else {
        echo "Gagal menyimpan data: " . mysqli_error($koneksi);
    }
} else {
    header("Location: tambah.php");
    exit();
}
?>
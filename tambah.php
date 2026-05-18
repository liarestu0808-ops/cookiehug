<?php
include 'koneksi.php';

$nama = $_POST['nama'];
$jenis_cookies = $_POST['jenis_cookies'];
$jumlah = $_POST['jumlah'];
$tanggal = $_POST['tanggal'];
$alamat = $_POST['alamat'];

mysqli_query($koneksi, "INSERT INTO pesanan VALUES ('', '$nama', '$jenis_cookies', '$jumlah', '$tanggal', '$alamat')");

header("location:index.php");
?>


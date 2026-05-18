<?php
include 'koneksi.php';

$id = $_POST['id'];
$nama = $_POST['nama'];
$jenis_cookies = $_POST['jenis_cookies'];
$jumlah = $_POST['jumlah'];
$tanggal = $_POST['tanggal'];
$alamat = $_POST['alamat'];

mysqli_query($koneksi, "UPDATE mahasiswa SET nama='$nama', jenis_cookies='$jenis_cookies', jumlah='$jumlah', tanggal='$tanggal', alamat='$alamat' WHERE id='$id'");

header("location:index.php");
?>


<?php
include 'koneksi.php';

$id = $_GET['id'];
$data = mysqli_query($koneksi, "SELECT * FROM pesanan WHERE id='$id'");
$d = mysqli_fetch_array($data);
?>

<h2>Edit Data</h2>
<form method="POST" action="update.php">
    <input type="hidden" name="id" value="<?= $d['id'] ?>">
    Nama: <input type="text" name="nama" value="<?= $d['nama'] ?>"><br>
    Jenis Cookies: <input type="text" name="jenis_cookies" value="<?= $d['jenis_cookies'] ?>"><br>
	Jumlah: <input type="text" name="jumlah" value="<?= $d['jumlah'] ?>"><br>
	Tanggal: <input type="text" name="tanggal" value="<?= $d['tanggal'] ?>"><br>
	Alamat: <input type="text" name="alamat" value="<?= $d['alamat'] ?>"><br>
    <button type="submit">Update</button>
</form>

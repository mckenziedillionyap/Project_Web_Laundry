<?php
include 'function2.php';

if(isset($_POST['submit'])){

$nama = $_POST['nama'];
$berat = $_POST['berat'];
$layanan = $_POST['layanan'];
$status = $_POST['status'];

tambah($nama,$berat,$layanan,$status);

header("Location: index.php");
exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Tambah Data</title>
<link rel="stylesheet" href="design.css">
</head>

<body>

<header>
<div class="logo"><img src="mc laundry.jpeg" height="50"></div>
<div class="title">MC Laundry</div>
<div class="admin">ADMIN</div>
</header>

<div class="container">

<aside>
<ul>
<li><a href="">Dashboard</a></li>
<li><a href="">Master</a></li>
<li><a href="index.php" class="active">Transaksi</a></li>
<li><a href="">Pengeluaran</a></li>
<li><a href="">Laporan</a></li>
<li><a href="">Pengguna</a></li>
</ul>
</aside>

<main>

<div class="card">

<h2>Tambah Data Transaksi</h2>

<form method="post">

<label>Nama</label><br>
<input type="text" name="nama" required><br><br>

<label>Berat</label><br>
<input type="text" name="berat" required><br><br>

<label>Layanan</label><br>
<input type="text" name="layanan" required><br><br>

<label>Status</label><br>
<select name="status">
<option value="baru">baru</option>
<option value="diproses">diproses</option>
<option value="selesai">selesai</option>
</select><br><br>

<button type="submit" name="submit">Simpan</button>

<a href="index.php">
<button type="button">Batal</button>
</a>

</form>

</div>

</main>

</div>

</body>
</html>
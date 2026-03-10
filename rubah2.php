<?php
include 'function2.php';

$id = intval($_GET['id']);

$data = mysqli_query(db(),"SELECT * FROM pesanan WHERE id=$id");
$row = mysqli_fetch_assoc($data);

if(isset($_POST['submit'])){

$nama = $_POST['nama'];
$berat = $_POST['berat'];
$layanan = $_POST['layanan'];
$status = $_POST['status'];

$query = "UPDATE pesanan SET
nama='$nama',
berat='$berat',
layanan='$layanan',
status='$status'
WHERE id=$id";

mysqli_query(db(), $query);

header("Location: index.php");
exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Transaksi</title>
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

<h2>Edit Data Transaksi</h2>

<form method="post">

<label>Nama</label><br>
<input type="text" name="nama" value="<?= $row['nama'] ?>"><br><br>

<label>Berat</label><br>
<input type="text" name="berat" value="<?= $row['berat'] ?>"><br><br>

<label>Layanan</label><br>
<input type="text" name="layanan" value="<?= $row['layanan'] ?>"><br><br>

<label>Status</label><br>
<select name="status">
    <option value="baru"     <?= trim($row['status']) == 'baru'     ? 'selected' : ''; ?>>Baru</option>
    <option value="diproses" <?= trim($row['status']) == 'diproses' ? 'selected' : ''; ?>>Diproses</option>
    <option value="selesai"  <?= trim($row['status']) == 'selesai'  ? 'selected' : ''; ?>>Selesai</option>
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
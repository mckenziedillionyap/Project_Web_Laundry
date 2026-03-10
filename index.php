<?php
include 'function2.php';
$data = tampil();
?>
    <!DOCTYPE html>
    <html lang="en">
        <head>
            <title>Website Laundry!</title>
            <link rel="stylesheet" href="design.css">
            <link href="https://fonts.google.com/" rel="stylesheet">
        </head>
        <body>
            <header>
                <div class="logo"><img src="mc laundry.jpeg" alt=""></div>
                <div class="title">MC Laundry</div>
                <div class="admin">ADMIN</div>
            </header>z
            
            <div class="container">
            <aside>
                <ul>
                <li><a href="index.php" class="active">Dashboard</a></li>
                <li><a href="" class="active">Master (Under Maintenance)</a></li>
                <li><a href="" class="active">Transaksi (Under Maintenance)</a></li>
                <li><a href="" class="active">Laporan (Under Maintenance)</a></li>
                <li><a href="" class="active">Pengguna (Under Maintenance)</a></li>
                <li><a href="" class="active">Pengaturan (Under Maintenance)</a></li>
            
                </ul>
            </aside>
            
            <main>
                <div class="card">
                <h1>Laundry Transactions</h1>
                <div class="section-header">

                        
                    <input type="text" class="search" placeholder="Search...">

                    <div class="buttons">
                        <button class="surprise">???</button>
                        <a href="tambah.php">
                        <button class="add">Tambah Order?</button>
                        </a>
                    </div>
                </div>
                <table class="table">
                    <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode</th>
                        <th>Nama Pelanggan</th>
                        <th>Berat</th>
                        <th>Layanan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                    </thead>
                    <tbody>

                        <?php $no = 1; ?>
                        <?php foreach($data as $z) : ?>

                        <tr>
                        <td><?= $no++; ?></td>
                        <td><?= $z['id']; ?></td>
                        <td><?= $z['nama']; ?></td>
                        <td><?= $z['berat']; ?></td>
                        <td><?= $z['layanan']; ?></td>

                        <td>
                        <span class="status <?= strtolower(trim($z['status'])); ?>">
                        <?= strtoupper(trim($z['status'])); ?>
                        </span>
                        </td>

                        <td>
                        <a href="rubah2.php?id=<?= $z['id']; ?>">
                        <button class="edit">Edit</button>
                        </a>

                        <a href="delete.php?id=<?= $z['id']; ?>" onclick="return confirm('Delete this data?')">
                        <button class="delete">Delete</button>
                        </a>
                        </td>

                        </tr>

                    <?php endforeach; ?>

                    </tbody>
                </table>
                <div class="pagination">
                    <button class="pn">Prev</button>
                    <span class="page-active">1</span>
                    <span class="page">2</span>
                    <span class="page">3</span>
                    <button class="pn"> Next</button>
                </div>
                </main>
            </div>
        </body>
        <script src="script.js"></script>
    </html>
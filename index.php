<?php
session_start();
if(!isset($_SESSION["login"])){
    header("Location: login.php");
    exit;
}

require 'function.php';

$buku = query("SELECT * FROM buku ORDER BY id_buku ASC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Buku</title>
</head>
<body>
    <h2>Daftar Buku</h2>

    <a href="tambah_data.php">Tambah Buku</a>
    <br><br>

    <table border="1" cellpadding="7">
        <tr>
            <th>ID</th>
            <th>Judul</th>
            <th>Penulis</th>
            <th>ISB</th>
            <th>Penerbit</th>
            <th>Tahun</th>
            <th>Halaman</th>
            <th>Kategori</th>
            <th>Edisi</th>
            <th>Tanggal Input</th>
            <th>Aksi</th>
        </tr>

        <?php foreach($buku as $row): ?>
        <tr>
            <td><?= $row["id_buku"]; ?></td>
            <td><?= $row["judul"]; ?></td>
            <td><?= $row["penulis"]; ?></td>
            <td><?= $row["isb"]; ?></td>
            <td><?= $row["penerbit"]; ?></td>
            <td><?= $row["tahun_terbit"]; ?></td>
            <td><?= $row["jumlah_halaman"]; ?></td>
            <td><?= $row["kategori"]; ?></td>
            <td><?= $row["edisi"]; ?></td>
            <td><?= $row["tanggal_input"]; ?></td>
            <td><a href="hapus_data.php?id=<?= $row["id_buku"]; ?>">Hapus</a></td>
        </tr>
        <?php endforeach; ?>

    </table>
</body>
</html>

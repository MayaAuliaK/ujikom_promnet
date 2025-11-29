<?php
require 'function.php';

if(isset($_POST["submit"])){
    if(tambah($_POST) > 0){
        echo "<script>
                alert('Data berhasil ditambahkan!');
                window.location.href='index.php';
              </script>";
    } else {
        echo "<script>alert('Gagal menambah data');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Buku</title>
</head>
<body>

<h2>Tambah Data Buku</h2>

<form action="" method="post">

    ID Buku : <input type="text" name="id_buku" required><br><br>
    Judul : <input type="text" name="judul" required><br><br>
    Penulis : <input type="text" name="penulis" required><br><br>
    ISB : <input type="text" name="isb" required><br><br>
    Penerbit : <input type="text" name="penerbit" required><br><br>
    Tahun Terbit : <input type="number" name="tahun_terbit" required><br><br>
    Jumlah Halaman : <input type="number" name="jumlah_halaman" required><br><br>
    Kategori : <input type="text" name="kategori" required><br><br>
    Edisi : <input type="text" name="edisi" required><br><br>
    Tanggal Input : <input type="date" name="tanggal_input" required><br><br>

    <button type="submit" name="submit">Tambah</button>

</form>

</body>
</html>

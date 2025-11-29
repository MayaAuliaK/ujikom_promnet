<?php
// KONEKSI DATABASE
$conn = mysqli_connect("localhost", "root", "", "perpusdb");

if(!$conn){
    die("Koneksi gagal : " . mysqli_connect_error());
}

// FUNCTION AMBIL DATA
function query($query){
    global $conn;
    $result = mysqli_query($conn, $query);
    $rows = [];
    while($row = mysqli_fetch_assoc($result)){
        $rows[] = $row;
    }
    return $rows;
}

// FUNCTION TAMBAH DATA
function tambah($data){
    global $conn;

    $id_buku = htmlspecialchars($data["id_buku"]);
    $judul = htmlspecialchars($data["judul"]);
    $penulis = htmlspecialchars($data["penulis"]);
    $isb = htmlspecialchars($data["isb"]);
    $penerbit = htmlspecialchars($data["penerbit"]);
    $tahun_terbit = htmlspecialchars($data["tahun_terbit"]);
    $jumlah_halaman = htmlspecialchars($data["jumlah_halaman"]);
    $kategori = htmlspecialchars($data["kategori"]);
    $edisi = htmlspecialchars($data["edisi"]);
    $tanggal_input = htmlspecialchars($data["tanggal_input"]);

    $query = "INSERT INTO buku VALUES(
        '$id_buku', '$judul', '$penulis', '$isb', '$penerbit', 
        '$tahun_terbit', '$jumlah_halaman', '$kategori', '$edisi', '$tanggal_input'
    )";

    mysqli_query($conn, $query);
    return mysqli_affected_rows($conn);
}

// FUNCTION HAPUS
function hapus($id){
    global $conn;
    mysqli_query($conn, "DELETE FROM buku WHERE id_buku = '$id'");
    return mysqli_affected_rows($conn);
}
?>

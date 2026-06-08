<?php
session_start();
include 'config/koneksi.php';

if (!isset($_SESSION['login'])) {
    header("location: login.php");
    exit;
}

if (isset($_POST['submit'])) {
    $judul = $_POST['judul'];
    $penulis = $_POST['penulis'];
    $tahun = $_POST['tahun'];
    $stok = $_POST['stok'];

    mysqli_query($conn,
        "INSERT INTO buku (judul, penulis, tahun_terbit, stok_buku)
        VALUES ('$judul', '$penulis', '$tahun', '$stok')"
    );

    echo "<script>
        alert('Buku berhasil ditambahkan!');
        window.location='buku.php';
    </script>";
}
?>
<link rel="stylesheet" href="style.css">
<h2>Tambah Buku</h2>

<form method="POST">
    <input type="text" name="judul" placeholder="Judul Buku" required><br>
    <input type="text" name="penulis" placeholder="Penulis" required><br>
    <input type="number" name="tahun" placeholder="Tahun Terbit" required><br>
    <input type="number" name="stok" placeholder="Stok" required><br>

    <button type="submit" name="submit">Simpan</button>
</form>

<br>
<a href="buku.php">Kembali</a>
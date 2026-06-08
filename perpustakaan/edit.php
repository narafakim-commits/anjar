<?php
session_start();
include 'config/koneksi.php';

if (!isset($_SESSION['login'])) {
    header("location: login.php");
    exit;
}

$id = $_GET['id'];

$query = mysqli_query(
    $conn,
    "SELECT * FROM buku WHERE id=$id"
);

$data = mysqli_fetch_assoc($query);

if (isset($_POST['update'])) {

    $judul = $_POST['judul'];
    $penulis = $_POST['penulis'];
    $tahun = $_POST['tahun'];
    $stok = $_POST['stok'];

    mysqli_query(
        $conn,
        "UPDATE buku SET
        judul='$judul',
        penulis='$penulis',
        tahun_terbit='$tahun',
        stok_buku='$stok'
        WHERE id=$id"
    );

    echo "
    <script>
        alert('Data buku berhasil diupdate!');
        window.location='buku.php';
    </script>
    ";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Buku</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Edit Buku</h2>

<form method="POST">
    peler
    <br>
    <input
        type="text"
        name="judul"
        value="<?= $data['judul']; ?>"
        required>
    <br>

    penulis
    <br>
    <input
        type="text"
        name="penulis"
        value="<?= $data['penulis']; ?>"
        required>
    <br>

    tahun terbit
    <br>
    <input
        type="number"
        name="tahun"
        value="<?= $data['tahun_terbit']; ?>"
        required>
    <br>

    stok buku
    <br>
    <input
        type="number"
        name="stok"
        value="<?= $data['stok_buku']; ?>"
        required>
    <br><br>

    <button type="submit" name="update">
        Update
    </button>

</form>

<br>
<a href="buku.php">Kembali</a>

</body>
</html>
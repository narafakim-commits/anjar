<?php

session_start();
include 'config/koneksi.php';

if (!isset($_SESSION['login'])) {
    header("location: login.php");
    exit;
}

$id_buku = $_GET['id'];
$id_user = $_SESSION['id_user'];

$buku = mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "SELECT * FROM buku WHERE id=$id_buku"
    )
);

if ($buku['stok_buku'] <= 0) {

    echo "
    <script>
        alert('Stok buku habis!');
        window.location='buku.php';
    </script>
    ";
    exit;
}

mysqli_query(
    $conn,
    "INSERT INTO peminjaman
    (
        id_user,
        id_buku,
        tanggal_pinjam,
        tanggal_pengembalian
    )
    VALUES
    (
        '$id_user',
        '$id_buku',
        CURDATE(),
        NULL
    )"
);

mysqli_query(
    $conn,
    "UPDATE buku
    SET stok_buku = stok_buku - 1
    WHERE id=$id_buku"
);

echo "
<script>
    alert('Buku berhasil dipinjam!');
    window.location='buku.php';
</script>
";
?>
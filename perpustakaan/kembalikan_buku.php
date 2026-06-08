<?php

session_start();
include 'config/koneksi.php';

if (!isset($_SESSION['login'])) {
    header("location: login.php");
    exit;
}

$id_pinjam = $_GET['id'];

$data = mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "SELECT * FROM peminjaman
        WHERE id=$id_pinjam"
    )
);

$id_buku = $data['id_buku'];

mysqli_query(
    $conn,
    "UPDATE buku
    SET stok_buku = stok_buku + 1
    WHERE id=$id_buku"
);

mysqli_query(
    $conn,
    "UPDATE peminjaman
    SET tanggal_pengembalian = CURDATE()
    WHERE id=$id_pinjam"
);

echo "
<script>
    alert('Buku berhasil dikembalikan!');
    window.location='peminjaman.php';
</script>
";
?>
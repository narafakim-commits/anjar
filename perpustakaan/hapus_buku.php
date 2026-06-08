<?php
session_start();
include 'config/koneksi.php';

if (!isset($_SESSION['login'])) {
    header("location: login.php");
    exit;
}

// ambil id dari URL
$id = $_GET['id'];

// delete data
mysqli_query($conn, "DELETE FROM buku WHERE id=$id");

// balik ke halaman buku
echo "<script>
    alert('Buku berhasil dihapus!');
    window.location='buku.php';
</script>";
?>
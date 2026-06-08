<?php
session_start();
include 'config/koneksi.php';

if (!isset($_SESSION['login'])) {
    header("location: login.php");
    exit;
}

$id = $_GET['id'];

mysqli_query(
    $conn,
    "DELETE FROM users WHERE id=$id"
);

echo "
<script>
    alert('User berhasil dihapus!');
    window.location='user.php';
</script>
";
?>
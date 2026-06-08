<?php
session_start();
if(!isset($_SESSION['login'])){
    header("location: login.php");
    exit;
}

?>
<!DOCTYPE html>
    <html>
    <head>
        <title>Dashboard</title>
        <link rel="stylesheet" href="style.css">
    </head>
    <body>

    <h1>Dashboard</h1>
    <a href="buku.php">Data Buku</a>
    <br>
    <a href="user.php">Data User</a>
    <br>
    <a href="peminjaman.php">Data Peminjaman</a>
    <br>
    <a href="logout.php">Logout</a>
    </body>
</html>
<?php
session_start();
include 'config/koneksi.php';

if (!isset($_SESSION['login'])) {
    header("location: login.php");
    exit;
}

if(isset($_POST['submit'])){

    $nama = $_POST['nama'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $no_hp = $_POST['no_hp'];

    if(!is_numeric($no_hp)){
        echo "<script>alert('No HP harus angka!');</script>";
    } else {

        mysqli_query(
            $conn,
            "INSERT INTO users
            (nama, username, password, no_hp)
            VALUES
            ('$nama','$username','$password','$no_hp')"
        );

        echo "
        <script>
            alert('User berhasil ditambahkan!');
            window.location='user.php';
        </script>
        ";
    }
}
?>
<link rel="stylesheet" href="style.css">
<h2>Tambah User</h2>

<form method="POST">

    <input type="text" name="nama" placeholder="Nama" required>
    <br>

    <input type="text" name="username" placeholder="Username" required>
    <br>

    <input type="password" name="password" placeholder="Password" required>
    <br>

    <input type="text" name="no_hp" placeholder="No HP" required>
    <br><br>

    <button type="submit" name="submit">
        Simpan
    </button>

</form>

<br>
<a href="user.php">Kembali</a>
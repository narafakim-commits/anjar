<?php

session_start();
include 'config/koneksi.php';

if (!isset($_SESSION['attempt'])) {
    $_SESSION['attempt'] = 0;
}

if (!isset($_POST['username']) || !isset($_POST['password'])) {
    header("location: login.php");
    exit;
}

$username = $_POST['username'];
$password = $_POST['password'];

$query = mysqli_query(
    $conn,
    "SELECT * FROM users
    WHERE username='$username'
    AND password='$password'"
);

if (mysqli_num_rows($query) > 0) {

    $data = mysqli_fetch_assoc($query);

    $_SESSION['login'] = true;
    $_SESSION['id_user'] = $data['id'];

    $_SESSION['attempt'] = 0;

    echo "
    <script>
        alert('Login Berhasil');
        window.location='dashboard.php';
    </script>
    ";

} else {

    $_SESSION['attempt']++;

    if ($_SESSION['attempt'] >= 3) {

        session_destroy();

        die("
        <script>
            alert('Login gagal 3 kali. Program ditutup.');
        </script>
        ");
    }

    $sisa = 3 - $_SESSION['attempt'];

    echo "
    <script>
        alert('Username atau Password Salah. Sisa percobaan: $sisa');
        window.location='login.php';
    </script>
    ";
}
?>
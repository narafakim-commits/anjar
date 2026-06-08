<?php
session_start();

if (isset($_SESSION['login'])){
    header("location: dashboard.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h2>Login</h2>

    <form action="proses_login.php" method="POST">

        <input
            type="text"
            name="username"
            placeholder="Username"
            required>
        <br>
        <input
            type="password"
            name="password"
            placeholder="Password"
            required>
        <br>
        <button type="submit">
            Login
        </button>

    </form>

</div>

</body>
</html>
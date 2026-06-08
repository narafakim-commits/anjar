<?php
session_start();
include 'config/koneksi.php';

if (!isset($_SESSION['login'])) {
    header("location: login.php");
    exit;
}

$result = mysqli_query($conn, "SELECT * FROM users");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data User</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Data User</h2>

<a href="tambah_user.php">+ Tambah User</a>

<br><br>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Nama</th>
        <th>Username</th>
        <th>No HP</th>
        <th>Aksi</th>
    </tr>

    <?php while($row = mysqli_fetch_assoc($result)) : ?>
    <tr>
        <td><?= $row['id']; ?></td>
        <td><?= $row['nama']; ?></td>
        <td><?= $row['username']; ?></td>
        <td><?= $row['no_hp']; ?></td>
        <td>

            <a href="edit_user.php?id=<?= $row['id']; ?>">
                Edit
            </a>

            |

            <a href="hapus_user.php?id=<?= $row['id']; ?>"
               onclick="return confirm('Hapus user ini?')">
                Delete
            </a>

        </td>
    </tr>
    <?php endwhile; ?>

</table>

<br><br>

<a href="dashboard.php">
    Kembali
</a>

</body>
</html>
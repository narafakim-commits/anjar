<?php
session_start();
include 'config/koneksi.php';

if (!isset($_SESSION['login'])) {
    header("location: login.php");
    exit;
}

$result = mysqli_query($conn, "SELECT * FROM buku");
?>

<link rel="stylesheet" href="style.css">
<h2>Data Buku</h2>

<a href="tambah_buku.php">+ Tambah Buku</a>
<br><br>

<table border="1" cellpadding="10">
    <tr>
        <th>id</th>
        <th>Judul</th>
        <th>Penulis</th>
        <th>Tahun</th>
        <th>Stok</th>
        <th>Aksi</th>
    </tr>

    <?php while($row = mysqli_fetch_assoc($result)) : ?>
    <tr>
        <td><?= $row['id']; ?></td>
        <td><?= $row['judul']; ?></td>
        <td><?= $row['penulis']; ?></td>
        <td><?= $row['tahun_terbit']; ?></td>
        <td><?= $row['stok_buku']; ?></td>
        <td>
            <!-- EDIT -->
            <a href="edit.php?id=<?= $row['id']; ?>">Edit</a>

            |

            <!-- DELETE -->
            <a href="hapus_buku.php?id=<?= $row['id']; ?>"
               onclick="return confirm('Hapus buku ini?')">
               Delete
            </a>

            |

            <!-- PINJAM -->
            <a href="pinjam_buku.php?id=<?= $row['id']; ?>">
               Pinjam
            </a>
        </td>
    </tr>
    <?php endwhile; ?>

</table>

<br>
<a href="dashboard.php">Kembali</a>
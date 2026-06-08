<?php

session_start();
include 'config/koneksi.php';

if (!isset($_SESSION['login'])) {
    header("location: login.php");
    exit;
}

$query = mysqli_query(
    $conn,
    "SELECT
        peminjaman.id,
        users.nama,
        buku.judul,
        peminjaman.tanggal_pinjam,
        peminjaman.tanggal_pengembalian
    FROM peminjaman
    JOIN users ON peminjaman.id_user = users.id
    JOIN buku ON peminjaman.id_buku = buku.id"
);
?>
<link rel="stylesheet" href="style.css">
<h2>Data Peminjaman</h2>

<table border="1" cellpadding="10">

<tr>
    <th>ID</th>
    <th>Nama Peminjam</th>
    <th>Judul Buku</th>
    <th>Tanggal Pinjam</th>
    <th>Tanggal Pengembalian</th>
    <th>Aksi</th>
</tr>

<?php while($row = mysqli_fetch_assoc($query)) : ?>

<tr>

    <td><?= $row['id']; ?></td>
    <td><?= $row['nama']; ?></td>
    <td><?= $row['judul']; ?></td>
    <td><?= $row['tanggal_pinjam']; ?></td>
    <td><?= $row['tanggal_pengembalian']; ?></td>

    <td>

    <?php if($row['tanggal_pengembalian'] == NULL) : ?>

        <a href="kembalikan_buku.php?id=<?= $row['id']; ?>"
           onclick="return confirm('Kembalikan buku ini?')">
           Kembalikan
        </a>

    <?php else : ?>

        Sudah Kembali

    <?php endif; ?>

    </td>

</tr>

<?php endwhile; ?>

</table>

<br>
<a href="dashboard.php">Kembali</a>
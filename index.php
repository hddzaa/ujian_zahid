<?php
include 'koneksi.php';
$data = mysqli_query($conn, "SELECT * FROM siswa");
?>

<h2>Nama Siswa</h2>
<a href="tambah.php">Tambah Data Siswa</a>

<table border="1" cellpadding="5">
    <tr>
        <th>Nama</th>
        <th>Aksi</th>
    </tr>

    <?php while ($row = mysqli_fetch_assoc($data)) { ?>
    <tr>
        <td><?php echo $row['nama']; ?></td>
        <td>
            <a href="detail.php?id=<?php echo $row['id']; ?>">Detail</a> |
            <a href="edit.php?id=<?php echo $row['id']; ?>">Edit</a> |
            <a href="hapus.php?id=<?php echo $row['id']; ?>">Hapus</a>
        </td>
    </tr>
    <?php } ?>
</table>
<?php
include 'koneksi.php';

$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM siswa WHERE id='$id'");
$row = mysqli_fetch_assoc($data);
?>

<h2>Detail Siswa</h2>

<table border="1" cellpadding="5">
    <tr><td>Nama</td><td><?php echo $row['nama']; ?></td></tr>
    <tr><td>NIS</td><td><?php echo $row['nis']; ?></td></tr>
    <tr><td>Kelas</td><td><?php echo $row['kelas']; ?></td></tr>
    <tr><td>Jurusan</td><td><?php echo $row['jurusan']; ?></td></tr>
</table>

<br>
<a href="index.php">Kembali</a>
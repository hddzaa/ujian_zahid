<?php
include 'koneksi.php';

$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM siswa WHERE id='$id'");
$row = mysqli_fetch_assoc($data);
?>

<h2>Edit Data Siswa</h2>

<form method="post" action="update.php">
    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">

    Nama <br>
    <input type="text" name="nama" value="<?php echo $row['nama']; ?>"><br><br>

    NIS <br>
    <input type="text" name="nis" value="<?php echo $row['nis']; ?>"><br><br>

    Kelas <br>
    <input type="text" name="kelas" value="<?php echo $row['kelas']; ?>"><br><br>

    Jurusan <br>
    <input type="text" name="jurusan" value="<?php echo $row['jurusan']; ?>"><br><br>

    <button type="submit">Update</button>
</form>

<a href="index.php">Kembali</a>
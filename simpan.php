<?php
include 'koneksi.php';

$nama = $_POST['nama'];
$nis = $_POST['nis'];
$kelas = $_POST['kelas'];
$jurusan = $_POST['jurusan'];

mysqli_query($conn, "INSERT INTO siswa VALUES ('', '$nama', '$nis', '$kelas', '$jurusan')");

header("Location: index.php");
?>
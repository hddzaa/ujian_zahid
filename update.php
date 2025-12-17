<?php
include 'koneksi.php';

$id = $_POST['id'];
$nama = $_POST['nama'];
$nis = $_POST['nis'];
$kelas = $_POST['kelas'];
$jurusan = $_POST['jurusan'];

mysqli_query($conn, "UPDATE siswa SET
    nama='$nama',
    nis='$nis',
    kelas='$kelas',
    jurusan='$jurusan'
    WHERE id='$id'
");

header("Location: index.php");
?>
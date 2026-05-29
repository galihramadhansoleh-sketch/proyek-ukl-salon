<?php
session_start();
include "../Includes/koneksi.php";

// Guard: hanya admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../index.php");
    exit();
}

if (isset($_POST['tambah'])) {
    $nama     = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $keahlian = mysqli_real_escape_string($koneksi, $_POST['keahlian']);
    $no_hp    = mysqli_real_escape_string($koneksi, $_POST['no_hp']);
    mysqli_query($koneksi, "INSERT INTO karyawan (nama_karyawan, keahlian, no_hp) VALUES ('$nama', '$keahlian', '$no_hp')");
}

if (isset($_GET['hapus'])) {
    $id = intval($_GET['hapus']);
    mysqli_query($koneksi, "DELETE FROM karyawan WHERE id_karyawan=$id");
}

if (isset($_POST['update'])) {
    $id       = intval($_POST['id']);
    $nama     = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $keahlian = mysqli_real_escape_string($koneksi, $_POST['keahlian']);
    $no_hp    = mysqli_real_escape_string($koneksi, $_POST['no_hp']);
    mysqli_query($koneksi, "UPDATE karyawan SET
        nama_karyawan = '$nama',
        keahlian      = '$keahlian',
        no_hp         = '$no_hp'
        WHERE id_karyawan = $id");
}

header("Location: karyawan.php");
exit();
?>
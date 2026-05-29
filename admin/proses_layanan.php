<?php
session_start();
include "../Includes/koneksi.php";

// Guard: hanya admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../index.php");
    exit();
}

if (isset($_POST['tambah'])) {
    $nama   = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $harga  = intval($_POST['harga']);
    mysqli_query($koneksi, "INSERT INTO layanan (nama_layanan, harga) VALUES ('$nama', '$harga')");
}

if (isset($_GET['hapus'])) {
    $id = intval($_GET['hapus']);
    mysqli_query($koneksi, "DELETE FROM layanan WHERE id_layanan=$id");
}

if (isset($_POST['update'])) {
    $id    = intval($_POST['id']);
    $nama  = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $harga = intval($_POST['harga']);
    mysqli_query($koneksi, "UPDATE layanan SET
        nama_layanan = '$nama',
        harga        = '$harga'
        WHERE id_layanan = $id");
}

header("Location: layanan.php");
exit();
?>
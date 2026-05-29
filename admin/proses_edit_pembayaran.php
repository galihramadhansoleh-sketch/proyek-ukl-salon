<?php
session_start();
include "../Includes/koneksi.php";

// Guard: hanya admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../index.php");
    exit();
}

$id          = intval($_POST['id']);
$total_bayar = intval($_POST['total_bayar']);
$catatan     = mysqli_real_escape_string($koneksi, $_POST['catatan']);

mysqli_query($koneksi, "
    UPDATE pembayaran
    SET
        total_bayar = '$total_bayar',
        catatan     = '$catatan',
        status      = 'Menunggu'
    WHERE id_pembayaran = '$id'
");

header("Location: pembayaran.php");
exit();
?>
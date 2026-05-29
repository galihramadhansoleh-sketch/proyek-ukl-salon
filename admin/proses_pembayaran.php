<?php
session_start();
include "../Includes/koneksi.php";

// Guard: hanya admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../index.php");
    exit();
}

if (isset($_GET['id']) && isset($_GET['status'])) {
    $id     = intval($_GET['id']);
    $status = mysqli_real_escape_string($koneksi, $_GET['status']);

    // Validasi status yang diizinkan
    $allowed = ['Menunggu', 'Lunas'];
    if (in_array($status, $allowed)) {
        mysqli_query($koneksi, "UPDATE pembayaran SET status='$status' WHERE id_pembayaran=$id");
    }
}

header("Location: pembayaran.php");
exit();
?>
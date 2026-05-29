<?php
session_start();
include "../Includes/koneksi.php";

// Redirect jika belum login
if (!isset($_SESSION['id_user'])) {
    header("Location: login.php");
    exit();
}

$id_booking = (int) $_POST['booking'];
$metode     = mysqli_real_escape_string($koneksi, $_POST['metode']);

// Cek apakah booking ini milik user yang sedang login
$cek_owner = mysqli_query($koneksi, "
    SELECT id_booking FROM booking
    WHERE id_booking = '$id_booking'
    AND   id_user    = '{$_SESSION['id_user']}'
");

if (mysqli_num_rows($cek_owner) == 0) {
    echo "<script>
        alert('Booking tidak ditemukan atau bukan milik Anda!');
        window.location = 'pembayaran.php';
    </script>";
    exit();
}

// Cek apakah booking ini sudah pernah dibayar
$cek = mysqli_query($koneksi, "
    SELECT id_pembayaran FROM pembayaran
    WHERE id_booking = '$id_booking'
");

if (mysqli_num_rows($cek) > 0) {
    echo "<script>
        alert('Booking ini sudah memiliki data pembayaran!');
        window.location = 'pembayaran.php';
    </script>";
} else {
    mysqli_query($koneksi, "
        INSERT INTO pembayaran (id_booking, metode, status, total_bayar, catatan, tanggal_bayar)
        VALUES ('$id_booking', '$metode', 'Menunggu', '0', '-', NOW())
    ");

    echo "<script>
        alert('Pembayaran berhasil diajukan! Menunggu konfirmasi admin.');
        window.location = 'Booking.php';
    </script>";
}
?>
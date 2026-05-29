<?php
session_start();
include "../Includes/koneksi.php";

// Redirect jika belum login
if (!isset($_SESSION['id_user'])) {
    header("Location: login.php");
    exit();
}

if (isset($_POST['b'])) {

    $id_user    = (int) $_SESSION['id_user'];
    $id_layanan = (int) $_POST['l'];
    $id_karyawan = (int) $_POST['k'];
    $tanggal    = mysqli_real_escape_string($koneksi, $_POST['t']);
    $jam        = mysqli_real_escape_string($koneksi, $_POST['j']);
    $no_hp      = mysqli_real_escape_string($koneksi, $_POST['h']);

    // Validasi double booking: karyawan yang sama, tanggal & jam yang sama
    $cek = mysqli_query($koneksi, "
        SELECT id_booking FROM booking
        WHERE tanggal     = '$tanggal'
        AND   jam         = '$jam'
        AND   id_karyawan = '$id_karyawan'
    ");

    if (mysqli_num_rows($cek) > 0) {
        echo "<script>
            alert('Jadwal sudah dibooking! Pilih waktu atau karyawan lain.');
            window.location = 'Booking.php';
        </script>";
    } else {
        $query = mysqli_query($koneksi, "
            INSERT INTO booking (id_user, id_layanan, id_karyawan, tanggal, jam, no_hp, status, created_at)
            VALUES ('$id_user', '$id_layanan', '$id_karyawan', '$tanggal', '$jam', '$no_hp', 'Menunggu', NOW())
        ");

        if ($query) {
            echo "<script>
                alert('Booking berhasil! Silakan lanjut ke pembayaran.');
                window.location = 'pembayaran.php';
            </script>";
        } else {
            echo "<script>
                alert('Terjadi kesalahan: " . mysqli_error($koneksi) . "');
                window.location = 'Booking.php';
            </script>";
        }
    }
}
?>
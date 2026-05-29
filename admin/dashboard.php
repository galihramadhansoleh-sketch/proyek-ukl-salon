<?php
session_start();
include "../Includes/koneksi.php";

// Guard: hanya admin yang boleh masuk
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../index.php");
    exit;
}

$jml_karyawan = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM karyawan"));
$jml_layanan  = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM layanan"));
$jml_booking  = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM booking"));
$jml_user     = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM users WHERE role='user'"));
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Admin Arief Salon</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../css/admin_dashboard.css">
</head>
<body>

<?php include "navbar.php"; ?>

<main class="main">

    <div class="page-header">
        <h1>Dashboard Admin</h1>
        <p>Selamat datang di panel admin Arief Salon</p>
    </div>

    <!-- Statistik -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon"></div>
            <div class="stat-info">
                <p>Total Karyawan</p>
                <h2><?= $jml_karyawan ?></h2>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon"></div>
            <div class="stat-info">
                <p>Total Layanan</p>
                <h2><?= $jml_layanan ?></h2>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon"></div>
            <div class="stat-info">
                <p>Total Booking</p>
                <h2><?= $jml_booking ?></h2>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon"></div>
            <div class="stat-info">
                <p>Total Pelanggan</p>
                <h2><?= $jml_user ?></h2>
            </div>
        </div>
    </div>

    <!-- Menu Cepat -->
    <div class="table-card">
        <div class="table-card-header">
            <h3>Menu Cepat</h3>
        </div>
        <table class="styled-table">
            <thead>
                <tr>
                    <th>Halaman</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <tr><td>Manajemen Karyawan</td><td><a href="karyawan.php"   class="btn-edit">Buka</a></td></tr>
                <tr><td>Manajemen Layanan</td> <td><a href="layanan.php"    class="btn-edit">Buka</a></td></tr>
                <tr><td>Manajemen Gallery</td> <td><a href="gallery.php"    class="btn-edit">Buka</a></td></tr>
                <tr><td>Data Booking</td>       <td><a href="booking.php"   class="btn-edit">Buka</a></td></tr>
                <tr><td>Data Pembayaran</td>    <td><a href="pembayaran.php" class="btn-edit">Buka</a></td></tr>
            </tbody>
        </table>
    </div>

</main>

</body>
</html>
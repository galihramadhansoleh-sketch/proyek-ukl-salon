<?php
session_start();
include "../Includes/koneksi.php";

// Redirect jika belum login
if (!isset($_SESSION['id_user'])) {
    header("Location: login.php");
    exit();
}

$id_booking = intval($_GET['id']);

$data = mysqli_fetch_assoc(mysqli_query($koneksi, "
    SELECT
        booking.*,
        layanan.nama_layanan,
        karyawan.nama_karyawan,
        pembayaran.metode,
        pembayaran.status,
        pembayaran.total_bayar,
        pembayaran.catatan

    FROM booking

    JOIN layanan
        ON booking.id_layanan = layanan.id_layanan

    JOIN karyawan
        ON booking.id_karyawan = karyawan.id_karyawan

    LEFT JOIN pembayaran
        ON booking.id_booking = pembayaran.id_booking

    WHERE booking.id_booking = '$id_booking'
    AND booking.id_user = '{$_SESSION['id_user']}'
"));

// Jika booking tidak ditemukan atau bukan milik user ini
if (!$data) {
    echo "<script>alert('Nota tidak ditemukan!'); window.location='Booking.php';</script>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nota Pembayaran - Arief Salon</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../css/navbar.css">
    <link rel="stylesheet" href="../css/nota.css">
</head>
<body>

<?php include "navbar.php"; ?>

<div class="nota-wrapper">

    <div class="nota-card">
        <!-- Header Nota -->
        <div class="nota-header">
            <div class="nota-brand">
                <h2>ARIEF SALON</h2>
                <p>Ladies & Gentleman</p>
            </div>
            <div class="nota-badge <?= $data['status'] == 'Lunas' ? 'badge-lunas' : ($data['status'] == 'Menunggu' ? 'badge-menunggu' : 'badge-pending') ?>">
                <?= htmlspecialchars($data['status'] ?? 'Menunggu') ?>
            </div>
        </div>

        <div class="nota-divider">
            <span>NOTA PEMBAYARAN</span>
        </div>

        <!-- Detail Booking -->
        <div class="nota-section">
            <p class="nota-section-title">Detail Layanan</p>
            <div class="nota-row">
                <span class="nota-label">Layanan</span>
                <span class="nota-value"><?= htmlspecialchars($data['nama_layanan']) ?></span>
            </div>
            <div class="nota-row">
                <span class="nota-label">Karyawan</span>
                <span class="nota-value"><?= htmlspecialchars($data['nama_karyawan']) ?></span>
            </div>
            <div class="nota-row">
                <span class="nota-label">Tanggal</span>
                <span class="nota-value"><?= htmlspecialchars($data['tanggal']) ?></span>
            </div>
            <div class="nota-row">
                <span class="nota-label">Jam</span>
                <span class="nota-value"><?= htmlspecialchars($data['jam']) ?></span>
            </div>
            <div class="nota-row">
                <span class="nota-label">No. HP</span>
                <span class="nota-value"><?= htmlspecialchars($data['no_hp']) ?></span>
            </div>
        </div>

        <div class="nota-divider-thin"></div>

        <!-- Detail Pembayaran -->
        <div class="nota-section">
            <p class="nota-section-title">Detail Pembayaran</p>
            <div class="nota-row">
                <span class="nota-label">Metode</span>
                <span class="nota-value"><?= htmlspecialchars($data['metode'] ?? '-') ?></span>
            </div>
            <div class="nota-row">
                <span class="nota-label">Catatan Admin</span>
                <span class="nota-value"><?= htmlspecialchars($data['catatan'] ?? '-') ?></span>
            </div>
        </div>

        <div class="nota-total">
            <span>Total Akhir</span>
            <span class="nota-total-value">
                Rp <?= number_format($data['total_bayar'] ?? 0, 0, ',', '.') ?>
            </span>
        </div>

        <div class="nota-footer">
            <p>Terima kasih telah menggunakan layanan Arief Salon 🙏</p>
            <p class="nota-footer-small">© 2025 Arief Salon — All Rights Reserved</p>
        </div>

        <div class="nota-actions">
            <a href="Booking.php" class="btn-back">← Kembali</a>
            <button onclick="window.print()" class="btn-print">Cetak Nota</button>
        </div>
    </div>

</div>

</body>
</html>
<?php
session_start();
include "../Includes/koneksi.php";

// Redirect ke login jika belum login
if (!isset($_SESSION['id_user'])) {
    header("Location: login.php");
    exit();
}

$id_user = (int) $_SESSION['id_user'];

$data = mysqli_query($koneksi, "
    SELECT
        booking.*,
        layanan.nama_layanan,
        layanan.harga,
        pembayaran.total_bayar,
        pembayaran.catatan,
        pembayaran.status
    FROM booking
    JOIN layanan
        ON booking.id_layanan  = layanan.id_layanan
    LEFT JOIN pembayaran
        ON booking.id_booking  = pembayaran.id_booking
    WHERE booking.id_user = '$id_user'
    ORDER BY booking.id_booking DESC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran - Arief Salon</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../css/navbar.css">
    <link rel="stylesheet" href="../css/pembayaran.css">
</head>
<body>

<?php include "navbar.php"; ?>

<div class="page-wrapper">

    <p class="page-title">Pembayaran <span>Booking</span></p>
    <p class="page-subtitle">Pilih booking kamu dan metode pembayaran</p>

    <div class="form-card">
        <h3>Form Pembayaran</h3>

        <form method="POST" action="proses_pembayaran.php">

            <div class="form-group">
                <label for="booking">Pilih Booking</label>
                <select name="booking" id="booking" required>
                    <?php while ($d = mysqli_fetch_assoc($data)) { ?>
                    <option value="<?= $d['id_booking'] ?>">
                        <?= htmlspecialchars($d['nama_layanan']) ?>
                        - Rp <?= number_format($d['harga'], 0, ',', '.') ?>
                        (<?= htmlspecialchars($d['tanggal']) ?>)
                    </option>
                    <?php } ?>
                </select>
            </div>

            <div class="form-group">
                <label for="metode">Metode Pembayaran</label>
                <select name="metode" id="metode" required>
                    <option value="Cash">Cash</option>
                    <option value="Transfer">Transfer</option>
                </select>
            </div>

            <button type="submit" name="bayar" class="btn-submit">Bayar Sekarang</button>
        </form>
    </div>

</div>

</body>
</html>
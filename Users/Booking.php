<?php
session_start();
include "../Includes/koneksi.php";

// Redirect ke login jika belum login
if (!isset($_SESSION['id_user'])) {
    header("Location: login.php");
    exit();
}

$id_user = (int) $_SESSION['id_user'];

// Query data layanan dan karyawan untuk form booking
$layanan  = mysqli_query($koneksi, "SELECT * FROM layanan ORDER BY nama_layanan ASC");
$karyawan = mysqli_query($koneksi, "SELECT * FROM karyawan ORDER BY nama_karyawan ASC");

// Query status booking milik user yang sedang login
$status = mysqli_query($koneksi, "
    SELECT
        booking.*,
        layanan.nama_layanan,
        karyawan.nama_karyawan,
        pembayaran.status AS status_bayar
    FROM booking
    JOIN layanan
        ON booking.id_layanan  = layanan.id_layanan
    JOIN karyawan
        ON booking.id_karyawan = karyawan.id_karyawan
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
    <title>Booking - Arief Salon</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../css/navbar.css">
    <link rel="stylesheet" href="../css/booking.css">
</head>
<body>

<?php include "navbar.php"; ?>

<div class="page-wrapper">

    <!-- ===== FORM BOOKING ===== -->
    <p class="page-title">Booking <span>Layanan</span></p>
    <p class="page-subtitle">Pilih layanan, karyawan, tanggal, dan jam kamu</p>

    <div class="form-card">
        <h3>Form Booking</h3>

        <form method="POST" action="proses_boking.php">

            <div class="form-group">
                <label for="layanan">Pilih Layanan</label>
                <select name="l" id="layanan" required>
                    <?php while ($x = mysqli_fetch_assoc($layanan)) { ?>
                    <option value="<?= $x['id_layanan'] ?>">
                        <?= htmlspecialchars($x['nama_layanan']) ?> - Rp <?= number_format($x['harga'], 0, ',', '.') ?>
                    </option>
                    <?php } ?>
                </select>
            </div>

            <div class="form-group">
                <label for="karyawan">Pilih Karyawan</label>
                <select name="k" id="karyawan" required>
                    <?php while ($y = mysqli_fetch_assoc($karyawan)) { ?>
                    <option value="<?= $y['id_karyawan'] ?>">
                        <?= htmlspecialchars($y['nama_karyawan']) ?>
                    </option>
                    <?php } ?>
                </select>
            </div>

            <div class="form-group">
                <label for="tanggal">Tanggal</label>
                <input type="date" name="t" id="tanggal" required>
            </div>

            <div class="form-group">
                <label for="jam">Jam</label>
                <input type="time" name="j" id="jam" required>
            </div>

            <div class="form-group">
                <label for="nohp">No. HP</label>
                <input type="text" name="h" id="nohp" placeholder="Contoh: 08xxxxxxxxxx" required>
            </div>

            <button type="submit" name="b" class="btn-submit">Booking Sekarang</button>
        </form>
    </div>

    <!-- ===== STATUS BOOKING ===== -->
    <div class="table-section">
        <h3>Status Booking Saya</h3>

        <table class="styled-table">
            <thead>
                <tr>
                    <th>Layanan</th>
                    <th>Karyawan</th>
                    <th>Tanggal</th>
                    <th>Jam</th>
                    <th>Status Booking</th>
                    <th>Status Pembayaran</th>
                    <th>Detail</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($d = mysqli_fetch_assoc($status)) { ?>
                <tr>
                    <td><?= htmlspecialchars($d['nama_layanan']) ?></td>
                    <td><?= htmlspecialchars($d['nama_karyawan']) ?></td>
                    <td><?= htmlspecialchars($d['tanggal']) ?></td>
                    <td><?= htmlspecialchars($d['jam']) ?></td>
                    <td>
                        <?php
                        $st = $d['status'];
                        if ($st == 'Selesai')       $cls = 'badge-selesai';
                        elseif ($st == 'Diproses')  $cls = 'badge-diproses';
                        else                        $cls = 'badge-pending';
                        ?>
                        <span class="badge <?= $cls ?>"><?= htmlspecialchars($st) ?></span>
                    </td>
                    <td>
                        <?php if ($d['status_bayar']) { ?>
                        <?php
                        $sb = $d['status_bayar'];
                        $sb_cls = ($sb == 'Lunas') ? 'badge-paid' : 'badge-pending';
                        ?>
                        <span class="badge <?= $sb_cls ?>"><?= htmlspecialchars($sb) ?></span>
                        <?php } else { ?>
                        <span class="badge badge-unpaid">Belum Bayar</span>
                        <?php } ?>
                    </td>
                    <td>
                        <a href="nota.php?id=<?= $d['id_booking'] ?>" class="btn-nota">Lihat Nota</a>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

</div>

</body>
</html>
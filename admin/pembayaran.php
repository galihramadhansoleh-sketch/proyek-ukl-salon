<?php
session_start();
include "../Includes/koneksi.php";

// Guard: hanya admin yang boleh masuk
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../index.php");
    exit();
}

$data = mysqli_query($koneksi, "
    SELECT pembayaran.*, users.username
    FROM pembayaran
    JOIN booking ON pembayaran.id_booking = booking.id_booking
    JOIN users   ON booking.id_user       = users.id_user
    ORDER BY pembayaran.id_pembayaran DESC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran - Admin Arief Salon</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../css/admin_pembayaran.css">
</head>
<body>

<?php include "navbar.php"; ?>

<main class="main">

    <div class="page-header">
        <h1>Data Pembayaran</h1>
        <p>Konfirmasi pembayaran pelanggan</p>
    </div>

    <!-- Tabel Data -->
    <div class="table-card">
        <div class="table-card-header">
            <h3>Daftar Pembayaran</h3>
        </div>
        <table class="styled-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>User</th>
                    <th>Metode</th>
                    <th>Tanggal Bayar</th>
                    <th>Total Akhir</th>
                    <th>Catatan</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; while ($d = mysqli_fetch_assoc($data)) { ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= htmlspecialchars($d['username']) ?></td>
                    <td><?= htmlspecialchars($d['metode']) ?></td>
                    <td><?= htmlspecialchars($d['tanggal_bayar']) ?></td>
                    <td>Rp <?= number_format($d['total_bayar'], 0, ',', '.') ?></td>
                    <td><?= htmlspecialchars($d['catatan']) ?></td>
                    <td>
                        <?php $cls = ($d['status'] == 'Lunas') ? 'badge-lunas' : 'badge-belum'; ?>
                        <span class="badge <?= $cls ?>"><?= htmlspecialchars($d['status']) ?></span>
                    </td>
                    <td>
                        <a href="proses_pembayaran.php?id=<?= $d['id_pembayaran'] ?>&status=Lunas"
                           class="btn-konfirmasi">Konfirmasi Lunas</a>
                        <a href="edit_pembayaran.php?id=<?= $d['id_pembayaran'] ?>"
                           class="btn-edit">Edit</a>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

</main>

</body>
</html>
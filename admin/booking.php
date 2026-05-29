<?php
session_start();
include "../Includes/koneksi.php";

// Guard: hanya admin yang boleh masuk
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../index.php");
    exit();
}

$data = mysqli_query($koneksi, "
    SELECT booking.*, users.username, layanan.nama_layanan, karyawan.nama_karyawan
    FROM booking
    JOIN users    ON booking.id_user     = users.id_user
    JOIN layanan  ON booking.id_layanan  = layanan.id_layanan
    JOIN karyawan ON booking.id_karyawan = karyawan.id_karyawan
    ORDER BY booking.id_booking DESC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking - Admin Arief Salon</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../css/admin_booking.css">
</head>
<body>

<?php include "navbar.php"; ?>

<main class="main">

    <div class="page-header">
        <h1>Data Booking</h1>
        <p>Kelola semua booking pelanggan</p>
    </div>

    <!-- Tabel Data -->
    <div class="table-card">
        <div class="table-card-header">
            <h3>Daftar Booking</h3>
        </div>
        <table class="styled-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>User</th>
                    <th>Layanan</th>
                    <th>Karyawan</th>
                    <th>Tanggal</th>
                    <th>Jam</th>
                    <th>No. HP</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>    
            <tbody>
                <?php $no = 1; while ($d = mysqli_fetch_assoc($data)) { ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= htmlspecialchars($d['username']) ?></td>
                    <td><?= htmlspecialchars($d['nama_layanan']) ?></td>
                    <td><?= htmlspecialchars($d['nama_karyawan']) ?></td>
                    <td><?= htmlspecialchars($d['tanggal']) ?></td>
                    <td><?= htmlspecialchars($d['jam']) ?></td>
                    <td><?= htmlspecialchars($d['no_hp']) ?></td>
                    <td>
                        <?php
                        $status = $d['status'];
                        if ($status == 'Selesai')   $cls = 'badge-selesai';
                        elseif ($status == 'Diproses') $cls = 'badge-diproses';
                        else                           $cls = 'badge-pending';
                        ?>
                        <span class="badge <?= $cls ?>"><?= htmlspecialchars($status) ?></span>
                    </td>
                    <td>
                        <a href="proses_booking.php?id=<?= $d['id_booking'] ?>&status=Diproses" class="btn-proses">Proses</a>
                        <a href="proses_booking.php?id=<?= $d['id_booking'] ?>&status=Selesai"  class="btn-selesai">Selesai</a>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

</main>

</body>
</html>

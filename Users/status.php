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
        layanan.nama_layanan
    FROM booking
    JOIN layanan
        ON booking.id_layanan = layanan.id_layanan
    WHERE booking.id_user = '$id_user'
    ORDER BY booking.id_booking DESC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Status Booking - Arief Salon</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../css/navbar.css">
    <link rel="stylesheet" href="../css/status.css">
</head>
<body>

<?php include "navbar.php"; ?>

<div class="page-wrapper">

    <p class="page-title">Status <span>Booking</span></p>
    <p class="page-subtitle">Pantau perkembangan booking kamu di sini</p>

    <div class="table-section">
        <table class="styled-table">
            <thead>
                <tr>
                    <th>Layanan</th>
                    <th>Tanggal</th>
                    <th>Jam</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($d = mysqli_fetch_assoc($data)) { ?>
                <tr>
                    <td><?= htmlspecialchars($d['nama_layanan']) ?></td>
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
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

</div>

</body>
</html>
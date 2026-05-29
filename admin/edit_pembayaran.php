<?php
session_start();
include "../Includes/koneksi.php";

// Guard: hanya admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../index.php");
    exit();
}

$id = intval($_GET['id']);
$d  = mysqli_fetch_assoc(mysqli_query($koneksi, "
    SELECT pembayaran.*, users.username
    FROM pembayaran
    JOIN booking ON pembayaran.id_booking = booking.id_booking
    JOIN users   ON booking.id_user       = users.id_user
    WHERE pembayaran.id_pembayaran = $id
"));

if (!$d) {
    header("Location: pembayaran.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pembayaran - Admin Arief Salon</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../css/admin_pembayaran.css">
    <style>
        .form-group input[type="number"],
        .form-group textarea {
            width: 100%;
            padding: 10px 14px;
            border-radius: 8px;
            border: 1px solid #ddd;
            background-color: #F4F0EC;
            font-family: 'Poppins', sans-serif;
            font-size: 13px;
            color: #1a1a1a;
            outline: none;
        }
        .form-group textarea {
            min-height: 100px;
            resize: vertical;
        }
        .form-group input:focus,
        .form-group textarea:focus { border-color: #1a1a1a; }
        .info-box {
            background-color: #f5f1ed;
            border-radius: 8px;
            padding: 14px 18px;
            margin-bottom: 20px;
            font-size: 13px;
            color: #555;
        }
        .info-box strong { color: #1a1a1a; }
    </style>
</head>
<body>

<?php include "navbar.php"; ?>

<main class="main">

    <div class="page-header">
        <h1>Edit Pembayaran</h1>
        <p>Isi total dan catatan pembayaran untuk konfirmasi</p>
    </div>

    <div class="form-card" style="max-width:520px;">
        <h3>Form Edit Pembayaran</h3>

        <div class="info-box">
            👤 User: <strong><?= htmlspecialchars($d['username']) ?></strong> &nbsp;|&nbsp;
            💳 Metode: <strong><?= htmlspecialchars($d['metode']) ?></strong>
        </div>

        <form action="proses_edit_pembayaran.php" method="POST">
            <input type="hidden" name="id" value="<?= $d['id_pembayaran'] ?>">

            <div class="form-group" style="margin-bottom:16px;">
                <label>Total Akhir (Rp)</label>
                <input type="number" name="total_bayar" value="<?= $d['total_bayar'] ?>" required>
            </div>

            <div class="form-group" style="margin-bottom:24px;">
                <label>Catatan Admin</label>
                <textarea name="catatan"><?= htmlspecialchars($d['catatan']) ?></textarea>
            </div>

            <div style="display:flex; gap:12px;">
                <a href="pembayaran.php" class="btn-konfirmasi" style="padding:10px 22px; text-align:center; border-radius:8px; text-decoration:none; background:#f5f1ed; color:#1a1a1a;">← Batal</a>
                <button type="submit" class="btn-add">Simpan Perubahan</button>
            </div>
        </form>
    </div>

</main>

</body>
</html>
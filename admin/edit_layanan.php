<?php
session_start();
include "../Includes/koneksi.php";

// Guard: hanya admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../index.php");
    exit();
}

$id = intval($_GET['id']);
$d  = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM layanan WHERE id_layanan = $id"));

if (!$d) {
    header("Location: layanan.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Layanan - Admin Arief Salon</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../css/admin_layanan.css">
</head>
<body>

<?php include "navbar.php"; ?>

<main class="main">

    <div class="page-header">
        <h1>Edit Layanan</h1>
        <p>Ubah data layanan: <strong><?= htmlspecialchars($d['nama_layanan']) ?></strong></p>
    </div>

    <div class="form-card" style="max-width:520px;">
        <h3>Form Edit Layanan</h3>

        <form method="POST" action="proses_layanan.php">
            <input type="hidden" name="id" value="<?= $d['id_layanan'] ?>">

            <div class="form-group" style="margin-bottom:16px;">
                <label>Nama Layanan</label>
                <input type="text" name="nama" value="<?= htmlspecialchars($d['nama_layanan']) ?>" required>
            </div>

            <div class="form-group" style="margin-bottom:24px;">
                <label>Harga (Rp)</label>
                <input type="number" name="harga" value="<?= htmlspecialchars($d['harga']) ?>" required>
            </div>

            <div style="display:flex; gap:12px;">
                <a href="layanan.php" class="btn-hapus" style="padding:10px 22px; text-align:center; border-radius:8px; text-decoration:none;">← Batal</a>
                <button type="submit" name="update" class="btn-add">Simpan Perubahan</button>
            </div>
        </form>
    </div>

</main>

</body>
</html>
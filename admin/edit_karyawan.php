<?php
session_start();
include "../Includes/koneksi.php";

// Guard: hanya admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../index.php");
    exit();
}

$id = intval($_GET['id']);
$d  = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM karyawan WHERE id_karyawan = $id"));

if (!$d) {
    header("Location: karyawan.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Karyawan - Admin Arief Salon</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../css/admin_karyawan.css">
</head>
<body>

<?php include "navbar.php"; ?>

<main class="main">

    <div class="page-header">
        <h1>Edit Karyawan</h1>
        <p>Ubah data karyawan: <strong><?= htmlspecialchars($d['nama_karyawan']) ?></strong></p>
    </div>

    <div class="form-card" style="max-width:520px;">
        <h3>Form Edit Karyawan</h3>

        <form method="POST" action="proses_karyawan.php">
            <input type="hidden" name="id" value="<?= $d['id_karyawan'] ?>">

            <div class="form-group" style="margin-bottom:16px;">
                <label>Nama Karyawan</label>
                <input type="text" name="nama" value="<?= htmlspecialchars($d['nama_karyawan']) ?>" required>
            </div>

            <div class="form-group" style="margin-bottom:16px;">
                <label>Keahlian</label>
                <input type="text" name="keahlian" value="<?= htmlspecialchars($d['keahlian']) ?>">
            </div>

            <div class="form-group" style="margin-bottom:24px;">
                <label>No. HP</label>
                <input type="text" name="no_hp" value="<?= htmlspecialchars($d['no_hp']) ?>">
            </div>

            <div style="display:flex; gap:12px;">
                <a href="karyawan.php" class="btn-hapus" style="padding:10px 22px; text-align:center; border-radius:8px; text-decoration:none;">← Batal</a>
                <button type="submit" name="update" class="btn-add">Simpan Perubahan</button>
            </div>
        </form>
    </div>

</main>

</body>
</html>
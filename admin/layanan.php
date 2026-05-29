<?php
session_start();
include "../Includes/koneksi.php";

// Guard: hanya admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../index.php");
    exit();
}

$data = mysqli_query($koneksi, "SELECT * FROM layanan");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Layanan - Admin Arief Salon</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../css/admin_layanan.css">
</head>
<body>

<?php include "navbar.php"; ?>

<main class="main">

    <div class="page-header">
        <h1>Manajemen Layanan</h1>
        <p>Tambah, edit, atau hapus data layanan salon</p>
    </div>

    <!-- Form Tambah -->
    <div class="form-card">
        <h3>Tambah Layanan</h3>
        <form method="POST" action="proses_layanan.php">
            <div class="form-row">
                <div class="form-group">
                    <label>Nama Layanan</label>
                    <input type="text" name="nama" placeholder="Contoh: Potong Rambut" required>
                </div>
                <div class="form-group">
                    <label>Harga (Rp)</label>
                    <input type="text" name="harga" placeholder="Contoh: 50.000" required>
                </div>
                <div class="form-group" style="flex:0">
                    <label>&nbsp;</label>
                    <button type="submit" name="tambah" class="btn-add">+ Tambah</button>
                </div>
            </div>
        </form>
    </div>

    <!-- Tabel Data -->
    <div class="table-card">
        <div class="table-card-header">
            <h3>Data Layanan</h3>
        </div>
        <table class="styled-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Layanan</th>
                    <th>Harga</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; while ($d = mysqli_fetch_assoc($data)) { ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= htmlspecialchars($d['nama_layanan']) ?></td>
                    <td>Rp <?= number_format($d['harga'], 0, ',', '.') ?></td>
                    <td>
                        <a href="edit_layanan.php?id=<?= $d['id_layanan'] ?>" class="btn-edit">Edit</a>
                        <a href="proses_layanan.php?hapus=<?= $d['id_layanan'] ?>"
                           class="btn-hapus"
                           onclick="return confirm('Yakin hapus?')">Hapus</a>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

</main>

</body>
</html>
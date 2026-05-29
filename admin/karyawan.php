<?php
session_start();
include "../Includes/koneksi.php";

// Guard: hanya admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../index.php");
    exit();
}

$data = mysqli_query($koneksi, "SELECT * FROM karyawan");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Karyawan - Admin Arief Salon</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../css/admin_karyawan.css">
</head>
<body>

<?php include "navbar.php"; ?>

<main class="main">

    <div class="page-header">
        <h1>Manajemen Karyawan</h1>
        <p>Tambah, edit, atau hapus data karyawan</p>
    </div>

    <!-- Form Tambah -->
    <div class="form-card">
        <h3>Tambah Karyawan</h3>
        <form method="POST" action="proses_karyawan.php">
            <div class="form-row">
                <div class="form-group">
                    <label>Nama Karyawan</label>
                    <input type="text" name="nama" placeholder="Masukkan nama karyawan" required>
                </div>
                <div class="form-group">
                    <label>Keahlian</label>
                    <input type="text" name="keahlian" placeholder="Contoh: Potong Rambut">
                </div>
                <div class="form-group">
                    <label>No. HP</label>
                    <input type="text" name="no_hp" placeholder="08xxxxxxxxxx">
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
            <h3>Data Karyawan</h3>
        </div>
        <table class="styled-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Karyawan</th>
                    <th>Keahlian</th>
                    <th>No. HP</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; while ($d = mysqli_fetch_assoc($data)) { ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= htmlspecialchars($d['nama_karyawan']) ?></td>
                    <td><?= htmlspecialchars($d['keahlian']) ?></td>
                    <td><?= htmlspecialchars($d['no_hp']) ?></td>
                    <td>
                        <a href="edit_karyawan.php?id=<?= $d['id_karyawan'] ?>" class="btn-edit">Edit</a>
                        <a href="proses_karyawan.php?hapus=<?= $d['id_karyawan'] ?>"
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

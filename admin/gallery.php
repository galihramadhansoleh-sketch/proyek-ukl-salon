<?php
session_start();
include "../Includes/koneksi.php";

// Guard: hanya admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../index.php");
    exit();
}

$data = mysqli_query($koneksi, "SELECT * FROM gallery");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gallery - Admin Arief Salon</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../css/admin_gallery.css">
</head>
<body>

<?php include "navbar.php"; ?>

<main class="main">

    <div class="page-header">
        <h1>Manajemen Gallery</h1>
        <p>Tambah atau hapus foto dari galeri salon</p>
    </div>

    <!-- Form Tambah -->
    <div class="form-card">
        <h3>Tambah Foto Gallery</h3>
        <form method="POST" action="proses_gallery.php" enctype="multipart/form-data">
            <div class="form-row">
                <div class="form-group">
                    <label>Nama Model</label>
                    <input type="text" name="nama" placeholder="Nama model rambut" required>
                </div>
                <div class="form-group">
                    <label>Kategori</label>
                    <input type="text" name="kategori" placeholder="Contoh: coloring">
                </div>
                <div class="form-group">
                    <label>Upload Foto</label>
                    <input type="file" name="foto" accept="image/*" required>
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
            <h3>Data Gallery</h3>
        </div>
        <table class="styled-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Foto</th>
                    <th>Nama Model</th>
                    <th>Kategori</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; while ($d = mysqli_fetch_assoc($data)) { ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td>
                        <img src="../upload/<?= htmlspecialchars($d['foto']) ?>"
                             class="thumb"
                             alt="<?= htmlspecialchars($d['nama_model']) ?>">
                    </td>
                    <td><?= htmlspecialchars($d['nama_model']) ?></td>
                    <td><?= htmlspecialchars($d['kategori']) ?></td>
                    <td>
                        <a href="edit_gallery.php?id=<?= $d['id_gallery'] ?>" class="btn-edit">Edit</a>
                        <a href="proses_gallery.php?hapus=<?= $d['id_gallery'] ?>"
                           class="btn-hapus"
                           onclick="return confirm('Yakin hapus foto ini?')">Hapus</a>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

</main>

</body>
</html>
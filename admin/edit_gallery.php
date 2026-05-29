<?php
session_start();
include "../Includes/koneksi.php";

// Guard: hanya admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../index.php");
    exit();
}

$id = intval($_GET['id']);
$d  = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM gallery WHERE id_gallery = $id"));

if (!$d) {
    header("Location: gallery.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Gallery - Admin Arief Salon</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../css/admin_gallery.css">
    <style>
        .edit-preview {
            width: 100%;
            max-width: 200px;
            border-radius: 10px;
            object-fit: cover;
            aspect-ratio: 1;
            margin-bottom: 12px;
            border: 2px solid #ddd;
        }
        .form-group input[type="file"] {
            width: 100%;
            padding: 10px 14px;
            border-radius: 8px;
            border: 1px solid #ddd;
            background-color: #F4F0EC;
            font-family: 'Poppins', sans-serif;
            font-size: 13px;
            cursor: pointer;
        }
        .foto-hint {
            font-size: 11px;
            color: #999;
            margin-top: 4px;
        }
    </style>
</head>
<body>

<?php include "navbar.php"; ?>

<main class="main">

    <div class="page-header">
        <h1>Edit Gallery</h1>
        <p>Ubah foto gallery: <strong><?= htmlspecialchars($d['nama_model']) ?></strong></p>
    </div>

    <div class="form-card" style="max-width:520px;">
        <h3>Form Edit Foto Gallery</h3>

        <form action="proses_gallery.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?= $d['id_gallery'] ?>">

            <div class="form-group" style="margin-bottom:16px;">
                <label>Nama Model</label>
                <input type="text" name="nama" value="<?= htmlspecialchars($d['nama_model']) ?>" required>
            </div>

            <div class="form-group" style="margin-bottom:16px;">
                <label>Kategori</label>
                <input type="text" name="kategori" value="<?= htmlspecialchars($d['kategori']) ?>">
            </div>

            <div class="form-group" style="margin-bottom:24px;">
                <label>Foto Saat Ini</label><br>
                <img src="../upload/<?= htmlspecialchars($d['foto']) ?>"
                     class="edit-preview"
                     alt="<?= htmlspecialchars($d['nama_model']) ?>">
                <label style="display:block; margin-top:4px;">Ganti Foto (opsional)</label>
                <input type="file" name="foto" accept="image/*">
                <p class="foto-hint">Kosongkan jika tidak ingin mengganti foto</p>
            </div>

            <div style="display:flex; gap:12px;">
                <a href="gallery.php" class="btn-hapus" style="padding:10px 22px; text-align:center; border-radius:8px; text-decoration:none;">← Batal</a>
                <button type="submit" name="edit" class="btn-add">Simpan Perubahan</button>
            </div>
        </form>
    </div>

</main>

</body>
</html>
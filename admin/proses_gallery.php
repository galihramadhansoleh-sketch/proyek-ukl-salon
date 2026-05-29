<?php
include "../Includes/koneksi.php";

// Guard: hanya admin
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../index.php");
    exit();
}

// TAMBAH
if (isset($_POST['tambah'])) {
    $nama     = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $kategori = mysqli_real_escape_string($koneksi, $_POST['kategori']);

    $foto = $_FILES['foto']['name'];
    $tmp  = $_FILES['foto']['tmp_name'];

    // Buat nama file unik agar tidak tumpang tindih
    $ext      = pathinfo($foto, PATHINFO_EXTENSION);
    $namaFile = time() . '_' . preg_replace('/[^a-zA-Z0-9_.-]/', '', $foto);

    move_uploaded_file($tmp, "../upload/" . $namaFile);

    mysqli_query($koneksi, "
        INSERT INTO gallery (nama_model, kategori, foto)
        VALUES ('$nama', '$kategori', '$namaFile')
    ");
    header("Location: gallery.php");
    exit();
}

// EDIT
if (isset($_POST['edit'])) {
    $id       = intval($_POST['id']);
    $nama     = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $kategori = mysqli_real_escape_string($koneksi, $_POST['kategori']);
    $foto     = $_FILES['foto']['name'];
    $tmp      = $_FILES['foto']['tmp_name'];

    if ($foto != "") {
        $namaFile = time() . '_' . preg_replace('/[^a-zA-Z0-9_.-]/', '', $foto);
        move_uploaded_file($tmp, "../upload/" . $namaFile);
        mysqli_query($koneksi, "
            UPDATE gallery SET
                nama_model = '$nama',
                kategori   = '$kategori',
                foto       = '$namaFile'
            WHERE id_gallery = $id
        ");
    } else {
        mysqli_query($koneksi, "
            UPDATE gallery SET
                nama_model = '$nama',
                kategori   = '$kategori'
            WHERE id_gallery = $id
        ");
    }
    header("Location: gallery.php");
    exit();
}

// HAPUS
if (isset($_GET['hapus'])) {
    $id = intval($_GET['hapus']);
    mysqli_query($koneksi, "DELETE FROM gallery WHERE id_gallery=$id");
    header("Location: gallery.php");
    exit();
}
?>
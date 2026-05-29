<?php
session_start();
include "../Includes/koneksi.php";

$cari = "";
$data = null;

if (isset($_GET['cari']) && $_GET['cari'] !== "") {
    // Sanitasi input pencarian untuk mencegah SQL Injection
    $cari = mysqli_real_escape_string($koneksi, trim($_GET['cari']));
    $data = mysqli_query($koneksi, "
        SELECT * FROM gallery
        WHERE nama_model LIKE '%$cari%'
        OR    kategori   LIKE '%$cari%'
    ");
} else {
    $data = mysqli_query($koneksi, "SELECT * FROM gallery");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gallery - Arief Salon</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../css/navbar.css">
    <link rel="stylesheet" href="../css/gallery.css">
</head>
<body>

<?php include "navbar.php"; ?>

<!-- ===== PAGE HEADER ===== -->
<div class="page-header">
    <h2>Let's Find Your <span class="red">Haircut</span><br>That <span class="red">Suits You Best</span></h2>
</div>

<!-- ===== SEARCH BAR ===== -->
<form method="GET" class="search-bar">
    <input
        type="text"
        name="cari"
        placeholder="Cari model rambut atau kategori..."
        value="<?= htmlspecialchars($cari) ?>"
    >
    <button type="submit">Cari</button>
</form>

<!-- ===== GALLERY GRID ===== -->
<div class="gallery">
    <?php
    $ada = false;
    while ($d = mysqli_fetch_assoc($data)) {
        $ada = true;
    ?>
    <div class="card">
        <img src="../upload/<?= htmlspecialchars($d['foto']) ?>" alt="<?= htmlspecialchars($d['nama_model']) ?>">
        <div class="card-info">
            <h3><?= htmlspecialchars($d['nama_model']) ?></h3>
            <p><?= htmlspecialchars($d['kategori']) ?></p>
        </div>
    </div>
    <?php } ?>

    <?php if (!$ada) { ?>
    <p class="no-result">Tidak ada foto yang ditemukan.</p>
    <?php } ?>
</div>

<!-- ===== FOOTER ===== -->
<footer>
    <div class="footer-content">
        <h2>ARIEF SALON</h2>
        <p>Ladies &amp; Gentleman</p>
    </div>
    <div class="footer-copy">
        <p>&copy; 2025 All Rights Reserved.</p>
    </div>
</footer>

</body>
</html>
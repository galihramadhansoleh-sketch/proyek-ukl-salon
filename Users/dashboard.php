<?php
session_start();
include "../Includes/koneksi.php";

// Redirect ke login jika belum login
if (!isset($_SESSION['id_user'])) {
    header("Location: login.php");
    exit();
}

$gallery  = mysqli_query($koneksi, "SELECT * FROM gallery  LIMIT 6");
$karyawan = mysqli_query($koneksi, "SELECT * FROM karyawan LIMIT 3");
$layanan  = mysqli_query($koneksi, "SELECT * FROM layanan ");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Arief Salon</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../css/navbar.css">
    <link rel="stylesheet" href="../css/dashboard.css">
</head>
<body>

<?php include "navbar.php"; ?>

<!-- ===== HERO ===== -->
<section class="hero">
    <h1>
        Find your <span class="red">Style</span>,<br>
        Find <span class="blue">StartHere</span>.
    </h1>

    <a href="Booking.php" class="btn">Book Now -></a>

    <img src="../img/Hero.png" class="hero-img" alt="Hero Illustration">
</section>

<!-- ===== ABOUT ===== -->
<section class="about" id="about">
    <div class="text">
        <p>
            ARIEF SALON, Lahir pada tahun 2014 sebagai bisnis yang bergerak
            dibidang jasa. Tempat dimana untuk menghasilkan karya lewat kepercayaan.
        </p>
    </div>

    <div class="card">
        <span class="card-label">Meet our</span>
        <img src="../img/founders1.png" alt="Founder">
        <div class="card-text">
            <h2>FOUNDERS</h2>
            <p>Arif Rahman S.</p>
        </div>
    </div>

    <div class="text1">
        <p>
            ARIEF SALON bukan sekedar potong rambut
            &mdash; ini tentang gaya, percaya diri, dan versi terbaikmu.
        </p>
    </div>
</section>

<!-- ===== OUR PLACE ===== -->
<section class="place-section">
    <div class="place-info">
        <p class="place-label">Our</p>
        <h2 class="place-title">Place</h2>
        <p class="place-salon-name">ARIEF SALON</p>
        <h3 class="place-location">Mutiara Citra Graha</h3>
        <p class="place-address">
            Jl. Forum Mutiara Citra Graha No.02 Blok D2,<br>
            Dukuh Minggi, Glp, Kec. Candi, Kabupaten<br>
            Sidoarjo, Jawa Timur 61271
        </p>
        <p class="place-sublabel">Our Place</p>
        <div class="place-buttons">
            <a href="Booking.php" class="btn-red">Book Now</a>
            <a href="gallery.php" class="btn-outline">Gallery</a>
            <a href="https://maps.app.goo.gl/A2D3fNx235o9QdSD7" target="_blank" class="btn-outline">See On Map</a>
        </div>
    </div>
    <div class="place-images">
        <div class="place-img-box"><img src="../img/Untitled design.png" alt="Foto Salon 1"></div>
    </div>
</section>

<!-- ===== GALLERY PREVIEW ===== -->
<section class="gallery-section">
    <div class="section-header">
        <h2>Let's Find Your <span class="red">Haircut</span><br>That <span class="red">Suits You</span> Best</h2>
    </div>
    <div class="gallery-grid">
        <?php while ($g = mysqli_fetch_assoc($gallery)) { ?>
        
        <div class="gallery-card">
            <img src="../upload/<?= htmlspecialchars($g['foto']) ?>" alt="<?= htmlspecialchars($g['nama_model']) ?>">
            <div class="gallery-info">
                <h4><?= htmlspecialchars($g['nama_model']) ?></h4>
                <p><?= htmlspecialchars($g['kategori']) ?></p>
            </div>
        </div>
        <?php } ?>
    </div>
</section>

<!-- ===== BARBER / KARYAWAN ===== -->
<section class="barber-section">
    <div class="section-header1">
        <h2>let's<span class="red"> meet our</span> employees</h2>
    </div>
    <div class="barber-grid">
        <?php while ($k = mysqli_fetch_assoc($karyawan)) { ?>

        <?php
        $foto = "../img/default.png";

        if($k['nama_karyawan'] == 'arif'){
            $foto = "../img/founders1.png";
        }
        elseif($k['nama_karyawan'] == 'Trilestari'){
            $foto = "../img/myibuk.jpeg";
        }
        ?>

        <div class="barber-card">
            <img src="<?= $foto ?>" class="barber-avatar">

            <h4><?= htmlspecialchars($k['nama_karyawan']) ?></h4>
            <p><?= htmlspecialchars($k['keahlian']) ?></p>
        </div>

        <?php } ?>
    </div>
</section>

<!-- ===== FOOTER ===== -->
<footer>
    <div class="footer-content">
        <h2>ARIEF SALON</h2>
        <p>Ladies &amp; Gentleman</p>
    </div>
    <div class="footer-copy">
        <p>&copy; 2026 All Rights Reserved.</p>
    </div>
</footer>

</body>
</html>
<?php include "../Includes/koneksi.php"; ?>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../css/navbar.css">

<nav class="navbar">
    <div class="logo">
        <h3><span class="iki1">ARIEF</span> SALON</h3>
        <small><span class="iki">Ladies &</span> Gentleman</small>
    </div>

    <ul class="menu">
        <li><a href="dashboard.php">Home</a></li>
        <li><a href="#about">About Us</a></li>
        <li><a href="gallery.php">Gallery</a></li>
        <li><a href="Booking.php">Booking</a></li>
        <li><a href="pembayaran.php">Pembayaran</a></li>
        <li><a href="status.php">Status</a></li>
    </ul>

    <div class="auth">
        <a href="../logout.php" class="logout">Logout</a>
    </div>
</nav>

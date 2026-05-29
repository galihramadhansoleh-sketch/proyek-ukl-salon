<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi - Arief Salon</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../css/regis.css">
</head>
<body>

<div class="container">
    <h1>Buat Akun</h1>
    <p class="subtitle">Bergabung dengan Arief Salon</p>

    <?php if (isset($_GET['error'])) { ?>
        <div class="alert"><?= htmlspecialchars($_GET['error']) ?></div>
    <?php } ?>

    <form method="POST" action="proses_regis.php">
        <input type="text"     name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit" name="register">Daftar Sekarang</button>
    </form>

    <div class="register">
        Sudah punya akun?
        <a href="login.php">Login di sini</a>
    </div>
</div>

</body>
</html>
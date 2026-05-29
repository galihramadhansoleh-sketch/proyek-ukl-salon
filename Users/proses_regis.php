<?php
session_start();
include "../Includes/koneksi.php";

$username = trim($_POST['username']);
$password = $_POST['password'];

// Validasi input tidak kosong
if (empty($username) || empty($password)) {
    header("Location: regis.php?error=Username+dan+password+tidak+boleh+kosong");
    exit();
}

// Cek apakah username sudah dipakai
$stmt = mysqli_prepare($koneksi, "SELECT id_user FROM users WHERE username = ?");
mysqli_stmt_bind_param($stmt, "s", $username);
mysqli_stmt_execute($stmt);
mysqli_stmt_store_result($stmt);

if (mysqli_stmt_num_rows($stmt) > 0) {
    header("Location: regis.php?error=Username+sudah+digunakan,+coba+yang+lain");
    exit();
}
mysqli_stmt_close($stmt);

// Hash password & simpan ke database
$hashed = password_hash($password, PASSWORD_DEFAULT);

$stmt2 = mysqli_prepare($koneksi, "INSERT INTO users (username, password, role) VALUES (?, ?, 'user')");
mysqli_stmt_bind_param($stmt2, "ss", $username, $hashed);

if (mysqli_stmt_execute($stmt2)) {
    header("Location: login.php?success=Registrasi+berhasil,+silakan+login");
    exit();
} else {
    header("Location: regis.php?error=Registrasi+gagal,+silakan+coba+lagi");
    exit();
}
?>
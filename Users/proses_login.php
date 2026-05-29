<?php
session_start();
include "../Includes/koneksi.php";

$username = $_POST['username'];
$password = $_POST['password'];

// Prepared statement untuk cegah SQL Injection
$stmt = mysqli_prepare($koneksi, "SELECT * FROM users WHERE username = ?");
mysqli_stmt_bind_param($stmt, "s", $username);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$data   = mysqli_fetch_assoc($result);

if ($data && password_verify($password, $data['password'])) {
    $_SESSION['id_user']  = $data['id_user'];
    $_SESSION['username'] = $data['username'];
    $_SESSION['role']     = $data['role'];

    if ($data['role'] == 'admin') {
        header("Location: ../admin/dashboard.php");
    } else {
        header("Location: dashboard.php");
    }
    exit();
} else {
    header("Location: login.php?error=Username+atau+password+salah");
    exit();
}
?>
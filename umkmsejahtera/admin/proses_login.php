<?php
session_start();
include 'koneksi.php';

$username = trim($_POST['username']);
$password = trim($_POST['password']);
$captcha_input = $_POST['captcha'];

// 🔴 CEK CAPTCHA
if ($captcha_input !== $_SESSION['captcha']) {
    $_SESSION['error'] = "Captcha salah!";
    header("Location: ../index.php");
    exit;
}

// 🔴 CEK USER
$query = mysqli_query($conn, "SELECT * FROM staf WHERE username='$username'");
$data = mysqli_fetch_assoc($query);

if ($data) {

    if ($password == $data['password']) {

        $_SESSION['login'] = true;
        $_SESSION['username'] = $data['username'];
        $_SESSION['password'] = $data['password'];

        header("Location: ../index.php");
        exit;

    } else {
        $_SESSION['error'] = "Password salah!";
    }

} else {
    $_SESSION['error'] = "Username tidak ditemukan!";
}

exit;
?>
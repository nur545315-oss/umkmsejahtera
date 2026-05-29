<?php
session_start();

$chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz';
$captcha = substr(str_shuffle($chars), 0, 4);

$_SESSION['captcha'] = $captcha;

// buat gambar
$image = imagecreate(100, 40);
$bg = imagecolorallocate($image, 139, 69, 19); // brown
$textcolor = imagecolorallocate($image, 255, 255, 255);

// tulis captcha
imagestring($image, 5, 25, 10, $captcha, $textcolor);

// WAJIB: header harus sebelum output
header("Content-Type: image/png");

// tampilkan gambar
imagepng($image);
imagedestroy($image);
?>
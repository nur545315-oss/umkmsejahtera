<?php
session_start();

$page = isset($_GET['page']) ? $_GET['page'] : 'home';

if (!isset($_SESSION['login'])) {
    include "admin/login.php";
    exit;
}

switch ($page) {

    case 'home':
        include "home.php";
        break;

    case 'dashboard':
        include "admin/dashboard.php";
        break;

    case 'produk':
        include "produk/produk.php";
        break;

    case 'staf':
        include "staf/staf.php";
        break;

    case 'laporan_produk':
        include "laporan/laporan_produk.php";
        break;

    case 'laporan_penjualan':
        include "laporan/laporan_penjualan.php";
        break;

    default:
        echo "<h3>Halaman tidak ditemukan</h3>";
        break;
}
?>
<?php
session_start();
include '../admin/koneksi.php';

$id = $_GET['id'];

mysqli_query($conn, "DELETE FROM staf WHERE id='$id'");

header("Location: staf.php");
?>
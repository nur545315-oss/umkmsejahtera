<?php
include '../admin/koneksi.php';

if (isset($_POST['simpan'])) {

    $nama  = $_POST['nama'];
    $harga = $_POST['harga'];
    $stok  = $_POST['stok'];

    $gambar = $_FILES['gambar']['name'];
    $tmp    = $_FILES['gambar']['tmp_name'];

    move_uploaded_file($tmp, "upload/" . $gambar);

    mysqli_query($conn, "INSERT INTO produk VALUES('', '$nama', '$harga', '$stok', '$gambar')");

    header("Location: produk.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Produk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container mt-5">

<h3>Tambah Produk</h3>

<form method="POST" enctype="multipart/form-data">
    <input type="text" name="nama" class="form-control mb-2" placeholder="Nama Produk" required>
    <input type="number" name="harga" class="form-control mb-2" placeholder="Harga" required>
    <input type="number" name="stok" class="form-control mb-2" placeholder="Stok" required>

    <input type="file" name="gambar" class="form-control mb-2" required>

    <button name="simpan" class="btn btn-success">Simpan</button>
</form>

</body>
</html>
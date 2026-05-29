<?php
include '../admin/koneksi.php';

$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM produk WHERE id=$id");
$d = mysqli_fetch_assoc($data);

if (isset($_POST['update'])) {

    $nama  = $_POST['nama'];
    $harga = $_POST['harga'];
    $stok  = $_POST['stok'];

    if ($_FILES['gambar']['name']) {

        // hapus gambar lama
        unlink("upload/" . $d['gambar']);

        $gambar = $_FILES['gambar']['name'];
        $tmp    = $_FILES['gambar']['tmp_name'];

        move_uploaded_file($tmp, "upload/" . $gambar);

        mysqli_query($conn, "UPDATE produk SET 
            nama_produk='$nama',
            harga='$harga',
            stok='$stok',
            gambar='$gambar'
            WHERE id=$id");

    } else {

        mysqli_query($conn, "UPDATE produk SET 
            nama_produk='$nama',
            harga='$harga',
            stok='$stok'
            WHERE id=$id");
    }

    header("Location: produk.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Produk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container mt-5">

<h3>Edit Produk</h3>

<form method="POST" enctype="multipart/form-data">

    <input type="text" name="nama" value="<?= $d['nama_produk'] ?>" class="form-control mb-2">
    <input type="number" name="harga" value="<?= $d['harga'] ?>" class="form-control mb-2">
    <input type="number" name="stok" value="<?= $d['stok'] ?>" class="form-control mb-2">

    <p>Gambar sekarang:</p>
    <img src="upload/<?= $d['gambar'] ?>" width="100" class="mb-2">

    <input type="file" name="gambar" class="form-control mb-2">

    <button name="update" class="btn btn-primary">Update</button>
</form>

</body>
</html>
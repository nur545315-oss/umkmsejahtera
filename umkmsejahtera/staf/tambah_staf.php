<?php
session_start();
include '../admin/koneksi.php';

if(isset($_POST['simpan'])){

    $nama     = $_POST['nama'];
    $username = $_POST['username'];
    $password = $_POST['password'];

    mysqli_query($conn, "INSERT INTO staf VALUES(
        '',
        '$nama',
        '$username',
        '$password'
    )");

    header("Location: staf.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Staf</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            background:#f5ebe0;
        }

        .card{
            border-radius:15px;
        }

        .btn-brown{
            background:#5C4033;
            color:white;
        }
    </style>
</head>

<body>

<div class="container mt-5">

    <div class="card p-4 shadow">

        <h3>Tambah Staf</h3>

        <form method="POST">

            <div class="mb-3">
                <label>Nama</label>
                <input type="text" name="nama" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Username</label>
                <input type="text" name="username" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Password</label>
                <input type="text" name="password" class="form-control" required>
            </div>

            <button type="submit" name="simpan" class="btn btn-brown">
                Simpan
            </button>

            <a href="staf.php" class="btn btn-secondary">
                Kembali
            </a>

        </form>

    </div>

</div>

</body>
</html>
<?php
session_start();
include '../admin/koneksi.php';

$id = $_GET['id'];

$data = mysqli_query($conn, "SELECT * FROM staf WHERE id='$id'");
$d = mysqli_fetch_assoc($data);

if(isset($_POST['update'])){

    $nama     = $_POST['nama'];
    $username = $_POST['username'];
    $password = $_POST['password'];

    mysqli_query($conn, "UPDATE staf SET
        nama='$nama',
        username='$username',
        password='$password'
        WHERE id='$id'
    ");

    header("Location: staf.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Staf</title>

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

        <h3>Edit Staf</h3>

        <form method="POST">

            <div class="mb-3">
                <label>Nama</label>
                <input type="text" name="nama"
                value="<?= $d['nama']; ?>"
                class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Username</label>
                <input type="text" name="username"
                value="<?= $d['username']; ?>"
                class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Password</label>
                <input type="text" name="password"
                value="<?= $d['password']; ?>"
                class="form-control" required>
            </div>

            <button type="submit" name="update" class="btn btn-brown">
                Update
            </button>

            <a href="staf.php" class="btn btn-secondary">
                Kembali
            </a>

        </form>

    </div>

</div>

</body>
</html>
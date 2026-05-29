<?php
include __DIR__ . '/../admin/koneksi.php';

// session jangan dipanggil kalau sudah dari index
if (!isset($_SESSION['login'])) {
    header("Location: ../index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Staf</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f5ebe0;
        }

        .btn-brown {
            background: #5C4033;
            color: white;
        }

        .btn-brown:hover {
            background: #3e2a22;
            color: white;
        }
    </style>
</head>

<body class="container mt-5">

<h3 class="mb-4">Data Staf</h3>

<a href="tambah_staf.php" class="btn btn-brown mb-3">
    + Tambah Staf
</a>

<table class="table table-bordered table-striped text-center">

    <tr class="table-dark">
        <th>No</th>
        <th>Username</th>
        <th>Password</th>
        <th>Aksi</th>
    </tr>

<?php
$no = 1;

$query = mysqli_query($conn, "SELECT * FROM staf");

while ($d = mysqli_fetch_assoc($query)) {
?>

<tr>
    <td><?= $no++; ?></td>
    <td><?= $d['username']; ?></td>
    <td><?= $d['password']; ?></td>

    <td>
        <a href="edit_staf.php?id=<?= $d['id']; ?>" 
        class="btn btn-warning btn-sm">
        Edit
        </a>

        <a href="hapus_staf.php?id=<?= $d['id']; ?>" 
        class="btn btn-danger btn-sm"
        onclick="return confirm('Yakin ingin hapus?')">
        Hapus
        </a>
    </td>
</tr>

<?php } ?>

</table>

<a href="/umkmsejahtera/index.php?page=dashboard" class="btn btn-secondary">
    ← Kembali
</a>

</body>
</html>
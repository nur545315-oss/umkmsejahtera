<?php
if (!isset($_SESSION['login'])) {
    header("Location: ../index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Produk</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f5ebe0;
        }

        .card-header {
            background: #5C4033;
            color: white;
        }

        .btn-brown {
            background: #5C4033;
            color: white;
        }

        .btn-brown:hover {
            background: #3e2a22;
            color: white;
        }

        table {
            background: white;
        }
    </style>
</head>

<body>

<div class="container mt-4">

    <!-- CARD -->
    <div class="card shadow">

        <!-- HEADER -->
        <div class="card-header">
            <h4 class="mb-0">📦 Laporan Produk</h4>
        </div>

        <!-- BODY -->
        <div class="card-body">

            <table class="table table-bordered table-hover text-center align-middle">

                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Nama Produk</th>
                        <th>Harga</th>
                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td>1</td>
                        <td>Pashmina</td>
                        <td>Rp 78.000</td>
                    </tr>
                </tbody>

            </table>

            <a href="index.php?page=dashboard" class="btn btn-secondary">
                ← Kembali
            </a>

        </div>
    </div>

</div>

</body>
</html>
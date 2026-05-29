<?php
// kalau pakai routing index, session biasanya sudah aktif
if (!isset($_SESSION['login'])) {
    header("Location: ../index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Penjualan</title>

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

    <!-- HEADER -->
    <div class="card shadow">
        <div class="card-header">
            <h4 class="mb-0">📊 Laporan Penjualan</h4>
        </div>

        <div class="card-body">

            <!-- TABLE -->
            <table class="table table-bordered table-hover text-center align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Total Penjualan</th>
                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td>1</td>
                        <td>06-05-2026</td>
                        <td>Rp 250.000</td>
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
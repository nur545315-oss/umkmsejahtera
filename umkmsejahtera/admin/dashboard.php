<?php
include 'koneksi.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard UMKM</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        body {
            background: #f5ebe0;
        }

        .sidebar {
            height: 100vh;
            background: #5C4033;
            color: white;
        }

        .sidebar a {
            display: block;
            color: white;
            padding: 12px;
            text-decoration: none;
            border-radius: 8px;
            margin-bottom: 5px;
        }

        .sidebar a:hover {
            background: #3e2a22;
        }

        .navbar {
            background: #5C4033;
        }

        .card {
            border-radius: 15px;
        }

        .card-title {
            font-weight: bold;
        }
    </style>
</head>

<body>

<div class="container-fluid">
    <div class="row">

        <!-- 🟤 SIDEBAR -->
        <div class="col-md-2 sidebar p-3">
            <h4 class="text-center">UMKM</h4>
            <hr>

            <a href="/umkmsejahtera/index.php?page=dashboard">🏠 Dashboard</a>
            <a href="/umkmsejahtera/index.php?page=produk">📦 Produk</a>
            <a href="/umkmsejahtera/index.php?page=staf">👨‍💼 Staf</a>
            <div class="dropdown">
                <a class="dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                    📊 Laporan
                </a>
                <ul class="dropdown-menu">
                    <li>
                        <a href="index.php?page=laporan_produk">
                            📄 Laporan Produk
                        </a>
                    </li>
                    <li>
                        <a href="index.php?page=laporan_penjualan">
                            💰 Laporan Penjualan
                        </a>
                    </li>
                </ul>
            </div>

            <a href="../admin/logout.php">🚪 Logout</a>
        </div>

        <!-- 🟤 CONTENT -->
        <div class="col-md-10">

            <!-- Navbar -->
            <nav class="navbar text-white p-3">
                <span>Dashboard</span>
                <span>Halo, <?php echo $_SESSION['username']; ?> 👋</span>
            </nav>

            <!-- Isi -->
            <div class="p-4">

                <h3>Selamat Datang 🎉</h3>
                <p>Kelola data UMKM kamu dengan mudah di sini.</p>

                <!-- Card Info -->
                <div class="row mt-4">

                    <div class="col-md-4">
                        <div class="card shadow p-3">
                            <div class="card-body">
                                <h5 class="card-title">Total Produk</h5>
                                <h3>
                                    <?php
                                        $produk = mysqli_query($conn, "SELECT COUNT(*) as total FROM produk");
                                        $data = mysqli_fetch_assoc($produk);
                                        echo $data['total'];
                                    ?>
                                </h3>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="card shadow p-3">
                            <div class="card-body">
                                <h5 class="card-title">Selamat Datang</h5>
                                <p>Semoga harimu menyenangkan 😄</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="card shadow p-3">
                            <div class="card-body">
                                <h5 class="card-title">Status</h5>
                                <p class="text-success">Aktif ✔</p>
                            </div>
                        </div>
                    </div>

                </div>

            </div>

        </div>

    </div>
</div>

</body>
</html>
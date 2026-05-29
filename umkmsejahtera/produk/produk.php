<?php
include __DIR__ . '/../admin/koneksi.php';

// cek login (ambil dari index.php session)
if (!isset($_SESSION['login'])) {
    header("Location: ../index.php");
    exit;
}


// =====================
// HAPUS PRODUK
// =====================
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];

    // ambil data gambar
    $ambil = mysqli_query($conn, "SELECT gambar FROM produk WHERE id='$id'");
    $dataGambar = mysqli_fetch_assoc($ambil);

    // hapus file gambar kalau ada
    if ($dataGambar && $dataGambar['gambar'] != '') {
        $filePath = "upload/" . $dataGambar['gambar'];

        if (file_exists($filePath)) {
            unlink($filePath);
        }
    }

    // hapus data dari database
    mysqli_query($conn, "DELETE FROM produk WHERE id='$id'");

    header("Location: produk.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Produk</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- DataTables -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">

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

        img {
            border-radius: 10px;
        }
    </style>
</head>

<body class="container mt-5">

<h3 class="mb-4">Data Produk</h3>

<!-- SEARCH -->
<form method="GET" class="mb-3">
    <div class="input-group">
        <input type="text" name="cari" class="form-control"
               placeholder="Cari produk..."
               value="<?= isset($_GET['cari']) ? $_GET['cari'] : '' ?>">
        <button class="btn btn-brown">🔍 Cari</button>
    </div>
</form>

<a href="/umkmsejahtera/produk/tambah_produk.php" class="btn btn-brown mb-3">
    + Tambah Produk
</a>

<!-- TABLE -->
<table id="produkTable" class="table table-bordered text-center align-middle">

    <thead class="table-dark">
        <tr>
            <th>No</th>
            <th>Gambar</th>
            <th>Nama Produk</th>
            <th>Harga</th>
            <th>Stok</th>
            <th>Aksi</th>
        </tr>
    </thead>

    <tbody>

<?php
$no = 1;

// search query
if (isset($_GET['cari']) && $_GET['cari'] != '') {
    $cari = $_GET['cari'];
    $query = mysqli_query($conn, "
        SELECT * FROM produk 
        WHERE nama_produk LIKE '%$cari%'
    ");
} else {
    $query = mysqli_query($conn, "SELECT * FROM produk");
}

// cek data
if (mysqli_num_rows($query) > 0) {

    while ($d = mysqli_fetch_assoc($query)) {
?>

<tr>
    <td><?= $no++; ?></td>

    <td>
        <img src="../upload/<?= $d['gambar']; ?>" width="80">
    </td>

    <td><?= $d['nama_produk']; ?></td>

    <td>Rp <?= number_format($d['harga']); ?></td>

    <td><?= $d['stok']; ?></td>

    <td>
        <a href="/umkmsejahtera/produk/edit_produk.php?id=<?= $d['id']; ?>" class="btn btn-warning btn-sm">
            Edit
        </a>

        <a href="/umkmsejahtera/produk/hapus_produk.php?id=<?= $d['id']; ?>"
           class="btn btn-danger btn-sm"
           onclick="return confirm('Yakin ingin hapus?')">
            Hapus
        </a>
    </td>
</tr>

<?php
    }

} else {
    echo "<tr>
            <td colspan='6'>Data tidak ditemukan</td>
          </tr>";
}
?>

    </tbody>
</table>

<a href="/umkmsejahtera/index.php?page=dashboard" class="btn btn-secondary">
    ← Kembali
</a>

<!-- JS -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

<script>
$(document).ready(function () {
    $('#produkTable').DataTable({
        pageLength: 5,
        lengthMenu: [5, 10, 25, 50],
        language: {
            search: "Cari:",
            lengthMenu: "Tampilkan _MENU_ data",
            zeroRecords: "Data tidak ditemukan",
            info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
            paginate: {
                next: "Next",
                previous: "Prev"
            }
        }
    });
});
</script>

</body>
</html>
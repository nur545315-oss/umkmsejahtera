<?php
session_start();
include 'koneksi.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Admin UMKM</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(to right, #5C4033, #8B5E3C);
            height: 100vh;
        }
        .login-card {
            background: #fff8f0;
            border-radius: 15px;
        }
        .btn-brown {
            background-color: #5C4033;
            color: white;
        }
        .btn-brown:hover {
            background-color: #3e2a22;
        }
    </style>
</head>

<body class="d-flex justify-content-center align-items-center">

<div class="card login-card p-4 shadow" style="width: 350px;">
    <h3 class="text-center mb-3">Login Admin</h3>

    <form action="proses_login.php" method="POST">
        
        <div class="mb-3">
            <label>Username</label>
            <input type="text" name="username" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>

        <div class="mb-3 text-center">
            <img src="/umkmsejahtera/admin/captcha.php?rand=<?php echo rand(); ?>" id="captchaImage">
            <small>Ketik sesuai gambar (case sensitive)</small>
            <button type="button" onclick="refreshCaptcha()" class="btn btn-sm btn-secondary mt-2">Refresh</button>
            <script>
            function refreshCaptcha() {
                document.getElementById('captchaImage').src = '/umkmsejahtera/admin/captcha.php?rand=' + Math.random();
                }
            </script>

        </div>

        <div class="mb-3">
            <input type="text" name="captcha" class="form-control" placeholder="Masukkan captcha" required>
        </div>

        <button type="submit" class="btn btn-brown w-100">Login</button>
    </form>

    <?php
    if(isset($_SESSION['error'])){
        echo "<div class='alert alert-danger mt-3'>".$_SESSION['error']."</div>";
        unset($_SESSION['error']);
    }
    ?>

</div>

</body>
</html>
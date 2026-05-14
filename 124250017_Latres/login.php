<?php
session_start();

if (isset($_SESSION['logged_in'])) {
    header('location: koleksi.php');
    exit();
}
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="ubah.css">
</head>
<body>

<div class="halaman-login">
    <div class="kotak-login">
        <h2 class="text-center">Pustaka Digital</h2>
        <h6 class="text-center mb-4">Sistem Perpustakaan Nasional</h6>

        <?php
        if (isset($_SESSION['login_error'])) {
        ?>
        <div class="pesan-error">
            <?php
            echo $_SESSION['login_error'];
            unset($_SESSION['login_error']);
            ?>
        </div>
        <?php
        }
        ?>

        <form method="POST" action="proses_login.php">
            <div class="mb-3">
                <label>Username</label>
                <input type="text" name="username" class="form-control input-login">
            </div>
            <div class="mb-3">
                <label>Password</label>
                <input type="password" name="password" class="form-control input-login">
            </div>
            <button type="submit" class="btn btn-primary w-100">Masuk</button>
        </form>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
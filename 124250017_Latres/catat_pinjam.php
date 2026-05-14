<?php
session_start();
include 'koneksi.php';

if(!isset($_SESSION['logged_in'])) {
    header('location: login.php');
    exit();
}

if(isset($_POST['submit'])){
    $kode_pinjam     = $_POST['kode_pinjam'];
    $nama_peminjam   = $_POST['nama_peminjam'];
    $id_buku         = $_POST['id_buku'];
    $tanggal_pinjam  = $_POST['tanggal_pinjam'];
    $tanggal_kembali = $_POST['tanggal_kembali'];

    $query = mysqli_query($koneksi, "INSERT INTO peminjaman(kode_pinjam, nama_peminjam, id_buku, tanggal_pinjam, tanggal_kembali, status) VALUES('$kode_pinjam', '$nama_peminjam', '$id_buku', '$tanggal_pinjam', '$tanggal_kembali', 'Dipinjam')");
    if ($query){
        mysqli_query($koneksi, "UPDATE buku SET stok = stok - 1 WHERE id_buku='$id_buku'");
        header('location: pinjam.php');
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="ubah.css">
    <title>Peminjaman</title>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-pustaka">
    <div class="container-fluid">
        <a class="navbar-brand brand-pustaka text-white" href="#">Pustaka Digital</a>
        <div class="collapse navbar-collapse">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link" href="koleksi.php">Koleksi Buku</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white" href="pinjam.php">Peminjaman</a>
                </li>
            </ul>
            <a href="logout.php" class="btn btn-light btn-sm">
                <i class="bi bi-box-arrow-right"></i> Keluar
            </a>
        </div>
    </div>
</nav>
<div class="container mt-4">
    <div class="kotak-form">
        <h3 class="text-center mb-4">Form Data Peminjaman</h3>
        <form method="POST">
            <div class="mb-3">
                <label>Kode Peminjaman</label>
                <input type="text" name="kode_pinjam" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Nama Peminjam</label>
                <input type="text" name="nama_peminjam" class="form-control" required>

            </div>
            <div class="mb-3">
                <label>Pilih Buku</label>
                <select name="id_buku" class="form-select" required>
                    <option value=""> Pilih Buku Tersedia </option>

                    <?php
                    $buku = mysqli_query($koneksi,"SELECT * FROM buku WHERE stok >0");
                    while($data = mysqli_fetch_assoc($buku)){
                    ?>

                    <option value="<?php echo $data['id_buku']; ?>">
                        <?php echo $data['judul']; ?> - Stok: <?php echo $data['stok']; ?>
                    </option>
                    <?php } ?>
                </select>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label>Tanggal Pinjam</label>
                    <input type="date" name="tanggal_pinjam" class="form-control" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Tanggal Kembali</label>
                    <input type="date" name="tanggal_kembali" class="form-control" required>
                </div>
            </div>
            <div class="text-center mt-3">
                <a href="pinjam.php" class="btn btn-secondary">Kembali</a>
                <button type="submit" name="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
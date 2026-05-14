<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['logged_in'])) {
    header('location: login.php');
    exit();
}
$id    = $_GET['id'];
$query = mysqli_query($koneksi, "SELECT * FROM buku WHERE id_buku='$id'");
$data  = mysqli_fetch_assoc($query);
if (isset($_POST['kode_buku'])) {
    $kode_buku = $_POST['kode_buku'];
    $judul     = $_POST['judul'];
    $pengarang = $_POST['pengarang'];
    $kategori  = $_POST['kategori'];
    $stok      = $_POST['stok'];

    $update = mysqli_query($koneksi, "UPDATE buku SET kode_buku='$kode_buku', judul='$judul', pengarang='$pengarang', kategori='$kategori', stok='$stok' WHERE id_buku='$id'");
    if ($update) {
        header('location: koleksi.php');
        exit();
    } else {
        echo "Gagal update";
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
    <title>Edit Buku</title>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-pustaka">
    <div class="container-fluid">
        <a class="navbar-brand brand-pustaka text-white" href="#">Pustaka Digital</a>
        <div class="collapse navbar-collapse">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link text-white" href="koleksi.php">Koleksi Buku</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="pinjam.php">Peminjaman</a>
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
        <h3 class="text-center mb-2">Form Edit Buku</h3>

            <form method="POST" action="edit.php?id=<?php echo $id; ?>">
                <div class="mb-2">
                    <label>ID Buku</label>
                    <input type="text" class="form-control id-ubah" value="<?php echo $data['id_buku']; ?>" readonly>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-2">
                        <label>Kode Buku</label>
                        <input type="text" name="kode_buku" class="form-control" value="<?php echo $data['kode_buku']; ?>" required>
                    </div>

                    <div class="col-md-6 mb-2">
                        <label>Jumlah Stok</label>
                        <input type="number" name="stok" class="form-control" min="0" value="<?php echo $data['stok']; ?>" required>
                    </div>
                </div>
                <div class="mb-2">
                    <label>Judul Buku</label>
                    <input type="text" name="judul" class="form-control" value="<?php echo $data['judul']; ?>" required>
                </div>
                <div class="mb-2">
                    <label>Pengarang</label>
                    <input type="text" name="pengarang" class="form-control" value="<?php echo $data['pengarang']; ?>" required>
                </div>

                <div class="mb-2">
                    <label>Kategori</label>
                    <select name="kategori" class="form-select" required>
                        <option value="Fiksi" <?php if ($data['kategori'] == 'Fiksi') echo 'selected'; ?>>Fiksi</option>
                        <option value="Sejarah" <?php if ($data['kategori'] == 'Sejarah') echo 'selected'; ?>>Sejarah</option>
                        <option value="Sains" <?php if ($data['kategori'] == 'Sains') echo 'selected'; ?>>Sains</option>
                        <option value="Teknologi" <?php if ($data['kategori'] == 'Teknologi') echo 'selected'; ?>>Teknologi</option>
                        <option value="Pendidikan" <?php if ($data['kategori'] == 'Pendidikan') echo 'selected'; ?>>Pendidikan</option>
                    </select>
                </div>

                <div class="text-center mt-4">
                    <a href="koleksi.php" class="btn btn-secondary">Kembali</a>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
    </div>  
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>
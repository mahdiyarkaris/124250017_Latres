<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['logged_in'])) {
    header('location: login.php');
    exit();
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

<div class="container mt-4 halaman-pinjam">
    <h3 class="text-center judul-halaman mb-4">Database Peminjaman</h3>
    <div class="text-end mb-3">
        <a href="catat_pinjam.php" class="btn btn-secondary btn-sm">
            <i class="bi bi-file-earmark-plus"></i> Catat Peminjaman
        </a>
    </div>

    <table class="table table-hover">
        <thead class="table-primary">
            <tr>
                <th>No</th>
                <th>Kode Peminjaman</th>
                <th>Peminjam</th>
                <th>Judul Buku</th>
                <th>Tanggal Pinjam</th>
                <th>Tanggal Kembali</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>

        </thead>
        <tbody>
            <?php
            $query = mysqli_query($koneksi, "SELECT * FROM peminjaman JOIN buku ON peminjaman.id_buku = buku.id_buku");
            while ($data = mysqli_fetch_assoc($query)) {
            ?>
            <tr>
                <td><?php echo $data['id_peminjaman']; ?></td>
                <td><?php echo $data['kode_pinjam']; ?></td>
                <td><?php echo $data['nama_peminjam']; ?></td>
                <td><?php echo $data['judul']; ?></td>
                <td><?php echo $data['tanggal_pinjam']; ?></td>
                <td><?php echo $data['tanggal_kembali']; ?></td>
                <td><?php echo $data['status']; ?></td>
                <td>
                    <?php
                    if($data['status'] == 'Dipinjam') {
                    ?>
                        <a href="kembalikan.php?id=<?php echo $data['id_peminjaman']; ?>&id_buku=<?php echo $data['id_buku']; ?>" class="btn btn-primary btn-sm" onclick="return confirm('Yakin buku sudah dikembalikan?')">Kembalikan</a>
                    <?php
                    }else{
                    ?>
                    <button class="btn btn-success btn-sm" disabled>Selesai</button>

                    <?php
                    }
                    ?>

                </td>
            </tr>

            <?php } ?>
        </tbody>
    </table>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php
session_start();
include 'koneksi.php';

if(!isset($_SESSION['logged_in'])) {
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
    <title>Koleksi Buku</title>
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

<div class="container mt-3">
    <h3 class="text-center judul-halaman mb-4">Koleksi Buku</h3>
    <div class="text-end mb-3">
        <button class="btn btn-secondary" data-bs-toggle="modal" data-bs-target="#modalTambah">
            <i class="bi bi-plus"></i>
            Tambah Koleksi
        </button>
    </div>
    <table class="table table-hover">
        <thead class="table-primary">
            <tr>
                <th>ID</th>
                <th>Kode Buku</th>
                <th>Judul</th>
                <th>Pengarang</th>
                <th>Kategori</th>
                <th>Stok</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
            <tbody>
                <?php
                $query = mysqli_query($koneksi, "SELECT * FROM buku");
                while($data = mysqli_fetch_assoc($query)) {
                    $stok = $data['stok'];
                    if($stok == 0){
                        $status ="Habis";
                    }else if ($stok <= 5) {
                        $status ="Menipis";
                    } else{
                        $status ="Tersedia";
                    }
                ?>
                <tr>
                    <td><?php echo $data['id_buku']; ?></td>
                    <td><?php echo $data['kode_buku']; ?></td>
                    <td><?php echo $data['judul']; ?></td>
                    <td><?php echo $data['pengarang']; ?></td>
                    <td><?php echo $data['kategori']; ?></td>
                    <td><?php echo $data['stok']; ?></td>
                    <td><?php echo $status; ?></td>
                    <td>
                        <a href="edit.php?id=<?php echo $data['id_buku']; ?>" class="btn btn-success btn-sm">Edit</a>
                        <a href="hapus.php?id=<?php echo $data['id_buku']; ?>" class="btn btn-warning btn-sm" onclick="return confirm('Yakin ingin menghapus buku ini?')">Hapus</a>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
    </table>
</div>

<div class="modal fade" id="modalTambah" tabindex="-1" aria-labelledby="labelTambah" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="labelTambah">Tambah Koleksi Buku</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form method="POST" action="tambah.php">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Kode Buku</label>
                            <input type="text" name="kode_buku" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Jumlah Stok</label>
                            <input type="number" name="stok" class="form-control" min="0" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label>Judul Buku</label>
                        <input type="text" name="judul" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Pengarang</label>
                        <input type="text" name="pengarang" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Kategori</label>
                        <select name="kategori" class="form-select" required>
                            <option value="Fiksi">Fiksi</option>
                            <option value="Sejarah">Sejarah</option>
                            <option value="Sains">Sains</option>
                            <option value="Teknologi">Teknologi</option>
                            <option value="Pendidikan">Pendidikan</option>
                        </select>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Kembali</button>
                        <button type="submit" class="btn btn-primary">Tambah</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>
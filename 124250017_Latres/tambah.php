<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['logged_in'])) {
    header('location: login.php');
    exit();
}

$kode_buku = $_POST['kode_buku'];
$judul = $_POST['judul'];
$pengarang = $_POST['pengarang'];
$kategori = $_POST['kategori'];
$stok = $_POST['stok'];

$query = mysqli_query($koneksi,"INSERT INTO buku(kode_buku, judul, pengarang, kategori, stok) VALUES('$kode_buku', '$judul', '$pengarang', '$kategori', '$stok')");
if($query) {
    header('location: koleksi.php');
    exit();
} else{
    echo "Gagal menambah buku";
}
?>
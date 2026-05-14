<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['logged_in'])) {
    header('location: login.php');
    exit();
}

$id = $_GET['id'];
$data = mysqli_query($koneksi, "SELECT * FROM peminjaman WHERE id_peminjaman='$id'");
$pinjam = mysqli_fetch_assoc($data);
$id_buku = $pinjam['id_buku'];

mysqli_query($koneksi, "UPDATE peminjaman SET status='Dikembalikan' WHERE id_peminjaman='$id'");
mysqli_query($koneksi, "UPDATE buku SET stok = stok + 1 WHERE id_buku='$id_buku'");

header('location: pinjam.php');
exit();
?>
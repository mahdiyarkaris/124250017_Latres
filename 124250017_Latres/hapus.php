<?php
session_start();
include 'koneksi.php';
if (!isset($_SESSION['logged_in'])) {
    header('location: login.php');
    exit();
}

$id = $_GET['id'];
mysqli_query($koneksi, "DELETE FROM peminjaman WHERE id_buku='$id'");
$query = mysqli_query($koneksi, "DELETE FROM buku WHERE id_buku='$id'");
if ($query) {
    header('location: koleksi.php');
    exit();
} else {
    echo "Gagal menghapus";
}
?>
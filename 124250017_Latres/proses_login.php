<?php
session_start();
include 'koneksi.php';

$username = $_POST['username'];
$password = $_POST['password'];
if (empty($username) || empty($password)) {
    $_SESSION['login_error'] = "Username dan password tidak boleh kosong!";
    header('location: login.php');
    exit();

}
$query = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$username' AND password='$password'");
$data = mysqli_fetch_assoc($query);
if($data) {
    $_SESSION['logged_in'] = true;
    $_SESSION['username'] = $data['username'];
    header('location: koleksi.php');
    exit();
} else{
    $_SESSION['login_error'] = "Username atau password salah!";
    header('location: login.php');
    exit();
}
?>
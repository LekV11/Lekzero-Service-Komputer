<?php
$host = "localhost";
$user = "root";
$pass = ""; // kosongkan jika menggunakan XAMPP bawaan
$db   = "service_komputer";

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
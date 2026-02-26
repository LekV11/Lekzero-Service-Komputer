<?php
include 'koneksi.php';

$id = $_GET['id']; // Ambil ID dari URL

// Jalankan perintah hapus
mysqli_query($koneksi, "DELETE FROM tiket WHERE id='$id'");

// Kembali ke halaman utama
header("Location: index.php");
?>
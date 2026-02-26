<?php
include 'koneksi.php';

// Jika tombol simpan ditekan
if (isset($_POST['simpan'])) {
    $nama = $_POST['nama_pelanggan'];
    $keluhan = $_POST['keluhan'];
    $tanggal = $_POST['tanggal_masuk'];
    $status = $_POST['status'];
    $teknisi = $_POST['teknisi'];

    $query = "INSERT INTO tiket (nama_pelanggan, keluhan, tanggal_masuk, status, teknisi) 
              VALUES ('$nama', '$keluhan', '$tanggal', '$status', '$teknisi')";
    
    if (mysqli_query($koneksi, $query)) {
        header("Location: index.php"); // Kembali ke halaman utama jika sukses
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Tambah Tiket</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2>Tambah Tiket Service</h2>
    <form method="POST" action="">
        <div class="mb-3">
            <label>Nama Pelanggan</label>
            <input type="text" name="nama_pelanggan" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Keluhan</label>
            <textarea name="keluhan" class="form-control" rows="3" required></textarea>
        </div>
        <div class="mb-3">
            <label>Tanggal Masuk</label>
            <input type="date" name="tanggal_masuk" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Status</label>
            <select name="status" class="form-control">
                <option value="Pending">Pending</option>
                <option value="Proses">Proses</option>
                <option value="Selesai">Selesai</option>
            </select>
        </div>
        <div class="mb-3">
            <label>Teknisi yang Menangani</label>
            <input type="text" name="teknisi" class="form-control" required>
        </div>
        <button type="submit" name="simpan" class="btn btn-primary">Simpan Tiket</button>
        <a href="index.php" class="btn btn-secondary">Batal</a>
    </form>
</div>
</body>
</html>
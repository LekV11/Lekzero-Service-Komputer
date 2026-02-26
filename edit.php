<?php
include 'koneksi.php';

// Mengambil ID dari URL
$id = $_GET['id'];
$data = mysqli_query($koneksi, "SELECT * FROM tiket WHERE id='$id'");
$row = mysqli_fetch_array($data);

// Jika tombol update ditekan
if (isset($_POST['update'])) {
    $nama = $_POST['nama_pelanggan'];
    $keluhan = $_POST['keluhan'];
    $tanggal = $_POST['tanggal_masuk'];
    $status = $_POST['status'];
    $teknisi = $_POST['teknisi'];

    $query = "UPDATE tiket SET 
                nama_pelanggan='$nama', 
                keluhan='$keluhan', 
                tanggal_masuk='$tanggal', 
                status='$status', 
                teknisi='$teknisi' 
              WHERE id='$id'";
    
    if (mysqli_query($koneksi, $query)) {
        header("Location: index.php");
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Edit Tiket</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2>Edit Tiket Service</h2>
    <form method="POST" action="">
        <div class="mb-3">
            <label>Nama Pelanggan</label>
            <input type="text" name="nama_pelanggan" class="form-control" value="<?= $row['nama_pelanggan']; ?>" required>
        </div>
        <div class="mb-3">
            <label>Keluhan</label>
            <textarea name="keluhan" class="form-control" rows="3" required><?= $row['keluhan']; ?></textarea>
        </div>
        <div class="mb-3">
            <label>Tanggal Masuk</label>
            <input type="date" name="tanggal_masuk" class="form-control" value="<?= $row['tanggal_masuk']; ?>" required>
        </div>
        <div class="mb-3">
            <label>Status</label>
            <select name="status" class="form-control">
                <option value="Pending" <?= ($row['status'] == 'Pending') ? 'selected' : ''; ?>>Pending</option>
                <option value="Proses" <?= ($row['status'] == 'Proses') ? 'selected' : ''; ?>>Proses</option>
                <option value="Selesai" <?= ($row['status'] == 'Selesai') ? 'selected' : ''; ?>>Selesai</option>
            </select>
        </div>
        <div class="mb-3">
            <label>Teknisi</label>
            <input type="text" name="teknisi" class="form-control" value="<?= $row['teknisi']; ?>" required>
        </div>
        <button type="submit" name="update" class="btn btn-warning">Update Tiket</button>
        <a href="index.php" class="btn btn-secondary">Batal</a>
    </form>
</div>
</body>
</html>
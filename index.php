<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Manajemen Tiket Service</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Enter Komputer Service Ticket Management</h2>
    <img src="logo.png" alt="Logo Perusahaan" width="100" height="auto">
</div>
    <a href="tambah.php" class="btn btn-primary mb-3">Tambah Tiket Baru</a>
    
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Pelanggan</th>
                <th>Keluhan</th>
                <th>Tanggal Masuk</th>
                <th>Status</th>
                <th>Teknisi</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            $data = mysqli_query($koneksi, "SELECT * FROM tiket ORDER BY id DESC");
            while ($row = mysqli_fetch_array($data)) {
            ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><?= $row['nama_pelanggan']; ?></td>
                <td><?= $row['keluhan']; ?></td>
                <td><?= $row['tanggal_masuk']; ?></td>
                <td>
                    <?php if($row['status'] == 'Pending') { echo "<span class='badge bg-danger'>Pending</span>"; } ?>
                    <?php if($row['status'] == 'Proses') { echo "<span class='badge bg-warning text-dark'>Proses</span>"; } ?>
                    <?php if($row['status'] == 'Selesai') { echo "<span class='badge bg-success'>Selesai</span>"; } ?>
                </td>
                <td><?= $row['teknisi']; ?></td>
                <td>
                    <a href="edit.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                    <a href="hapus.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus tiket ini?')">Hapus</a>
                </td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</div>
</body>
</html>
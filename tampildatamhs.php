<?php
session_start();
// Cek apakah user sudah login
if($_SESSION['status'] != "login"){
    header("location:login.php?pesan=belum_login");
}

include "koneksi.php";
$query = "SELECT * FROM mhs ORDER BY id DESC";
$result = mysqli_query($koneksi, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4 shadow">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">SIAKAD KAMPUS</a>
            <div class="d-flex text-white align-items-center">
                <span class="me-3"><i class="fas fa-user-circle"></i> Halo, <?= $_SESSION['username']; ?></span>
                <a href="logout.php" class="btn btn-danger btn-sm"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="alert alert-info shadow-sm d-flex justify-content-between align-items-center" role="alert">
            <div>
                <strong>NIM:</strong> A12.2024.07235 | 
                <strong>Nama:</strong> GALANG PRASADA ARIYANTO
            </div>
            <a href="cetak.php" target="_blank" class="btn btn-warning btn-sm fw-bold"><i class="fas fa-print"></i> Cetak Laporan</a>
        </div>

        <div class="card shadow">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h4 class="mb-0 text-primary fw-bold">Daftar Mahasiswa</h4>
                <a href="tambahdatamhs.php" class="btn btn-success btn-sm"><i class="fas fa-plus"></i> Tambah Data</a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover align-middle">
                        <thead class="table-dark text-center">
                            <tr>
                                <th>No</th>
                                <th>NIM</th>
                                <th>Nama</th>
                                <th>TTL</th>
                                <th>Kota</th>
                                <th>JK</th>
                                <th>Hobi</th>
                                <th>Email</th>
                                <th style="width: 150px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $no = 1;
                            while($row = mysqli_fetch_assoc($result)) { 
                            ?>
                            <tr>
                                <td class="text-center"><?= $no++; ?></td>
                                <td><?= $row['nim']; ?></td>
                                <td><?= $row['nama']; ?></td>
                                <td><?= $row['tempatLahir'] . ", <br>" . date('d-m-Y', strtotime($row['tanggalLahir'])); ?></td>
                                <td><?= $row['kota']; ?></td>
                                <td class="text-center"><?= $row['jenisKelamin']; ?></td>
                                <td><?= $row['hobi']; ?></td>
                                <td><?= $row['email']; ?></td>
                                <td class="text-center">
                                    <a href="edit.php?id=<?= $row['id']; ?>" class="btn btn-warning btn-sm text-white" title="Edit"><i class="fas fa-edit"></i></a>
                                    <a href="hapus.php?id=<?= $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus data <?= $row['nama']; ?>?')" title="Hapus"><i class="fas fa-trash"></i></a>
                                </td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
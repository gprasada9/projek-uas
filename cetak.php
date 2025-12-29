<?php
session_start();
if($_SESSION['status'] != "login"){ header("location:login.php"); }
include "koneksi.php";
?>
<!DOCTYPE html>
<html>
<head>
    <title>Cetak Laporan Data Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* CSS khusus cetak */
        @media print {
            .no-print { display: none; }
            body { background-color: white !important; -webkit-print-color-adjust: exact; }
        }
    </style>
</head>
<body onload="window.print()"> 
    <div class="container mt-4">
        <div class="text-center mb-4">
            <h3>LAPORAN DATA MAHASISWA</h3>
            <p>Universitas Dian Nuswantoro - Fakultas Ilmu Komputer</p>
            <hr>
        </div>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>No</th>
                    <th>NIM</th>
                    <th>Nama</th>
                    <th>TTL</th>
                    <th>Alamat</th>
                    <th>Email</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                $sql = mysqli_query($koneksi, "SELECT * FROM mhs ORDER BY nim ASC");
                while($d = mysqli_fetch_array($sql)){
                ?>
                <tr>
                    <td class="text-center"><?= $no++; ?></td>
                    <td><?= $d['nim']; ?></td>
                    <td><?= $d['nama']; ?></td>
                    <td><?= $d['tempatLahir'] . ", " . date('d/m/Y', strtotime($d['tanggalLahir'])); ?></td>
                    <td><?= $d['alamat'] . " - " . $d['kota']; ?></td>
                    <td><?= $d['email']; ?></td>
                </tr>
                <?php } ?>
            </tbody>
        </table>

        <div class="mt-5 text-end">
            <p>Semarang, <?= date('d F Y'); ?></p>
            <br><br><br>
            <p>( Galang Prasada Ariyanto )</p>
            <p>Administrator</p>
        </div>
    </div>
</body>
</html>
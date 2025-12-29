<?php
session_start();
if($_SESSION['status'] != "login"){ header("location:login.php"); }

include "koneksi.php";
$id = $_GET['id']; // Ambil ID dari URL
$query = mysqli_query($koneksi, "SELECT * FROM mhs WHERE id='$id'");
$d = mysqli_fetch_array($query);

// Pecah string hobi menjadi array agar bisa dicek (checklist)
$data_hobi = explode(", ", $d['hobi']); 
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Edit Data Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5 mb-5">
        <div class="card shadow">
            <div class="card-header bg-warning text-white">
                <h3 class="card-title mb-0">Edit Data Mahasiswa</h3>
            </div>
            <div class="card-body">
                <form action="proses_edit.php" method="POST">
                    <input type="hidden" name="id" value="<?= $d['id']; ?>">

                    <div class="mb-3">
                        <label class="form-label">NIM</label>
                        <input type="text" name="nim" class="form-control" value="<?= $d['nim']; ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="nama" class="form-control" value="<?= $d['nama']; ?>" required>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Tempat Lahir</label>
                            <input type="text" name="tempatLahir" class="form-control" value="<?= $d['tempatLahir']; ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Tanggal Lahir</label>
                            <input type="date" name="tanggalLahir" class="form-control" value="<?= $d['tanggalLahir']; ?>" required>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Jumlah Saudara</label>
                        <input type="number" name="jmlSaudara" class="form-control" value="<?= $d['jmlSaudara']; ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Alamat</label>
                        <textarea name="alamat" class="form-control" rows="3"><?= $d['alamat']; ?></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Kota</label>
                        <select name="kota" class="form-select">
                            <?php 
                            $kota = ["Semarang", "Solo", "Brebes", "Kudus", "Demak", "Salatiga"];
                            foreach($kota as $k){
                                $pilih = ($d['kota'] == $k) ? "selected" : "";
                                echo "<option value='$k' $pilih>$k</option>";
                            }
                            ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label d-block">Jenis Kelamin</label>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="jk" value="L" <?= ($d['jenisKelamin'] == 'L') ? 'checked' : ''; ?>>
                            <label class="form-check-label">Laki-laki</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="jk" value="P" <?= ($d['jenisKelamin'] == 'P') ? 'checked' : ''; ?>>
                            <label class="form-check-label">Perempuan</label>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label d-block">Status Keluarga</label>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="statusKeluarga" value="K" <?= ($d['statusKeluarga'] == 'K') ? 'checked' : ''; ?>>
                            <label class="form-check-label">Kawin</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="statusKeluarga" value="B" <?= ($d['statusKeluarga'] == 'B') ? 'checked' : ''; ?>>
                            <label class="form-check-label">Belum Kawin</label>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label d-block">Hobi</label>
                        <?php 
                        $list_hobi = ["Membaca", "Olahraga", "Musik", "Traveling"];
                        foreach($list_hobi as $lh){
                            $cek = (in_array($lh, $data_hobi)) ? "checked" : "";
                            echo "<div class='form-check form-check-inline'>
                                    <input class='form-check-input' type='checkbox' name='hobi[]' value='$lh' $cek>
                                    <label class='form-check-label'>$lh</label>
                                  </div>";
                        }
                        ?>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" value="<?= $d['email']; ?>" required>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="tampildatamhs.php" class="btn btn-secondary">Kembali</a>
                        <button type="submit" class="btn btn-primary">Update Data</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
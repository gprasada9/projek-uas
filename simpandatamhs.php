<?php
include "koneksi.php";

$nim            = $_POST['nim'];
$nama           = $_POST['nama'];
$tempatLahir    = $_POST['tempatLahir'];
$tanggalLahir   = $_POST['tanggalLahir'];
$jmlSaudara     = $_POST['jmlSaudara'];
$alamat         = $_POST['alamat'];
$kota           = $_POST['kota'];
$jk             = $_POST['jk'];
$statusKeluarga = $_POST['statusKeluarga'];
$email          = $_POST['email'];

$hobi = "";
if (isset($_POST['hobi'])) {
    $hobi = implode(", ", $_POST['hobi']);
}

// Password default '12345' karena diinput oleh admin
$pass = password_hash("12345", PASSWORD_DEFAULT);

$sql = "INSERT INTO mhs (nim, nama, tempatLahir, tanggalLahir, jmlSaudara, alamat, kota, jenisKelamin, statusKeluarga, hobi, email, pass) 
        VALUES ('$nim', '$nama', '$tempatLahir', '$tanggalLahir', '$jmlSaudara', '$alamat', '$kota', '$jk', '$statusKeluarga', '$hobi', '$email', '$pass')";

if (mysqli_query($koneksi, $sql)) {
    // Redirect ke halaman tampil yang benar
    echo "<script>alert('Data Berhasil Disimpan'); window.location='tampildatamhs.php';</script>";
} else {
    echo "Gagal menyimpan data: " . mysqli_error($koneksi);
}
?>
<?php
include "koneksi.php";

$id = $_POST['id'];
$nim = $_POST['nim'];
$nama = $_POST['nama'];
$tempatLahir = $_POST['tempatLahir'];
$tanggalLahir = $_POST['tanggalLahir'];
$jmlSaudara = $_POST['jmlSaudara'];
$alamat = $_POST['alamat'];
$kota = $_POST['kota'];
$jk = $_POST['jk'];
$statusKeluarga = $_POST['statusKeluarga'];
$email = $_POST['email'];

$hobi = "";
if (isset($_POST['hobi'])) {
    $hobi = implode(", ", $_POST['hobi']);
}

// Query Update
$query = "UPDATE mhs SET 
            nim='$nim', 
            nama='$nama', 
            tempatLahir='$tempatLahir', 
            tanggalLahir='$tanggalLahir', 
            jmlSaudara='$jmlSaudara', 
            alamat='$alamat', 
            kota='$kota', 
            jenisKelamin='$jk', 
            statusKeluarga='$statusKeluarga', 
            hobi='$hobi', 
            email='$email' 
          WHERE id='$id'";

if (mysqli_query($koneksi, $query)) {
    echo "<script>alert('Data Berhasil Diupdate'); window.location='tampildatamhs.php';</script>";
} else {
    echo "Gagal update: " . mysqli_error($koneksi);
}
?>
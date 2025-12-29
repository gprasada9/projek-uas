<?php
session_start();
if($_SESSION['status'] != "login"){ header("location:login.php"); }

include "koneksi.php";
$id = $_GET['id'];

$hapus = mysqli_query($koneksi, "DELETE FROM mhs WHERE id='$id'");

if($hapus){
    header("location:tampildatamhs.php");
} else {
    echo "<script>alert('Gagal menghapus data'); window.location='tampildatamhs.php';</script>";
}
?>
<?php 
session_start();
include '../koneksi.php';
$id = $_GET['id'];
mysqli_query($koneksi, "DELETE FROM pendaftar WHERE id='$id'");
header("location: data_pendaftaran.php");
?>
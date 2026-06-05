<?php 
session_start();
include '../koneksi.php';

// CEK KONEKSI
if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// CEK ID / NO PENDAFTARAN
if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "No pendaftaran tidak ditemukan!";
    exit;
}

// AMBIL NO PENDAFTARAN (BUKAN INT)
$no_pendaftaran = mysqli_real_escape_string($koneksi, $_GET['id']);

// CEK DATA ADA ATAU TIDAK
$cek = mysqli_query($koneksi, "SELECT * FROM pendaftar WHERE no_pendaftaran='$no_pendaftaran'");

if (mysqli_num_rows($cek) == 0) {
    echo "Data tidak ditemukan!";
    exit;
}

// HAPUS DATA
$query = "DELETE FROM pendaftar WHERE no_pendaftaran='$no_pendaftaran'";
$result = mysqli_query($koneksi, $query);

if ($result) {
    header("Location: data_pendaftaran.php?status=success");
    exit;
} else {
    echo "Gagal menghapus: " . mysqli_error($koneksi);
}
?>
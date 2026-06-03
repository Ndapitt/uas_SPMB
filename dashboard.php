<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['login'])) { 
    header("Location: login.php"); 
    exit; 
}

// Fitur Menampilkan Total Pendaftar (Sesuai Syarat Narasi Soal)
$hitung = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM pendaftar");
$total = mysqli_fetch_assoc($hitung)['total'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Panitia</title>
</head>
<body>
    <h2>Dashboard Panitia PPDB</h2>
    <p>Selamat Datang, <b><?= htmlspecialchars($_SESSION['nama']); ?></b> (<?= htmlspecialchars($_SESSION['username']); ?>)</p>
    <hr>

    <h3>Menu Navigasi Utama:</h3>
    <ul>
        <li><a href="data_pendaftar.php" style="font-size: 16px; font-weight: bold;">Masuk Ke Data Pendaftaran Calon Siswa</a></li>
        <li><a href="logout.php" onclick="return confirm('Apakah Anda yakin ingin logout?')">Logout / Keluar</a></li>
    </ul>

    <br>
    <table border="1" cellpadding="10" cellspacing="0" style="background-color: #f9f9f9; width: 50%;">
        <tr>
            <td><b>Informasi Statistik Sistem:</b><br>Jumlah total calon pendaftar yang terdaftar saat ini: <b><?= $total; ?> Siswa</b>.</td>
        </tr>
    </table>
</body>
</html>
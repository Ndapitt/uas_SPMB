<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['login'])) { 
    header("Location: login.php"); 
    exit; 
}

// 1. Hitung Total Pendaftar Keseluruhan
$hitung = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM pendaftar");
$total = mysqli_fetch_assoc($hitung)['total'] ?? 0;

// 2. Query Otomatis Mengelompokkan Berdasarkan Jurusan (Kunci Otomatisasi)
// Apapun isi jurusannya di database, akan otomatis ditarik dan dihitung di sini
$query_tren = mysqli_query($koneksi, "SELECT jurusan_pilihan, COUNT(*) as jumlah 
                                      FROM pendaftar 
                                      GROUP BY jurusan_pilihan 
                                      ORDER BY jumlah DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Panitia</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Plus Jakarta Sans', sans-serif; }
        body { background-color: #f8fafc; padding: 30px; color: #1e293b; }
        .container { max-width: 900px; margin: 0 auto; background: white; padding: 25px; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); }
        h2 { color: #0f172a; margin-bottom: 5px; font-size: 22px; }
        p { color: #64748b; font-size: 14px; margin-bottom: 20px; }
        hr { border: 0; border-top: 1px solid #e2e8f0; margin-bottom: 20px; }
        
        /* Navigasi */
        .menu-box { display: flex; gap: 12px; margin-bottom: 25px; }
        .btn { display: inline-flex; align-items: center; gap: 8px; padding: 10px 16px; border-radius: 8px; font-size: 14px; font-weight: 600; text-decoration: none; transition: 0.2s; }
        .btn-primary { background: #2563eb; color: white; }
        .btn-primary:hover { background: #1d4ed8; }
        .btn-danger { background: #fee2e2; color: #ef4444; }
        .btn-danger:hover { background: #fca5a5; color: #b91c1c; }

        /* Grid Statistik */
        .grid-statistik { display: grid; grid-template-columns: 1fr 2fr; gap: 20px; }
        .card-total { background: #f1f5f9; padding: 20px; border-radius: 10px; display: flex; flex-direction: column; justify-content: center; align-items: center; text-align: center; border: 1px solid #e2e8f0; }
        .card-total h4 { font-size: 14px; color: #64748b; font-weight: 600; }
        .card-total .angka { font-size: 36px; font-weight: 700; color: #2563eb; margin: 5px 0; }
        
        /* Tren Jurusan Visualisasi */
        .card-tren { background: #fff; border: 1px solid #e2e8f0; padding: 20px; border-radius: 10px; }
        .card-tren h3 { font-size: 15px; margin-bottom: 15px; color: #0f172a; }
        .item-jurusan { margin-bottom: 12px; }
        .info-jurusan { display: flex; justify-content: space-between; font-size: 12px; font-weight: 600; margin-bottom: 4px; }
        
        /* Batang Progress Mini */
        .progress-bar-bg { background: #e2e8f0; width: 100%; height: 8px; border-radius: 10px; overflow: hidden; }
        .progress-bar-fill { background: #22c55e; height: 100%; border-radius: 10px; transition: width 0.5s ease; }

        @media (max-width: 768px) { .grid-statistik { grid-template-columns: 1fr; } }
    </style>
</head>
<body>

<div class="container">
    <h2>Dashboard Panitia PPDB</h2>
    <p>Selamat Datang, <b><?= htmlspecialchars($_SESSION['nama'] ?? 'Panitia'); ?></b> (<?= htmlspecialchars($_SESSION['username'] ?? 'admin'); ?>)</p>
    <hr>

    <div class="menu-box">
        <a href="data_pendaftar.php" class="btn btn-primary"><i class="fa-solid fa-users"></i> Data Pendaftaran Calon Siswa</a>
        <a href="logout.php" class="btn btn-danger" onclick="return confirm('Apakah Anda yakin ingin logout?')"><i class="fa-solid fa-power-off"></i> Keluar</a>
    </div>

    <div class="grid-statistik">
        <div class="card-total">
            <h4>Total Pendaftar</h4>
            <div class="angka"><?= $total; ?></div>
            <span style="font-size: 12px; color: #64748b;">Siswa Terregistrasi</span>
        </div>

        <div class="card-tren">
            <h3><i class="fa-solid fa-chart-bar" style="color: #2563eb; margin-right: 6px;"></i> Tren Peminatan Jurusan</h3>
            
            <?php 
            if (mysqli_num_rows($query_tren) > 0) {
                while ($row = mysqli_fetch_assoc($query_tren)) {
                    // Menghitung persentase grafik batang secara matematis
                    $persen = $total > 0 ? round(($row['jumlah'] / $total) * 100) : 0;
            ?>
                    <div class="item-jurusan">
                        <div class="info-jurusan">
                            <span><?= htmlspecialchars($row['jurusan_pilihan']); ?></span>
                            <span><?= $row['jumlah']; ?> Siswa (<?= $persen; ?>%)</span>
                        </div>
                        <div class="progress-bar-bg">
                            <div class="progress-bar-fill" style="width: <?= $persen; ?>%;"></div>
                        </div>
                    </div>
            <?php 
                }
            } else {
                echo "<p style='font-style: italic; font-size: 13px;'>Belum ada data pendaftar.</p>";
            }
            ?>
        </div>
    </div>
</div>

</body>
</html>
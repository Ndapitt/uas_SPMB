<?php 
session_start();

// Proteksi halaman
if (!isset($_SESSION['status']) || $_SESSION['status'] != "login") {
    header("location: login.php");
    exit;
}

include "../koneksi.php";

// 1. Menghitung Total Semua Pendaftar
$hitung_total = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM pendaftar");
$row_total = mysqli_fetch_assoc($hitung_total);
$total_pendaftar = $row_total['total'];

// 2. Menghitung Total Pendaftar Jurusan TBSM
$hitung_tbsm = mysqli_query($koneksi, "SELECT COUNT(*) as total_tbsm FROM pendaftar WHERE jurusan_pilihan = 'TBSM'");
$row_tbsm = mysqli_fetch_assoc($hitung_tbsm);
$total_tbsm = $row_tbsm['total_tbsm'];

// 3. Menghitung Total Pendaftar Jurusan TB (Tata Busana)
$hitung_tb = mysqli_query($koneksi, "SELECT COUNT(*) as total_tb FROM pendaftar WHERE jurusan_pilihan = 'TB' OR jurusan_pilihan = 'Tata Busana'");
$row_tb = mysqli_fetch_assoc($hitung_tb);
$total_tb = $row_tb['total_tb'];

// 4. Menghitung Total Pendaftar Jurusan RPL
$hitung_rpl = mysqli_query($koneksi, "SELECT COUNT(*) as total_rpl FROM pendaftar WHERE jurusan_pilihan = 'RPL'");
$row_rpl = mysqli_fetch_assoc($hitung_rpl);
$total_rpl = $row_rpl['total_rpl'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu Utama | Panel Panitia</title>
    <style>
        /* ================= DEFAULTS & UTILITIES ================= */
        * { 
            box-sizing: border-box; 
            margin: 0; 
            padding: 0; 
        }
        body { 
            font-family: 'Segoe UI', Roboto, sans-serif; 
            display: flex; 
            height: 100vh; 
            overflow: hidden; 
        }
        .menu-samping { 
            width: 260px; 
            background-color: #1e293b; 
            color: #d7d8d8; 
            display: flex; 
            flex-direction: column; 
            height: 100%; 
            transition: width 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            flex-shrink: 0;
        }
        .wadah-nama-sekolah { 
            display: flex; 
            align-items: center; 
            justify-content: space-between; 
            padding: 20px; 
            background-color: #0f172a; 
            border-bottom: 1px solid #334155; 
        }
        .teks-sekolah { 
            font-size: 18px; 
            font-weight: 700; 
            overflow: hidden; 
            white-space: nowrap;
        }
        .tombol-menu-laptop { 
            background: #334155; 
            color: white; 
            border: none; 
            width: 32px; 
            height: 32px; 
            border-radius: 6px; 
            cursor: pointer; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            font-size: 16px;  
        }
        .tombol-menu-laptop:hover { 
            background: #475569; 
        }

        /* Daftar Link Navigasi */
        .daftar-navigasi { 
            list-style: none; 
            padding: 20px 0; 
            flex: 1; 
        }
        .daftar-navigasi li a { 
            display: flex; 
            align-items: center; 
            padding: 14px 24px; 
            color: #94a3b8; 
            text-decoration: none; 
            font-size: 15px; 
            font-weight: 500; 
            transition: all 0.2s; 
            white-space: nowrap;
        }
        .daftar-navigasi li a .ikon-menu { 
            margin-right: 15px; 
            font-size: 18px; 
            display: inline-block; 
            width: 20px; 
            text-align: center; 
        }
        .daftar-navigasi li a:hover, 
        .daftar-navigasi li.halaman-aktif a { 
            background-color: #334155; 
            color: #ffffff; 
            padding-left: 20px; 
        }
        .daftar-navigasi li.tombol-keluar a { 
            color: #f87171; 
        }
        .daftar-navigasi li.tombol-keluar a:hover { 
            background-color: #451a1a; 
            color: #ef4444; 
            border-left: 4px solid #ef4444; 
        }
        .kaki-menu-samping { 
            padding: 15px; 
            background-color: #0f172a; 
            font-size: 12px; 
            text-align: center; 
            color: #64748b; 
            border-top: 1px solid #334155; 
            overflow: hidden; 
            white-space: nowrap;
        }

        /* Mode Kecil (Sidebar Ikon) */
        .menu-samping.mode-kecil { 
            width: 70px; 
        }
        .menu-samping.mode-kecil .teks-sekolah { 
            display: none; 
        }
        .menu-samping.mode-kecil .wadah-nama-sekolah { 
            justify-content: center; 
            padding: 20px 0; 
        }
        .menu-samping.mode-kecil .daftar-navigasi li a span:not(.ikon-menu) { 
            display: none; 
        }
        .menu-samping.mode-kecil .daftar-navigasi li a .ikon-menu { 
            margin-right: 0; 
            width: 100%; 
        }
        .menu-samping.mode-kecil .kaki-menu-samping { 
            font-size: 0; 
        }
        .menu-samping.mode-kecil .kaki-menu-samping::before { 
            content: "© '26"; 
            font-size: 11px; 
        }

        /* ================= BAR NAVIGASI ATAS (KHUSUS HP) ================= */
        .bar-atas-hp { 
            display: none; 
            background-color: #1e293b; 
            color: white; 
            padding: 15px 20px; 
            align-items: center; 
            justify-content: space-between; 
            z-index: 110; 
            width: 100%; 
            box-shadow: 0 2px 4px rgba(0,0,0,0.1); 
        }
        .bar-atas-hp .nama-brand-hp { 
            font-weight: 700; 
            font-size: 16px; 
        }
        .tombol-menu-hp { 
            background: #334155; 
            color: white; 
            border: none; 
            width: 35px; 
            height: 35px; 
            border-radius: 6px; 
            font-size: 18px; 
            cursor: pointer; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            transition: background 0.2s; 
        }

        /* Menu Dropdown HP */
        .menu-lipat-hp { 
            display: none; 
            background-color: #0f172a; 
            list-style: none; 
            width: 100%; 
            z-index: 109; 
        }
        .menu-lipat-hp li a { 
            display: flex; 
            align-items: center; 
            padding: 15px 20px; 
            color: #94a3b8; 
            text-decoration: none; 
            font-size: 15px; 
            border-bottom: 1px solid #1e293b; 
        }
        .menu-lipat-hp li.halaman-aktif-hp a { 
            background-color: #1e293b; 
            color: white; 
            border-left: 4px solid #3b82f6; 
        }
        .menu-lipat-hp li.tombol-keluar-hp a { 
            color: #f87171; 
        }
        .menu-lipat-hp.buka-menu { 
            display: block; 
        }

        /* ================= AREA KONTEN UTAMA & DASHBOARD GRID ================= */
        .konten-utama { 
            flex: 1; 
            padding: 40px; 
            overflow-y: auto; 
            background-color: #f8fafc; 
        }
        .baris-judul-halaman { 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            margin-bottom: 25px; 
            padding-bottom: 15px; 
            border-bottom: 2px solid #e2e8f0; 
        }
        .judul-halaman { 
            font-size: 24px; 
            font-weight: 700; 
            color: #0f172a; 
        }
        .label-pengguna { 
            background-color: #e2e8f0; 
            color: #334155; 
            padding: 6px 14px; 
            border-radius: 20px; 
            font-size: 14px; 
            font-weight: 600; 
        }

        /* Layout Grid Utama Dashboard (Desktop) */
        .susunan-kotak-info { 
            display: grid; 
            /* Diubah menjadi responsive auto-fit agar sisa 4 kotak terbagi rata secara estetik */
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); 
            gap: 24px; 
            margin-bottom: 30px; 
        }
        .kotak-info { 
            background: white; 
            border: 1px solid #e2e8f0; 
            border-radius: 12px; 
            padding: 24px; 
            display: flex; 
            flex-direction: column; 
            justify-content: center; 
            min-height: 130px; 
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.06); 
            transition: transform 0.2s, box-shadow 0.2s; 
        }
        .kotak-info:hover { 
            transform: translateY(-2px); 
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.05); 
        }
        
        .judul-kotak { 
            font-size: 12px; 
            color: #7285a0; 
            font-weight: 700; 
            text-transform: uppercase; 
            margin-bottom: 10px; 
            display: flex; 
            align-items: center; 
            gap: 8px; 
            letter-spacing: 0.5px; 
            white-space: nowrap;
        }
        .angka-statistik { 
            font-size: 32px; 
            font-weight: 700; 
            color: #091225; 
            line-height: 1; 
        }
        .angka-statistik span { 
            font-size: 14px; 
            font-weight: 500; 
            color: #94a3b8; 
            margin-left: 5px;
        }

        /* ================= ATURAN PERUBAHAN LAYAR (RESPONSIVE HP) ================= */
        @media (max-width: 768px) {
            body { 
                flex-direction: column; 
                overflow: auto; 
            }
            .menu-samping { 
                display: none; 
            }
            .bar-atas-hp { 
                display: flex; 
                position: sticky; 
                top: 0; 
            }
            .konten-utama { 
                padding: 20px; 
                height: auto; 
            }
            .baris-judul-halaman { 
                flex-direction: column; 
                align-items: flex-start; 
                gap: 10px; 
                margin-bottom: 20px; 
            }
            .judul-halaman { 
                font-size: 20px; 
            }
            
            .susunan-kotak-info { 
                display: grid;
                grid-template-columns: repeat(2, 1fr);
                gap: 14px; 
                overflow-x: visible; 
                padding-bottom: 0;
            }
            
            .kotak-info {
                width: 100%;
                min-height: 110px;
                padding: 16px;
            }
            
            .angka-statistik {
                font-size: 26px;
            }
        }
    </style>
</head>
<body>

    <div class="bar-atas-hp">
        <div class="nama-brand-hp">SMK Riyadhul Ulum</div>
        <button class="tombol-menu-hp" id="tombolMenuHp">⋮</button>
    </div>

    <ul class="menu-lipat-hp" id="menuLipatHp">
        <li class="halaman-aktif-hp"><a href="index.php"><span style="margin-right: 12px;">🏠</span> Menu Utama</a></li>
        <li><a href="data_pendaftaran.php"><span style="margin-right: 12px;">📊</span> Data Pendaftaran</a></li>
        <li class="tombol-keluar-hp"><a href="logout.php"><span style="margin-right: 12px;">🚪</span> Keluar / Logout</a></li>
    </ul>

    <div class="menu-samping" id="menuSampingLaptop">
        <div class="wadah-nama-sekolah">
            <div class="teks-sekolah">SMK Riyadhul Ulum</div>
            <button class="tombol-menu-laptop" id="tombolMenuLaptop">⋮</button>
        </div>
        <ul class="daftar-navigasi">
            <li class="halaman-aktif"><a href="indexpendaftar.php"><span class="ikon-menu">🏠</span><span>Dashboard</span></a></li>
            <li><a href="data_pendaftaran.php"><span class="ikon-menu">📊</span><span>Data Pendaftaran</span></a></li>
            <li class="tombol-keluar"><a href="../logout.php"><span class="ikon-menu">🚪</span><span>Keluar / Logout</span></a></li>
        </ul>
        <div class="kaki-menu-samping">&copy; 2026 SPMB System</div>
    </div>

    <div class="konten-utama">
        <div class="baris-judul-halaman">
            <h2 class="judul-halaman">DASHBOARD ADMIN</h2>
            <div class="label-pengguna">👤 Admin: <?= htmlspecialchars($_SESSION['username']); ?></div>
        </div>

        <div class="susunan-kotak-info">
            <div class="kotak-info">
                <div class="judul-kotak">📊 TOTAL PENDAFTAR</div>
                <div class="angka-statistik"><?= $total_pendaftar; ?><span>Siswa</span></div>
            </div>

            <div class="kotak-info">
                <div class="judul-kotak">🏍️ JURUSAN TBSM</div>
                <div class="angka-statistik"><?= $total_tbsm; ?><span>Siswa</span></div>
            </div>

            <div class="kotak-info">
                <div class="judul-kotak">👗 JURUSAN TB</div>
                <div class="angka-statistik"><?= $total_tb; ?><span>Siswa</span></div>
            </div>

            <div class="kotak-info">
                <div class="judul-kotak">💻 JURUSAN RPL</div>
                <div class="angka-statistik"><?= $total_rpl; ?><span>Siswa</span></div>
            </div>
        </div>
    </div>

    <script>
        const tombolMenuLaptop = document.getElementById('tombolMenuLaptop');
        const menuSampingLaptop = document.getElementById('menuSampingLaptop');
        tombolMenuLaptop.addEventListener('click', () => {
            menuSampingLaptop.classList.toggle('mode-kecil');
        });
        const tombolMenuHp = document.getElementById('tombolMenuHp');
        const menuLipatHp = document.getElementById('menuLipatHp');
        tombolMenuHp.addEventListener('click', () => {
            menuLipatHp.classList.toggle('buka-menu');
            tombolMenuHp.innerHTML = menuLipatHp.classList.contains('buka-menu') ? '✕' : '⋮';
        });
    </script>
</body>
</html>
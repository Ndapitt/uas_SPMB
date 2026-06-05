<?php 
session_start();
if (!isset($_SESSION['status']) || $_SESSION['status'] != "login") {
    header("location: ../login.php");
    exit;
}
include "../koneksi.php";

$hitung_total = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM pendaftar");
$row_total = mysqli_fetch_assoc($hitung_total);
$total_pendaftar = $row_total['total'];

$hitung_tbsm = mysqli_query($koneksi, "SELECT COUNT(*) as total_tbsm FROM pendaftar WHERE jurusan_pilihan = 'TBSM'");
$row_tbsm = mysqli_fetch_assoc($hitung_tbsm);
$total_tbsm = $row_tbsm['total_tbsm'];

$hitung_tb = mysqli_query($koneksi, "SELECT COUNT(*) as total_tb FROM pendaftar WHERE jurusan_pilihan = 'TB' OR jurusan_pilihan = 'Tata Busana'");
$row_tb = mysqli_fetch_assoc($hitung_tb);
$total_tb = $row_tb['total_tb'];

$hitung_rpl = mysqli_query($koneksi, "SELECT COUNT(*) as total_rpl FROM pendaftar WHERE jurusan_pilihan = 'RPL'");
$row_rpl = mysqli_fetch_assoc($hitung_rpl);
$total_rpl = $row_rpl['total_rpl'];

// Cari nilai tertinggi untuk skala grafik batang
$maksimal = max($total_tbsm, $total_tb, $total_rpl, 1);
$tinggi_tbsm = ($total_tbsm / $maksimal) * 100;
$tinggi_tb = ($total_tb / $maksimal) * 100;
$tinggi_rpl = ($total_rpl / $maksimal) * 100;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu Utama | Panel Panitia</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { 
            font-family: 'Segoe UI', Roboto, sans-serif; 
            display: flex; 
            height: 100vh; 
            overflow: hidden; 
            background-color: #f1f5f9; 
        }
        
        /* SIDEBAR PREMIUM */
        .menu-samping { 
            width: 260px; background-color: #0f172a; color: #d7d8d8; 
            display: flex; flex-direction: column; height: 100%; 
            transition: width 0.3s ease; flex-shrink: 0; 
            box-shadow: 4px 0 10px rgba(0,0,0,0.05);
        }
        .wadah-nama-sekolah { 
            display: flex; align-items: center; justify-content: space-between; 
            padding: 20px; background-color: #090d16; border-bottom: 1px solid #1e293b; 
        }
        .teks-sekolah { font-size: 18px; font-weight: 700; color: #1a73e8; }
        .teks-sekolah span { color: #34a853; }
        .tombol-menu-laptop { 
            background: #1e293b; color: white; border: none; width: 32px; height: 32px; 
            border-radius: 6px; cursor: pointer; display: flex; align-items: center; justify-content: center; 
        }
        .daftar-navigasi { list-style: none; padding: 20px 0; flex: 1; }
        .daftar-navigasi li a { 
            display: flex; align-items: center; padding: 14px 24px; color: #94a3b8; 
            text-decoration: none; font-size: 15px; font-weight: 500; transition: all 0.2s; 
        }
        .daftar-navigasi li a .ikon-menu { margin-right: 15px; font-size: 18px; width: 20px; text-align: center; }
        .daftar-navigasi li a:hover, .daftar-navigasi li.halaman-aktif a { 
            background-color: #1e293b; color: #ffffff; padding-left: 28px; border-left: 4px solid #1a73e8; 
        }
        .daftar-navigasi li.tombol-keluar a { color: #f87171; }
        .daftar-navigasi li.tombol-keluar a:hover { background-color: #451a1a; color: #ef4444; border-left: 4px solid #ef4444; }
        .kaki-menu-samping { padding: 15px; background-color: #090d16; font-size: 12px; text-align: center; color: #64748b; border-top: 1px solid #1e293b; }
        
        /* RESPONSIVE LAPTOP MINIMIZED */
        .menu-samping.mode-kecil { width: 70px; }
        .menu-samping.mode-kecil .teks-sekolah, .menu-samping.mode-kecil .daftar-navigasi li a span:not(.ikon-menu) { display: none; }
        .menu-samping.mode-kecil .wadah-nama-sekolah { justify-content: center; }
        .menu-samping.mode-kecil .daftar-navigasi li a { padding-left: 24px; }
        .menu-samping.mode-kecil .kaki-menu-samping { font-size: 0; }
        .menu-samping.mode-kecil .kaki-menu-samping::before { content: "© '26"; font-size: 11px; }
        
        /* MOBILE TOP BAR */
        .bar-atas-hp { display: none; background-color: #0f172a; color: white; padding: 15px 20px; align-items: center; justify-content: space-between; z-index: 110; width: 100%; }
        .bar-atas-hp .nama-brand-hp { font-weight: 700; color: #1a73e8; }
        .bar-atas-hp .nama-brand-hp span { color: #34a853; }
        .tombol-menu-hp { background: #1e293b; color: white; border: none; width: 35px; height: 35px; border-radius: 6px; font-size: 18px; }
        .menu-lipat-hp { display: none; background-color: #090d16; list-style: none; width: 100%; z-index: 109; }
        .menu-lipat-hp li a { display: flex; align-items: center; padding: 15px 20px; color: #94a3b8; text-decoration: none; border-bottom: 1px solid #1e293b; }
        .menu-lipat-hp li.halaman-aktif-hp a { background-color: #1e293b; color: white; border-left: 4px solid #1a73e8; }
        .menu-lipat-hp.buka-menu { display: block; }
        
        /* MAIN CONTENT AREA */
        .konten-utama { flex: 1; padding: 30px; overflow-y: auto; }
        .baris-judul-halaman { display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; padding-bottom: 15px; border-bottom: 2px solid #e2e8f0; }
        .judul-halaman { font-size: 24px; font-weight: 700; color: #0f172a; }
        .label-pengguna { background-color: #fff; color: #1a73e8; padding: 8px 16px; border-radius: 20px; font-size: 14px; font-weight: 600; border: 1px solid rgba(26, 115, 232, 0.15); }
        
        /* MINI COUNTER CARDS */
        .susunan-kotak-info { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 25px; }
        .kotak-info { background: white; border-radius: 12px; padding: 20px; display: flex; align-items: center; gap: 15px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.02); border: 1px solid #e2e8f0; }
        .ikon-bulet { width: 48px; height: 48px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 20px; }
        .bg-b-halus { background-color: #eff6ff; color: #1a73e8; }
        .bg-h-halus { background-color: #f0fdf4; color: #34a853; }
        .bg-k-halus { background-color: #fffbeb; color: #fbbc05; }
        .bg-m-halus { background-color: #fef2f2; color: #ef4444; }
        .judul-kotak { font-size: 11px; color: #64748b; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; }
        .angka-statistik { font-size: 24px; font-weight: 700; color: #0f172a; }

        /* KOMBILASI DUA KOLOM BESAR */
        .grid-fitur-utama { display: grid; grid-template-columns: 1.2fr 1fr; gap: 25px; }
        .kartu-putih { background: white; border: 1px solid #e2e8f0; border-radius: 12px; padding: 24px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.02); }
        .judul-seksi { font-size: 16px; font-weight: 700; color: #0f172a; margin-bottom: 20px; display: flex; align-items: center; gap: 8px; }

        /* CSS CHART BATANG MURNI */
        .wadah-grafik { display: flex; justify-content: space-around; align-items: flex-end; height: 200px; padding-top: 20px; border-bottom: 2px solid #e2e8f0; position: relative; margin-bottom: 15px; }
        .tiang-grafik { display: flex; flex-direction: column; align-items: center; width: 60px; position: relative; }
        .batang-isi { width: 100%; border-radius: 6px 6px 0 0; animation: naik 1s ease-out forwards; min-height: 5px; position: relative; }
        .batang-isi:hover::after {
            content: attr(data-value) " Siswa"; position: absolute; top: -35px; left: 50%; transform: translateX(-50%);
            background: #0f172a; color: white; padding: 4px 8px; border-radius: 4px; font-size: 11px; font-weight: 600; white-space: nowrap;
        }
        .nama-tiang { font-size: 12px; font-weight: 600; color: #64748b; margin-top: 10px; text-align: center; }
        
        /* MULTI-WIDGET MEMO & INFORMASI */
        .kotak-memo { background: #fffbeb; border-left: 4px solid #fbbc05; padding: 15px; border-radius: 0 8px 8px 0; margin-bottom: 15px; }
        .kotak-memo h4 { font-size: 14px; color: #b45309; margin-bottom: 5px; display: flex; align-items: center; gap: 6px; }
        .kotak-memo p { font-size: 13px; color: #78350f; line-height: 1.5; }
        
        .status-badge { display: inline-block; padding: 4px 10px; font-size: 12px; font-weight: 600; border-radius: 20px; background-color: #dcfce7; color: #15803d; }

        @keyframes naik { from { height: 0; } to { height: var(--height); } }

        /* RESPONSIVE SMARTPHONE */
        @media (max-width: 768px) {
            body { flex-direction: column; overflow: auto; }
            .menu-samping { display: none; }
            .bar-atas-hp { display: flex; position: sticky; top: 0; }
            .konten-utama { padding: 20px; height: auto; }
            .baris-judul-halaman { flex-direction: column; align-items: flex-start; gap: 10px; }
            .susunan-kotak-info { grid-template-columns: repeat(2, 1fr); gap: 12px; }
            .grid-fitur-utama { grid-template-columns: 1fr; gap: 20px; }
            .kotak-info { padding: 15px; gap: 10px; }
            .ikon-bulet { width: 38px; height: 38px; font-size: 16px; }
            .angka-statistik { font-size: 20px; }
        }
    </style>
</head>
<body>
    <div class="bar-atas-hp">
        <div class="nama-brand-hp">SMK <span>Riyadhul Ulum</span></div>
        <button class="tombol-menu-hp" id="tombolMenuHp">⋮</button>
    </div>
    <ul class="menu-lipat-hp" id="menuLipatHp">
        <li class="halaman-aktif-hp"><a href="indexpendaftar.php">🏠 Menu Utama</a></li>
        <li><a href="tambah_pendaftaran.php">➕ Tambah Pendaftar</a></li>
        <li><a href="data_pendaftaran.php">📊 Data Pendaftaran</a></li>
        <li class="tombol-keluar-hp"><a href="../logout.php">🚪 Keluar / Logout</a></li>
    </ul>

    <div class="menu-samping" id="menuSampingLaptop">
        <div class="wadah-nama-sekolah">
            <div class="teks-sekolah">SMK <span>Riyadhul Ulum</span></div>
            <button class="tombol-menu-laptop" id="tombolMenuLaptop">⋮</button>
        </div>
        <ul class="daftar-navigasi">
            <li class="halaman-aktif"><a href="indexpendaftar.php"><span class="ikon-menu">🏠</span><span>Dashboard</span></a></li>
            <li><a href="tambah_pendaftaran.php"><span class="ikon-menu">➕</span><span>Tambah Pendaftar</span></a></li>
            <li><a href="data_pendaftaran.php"><span class="ikon-menu">📊</span><span>Data Pendaftaran</span></a></li>
            <li class="tombol-keluar"><a href="../logout.php"><span class="ikon-menu">🚪</span><span>Keluar / Logout</span></a></li>
        </ul>
        <div class="kaki-menu-samping">&copy; 2026 PPDB System</div>
    </div>

    <div class="konten-utama">
        <div class="baris-judul-halaman">
            <h2 class="judul-halaman">DASHBOARD UTAMA</h2>
            <div class="label-pengguna">👤 Admin Panel: <?= htmlspecialchars($_SESSION['username']); ?></div>
        </div>

        <div class="susunan-kotak-info">
            <div class="kotak-info">
                <div class="ikon-bulet bg-b-halus">👥</div>
                <div>
                    <div class="judul-kotak">Total Siswa</div>
                    <div class="angka-statistik"><?= $total_pendaftar; ?></div>
                </div>
            </div>
            <div class="kotak-info">
                <div class="ikon-bulet bg-h-halus">🏍️</div>
                <div>
                    <div class="judul-kotak">TBSM</div>
                    <div class="angka-statistik"><?= $total_tbsm; ?></div>
                </div>
            </div>
            <div class="kotak-info">
                <div class="ikon-bulet bg-k-halus">👗</div>
                <div>
                    <div class="judul-kotak">Tata Busana</div>
                    <div class="angka-statistik"><?= $total_tb; ?></div>
                </div>
            </div>
            <div class="kotak-info">
                <div class="ikon-bulet bg-m-halus">💻</div>
                <div>
                    <div class="judul-kotak">RPL</div>
                    <div class="angka-statistik"><?= $total_rpl; ?></div>
                </div>
            </div>
        </div>

        <div class="grid-fitur-utama">
            <div class="kartu-putih">
                <div class="judul-seksi">📈 Visualisasi Tren Peminatan Jurusan</div>
                <div class="wadah-grafik">
                    <div class="tiang-grafik">
                        <div class="batang-isi" data-value="<?= $total_tbsm; ?>" style="background-color: #34a853; --height: <?= $tinggi_tbsm; ?>%;"></div>
                        <div class="nama-tiang">TBSM</div>
                    </div>
                    <div class="tiang-grafik">
                        <div class="batang-isi" data-value="<?= $total_tb; ?>" style="background-color: #fbbc05; --height: <?= $tinggi_tb; ?>%;"></div>
                        <div class="nama-tiang">TB</div>
                    </div>
                    <div class="tiang-grafik">
                        <div class="batang-isi" data-value="<?= $total_rpl; ?>" style="background-color: #ef4444; --height: <?= $tinggi_rpl; ?>%;"></div>
                        <div class="nama-tiang">RPL</div>
                    </div>
                </div>
                <p style="font-size: 12px; color: #64748b; text-align: center;">*Arahkan kursor pada batang grafik untuk melihat detail angka pendaftar.</p>
            </div>

            <div class="kartu-putih">
                <div class="judul-seksi">📌 Memo & Informasi Panitia</div>
                
                <div class="kotak-memo">
                    <h4>💡 Tips Verifikasi</h4>
                    <p>Pastikan berkas foto pendaftar dan akta kelahiran telah diperiksa kesesuaian datanya sebelum mengubah status kelulusan siswa.</p>
                </div>

                <div class="kotak-memo" style="background-color: #f0fdf4; border-left-color: #34a853;">
                    <h4 style="color: #166534;">🚀 Target PPDB 2026</h4>
                    <p>Kuota penuh masing-masing jurusan adalah 100 kuota siswa baru. Pantau pergerakan data secara berkala.</p>
                </div>

                <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 20px; padding-top: 15px; border-top: 1px solid #e2e8f0;">
                    <span style="font-size: 14px; font-weight: 600; color: #475569;">Status Koneksi Database</span>
                    <span class="status-badge">● Terhubung Secure</span>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Logika Sidebar Laptop
        const tombolMenuLaptop = document.getElementById('tombolMenuLaptop');
        const menuSampingLaptop = document.getElementById('menuSampingLaptop');
        tombolMenuLaptop.addEventListener('click', () => { menuSampingLaptop.classList.toggle('mode-kecil'); });
        
        // Logika Dropdown Menu HP
        const tombolMenuHp = document.getElementById('tombolMenuHp');
        const menuLipatHp = document.getElementById('menuLipatHp');
        tombolMenuHp.addEventListener('click', () => {
            menuLipatHp.classList.toggle('buka-menu');
            tombolMenuHp.innerHTML = menuLipatHp.classList.contains('buka-menu') ? '✕' : '⋮';
        });
    </script>
</body>
</html>
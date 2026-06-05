<?php 
session_start();

// Proteksi halaman login
if (!isset($_SESSION['status']) || $_SESSION['status'] != "login") {
    header("location: ../login.php");
    exit;
}

include "../koneksi.php";

$keyword = "";
$pendaftar_list = [];

// Menggunakan Prepared Statements untuk keamanan maksimal dari SQL Injection
if (isset($_POST['cari'])) {
    $keyword = trim($_POST['keyword']);
    $search_term = "%" . $keyword . "%";
    
    $stmt = $koneksi->prepare("SELECT * FROM pendaftar WHERE nama_lengkap LIKE ? ORDER BY no_pendaftaran ASC");
    $stmt->bind_param("s", $search_term);
} else {
    $stmt = $koneksi->prepare("SELECT * FROM pendaftar ORDER BY no_pendaftaran ASC");
}

if ($stmt->execute()) {
    $result = $stmt->get_result();
    $jumlah_baris = $result->num_rows;
    while ($row = $result->fetch_assoc()) {
        $pendaftar_list[] = $row;
    }
    $stmt->close();
} else {
    $jumlah_baris = 0;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pendaftaran | Panel Panitia</title>
    <style>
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
            background-color: #f4f6f9; 
        }
        
        /* SIDEBAR / MENU SAMPING */
        .menu-samping { 
            width: 260px; 
            background-color: #0f172a; 
            color: #d7d8d8; 
            display: flex; 
            flex-direction: column; 
            height: 100%; 
            transition: width 0.3s cubic-bezier(0.4, 0, 0.2, 1); 
            flex-shrink: 0; 
            box-shadow: 4px 0 10px rgba(0,0,0,0.05);
        }
        .wadah-nama-sekolah { 
            display: flex; 
            align-items: center; 
            justify-content: space-between; 
            padding: 20px; 
            background-color: #090d16; 
            border-bottom: 1px solid #1e293b; 
        }
        .teks-sekolah { 
            font-size: 18px; 
            font-weight: 700; 
            overflow: hidden; 
            white-space: nowrap; 
            color: #1a73e8; 
        }
        .teks-sekolah span { color: #34a853; }
        .tombol-menu-laptop { background: #1e293b; color: white; border: none; width: 32px; height: 32px; border-radius: 6px; cursor: pointer; display: flex; align-items: center; justify-content: center; font-size: 16px; }
        .daftar-navigasi { list-style: none; padding: 20px 0; flex: 1; }
        .daftar-navigasi li a { display: flex; align-items: center; padding: 14px 24px; color: #94a3b8; text-decoration: none; font-size: 15px; font-weight: 500; transition: all 0.2s; white-space: nowrap; }
        .daftar-navigasi li a .ikon-menu { margin-right: 15px; font-size: 18px; width: 20px; text-align: center; }
        .daftar-navigasi li a:hover, .daftar-navigasi li.halaman-aktif a { background-color: #1e293b; color: #ffffff; padding-left: 28px; border-left: 4px solid #1a73e8; }
        .daftar-navigasi li.tombol-keluar a { color: #f87171; }
        .daftar-navigasi li.tombol-keluar a:hover { background-color: #451a1a; color: #ef4444; border-left: 4px solid #ef4444; }
        .kaki-menu-samping { padding: 15px; background-color: #090d16; font-size: 12px; text-align: center; color: #64748b; border-top: 1px solid #1e293b; }
        
        /* MINI SIDEBAR */
        .menu-samping.mode-kecil { width: 70px; }
        .menu-samping.mode-kecil .teks-sekolah { display: none; }
        .menu-samping.mode-kecil .wadah-nama-sekolah { justify-content: center; padding: 20px 0; }
        .menu-samping.mode-kecil .daftar-navigasi li a span:not(.ikon-menu) { display: none; }
        .menu-samping.mode-kecil .daftar-navigasi li a .ikon-menu { margin-right: 0; width: 100%; }
        .menu-samping.mode-kecil .kaki-menu-samping { font-size: 0; }
        .menu-samping.mode-kecil .kaki-menu-samping::before { content: "© '26"; font-size: 11px; }

        /* MOBILE HEADER BAR */
        .bar-atas-hp { display: none; background-color: #0f172a; color: white; padding: 15px 20px; align-items: center; justify-content: space-between; z-index: 110; width: 100%; }
        .bar-atas-hp .nama-brand-hp { font-weight: 700; font-size: 16px; color: #1a73e8; }
        .bar-atas-hp .nama-brand-hp span { color: #34a853; }
        .tombol-menu-hp { background: #1e293b; color: white; border: none; width: 35px; height: 35px; border-radius: 6px; font-size: 18px; cursor: pointer; }
        .menu-lipat-hp { display: none; background-color: #090d16; list-style: none; width: 100%; z-index: 109; }
        .menu-lipat-hp li a { display: flex; align-items: center; padding: 15px 20px; color: #94a3b8; text-decoration: none; font-size: 15px; border-bottom: 1px solid #1e293b; }
        .menu-lipat-hp li.halaman-aktif-hp a { background-color: #1e293b; color: white; border-left: 4px solid #1a73e8; }
        .menu-lipat-hp li.tombol-keluar-hp a { color: #f87171; }
        .menu-lipat-hp.buka-menu { display: block; }

        /* KONTEN UTAMA & LAYOUT */
        .konten-utama { flex: 1; padding: 40px; overflow-y: auto; background-color: #f8fafc; }
        .baris-judul-halaman { display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; padding-bottom: 15px; border-bottom: 2px solid #e2e8f0; }
        .judul-halaman { font-size: 24px; font-weight: 700; color: #0f172a; }
        .label-pengguna { background-color: #fff; color: #1a73e8; padding: 8px 16px; border-radius: 20px; font-size: 14px; font-weight: 600; border: 1px solid rgba(26, 115, 232, 0.15); }
        
        /* BAR UTALITAS (PENCARIAN & FITUR EKSPOR) */
        .baris-utilitas-tabel {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            gap: 15px;
            flex-wrap: wrap;
        }
        .form-cari {
            display: flex;
            gap: 8px;
            max-width: 400px;
            width: 100%;
        }
        .input-cari {
            flex: 1;
            padding: 10px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 14px;
            outline: none;
            transition: all 0.2s;
        }
        .input-cari:focus {
            border-color: #1a73e8;
            box-shadow: 0 0 0 3px rgba(26, 115, 232, 0.1);
        }
        .btn-cari {
            padding: 10px 18px;
            background-color: #1a73e8;
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            font-size: 14px;
        }
        .btn-cari:hover { background-color: #155cb4; }
        .btn-reset {
            padding: 10px 14px;
            background-color: #64748b;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            font-size: 14px;
        }
        .btn-reset:hover { background-color: #475569; }

        /* EKSPOR DATA */
        .grup-ekspor {
            display: flex;
            gap: 8px;
        }
        .btn-ekspor {
            padding: 8px 14px;
            background-color: white;
            border: 1px solid #cbd5e1;
            color: #334155;
            font-size: 13px;
            font-weight: 600;
            border-radius: 8px;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 6px;
            transition: all 0.2s;
        }
        .btn-ekspor:hover {
            background-color: #f8fafc;
            border-color: #94a3b8;
        }

        /* INFO HASIL DATA */
        .info-hasil-data {
            font-size: 14px;
            color: #475569;
            font-weight: 500;
            margin-bottom: 10px;
        }
        .info-hasil-data span {
            background-color: #e2e8f0;
            padding: 2px 8px;
            border-radius: 12px;
            font-weight: 700;
            color: #0f172a;
        }

        /* TABEL */
        .wadah-tabel {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.03);
            border: 1px solid #e2e8f0;
            overflow: hidden;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
            font-size: 14px;
        }
        th {
            background-color: #f8fafc;
            color: #475569;
            font-weight: 600;
            padding: 16px 20px;
            border-bottom: 2px solid #e2e8f0;
        }
        td {
            padding: 16px 20px;
            border-bottom: 1px solid #e2e8f0;
            color: #334155;
            vertical-align: middle;
        }
        tr:hover {
            background-color: #f8fafc;
        }

        /* BADGE JURUSAN */
        .badge-jurusan {
            padding: 4px 10px;
            border-radius: 6px;
            font-weight: 700;
            font-size: 11px;
            display: inline-block;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }
        .badge-rpl { background-color: #fee2e2; color: #ef4444; }
        .badge-tbsm { background-color: #dcfce7; color: #16a34a; }
        .badge-tb { background-color: #fef3c7; color: #d97706; }
        .badge-default { background-color: #eff6ff; color: #2563eb; }

        /* ACTION BUTTONS */
        .aksi-links {
            display: flex;
            gap: 8px;
            justify-content: center;
        }
        .btn-aksi {
            padding: 6px 14px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            transition: transform 0.1s, opacity 0.2s;
        }
        .btn-aksi:hover { opacity: 0.9; transform: translateY(-1px); }
        .btn-edit { background-color: #f59e0b; color: white; box-shadow: 0 2px 4px rgba(245, 158, 11, 0.2); }
        .btn-hapus { background-color: #ef4444; color: white; box-shadow: 0 2px 4px rgba(239, 68, 68, 0.2); }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            body { flex-direction: column; overflow: auto; }
            .menu-samping { display: none; }
            .bar-atas-hp { display: flex; position: sticky; top: 0; }
            .konten-utama { padding: 20px; }
            .baris-judul-halaman { flex-direction: column; align-items: flex-start; gap: 8px; }
            .baris-utilitas-tabel { flex-direction: column; align-items: flex-start; }
            .form-cari { max-width: 100%; }
            .grup-ekspor { width: 100%; justify-content: flex-start; }
            .wadah-tabel { overflow-x: auto; }
        }
    </style>
</head>
<body>

    <div class="bar-atas-hp">
        <div class="nama-brand-hp">SMK <span>Riyadhul Ulum</span></div>
        <button class="tombol-menu-hp" id="tombolMenuHp">⋮</button>
    </div>
    <ul class="menu-lipat-hp" id="menuLipatHp">
        <li><a href="indexpendaftar.php"><span style="margin-right: 12px;">🏠</span> Menu Utama</a></li>
        <li><a href="tambah_pendaftaran.php"><span style="margin-right: 12px;">➕</span> Tambah Pendaftar</a></li>
        <li class="halaman-aktif-hp"><a href="data_pendaftaran.php"><span style="margin-right: 12px;">📊</span> Data Pendaftaran</a></li>
        <li class="tombol-keluar-hp"><a href="../logout.php"><span style="margin-right: 12px;">🚪</span> Keluar / Logout</a></li>
    </ul>

    <div class="menu-samping" id="menuSampingLaptop">
        <div class="wadah-nama-sekolah">
            <div class="teks-sekolah">SMK <span>Riyadhul Ulum</span></div>
            <button class="tombol-menu-laptop" id="tombolMenuLaptop">⋮</button>
        </div>
        <ul class="daftar-navigasi">
            <li><a href="indexpendaftar.php"><span class="ikon-menu">🏠</span><span>Dashboard</span></a></li>
            <li><a href="tambah_pendaftaran.php"><span class="ikon-menu">➕</span><span>Tambah Pendaftar</span></a></li>
            <li class="halaman-aktif"><a href="data_pendaftaran.php"><span class="ikon-menu">📊</span><span>Data Pendaftaran</span></a></li>
            <li class="tombol-keluar"><a href="../logout.php"><span class="ikon-menu">🚪</span><span>Keluar / Logout</span></a></li>
        </ul>
        <div class="kaki-menu-samping">&copy; 2026 PPDB System</div>
    </div>

    <div class="konten-utama">
        <div class="baris-judul-halaman">
            <h2 class="judul-halaman">Data Seluruh Pendaftar</h2>
            <div class="label-pengguna">👤 Admin: <?= htmlspecialchars($_SESSION['username'] ?? 'Admin'); ?></div>
        </div>

        <div class="baris-utilitas-tabel">
            <form action="" method="POST" class="form-cari">
                <input type="text" name="keyword" class="input-cari" placeholder="Cari nama calon siswa..." value="<?= htmlspecialchars($keyword); ?>" autocomplete="off">
                <button type="submit" name="cari" class="btn-cari">Cari</button>
                <?php if ($keyword != ""): ?>
                    <a href="data_pendaftaran.php" class="btn-reset">Reset</a>
                <?php endif; ?>
            </form>

            <div class="grup-ekspor">
                <button class="btn-ekspor" onclick="window.print();">🖨️ Cetak Dokumen</button>
                <button class="btn-ekspor" onclick="alert('Fitur Ekspor Excel terintegrasi segera hadir!');">📥 Salin / Excel</button>
            </div>
        </div>

        <div class="info-hasil-data">
            Menampilkan hasil pencarian: <span><?= $jumlah_baris; ?></span> baris ditemukan.
        </div>

        <div class="wadah-tabel">
            <table>
                <thead>
                    <tr>
                        <th style="width: 80px;">No. Reg</th>
                        <th>Nama Lengkap</th>
                        <th>Jenis Kelamin</th>
                        <th>Asal Sekolah</th>
                        <th>Jurusan Pilihan</th>
                        <th>No. Telepon</th>
                        <th style="text-align: center; width: 160px;">Aksi Manajemen</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($jumlah_baris > 0): ?>
                        <?php foreach ($pendaftar_list as $data): 
                            $jurusan = strtoupper($data['jurusan_pilihan']);
                            $kelas_badge = "badge-default";
                            
                            if (strpos($jurusan, 'RPL') !== false) {
                                $kelas_badge = "badge-rpl";
                            } elseif (strpos($jurusan, 'TBSM') !== false) {
                                $kelas_badge = "badge-tbsm";
                            } elseif (strpos($jurusan, 'TB') !== false || strpos($jurusan, 'BUSANA') !== false) {
                                $kelas_badge = "badge-tb";
                            }
                        ?>
                        <tr>
                            <td style="font-weight: bold; color: #1a73e8;">#<?= htmlspecialchars($data['no_pendaftaran']); ?></td>
                            <td style="font-weight: 600; color: #0f172a;"><?= htmlspecialchars($data['nama_lengkap']); ?></td>
                            <td><?= htmlspecialchars($data['jenis_kelamin']); ?></td>
                            <td>🏫 <?= htmlspecialchars($data['asal_sekolah']); ?></td>
                            <td><span class="badge-jurusan <?= $kelas_badge; ?>"><?= htmlspecialchars($data['jurusan_pilihan']); ?></span></td>
                            <td style="color: #64748b; font-family: monospace; font-size: 13px;"><?= htmlspecialchars($data['no_telepon']); ?></td>
                            <td>
                                <div class="aksi-links">
                                    <a href="editpendaftaran.php?id=<?= urlencode($data['no_pendaftaran']); ?>" class="btn-aksi btn-edit">Edit</a>
                                    <a href="hapus_pendaftaran.php?id=<?= urlencode($data['no_pendaftaran']); ?>" class="btn-aksi btn-hapus" onclick="return confirm('Apakah Anda yakin ingin menghapus data siswa <?= htmlspecialchars($data['nama_lengkap'], ENT_QUOTES); ?>?');">Hapus</a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" style="text-align: center; color: #64748b; padding: 40px;">
                                <div style="font-size: 24px; margin-bottom: 8px;">🔍</div>
                                Data pendaftar yang Anda cari tidak ditemukan atau database kosong.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script>
        const tombolMenuLaptop = document.getElementById('tombolMenuLaptop');
        const menuSampingLaptop = document.getElementById('menuSampingLaptop');
        tombolMenuLaptop.addEventListener('click', () => { menuSampingLaptop.classList.toggle('mode-kecil'); });

        const tombolMenuHp = document.getElementById('tombolMenuHp');
        const menuLipatHp = document.getElementById('menuLipatHp');
        tombolMenuHp.addEventListener('click', () => {
            menuLipatHp.classList.toggle('buka-menu');
            tombolMenuHp.innerHTML = menuLipatHp.classList.contains('buka-menu') ? '✕' : '⋮';
        });
    </script>
</body>
</html>
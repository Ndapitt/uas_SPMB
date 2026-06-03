<?php 
session_start();
if (!isset($_SESSION['status']) || $_SESSION['status'] != "login") {
    header("location: ../login.php");
    exit;
}
include "../koneksi.php";

$keyword = "";
if (isset($_POST['cari'])) {
    $keyword = mysqli_real_escape_string($koneksi, $_POST['keyword']);
    $query = mysqli_query($koneksi, "SELECT * FROM pendaftar WHERE nama_lengkap LIKE '%$keyword%'");
} else {
    $query = mysqli_query($koneksi, "SELECT * FROM pendaftar");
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
            background-color: #f4f6f9; 
            display: flex; 
            height: 100vh; 
            overflow: hidden; 
        }
        .sidebar { 
            width: 260px; 
            background-color: #1e293b; 
            color: #f8fafc; 
            display: flex; 
            flex-direction: column; 
            height: 100%; 
            transition: width 0.3s ease; 
            flex-shrink: 0; 
            z-index: 100; 
        }
        .sidebar-brand-container { 
            display: flex; 
            align-items: center; 
            justify-content: space-between; 
            padding: 20px; 
            background-color: #0f172a; 
            border-bottom: 1px solid #334155; 
        }
        .sidebar-brand { 
            font-size: 18px; 
            font-weight: 700; 
            white-space: nowrap; 
            overflow: hidden; 
        }
        .desktop-toggle-btn { 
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
            transition: background 0.2s; 
        }
        .desktop-toggle-btn:hover { 
            background: #475569; 
        }
        .sidebar-menu { 
            list-style: none; 
            padding: 20px 0; 
            flex: 1; 
        }
        .sidebar-menu li a { 
            display: flex; 
            align-items: center; 
            padding: 14px 24px; 
            color: #94a3b8; 
            text-decoration: none; 
            font-size: 15px; 
            font-weight: 500; 
            white-space: nowrap; 
        }
        .sidebar-menu li a .icon { 
            margin-right: 15px; 
            font-size: 18px; 
            display: inline-block; 
            width: 20px; 
            text-align: center; 
        }
        .sidebar-menu li a:hover, .sidebar-menu li.active a { 
            background-color: #334155; 
            color: #fff; 
            border-left: 4px solid #3b82f6; 
            padding-left: 20px; 
        }
        .sidebar-menu li.logout-item a { 
            color: #f87171; 
        }
        .sidebar-menu li.logout-item a:hover { 
            background-color: #451a1a; 
            color: #ef4444; 
            border-left: 4px solid #ef4444; 
        }
        .sidebar-footer { 
            padding: 15px; 
            background-color: #0f172a; 
            font-size: 12px; 
            text-align: center; 
            color: #64748b; 
            border-top: 1px solid #334155; 
            white-space: nowrap; 
            overflow: hidden; 
        }
        .sidebar.mini { 
            width: 70px; 
        }
        .sidebar.mini .sidebar-brand { 
            display: none; 
        }
        .sidebar.mini .sidebar-brand-container { 
            justify-content: center; 
            padding: 20px 0; 
        }
        .sidebar.mini .sidebar-menu li a span:not(.icon) { 
            display: none; 
        }
        .sidebar.mini .sidebar-menu li a .icon { 
            margin-right: 0; 
            width: 100%; 
        }
        .sidebar.mini .sidebar-footer { 
            font-size: 0; 
        }
        .sidebar.mini .sidebar-footer::before { 
            content: "© '26"; 
            font-size: 11px; 
        }
        .main-content { 
            flex: 1; 
            padding: 40px; 
            overflow-y: auto; 
            background-color: #f8fafc; 
        }
        .header-container { 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            margin-bottom: 25px; 
            padding-bottom: 15px; 
            border-bottom: 2px solid #e2e8f0; 
        }
        .header-title { 
            font-size: 24px; 
            font-weight: 700; 
            color: #0f172a; 
        }
        .user-badge { 
            background-color: #e2e8f0; 
            color: #334155; 
            padding: 6px 14px; 
            border-radius: 20px; 
            font-size: 14px; 
            font-weight: 600; 
        }
        .mobile-navbar { 
            display: none; 
            background-color: #1e293b; 
            color: white; 
            padding: 15px 20px; 
            align-items: center; 
            justify-content: space-between; 
            z-index: 110; 
            width: 100%; 
        }
        .mobile-navbar .brand { 
            font-weight: 700; 
            font-size: 16px; 
        }
        .mobile-toggle-btn { 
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
        }
        .mobile-dropdown-menu { 
            display: none; 
            background-color: #0f172a; 
            list-style: none; 
            width: 100%; 
            z-index: 109; 
        }
        .mobile-dropdown-menu.show { 
            display: block; 
        }
        .mobile-dropdown-menu li a { 
            display: flex; 
            align-items: center; 
            padding: 15px 20px; 
            color: #94a3b8; 
            text-decoration: none; 
            font-size: 15px; 
            border-bottom: 1px solid #1e293b; 
        }
        .mobile-dropdown-menu li.active a { 
            background-color: #1e293b; 
            color: white; 
            border-left: 4px solid #3b82f6; 
        }
        .mobile-dropdown-menu li.logout-item a { 
            color: #f87171; 
        }
        .action-bar { 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            gap: 15px; 
            margin-bottom: 20px; 
            flex-wrap: wrap; 
        }
        .search-form { 
            display: flex; 
            gap: 8px; 
            flex: 1; 
            max-width: 400px; 
        }
        .search-input { 
            flex: 1; 
            padding: 10px 16px; 
            border: 1px solid #cbd5e1; 
            border-radius: 8px; 
            font-size: 14px; 
            outline: none; 
            transition: border-color 0.2s; 
        }
        .search-input:focus { 
            border-color: #3b82f6; 
        }
        .btn-cari { 
            background-color: #3b82f6; 
            color: white; 
            border: none; 
            padding: 10px 20px; 
            border-radius: 8px; 
            font-size: 14px; 
            font-weight: 600; 
            cursor: pointer; 
            transition: background 0.2s; 
        }
        .btn-cari:hover { 
            background-color: #2563eb; 
        }
        .btn-refresh { 
            background-color: #64748b; 
            color: white; 
            text-decoration: none; 
            padding: 10px 15px; 
            border-radius: 8px; 
            font-size: 14px; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
        }
        .btn-refresh:hover { 
            background-color: #475569; 
        }
        .btn-tambah { 
            background-color: #10b981; 
            color: white; 
            text-decoration: none; 
            padding: 10px 20px; 
            border-radius: 8px; 
            font-size: 14px; 
            font-weight: 600; 
            display: inline-flex; 
            align-items: center; 
            gap: 8px; 
            transition: background 0.2s; 
            box-shadow: 0 2px 4px rgba(16, 185, 129, 0.2); 
        }
        .btn-tambah:hover { 
            background-color: #059669; 
        }
        .table-container { 
            background: #ffffff; 
            border-radius: 12px; 
            overflow-x: auto; 
            border: 1px solid #e2e8f0; 
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05); 
        }
        table { 
            width: 100%; 
            border-collapse: collapse; 
            text-align: left; 
            font-size: 14px; 
            min-width: 800px; 
        }
        th, td { 
            padding: 16px; 
            border-bottom: 1px solid #e2e8f0; 
            color: #334155; 
        }
        tr:hover { 
            background-color: #f1f5f9; 
        }
        .btn-action-container { 
            display: flex; 
            gap: 6px; 
        }
        .btn-edit { 
            background-color: #f59e0b; 
            color: white; 
            padding: 6px 12px; 
            text-decoration: none; 
            border-radius: 6px; 
            font-size: 13px; 
            font-weight: 600; 
        }
        .btn-edit:hover { 
            background-color: #d97706; 
        }
        .btn-hapus { 
            background-color: #ef4444; 
            color: white; 
            padding: 6px 12px; 
            text-decoration: none; 
            border-radius: 6px; 
            font-size: 13px; 
            font-weight: 600; 
            }
        .btn-hapus:hover { 
            background-color: #dc2626; 
        }
        @media (max-width: 768px) {
            body { 
                flex-direction: column; 
                overflow: auto; 
            }
            .sidebar { 
                display: none; 
            }
            .mobile-navbar { 
                display: flex; 
                position: sticky; 
                top: 0; 
            }
            .main-content { 
                padding: 20px; 
                height: auto; 
            }
            .header-container { 
                flex-direction: column; 
                align-items: flex-start; 
                gap: 8px; 
            }
            .header-title { 
                font-size: 20px; 
            }
            .action-bar { 
                flex-direction: column; 
                align-items: stretch; 
            }
            .search-form { 
                max-width: 100%; 
            }
            .btn-tambah { 
                justify-content: center; 
            }
        }
    </style>
</head>
<body>
    <div class="mobile-navbar">
        <div class="brand">SMK Riyadhul Ulum</div>
        <button class="mobile-toggle-btn" id="mobileMenuBtn">⋮</button>
    </div>
    <ul class="mobile-dropdown-menu" id="mobileDropdown">
        <li><a href="indexpendaftar.php"><span style="margin-right: 12px;">🏠</span> Menu Utama</a></li>
        <li class="active"><a href="data_pendaftaran.php"><span style="margin-right: 12px;">📊</span> Data Pendaftaran</a></li>
        <li class="logout-item"><a href="../logout.php"><span style="margin-right: 12px;">🚪</span> Keluar / Logout</a></li>
    </ul>
    <div class="sidebar" id="desktopSidebar">
        <div class="sidebar-brand-container">
            <div class="sidebar-brand">SMK Riyadhul Ulum</div>
            <button class="desktop-toggle-btn" id="desktopMenuBtn">⋮</button>
        </div>
        <ul class="sidebar-menu">
            <li><a href="indexpendaftar.php"><span class="icon">🏠</span><span>Menu Utama</span></a></li>
            <li class="active"><a href="data_pendaftaran.php"><span class="icon">📊</span><span>Data Pendaftaran</span></a></li>
            <li class="logout-item"><a href="../logout.php"><span class="icon">🚪</span><span>Keluar / Logout</span></a></li>
        </ul>
        <div class="sidebar-footer">&copy; 2026 PPDB System</div>
    </div>
    <div class="main-content">
        <div class="header-container">
            <h2 class="header-title">Data Pendaftaran Siswa Baru</h2>
            <div class="user-badge">👤 Admin: <?= htmlspecialchars($_SESSION['username']); ?></div>
        </div>
        <div class="action-bar">
            <form action="" method="POST" class="search-form">
                <input type="text" name="keyword" class="search-input" placeholder="Cari berdasarkan nama..." value="<?= htmlspecialchars($keyword); ?>" autocomplete="off">
                <button type="submit" name="cari" class="btn-cari">Cari</button>
                <?php if ($keyword !== ""): ?>
                    <a href="data_pendaftaran.php" class="btn-refresh" title="Reset Pencarian">🔄</a>
                <?php endif; ?>
            </form>
            <a href="tambah_pendaftaran.php" class="btn-tambah"><span>➕</span> Tambah Pendaftar Baru</a>
        </div>
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>No Pendaftaran</th>
                        <th>Nama Lengkap</th>
                        <th>Jenis Kelamin</th>
                        <th>Asal Sekolah</th>
                        <th>Jurusan Pilihan</th>
                        <th>No Telepon</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    if (mysqli_num_rows($query) > 0) {
                        while($data = mysqli_fetch_array($query)){
                        ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><strong><?= htmlspecialchars($data['no_pendaftaran']); ?></strong></td>
                            <td><?= htmlspecialchars($data['nama_lengkap']); ?></td>
                            <td><?= htmlspecialchars($data['jenis_kelamin']); ?></td>
                            <td><?= htmlspecialchars($data['asal_sekolah']); ?></td> 
                            <td><?= htmlspecialchars($data['jurusan_pilihan']); ?></td>
                            <td><?= htmlspecialchars($data['no_telepon']); ?></td>
                            <td>
                                <div class="btn-action-container">
                                    <a href="editpendaftaran.php?id=<?= $data['id']; ?>" class="btn-edit">Edit</a>
                                    <a href="hapus_pendaftaran.php?id=<?= $data['id']; ?>" onclick="return confirm('Apakah Anda yakin ingin menghapus data siswa ini?')" class="btn-hapus">Hapus</a>
                                </div>
                            </td>
                        </tr>
                        <?php 
                        }
                    } else {
                        echo "<tr><td colspan='8' style='text-align:center; padding:25px; color:#64748b;'>❌ Data tidak ditemukan.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
    <script>
        const desktopMenuBtn = document.getElementById('desktopMenuBtn');
        const desktopSidebar = document.getElementById('desktopSidebar');
        desktopMenuBtn.addEventListener('click', () => { desktopSidebar.classList.toggle('mini'); });
        const mobileMenuBtn = document.getElementById('mobileMenuBtn');
        const mobileDropdown = document.getElementById('mobileDropdown');
        mobileMenuBtn.addEventListener('click', () => {
            mobileDropdown.classList.toggle('show');
            mobileMenuBtn.innerHTML = mobileDropdown.classList.contains('show') ? '✕' : '⋮';
        });
    </script>
</body>
</html>
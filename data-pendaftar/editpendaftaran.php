<?php 
session_start();
if (!isset($_SESSION['status']) || $_SESSION['status'] != "login") {
    header("location: ../login.php");
    exit;
}
include "../koneksi.php";

if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "<script>alert('ID tidak ditemukan!'); window.location='data_pendaftaran.php';</script>";
    exit;
}
$id = mysqli_real_escape_string($koneksi, $_GET['id']);

$query = mysqli_query($koneksi, "SELECT * FROM pendaftar WHERE no_pendaftaran = '$id'");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    echo "<script>alert('Data tidak ditemukan di database!'); window.location='data_pendaftaran.php';</script>";
    exit;
}

if (isset($_POST['update'])) {
    $nama_lengkap     = mysqli_real_escape_string($koneksi, $_POST['nama_lengkap']);
    $jenis_kelamin    = mysqli_real_escape_string($koneksi, $_POST['jenis_kelamin']);
    $asal_sekolah     = mysqli_real_escape_string($koneksi, $_POST['asal_sekolah']);
    $jurusan_pilihan  = mysqli_real_escape_string($koneksi, $_POST['jurusan_pilihan']);
    $no_telepon       = mysqli_real_escape_string($koneksi, $_POST['no_telepon']);

    $update = mysqli_query($koneksi, "UPDATE pendaftar SET 
        nama_lengkap    = '$nama_lengkap', 
        jenis_kelamin   = '$jenis_kelamin', 
        asal_sekolah    = '$asal_sekolah', 
        jurusan_pilihan = '$jurusan_pilihan', 
        no_telepon      = '$no_telepon' 
        WHERE no_pendaftaran = '$id'");

    if ($update) {
        echo "<script>
                alert('Data berhasil diperbarui!');
                window.location.href = 'data_pendaftaran.php';
              </script>";
        exit(); 
    } else {
        echo "<script>alert('Gagal memperbarui data!');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pendaftaran | Panel Panitia</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        * { 
            box-sizing: border-box; 
            margin: 0; 
            padding: 0; 
            font-family: 'Plus Jakarta Sans', 'Segoe UI', Roboto, sans-serif; 
        }
        body { 
            background-color: #f8fafc; 
            display: flex; 
            height: 100vh; 
            overflow: hidden; 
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
            color: #2563eb; 
        }
        .teks-sekolah span { color: #22c55e; }
        .tombol-menu-laptop { background: #1e293b; color: white; border: none; width: 32px; height: 32px; border-radius: 6px; cursor: pointer; display: flex; align-items: center; justify-content: center; font-size: 16px; }
        .daftar-navigasi { list-style: none; padding: 20px 0; flex: 1; }
        .daftar-navigasi li a { display: flex; align-items: center; padding: 14px 24px; color: #94a3b8; text-decoration: none; font-size: 15px; font-weight: 500; transition: all 0.2s; white-space: nowrap; }
        .daftar-navigasi li a .ikon-menu { margin-right: 15px; font-size: 16px; width: 20px; text-align: center; }
        .daftar-navigasi li a:hover, .daftar-navigasi li.halaman-aktif a { background-color: #1e293b; color: #ffffff; padding-left: 28px; border-left: 4px solid #2563eb; }
        .daftar-navigasi li.tombol-keluar a { color: #f87171; }
        .daftar-navigasi li.tombol-keluar a:hover { background-color: #451a1a; color: #ef4444; border-left: 4px solid #ef4444; }
        .kaki-menu-samping { padding: 15px; background-color: #090d16; font-size: 12px; text-align: center; color: #64748b; border-top: 1px solid #1e293b; }
        
        .menu-samping.mode-kecil { width: 70px; }
        .menu-samping.mode-kecil .teks-sekolah { display: none; }
        .menu-samping.mode-kecil .wadah-nama-sekolah { justify-content: center; padding: 20px 0; }
        .menu-samping.mode-kecil .daftar-navigasi li a span:not(.ikon-menu) { display: none; }
        .menu-samping.mode-kecil .daftar-navigasi li a .ikon-menu { margin-right: 0; width: 100%; }
        .menu-samping.mode-kecil .kaki-menu-samping { font-size: 0; }
        .menu-samping.mode-kecil .kaki-menu-samping::before { content: "© '26"; font-size: 11px; }

        /* MOBILE BAR */
        .bar-atas-hp { display: none; background-color: #0f172a; color: white; padding: 15px 20px; align-items: center; justify-content: space-between; z-index: 110; width: 100%; }
        .bar-atas-hp .nama-brand-hp { font-weight: 700; font-size: 16px; color: #2563eb; }
        .bar-atas-hp .nama-brand-hp span { color: #22c55e; }
        .tombol-menu-hp { background: #1e293b; color: white; border: none; width: 35px; height: 35px; border-radius: 6px; font-size: 18px; cursor: pointer; }
        .menu-lipat-hp { display: none; background-color: #090d16; list-style: none; width: 100%; z-index: 109; }
        .menu-lipat-hp li a { display: flex; align-items: center; padding: 15px 20px; color: #94a3b8; text-decoration: none; font-size: 15px; border-bottom: 1px solid #1e293b; }
        .menu-lipat-hp li.halaman-aktif-hp a { background-color: #1e293b; color: white; border-left: 4px solid #2563eb; }
        .menu-lipat-hp li.tombol-keluar-hp a { color: #f87171; }
        .menu-lipat-hp.buka-menu { display: block; }

        /* KONTEN UTAMA & FORM EDIT */
        .konten-utama { flex: 1; padding: 40px; overflow-y: auto; }
        .baris-judul-halaman { display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; padding-bottom: 15px; border-bottom: 2px solid #e2e8f0; }
        .judul-halaman { font-size: 24px; font-weight: 700; color: #0f172a; }
        .label-pengguna { background-color: #fff; color: #2563eb; padding: 8px 16px; border-radius: 20px; font-size: 14px; font-weight: 600; border: 1px solid rgba(37, 99, 235, 0.15); box-shadow: 0 1px 2px rgba(0,0,0,0.02); }
        
        /* KOTAK CONTAINER FORM (Efek Glassmorphism Lembut & Slide In) */
        .wadah-form {
            background: white;
            border-radius: 16px;
            border-top: 5px solid #eab308; /* Warna Kuning / Orange Menandakan Edit Akses */
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05), 0 8px 10px -6px rgba(0, 0, 0, 0.05);
            padding: 35px;
            max-width: 650px;
            margin: 0 auto;
            animation: slideIn 0.4s ease-out;
        }

        @keyframes slideIn {
            from { opacity: 0; transform: translateY(15px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .grup-input {
            margin-bottom: 22px;
        }
        .grup-input label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #475569;
            margin-bottom: 8px;
        }
        .grup-input label i {
            margin-right: 6px;
            color: #64748b;
            width: 16px;
        }

        /* Desain Kolom Input Interaktif */
        .input-kontrol {
            width: 100%;
            padding: 11px 16px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 14px;
            color: #1e293b;
            background-color: #fff;
            transition: all 0.2s ease;
        }
        
        /* Efek fokus bercahaya modern */
        .input-kontrol:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.15);
            background-color: #fff;
        }

        /* Validasi visual bawaan jika form valid terisi */
        .input-kontrol:focus:required:valid {
            border-color: #16a34a;
            box-shadow: 0 0 0 4px rgba(22, 163, 74, 0.15);
        }

        /* TOMBOL AKSI FORM */
        .wadah-tombol {
            display: flex;
            gap: 14px;
            margin-top: 30px;
        }
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 12px 24px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.2s ease;
            border: none;
            flex: 1;
        }
        .btn-simpan {
            background-color: #2563eb;
            color: white;
            box-shadow: 0 4px 6px -1px rgba(37, 99, 235, 0.2);
        }
        .btn-simpan:hover { 
            background-color: #1d4ed8; 
            transform: translateY(-1px);
            box-shadow: 0 6px 12px -1px rgba(37, 99, 235, 0.3);
        }
        .btn-kembali {
            background-color: #f1f5f9;
            color: #475569;
            border: 1px solid #e2e8f0;
        }
        .btn-kembali:hover { 
            background-color: #e2e8f0; 
            color: #1e293b;
            transform: translateY(-1px);
        }

        /* RESPONSIVE HANDPHONE */
        @media (max-width: 768px) {
            body { flex-direction: column; overflow: auto; }
            .menu-samping { display: none; }
            .bar-atas-hp { display: flex; position: sticky; top: 0; }
            .konten-utama { padding: 20px; }
            .baris-judul-halaman { flex-direction: column; align-items: flex-start; gap: 10px; padding-bottom: 20px; }
            .wadah-form { padding: 24px; width: 100%; }
            .wadah-tombol { flex-direction: column-reverse; }
        }
    </style>
</head>
<body>

    <div class="bar-atas-hp">
        <div class="nama-brand-hp">SMK <span>Riyadhul Ulum</span></div>
        <button class="tombol-menu-hp" id="tombolMenuHp"><i class="fa-solid fa-bars"></i></button>
    </div>
    <ul class="menu-lipat-hp" id="menuLipatHp">
        <li><a href="indexpendaftar.php"><i class="fa-solid fa-house" style="margin-right: 12px;"></i> Dashboard</a></li>
        <li class="halaman-aktif-hp"><a href="data_pendaftaran.php"><i class="fa-solid fa-chart-simple" style="margin-right: 12px;"></i> Data Pendaftaran</a></li>
        <li class="tombol-keluar-hp"><a href="../logout.php"><i class="fa-solid fa-door-open" style="margin-right: 12px;"></i> Keluar / Logout</a></li>
    </ul>

    <div class="menu-samping" id="menuSampingLaptop">
        <div class="wadah-nama-sekolah">
            <div class="teks-sekolah">SMK <span>Riyadhul Ulum</span></div>
            <button class="tombol-menu-laptop" id="tombolMenuLaptop"><i class="fa-solid fa-bars"></i></button>
        </div>
        <ul class="daftar-navigasi">
            <li><a href="indexpendaftar.php"><span class="ikon-menu"><i class="fa-solid fa-house"></i></span><span>Dashboard</span></a></li>
            <li class="halaman-aktif"><a href="data_pendaftaran.php"><span class="ikon-menu"><i class="fa-solid fa-chart-simple"></i></span><span>Data Pendaftaran</span></a></li>
            <li class="tombol-keluar"><a href="../logout.php"><span class="ikon-menu"><i class="fa-solid fa-door-open"></i></span><span>Keluar / Logout</span></a></li>
        </ul>
        <div class="kaki-menu-samping">&copy; 2026 PPDB System</div>
    </div>

    <div class="konten-utama">
        <div class="baris-judul-halaman">
            <h2 class="judul-halaman">Edit Data Pendaftar</h2>
            <div class="label-pengguna"><i class="fa-solid fa-user-shield" style="margin-right: 6px;"></i> Admin: <?= htmlspecialchars($_SESSION['username'] ?? 'admin'); ?></div>
        </div>

        <div class="wadah-form">
            <form action="" method="POST">
                
                <div class="grup-input">
                    <label><i class="fa-solid fa-id-card"></i> No Pendaftaran (Tidak dapat diubah)</label>
                    <input type="text" class="input-kontrol" value="<?= htmlspecialchars($data['no_pendaftaran']); ?>" disabled style="background-color: #f1f5f9; color: #64748b; font-weight: 600; border-style: dashed;">
                </div>

                <div class="grup-input">
                    <label for="nama_lengkap"><i class="fa-solid fa-user"></i> Nama Lengkap</label>
                    <input type="text" name="nama_lengkap" id="nama_lengkap" class="input-kontrol" value="<?= htmlspecialchars($data['nama_lengkap']); ?>" placeholder="Masukkan nama lengkap" required>
                </div>

                <div class="grup-input">
                    <label for="jenis_kelamin"><i class="fa-solid fa-venus-mars"></i> Jenis Kelamin</label>
                    <select name="jenis_kelamin" id="jenis_kelamin" class="input-kontrol" required>
                        <option value="Perempuan" <?= $data['jenis_kelamin'] == 'Perempuan' ? 'selected' : ''; ?>>Perempuan</option>
                        <option value="Laki-laki" <?= $data['jenis_kelamin'] == 'Laki-laki' ? 'selected' : ''; ?>>Laki-laki</option>
                    </select>
                </div>

                <div class="grup-input">
                    <label for="asal_sekolah"><i class="fa-solid fa-school"></i> Asal Sekolah</label>
                    <input type="text" name="asal_sekolah" id="asal_sekolah" class="input-kontrol" value="<?= htmlspecialchars($data['asal_sekolah']); ?>" placeholder="Contoh: SMP Negeri 1" required>
                </div>

                <div class="grup-input">
                    <label for="jurusan_pilihan"><i class="fa-solid fa-graduation-cap"></i> Jurusan Pilihan</label>
                    <select name="jurusan_pilihan" id="jurusan_pilihan" class="input-kontrol" required>
                        <option value="RPL" <?= $data['jurusan_pilihan'] == 'RPL' ? 'selected' : ''; ?>>RPL (Rekayasa Perangkat Lunak)</option>
                        <option value="TKJ" <?= $data['jurusan_pilihan'] == 'TKJ' ? 'selected' : ''; ?>>TKJ (Teknik Komputer Jaringan)</option>
                        <option value="AKL" <?= $data['jurusan_pilihan'] == 'AKL' ? 'selected' : ''; ?>>AKL (Akuntansi Keuangan Lembaga)</option>
                    </select>
                </div>

                <div class="grup-input">
                    <label for="no_telepon"><i class="fa-solid fa-phone"></i> No Telepon / WhatsApp</label>
                    <input type="tel" name="no_telepon" id="no_telepon" class="input-kontrol" value="<?= htmlspecialchars($data['no_telepon']); ?>" placeholder="Contoh: 08123456789" required>
                </div>

                <div class="wadah-tombol">
                    <a href="data_pendaftaran.php" class="btn btn-kembali"><i class="fa-solid fa-arrow-left"></i> Batal</a>
                    <button type="submit" name="update" class="btn btn-simpan"><i class="fa-solid fa-floppy-disk"></i> Simpan Perubahan</button>
                </div>

            </form>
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
            tombolMenuHp.innerHTML = menuLipatHp.classList.contains('buka-menu') ? '<i class="fa-solid fa-xmark"></i>' : '<i class="fa-solid fa-bars"></i>';
        });
    </script>
</body>
</html>
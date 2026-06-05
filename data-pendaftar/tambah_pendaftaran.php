<?php 
session_start();

// Proteksi keamanan login admin
if (!isset($_SESSION['status']) || $_SESSION['status'] != "login") {
    header("location: ../login.php");
    exit;
}

include "../koneksi.php";

/**
 * GENERATOR NOMOR PENDAFTARAN OTOMATIS SINKRON
 * Mengambil nilai angka pendaftaran tertinggi di database pendaftar
 */
$query_kode = mysqli_query($koneksi, "SELECT MAX(no_pendaftaran) as max_kode FROM pendaftar");
$data_kode  = mysqli_fetch_assoc($query_kode);
$kode_terakhir = $data_kode['max_kode']; 

if ($kode_terakhir === null || $kode_terakhir === '') {
    // Jika database kosong, mulai dari nomor urut 1
    $no_urut = 1;
} else {
    // Mengambil semua karakter angka digital saja dari data terakhir di database 
    // agar fleksibel jika format berupa string text campuran ataupun angka murni
    $AngkaSaja = preg_replace('/[^0-9]/', '', $kode_terakhir);
    $no_urut = (int)$AngkaSaja + 1;
}

// Menyesuaikan format otomatis kembali menjadi angka murni atau ID unik sesuai struktur tabel asal
// Catatan: Jika ingin menggunakan prefix teks kembali, gunakan: "PPDB-" . sprintf("%03d", $no_urut)
$no_pendaftaran_baru = "PPDB-" . str_pad($no_urut, 3, "0", STR_PAD_LEFT);


// PROSES PENYIMPANAN DATA SECARA AMAN (PREPARED STATEMENTS)
if (isset($_POST['admin_daftar'])) {
   $no_pendaftar = $_POST['no_pendaftaran'];
    $nama         = trim($_POST['nama_lengkap']);
    $jk           = isset($_POST['jenis_kelamin']) ? $_POST['jenis_kelamin'] : '';
    $sekolah      = trim($_POST['asal_sekolah']);
    $jurusan      = isset($_POST['jurusan_pilihan']) ? $_POST['jurusan_pilihan'] : '';
    $telp         = trim($_POST['no_telepon']);

    // Validasi data input tidak boleh kosong sebelum diproses
    if (!empty($nama) && !empty($jk) && !empty($sekolah) && !empty($jurusan) && !empty($telp)) {
        
        // Memakai prepared statement untuk memblokir celah SQL Injection & Error penulisan string
        $stmt = $koneksi->prepare("INSERT INTO pendaftar (no_pendaftaran, nama_lengkap, jenis_kelamin, asal_sekolah, jurusan_pilihan, no_telepon) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssss", $no_pendaftar, $nama, $jk, $sekolah, $jurusan, $telp);
        
        if ($stmt->execute()) {
            $stmt->close();
            echo "<script>alert('Data Siswa Berhasil Ditambahkan!'); window.location='data_pendaftaran.php';</script>";
            exit;
        } else {
            echo "<script>alert('Gagal menyimpan data ke database. Silakan periksa kembali!');</script>";
        }
    } else {
        echo "<script>alert('Mohon lengkapi seluruh field formulir pendaftaran!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Pendaftaran | Panel Panitia</title>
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
            display: flex; 
            height: 100vh; 
            overflow: hidden; 
            background-color: #f8fafc; 
        }
        
        /* SIDEBAR / MENU SAMPING */
        .menu-samping { 
            width: 240px; 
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
            padding: 15px 20px; 
            background-color: #090d16; 
            border-bottom: 1px solid #1e293b; 
        }
        .teks-sekolah { 
            font-size: 16px; 
            font-weight: 700; 
            overflow: hidden; 
            white-space: nowrap; 
            color: #2563eb; 
        }
        .teks-sekolah span { color: #22c55e; }
        .tombol-menu-laptop { background: #1e293b; color: white; border: none; width: 28px; height: 28px; border-radius: 6px; cursor: pointer; display: flex; align-items: center; justify-content: center; font-size: 14px; }
        .daftar-navigasi { list-style: none; padding: 15px 0; flex: 1; }
        .daftar-navigasi li a { display: flex; align-items: center; padding: 12px 20px; color: #94a3b8; text-decoration: none; font-size: 14px; font-weight: 500; transition: all 0.2s; white-space: nowrap; }
        .daftar-navigasi li a .ikon-menu { margin-right: 12px; font-size: 14px; width: 20px; text-align: center; }
        .daftar-navigasi li a:hover, .daftar-navigasi li.halaman-aktif a { background-color: #1e293b; color: #ffffff; padding-left: 24px; border-left: 4px solid #2563eb; }
        .daftar-navigasi li.tombol-keluar a { color: #f87171; }
        .daftar-navigasi li.tombol-keluar a:hover { background-color: #451a1a; color: #ef4444; border-left: 4px solid #ef4444; }
        .kaki-menu-samping { padding: 12px; background-color: #090d16; font-size: 11px; text-align: center; color: #64748b; border-top: 1px solid #1e293b; }
        
        .menu-samping.mode-kecil { width: 60px; }
        .menu-samping.mode-kecil .teks-sekolah { display: none; }
        .menu-samping.mode-kecil .wadah-nama-sekolah { justify-content: center; padding: 15px 0; }
        .menu-samping.mode-kecil .daftar-navigasi li a span:not(.ikon-menu) { display: none; }
        .menu-samping.mode-kecil .daftar-navigasi li a .ikon-menu { margin-right: 0; width: 100%; }
        .menu-samping.mode-kecil .kaki-menu-samping { font-size: 0; }
        .menu-samping.mode-kecil .kaki-menu-samping::before { content: "© '26"; font-size: 10px; }

        /* MOBILE HEADER BAR */
        .bar-atas-hp { display: none; background-color: #0f172a; color: white; padding: 12px 15px; align-items: center; justify-content: space-between; z-index: 110; width: 100%; }
        .bar-atas-hp .nama-brand-hp { font-weight: 700; font-size: 15px; color: #2563eb; }
        .bar-atas-hp .nama-brand-hp span { color: #22c55e; }
        .tombol-menu-hp { background: #1e293b; color: white; border: none; width: 32px; height: 32px; border-radius: 6px; font-size: 16px; cursor: pointer; }
        .menu-lipat-hp { display: none; background-color: #090d16; list-style: none; width: 100%; z-index: 109; }
        .menu-lipat-hp li a { display: flex; align-items: center; padding: 12px 15px; color: #94a3b8; text-decoration: none; font-size: 14px; border-bottom: 1px solid #1e293b; }
        .menu-lipat-hp li.halaman-aktif-hp a { background-color: #1e293b; color: white; border-left: 4px solid #2563eb; }
        .menu-lipat-hp li.tombol-keluar-hp a { color: #f87171; }
        .menu-lipat-hp.buka-menu { display: block; }

        /* KONTEN UTAMA & LAYOUT DUA KOLOM COMPACT */
        .konten-utama { flex: 1; padding: 25px 40px; overflow-y: auto; }
        .baris-judul-halaman { display: flex; justify-content: space-between; align-items: center; margin-bottom: 18px; padding-bottom: 10px; border-bottom: 2px solid #e2e8f0; }
        .judul-halaman { font-size: 20px; font-weight: 700; color: #0f172a; }
        .label-pengguna { background-color: #fff; color: #2563eb; padding: 6px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; border: 1px solid rgba(37, 99, 235, 0.15); }
        
        .area-split-konten {
            display: flex;
            gap: 24px;
            align-items: flex-start;
            max-width: 1050px;
            margin: 0 auto;
        }

        /* CONTAINER FORM */
        .wadah-form {
            background: white;
            border-radius: 12px;
            border-top: 4px solid #22c55e;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            padding: 24px 30px;
            flex: 1;
        }
        .grup-input {
            margin-bottom: 14px;
        }
        .grup-input label {
            display: block;
            font-size: 12px;
            font-weight: 600;
            color: #475569;
            margin-bottom: 5px;
        }
        .grup-input label i {
            margin-right: 5px;
            color: #64748b;
            width: 14px;
        }
        .input-kontrol {
            width: 100%;
            padding: 8px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font-size: 13.5px;
            color: #1e293b;
            transition: all 0.2s ease;
        }
        .input-kontrol:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
        }
        
        /* OPTION RADIO BUTTON */
        .opsi-radio {
            display: flex;
            gap: 20px;
            padding: 4px 2px;
        }
        .opsi-radio label {
            display: flex;
            align-items: center;
            gap: 6px;
            font-weight: 500;
            font-size: 13.5px;
            cursor: pointer;
            color: #1e293b;
        }
        .opsi-radio input[type="radio"] {
            width: 15px;
            height: 15px;
            cursor: pointer;
        }
        
        /* BUTTONS */
        .wadah-tombol {
            display: flex;
            gap: 10px;
            margin-top: 22px;
        }
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 9px 18px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.2s ease;
            border: none;
            flex: 1;
        }
        .btn-simpan { background-color: #22c55e; color: white; box-shadow: 0 2px 4px rgba(34, 197, 94, 0.15); }
        .btn-simpan:hover { background-color: #16a34a; transform: translateY(-1px); }
        .btn-batal { background-color: #f1f5f9; color: #475569; border: 1px solid #e2e8f0; }
        .btn-batal:hover { background-color: #e2e8f0; color: #1e293b; }

        /* LIVE PREVIEW CARD */
        .wadah-preview-kartu {
            width: 310px;
            background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
            border-radius: 14px;
            padding: 22px;
            color: white;
            box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.2);
            position: sticky;
            top: 20px;
        }
        .header-kartu {
            border-bottom: 1px dashed rgba(255,255,255,0.15);
            padding-bottom: 12px;
            margin-bottom: 12px;
        }
        .header-kartu h4 { font-size: 11px; text-transform: uppercase; letter-spacing: 1.2px; color: #3b82f6; font-weight: 600; }
        .header-kartu .id-badge { font-family: monospace; font-size: 17px; font-weight: 700; margin-top: 2px; color: #f1f5f9; }
        .nama-preview { font-size: 18px; font-weight: 700; margin-bottom: 12px; color: #ffffff; min-height: 24px; word-break: break-word; }
        .detail-item { margin-bottom: 8px; font-size: 12px; color: #94a3b8; }
        .detail-item strong { color: #f1f5f9; display: block; font-size: 13px; font-weight: 500; margin-top: 1px; }
        .tag-jurusan-preview {
            display: inline-block;
            margin-top: 12px;
            padding: 4px 10px;
            background-color: rgba(255, 255, 255, 0.05);
            border-radius: 6px;
            font-size: 11px;
            font-weight: 700;
            color: #94a3b8;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        /* MEDIA RESPONSIVE */
        @media (max-width: 900px) {
            .area-split-konten { flex-direction: column-reverse; gap: 20px; }
            .wadah-preview-kartu { width: 100%; position: static; }
        }
        @media (max-width: 768px) {
            body { flex-direction: column; overflow: auto; }
            .menu-samping { display: none; }
            .bar-atas-hp { display: flex; position: sticky; top: 0; }
            .konten-utama { padding: 15px; }
            .baris-judul-halaman { flex-direction: column; align-items: flex-start; gap: 6px; }
            .wadah-form { padding: 20px; width: 100%; }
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
        <li><a href="indexpendaftar.php"><i class="fa-solid fa-house" style="margin-right: 12px;"></i> Menu Utama</a></li>
        <li class="halaman-aktif-hp"><a href="tambah_pendaftaran.php"><i class="fa-solid fa-user-plus" style="margin-right: 12px;"></i> Tambah Pendaftar</a></li>
        <li><a href="data_pendaftaran.php"><i class="fa-solid fa-chart-simple" style="margin-right: 12px;"></i> Data Pendaftaran</a></li>
        <li class="tombol-keluar-hp"><a href="../logout.php"><i class="fa-solid fa-door-open" style="margin-right: 12px;"></i> Keluar / Logout</a></li>
    </ul>

    <div class="menu-samping" id="menuSampingLaptop">
        <div class="wadah-nama-sekolah">
            <div class="teks-sekolah">SMK <span>Riyadhul Ulum</span></div>
            <button class="tombol-menu-laptop" id="tombolMenuLaptop"><i class="fa-solid fa-bars"></i></button>
        </div>
        <ul class="daftar-navigasi">
            <li><a href="indexpendaftar.php"><span class="ikon-menu"><i class="fa-solid fa-house"></i></span><span>Dashboard</span></a></li>
            <li class="halaman-aktif"><a href="tambah_pendaftaran.php"><span class="ikon-menu"><i class="fa-solid fa-user-plus"></i></span><span>Tambah Pendaftar</span></a></li>
            <li><a href="data_pendaftaran.php"><span class="ikon-menu"><i class="fa-solid fa-chart-simple"></i></span><span>Data Pendaftaran</span></a></li>
            <li class="tombol-keluar"><a href="../logout.php"><span class="ikon-menu"><i class="fa-solid fa-door-open"></i></span><span>Keluar / Logout</span></a></li>
        </ul>
        <div class="kaki-menu-samping">&copy; 2026 PPDB System</div>
    </div>

    <div class="konten-utama">
        <div class="baris-judul-halaman">
            <h2 class="judul-halaman">Tambah Pendaftar Baru</h2>
            <div class="label-pengguna"><i class="fa-solid fa-user-shield" style="margin-right: 5px;"></i> Admin: <?= htmlspecialchars($_SESSION['username'] ?? 'Admin'); ?></div>
        </div>

        <div class="area-split-konten">
            
            <div class="wadah-form">
                <form action="" method="POST" id="formPendaftaran">
                    
                    <div class="grup-input">
                        <label><i class="fa-solid fa-id-card"></i> No Pendaftaran (Otomatis Sesuai Urutan)</label>
                        <input type="text" class="input-kontrol" value="#<?= $no_pendaftaran_baru; ?>" disabled style="background-color: #f1f5f9; color: #1a73e8; font-weight: 700; border-style: dashed;">
                        <input type="hidden" name="no_pendaftaran" value="<?= $no_pendaftaran_baru; ?>">
                    </div>

                    <div class="grup-input">
                        <label for="nama_lengkap"><i class="fa-solid fa-user"></i> Nama Lengkap</label>
                        <input type="text" id="nama_lengkap" name="nama_lengkap" class="input-kontrol" placeholder="Masukkan nama lengkap siswa baru" required autocomplete="off">
                    </div>

                    <div class="grup-input">
                        <label><i class="fa-solid fa-venus-mars"></i> Jenis Kelamin</label>
                        <div class="opsi-radio">
                            <label><input type="radio" name="jenis_kelamin" value="Laki-laki" required class="jk-radio"> Laki-laki</label>
                            <label><input type="radio" name="jenis_kelamin" value="Perempuan" required class="jk-radio"> Perempuan</label>
                        </div>
                    </div>

                    <div class="grup-input">
                        <label for="asal_sekolah"><i class="fa-solid fa-school"></i> Asal Sekolah</label>
                        <input type="text" id="asal_sekolah" name="asal_sekolah" class="input-kontrol" placeholder="SMP / MTs Asal" required autocomplete="off">
                    </div>

                    <div class="grup-input">
                        <label for="jurusan_pilihan"><i class="fa-solid fa-graduation-cap"></i> Jurusan Pilihan</label>
                        <select id="jurusan_pilihan" name="jurusan_pilihan" class="input-kontrol" required>
                            <option value="" disabled selected>-- Pilih Jurusan Keahlian --</option>
                            <option value="RPL">RPL (Rekayasa Perangkat Lunak)</option>
                            <option value="TBSM">TBSM (Teknik Bisnis Sepeda Motor)</option>
                            <option value="TB">TB (Tata Busana)</option>
                        </select>
                    </div>

                    <div class="grup-input">
                        <label for="no_telepon"><i class="fa-solid fa-phone"></i> No Telepon / WhatsApp</label>
                        <input type="text" id="no_telepon" name="no_telepon" class="input-kontrol" placeholder="Contoh: 08XXXXXXXXXX" required autocomplete="off">
                    </div>

                    <div class="wadah-tombol">
                        <a href="data_pendaftaran.php" class="btn btn-batal"><i class="fa-solid fa-arrow-left"></i> Batal</a>
                        <button type="submit" name="admin_daftar" class="btn btn-simpan"><i class="fa-solid fa-floppy-disk"></i> Simpan Pendaftar</button>
                    </div>

                </form>
            </div>

            <div class="wadah-preview-kartu">
                <div class="header-kartu">
                    <h4>KARTU PPDB DIGITAL</h4>
                    <div class="id-badge" id="viewID">#<?= $no_pendaftaran_baru; ?></div>
                </div>
                <div class="nama-preview" id="viewNama">Calon Siswa Baru</div>
                
                <div class="detail-item">
                    Jenis Kelamin
                    <strong id="viewJK">-</strong>
                </div>
                <div class="detail-item">
                    Asal Sekolah
                    <strong id="viewSekolah">-</strong>
                </div>
                <div class="detail-item">
                    Kontak Aktif
                    <strong id="viewTelp">-</strong>
                </div>

                <div class="tag-jurusan-preview" id="viewJurusan">Belum Pilih Jurusan</div>
            </div>

        </div>
    </div>

    <script>
        // Manajemen Menu Sidebar
        const tombolMenuLaptop = document.getElementById('tombolMenuLaptop');
        const menuSampingLaptop = document.getElementById('menuSampingLaptop');
        tombolMenuLaptop.addEventListener('click', () => { menuSampingLaptop.classList.toggle('mode-kecil'); });

        const tombolMenuHp = document.getElementById('tombolMenuHp');
        const menuLipatHp = document.getElementById('menuLipatHp');
        tombolMenuHp.addEventListener('click', () => {
            menuLipatHp.classList.toggle('buka-menu');
            tombolMenuHp.innerHTML = menuLipatHp.classList.contains('buka-menu') ? '<i class="fa-solid fa-xmark"></i>' : '<i class="fa-solid fa-bars"></i>';
        });

        // Mekanisme Live Preview & Validasi Input
        const inputNama = document.getElementById('nama_lengkap');
        const inputSekolah = document.getElementById('asal_sekolah');
        const inputTelp = document.getElementById('no_telepon');
        const selectJurusan = document.getElementById('jurusan_pilihan');
        const radioJK = document.querySelectorAll('.jk-radio');

        const viewNama = document.getElementById('viewNama');
        const viewJK = document.getElementById('viewJK');
        const viewSekolah = document.getElementById('viewSekolah');
        const viewTelp = document.getElementById('viewTelp');
        const viewJurusan = document.getElementById('viewJurusan');

        // Validasi & Sync Nama (Hanya Huruf & Spasi)
        inputNama.addEventListener('input', function() {
            this.value = this.value.replace(/[^a-zA-Z\s]/g, '');
            viewNama.innerText = this.value.trim() !== "" ? this.value : "Calon Siswa Baru";
        });

        // Sync Asal Sekolah
        inputSekolah.addEventListener('input', function() {
            viewSekolah.innerText = this.value.trim() !== "" ? this.value : "-";
        });

        // Validasi & Sync No Telepon (Hanya Angka)
        inputTelp.addEventListener('input', function() {
            this.value = this.value.replace(/[^0-9]/g, '');
            viewTelp.innerText = this.value.trim() !== "" ? this.value : "-";
        });

        // Sync Pilihan Jurusan
        selectJurusan.addEventListener('change', function() {
            viewJurusan.innerText = this.options[this.selectedIndex].text;
            if(this.value === 'RPL') {
                viewJurusan.style.color = '#3b82f6';
                viewJurusan.style.borderColor = '#3b82f6';
                viewJurusan.style.backgroundColor = 'rgba(59, 130, 246, 0.1)';
            } else if(this.value === 'TBSM') {
                viewJurusan.style.color = '#ef4444';
                viewJurusan.style.borderColor = '#ef4444';
                viewJurusan.style.backgroundColor = 'rgba(239, 68, 68, 0.1)';
            } else if(this.value === 'TB') {
                viewJurusan.style.color = '#eab308';
                viewJurusan.style.borderColor = '#eab308';
                viewJurusan.style.backgroundColor = 'rgba(234, 179, 8, 0.1)';
            }
        });

        // Sync Radio Button Jenis Kelamin
        radioJK.forEach(radio => {
            radio.addEventListener('change', function() {
                if(this.checked) viewJK.innerText = this.value;
            });
        });
    </script>
</body>
</html>
<?php 
// 1. KONEKSI DATABASE
include "koneksi.php"; 

$pesan_sukses = false;

// 2. GENERATE NOMOR PENDAFTARAN OTOMATIS (PPDB-001 dst)
$query_reg = mysqli_query($koneksi, "SELECT MAX(no_pendaftaran) as max_id FROM pendaftar");
$data_reg = mysqli_fetch_assoc($query_reg);

// Jika belum ada data, mulai dari PPDB-001
if ($data_reg['max_id'] == null) {
    $next_id = "PPDB-001";
} else {
    $max_id = $data_reg['max_id']; // contoh: PPDB-005
    $angka_terakhir = (int) substr($max_id, 5); // ambil angka setelah PPDB-
    $angka_baru = $angka_terakhir + 1;
    $next_id = "PPDB-" . sprintf("%03d", $angka_baru);
}

// 3. PROSES KETIKA TOMBOL KIRIM DIKLIK
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['kirim_pendaftaran'])) {
    
    // Ambil data dari formulir dan amankan dari SQL Injection
    $no_pendaftaran  = mysqli_real_escape_string($koneksi, $_POST['no_pendaftaran']);
    $nama_lengkap    = mysqli_real_escape_string($koneksi, $_POST['nama_lengkap']);
    $jenis_kelamin   = mysqli_real_escape_string($koneksi, $_POST['jenis_kelamin']);
    $jurusan_pilihan = mysqli_real_escape_string($koneksi, $_POST['jurusan_pilihan']);
    $asal_sekolah    = mysqli_real_escape_string($koneksi, $_POST['asal_sekolah']);
    $no_telepon      = mysqli_real_escape_string($koneksi, $_POST['telepon']);

    // INSERT DATA
    $query_tambah = "INSERT INTO pendaftar (no_pendaftaran, nama_lengkap, jenis_kelamin, asal_sekolah, jurusan_pilihan, no_telepon) 
                     VALUES ('$no_pendaftaran', '$nama_lengkap', '$jenis_kelamin', '$asal_sekolah', '$jurusan_pilihan', '$no_telepon')";
    
    if (mysqli_query($koneksi, $query_tambah)) {
        $pesan_sukses = true;
        
        // Update nomor registrasi untuk pendaftar selanjutnya setelah sukses
        $angka_baru++;
        $next_id = "PPDB-" . sprintf("%03d", $angka_baru);
    } else {
        echo "<script>alert('Gagal menyimpan data: " . mysqli_error($koneksi) . "');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SPMB Online | SMK Riyadhul Ulum</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        /* --- RESET & LAYOUT DASAR --- */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        body {
            background-color: #f8fafc;
            color: #1e293b;
        }

        /* --- NAVBAR --- */
        .navbar {
            background-color: #ffffff;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 6%;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.04);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .navbar .brand {
            color: #2563eb;
            font-size: 19px;
            font-weight: 800;
            text-decoration: none;
            letter-spacing: -0.5px;
        }

        .navbar .btn-login {
            background-color: #f1f5f9;
            color: #475569;
            padding: 8px 16px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 700;
            border: 1px solid #e2e8f0;
            transition: all 0.2s ease;
        }

        .navbar .btn-login:hover {
            background-color: #e2e8f0;
        }

        /* --- HALAMAN 1: LANDING PAGE --- */
        #landing-page {
            display: block; 
            animation: fadeIn 0.4s ease;
        }

        .hero {
            background: linear-gradient(135deg, #1e40af 0%, #15803d 50%, #166534 100%);
            padding: 60px 20px 100px 20px;
            text-align: center;
            color: #ffffff;
        }

        .hero h1 {
            font-size: 32px;
            font-weight: 800;
            margin-bottom: 10px;
            letter-spacing: -0.5px;
        }

        .hero p {
            font-size: 15px;
            color: rgba(255, 255, 255, 0.85);
            margin-bottom: 25px;
            max-width: 540px;
            margin-left: auto;
            margin-right: auto;
        }

        .btn-daftar {
            display: inline-block;
            background-color: #f59e0b;
            color: #0f172a;
            padding: 12px 32px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 700;
            font-size: 14px;
            box-shadow: 0 4px 10px rgba(245, 158, 11, 0.2);
            cursor: pointer;
            border: none;
            transition: all 0.2s ease;
        }

        .btn-daftar:hover {
            background-color: #d97706;
            transform: translateY(-1px);
        }

        .main-content {
            max-width: 1000px;
            margin: -50px auto 50px auto;
            padding: 0 20px;
        }

        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 40px;
        }

        .info-card {
            background-color: #ffffff;
            border-radius: 12px;
            padding: 24px;
            text-align: center;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            border: 1px solid rgba(226, 232, 240, 0.7);
        }

        .info-card h3 {
            color: #2563eb;
            font-size: 17px;
            margin-bottom: 8px;
        }

        .info-card p {
            color: #64748b;
            font-size: 14px;
            line-height: 1.5;
        }

        .section-title {
            text-align: center;
            font-size: 20px;
            font-weight: 800;
            color: #0f172a;
            margin-bottom: 20px;
            margin-top: 40px;
        }

        .jurusan-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .jurusan-card {
            background-color: #ffffff;
            border-radius: 12px;
            padding: 25px 20px;
            text-align: center;
            border: 1px solid #e2e8f0;
            transition: all 0.2s ease;
        }

        .jurusan-card:hover {
            transform: translateY(-3px);
            border-color: #2563eb;
        }

        .jurusan-card i {
            font-size: 24px;
            color: #2563eb;
            margin-bottom: 15px;
            background: #eff6ff;
            width: 55px;
            height: 55px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
        }

        .jurusan-card.tbsm i { color: #16a34a; background: #f0fdf4; }
        .jurusan-card.busana i { color: #ea580c; background: #fff7ed; }

        .jurusan-card h4 {
            font-size: 16px;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 8px;
        }

        .jurusan-card p {
            font-size: 13px;
            color: #64748b;
            line-height: 1.5;
        }

        /* --- HALAMAN 2: FORMULIR PENDAFTARAN --- */
        #form-page {
            display: none; 
            padding: 40px 20px;
            animation: fadeIn 0.4s ease;
        }

        .btn-kembali {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: none;
            border: none;
            color: #64748b;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            margin-bottom: 20px;
            transition: color 0.2s;
        }

        .btn-kembali:hover {
            color: #2563eb;
        }

        .form-container {
            background-color: #ffffff;
            border-radius: 16px;
            padding: 35px;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05);
            border: 1px solid #e2e8f0;
            max-width: 700px;
            margin: 0 auto;
        }

        .form-container h2 {
            font-size: 22px;
            font-weight: 800;
            color: #0f172a;
            margin-bottom: 25px;
            text-align: center;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .full-width {
            grid-column: span 2;
        }

        .form-group label {
            font-size: 13px;
            font-weight: 600;
            color: #475569;
        }

        .form-group input, .form-group select {
            width: 100%;
            padding: 10px 14px;
            font-size: 14px;
            border-radius: 8px;
            border: 1px solid #cbd5e1;
            background-color: #fff;
            color: #0f172a;
            outline: none;
            transition: all 0.2s ease;
        }

        .form-group input:focus, .form-group select:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
        }

        .form-group input[readonly] {
            background-color: #f1f5f9;
            color: #64748b;
            font-weight: 600;
            border-style: dashed;
        }

        .btn-submit {
            grid-column: span 2;
            background-color: #2563eb;
            color: #ffffff;
            padding: 14px;
            border: none;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            transition: background-color 0.2s;
            margin-top: 10px;
        }

        .btn-submit:hover {
            background-color: #1d4ed8;
        }

        /* --- NOTIFIKASI SUKSES --- */
        .alert-sukses {
            background-color: #dcfce7;
            border: 1px solid #22c55e;
            color: #14532d;
            padding: 20px;
            border-radius: 12px;
            text-align: center;
            margin-bottom: 25px;
            animation: fadeIn 0.4s ease;
        }
        .alert-sukses h3 { margin-bottom: 5px; font-weight: 800; }

        /* --- ANIMASI PERALIHAN HALAMAN --- */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(8px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* --- RESPONSIVE MOBILE --- */
        @media (max-width: 900px) {
            .jurusan-grid { grid-template-columns: 1fr; gap: 15px; }
        }

        @media (max-width: 600px) {
            .hero h1 { font-size: 26px; }
            .info-grid { grid-template-columns: 1fr; gap: 15px; }
            .main-content { margin-top: -40px; }
            .form-grid { grid-template-columns: 1fr; }
            .full-width, .btn-submit { grid-column: span 1; }
        }
    </style>
</head>
<body>

    <nav class="navbar">
        <a href="index.php" class="brand" onclick="bukaBeranda()">SMK Riyadhul Ulum</a>
        <a href="login.php" class="btn-login">Login Panitia</a>
    </nav>

    <div id="landing-page">
        <section class="hero">
            <h1>Selamat Datang di SPMB Online</h1>
            <p>Pendaftaran Siswa Baru SMK Riyadhul Ulum Berlangsung Cepat dan Mudah.</p>
            <button class="btn-daftar" onclick="bukaFormulir()">Daftar Sekarang</button>
        </section>

        <div class="main-content">
            <div class="info-grid">
                <div class="info-card">
                    <h3>Pilihan Jurusan</h3>
                    <p>Tersedia Jurusan Unggulan: RPL, TBSM, dan Tata Busana.</p>
                </div>
                <div class="info-card">
                    <h3>Proses Cepat</h3>
                    <p>Isi formulir online dan dapatkan nomor pendaftaran langsung.</p>
                </div>
            </div>

            <h2 class="section-title">Program Keahlian</h2>
            <div class="jurusan-grid">
                <div class="jurusan-card">
                    <i class="fa-solid fa-code"></i>
                    <h4>RPL</h4>
                    <p>Mempelajari coding, pembuatan website, aplikasi mobile, dan rekayasa perangkat lunak.</p>
                </div>
                <div class="jurusan-card tbsm">
                    <i class="fa-solid fa-motorcycle"></i>
                    <h4>TBSM</h4>
                    <p>Menguasai teknologi mesin injeksi, sistem kelistrikan motor, dan teknik otomotif roda dua.</p>
                </div>
                <div class="jurusan-card busana">
                    <i class="fa-solid fa-scissors"></i>
                    <h4>Tata Busana</h4>
                    <p>Seni merancang fashion pakaian, teknik potong pola digital, dan industri kreatif tata busana.</p>
                </div>
            </div>
        </div>
    </div>

    <div id="form-page">
        <div class="form-container">
            
            <?php if ($pesan_sukses): ?>
                <div class="alert-sukses">
                    <h3>🎉 Pendaftaran Berhasil!</h3>
                    <p>Siswa baru telah terdaftar dan otomatis terhitung di dashboard admin.</p>
                </div>
            <?php endif; ?>

            <button class="btn-kembali" onclick="bukaBeranda()">
                <i class="fa-solid fa-arrow-left"></i> Kembali ke Beranda
            </button>

            <h2>Formulir Pendaftaran Siswa Baru</h2>
            
            <form action="" method="POST" class="form-grid">
                <div class="form-group">
                    <label for="no_pendaftaran">No. Pendaftaran</label>
                    <input type="text" id="no_pendaftaran" name="no_pendaftaran" value="<?php echo $next_id; ?>" readonly>
                </div>

                <div class="form-group">
                    <label for="telepon">No. Telepon / WhatsApp</label>
                    <input type="tel" id="telepon" name="telepon" placeholder="xxxx" required>
                </div>

                <div class="form-group full-width">
                    <label for="nama_lengkap">Nama Lengkap</label>
                    <input type="text" id="nama_lengkap" name="nama_lengkap" placeholder="Masukkan nama lengkap" required>
                </div>

                <div class="form-group">
                    <label for="jenis_kelamin">Jenis Kelamin</label>
                    <select id="jenis_kelamin" name="jenis_kelamin" required>
                        <option value="" disabled selected>-- Pilih --</option>
                        <option value="Laki-laki">Laki-laki</option>
                        <option value="Perempuan">Perempuan</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="jurusan_pilihan">Jurusan Pilihan</label>
                    <select id="jurusan_pilihan" name="jurusan_pilihan" required>
                        <option value="" disabled selected>-- Pilih Jurusan --</option>
                        <option value="RPL">RPL (Rekayasa Perangkat Lunak)</option>
                        <option value="TBSM">TBSM (Teknik & Bisnis Sepeda Motor)</option>
                        <option value="Tata Busana">Tata Busana</option>
                    </select>
                </div>

                <div class="form-group full-width">
                    <label for="asal_sekolah">Asal Sekolah (SMP/MTs)</label>
                    <input type="text" id="asal_sekolah" name="asal_sekolah" placeholder="SMP/MTS" required>
                </div>

                <button type="submit" name="kirim_pendaftaran" class="btn-submit">Kirim Pendaftaran</button>
            </form>
        </div>
    </div>

    <script>
        // JAGA AGAR FORM TETAP TERBUKA JIKA PENGGUNA BARU SAJA BERHASIL SUBMIT DATA
        <?php if ($pesan_sukses): ?>
            document.getElementById('landing-page').style.display = 'none';
            document.getElementById('form-page').style.display = 'block';
        <?php endif; ?>

        function bukaFormulir() {
            document.getElementById('landing-page').style.display = 'none';
            document.getElementById('form-page').style.display = 'block';
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        function bukaBeranda() {
            document.getElementById('form-page').style.display = 'none';
            document.getElementById('landing-page').style.display = 'block';
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }
    </script>

</body>
</html>
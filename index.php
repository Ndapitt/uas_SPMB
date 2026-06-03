<?php
// 1. PANGGIL KONEKSI DATABASE
include 'koneksi.php'; 

// 2. AMBIL NOMOR PENDAFTARAN OTOMATIS (VERSI PERBAIKAN BERURUTAN)
// Mengambil nomor pendaftaran paling terakhir / terbesar
$query_kode = mysqli_query($koneksi, "SELECT MAX(no_pendaftaran) as max_kode FROM pendaftar");
$data_kode = mysqli_fetch_assoc($query_kode);
$kode_terakhir = $data_kode['max_kode']; 

// Mengambil 3 angka terakhir dari kode (contoh: dari 'PPDB-001' diambil '001')
// Jika database masih kosong, variabel $no_urut akan otomatis bernilai 0
$no_urut = (int) substr($kode_terakhir, 5, 3); 

// Angka urutan terakhir ditambah 1 untuk pendaftar baru
$no_urut++; 

// Susun kembali formatnya menjadi PPDB-001, PPDB-002, PPDB-003, dst.
$no_pendaftaran = "PPDB-" . sprintf("%03s", $no_urut);

// 3. PROSES SIMPAN DATA SAAT TOMBOL DIKLIK
if (isset($_POST['daftar'])) {
    $no_pendaftar = $_POST['no_pendaftaran'];
    $nama = $_POST['nama_lengkap'];
    $jk = $_POST['jenis_kelamin'];
    $sekolah = $_POST['asal_sekolah'];
    $jurusan = $_POST['jurusan_pilihan'];
    $telp = $_POST['no_telepon'];

    $simpan = mysqli_query($koneksi, "INSERT INTO pendaftar (no_pendaftaran, nama_lengkap, jenis_kelamin, asal_sekolah, jurusan_pilihan, no_telepon) VALUES ('$no_pendaftar', '$nama', '$jk', '$sekolah', '$jurusan', '$telp')");
    if ($simpan) {
        echo "<script>alert('Pendaftaran Berhasil! Nomor Anda: $no_pendaftar'); window.location='index.php';</script>";
    }
}

// 4. ATUR HALAMAN AKTIF (?page=)
$page = isset($_GET['page']) ? $_GET['page'] : 'home';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PPDB SMK Riyadhul Ulum</title>
    
    <style>
        /* Pengaturan Dasar Halaman */
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: sans-serif;
        }
        body {
            background-color: #f0f2f5;
            color: #333;
        }

        /* BAGIAN MENU ATAS */
        .menu-atas {
            background-color: white;
            padding: 15px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .menu-atas .nama-sekolah {
            font-weight: bold;
            color: #1a73e8;
            font-size: 20px;
            text-decoration: none;
        }
        .menu-atas .tombol-login {
            background-color: #e4e6eb;
            color: #333;
            padding: 8px 16px;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
        }

        /* BAGIAN HALAMAN UTAMA (LANDING PAGE) */
        .banner-utama {
            background: linear-gradient(135deg, #1a73e8 0%, #34a853 100%);
            color: white;
            padding: 80px 5%;
            text-align: center;
        }
        .banner-utama h1 {
            font-size: 32px;
            margin-bottom: 15px;
        }
        .banner-utama p {
            font-size: 16px;
            margin-bottom: 30px;
            opacity: 0.9;
        }
        .tombol-daftar {
            background-color: #fbbc05;
            color: #333;
            padding: 12px 30px;
            text-decoration: none;
            font-weight: bold;
            border-radius: 25px;
            font-size: 16px;
        }

        /* BAGIAN INFORMASI / FITUR */
        .info-sekolah {
            padding: 40px 5%;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }
        .kotak-info {
            background: white;
            padding: 20px;
            border-radius: 8px;
            text-align: center;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        }
        .kotak-info h3 {
            color: #1a73e8;
            margin-bottom: 10px;
        }

        /* BAGIAN FORMULIR PENDAFTARAN */
        .area-formulir {
            padding: 40px 5%;
        }
        .bungkus-formulir {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            max-width: 500px;
            margin: 0 auto;
        }
        .bungkus-formulir h2 {
            margin-bottom: 20px;
            text-align: center;
            color: #1a73e8;
        }
        .baris-input {
            margin-bottom: 15px;
        }
        .baris-input label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            font-size: 14px;
        }
        .baris-input input, 
        .baris-input select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 14px;
        }
        .baris-input input[readonly] {
            background-color: #eee;
        }
        .tombol-kirim {
            background-color: #24b24b;
            color: white;
            border: none;
            padding: 12px;
            width: 100%;
            font-size: 16px;
            font-weight: bold;
            border-radius: 5px;
            cursor: pointer;
        }
        .tombol-kembali {
            display: block;
            text-align: center;
            margin-top: 15px;
            color: #666;
            text-decoration: none;
        }
    </style>
</head>
<body>

    <nav class="menu-atas">
        <a href="index.php" class="nama-sekolah">SMK Riyadhul Ulum</a>
        <a href="login.php" class="tombol-login">Login Panitia</a>
    </nav>

    <?php if ($page == 'home'): ?>
        
        <section class="banner-utama">
            <h1>Selamat Datang di SPMB Online</h1>
            <p>Pendaftaran Siswa Baru SMK Riyadhul Ulum Berlangsung Cepat dan Mudah.</p>
            <a href="index.php?page=daftar" class="tombol-daftar">Daftar Sekarang</a>
        </section>

        <section class="info-sekolah">
            <div class="kotak-info">
                <h3>Pilihan Jurusan</h3>
                <p>Tersedia Jurusan Unggulan: RPL, TBSM, dan Tata Busana.</p>
            </div>
            <div class="kotak-info">
                <h3>Proses Cepat</h3>
                <p>Isi formulir online dan dapatkan nomor pendaftaran langsung.</p>
            </div>
        </section>

    <?php elseif ($page == 'daftar'): ?>
        
        <div class="area-formulir">
            <div class="bungkus-formulir">
                <h2>Formulir Pendaftaran</h2>
                
                <form action="" method="POST">
                    <div class="baris-input">
                        <label>No Pendaftaran</label>
                        <input type="text" name="no_pendaftaran" value="<?= $no_pendaftaran; ?>" readonly>
                    </div>

                    <div class="baris-input">
                        <label>Nama Lengkap</label>
                        <input type="text" name="nama_lengkap" required>
                    </div>

                    <div class="baris-input">
                        <label>Jenis Kelamin</label>
                        <select name="jenis_kelamin" required>
                            <option value="">-- Pilih --</option>
                            <option value="Laki-laki">Laki-laki</option>
                            <option value="Perempuan">Perempuan</option>
                        </select>
                    </div>

                    <div class="baris-input">
                        <label>Asal Sekolah</label>
                        <input type="text" name="asal_sekolah" required>
                    </div>

                    <div class="baris-input">
                        <label>Jurusan Pilihan</label>
                        <select name="jurusan_pilihan" required>
                            <option value="">-- Pilih Jurusan --</option>
                            <option value="TB">Tata Busana (TB)</option>
                            <option value="TBSM">Teknik dan Bisnis Sepeda Motor (TBSM)</option>
                            <option value="RPL">Rekayasa Perangkat Lunak (RPL)</option>
                        </select>
                    </div>

                    <div class="baris-input">
                        <label>No. Telepon</label>
                        <input type="text" name="no_telepon" required>
                    </div>

                    <button type="submit" name="daftar" class="tombol-kirim">Kirim Data</button>
                    
                    <a href="index.php" class="tombol-kembali">← Kembali</a>
                </form>
            </div>
        </div>

    <?php endif; ?>

</body>
</html>
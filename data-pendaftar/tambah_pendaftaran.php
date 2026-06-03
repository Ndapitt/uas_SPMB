<?php 
session_start();

// Proteksi halaman: Jika belum login, kembalikan ke login.php
if (!isset($_SESSION['status']) || $_SESSION['status'] != "login") {
    header("location:login.php");
    exit;
}

// Menghubungkan ke file koneksi database eksternal
include "../koneksi.php";

// GENERASI OTOMATIS NOMOR PENDAFTARAN BARU (VERSI PERBAIKAN BERURUTAN)
// Mengambil nomor pendaftaran paling terakhir / terbesar dari database
$query_kode = mysqli_query($koneksi, "SELECT MAX(no_pendaftaran) as max_kode FROM pendaftar");
$data_kode  = mysqli_fetch_assoc($query_kode);
$kode_terakhir = $data_kode['max_kode']; 

// Mengambil 3 angka terakhir dari kode (contoh: dari 'PPDB-001' diambil '001')
// Jika database masih kosong, variabel $no_urut akan otomatis bernilai 0
$no_urut = (int) substr($kode_terakhir, 5, 3); 

// Angka urutan terakhir ditambah 1 untuk pendaftar baru
$no_urut++; 

// Susun kembali formatnya menjadi PPDB-001, PPDB-002, PPDB-003, dst.
$no_pendaftaran_baru = "PPDB-" . sprintf("%03s", $no_urut);

// Proses Simpan Data saat tombol Simpan ditekan
if (isset($_POST['admin_daftar'])) {
    // Menggunakan mysqli_real_escape_string agar lebih aman dari error karakter khusus
    $no_pendaftar = mysqli_real_escape_string($koneksi, $_POST['no_pendaftaran']);
    $nama         = mysqli_real_escape_string($koneksi, $_POST['nama_lengkap']);
    $jk           = mysqli_real_escape_string($koneksi, $_POST['jenis_kelamin']);
    $sekolah      = mysqli_real_escape_string($koneksi, $_POST['asal_sekolah']);
    $jurusan      = mysqli_real_escape_string($koneksi, $_POST['jurusan_pilihan']);
    $telp         = mysqli_real_escape_string($koneksi, $_POST['no_telepon']);

    // Query untuk menyimpan data baru ke database
    $simpan = mysqli_query($koneksi, "INSERT INTO pendaftar (no_pendaftaran, nama_lengkap, jenis_kelamin, asal_sekolah, jurusan_pilihan, no_telepon) VALUES ('$no_pendaftar', '$nama', '$jk', '$sekolah', '$jurusan', '$telp')");
    
    if ($simpan) {
        echo "<script>alert('Data Siswa Berhasil Ditambahkan!'); window.location='indexpendaftar.php';</script>";
        exit;
    } else {
        echo "<script>alert('Gagal menyimpan data.');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Pendaftaran</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f9;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .box-edit {
            background: #fff;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 450px;
        }
        h3 {
            margin-top: 0;
            color: #333;
            text-align: center;
            margin-bottom: 20px;
        }
        .form-group {
            margin-bottom: 15px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            font-size: 14px;
            color: #555;
        }
        input[type="text"], select {
            width: 100%;
            padding: 8px 12px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }
        .radio-group {
            display: flex;
            gap: 15px;
            padding: 5px 0;
        }
        .btn-group {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 20px;
        }
        .btn-simpan {
            background: #10b981; /* Hijau emerald agar khas tombol tambah baru */
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
        }
        .btn-batal {
            background: #64748b;
            color: white;
            text-decoration: none;
            padding: 8px 16px;
            border-radius: 4px;
            font-size: 14px;
        }
    </style>
</head>
<body>

<div class="box-edit">
    <h3>Tambah Data Pendaftar</h3>
    
    <form action="" method="POST">
        <div class="form-group">
            <label>No Pendaftaran:</label>
            <input type="text" value="<?= $no_pendaftaran_baru; ?>" disabled style="background: #e2e8f0;">
            <input type="hidden" name="no_pendaftaran" value="<?= $no_pendaftaran_baru; ?>">
        </div>

        <div class="form-group">
            <label for="nama_lengkap">Nama Lengkap</label>
            <input type="text" id="nama_lengkap" name="nama_lengkap" placeholder="Nama lengkap siswa" required>
        </div>

        <div class="form-group">
            <label>Jenis Kelamin</label>
            <div class="radio-group">
                <label><input type="radio" name="jenis_kelamin" value="Laki-laki" required> Laki-laki</label>
                <label><input type="radio" name="jenis_kelamin" value="Perempuan" required> Perempuan</label>
            </div>
        </div>

        <div class="form-group">
            <label for="asal_sekolah">Asal Sekolah</label>
            <input type="text" id="asal_sekolah" name="asal_sekolah" placeholder="SMP / MTs Asal" required>
        </div>

        <div class="form-group">
            <label for="jurusan_pilihan">Jurusan Pilihan</label>
            <select id="jurusan_pilihan" name="jurusan_pilihan" required>
                <option value="">-- Pilih Jurusan --</option>
                <option value="RPL">RPL</option>
                <option value="TKJ">TKJ</option>
                <option value="MM">MM</option>
            </select>
        </div>

        <div class="form-group">
            <label for="no_telepon">No Telepon</label>
            <input type="text" id="no_telepon" name="no_telepon" placeholder="08..." required>
        </div>

        <div class="btn-group">
            <a href="indexpendaftar.php" class="btn-batal">Batal</a>
            <button type="submit" name="admin_daftar" class="btn-simpan">Simpan</button>
        </div>
    </form>
</div>

</body>
</html>
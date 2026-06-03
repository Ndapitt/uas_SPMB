<?php 
session_start();

// Proteksi halaman
if (!isset($_SESSION['status']) || $_SESSION['status'] != "login") {
    header("location:login.php");
    exit;
}

// Koneksi ke database
include "../koneksi.php";

// 1. Ambil ID dari URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "<script>alert('ID tidak ditemukan!'); window.location='data_pendaftaran.php';</script>";
    exit;
}

$id = $_GET['id'];

// 2. Ambil data lama berdasarkan ID
$query = mysqli_query($koneksi, "SELECT * FROM pendaftar WHERE id = '$id'");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    echo "<script>alert('Data tidak ditemukan!'); window.location='data_pendaftaran.php';</script>";
    exit;
}

// 3. Proses Simpan Perubahan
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
        WHERE id = '$id'");

    if ($update) {
        echo "<script>alert('Data berhasil diperbarui!'); window.location='data_pendaftaran.php';</script>";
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
    <title>Edit Pendaftaran</title>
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
            background: #2563eb;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 4px;
            cursor: pointer;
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
    <h3>Edit Data Pendaftar</h3>
    
    <form action="" method="POST">
        <div class="form-group">
            <label>No Pendaftaran:</label>
            <input type="text" value="<?= htmlspecialchars($data['no_pendaftaran']); ?>" disabled style="background: #e2e8f0;">
        </div>

        <div class="form-group">
            <label for="nama_lengkap">Nama Lengkap</label>
            <input type="text" id="nama_lengkap" name="nama_lengkap" value="<?= htmlspecialchars($data['nama_lengkap']); ?>" required>
        </div>

        <div class="form-group">
            <label>Jenis Kelamin</label>
            <div class="radio-group">
                <label><input type="radio" name="jenis_kelamin" value="Laki-laki" <?= ($data['jenis_kelamin'] == 'Laki-laki') ? 'checked' : ''; ?>> Laki-laki</label>
                <label><input type="radio" name="jenis_kelamin" value="Perempuan" <?= ($data['jenis_kelamin'] == 'Perempuan') ? 'checked' : ''; ?>> Perempuan</label>
            </div>
        </div>

        <div class="form-group">
            <label for="asal_sekolah">Asal Sekolah</label>
            <input type="text" id="asal_sekolah" name="asal_sekolah" value="<?= htmlspecialchars($data['asal_sekolah']); ?>" required>
        </div>

        <div class="form-group">
            <label for="jurusan_pilihan">Jurusan Pilihan</label>
            <select id="jurusan_pilihan" name="jurusan_pilihan" required>
                <option value="RPL" <?= ($data['jurusan_pilihan'] == 'RPL') ? 'selected' : ''; ?>>RPL</option>
                <option value="TBSM" <?= ($data['jurusan_pilihan'] == 'TBSM') ? 'selected' : ''; ?>>TBSM</option>
                <option value="TB" <?= ($data['jurusan_pilihan'] == 'TB') ? 'selected' : ''; ?>>TATA BUSANA</option>
            </select>
        </div>

        <div class="form-group">
            <label for="no_telepon">No Telepon</label>
            <input type="text" id="no_telepon" name="no_telepon" value="<?= htmlspecialchars($data['no_telepon']); ?>" required>
        </div>

        <div class="btn-group">
            <a href="data_pendaftaran.php" class="btn-batal">Batal</a>
            <button type="submit" name="update" class="btn-simpan">Simpan</button>
        </div>
    </form>
</div>

</body>
</html>
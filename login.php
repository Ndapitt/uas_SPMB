<?php 
session_start();
$pesan_error = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $admin_user = "admin";
    $admin_pass = "admin123";

    if($username == $admin_user && $password == $admin_pass){
        $_SESSION['status'] = "login";
        $_SESSION['username'] = $username;
        
        // PENTING: Sesuaikan nama folder admin Anda di sini (misal: data-pendaftar)
        header("location: data-pendaftar/indexpendaftar.php");
        exit; 
    } else {
        $pesan_error = "Username atau Password salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Panitia | SMK Riyadhul Ulum</title>
    <link href="https://fonts.googleapis.com/css2?family=Segoe+UI:wght@400;600;700&display=swap" rel="stylesheet">
    
    <style>
        /* Pengaturan Dasar - Meniru index.php */
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        body { 
            /* Menggunakan background gradasi soft yang sama dengan area formulir */
            background: linear-gradient(180deg, #eef2f7 0%, #f4f6f9 100%); 
            display: flex; 
            justify-content: center; 
            align-items: center; 
            height: 100vh; 
            margin: 0; 
            padding: 20px;
        }

        /* KOTAK LOGIN YANG SERASI */
        .login-container { 
            background: #fff; 
            padding: 40px; 
            border-radius: 12px; 
            /* Shadow lembut dan border atas biru tebal seperti form pendaftaran */
            box-shadow: 0 10px 25px rgba(26, 115, 232, 0.08); 
            max-width: 400px; 
            width: 100%; 
            border-top: 6px solid #1a73e8;
            position: relative;
        }

        /* WADAH LOGO SEPERTI FORMULIR */
        .wadah-logo {
            text-align: center;
            margin-bottom: 15px;
        }
        .logo-teks {
            width: 70px;
            height: 70px;
            background: linear-gradient(135deg, #1a73e8 0%, #34a853 100%);
            color: white;
            font-size: 22px;
            font-weight: bold;
            line-height: 70px;
            border-radius: 50%;
            display: inline-block;
            box-shadow: 0 4px 10px rgba(26, 115, 232, 0.2);
            letter-spacing: 0.5px;
        }
        /* Aktifkan jika memakai file gambar (misal: logo.png) */
        .logo-gambar {
            max-width: 80px;
            height: auto;
            display: block;
            margin: 0 auto;
        }

        h2 { 
            text-align: center; 
            margin-bottom: 5px; 
            color: #1a73e8; 
            font-size: 24px;
            font-weight: 700;
        }
        .sub-judul {
            text-align: center;
            font-size: 14px;
            color: #666;
            margin-bottom: 25px;
        }

        /* ELEMEN INPUT & LABEL */
        .baris-input {
            margin-bottom: 20px;
        }
        label { 
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            font-size: 14px;
            color: #444;
        }
        input[type="text"], 
        input[type="password"] { 
            width: 100%; 
            padding: 12px 14px; 
            border: 1px solid #cbd5e1; 
            border-radius: 6px; 
            font-size: 14px; 
            color: #333;
            background-color: #fff;
            box-sizing: border-box; 
            transition: all 0.2s ease-in-out;
        }
        /* Efek fokus border menyala biru */
        input[type="text"]:focus, 
        input[type="password"]:focus { 
            outline: none;
            border-color: #1a73e8;
            box-shadow: 0 0 0 3px rgba(26, 115, 232, 0.15);
        }

        /* TOMBOL LOGIN GRADASI JURUSAN/BANNER */
        button { 
            background: linear-gradient(135deg, #1a73e8 0%, #34a853 100%);
            color: white; 
            border: none; 
            padding: 14px; 
            width: 100%; 
            font-size: 16px; 
            font-weight: bold; 
            border-radius: 6px; 
            cursor: pointer; 
            box-shadow: 0 4px 12px rgba(26, 115, 232, 0.2);
            transition: all 0.2s ease;
            margin-top: 10px;
        }
        button:hover { 
            opacity: 0.95;
            transform: translateY(-1px);
            box-shadow: 0 6px 15px rgba(52, 168, 83, 0.25);
        }

        /* NOTIFIKASI ERROR GAYA BARU */
        .error { 
            color: #c53030; 
            font-size: 14px; 
            text-align: center; 
            margin-bottom: 20px; 
            padding: 10px; 
            background-color: #fff5f5; 
            border-radius: 6px; 
            border: 1px solid #feb2b2; 
            font-weight: 600;
        }

        /* TOMBOL KEMBALI KE BERANDA */
        .tombol-kembali {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #64748b;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            transition: color 0.2s;
        }
        .tombol-kembali:hover {
            color: #1a73e8;
        }
    </style>
</head>
<body>

<div class="login-container">
    
    <div class="wadah-logo">
        <div class="logo-teks">SMK</div>
        
        </div>

    <h2>Login Panitia</h2>
    <p class="sub-judul">Khusus admin SPMB SMK Riyadhul Ulum</p>
    
    <?php if(!empty($pesan_error)){ echo "<div class='error'>⚠️ $pesan_error</div>"; } ?>
    
    <form action="" method="POST">
        <div class="baris-input">
            <label>Username</label>
            <input type="text" name="username" placeholder="Masukkan username" required>
        </div>
        
        <div class="baris-input">
            <label>Password</label>
            <input type="password" name="password" placeholder="Masukkan password" required>
        </div>
        
        <button type="submit">Masuk ke Sistem Keamanan</button>
        
        <a href="index.php" class="tombol-kembali">← Kembali ke Beranda SPMB</a>
    </form>
</div>

</body>
</html>
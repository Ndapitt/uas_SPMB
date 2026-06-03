<?php 
session_start();
$pesan_error = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Username dan password untuk masuk
    $admin_user = "admin";
    $admin_pass = "admin123";

    if($username == $admin_user && $password == $admin_pass){
        $_SESSION['status'] = "login";
        $_SESSION['username'] = $username;
        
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
    <title>Login Admin</title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            background-color: #f4f4f4; 
            display: flex; 
            justify-content: center; 
            align-items: center; 
            height: 100vh; 
            margin: 0; 
        }
        .login-container { 
            background: #fff; 
            padding: 25px; 
            border-radius: 8px; 
            box-shadow: 0px 0px 10px rgba(0,0,0,0.1); 
            width: 300px; 
        }
        h2 { 
            text-align: center; 
            margin-bottom: 20px; 
            color: #333; 
        }
        label {
            font-size: 14px;
            color: #555;
            font-weight: bold;
        }
        input[type="text"], input[type="password"] { 
            width: 100%; 
            padding: 10px; 
            margin: 8px 0 20px 0; 
            border: 1px solid #ccc; 
            border-radius: 4px; 
            box-sizing: border-box; 
        }
        button { 
            width: 100%; 
            padding: 10px; 
            background-color: #007bff; 
            border: none; 
            color: white; 
            border-radius: 4px; 
            cursor: pointer; 
            font-size: 16px; 
        }
        button:hover { 
            background-color: #0056b3; 
        }
        .error { 
            color: red; 
            font-size: 14px; 
            text-align: center; 
            margin-bottom: 15px; 
            padding: 8px;
            background-color: #fde8e8;
            border-radius: 4px;
            border: 1px solid #f8b4b4;
        }
    </style>
</head>
<body>

<div class="login-container">
    <h2>Login Admin</h2>
    
    <?php 
    // Menampilkan pesan error jika username/password salah
    if(!empty($pesan_error)){
        echo "<div class='error'>$pesan_error</div>";
    }
    ?>

    <form action="" method="POST">
        <label>Username</label>
        <input type="text" name="username" placeholder="Masukkan Username" required>
        
        <label>Password</label>
        <input type="password" name="password" placeholder="Masukkan Password" required>
        
        <button type="submit">Login</button>
    </form>
</div>

</body>
</html>
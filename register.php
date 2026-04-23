<?php
session_start();
require 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    try {
        $stmt = $conn->prepare("INSERT INTO users (nama, email, password) VALUES (?, ?, ?)");
        $stmt->execute([$nama, $email, $password]);
        header("Location: login.php");
        exit();
    } catch (PDOException $e) {
        $error = "Email sudah terdaftar!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - PadelApp</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Arial', sans-serif;
            background: linear-gradient(135deg, #1a1a2e, #16213e, #0f3460);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .wrapper {
            display: flex;
            width: 850px;
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }
        .left {
            padding: 60px 45px;
            width: 55%;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .left h2 { font-size: 28px; color: #333; margin-bottom: 8px; }
        .left p { color: #888; margin-bottom: 30px; font-size: 14px; }
        .error {
            background: #ffebee;
            color: #c62828;
            padding: 10px 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
            border-left: 4px solid #c62828;
        }
        .input-group { margin-bottom: 18px; }
        .input-group label { display: block; margin-bottom: 6px; color: #555; font-size: 14px; font-weight: bold; }
        .input-group input {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #eee;
            border-radius: 10px;
            font-size: 14px;
            transition: border 0.3s;
        }
        .input-group input:focus { outline: none; border-color: #4CAF50; }
        .btn {
            width: 100%;
            padding: 13px;
            background: linear-gradient(135deg, #4CAF50, #2e7d32);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            cursor: pointer;
            margin-top: 5px;
            transition: opacity 0.3s;
        }
        .btn:hover { opacity: 0.9; }
        .bottom-link { text-align: center; margin-top: 20px; font-size: 14px; color: #888; }
        .bottom-link a { color: #4CAF50; text-decoration: none; font-weight: bold; }
        .right {
            background: linear-gradient(135deg, #4CAF50, #2e7d32);
            padding: 60px 40px;
            width: 45%;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            color: white;
        }
        .right .icon { font-size: 70px; margin-bottom: 20px; }
        .right h2 { font-size: 28px; margin-bottom: 15px; }
        .right p { font-size: 14px; opacity: 0.9; line-height: 1.6; margin-bottom: 30px; }
        .right a {
            display: inline-block;
            padding: 12px 30px;
            border: 2px solid white;
            color: white;
            border-radius: 25px;
            text-decoration: none;
            font-size: 14px;
        }
        .right a:hover { background: white; color: #4CAF50; }
    </style>
</head>
<body>
<div class="wrapper">
    <div class="left">
        <h2>Buat Akun Baru</h2>
        <p>Daftar gratis dan mulai booking lapangan padel!</p>
        <?php if (isset($error)) echo "<div class='error'>⚠️ $error</div>"; ?>
        <form method="POST">
            <div class="input-group">
                <label>Nama Lengkap</label>
                <input type="text" name="nama" placeholder="Nama kamu" required>
            </div>
            <div class="input-group">
                <label>Email</label>
                <input type="email" name="email" placeholder="contoh@email.com" required>
            </div>
            <div class="input-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="Min. 8 karakter" required>
            </div>
            <button type="submit" class="btn">Daftar Sekarang →</button>
        </form>
        <div class="bottom-link">
            Sudah punya akun? <a href="https://padelapp.infinityfreeapp.com/login.php">Login di sini</a>
        </div>
    </div>
    <div class="right">
        <div class="icon">🎾</div>
        <h2>Sudah punya akun?</h2>
        <p>Login dan lanjutkan booking lapangan padel favoritmu sekarang!</p>
        <a href="https://padelapp.infinityfreeapp.com/login.php">Login Sekarang</a>
    </div>
</div>
</body>
</html>
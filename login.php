<?php
session_start();
require 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['nama'] = $user['nama'];
        $_SESSION['role'] = $user['role'];

        if ($user['role'] == 'admin') {
            header("Location: https://padelapp.infinityfreeapp.com/admin/dashboard.php");
        } else {
            header("Location: https://padelapp.infinityfreeapp.com/booking.php");
        }
        exit();
    } else {
        $error = "Email atau password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - PadelApp</title>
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
        .left .icon { font-size: 70px; margin-bottom: 20px; }
        .left h2 { font-size: 28px; margin-bottom: 15px; }
        .left p { font-size: 14px; opacity: 0.9; line-height: 1.6; margin-bottom: 30px; }
        .left a {
            display: inline-block;
            padding: 12px 30px;
            border: 2px solid white;
            color: white;
            border-radius: 25px;
            text-decoration: none;
            font-size: 14px;
            transition: all 0.3s;
        }
        .left a:hover { background: white; color: #4CAF50; }
        .right {
            padding: 60px 45px;
            width: 55%;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .right h2 { font-size: 28px; color: #333; margin-bottom: 8px; }
        .right p { color: #888; margin-bottom: 30px; font-size: 14px; }
        .error {
            background: #ffebee;
            color: #c62828;
            padding: 10px 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
            border-left: 4px solid #c62828;
        }
        .input-group { margin-bottom: 20px; }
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
    </style>
</head>
<body>
<div class="wrapper">
    <div class="left">
        <div class="icon">🎾</div>
        <h2>Selamat Datang!</h2>
        <p>Belum punya akun? Daftar sekarang dan mulai booking lapangan padel favoritmu!</p>
        <a href="register.php">Daftar Sekarang</a>
    </div>
    <div class="right">
        <h2>Login Akun</h2>
        <p>Masuk untuk melanjutkan ke PadelApp</p>
        <?php if (isset($error)) echo "<div class='error'>⚠️ $error</div>"; ?>
        <form method="POST">
            <div class="input-group">
                <label>Email</label>
                <input type="email" name="email" placeholder="contoh@email.com" required>
            </div>
            <div class="input-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="••••••••" required>
            </div>
            <button type="submit" class="btn">Login →</button>
        </form>
        <div class="bottom-link">
            Belum punya akun? <a href="register.php">Daftar di sini</a>
        </div>
    </div>
</div>
</body>
</html>
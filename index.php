<?php
session_start();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Padel App - Booking Lapangan Padel</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Arial', sans-serif; }

        /* NAVBAR */
        .navbar {
            background: white;
            padding: 15px 50px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            position: sticky;
            top: 0;
            z-index: 100;
        }
        .logo { font-size: 24px; font-weight: bold; color: #4CAF50; }
        .nav-links a {
            margin-left: 20px;
            text-decoration: none;
            color: #333;
            font-size: 15px;
        }
        .nav-links a.btn-login {
            background: #4CAF50;
            color: white;
            padding: 8px 20px;
            border-radius: 20px;
        }
        .nav-links a.btn-login:hover { background: #45a049; }

        /* HERO */
        .hero {
            background: linear-gradient(135deg, #1a1a2e, #16213e, #0f3460);
            color: white;
            padding: 100px 50px;
            text-align: center;
        }
        .hero h1 { font-size: 48px; margin-bottom: 20px; }
        .hero h1 span { color: #4CAF50; }
        .hero p { font-size: 18px; color: #ccc; margin-bottom: 40px; }
        .hero-buttons a {
            display: inline-block;
            padding: 15px 35px;
            border-radius: 30px;
            text-decoration: none;
            font-size: 16px;
            margin: 0 10px;
        }
        .btn-primary { background: #4CAF50; color: white; }
        .btn-primary:hover { background: #45a049; }
        .btn-secondary { border: 2px solid white; color: white; }
        .btn-secondary:hover { background: white; color: #333; }

        /* FEATURES */
        .features {
            padding: 80px 50px;
            background: #f9f9f9;
            text-align: center;
        }
        .features h2 { font-size: 32px; margin-bottom: 10px; color: #333; }
        .features p { color: #777; margin-bottom: 50px; }
        .feature-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 30px;
            max-width: 1000px;
            margin: 0 auto;
        }
        .feature-card {
            background: white;
            padding: 35px 25px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        }
        .feature-card .icon { font-size: 45px; margin-bottom: 15px; }
        .feature-card h3 { font-size: 18px; margin-bottom: 10px; color: #333; }
        .feature-card p { color: #777; font-size: 14px; }

        /* LAPANGAN */
        .lapangan {
            padding: 80px 50px;
            text-align: center;
        }
        .lapangan h2 { font-size: 32px; margin-bottom: 10px; color: #333; }
        .lapangan p { color: #777; margin-bottom: 50px; }
        .lapangan-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
            max-width: 1000px;
            margin: 0 auto;
        }
        .lapangan-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
            overflow: hidden;
        }
        .lapangan-img {
            background: linear-gradient(135deg, #4CAF50, #45a049);
            height: 150px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 60px;
        }
        .lapangan-info { padding: 20px; text-align: left; }
        .lapangan-info h3 { margin-bottom: 8px; color: #333; }
        .lapangan-info .harga { color: #4CAF50; font-weight: bold; font-size: 18px; }
        .lapangan-info .status { 
            display: inline-block;
            background: #e8f5e9;
            color: #4CAF50;
            padding: 3px 10px;
            border-radius: 10px;
            font-size: 12px;
            margin-top: 5px;
        }
        .lapangan-info a {
            display: block;
            text-align: center;
            margin-top: 15px;
            padding: 10px;
            background: #4CAF50;
            color: white;
            border-radius: 8px;
            text-decoration: none;
        }
        .lapangan-info a:hover { background: #45a049; }

        /* CTA */
        .cta {
            background: linear-gradient(135deg, #4CAF50, #2e7d32);
            padding: 80px 50px;
            text-align: center;
            color: white;
        }
        .cta h2 { font-size: 36px; margin-bottom: 15px; }
        .cta p { font-size: 18px; margin-bottom: 35px; opacity: 0.9; }
        .cta a {
            display: inline-block;
            padding: 15px 40px;
            background: white;
            color: #4CAF50;
            border-radius: 30px;
            text-decoration: none;
            font-size: 16px;
            font-weight: bold;
        }
        .cta a:hover { background: #f0f0f0; }

        /* FOOTER */
        .footer {
            background: #1a1a2e;
            color: #aaa;
            text-align: center;
            padding: 30px;
            font-size: 14px;
        }
    </style>
</head>
<body>

<!-- NAVBAR -->
<div class="navbar">
    <div class="logo">🎾 PadelApp</div>
    <div class="nav-links">
        <?php if (isset($_SESSION['user_id'])): ?>
            <a href="booking.php">Booking</a>
            <a href="riwayat.php">Riwayat</a>
            <a href="logout.php" class="btn-login">Logout</a>
        <?php else: ?>
            <a href="login.php">Login</a>
            <a href="register.php" class="btn-login">Daftar Gratis</a>
        <?php endif; ?>
    </div>
</div>

<!-- HERO -->
<div class="hero">
    <h1>Booking Lapangan <span>Padel</span><br>Lebih Mudah & Cepat</h1>
    <p>Pesan lapangan padel favoritmu kapan saja dan di mana saja.<br>Tersedia berbagai pilihan lapangan dengan harga terjangkau.</p>
    <div class="hero-buttons">
        <a href="register.php" class="btn-primary">Mulai Sekarang</a>
        <a href="login.php" class="btn-secondary">Login</a>
    </div>
</div>

<!-- FEATURES -->
<div class="features">
    <h2>Kenapa Pilih PadelApp?</h2>
    <p>Platform booking lapangan padel terbaik dan terpercaya</p>
    <div class="feature-grid">
        <div class="feature-card">
            <div class="icon">⚡</div>
            <h3>Booking Cepat</h3>
            <p>Pesan lapangan hanya dalam hitungan detik tanpa antri panjang</p>
        </div>
        <div class="feature-card">
            <div class="icon">💳</div>
            <h3>Pembayaran Mudah</h3>
            <p>Berbagai metode pembayaran tersedia: Transfer, Cash, dan QRIS</p>
        </div>
        <div class="feature-card">
            <div class="icon">📱</div>
            <h3>Riwayat Lengkap</h3>
            <p>Pantau semua riwayat booking dan pembayaran dengan mudah</p>
        </div>
    </div>
</div>

<!-- LAPANGAN -->
<div class="lapangan">
    <h2>Pilihan Lapangan</h2>
    <p>Tersedia lapangan berkualitas tinggi untuk kamu</p>
    <div class="lapangan-grid">
        <div class="lapangan-card">
            <div class="lapangan-img">🏟️</div>
            <div class="lapangan-info">
                <h3>Lapangan A</h3>
                <div class="harga">Rp 100.000/jam</div>
                <span class="status">✅ Tersedia</span>
                <a href="register.php">Booking Sekarang</a>
            </div>
        </div>
        <div class="lapangan-card">
            <div class="lapangan-img">🏟️</div>
            <div class="lapangan-info">
                <h3>Lapangan B</h3>
                <div class="harga">Rp 150.000/jam</div>
                <span class="status">✅ Tersedia</span>
                <a href="register.php">Booking Sekarang</a>
            </div>
        </div>
        <div class="lapangan-card">
            <div class="lapangan-img">🏟️</div>
            <div class="lapangan-info">
                <h3>Lapangan C</h3>
                <div class="harga">Rp 200.000/jam</div>
                <span class="status">✅ Tersedia</span>
                <a href="register.php">Booking Sekarang</a>
            </div>
        </div>
    </div>
</div>

<!-- CTA -->
<div class="cta">
    <h2>Siap Bermain Padel? 🎾</h2>
    <p>Daftar sekarang dan dapatkan kemudahan booking lapangan padel!</p>
    <a href="register.php">Daftar Gratis Sekarang</a>
</div>

<!-- FOOTER -->
<div class="footer">
    <p>© 2026 PadelApp. All rights reserved.</p>
</div>

</body>
</html>
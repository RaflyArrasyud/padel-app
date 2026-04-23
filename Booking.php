<?php
session_start();
require 'koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: https://padelapp.infinityfreeapp.com/login.php");
    exit();
}

$lapangan = $conn->query("SELECT * FROM lapangan WHERE status = 'tersedia'")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_SESSION['user_id'];
    $lapangan_id = $_POST['lapangan_id'];
    $tanggal = $_POST['tanggal'];
    $jam_mulai = $_POST['jam_mulai'];
    $jam_selesai = $_POST['jam_selesai'];

    $stmt = $conn->prepare("SELECT harga_per_jam FROM lapangan WHERE id = ?");
    $stmt->execute([$lapangan_id]);
    $harga = $stmt->fetchColumn();

    $jam1 = strtotime($jam_mulai);
    $jam2 = strtotime($jam_selesai);
    $durasi = ($jam2 - $jam1) / 3600;
    $total_harga = $durasi * $harga;

    $stmt = $conn->prepare("INSERT INTO booking (user_id, lapangan_id, tanggal, jam_mulai, jam_selesai, total_harga) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([$user_id, $lapangan_id, $tanggal, $jam_mulai, $jam_selesai, $total_harga]);

   $booking_id = $conn->lastInsertId();

$kode = generateKode();
$conn->prepare("UPDATE booking SET kode_booking = ? WHERE id = ?")->execute([$kode, $booking_id]);

header("Location: https://padelapp.infinityfreeapp.com/pembayaran.php?id=$booking_id");
exit();
}

$gambar_lapangan = [
    1 => "https://images.unsplash.com/photo-1554068865-24cecd4e34b8?w=400&h=250&fit=crop",
    2 => "https://images.unsplash.com/photo-1622279457486-62dcc4a431d6?w=400&h=250&fit=crop",
    3 => "https://images.unsplash.com/photo-1595435934249-5df7ed86e1c0?w=400&h=250&fit=crop",
];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking - PadelApp</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f0f2f5; }

        .navbar {
            background: linear-gradient(135deg, #1a1a2e, #16213e);
            padding: 15px 40px;
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .navbar .logo { font-size: 20px; font-weight: bold; color: #4CAF50; }
        .navbar a { color: #ccc; text-decoration: none; font-size: 14px; }
        .navbar a:hover { color: white; }

        .hero {
            background: linear-gradient(135deg, #4CAF50, #2e7d32);
            padding: 50px 40px;
            text-align: center;
            color: white;
        }
        .hero h1 { font-size: 36px; margin-bottom: 10px; }
        .hero p { font-size: 16px; opacity: 0.9; }

        .container { max-width: 1100px; margin: 0 auto; padding: 40px 20px; }

        /* PILIH LAPANGAN */
        h2 { font-size: 24px; color: #333; margin-bottom: 20px; }
        .lapangan-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 40px;
        }
        .lapangan-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
            cursor: pointer;
            border: 3px solid transparent;
            transition: all 0.3s;
        }
        .lapangan-card:hover { transform: translateY(-5px); box-shadow: 0 10px 30px rgba(0,0,0,0.15); }
        .lapangan-card.selected { border-color: #4CAF50; }
        .lapangan-card img { width: 100%; height: 180px; object-fit: cover; }
        .lapangan-card .info { padding: 15px; }
        .lapangan-card .info h3 { font-size: 16px; color: #333; margin-bottom: 5px; }
        .lapangan-card .info .harga { color: #4CAF50; font-weight: bold; font-size: 15px; }
        .lapangan-card .info .status {
            display: inline-block;
            background: #e8f5e9;
            color: #4CAF50;
            padding: 3px 10px;
            border-radius: 10px;
            font-size: 12px;
            margin-top: 5px;
        }
        .lapangan-card .check {
            display: none;
            position: absolute;
            top: 10px;
            right: 10px;
            background: #4CAF50;
            color: white;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            align-items: center;
            justify-content: center;
            font-size: 16px;
        }
        .lapangan-card { position: relative; }
        .lapangan-card.selected .check { display: flex; }

        /* FORM BOOKING */
        .form-box {
            background: white;
            border-radius: 15px;
            padding: 35px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        }
        .form-grid { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 20px; }
        .form-group label { display: block; margin-bottom: 8px; color: #555; font-size: 14px; font-weight: bold; }
        .form-group input, .form-group select {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #eee;
            border-radius: 10px;
            font-size: 14px;
            transition: border 0.3s;
        }
        .form-group input:focus, .form-group select:focus { outline: none; border-color: #4CAF50; }

        .summary {
            background: #f9f9f9;
            border-radius: 10px;
            padding: 20px;
            margin-top: 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .summary .total { font-size: 22px; color: #4CAF50; font-weight: bold; }
        .btn {
            padding: 14px 40px;
            background: linear-gradient(135deg, #4CAF50, #2e7d32);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            cursor: pointer;
            transition: opacity 0.3s;
        }
        .btn:hover { opacity: 0.9; }

        .riwayat-link {
            text-align: center;
            margin-top: 20px;
        }
        .riwayat-link a { color: #4CAF50; text-decoration: none; font-size: 14px; }
    </style>
</head>
<body>

<div class="navbar">
    <div class="logo">🎾 PadelApp</div>
    <div>
        Halo, <strong style="color:white"><?= $_SESSION['nama'] ?></strong> &nbsp;|&nbsp;
        <a href="riwayat.php">📋 Riwayat</a> &nbsp;|&nbsp;
        <a href="logout.php">Logout</a>
    </div>
</div>

<div class="hero">
    <h1>🏟️ Booking Lapangan</h1>
    <p>Pilih lapangan favoritmu dan tentukan jadwal bermain</p>
</div>

<div class="container">
    <form method="POST" id="formBooking">
        <!-- Pilih Lapangan -->
        <h2>1. Pilih Lapangan</h2>
        <input type="hidden" name="lapangan_id" id="lapangan_id" required>
        <div class="lapangan-grid">
            <?php foreach ($lapangan as $i => $l):
                $img = $gambar_lapangan[$l['id']] ?? "https://images.unsplash.com/photo-1554068865-24cecd4e34b8?w=400&h=250&fit=crop";
            ?>
            <div class="lapangan-card" onclick="pilihLapangan(<?= $l['id'] ?>, this)">
                <div class="check">✓</div>
                <img src="<?= $img ?>" alt="<?= $l['nama_lapangan'] ?>">
                <div class="info">
                    <h3><?= $l['nama_lapangan'] ?></h3>
                    <div class="harga">Rp <?= number_format($l['harga_per_jam'], 0, ',', '.') ?>/jam</div>
                    <span class="status">✅ Tersedia</span>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- Form Jadwal -->
        <h2>2. Tentukan Jadwal</h2>
        <div class="form-box">
            <div class="form-grid">
                <div class="form-group">
                    <label>📅 Tanggal</label>
                    <input type="date" name="tanggal" min="<?= date('Y-m-d') ?>" required>
                </div>
                <div class="form-group">
                    <label>🕐 Jam Mulai</label>
                    <input type="time" name="jam_mulai" id="jam_mulai" required onchange="hitungHarga()">
                </div>
                <div class="form-group">
                    <label>🕐 Jam Selesai</label>
                    <input type="time" name="jam_selesai" id="jam_selesai" required onchange="hitungHarga()">
                </div>
            </div>
            <div class="summary">
                <div>
                    <div style="color:#777; font-size:14px">Total Pembayaran</div>
                    <div class="total" id="totalHarga">Rp 0</div>
                </div>
                <button type="submit" class="btn">Booking Sekarang →</button>
            </div>
        </div>
    </form>

    <div class="riwayat-link">
        <a href="riwayat.php">📋 Lihat Riwayat Booking</a>
    </div>
</div>

<script>
let hargaPerJam = 0;

function pilihLapangan(id, el) {
    document.querySelectorAll('.lapangan-card').forEach(c => c.classList.remove('selected'));
    el.classList.add('selected');
    document.getElementById('lapangan_id').value = id;

    const hargaText = el.querySelector('.harga').innerText;
    hargaPerJam = parseInt(hargaText.replace(/[^0-9]/g, ''));
    hitungHarga();
}

function hitungHarga() {
    const mulai = document.getElementById('jam_mulai').value;
    const selesai = document.getElementById('jam_selesai').value;
    if (mulai && selesai && hargaPerJam > 0) {
        const diff = (new Date('2000-01-01 ' + selesai) - new Date('2000-01-01 ' + mulai)) / 3600000;
        if (diff > 0) {
            const total = diff * hargaPerJam;
            document.getElementById('totalHarga').innerText = 'Rp ' + total.toLocaleString('id-ID');
        }
    }
}
</script>

</body>
</html>
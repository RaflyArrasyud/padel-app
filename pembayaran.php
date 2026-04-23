<?php
session_start();
require 'koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: https://padelapp.infinityfreeapp.com/login.php");
    exit();
}

$booking_id = $_GET['id'];

$stmt = $conn->prepare("
    SELECT b.*, l.nama_lapangan, l.harga_per_jam, u.nama, u.email
    FROM booking b 
    JOIN lapangan l ON b.lapangan_id = l.id 
    JOIN users u ON b.user_id = u.id
    WHERE b.id = ?
");
$stmt->execute([$booking_id]);
$booking = $stmt->fetch();

// Cek apakah sudah dibayar
$stmt2 = $conn->prepare("SELECT * FROM pembayaran WHERE booking_id = ?");
$stmt2->execute([$booking_id]);
$bayar = $stmt2->fetch();

if ($_SERVER['REQUEST_METHOD'] == 'POST' && !$bayar) {
    $metode = $_POST['metode'];
    $kode_booking = 'PDL-' . strtoupper(substr(md5($booking_id . time()), 0, 8));

    $stmt = $conn->prepare("INSERT INTO pembayaran (booking_id, jumlah, metode, status) VALUES (?, ?, ?, 'lunas')");
    $stmt->execute([$booking_id, $booking['total_harga'], $metode]);

    $stmt = $conn->prepare("UPDATE booking SET status = 'confirmed' WHERE id = ?");
    $stmt->execute([$booking_id]);

    // Simpan kode booking
    $stmt = $conn->prepare("UPDATE booking SET status = 'confirmed' WHERE id = ?");
    $stmt->execute([$booking_id]);

    // Refresh untuk tampilkan invoice
    header("Location: pembayaran.php?id=$booking_id&bayar=sukses");
    exit();
}

// Generate kode booking
$kode_booking = 'PDL-' . strtoupper(substr(md5($booking_id), 0, 8));

// Ambil data pembayaran terbaru
$stmt3 = $conn->prepare("SELECT * FROM pembayaran WHERE booking_id = ?");
$stmt3->execute([$booking_id]);
$bayar = $stmt3->fetch();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran - PadelApp</title>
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

        .container { max-width: 700px; margin: 40px auto; padding: 0 20px; }

        /* FORM PEMBAYARAN */
        .payment-box {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 30px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        .payment-header {
            background: linear-gradient(135deg, #4CAF50, #2e7d32);
            padding: 25px 35px;
            color: white;
        }
        .payment-header h2 { font-size: 22px; margin-bottom: 5px; }
        .payment-header p { opacity: 0.9; font-size: 14px; }
        .payment-body { padding: 30px 35px; }

        .detail-row {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            border-bottom: 1px solid #f0f0f0;
            font-size: 15px;
        }
        .detail-row:last-child { border-bottom: none; }
        .detail-row .label { color: #777; }
        .detail-row .value { font-weight: bold; color: #333; }
        .detail-row .value.green { color: #4CAF50; font-size: 18px; }

        .metode-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
            margin: 20px 0;
        }
        .metode-card {
            border: 2px solid #eee;
            border-radius: 10px;
            padding: 15px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
        }
        .metode-card:hover { border-color: #4CAF50; }
        .metode-card input { display: none; }
        .metode-card .icon { font-size: 30px; margin-bottom: 8px; }
        .metode-card .nama { font-size: 13px; color: #555; font-weight: bold; }
        .metode-card input:checked + .icon { color: #4CAF50; }
        label.metode-card:has(input:checked) { border-color: #4CAF50; background: #f0fff0; }

        .btn-bayar {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, #4CAF50, #2e7d32);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            cursor: pointer;
            margin-top: 10px;
        }
        .btn-bayar:hover { opacity: 0.9; }

        /* INVOICE */
        .invoice-box {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 30px rgba(0,0,0,0.1);
        }
        .invoice-header {
            background: linear-gradient(135deg, #1a1a2e, #16213e);
            padding: 30px 40px;
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .invoice-header .brand { font-size: 24px; font-weight: bold; color: #4CAF50; }
        .invoice-header .invoice-no { text-align: right; }
        .invoice-header .invoice-no h3 { font-size: 18px; margin-bottom: 5px; }
        .invoice-header .invoice-no p { color: #aaa; font-size: 13px; }

        .invoice-body { padding: 35px 40px; }

        .kode-booking {
            background: linear-gradient(135deg, #e8f5e9, #c8e6c9);
            border: 2px dashed #4CAF50;
            border-radius: 12px;
            padding: 20px;
            text-align: center;
            margin-bottom: 30px;
        }
        .kode-booking .label { color: #777; font-size: 13px; margin-bottom: 8px; }
        .kode-booking .kode {
            font-size: 32px;
            font-weight: bold;
            color: #2e7d32;
            letter-spacing: 3px;
        }
        .kode-booking .sublabel { color: #888; font-size: 12px; margin-top: 5px; }

        .invoice-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 25px;
        }
        .invoice-section h4 { color: #777; font-size: 12px; text-transform: uppercase; margin-bottom: 10px; }
        .invoice-section p { color: #333; font-size: 15px; margin-bottom: 5px; }

        .invoice-table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        .invoice-table th {
            background: #f5f5f5;
            padding: 12px 15px;
            text-align: left;
            font-size: 13px;
            color: #777;
        }
        .invoice-table td { padding: 12px 15px; border-bottom: 1px solid #f0f0f0; font-size: 14px; }

        .invoice-total {
            background: #f9f9f9;
            border-radius: 10px;
            padding: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .invoice-total .total-label { color: #777; font-size: 14px; }
        .invoice-total .total-amount { font-size: 24px; font-weight: bold; color: #4CAF50; }

        .status-paid {
            display: inline-block;
            background: #e8f5e9;
            color: #4CAF50;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: bold;
            border: 1px solid #4CAF50;
        }

        .invoice-footer {
            border-top: 1px solid #eee;
            padding: 20px 40px;
            display: flex;
            gap: 15px;
            justify-content: center;
        }
        .btn-print {
            padding: 12px 30px;
            border-radius: 10px;
            font-size: 14px;
            cursor: pointer;
            border: none;
            font-weight: bold;
        }
        .btn-print.green { background: #4CAF50; color: white; }
        .btn-print.outline { background: white; color: #333; border: 2px solid #ddd; }
        .btn-print:hover { opacity: 0.85; }

        .success-banner {
            background: linear-gradient(135deg, #4CAF50, #2e7d32);
            color: white;
            padding: 15px 25px;
            border-radius: 10px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 15px;
        }
        .success-banner .icon { font-size: 30px; }
        .success-banner h3 { margin-bottom: 3px; }
        .success-banner p { font-size: 13px; opacity: 0.9; }

        @media print {
            .navbar, .invoice-footer, .success-banner { display: none !important; }
            body { background: white; }
            .container { margin: 0; }
            .invoice-box { box-shadow: none; }
        }
    </style>
</head>
<body>

<div class="navbar">
    <div class="logo">🎾 PadelApp</div>
    <div>
        <a href="booking.php">Booking Baru</a> &nbsp;|&nbsp;
        <a href="riwayat.php">Riwayat</a> &nbsp;|&nbsp;
        <a href="logout.php">Logout</a>
    </div>
</div>

<div class="container">

<?php if (!$bayar): ?>
<!-- FORM PEMBAYARAN -->
<div class="payment-box">
    <div class="payment-header">
        <h2>💳 Konfirmasi Pembayaran</h2>
        <p>Selesaikan pembayaran untuk konfirmasi booking kamu</p>
    </div>
    <div class="payment-body">
        <div class="detail-row">
            <span class="label">Lapangan</span>
            <span class="value"><?= $booking['nama_lapangan'] ?></span>
        </div>
        <div class="detail-row">
            <span class="label">Tanggal</span>
            <span class="value"><?= date('d F Y', strtotime($booking['tanggal'])) ?></span>
        </div>
        <div class="detail-row">
            <span class="label">Jam</span>
            <span class="value"><?= $booking['jam_mulai'] ?> - <?= $booking['jam_selesai'] ?></span>
        </div>
        <div class="detail-row">
            <span class="label">Total Bayar</span>
            <span class="value green">Rp <?= number_format($booking['total_harga'], 0, ',', '.') ?></span>
        </div>

        <form method="POST">
            <p style="margin: 20px 0 10px; font-weight: bold; color: #333;">Pilih Metode Pembayaran:</p>
            <div class="metode-grid">
                <label class="metode-card">
                    <input type="radio" name="metode" value="transfer" required>
                    <div class="icon">🏦</div>
                    <div class="nama">Transfer Bank</div>
                </label>
                <label class="metode-card">
                    <input type="radio" name="metode" value="cash">
                    <div class="icon">💵</div>
                    <div class="nama">Cash</div>
                </label>
                <label class="metode-card">
                    <input type="radio" name="metode" value="qris">
                    <div class="icon">📱</div>
                    <div class="nama">QRIS</div>
                </label>
            </div>
            <button type="submit" class="btn-bayar">✅ Bayar Sekarang</button>
        </form>
    </div>
</div>

<?php else: ?>
<!-- INVOICE -->
<?php if (isset($_GET['bayar'])): ?>
<div class="success-banner">
    <div class="icon">🎉</div>
    <div>
        <h3>Pembayaran Berhasil!</h3>
        <p>Booking kamu telah dikonfirmasi. Simpan invoice ini sebagai bukti pembayaran.</p>
    </div>
</div>
<?php endif; ?>

<div class="invoice-box" id="invoice">
    <div class="invoice-header">
        <div>
            <div class="brand">🎾 PadelApp</div>
            <p style="color:#aaa; font-size:13px; margin-top:5px">Jl. Pejaten Raya</p>
        </div>
        <div class="invoice-no">
            <h3>INVOICE</h3>
            <p>#<?= $kode_booking ?></p>
            <p style="margin-top:5px"><?= date('d F Y') ?></p>
        </div>
    </div>

    <div class="invoice-body">
        <!-- Kode Booking -->
        <div class="kode-booking">
            <div class="label">KODE BOOKING KAMU</div>
            <div class="kode"><?= $kode_booking ?></div>
            <div class="sublabel">Tunjukkan kode ini saat tiba di lapangan</div>
        </div>

        <!-- Info -->
        <div class="invoice-grid">
            <div class="invoice-section">
                <h4>Informasi Pelanggan</h4>
                <p><strong><?= $booking['nama'] ?></strong></p>
                <p><?= $booking['email'] ?></p>
            </div>
            <div class="invoice-section">
                <h4>Status Pembayaran</h4>
                <p><span class="status-paid">✅ LUNAS</span></p>
                <p style="margin-top:8px; color:#777; font-size:13px">
                    Metode: <?= strtoupper($bayar['metode']) ?>
                </p>
            </div>
        </div>

        <!-- Detail Booking -->
        <table class="invoice-table">
            <tr>
                <th>Deskripsi</th>
                <th>Detail</th>
                <th style="text-align:right">Harga</th>
            </tr>
            <tr>
                <td>
                    <strong><?= $booking['nama_lapangan'] ?></strong><br>
                    <span style="color:#777; font-size:13px">
                        <?= date('d F Y', strtotime($booking['tanggal'])) ?> |
                        <?= $booking['jam_mulai'] ?> - <?= $booking['jam_selesai'] ?>
                    </span>
                </td>
                <td style="color:#777">
                    <?php
                    $durasi = (strtotime($booking['jam_selesai']) - strtotime($booking['jam_mulai'])) / 3600;
                    echo $durasi . ' jam x Rp ' . number_format($booking['harga_per_jam'], 0, ',', '.');
                    ?>
                </td>
                <td style="text-align:right; font-weight:bold">
                    Rp <?= number_format($booking['total_harga'], 0, ',', '.') ?>
                </td>
            </tr>
        </table>

        <div class="invoice-total">
            <div>
                <div class="total-label">Total Pembayaran</div>
                <div style="color:#777; font-size:12px; margin-top:3px">Sudah termasuk semua biaya</div>
            </div>
            <div class="total-amount">Rp <?= number_format($booking['total_harga'], 0, ',', '.') ?></div>
        </div>
    </div>

    <div class="invoice-footer">
        <button class="btn-print green" onclick="window.print()">🖨️ Cetak Invoice</button>
        <button class="btn-print green" onclick="unduhInvoice()">⬇️ Unduh PDF</button>
        <button class="btn-print outline" onclick="window.location='riwayat.php'">📋 Lihat Riwayat</button>
        <button class="btn-print outline" onclick="window.location='booking.php'">🎾 Booking Lagi</button>
    </div>
</div>

<?php endif; ?>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
<script>
function unduhInvoice() {
    const element = document.getElementById('invoice');
    const opt = {
        margin:       10,
        filename:     'Invoice-<?= $kode_booking ?>.pdf',
        image:        { type: 'jpeg', quality: 0.98 },
        html2canvas:  { scale: 2, useCORS: true },
        jsPDF:        { unit: 'mm', format: 'a4', orientation: 'portrait' }
    };

    // Sembunyikan tombol saat download
    document.querySelector('.invoice-footer').style.display = 'none';
    
    html2pdf().set(opt).from(element).save().then(function() {
        document.querySelector('.invoice-footer').style.display = 'flex';
    });
}
</script>

</body>
</html>
<?php
session_start();
require 'koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: https://padelapp.infinityfreeapp.com/login.php");
    exit();
}

// Cancel booking
if (isset($_GET['cancel'])) {
    $stmt = $conn->prepare("UPDATE booking SET status = 'cancelled' WHERE id = ? AND user_id = ? AND status = 'pending'");
    $stmt->execute([$_GET['cancel'], $_SESSION['user_id']]);
    header("Location: riwayat.php?msg=cancelled");
    exit();
}

// Submit review
if (isset($_POST['submit_review'])) {
    $booking_id = $_POST['booking_id'];
    $lapangan_id = $_POST['lapangan_id'];
    $rating = $_POST['rating'];
    $komentar = $_POST['komentar'];

    // Cek apakah sudah pernah review
    $cek = $conn->prepare("SELECT id FROM review WHERE booking_id = ?");
    $cek->execute([$booking_id]);
    if (!$cek->fetch()) {
        $stmt = $conn->prepare("INSERT INTO review (user_id, lapangan_id, booking_id, rating, komentar) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$_SESSION['user_id'], $lapangan_id, $booking_id, $rating, $komentar]);
    }
    header("Location: riwayat.php?msg=reviewed");
    exit();
}

$stmt = $conn->prepare("
    SELECT b.*, l.nama_lapangan, l.id as lid, p.metode, p.status as status_bayar,
           r.rating, r.komentar
    FROM booking b
    JOIN lapangan l ON b.lapangan_id = l.id
    LEFT JOIN pembayaran p ON b.id = p.booking_id
    LEFT JOIN review r ON b.id = r.booking_id
    WHERE b.user_id = ?
    ORDER BY b.created_at DESC
");
$stmt->execute([$_SESSION['user_id']]);
$bookings = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Booking - PadelApp</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f0f2f5; }
        .navbar {
            background: linear-gradient(135deg, #1a1a2e, #16213e);
            padding: 15px 40px; color: white;
            display: flex; justify-content: space-between; align-items: center;
        }
        .navbar .logo { font-size: 20px; font-weight: bold; color: #4CAF50; }
        .navbar a { color: #ccc; text-decoration: none; font-size: 14px; margin-left: 15px; }
        .navbar a:hover { color: white; }

        .hero {
            background: linear-gradient(135deg, #4CAF50, #2e7d32);
            padding: 40px; text-align: center; color: white;
        }
        .hero h1 { font-size: 28px; margin-bottom: 8px; }
        .hero p { opacity: 0.9; font-size: 15px; }

        .container { max-width: 900px; margin: 30px auto; padding: 0 20px; }

        .alert {
            padding: 12px 18px; border-radius: 8px;
            margin-bottom: 20px; font-size: 14px;
        }
        .alert.success { background: #e8f5e9; color: #2e7d32; border-left: 4px solid #4CAF50; }
        .alert.info { background: #e3f2fd; color: #1565c0; border-left: 4px solid #1565c0; }

        .booking-card {
            background: white; border-radius: 15px;
            box-shadow: 0 2px 15px rgba(0,0,0,0.08);
            margin-bottom: 20px; overflow: hidden;
        }
        .card-header {
            padding: 18px 25px;
            display: flex; justify-content: space-between; align-items: center;
            border-bottom: 1px solid #f0f0f0;
        }
        .card-header .kode { font-weight: bold; color: #333; font-size: 16px; }
        .card-header .tanggal { color: #888; font-size: 13px; }

        .badge {
            padding: 5px 12px; border-radius: 20px;
            font-size: 12px; font-weight: bold;
        }
        .badge.confirmed { background: #e8f5e9; color: #2e7d32; }
        .badge.pending { background: #fff8e1; color: #f57f17; }
        .badge.cancelled { background: #ffebee; color: #c62828; }

        .card-body { padding: 20px 25px; }
        .info-grid {
            display: grid; grid-template-columns: repeat(4, 1fr);
            gap: 15px; margin-bottom: 20px;
        }
        .info-item .label { color: #888; font-size: 12px; margin-bottom: 4px; }
        .info-item .value { color: #333; font-size: 15px; font-weight: bold; }
        .info-item .value.green { color: #4CAF50; }

        .card-actions {
            display: flex; gap: 10px; flex-wrap: wrap;
            padding: 15px 25px; background: #f9f9f9;
            border-top: 1px solid #f0f0f0;
        }
        .btn {
            padding: 8px 18px; border-radius: 8px;
            font-size: 13px; cursor: pointer; border: none;
            font-weight: bold; text-decoration: none;
            display: inline-block;
        }
        .btn.green { background: #4CAF50; color: white; }
        .btn.red { background: #ffebee; color: #c62828; border: 1px solid #ffcdd2; }
        .btn.blue { background: #e3f2fd; color: #1565c0; border: 1px solid #bbdefb; }
        .btn.gray { background: #f5f5f5; color: #777; border: 1px solid #ddd; }
        .btn:hover { opacity: 0.85; }

        /* RATING */
        .rating-form { padding: 20px 25px; border-top: 1px solid #f0f0f0; }
        .rating-form h4 { margin-bottom: 12px; color: #333; }
        .stars { display: flex; gap: 5px; margin-bottom: 12px; }
        .stars input { display: none; }
        .stars label {
            font-size: 28px; cursor: pointer;
            color: #ddd; transition: color 0.2s;
        }
        .stars input:checked ~ label,
        .stars label:hover,
        .stars label:hover ~ label { color: #FFC107; }
        .stars { flex-direction: row-reverse; }
        .stars label:hover,
        .stars label:hover ~ label,
        .stars input:checked ~ label { color: #FFC107; }
        textarea {
            width: 100%; padding: 10px 15px;
            border: 2px solid #eee; border-radius: 8px;
            font-size: 14px; resize: none; margin-bottom: 10px;
        }
        textarea:focus { outline: none; border-color: #4CAF50; }

        .existing-review {
            padding: 15px 25px; border-top: 1px solid #f0f0f0;
            background: #fffde7;
        }
        .existing-review .stars-display { color: #FFC107; font-size: 18px; }
        .existing-review p { color: #555; font-size: 14px; margin-top: 5px; }

        .empty {
            text-align: center; padding: 60px 20px;
            background: white; border-radius: 15px;
            box-shadow: 0 2px 15px rgba(0,0,0,0.08);
        }
        .empty .icon { font-size: 60px; margin-bottom: 15px; }
        .empty h3 { color: #333; margin-bottom: 10px; }
        .empty p { color: #888; margin-bottom: 20px; }

        /* MODAL */
        .modal {
            display: none; position: fixed;
            top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0,0,0,0.5); z-index: 1000;
            align-items: center; justify-content: center;
        }
        .modal.show { display: flex; }
        .modal-box {
            background: white; border-radius: 15px;
            padding: 30px; max-width: 400px; width: 90%;
            text-align: center;
        }
        .modal-box .icon { font-size: 50px; margin-bottom: 15px; }
        .modal-box h3 { margin-bottom: 10px; color: #333; }
        .modal-box p { color: #777; margin-bottom: 20px; font-size: 14px; }
        .modal-buttons { display: flex; gap: 10px; justify-content: center; }

        @media (max-width: 600px) {
            .info-grid { grid-template-columns: repeat(2, 1fr); }
            .navbar { padding: 15px 20px; }
            .container { padding: 0 15px; }
        }
    </style>
</head>
<body>

<div class="navbar">
    <div class="logo">🎾 PadelApp</div>
    <div>
        <a href="booking.php">Booking</a>
        <a href="riwayat.php">Riwayat</a>
        <a href="profil.php">Profil</a>
        <a href="logout.php">Logout</a>
    </div>
</div>

<div class="hero">
    <h1>📋 Riwayat Booking</h1>
    <p>Kelola semua booking lapangan padel kamu</p>
</div>

<div class="container">
    <?php if (isset($_GET['msg'])): ?>
        <?php if ($_GET['msg'] == 'cancelled'): ?>
            <div class="alert info">❌ Booking berhasil dibatalkan.</div>
        <?php elseif ($_GET['msg'] == 'reviewed'): ?>
            <div class="alert success">⭐ Review berhasil dikirim! Terima kasih.</div>
        <?php endif; ?>
    <?php endif; ?>

    <?php if (empty($bookings)): ?>
    <div class="empty">
        <div class="icon">🎾</div>
        <h3>Belum ada booking</h3>
        <p>Yuk booking lapangan padel sekarang!</p>
        <a href="booking.php" class="btn green">Booking Sekarang</a>
    </div>
    <?php else: ?>

    <?php foreach ($bookings as $b): ?>
    <div class="booking-card">
        <div class="card-header">
            <div>
                <div class="kode">🎾 <?= $b['kode_booking'] ?? 'PDL-' . str_pad($b['id'], 6, '0', STR_PAD_LEFT) ?></div>
                <div class="tanggal">Dipesan: <?= date('d M Y H:i', strtotime($b['created_at'])) ?></div>
            </div>
            <span class="badge <?= $b['status'] ?>">
                <?php
                if ($b['status'] == 'confirmed') echo '✅ Confirmed';
                elseif ($b['status'] == 'pending') echo '⏳ Pending';
                else echo '❌ Cancelled';
                ?>
            </span>
        </div>

        <div class="card-body">
            <div class="info-grid">
                <div class="info-item">
                    <div class="label">🏟️ Lapangan</div>
                    <div class="value"><?= $b['nama_lapangan'] ?></div>
                </div>
                <div class="info-item">
                    <div class="label">📅 Tanggal</div>
                    <div class="value"><?= date('d M Y', strtotime($b['tanggal'])) ?></div>
                </div>
                <div class="info-item">
                    <div class="label">🕐 Jam</div>
                    <div class="value"><?= $b['jam_mulai'] ?> - <?= $b['jam_selesai'] ?></div>
                </div>
                <div class="info-item">
                    <div class="label">💰 Total</div>
                    <div class="value green">Rp <?= number_format($b['total_harga'], 0, ',', '.') ?></div>
                </div>
            </div>
        </div>

        <div class="card-actions">
            <?php if ($b['status'] == 'confirmed'): ?>
                <a href="pembayaran.php?id=<?= $b['id'] ?>" class="btn blue">🧾 Lihat Invoice</a>
            <?php endif; ?>
            <?php if ($b['status'] == 'pending'): ?>
                <a href="pembayaran.php?id=<?= $b['id'] ?>" class="btn green">💳 Bayar</a>
                <button class="btn red" onclick="showCancel(<?= $b['id'] ?>)">❌ Cancel</button>
            <?php endif; ?>
            <?php if ($b['status'] == 'confirmed' && !$b['rating']): ?>
                <button class="btn blue" onclick="showReview(<?= $b['id'] ?>, <?= $b['lid'] ?>)">⭐ Beri Review</button>
            <?php endif; ?>
        </div>

        <?php if ($b['rating']): ?>
        <div class="existing-review">
            <div class="stars-display">
                <?= str_repeat('★', $b['rating']) . str_repeat('☆', 5 - $b['rating']) ?>
                <span style="color:#333; font-size:14px; margin-left:5px"><?= $b['rating'] ?>/5</span>
            </div>
            <p>"<?= htmlspecialchars($b['komentar']) ?>"</p>
        </div>
        <?php endif; ?>
    </div>
    <?php endforeach; ?>
    <?php endif; ?>
</div>

<!-- Modal Cancel -->
<div class="modal" id="modalCancel">
    <div class="modal-box">
        <div class="icon">⚠️</div>
        <h3>Batalkan Booking?</h3>
        <p>Booking yang dibatalkan tidak dapat dikembalikan. Yakin ingin membatalkan?</p>
        <div class="modal-buttons">
            <a id="btnConfirmCancel" href="#" class="btn red">Ya, Batalkan</a>
            <button class="btn gray" onclick="closeModal('modalCancel')">Tidak</button>
        </div>
    </div>
</div>

<!-- Modal Review -->
<div class="modal" id="modalReview">
    <div class="modal-box" style="max-width:500px; text-align:left">
        <h3 style="margin-bottom:15px">⭐ Beri Rating & Review</h3>
        <form method="POST">
            <input type="hidden" name="booking_id" id="review_booking_id">
            <input type="hidden" name="lapangan_id" id="review_lapangan_id">

            <p style="margin-bottom:8px; font-weight:bold; font-size:14px">Rating:</p>
            <div class="stars">
                <input type="radio" id="s5" name="rating" value="5" required>
                <label for="s5">★</label>
                <input type="radio" id="s4" name="rating" value="4">
                <label for="s4">★</label>
                <input type="radio" id="s3" name="rating" value="3">
                <label for="s3">★</label>
                <input type="radio" id="s2" name="rating" value="2">
                <label for="s2">★</label>
                <input type="radio" id="s1" name="rating" value="1">
                <label for="s1">★</label>
            </div>

            <p style="margin-bottom:8px; font-weight:bold; font-size:14px">Komentar:</p>
            <textarea name="komentar" rows="3" placeholder="Bagaimana pengalaman bermain kamu?"></textarea>

            <div style="display:flex; gap:10px; margin-top:5px">
                <button type="submit" name="submit_review" class="btn green">Kirim Review</button>
                <button type="button" class="btn gray" onclick="closeModal('modalReview')">Batal</button>
            </div>
        </form>
    </div>
</div>

<script>
function showCancel(id) {
    document.getElementById('btnConfirmCancel').href = 'riwayat.php?cancel=' + id;
    document.getElementById('modalCancel').classList.add('show');
}
function showReview(bookingId, lapanganId) {
    document.getElementById('review_booking_id').value = bookingId;
    document.getElementById('review_lapangan_id').value = lapanganId;
    document.getElementById('modalReview').classList.add('show');
}
function closeModal(id) {
    document.getElementById(id).classList.remove('show');
}
</script>

</body>
</html>
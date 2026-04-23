<?php
session_start();
require 'koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: https://padelapp.infinityfreeapp.com/login.php");
    exit();
}

// Ambil semua lapangan
$lapangan = $conn->query("SELECT * FROM lapangan")->fetchAll();

// Ambil booking yang sudah ada
$bookings = $conn->query("
    SELECT b.tanggal, b.jam_mulai, b.jam_selesai, l.nama_lapangan, l.id as lapangan_id
    FROM booking b
    JOIN lapangan l ON b.lapangan_id = l.id
    WHERE b.status != 'cancelled'
    AND b.tanggal >= CURDATE()
")->fetchAll();

// Format untuk JavaScript
$events = [];
foreach ($bookings as $b) {
    $events[] = [
        'title' => $b['nama_lapangan'] . ' (' . $b['jam_mulai'] . '-' . $b['jam_selesai'] . ')',
        'start' => $b['tanggal'] . 'T' . $b['jam_mulai'],
        'end'   => $b['tanggal'] . 'T' . $b['jam_selesai'],
        'lapangan_id' => $b['lapangan_id'],
        'color' => '#e53935'
    ];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kalender Lapangan - PadelApp</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/3.10.2/fullcalendar.min.css" rel="stylesheet">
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

        .hero {
            background: linear-gradient(135deg, #4CAF50, #2e7d32);
            padding: 35px 40px; text-align: center; color: white;
        }
        .hero h1 { font-size: 26px; margin-bottom: 8px; }
        .hero p { opacity: 0.9; font-size: 14px; }

        .container { max-width: 1100px; margin: 30px auto; padding: 0 20px; }

        .filter-bar {
            background: white; border-radius: 12px;
            padding: 20px 25px; margin-bottom: 20px;
            box-shadow: 0 2px 15px rgba(0,0,0,0.08);
            display: flex; gap: 15px; align-items: center; flex-wrap: wrap;
        }
        .filter-bar label { font-weight: bold; color: #555; font-size: 14px; }
        .filter-bar select {
            padding: 8px 15px; border: 2px solid #eee;
            border-radius: 8px; font-size: 14px; cursor: pointer;
        }
        .filter-bar select:focus { outline: none; border-color: #4CAF50; }

        .legend {
            display: flex; gap: 20px; margin-left: auto; flex-wrap: wrap;
        }
        .legend-item {
            display: flex; align-items: center; gap: 6px;
            font-size: 13px; color: #555;
        }
        .legend-dot {
            width: 12px; height: 12px; border-radius: 50%;
        }

        .calendar-box {
            background: white; border-radius: 15px;
            padding: 25px; box-shadow: 0 2px 15px rgba(0,0,0,0.08);
            margin-bottom: 20px;
        }

        /* Jadwal Hari Ini */
        .today-box {
            background: white; border-radius: 15px;
            padding: 25px; box-shadow: 0 2px 15px rgba(0,0,0,0.08);
        }
        .today-box h3 { margin-bottom: 15px; color: #333; }

        .slot-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(120px, 1fr));
            gap: 10px;
        }
        .slot {
            padding: 10px; border-radius: 8px;
            text-align: center; font-size: 13px; font-weight: bold;
        }
        .slot.available { background: #e8f5e9; color: #2e7d32; border: 1px solid #a5d6a7; }
        .slot.booked { background: #ffebee; color: #c62828; border: 1px solid #ef9a9a; }

        /* FullCalendar custom */
        .fc-toolbar h2 { font-size: 18px !important; }
        .fc-event { border-radius: 5px !important; padding: 2px 5px !important; font-size: 12px !important; }
        .fc-day-today { background: #f0fff0 !important; }

        @media (max-width: 600px) {
            .navbar { padding: 15px 20px; }
            .filter-bar { flex-direction: column; align-items: flex-start; }
            .legend { margin-left: 0; }
        }
    </style>
</head>
<body>

<div class="navbar">
    <div class="logo">🎾 PadelApp</div>
    <div>
        <a href="booking.php">Booking</a>
        <a href="kalender.php">Kalender</a>
        <a href="riwayat.php">Riwayat</a>
        <a href="profil.php">Profil</a>
        <a href="logout.php">Logout</a>
    </div>
</div>

<div class="hero">
    <h1>📅 Kalender Ketersediaan Lapangan</h1>
    <p>Cek jadwal ketersediaan lapangan sebelum booking</p>
</div>

<div class="container">

    <!-- Filter -->
    <div class="filter-bar">
        <label>Filter Lapangan:</label>
        <select id="filterLapangan" onchange="filterEvents()">
            <option value="all">Semua Lapangan</option>
            <?php foreach ($lapangan as $l): ?>
            <option value="<?= $l['id'] ?>"><?= $l['nama_lapangan'] ?></option>
            <?php endforeach; ?>
        </select>

        <div class="legend">
            <div class="legend-item">
                <div class="legend-dot" style="background:#e53935"></div>
                <span>Sudah Dibooking</span>
            </div>
            <div class="legend-item">
                <div class="legend-dot" style="background:#4CAF50"></div>
                <span>Tersedia</span>
            </div>
        </div>
    </div>

    <!-- Kalender -->
    <div class="calendar-box">
        <div id="calendar"></div>
    </div>

    <!-- Slot Hari Ini -->
    <div class="today-box">
        <h3>⏰ Slot Jam Tersedia Hari Ini</h3>
        <div class="slot-grid" id="slotGrid">
            <!-- Diisi oleh JavaScript -->
        </div>
    </div>

</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/3.10.2/fullcalendar.min.js"></script>
<script>
var allEvents = <?= json_encode($events) ?>;
var calendar;

$(document).ready(function() {
    calendar = $('#calendar').fullCalendar({
        header: {
            left: 'prev,next today',
            center: 'title',
            right: 'month,agendaWeek,agendaDay'
        },
        locale: 'id',
        events: allEvents,
        eventClick: function(event) {
            alert('🏟️ ' + event.title + '\nStatus: Sudah Dibooking');
        },
        dayClick: function(date) {
            if (date.isSameOrAfter(moment(), 'day')) {
                window.location = 'https://padelapp.infinityfreeapp.com/booking.php';
            }
        },
        validRange: { start: moment().format('YYYY-MM-DD') },
        height: 'auto',
        buttonText: {
            today: 'Hari Ini',
            month: 'Bulan',
            week: 'Minggu',
            day: 'Hari'
        }
    });

    generateSlots();
});

function filterEvents() {
    var val = document.getElementById('filterLapangan').value;
    calendar.fullCalendar('removeEvents');
    if (val == 'all') {
        calendar.fullCalendar('addEventSource', allEvents);
    } else {
        var filtered = allEvents.filter(e => e.lapangan_id == val);
        calendar.fullCalendar('addEventSource', filtered);
    }
}

function generateSlots() {
    var bookedSlots = allEvents.map(e => ({
        start: e.start.split('T')[1].substring(0, 5),
        end: e.end.split('T')[1].substring(0, 5),
        date: e.start.split('T')[0]
    }));

    var today = moment().format('YYYY-MM-DD');
    var slots = [];
    for (var h = 7; h < 22; h++) {
        var jam = (h < 10 ? '0' + h : h) + ':00';
        var jamEnd = ((h+1) < 10 ? '0' + (h+1) : (h+1)) + ':00';
        var isBooked = bookedSlots.some(s => s.date === today && s.start <= jam && s.end > jam);
        slots.push({ jam: jam + '-' + jamEnd, booked: isBooked });
    }

    var html = '';
    slots.forEach(s => {
        html += '<div class="slot ' + (s.booked ? 'booked' : 'available') + '">';
        html += s.booked ? '❌ ' : '✅ ';
        html += s.jam + '</div>';
    });
    document.getElementById('slotGrid').innerHTML = html;
}
</script>

</body>
</html>
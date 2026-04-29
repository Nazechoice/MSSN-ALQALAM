<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

$eventDateCheck = $conn->query("SHOW COLUMNS FROM activities LIKE 'event_date'");
if (!$eventDateCheck || $eventDateCheck->num_rows === 0) {
    $conn->query("ALTER TABLE activities ADD COLUMN event_date DATE NULL AFTER description");
}
$eventTimeCheck = $conn->query("SHOW COLUMNS FROM activities LIKE 'event_time'");
if (!$eventTimeCheck || $eventTimeCheck->num_rows === 0) {
    $conn->query("ALTER TABLE activities ADD COLUMN event_time TIME NULL AFTER event_date");
}
$locationCheck = $conn->query("SHOW COLUMNS FROM activities LIKE 'location'");
if (!$locationCheck || $locationCheck->num_rows === 0) {
    $conn->query("ALTER TABLE activities ADD COLUMN location VARCHAR(255) NULL AFTER event_time");
}
$statusCheck = $conn->query("SHOW COLUMNS FROM activities LIKE 'status'");
if (!$statusCheck || $statusCheck->num_rows === 0) {
    $conn->query("ALTER TABLE activities ADD COLUMN status ENUM('upcoming','ongoing','completed') NOT NULL DEFAULT 'upcoming' AFTER description");
}

$activities = $conn->query("SELECT title, created_at, status, event_date, event_time, location FROM activities ORDER BY COALESCE(event_date, DATE(created_at)) DESC, id DESC LIMIT 300");
$calendarEvents = [];
if ($activities) {
    while ($row = $activities->fetch_assoc()) {
        $rawDate = !empty($row['event_date']) ? $row['event_date'] : $row['created_at'];
        $key = date('Y-m-d', strtotime($rawDate));
        if (!isset($calendarEvents[$key])) {
            $calendarEvents[$key] = [];
        }
        $calendarEvents[$key][] = [
            'title' => $row['title'],
            'status' => $row['status'] ?: 'upcoming',
            'time' => $row['event_time'] ?: '',
            'location' => $row['location'] ?: ''
        ];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Calendar</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="flex bg-gray-100">

<?php include("../includes/admin_sidebar.php"); ?>

<main class="flex-1 p-6">
    <h1 class="text-2xl font-bold mb-4">Organization Calendar</h1>
    <div class="bg-white border border-gray-200 rounded-xl p-5 shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
            <h2 id="calendar-month" class="text-xl font-bold"></h2>
            <div class="flex gap-2">
                <button id="prev-month" class="border rounded-lg px-3 py-2 text-sm hover:bg-gray-50">Previous</button>
                <button id="today-month" class="bg-green-700 text-white rounded-lg px-3 py-2 text-sm">Today</button>
                <button id="next-month" class="border rounded-lg px-3 py-2 text-sm hover:bg-gray-50">Next</button>
            </div>
        </div>
        <div class="grid grid-cols-7 gap-2 text-xs uppercase tracking-wide text-gray-500 mb-2">
            <div>Sun</div><div>Mon</div><div>Tue</div><div>Wed</div><div>Thu</div><div>Fri</div><div>Sat</div>
        </div>
        <div id="calendar-grid" class="grid grid-cols-7 gap-2"></div>
    </div>
</main>

<script>
const eventMap = <?= json_encode($calendarEvents, JSON_UNESCAPED_SLASHES) ?>;
const monthTitle = document.getElementById('calendar-month');
const grid = document.getElementById('calendar-grid');
let cursor = new Date();
cursor.setDate(1);

function pad(n) { return String(n).padStart(2, '0'); }
function key(y, m, d) { return `${y}-${pad(m + 1)}-${pad(d)}`; }

function draw() {
    const year = cursor.getFullYear();
    const month = cursor.getMonth();
    const first = new Date(year, month, 1).getDay();
    const days = new Date(year, month + 1, 0).getDate();
    const today = new Date();
    const todayKey = key(today.getFullYear(), today.getMonth(), today.getDate());

    monthTitle.textContent = cursor.toLocaleDateString(undefined, { month: 'long', year: 'numeric' });
    grid.innerHTML = '';

    for (let i = 0; i < first; i++) {
        const block = document.createElement('div');
        block.className = 'h-20 rounded-lg border border-gray-100 bg-gray-50';
        grid.appendChild(block);
    }

    for (let d = 1; d <= days; d++) {
        const dateKey = key(year, month, d);
        const events = eventMap[dateKey] || [];
        const isToday = dateKey === todayKey;
        const item = document.createElement('div');
        item.className = `h-20 rounded-lg border p-2 ${isToday ? 'bg-green-50 border-green-400' : 'bg-white border-gray-200'}`;
        item.innerHTML = `
            <div class="text-sm font-semibold">${d}</div>
            <div class="text-xs text-gray-500 mt-1">${events.length ? events.length + ' event(s)' : ''}</div>
            <div class="text-[10px] text-gray-500 mt-1">${events[0] ? (events[0].time || '') : ''}</div>
            <div class="text-[10px] mt-1 ${
                events[0] && events[0].status === 'ongoing' ? 'text-amber-700' : (events[0] && events[0].status === 'completed' ? 'text-emerald-700' : 'text-sky-700')
            }">${events[0] ? events[0].status : ''}</div>
        `;
        grid.appendChild(item);
    }
}

document.getElementById('prev-month').addEventListener('click', () => {
    cursor = new Date(cursor.getFullYear(), cursor.getMonth() - 1, 1);
    draw();
});
document.getElementById('next-month').addEventListener('click', () => {
    cursor = new Date(cursor.getFullYear(), cursor.getMonth() + 1, 1);
    draw();
});
document.getElementById('today-month').addEventListener('click', () => {
    cursor = new Date();
    cursor.setDate(1);
    draw();
});
draw();
</script>

</body>
</html>

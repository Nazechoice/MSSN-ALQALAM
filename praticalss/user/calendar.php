<?php
require_once __DIR__ . '/bootstrap.php';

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

$activities = $conn->query("SELECT title, created_at, status, event_date, event_time, location FROM activities ORDER BY COALESCE(event_date, DATE(created_at)) DESC, id DESC LIMIT 200");
$calendarEvents = [];
if ($activities) {
    while ($row = $activities->fetch_assoc()) {
        $rawDate = !empty($row['event_date']) ? $row['event_date'] : $row['created_at'];
        $dayKey = date('Y-m-d', strtotime($rawDate));
        if (!isset($calendarEvents[$dayKey])) {
            $calendarEvents[$dayKey] = [];
        }
        $calendarEvents[$dayKey][] = [
            'title' => $row['title'],
            'status' => $row['status'] ?: 'upcoming',
            'time' => $row['event_time'] ?: '',
            'location' => $row['location'] ?: '',
        ];
    }
}

user_page_start('Calendar', 'calendar', 'Plan and track activities with a full monthly calendar view.');
?>
<section class="grid gap-6 xl:grid-cols-[2fr,1fr]">
    <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
            <h2 id="calendar-month" class="text-2xl font-bold text-slate-900"></h2>
            <div class="flex items-center gap-2">
                <button id="prev-month" class="rounded-lg border border-slate-300 px-3 py-2 text-sm hover:bg-slate-50">Previous</button>
                <button id="today-month" class="rounded-lg bg-emerald-600 px-3 py-2 text-sm font-semibold text-white hover:bg-emerald-700">Today</button>
                <button id="next-month" class="rounded-lg border border-slate-300 px-3 py-2 text-sm hover:bg-slate-50">Next</button>
            </div>
        </div>

        <div class="grid grid-cols-7 gap-2 text-center text-xs font-semibold uppercase tracking-wide text-slate-500 mb-2">
            <div>Sun</div><div>Mon</div><div>Tue</div><div>Wed</div><div>Thu</div><div>Fri</div><div>Sat</div>
        </div>
        <div id="calendar-grid" class="grid grid-cols-7 gap-2"></div>
    </article>

    <aside class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <h2 class="text-xl font-bold text-slate-900">Activity Dates</h2>
        <p class="mt-2 text-sm text-slate-600">Highlighted days have at least one posted activity.</p>
        <div id="selected-day-events" class="mt-4 space-y-3 text-sm text-slate-700">
            <div class="rounded-lg bg-slate-100 p-3">Click a date to inspect events.</div>
        </div>
    </aside>
</section>

<script>
const eventMap = <?= json_encode($calendarEvents, JSON_UNESCAPED_SLASHES) ?>;
const monthTitle = document.getElementById('calendar-month');
const grid = document.getElementById('calendar-grid');
const eventsPanel = document.getElementById('selected-day-events');

let cursor = new Date();
cursor.setDate(1);

function pad(n) {
    return String(n).padStart(2, '0');
}

function dayKey(year, month, day) {
    return `${year}-${pad(month + 1)}-${pad(day)}`;
}

function renderEvents(key) {
    const events = eventMap[key] || [];
    if (events.length === 0) {
        eventsPanel.innerHTML = `<div class="rounded-lg bg-slate-100 p-3">No activities on ${key}.</div>`;
        return;
    }
    eventsPanel.innerHTML = events.map((event, idx) =>
        `<div class="rounded-lg border border-slate-200 p-3">
            <div class="text-xs text-slate-500 mb-1">Event ${idx + 1}</div>
            <div class="font-medium">${event.title}</div>
            <div class="text-xs mt-1"><span class="inline-block rounded-full px-2 py-0.5 ${
                event.status === 'ongoing' ? 'bg-amber-100 text-amber-700' : (event.status === 'completed' ? 'bg-emerald-100 text-emerald-700' : 'bg-sky-100 text-sky-700')
            }">${event.status.charAt(0).toUpperCase() + event.status.slice(1)}</span></div>
            <div class="text-xs text-slate-500 mt-1">${key}</div>
            <div class="text-xs text-slate-600 mt-1">${event.time ? ('Time: ' + event.time) : 'Time: TBA'}</div>
            <div class="text-xs text-slate-600">${event.location ? ('Venue: ' + event.location) : 'Venue: TBA'}</div>
        </div>`
    ).join('');
}

function renderCalendar() {
    const year = cursor.getFullYear();
    const month = cursor.getMonth();
    const firstWeekday = new Date(year, month, 1).getDay();
    const daysInMonth = new Date(year, month + 1, 0).getDate();
    const today = new Date();
    const todayKey = dayKey(today.getFullYear(), today.getMonth(), today.getDate());

    monthTitle.textContent = cursor.toLocaleDateString(undefined, { month: 'long', year: 'numeric' });
    grid.innerHTML = '';

    for (let i = 0; i < firstWeekday; i++) {
        const filler = document.createElement('div');
        filler.className = 'h-24 rounded-lg bg-slate-50 border border-slate-100';
        grid.appendChild(filler);
    }

    for (let day = 1; day <= daysInMonth; day++) {
        const key = dayKey(year, month, day);
        const hasEvent = !!eventMap[key];
        const isToday = key === todayKey;

        const cell = document.createElement('button');
        cell.type = 'button';
        cell.className = `h-24 rounded-lg border p-2 text-left transition ${
            isToday ? 'border-emerald-500 bg-emerald-50' : 'border-slate-200 bg-white hover:bg-slate-50'
        }`;
        cell.innerHTML = `
            <div class="flex items-start justify-between">
                <span class="text-sm font-semibold text-slate-900">${day}</span>
                ${hasEvent ? '<span class="inline-block h-2 w-2 rounded-full bg-emerald-600"></span>' : ''}
            </div>
            <div class="mt-2 text-xs text-slate-500">${hasEvent ? eventMap[key].length + ' event(s)' : 'No event'}</div>
        `;
        cell.addEventListener('click', () => renderEvents(key));
        grid.appendChild(cell);
    }
}

document.getElementById('prev-month').addEventListener('click', () => {
    cursor = new Date(cursor.getFullYear(), cursor.getMonth() - 1, 1);
    renderCalendar();
});

document.getElementById('next-month').addEventListener('click', () => {
    cursor = new Date(cursor.getFullYear(), cursor.getMonth() + 1, 1);
    renderCalendar();
});

document.getElementById('today-month').addEventListener('click', () => {
    cursor = new Date();
    cursor.setDate(1);
    renderCalendar();
});

renderCalendar();
</script>
<?php user_page_end(); ?>

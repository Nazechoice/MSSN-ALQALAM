<?php
require_once __DIR__ . '/bootstrap.php';

function safe_count($conn, $table)
{
    $table = preg_replace('/[^a-z_]/i', '', $table);
    $result = $conn->query("SELECT COUNT(*) AS total FROM {$table}");
    if (!$result) {
        return 0;
    }
    $row = $result->fetch_assoc();
    return (int) ($row['total'] ?? 0);
}

function safe_query($conn, $sql)
{
    $result = $conn->query($sql);
    return $result ?: null;
}

$announcementTextColumn = 'content';
$announcementColumnCheck = $conn->query("SHOW COLUMNS FROM announcements LIKE 'content'");
if (!$announcementColumnCheck || $announcementColumnCheck->num_rows === 0) {
    $announcementTextColumn = 'message';
}

$announcementImageColumn = null;
$announcementImageCheck = $conn->query("SHOW COLUMNS FROM announcements LIKE 'image'");
if ($announcementImageCheck && $announcementImageCheck->num_rows > 0) {
    $announcementImageColumn = 'image';
}

$counts = [
    'activities' => safe_count($conn, 'activities'),
    'lectures' => safe_count($conn, 'lectures'),
    'resources' => safe_count($conn, 'resources'),
    'announcements' => safe_count($conn, 'announcements'),
    'notifications' => safe_count($conn, 'notifications'),
];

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

$ramadanSql = "SELECT title, {$announcementTextColumn} AS body, created_at";
if ($announcementImageColumn) {
    $ramadanSql .= ", {$announcementImageColumn} AS image";
}
$ramadanSql .= " FROM announcements
WHERE LOWER(title) LIKE '%ramadan%' OR LOWER({$announcementTextColumn}) LIKE '%ramadan%'
ORDER BY created_at DESC, id DESC LIMIT 1";
$ramadanUpdate = safe_query($conn, $ramadanSql);
$ramadanRow = $ramadanUpdate ? $ramadanUpdate->fetch_assoc() : null;

$latestActivities = safe_query($conn, "SELECT id, title, description, created_at, status, event_date, event_time, location FROM activities ORDER BY COALESCE(event_date, DATE(created_at)) DESC, id DESC LIMIT 5");
$latestAnnouncements = safe_query($conn, "SELECT title, {$announcementTextColumn} AS body, created_at FROM announcements ORDER BY created_at DESC, id DESC LIMIT 4");
$latestLectures = safe_query($conn, "SELECT title, content, created_at FROM lectures ORDER BY created_at DESC, id DESC LIMIT 4");
$latestResources = safe_query($conn, "SELECT title, file, uploaded_at FROM resources ORDER BY uploaded_at DESC, id DESC LIMIT 4");
$latestNotifications = safe_query($conn, "SELECT message, created_at FROM notifications ORDER BY created_at DESC, id DESC LIMIT 4");
$latestPrayer = safe_query($conn, "SELECT fajr, dhuhr, asr, maghrib, isha FROM prayer ORDER BY id DESC LIMIT 1");
$prayerData = $latestPrayer ? $latestPrayer->fetch_assoc() : null;
$statusCounts = ['upcoming' => 0, 'ongoing' => 0, 'completed' => 0];
$statusResult = safe_query($conn, "SELECT status, COUNT(*) AS total FROM activities GROUP BY status");
if ($statusResult) {
    while ($s = $statusResult->fetch_assoc()) {
        $statusKey = $s['status'] ?? 'upcoming';
        if (isset($statusCounts[$statusKey])) {
            $statusCounts[$statusKey] = (int) $s['total'];
        }
    }
}
$dashboardStatusFilter = trim((string) ($_GET['dstatus'] ?? 'all'));
if (!in_array($dashboardStatusFilter, ['all', 'upcoming', 'ongoing', 'completed'], true)) {
    $dashboardStatusFilter = 'all';
}
if ($dashboardStatusFilter !== 'all') {
    $safeStatus = $conn->real_escape_string($dashboardStatusFilter);
    $latestActivities = safe_query($conn, "SELECT id, title, description, created_at, status, event_date, event_time, location FROM activities WHERE status = '{$safeStatus}' ORDER BY COALESCE(event_date, DATE(created_at)) DESC, id DESC LIMIT 5");
}

user_page_start('Dashboard', 'dashboard', 'Central command center for activities, updates, prayer schedule, and learning resources.');
?>

<section class="grid gap-4 md:grid-cols-2 xl:grid-cols-5">
    <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
        <p class="text-xs uppercase tracking-wide text-slate-500">Activities</p>
        <p class="mt-2 text-3xl font-bold text-slate-900"><?= e($counts['activities']) ?></p>
    </div>
    <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
        <p class="text-xs uppercase tracking-wide text-slate-500">Lectures</p>
        <p class="mt-2 text-3xl font-bold text-slate-900"><?= e($counts['lectures']) ?></p>
    </div>
    <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
        <p class="text-xs uppercase tracking-wide text-slate-500">Resources</p>
        <p class="mt-2 text-3xl font-bold text-slate-900"><?= e($counts['resources']) ?></p>
    </div>
    <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
        <p class="text-xs uppercase tracking-wide text-slate-500">Announcements</p>
        <p class="mt-2 text-3xl font-bold text-slate-900"><?= e($counts['announcements']) ?></p>
    </div>
    <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
        <p class="text-xs uppercase tracking-wide text-slate-500">Notifications</p>
        <p class="mt-2 text-3xl font-bold text-slate-900"><?= e($counts['notifications']) ?></p>
    </div>
</section>

<section class="mt-4 grid gap-3 md:grid-cols-3">
    <div class="rounded-xl border border-sky-200 bg-sky-50 p-4 text-sm">
        <p class="text-sky-700 font-semibold">Upcoming</p>
        <p class="text-2xl font-bold text-sky-900 mt-1"><?= e($statusCounts['upcoming']) ?></p>
    </div>
    <div class="rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm">
        <p class="text-amber-700 font-semibold">Ongoing</p>
        <p class="text-2xl font-bold text-amber-900 mt-1"><?= e($statusCounts['ongoing']) ?></p>
    </div>
    <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm">
        <p class="text-emerald-700 font-semibold">Completed</p>
        <p class="text-2xl font-bold text-emerald-900 mt-1"><?= e($statusCounts['completed']) ?></p>
    </div>
</section>

<section class="mt-6 grid gap-6 xl:grid-cols-[2fr,1fr]">
    <article class="relative overflow-hidden rounded-2xl border border-slate-200 bg-slate-900 text-white shadow-sm">
        <?php if ($ramadanRow && !empty($ramadanRow['image'])): ?>
            <img src="../uploads/<?= e($ramadanRow['image']) ?>" alt="Ramadan update" class="absolute inset-0 h-full w-full object-cover opacity-35">
        <?php endif; ?>
        <div class="relative p-6">
            <p class="text-xs uppercase tracking-[0.2em] text-amber-200">Ramadan Update</p>
            <h2 class="mt-2 text-3xl font-bold leading-tight">
                <?= e($ramadanRow['title'] ?? 'Prepare for Ramadan Programs and Announcements') ?>
            </h2>
            <p class="mt-3 max-w-2xl text-sm text-slate-200">
                <?= e(excerpt($ramadanRow['body'] ?? 'Track daily reminders, iftar coordination, and special lecture schedules from the leadership team.', 220)) ?>
            </p>
            <div class="mt-5 flex flex-wrap gap-3">
                <a href="announcements.php" class="rounded-lg bg-amber-500 px-4 py-2 text-sm font-semibold text-slate-900 hover:bg-amber-400">View Ramadan Posts</a>
                <a href="prayer.php" class="rounded-lg border border-slate-400 px-4 py-2 text-sm font-semibold hover:bg-slate-800">Prayer Timetable</a>
            </div>
        </div>
    </article>

    <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <h2 class="text-xl font-bold text-slate-900">Quick Access</h2>
        <div class="mt-4 grid grid-cols-2 gap-3">
            <a href="activities.php" class="rounded-lg border border-slate-200 p-3 text-sm font-semibold hover:bg-slate-50">Activities</a>
            <a href="lectures.php" class="rounded-lg border border-slate-200 p-3 text-sm font-semibold hover:bg-slate-50">Lectures</a>
            <a href="resources.php" class="rounded-lg border border-slate-200 p-3 text-sm font-semibold hover:bg-slate-50">Resources</a>
            <a href="calendar.php" class="rounded-lg border border-slate-200 p-3 text-sm font-semibold hover:bg-slate-50">Calendar</a>
            <a href="notifications.php" class="rounded-lg border border-slate-200 p-3 text-sm font-semibold hover:bg-slate-50">Notifications</a>
            <a href="profile.php" class="rounded-lg border border-slate-200 p-3 text-sm font-semibold hover:bg-slate-50">Profile</a>
        </div>
    </article>
</section>

<section class="mt-6 grid gap-6 xl:grid-cols-3">
    <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <div class="mb-4 flex items-center justify-between">
            <h2 class="text-xl font-bold">Latest Activities</h2>
            <a href="activities.php" class="text-sm font-semibold text-emerald-700">View all</a>
        </div>
        <div class="mb-3 flex flex-wrap gap-2">
            <?php foreach (['all' => 'All', 'upcoming' => 'Upcoming', 'ongoing' => 'Ongoing', 'completed' => 'Completed'] as $key => $label): ?>
                <?php $active = $dashboardStatusFilter === $key; ?>
                <a href="?<?= e(http_build_query(['dstatus' => $key])) ?>" class="rounded-lg px-3 py-1.5 text-xs font-semibold <?= $active ? 'bg-emerald-600 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' ?>"><?= e($label) ?></a>
            <?php endforeach; ?>
        </div>
        <div class="space-y-3">
            <?php if ($latestActivities): ?>
                <?php while ($row = $latestActivities->fetch_assoc()): ?>
                    <?php
                    $status = $row['status'] ?? 'upcoming';
                    $statusClass = 'bg-sky-100 text-sky-700';
                    if ($status === 'ongoing') $statusClass = 'bg-amber-100 text-amber-700';
                    if ($status === 'completed') $statusClass = 'bg-emerald-100 text-emerald-700';
                    ?>
                    <div class="rounded-lg border border-slate-200 p-3">
                        <h3 class="font-semibold text-slate-900"><?= e($row['title']) ?></h3>
                        <span class="mt-2 inline-flex rounded-full px-2 py-0.5 text-xs font-semibold <?= e($statusClass) ?>"><?= e(ucfirst($status)) ?></span>
                        <p class="mt-1 text-sm text-slate-600"><?= e(excerpt($row['description'], 90)) ?></p>
                        <div class="mt-2 text-xs text-slate-500"><?= e(format_app_datetime($row['created_at'])) ?></div>
                        <div class="mt-1 text-xs text-slate-500">Event: <?= e($row['event_date'] ?: 'TBA') ?> <?= e($row['event_time'] ?: '') ?> | <?= e($row['location'] ?: 'Venue TBA') ?></div>
                    </div>
                <?php endwhile; ?>
                <?php if ($latestActivities->num_rows === 0): render_empty_state('No activities available yet.'); endif; ?>
            <?php else: ?>
                <?php render_empty_state('Unable to load activities right now.'); ?>
            <?php endif; ?>
        </div>
    </article>

    <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <div class="mb-4 flex items-center justify-between">
            <h2 class="text-xl font-bold">Announcements</h2>
            <a href="announcements.php" class="text-sm font-semibold text-emerald-700">View all</a>
        </div>
        <div class="space-y-3">
            <?php if ($latestAnnouncements): ?>
                <?php while ($row = $latestAnnouncements->fetch_assoc()): ?>
                    <div class="rounded-lg border border-slate-200 p-3">
                        <h3 class="font-semibold text-slate-900"><?= e($row['title']) ?></h3>
                        <p class="mt-1 text-sm text-slate-600"><?= e(excerpt($row['body'], 90)) ?></p>
                        <div class="mt-2 text-xs text-slate-500"><?= e(format_app_datetime($row['created_at'])) ?></div>
                    </div>
                <?php endwhile; ?>
                <?php if ($latestAnnouncements->num_rows === 0): render_empty_state('No announcements available yet.'); endif; ?>
            <?php else: ?>
                <?php render_empty_state('Unable to load announcements right now.'); ?>
            <?php endif; ?>
        </div>
    </article>

    <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <h2 class="text-xl font-bold">Prayer Snapshot</h2>
        <?php if ($prayerData): ?>
            <div class="mt-4 grid grid-cols-2 gap-3 text-sm">
                <div class="rounded-lg border p-3"><span class="text-slate-500">Fajr</span><div class="font-bold mt-1"><?= e($prayerData['fajr']) ?></div></div>
                <div class="rounded-lg border p-3"><span class="text-slate-500">Dhuhr</span><div class="font-bold mt-1"><?= e($prayerData['dhuhr']) ?></div></div>
                <div class="rounded-lg border p-3"><span class="text-slate-500">Asr</span><div class="font-bold mt-1"><?= e($prayerData['asr']) ?></div></div>
                <div class="rounded-lg border p-3"><span class="text-slate-500">Maghrib</span><div class="font-bold mt-1"><?= e($prayerData['maghrib']) ?></div></div>
                <div class="rounded-lg border p-3 col-span-2"><span class="text-slate-500">Isha</span><div class="font-bold mt-1"><?= e($prayerData['isha']) ?></div></div>
            </div>
        <?php else: ?>
            <div class="mt-4 text-sm text-slate-500">No admin prayer schedule is set yet.</div>
        <?php endif; ?>
        <a href="prayer.php" class="inline-flex mt-4 text-sm font-semibold text-emerald-700">Open full prayer page</a>
    </article>
</section>

<section class="mt-6 grid gap-6 xl:grid-cols-2">
    <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <div class="mb-4 flex items-center justify-between">
            <h2 class="text-xl font-bold">Lecture Highlights</h2>
            <a href="lectures.php" class="text-sm font-semibold text-emerald-700">View all</a>
        </div>
        <div class="space-y-3">
            <?php if ($latestLectures): ?>
                <?php while ($row = $latestLectures->fetch_assoc()): ?>
                    <div class="rounded-lg border border-slate-200 p-3">
                        <h3 class="font-semibold text-slate-900"><?= e($row['title']) ?></h3>
                        <p class="mt-1 text-sm text-slate-600"><?= e(excerpt($row['content'], 140)) ?></p>
                    </div>
                <?php endwhile; ?>
                <?php if ($latestLectures->num_rows === 0): render_empty_state('No lectures posted yet.'); endif; ?>
            <?php else: ?>
                <?php render_empty_state('Unable to load lecture highlights right now.'); ?>
            <?php endif; ?>
        </div>
    </article>

    <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <div class="mb-4 flex items-center justify-between">
            <h2 class="text-xl font-bold">Notifications & Resources</h2>
            <a href="resources.php" class="text-sm font-semibold text-emerald-700">Library</a>
        </div>
        <div class="grid gap-3 md:grid-cols-2">
            <div class="space-y-2">
                <p class="text-xs uppercase tracking-wide text-slate-500">Recent Notifications</p>
                <?php if ($latestNotifications): ?>
                    <?php while ($row = $latestNotifications->fetch_assoc()): ?>
                        <div class="rounded-lg border border-slate-200 p-3 text-sm">
                            <p class="text-slate-700"><?= e(excerpt($row['message'], 70)) ?></p>
                            <p class="mt-1 text-xs text-slate-500"><?= e(format_app_datetime($row['created_at'])) ?></p>
                        </div>
                    <?php endwhile; ?>
                    <?php if ($latestNotifications->num_rows === 0): ?>
                        <div class="rounded-lg bg-slate-100 p-3 text-sm text-slate-500">No notifications yet.</div>
                    <?php endif; ?>
                <?php endif; ?>
            </div>

            <div class="space-y-2">
                <p class="text-xs uppercase tracking-wide text-slate-500">Latest Resources</p>
                <?php if ($latestResources): ?>
                    <?php while ($row = $latestResources->fetch_assoc()): ?>
                        <div class="rounded-lg border border-slate-200 p-3 text-sm">
                            <p class="font-semibold text-slate-800"><?= e($row['title']) ?></p>
                            <a href="../uploads/<?= e($row['file']) ?>" class="mt-1 inline-block text-emerald-700 font-semibold">Download</a>
                        </div>
                    <?php endwhile; ?>
                    <?php if ($latestResources->num_rows === 0): ?>
                        <div class="rounded-lg bg-slate-100 p-3 text-sm text-slate-500">No resources yet.</div>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    </article>
</section>

<?php user_page_end(); ?>

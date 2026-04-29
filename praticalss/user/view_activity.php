<?php
require_once __DIR__ . '/bootstrap.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$stmt = $conn->prepare("SELECT id, title, description, created_at, status, event_date, event_time, location FROM activities WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();

user_page_start('Activity Details', 'activities', 'Review the full details of a selected activity.');

if (!$data) {
    render_empty_state('The activity you requested could not be found.');
    echo '<div class="mt-4"><a href="activities.php" class="text-sm font-semibold text-emerald-700">Back to activities</a></div>';
    user_page_end();
    exit();
}
?>
<article class="mx-auto max-w-3xl rounded-2xl border border-slate-200 bg-white p-8 shadow-sm">
    <?php
    $status = $data['status'] ?? 'upcoming';
    $statusClass = 'bg-sky-100 text-sky-700';
    if ($status === 'ongoing') $statusClass = 'bg-amber-100 text-amber-700';
    if ($status === 'completed') $statusClass = 'bg-emerald-100 text-emerald-700';
    ?>
    <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
        <div>
            <p class="text-sm font-medium uppercase tracking-wide text-emerald-700">Activity</p>
            <h2 class="mt-1 text-3xl font-bold text-slate-900"><?= e($data['title']) ?></h2>
            <span class="mt-3 inline-flex rounded-full px-2.5 py-1 text-xs font-semibold <?= e($statusClass) ?>"><?= e(ucfirst($status)) ?></span>
        </div>
        <div class="text-sm text-slate-500">
            <div>Posted: <?= e(format_app_datetime($data['created_at'])) ?></div>
            <div>Event Date: <?= e($data['event_date'] ?: 'TBA') ?></div>
            <div>Event Time: <?= e($data['event_time'] ?: 'TBA') ?></div>
            <div>Venue: <?= e($data['location'] ?: 'TBA') ?></div>
        </div>
    </div>
    <div class="mt-6 text-sm leading-8 text-slate-700"><?= nl2br(e($data['description'])) ?></div>
    <a href="activities.php" class="mt-8 inline-flex text-sm font-semibold text-emerald-700">Back to activities</a>
</article>
<?php user_page_end(); ?>

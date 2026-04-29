<?php
require_once __DIR__ . '/bootstrap.php';

$q = get_search_query();
$page = get_page_number();
$statusFilter = trim((string) ($_GET['status'] ?? 'all'));
$allowedStatus = ['all', 'upcoming', 'ongoing', 'completed'];
if (!in_array($statusFilter, $allowedStatus, true)) {
    $statusFilter = 'all';
}
$perPage = 8;
$offset = ($page - 1) * $perPage;

$whereParts = [];
$params = [];
$types = '';
if ($q !== '') {
    $whereParts[] = "(title LIKE ? OR description LIKE ?)";
    $like = '%' . $q . '%';
    $params[] = $like;
    $params[] = $like;
    $types = 'ss';
}
if ($statusFilter !== 'all') {
    $whereParts[] = "status = ?";
    $params[] = $statusFilter;
    $types .= 's';
}
$where = '';
if (count($whereParts) > 0) {
    $where = 'WHERE ' . implode(' AND ', $whereParts);
}

$countSql = "SELECT COUNT(*) AS total FROM activities {$where}";
$countStmt = $conn->prepare($countSql);
if ($types !== '') {
    $countStmt->bind_param($types, ...$params);
}
$countStmt->execute();
$totalItems = (int) ($countStmt->get_result()->fetch_assoc()['total'] ?? 0);
$totalPages = max(1, (int) ceil($totalItems / $perPage));
if ($page > $totalPages) {
    $page = $totalPages;
    $offset = ($page - 1) * $perPage;
}

$listSql = "SELECT id, title, description, created_at, status, event_date, event_time, location FROM activities {$where} ORDER BY COALESCE(event_date, created_at) DESC, id DESC LIMIT ? OFFSET ?";
$listStmt = $conn->prepare($listSql);
if ($types !== '') {
    $typesWithPaging = $types . 'ii';
    $paramsWithPaging = $params;
    $paramsWithPaging[] = $perPage;
    $paramsWithPaging[] = $offset;
    $listStmt->bind_param($typesWithPaging, ...$paramsWithPaging);
} else {
    $listStmt->bind_param('ii', $perPage, $offset);
}
$listStmt->execute();
$activities = $listStmt->get_result();

user_page_start('Activities', 'activities', 'All society activities in one place, with search and pagination for easier browsing.');
?>
<form method="GET" class="mb-4 rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
    <div class="mb-3 flex flex-wrap gap-2">
        <?php foreach (['all' => 'All', 'upcoming' => 'Upcoming', 'ongoing' => 'Ongoing', 'completed' => 'Completed'] as $key => $label): ?>
            <?php $active = $statusFilter === $key; ?>
            <a href="?<?= e(http_build_query(['q' => $q, 'status' => $key])) ?>" class="rounded-lg px-3 py-2 text-xs font-semibold <?= $active ? 'bg-emerald-600 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' ?>"><?= e($label) ?></a>
        <?php endforeach; ?>
    </div>
    <div class="flex flex-col gap-3 sm:flex-row">
        <input type="text" name="q" value="<?= e($q) ?>" placeholder="Search activities..." class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
        <input type="hidden" name="status" value="<?= e($statusFilter) ?>">
        <button class="rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white">Search</button>
    </div>
</form>

<section class="space-y-4">
    <?php while ($a = $activities->fetch_assoc()): ?>
        <?php
        $status = $a['status'] ?? 'upcoming';
        $statusClass = 'bg-sky-100 text-sky-700';
        if ($status === 'ongoing') $statusClass = 'bg-amber-100 text-amber-700';
        if ($status === 'completed') $statusClass = 'bg-emerald-100 text-emerald-700';
        ?>
        <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                <div>
                    <h2 class="text-xl font-bold text-slate-900"><?= e($a['title']) ?></h2>
                    <span class="mt-2 inline-flex rounded-full px-2.5 py-1 text-xs font-semibold <?= e($statusClass) ?>"><?= e(ucfirst($status)) ?></span>
                    <p class="mt-3 text-sm leading-7 text-slate-600"><?= nl2br(e($a['description'])) ?></p>
                </div>
                <div class="text-sm text-slate-500 text-right">
                    <div>Posted: <?= e(format_app_datetime($a['created_at'])) ?></div>
                    <div>Event: <?= e($a['event_date'] ?: 'TBA') ?></div>
                    <div>Time: <?= e($a['event_time'] ?: 'TBA') ?></div>
                    <div>Venue: <?= e($a['location'] ?: 'TBA') ?></div>
                </div>
            </div>
            <a href="view_activity.php?id=<?= e($a['id']) ?>" class="mt-4 inline-flex text-sm font-semibold text-emerald-700">View details</a>
        </article>
    <?php endwhile; ?>
    <?php if ($activities->num_rows === 0): render_empty_state('No activities match your search.'); endif; ?>
</section>
<?php render_pagination($page, $totalPages, ['q' => $q, 'status' => $statusFilter]); ?>
<?php user_page_end(); ?>

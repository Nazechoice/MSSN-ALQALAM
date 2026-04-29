<?php
require_once __DIR__ . '/bootstrap.php';

$announcementTextColumn = 'content';
$announcementColumnCheck = $conn->query("SHOW COLUMNS FROM announcements LIKE 'content'");
if (!$announcementColumnCheck || $announcementColumnCheck->num_rows === 0) {
    $announcementTextColumn = 'message';
}

$hasImageColumn = false;
$imageColumnCheck = $conn->query("SHOW COLUMNS FROM announcements LIKE 'image'");
if ($imageColumnCheck && $imageColumnCheck->num_rows > 0) {
    $hasImageColumn = true;
}

$q = get_search_query();
$page = get_page_number();
$perPage = 8;
$offset = ($page - 1) * $perPage;

$where = '';
$params = [];
$types = '';
if ($q !== '') {
    $where = "WHERE title LIKE ? OR {$announcementTextColumn} LIKE ?";
    $like = '%' . $q . '%';
    $params = [$like, $like];
    $types = 'ss';
}

$countSql = "SELECT COUNT(*) AS total FROM announcements {$where}";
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

$selectImagePart = $hasImageColumn ? ', image' : '';
$sql = "SELECT id, title, {$announcementTextColumn} AS body, created_at{$selectImagePart} FROM announcements {$where} ORDER BY created_at DESC, id DESC LIMIT ? OFFSET ?";
$stmt = $conn->prepare($sql);
if ($types !== '') {
    $typesWithPaging = $types . 'ii';
    $paramsWithPaging = $params;
    $paramsWithPaging[] = $perPage;
    $paramsWithPaging[] = $offset;
    $stmt->bind_param($typesWithPaging, ...$paramsWithPaging);
} else {
    $stmt->bind_param('ii', $perPage, $offset);
}
$stmt->execute();
$announcements = $stmt->get_result();

user_page_start('Announcements', 'announcements', 'Read every official announcement shared with members.');
?>
<form method="GET" class="mb-4 rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
    <div class="flex flex-col gap-3 sm:flex-row">
        <input type="text" name="q" value="<?= e($q) ?>" placeholder="Search announcements..." class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
        <button class="rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white">Search</button>
    </div>
</form>
<section class="space-y-4">
    <?php while ($a = $announcements->fetch_assoc()): ?>
        <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="flex flex-col gap-2 sm:flex-row sm:items-start sm:justify-between">
                <h2 class="text-xl font-bold text-slate-900"><?= e($a['title']) ?></h2>
                <div class="text-sm text-slate-500"><?= e(format_app_datetime($a['created_at'])) ?></div>
            </div>
            <div class="mt-4 text-sm leading-7 text-slate-600"><?= nl2br(e($a['body'])) ?></div>
            <?php if ($hasImageColumn && !empty($a['image'])): ?>
                <img src="../uploads/<?= e($a['image']) ?>" alt="Announcement image" class="mt-4 h-56 w-full max-w-2xl object-cover rounded-xl border border-slate-200">
            <?php endif; ?>
        </article>
    <?php endwhile; ?>
    <?php if ($announcements->num_rows === 0): render_empty_state('No announcements match your search.'); endif; ?>
</section>
<?php render_pagination($page, $totalPages, ['q' => $q]); ?>
<?php user_page_end(); ?>

<?php
require_once __DIR__ . '/bootstrap.php';

$q = get_search_query();
$page = get_page_number();
$perPage = 8;
$offset = ($page - 1) * $perPage;

$where = '';
$params = [];
$types = '';
if ($q !== '') {
    $where = "WHERE title LIKE ?";
    $like = '%' . $q . '%';
    $params = [$like];
    $types = 's';
}

$countSql = "SELECT COUNT(*) AS total FROM resources {$where}";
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

$sql = "SELECT title, file, uploaded_at FROM resources {$where} ORDER BY uploaded_at DESC, id DESC LIMIT ? OFFSET ?";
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
$res = $stmt->get_result();

user_page_start('Resources', 'resources', 'Download study materials, documents, and shared files from one organized library.');
?>
<form method="GET" class="mb-4 rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
    <div class="flex flex-col gap-3 sm:flex-row">
        <input type="text" name="q" value="<?= e($q) ?>" placeholder="Search resources..." class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
        <button class="rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white">Search</button>
    </div>
</form>
<section class="grid gap-4 md:grid-cols-2">
    <?php while ($r = $res->fetch_assoc()): ?>
        <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-bold text-slate-900"><?= e($r['title']) ?></h2>
            <div class="mt-2 text-sm text-slate-500"><?= e(format_app_datetime($r['uploaded_at'])) ?></div>
            <a href="../uploads/<?= e($r['file']) ?>" download class="mt-5 inline-flex rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-emerald-700">Download resource</a>
        </article>
    <?php endwhile; ?>
    <?php if ($res->num_rows === 0): render_empty_state('No resources match your search.'); endif; ?>
</section>
<?php render_pagination($page, $totalPages, ['q' => $q]); ?>
<?php user_page_end(); ?>

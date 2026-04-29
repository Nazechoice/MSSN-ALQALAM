<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/db.php';

if (!isset($_SESSION['user'])) {
    header('Location: ../auth/login.php');
    exit();
}

function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function user_page_start($title, $currentPage, $description = '')
{
    $GLOBALS['user_nav_current_page'] = $currentPage;
    $pageDescription = $description !== '' ? $description : $title . ' for your MSSN account.';
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title) ?> - MSSN Portal</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-900">
    <div class="min-h-screen">
        <?php include __DIR__ . '/navbar.php'; ?>
        <main class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
            <header class="mb-6 flex flex-col gap-3 border-b border-slate-200 pb-5 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="text-sm font-medium uppercase tracking-wide text-emerald-700">MSSN Member Portal</p>
                    <h1 class="mt-1 text-3xl font-bold tracking-tight text-slate-900"><?= e($title) ?></h1>
                </div>
                <p class="max-w-2xl text-sm leading-6 text-slate-600"><?= e($pageDescription) ?></p>
            </header>
    <?php
}

function user_page_end()
{
    ?>
        </main>
    </div>
</body>
</html>
    <?php
}

function format_app_datetime($value)
{
    if (empty($value)) {
        return 'Not available';
    }

    $timestamp = strtotime($value);
    if ($timestamp === false) {
        return $value;
    }

    return date('M j, Y g:i A', $timestamp);
}

function excerpt($text, $limit = 140)
{
    $text = trim((string) $text);
    if ($text === '') {
        return '';
    }

    if (function_exists('mb_strlen') && function_exists('mb_substr')) {
        return mb_strlen($text) <= $limit ? $text : mb_substr($text, 0, $limit - 3) . '...';
    }

    return strlen($text) <= $limit ? $text : substr($text, 0, $limit - 3) . '...';
}

function render_empty_state($message)
{
    ?>
    <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-8 text-center text-sm text-slate-500">
        <?= e($message) ?>
    </div>
    <?php
}

function get_page_number($key = 'page')
{
    $raw = $_GET[$key] ?? 1;
    $page = filter_var($raw, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    return $page ?: 1;
}

function get_search_query($key = 'q')
{
    return trim((string) ($_GET[$key] ?? ''));
}

function render_pagination($page, $totalPages, $query = [])
{
    if ($totalPages <= 1) {
        return;
    }

    $buildLink = function ($target) use ($query) {
        $params = $query;
        $params['page'] = $target;
        return '?' . http_build_query($params);
    };
    ?>
    <div class="mt-6 flex flex-wrap items-center gap-2">
        <a href="<?= e($buildLink(max(1, $page - 1))) ?>" class="rounded-lg border border-slate-300 px-3 py-2 text-sm <?= $page === 1 ? 'pointer-events-none opacity-50' : 'hover:bg-slate-50' ?>">Previous</a>
        <span class="text-sm text-slate-600">Page <?= e($page) ?> of <?= e($totalPages) ?></span>
        <a href="<?= e($buildLink(min($totalPages, $page + 1))) ?>" class="rounded-lg border border-slate-300 px-3 py-2 text-sm <?= $page === $totalPages ? 'pointer-events-none opacity-50' : 'hover:bg-slate-50' ?>">Next</a>
    </div>
    <?php
}
?>

<?php
$currentPage = $GLOBALS['user_nav_current_page'] ?? '';
$navItems = [
    'dashboard' => ['label' => 'Home', 'href' => 'dashboard.php'],
    'activities' => ['label' => 'Activities', 'href' => 'activities.php'],
    'lectures' => ['label' => 'Lectures', 'href' => 'lectures.php'],
    'prayer' => ['label' => 'Prayer', 'href' => 'prayer.php'],
    'resources' => ['label' => 'Resources', 'href' => 'resources.php'],
    'notifications' => ['label' => 'Notifications', 'href' => 'notifications.php'],
    'announcements' => ['label' => 'Announcements', 'href' => 'announcements.php'],
    'calendar' => ['label' => 'Calendar', 'href' => 'calendar.php'],
    'profile' => ['label' => 'Profile', 'href' => 'profile.php'],
];
$userName = $_SESSION['user']['name'] ?? 'Member';
?>
<nav class="border-b border-slate-200 bg-white/95 backdrop-blur">
    <div class="mx-auto flex max-w-7xl flex-col gap-4 px-4 py-4 sm:px-6 lg:px-8">
        <div class="flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <div class="text-lg font-bold text-slate-900">MSSN Portal</div>
                <div class="text-sm text-slate-500">Welcome, <?= e($userName) ?></div>
            </div>
            <div class="flex items-center gap-3">
                <a href="profile.php" class="rounded-lg border border-slate-200 px-4 py-2 text-sm font-medium text-slate-700 transition hover:border-emerald-200 hover:text-emerald-700">Account</a>
                <a href="../auth/logout.php" class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white transition hover:bg-slate-700">Logout</a>
            </div>
        </div>
        <div class="flex flex-wrap gap-2">
            <?php foreach ($navItems as $key => $item): ?>
                <?php $isActive = $key === $currentPage; ?>
                <a
                    href="<?= e($item['href']) ?>"
                    class="rounded-lg px-4 py-2 text-sm font-medium transition <?= $isActive ? 'bg-emerald-600 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' ?>"
                >
                    <?= e($item['label']) ?>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</nav>

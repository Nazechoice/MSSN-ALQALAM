<?php
require_once __DIR__ . '/bootstrap.php';

$notifs = $conn->query("SELECT message, created_at FROM notifications ORDER BY created_at DESC, id DESC");

user_page_start('Notifications', 'notifications', 'A running log of messages sent to members from the admin team.');
?>
<section class="space-y-4">
    <?php while ($n = $notifs->fetch_assoc()): ?>
        <article class="rounded-2xl border border-amber-200 bg-amber-50 p-5 shadow-sm">
            <p class="text-sm leading-7 text-amber-950"><?= nl2br(e($n['message'])) ?></p>
            <div class="mt-3 text-sm text-amber-800/80"><?= e(format_app_datetime($n['created_at'])) ?></div>
        </article>
    <?php endwhile; ?>
    <?php if ($notifs->num_rows === 0): render_empty_state('No notifications have been sent yet.'); endif; ?>
</section>
<?php user_page_end(); ?>

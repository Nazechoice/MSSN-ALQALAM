<?php
require_once __DIR__ . '/bootstrap.php';

$prayer = $conn->query("SELECT fajr, dhuhr, asr, maghrib, isha FROM prayer ORDER BY id DESC LIMIT 1");
$prayerData = $prayer ? $prayer->fetch_assoc() : null;
$prayerNames = [
    'fajr' => 'Fajr',
    'dhuhr' => 'Dhuhr',
    'asr' => 'Asr',
    'maghrib' => 'Maghrib',
    'isha' => 'Isha',
];

user_page_start('Prayer Times', 'prayer', 'Compare the timetable set by admin with live prayer times from the Aladhan API for Katsina.');
?>
<section class="grid gap-6 lg:grid-cols-2">
    <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <div class="mb-5">
            <h2 class="text-xl font-bold text-slate-900">Admin timetable</h2>
            <p class="mt-2 text-sm text-slate-500">This reflects the prayer schedule entered by the admin team.</p>
        </div>
        <?php if ($prayerData): ?>
            <div class="grid grid-cols-2 gap-4">
                <?php foreach ($prayerNames as $key => $label): ?>
                    <div class="rounded-xl border border-slate-200 p-4">
                        <div class="text-sm text-slate-500"><?= e($label) ?></div>
                        <div class="mt-2 text-xl font-bold text-slate-900"><?= e($prayerData[$key]) ?></div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <?php render_empty_state('No prayer times have been set by the admin yet.'); ?>
        <?php endif; ?>
    </article>

    <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <div class="mb-5">
            <h2 class="text-xl font-bold text-slate-900">Live API timetable</h2>
            <p class="mt-2 text-sm text-slate-500">Current prayer times loaded from Aladhan for Katsina, Nigeria.</p>
        </div>
        <div id="live-prayer-status" class="rounded-xl bg-slate-100 px-4 py-3 text-sm text-slate-500">Loading live prayer times...</div>
        <div id="live-prayer-grid" class="mt-4 hidden grid-cols-2 gap-4"></div>
    </article>
</section>

<script>
const prayerLabels = {
    Fajr: 'Fajr',
    Dhuhr: 'Dhuhr',
    Asr: 'Asr',
    Maghrib: 'Maghrib',
    Isha: 'Isha'
};

fetch('https://api.aladhan.com/v1/timingsByCity?city=Katsina&country=Nigeria')
    .then((response) => response.json())
    .then((payload) => {
        const timings = payload?.data?.timings;
        if (!timings) {
            throw new Error('Prayer data unavailable');
        }

        const grid = document.getElementById('live-prayer-grid');
        grid.innerHTML = Object.entries(prayerLabels).map(([key, label]) => `
            <div class="rounded-xl border border-slate-200 p-4">
                <div class="text-sm text-slate-500">${label}</div>
                <div class="mt-2 text-xl font-bold text-slate-900">${timings[key] ?? '-'}</div>
            </div>
        `).join('');

        document.getElementById('live-prayer-status').classList.add('hidden');
        grid.classList.remove('hidden');
        grid.classList.add('grid');
    })
    .catch(() => {
        const status = document.getElementById('live-prayer-status');
        status.textContent = 'Live prayer times could not be loaded right now.';
        status.className = 'rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700';
    });
</script>
<?php user_page_end(); ?>

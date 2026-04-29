<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

if (isset($_POST['save'])) {
    $fajr = trim($_POST['fajr'] ?? '');
    $dhuhr = trim($_POST['dhuhr'] ?? '');
    $asr = trim($_POST['asr'] ?? '');
    $maghrib = trim($_POST['maghrib'] ?? '');
    $isha = trim($_POST['isha'] ?? '');

    if ($fajr !== '' && $dhuhr !== '' && $asr !== '' && $maghrib !== '' && $isha !== '') {
        $stmt = $conn->prepare("INSERT INTO prayer (fajr, dhuhr, asr, maghrib, isha) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $fajr, $dhuhr, $asr, $maghrib, $isha);
        $stmt->execute();
    }
}

if (isset($_GET['delete'])) {
    $deleteId = (int) $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM prayer WHERE id=?");
    $stmt->bind_param("i", $deleteId);
    $stmt->execute();
}

$rows = $conn->query("SELECT id, fajr, dhuhr, asr, maghrib, isha FROM prayer ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Prayer Times</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="flex bg-gray-100">

<?php include("../includes/admin_sidebar.php"); ?>

<main class="flex-1 p-6">
    <div class="mb-5 flex items-center justify-between">
        <h1 class="text-2xl font-bold">Prayer Time</h1>
        <a href="dashboard.php" class="text-sm font-semibold text-green-700">Back to Dashboard</a>
    </div>

    <section class="bg-white p-5 rounded-xl shadow mb-6">
        <h2 class="text-lg font-bold mb-3">Add Prayer Time</h2>
        <form method="POST" class="grid grid-cols-1 md:grid-cols-5 gap-3">
            <input name="fajr" placeholder="Fajr" class="border p-2 rounded" required>
            <input name="dhuhr" placeholder="Dhuhr" class="border p-2 rounded" required>
            <input name="asr" placeholder="Asr" class="border p-2 rounded" required>
            <input name="maghrib" placeholder="Maghrib" class="border p-2 rounded" required>
            <input name="isha" placeholder="Isha" class="border p-2 rounded" required>
            <div class="md:col-span-5">
                <button name="save" class="bg-green-700 text-white px-4 py-2 rounded">Save Prayer Time</button>
            </div>
        </form>
    </section>

    <section class="space-y-3">
        <?php if ($rows): ?>
            <?php while ($row = $rows->fetch_assoc()): ?>
                <article class="bg-white p-4 rounded-xl shadow">
                    <div class="grid grid-cols-2 md:grid-cols-5 gap-3 text-sm">
                        <div><strong>Fajr</strong><br><?= htmlspecialchars($row['fajr']) ?></div>
                        <div><strong>Dhuhr</strong><br><?= htmlspecialchars($row['dhuhr']) ?></div>
                        <div><strong>Asr</strong><br><?= htmlspecialchars($row['asr']) ?></div>
                        <div><strong>Maghrib</strong><br><?= htmlspecialchars($row['maghrib']) ?></div>
                        <div><strong>Isha</strong><br><?= htmlspecialchars($row['isha']) ?></div>
                    </div>
                    <div class="mt-3 text-sm space-x-3">
                        <a href="edit_prayer.php?id=<?= (int) $row['id'] ?>" class="text-blue-600 font-semibold">Edit</a>
                        <a href="?delete=<?= (int) $row['id'] ?>" onclick="return confirm('Delete this prayer row?');" class="text-red-600 font-semibold">Delete</a>
                    </div>
                </article>
            <?php endwhile; ?>
            <?php if ($rows->num_rows === 0): ?>
                <div class="bg-white p-6 rounded-xl shadow text-gray-500 text-sm">No prayer time has been set yet.</div>
            <?php endif; ?>
        <?php else: ?>
            <div class="bg-white p-6 rounded-xl shadow text-red-700 text-sm">Unable to load prayer rows.</div>
        <?php endif; ?>
    </section>
</main>

</body>
</html>

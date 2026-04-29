<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

if (isset($_POST['save'])) {
    $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');
    if ($title !== '' && $content !== '') {
        $stmt = $conn->prepare("INSERT INTO lectures (title, content) VALUES (?, ?)");
        $stmt->bind_param("ss", $title, $content);
        $stmt->execute();
    }
}

if (isset($_GET['delete'])) {
    $deleteId = (int) $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM lectures WHERE id=?");
    $stmt->bind_param("i", $deleteId);
    $stmt->execute();
}

$lectures = $conn->query("SELECT id, title, content, created_at FROM lectures ORDER BY created_at DESC, id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Lectures</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="flex bg-gray-100">

<?php include("../includes/admin_sidebar.php"); ?>

<main class="flex-1 p-6">
    <div class="mb-5 flex items-center justify-between">
        <h1 class="text-2xl font-bold">Lectures</h1>
        <a href="dashboard.php" class="text-sm font-semibold text-green-700">Back to Dashboard</a>
    </div>

    <section class="bg-white p-5 rounded-xl shadow mb-6">
        <h2 class="text-lg font-bold mb-3">Add Lecture</h2>
        <form method="POST" class="space-y-3">
            <input name="title" placeholder="Lecture Title" class="border p-2 w-full rounded" required>
            <textarea name="content" placeholder="Lecture details" class="border p-2 w-full rounded min-h-28" required></textarea>
            <button name="save" class="bg-green-700 text-white px-4 py-2 rounded">Add Lecture</button>
        </form>
    </section>

    <section class="space-y-3">
        <?php if ($lectures): ?>
            <?php while ($l = $lectures->fetch_assoc()): ?>
                <article class="bg-white p-4 rounded-xl shadow">
                    <div class="flex items-center justify-between gap-3">
                        <h3 class="font-bold"><?= htmlspecialchars($l['title']) ?></h3>
                        <span class="text-xs text-gray-500"><?= htmlspecialchars($l['created_at']) ?></span>
                    </div>
                    <p class="mt-2 text-sm text-gray-700 whitespace-pre-line"><?= htmlspecialchars($l['content']) ?></p>
                    <div class="mt-3 text-sm space-x-3">
                        <a href="edit_lecture.php?id=<?= (int) $l['id'] ?>" class="text-blue-600 font-semibold">Edit</a>
                        <a href="?delete=<?= (int) $l['id'] ?>" onclick="return confirm('Delete this lecture?');" class="text-red-600 font-semibold">Delete</a>
                    </div>
                </article>
            <?php endwhile; ?>
            <?php if ($lectures->num_rows === 0): ?>
                <div class="bg-white p-6 rounded-xl shadow text-gray-500 text-sm">No lectures yet.</div>
            <?php endif; ?>
        <?php else: ?>
            <div class="bg-white p-6 rounded-xl shadow text-red-700 text-sm">Unable to load lectures right now.</div>
        <?php endif; ?>
    </section>
</main>

</body>
</html>

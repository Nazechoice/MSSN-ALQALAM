<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$stmt = $conn->prepare("SELECT id, title, content FROM lectures WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$lecture = $stmt->get_result()->fetch_assoc();

if (!$lecture) {
    die("Lecture not found.");
}

if (isset($_POST['update'])) {
    $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');
    if ($title !== '' && $content !== '') {
        $update = $conn->prepare("UPDATE lectures SET title=?, content=? WHERE id=?");
        $update->bind_param("ssi", $title, $content, $id);
        $update->execute();
        header("Location: lectures.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Lecture</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center p-4">
<div class="bg-white rounded-xl shadow p-6 w-full max-w-lg">
    <h1 class="text-xl font-bold mb-4">Edit Lecture</h1>
    <form method="POST" class="space-y-3">
        <input name="title" value="<?= htmlspecialchars($lecture['title']) ?>" class="w-full border p-2 rounded" required>
        <textarea name="content" class="w-full border p-2 rounded min-h-28" required><?= htmlspecialchars($lecture['content']) ?></textarea>
        <button name="update" class="w-full bg-blue-600 text-white py-2 rounded">Update Lecture</button>
        <a href="lectures.php" class="block text-center text-sm text-gray-600">Cancel</a>
    </form>
</div>
</body>
</html>

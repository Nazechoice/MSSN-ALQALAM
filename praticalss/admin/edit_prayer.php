<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$stmt = $conn->prepare("SELECT id, fajr, dhuhr, asr, maghrib, isha FROM prayer WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();

if (!$row) {
    die("Prayer record not found.");
}

if (isset($_POST['update'])) {
    $fajr = trim($_POST['fajr'] ?? '');
    $dhuhr = trim($_POST['dhuhr'] ?? '');
    $asr = trim($_POST['asr'] ?? '');
    $maghrib = trim($_POST['maghrib'] ?? '');
    $isha = trim($_POST['isha'] ?? '');

    if ($fajr !== '' && $dhuhr !== '' && $asr !== '' && $maghrib !== '' && $isha !== '') {
        $update = $conn->prepare("UPDATE prayer SET fajr=?, dhuhr=?, asr=?, maghrib=?, isha=? WHERE id=?");
        $update->bind_param("sssssi", $fajr, $dhuhr, $asr, $maghrib, $isha, $id);
        $update->execute();
        header("Location: prayer.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Prayer Time</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center p-4">
<div class="bg-white rounded-xl shadow p-6 w-full max-w-lg">
    <h1 class="text-xl font-bold mb-4">Edit Prayer Time</h1>
    <form method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-3">
        <input name="fajr" value="<?= htmlspecialchars($row['fajr']) ?>" class="border p-2 rounded" required>
        <input name="dhuhr" value="<?= htmlspecialchars($row['dhuhr']) ?>" class="border p-2 rounded" required>
        <input name="asr" value="<?= htmlspecialchars($row['asr']) ?>" class="border p-2 rounded" required>
        <input name="maghrib" value="<?= htmlspecialchars($row['maghrib']) ?>" class="border p-2 rounded" required>
        <input name="isha" value="<?= htmlspecialchars($row['isha']) ?>" class="border p-2 rounded md:col-span-2" required>
        <button name="update" class="md:col-span-2 bg-blue-600 text-white py-2 rounded">Update Prayer Time</button>
        <a href="prayer.php" class="md:col-span-2 text-center text-sm text-gray-600">Cancel</a>
    </form>
</div>
</body>
</html>

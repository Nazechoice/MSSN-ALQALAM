<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

$eventDateCheck = $conn->query("SHOW COLUMNS FROM activities LIKE 'event_date'");
if (!$eventDateCheck || $eventDateCheck->num_rows === 0) {
    $conn->query("ALTER TABLE activities ADD COLUMN event_date DATE NULL AFTER description");
}
$eventTimeCheck = $conn->query("SHOW COLUMNS FROM activities LIKE 'event_time'");
if (!$eventTimeCheck || $eventTimeCheck->num_rows === 0) {
    $conn->query("ALTER TABLE activities ADD COLUMN event_time TIME NULL AFTER event_date");
}
$locationCheck = $conn->query("SHOW COLUMNS FROM activities LIKE 'location'");
if (!$locationCheck || $locationCheck->num_rows === 0) {
    $conn->query("ALTER TABLE activities ADD COLUMN location VARCHAR(255) NULL AFTER event_time");
}
$statusCheck = $conn->query("SHOW COLUMNS FROM activities LIKE 'status'");
if (!$statusCheck || $statusCheck->num_rows === 0) {
    $conn->query("ALTER TABLE activities ADD COLUMN status ENUM('upcoming','ongoing','completed') NOT NULL DEFAULT 'upcoming' AFTER description");
}

if (isset($_POST['add'])) {
    $title = trim($_POST['title'] ?? '');
    $desc = trim($_POST['description'] ?? '');
    $eventDate = trim($_POST['event_date'] ?? '');
    $eventTime = trim($_POST['event_time'] ?? '');
    $location = trim($_POST['location'] ?? '');
    $status = trim($_POST['status'] ?? 'upcoming');
    if (!in_array($status, ['upcoming', 'ongoing', 'completed'], true)) {
        $status = 'upcoming';
    }
    $eventDateValue = $eventDate !== '' ? $eventDate : null;
    $eventTimeValue = $eventTime !== '' ? $eventTime : null;
    $locationValue = $location !== '' ? $location : null;

    if ($title !== '' && $desc !== '') {
        $stmt = $conn->prepare("INSERT INTO activities (title, description, status, event_date, event_time, location) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssss", $title, $desc, $status, $eventDateValue, $eventTimeValue, $locationValue);
        $stmt->execute();
    }
}

if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM activities WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
}

$result = $conn->query("SELECT * FROM activities ORDER BY COALESCE(event_date, DATE(created_at)) DESC, id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Activities</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="flex bg-gray-100">

<?php include("../includes/admin_sidebar.php"); ?>

<div class="flex-1 p-6">
<h1 class="text-2xl font-bold mb-4">Manage Activities</h1>

<form method="POST" class="bg-white p-4 rounded shadow mb-5">
    <input name="title" placeholder="Title" class="w-full border p-2 mb-2" required>
    <textarea name="description" placeholder="Description" class="w-full border p-2 mb-2" required></textarea>
    <input type="date" name="event_date" class="w-full border p-2 mb-2">
    <input type="time" name="event_time" class="w-full border p-2 mb-2">
    <input name="location" placeholder="Venue / Location" class="w-full border p-2 mb-2">
    <select name="status" class="w-full border p-2 mb-2">
        <option value="upcoming">Upcoming</option>
        <option value="ongoing">Ongoing</option>
        <option value="completed">Completed</option>
    </select>
    <button name="add" class="bg-green-600 text-white px-4 py-2 rounded">Add Activity</button>
</form>

<?php while($row = $result->fetch_assoc()): ?>
    <div class="bg-white p-4 rounded shadow flex justify-between items-center mb-3">
        <div>
            <h2 class="font-bold"><?= htmlspecialchars($row['title']) ?></h2>
            <p><?= nl2br(htmlspecialchars($row['description'])) ?></p>
            <small>Status: <?= htmlspecialchars(ucfirst($row['status'] ?? 'upcoming')) ?></small><br>
            <small>Event Date: <?= htmlspecialchars($row['event_date'] ?: 'TBA') ?></small><br>
            <small>Event Time: <?= htmlspecialchars($row['event_time'] ?: 'TBA') ?></small><br>
            <small>Location: <?= htmlspecialchars($row['location'] ?: 'TBA') ?></small><br>
            <small>Posted: <?= htmlspecialchars($row['created_at'] ?? 'No date') ?></small>
        </div>

        <div class="space-x-3">
            <a href="edit_activity.php?id=<?= $row['id'] ?>" class="text-blue-600">Edit</a>
            <a href="?delete=<?= $row['id'] ?>" onclick="return confirm('Delete this activity?');" class="text-red-600 font-semibold">Delete</a>
        </div>
    </div>
<?php endwhile; ?>

</div>

</body>
</html>

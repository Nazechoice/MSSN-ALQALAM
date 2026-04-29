<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include("../config/db.php");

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

// 🔐 ADMIN PROTECTION
if(!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin'){
    header("Location: ../auth/login.php");
    exit();
}

// ❗ CHECK ID
if(!isset($_GET['id'])){
    die("No activity selected!");
}

$id = $_GET['id'];

// 📥 FETCH ACTIVITY
$stmt = $conn->prepare("SELECT * FROM activities WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();

// ❗ IF NOT FOUND
if(!$data){
    die("Activity not found!");
}

// ✏️ UPDATE ACTIVITY
if(isset($_POST['update'])){
    $title = $_POST['title'];
    $description = $_POST['description'];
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

    $stmt = $conn->prepare("UPDATE activities SET title=?, description=?, status=?, event_date=?, event_time=?, location=? WHERE id=?");
    $stmt->bind_param("ssssssi", $title, $description, $status, $eventDateValue, $eventTimeValue, $locationValue, $id);
    $stmt->execute();

    header("Location: activities.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Activity</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 flex items-center justify-center min-h-screen">

<div class="bg-white p-6 rounded-xl shadow-lg w-full max-w-md">

<h2 class="text-xl font-bold mb-4 text-green-700">Edit Activity</h2>

<form method="POST" class="space-y-4">

<input 
    type="text" 
    name="title" 
    value="<?= $data['title'] ?>" 
    required
    class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-green-500"
>

<textarea 
    name="description" 
    required
    class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-green-500"
><?= $data['description'] ?></textarea>

<input
    type="date"
    name="event_date"
    value="<?= htmlspecialchars($data['event_date'] ?? '') ?>"
    class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-green-500"
>

<input
    type="time"
    name="event_time"
    value="<?= htmlspecialchars($data['event_time'] ?? '') ?>"
    class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-green-500"
>

<input
    type="text"
    name="location"
    value="<?= htmlspecialchars($data['location'] ?? '') ?>"
    placeholder="Venue / Location"
    class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-green-500"
>

<select name="status" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-green-500">
    <option value="upcoming" <?= (($data['status'] ?? 'upcoming') === 'upcoming') ? 'selected' : '' ?>>Upcoming</option>
    <option value="ongoing" <?= (($data['status'] ?? '') === 'ongoing') ? 'selected' : '' ?>>Ongoing</option>
    <option value="completed" <?= (($data['status'] ?? '') === 'completed') ? 'selected' : '' ?>>Completed</option>
</select>

<button 
    name="update"
    class="w-full bg-green-700 text-white py-2 rounded-lg hover:bg-green-800">
    Update Activity
</button>

</form>

</div>

</body>
</html>

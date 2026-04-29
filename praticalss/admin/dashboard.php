<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include("../config/db.php");

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

if (isset($_POST['send'])) {
    $msg = trim($_POST['message'] ?? '');
    if ($msg !== '') {
        $stmt = $conn->prepare("INSERT INTO notifications (message) VALUES (?)");
        $stmt->bind_param("s", $msg);
        $stmt->execute();
    }
}

$users = $conn->query("SELECT COUNT(*) as total FROM users")->fetch_assoc()['total'];
$activities = $conn->query("SELECT COUNT(*) as total FROM activities")->fetch_assoc()['total'];
$announcements = $conn->query("SELECT COUNT(*) as total FROM announcements")->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="flex bg-gray-100">

<?php include("../includes/admin_sidebar.php"); ?>

<div class="flex-1 flex flex-col">
    <div class="bg-white shadow p-4 flex justify-between items-center">
        <h1 class="text-xl font-bold">Admin Dashboard</h1>
        <div>
            <span class="mr-4"><?= htmlspecialchars($_SESSION['user']['name']); ?></span>
            <a href="../auth/logout.php" class="text-red-600">Logout</a>
        </div>
    </div>

    <div class="p-6">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white p-5 rounded-xl shadow hover:shadow-lg">
                <h2 class="text-gray-500">Total Users</h2>
                <p class="text-3xl font-bold text-green-700"><?= $users ?></p>
            </div>

            <div class="bg-white p-5 rounded-xl shadow hover:shadow-lg">
                <h2 class="text-gray-500">Activities</h2>
                <p class="text-3xl font-bold text-blue-600"><?= $activities ?></p>
            </div>

            <div class="bg-white p-5 rounded-xl shadow hover:shadow-lg">
                <h2 class="text-gray-500">Announcements</h2>
                <p class="text-3xl font-bold text-purple-600"><?= $announcements ?></p>
            </div>
        </div>

        <div class="mt-6 grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-4">
            <a href="activities.php" class="bg-white p-4 rounded-xl shadow hover:shadow-md border border-gray-100">
                <p class="text-xs uppercase tracking-wide text-gray-500">Create</p>
                <p class="mt-1 font-bold text-gray-900">Add Activity</p>
            </a>
            <a href="announcements.php" class="bg-white p-4 rounded-xl shadow hover:shadow-md border border-gray-100">
                <p class="text-xs uppercase tracking-wide text-gray-500">Create</p>
                <p class="mt-1 font-bold text-gray-900">Add Announcement</p>
            </a>
            <a href="lectures.php" class="bg-white p-4 rounded-xl shadow hover:shadow-md border border-gray-100">
                <p class="text-xs uppercase tracking-wide text-gray-500">Create</p>
                <p class="mt-1 font-bold text-gray-900">Add Lecture</p>
            </a>
            <a href="prayer.php" class="bg-white p-4 rounded-xl shadow hover:shadow-md border border-gray-100">
                <p class="text-xs uppercase tracking-wide text-gray-500">Create</p>
                <p class="mt-1 font-bold text-gray-900">Add Prayer Time</p>
            </a>
        </div>

        <div class="mt-6 rounded-xl bg-amber-50 border border-amber-200 p-5">
            <p class="text-xs uppercase tracking-wide text-amber-800">Ramadan</p>
            <h2 class="text-xl font-bold text-amber-900 mt-1">Ramadan Update Card</h2>
            <p class="text-sm text-amber-900/80 mt-2">Use announcements to post daily Ramadan reminders, iftar notices, and lecture schedules for members.</p>
            <a href="announcements.php" class="inline-flex mt-4 rounded-lg bg-amber-600 px-4 py-2 text-sm font-semibold text-white hover:bg-amber-700">Post Ramadan Update</a>
        </div>

        <form method="POST" class="mt-6 bg-white p-4 rounded-xl shadow max-w-2xl">
            <label class="block text-sm font-medium mb-2">Send notification</label>
            <textarea name="message" class="border p-2 w-full rounded" rows="4"></textarea>
            <button name="send" class="mt-3 bg-green-700 text-white px-4 py-2 rounded">Send Notification</button>
        </form>
    </div>

</div>

</body>
</html>

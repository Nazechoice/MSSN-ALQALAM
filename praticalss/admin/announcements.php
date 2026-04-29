<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

if (!is_dir("../uploads")) {
    mkdir("../uploads", 0777, true);
}

$announcementTextColumn = 'content';
$announcementColumnCheck = $conn->query("SHOW COLUMNS FROM announcements LIKE 'content'");
if (!$announcementColumnCheck || $announcementColumnCheck->num_rows === 0) {
    $announcementTextColumn = 'message';
}

$announcementImageColumn = 'image';
$announcementImageCheck = $conn->query("SHOW COLUMNS FROM announcements LIKE 'image'");
if (!$announcementImageCheck || $announcementImageCheck->num_rows === 0) {
    $conn->query("ALTER TABLE announcements ADD COLUMN image VARCHAR(255) NULL AFTER {$announcementTextColumn}");
}

if (isset($_POST['post'])) {
    $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['message'] ?? '');
    $imageName = null;

    if (!empty($_FILES['image']['name']) && ($_FILES['image']['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_OK) {
        $tmpName = $_FILES['image']['tmp_name'];
        $original = basename($_FILES['image']['name']);
        $ext = strtolower(pathinfo($original, PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];
        if (in_array($ext, $allowed, true)) {
            $imageName = 'ann_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
            move_uploaded_file($tmpName, "../uploads/" . $imageName);
        }
    }

    if ($title !== '' && $content !== '') {
        $stmt = $conn->prepare("INSERT INTO announcements (title, {$announcementTextColumn}, image) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $title, $content, $imageName);
        $stmt->execute();
    }
}

if (isset($_POST['delete_id'])) {
    $deleteId = (int) $_POST['delete_id'];
    $find = $conn->prepare("SELECT image FROM announcements WHERE id=?");
    $find->bind_param("i", $deleteId);
    $find->execute();
    $record = $find->get_result()->fetch_assoc();

    $stmt = $conn->prepare("DELETE FROM announcements WHERE id=?");
    $stmt->bind_param("i", $deleteId);
    $stmt->execute();

    if (!empty($record['image'])) {
        $imagePath = "../uploads/" . $record['image'];
        if (is_file($imagePath)) {
            unlink($imagePath);
        }
    }
}

$data = $conn->query("SELECT id, title, {$announcementTextColumn} AS body, image, created_at FROM announcements ORDER BY created_at DESC, id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Announcements</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="flex bg-gray-100">
<?php include("../includes/admin_sidebar.php"); ?>

<main class="flex-1 p-6">
    <h1 class="text-2xl font-bold mb-4">Announcements</h1>

    <form method="POST" enctype="multipart/form-data" class="bg-white p-4 rounded-xl shadow mb-5 space-y-3">
        <input name="title" placeholder="Title" class="w-full border p-2 rounded" required>
        <textarea name="message" placeholder="Message" class="w-full border p-2 rounded min-h-28" required></textarea>
        <div>
            <label class="block text-sm font-medium mb-1">Optional image (Ramadan cards, events)</label>
            <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp" class="w-full text-sm">
        </div>
        <button name="post" class="bg-blue-600 text-white px-4 py-2 rounded">Post Announcement</button>
    </form>

    <section class="space-y-3">
        <?php if ($data): ?>
            <?php while ($row = $data->fetch_assoc()): ?>
                <article class="bg-white p-4 rounded-xl shadow">
                    <div class="flex flex-col gap-3 md:flex-row md:justify-between">
                        <div class="flex-1">
                            <h2 class="font-bold text-lg"><?= htmlspecialchars($row['title']) ?></h2>
                            <p class="mt-2 text-sm text-gray-700 whitespace-pre-line"><?= htmlspecialchars($row['body']) ?></p>
                            <?php if (!empty($row['image'])): ?>
                                <img src="../uploads/<?= htmlspecialchars($row['image']) ?>" alt="Announcement image" class="mt-3 h-44 w-full max-w-md object-cover rounded-lg border">
                            <?php endif; ?>
                            <p class="mt-2 text-xs text-gray-500"><?= htmlspecialchars($row['created_at']) ?></p>
                        </div>

                        <div class="flex gap-3 text-sm">
                            <a href="edit_announcement.php?id=<?= (int) $row['id'] ?>" class="text-blue-600 font-semibold">Edit</a>
                            <form method="POST" onsubmit="return confirm('Delete this announcement?');">
                                <input type="hidden" name="delete_id" value="<?= (int) $row['id'] ?>">
                                <button type="submit" class="text-red-600 font-semibold">Delete</button>
                            </form>
                        </div>
                    </div>
                </article>
            <?php endwhile; ?>
            <?php if ($data->num_rows === 0): ?>
                <div class="bg-white p-6 rounded-xl shadow text-sm text-gray-500">No announcements posted yet.</div>
            <?php endif; ?>
        <?php else: ?>
            <div class="bg-white p-6 rounded-xl shadow text-sm text-red-700">Announcements could not be loaded right now.</div>
        <?php endif; ?>
    </section>
</main>
</body>
</html>

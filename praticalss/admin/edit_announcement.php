<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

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

$announcementImageCheck = $conn->query("SHOW COLUMNS FROM announcements LIKE 'image'");
if (!$announcementImageCheck || $announcementImageCheck->num_rows === 0) {
    $conn->query("ALTER TABLE announcements ADD COLUMN image VARCHAR(255) NULL AFTER {$announcementTextColumn}");
}

if (!isset($_GET['id'])) {
    die("No announcement ID.");
}

$id = (int) $_GET['id'];

$stmt = $conn->prepare("SELECT id, title, {$announcementTextColumn} AS body, image FROM announcements WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();

if (!$data) {
    die("Announcement not found.");
}

if (isset($_POST['update'])) {
    $title = trim($_POST['title'] ?? '');
    $msg = trim($_POST['message'] ?? '');
    $imageName = $data['image'];

    if (!empty($_POST['remove_image']) && !empty($imageName)) {
        $existingPath = "../uploads/" . $imageName;
        if (is_file($existingPath)) {
            unlink($existingPath);
        }
        $imageName = null;
    }

    if (!empty($_FILES['image']['name']) && ($_FILES['image']['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_OK) {
        $tmpName = $_FILES['image']['tmp_name'];
        $original = basename($_FILES['image']['name']);
        $ext = strtolower(pathinfo($original, PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];

        if (in_array($ext, $allowed, true)) {
            if (!empty($imageName)) {
                $oldPath = "../uploads/" . $imageName;
                if (is_file($oldPath)) {
                    unlink($oldPath);
                }
            }
            $imageName = 'ann_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
            move_uploaded_file($tmpName, "../uploads/" . $imageName);
        }
    }

    $update = $conn->prepare("UPDATE announcements SET title=?, {$announcementTextColumn}=?, image=? WHERE id=?");
    $update->bind_param("sssi", $title, $msg, $imageName, $id);
    $update->execute();

    header("Location: announcements.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Announcement</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen p-4">

<div class="bg-white p-6 rounded-xl shadow w-full max-w-lg">
    <h2 class="text-xl font-bold mb-4">Edit Announcement</h2>
    <form method="POST" enctype="multipart/form-data" class="space-y-3">
        <input name="title" value="<?= htmlspecialchars($data['title']) ?>" class="w-full border p-2 rounded" required>
        <textarea name="message" class="w-full border p-2 rounded min-h-28" required><?= htmlspecialchars($data['body']) ?></textarea>

        <?php if (!empty($data['image'])): ?>
            <img src="../uploads/<?= htmlspecialchars($data['image']) ?>" alt="Announcement image" class="h-40 w-full object-cover rounded border">
            <label class="inline-flex items-center gap-2 text-sm">
                <input type="checkbox" name="remove_image" value="1">
                Remove current image
            </label>
        <?php endif; ?>

        <div>
            <label class="block text-sm font-medium mb-1">Replace image</label>
            <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp" class="w-full text-sm">
        </div>

        <button name="update" class="bg-blue-600 text-white w-full py-2 rounded">Update Announcement</button>
        <a href="announcements.php" class="block text-center text-sm text-gray-600">Cancel</a>
    </form>
</div>

</body>
</html>

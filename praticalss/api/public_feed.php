<?php
header('Content-Type: application/json');

require_once __DIR__ . '/../config/db.php';

$type = $_GET['type'] ?? '';
$items = [];

if ($type === 'announcements') {
    $announcementTextColumn = 'content';
    $announcementColumnCheck = $conn->query("SHOW COLUMNS FROM announcements LIKE 'content'");
    if (!$announcementColumnCheck || $announcementColumnCheck->num_rows === 0) {
        $announcementTextColumn = 'message';
    }

    $result = $conn->query("SELECT title, {$announcementTextColumn} AS body, created_at FROM announcements ORDER BY created_at DESC, id DESC LIMIT 6");

    while ($row = $result->fetch_assoc()) {
        $items[] = [
            'title' => $row['title'],
            'content' => $row['body'],
            'date' => date('M j, Y', strtotime($row['created_at'])),
        ];
    }
} elseif ($type === 'activities') {
    $result = $conn->query("SELECT title, description, created_at FROM activities ORDER BY created_at DESC, id DESC LIMIT 6");

    while ($row = $result->fetch_assoc()) {
        $items[] = [
            'title' => $row['title'],
            'description' => $row['description'],
            'date' => date('M j, Y', strtotime($row['created_at'])),
        ];
    }
} else {
    http_response_code(400);
    echo json_encode(['error' => 'Unsupported feed type']);
    exit();
}

echo json_encode(['items' => $items]);
?>

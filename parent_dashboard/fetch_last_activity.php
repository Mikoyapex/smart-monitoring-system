<?php
session_start();
require_once '../includes/config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'parent') {
    http_response_code(403);
    echo "Unauthorized";
    exit();
}

$parent_id = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT message, date FROM notifications WHERE parent_id = ? ORDER BY date DESC LIMIT 1");
$stmt->bind_param("i", $parent_id);
$stmt->execute();
$stmt->bind_result($lastMessage, $lastDate);
$stmt->fetch();
$stmt->close();

if ($lastMessage) {
    echo "<p>" . htmlspecialchars($lastMessage) . "</p>";
    echo "<small style='color: gray;'>" . date("F j, Y, g:i A", strtotime($lastDate)) . "</small>";
} else {
    echo "<p>No recent activity yet.</p>";
}
?>

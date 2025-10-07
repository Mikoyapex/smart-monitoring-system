<?php
session_start();

// Ensure the user is logged in and is a parent
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'parent') {
    header("Location: ../login/login.html");
    exit();
}

$parentName = $_SESSION['name'] ?? 'Parent';

// Include database configuration
require_once '../includes/config.php';  // Adjust the path if necessary

// Get parent_id from session
$parent_id = $_SESSION['user_id'];

// Fetch notifications for the parent
$stmt = $conn->prepare("SELECT * FROM notifications WHERE parent_id = ? ORDER BY id DESC");  // Adjusted column name
$stmt->bind_param("i", $parent_id);
$stmt->execute();
$result = $stmt->get_result();

// Store notifications in an array
$notifications = [];
while ($row = $result->fetch_assoc()) {
    $notifications[] = $row;
}
$stmt->close();

// Mark notification as read if clicked
if (isset($_GET['mark_read'])) {
    $notification_id = $_GET['mark_read'];

    // Update notification status to "read"
    $stmt = $conn->prepare("UPDATE notifications SET is_read = 1 WHERE id = ?");  // Adjusted column name
    $stmt->bind_param("i", $notification_id);
    $stmt->execute();
    $stmt->close();

    // Redirect to prevent form resubmission
    header("Location: notifications.php");
    exit();
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Parent Notifications - Smart Monitoring System</title>
  <style>
    body {
      font-family: Arial, sans-serif;
    }

    .notifications ul {
        list-style-type: none;
        padding: 0;
    }

    .notifications li {
        padding: 10px;
        border-bottom: 1px solid #ddd;
        cursor: pointer;
        transition: background-color 0.3s ease;
    }

    .notifications li.unread {
        background-color: #e9f7ff; /* Highlight unread notifications */
    }

    .notifications li.read {
        background-color: #f1f1f1; /* Light grey for read notifications */
    }

    .notifications li:hover {
        background-color: #f7f7f7; /* Subtle hover effect */
    }

    .notifications .time {
        font-size: 12px;
        color: #888;
        float: right;
    }

    .sidebar {
      width: 250px;
      background-color: #2c3e50;
      color: #fff;
      padding: 20px;
    }

    .sidebar-links a {
      display: block;
      color: #ecf0f1;
      padding: 10px;
      margin-bottom: 10px;
      text-decoration: none;
      border-radius: 4px;
      transition: background 0.3s;
    }

    .sidebar-links a:hover {
      background-color: #34495e;
    }

    .main-content {
      margin-left: 270px;
      padding: 30px;
    }

    .header h1 {
      font-size: 32px;
      margin-bottom: 10px;
    }
  </style>
</head>
<body>

  <div class="container">
    <!-- Sidebar -->
    <aside class="sidebar">
      <h2>Parent Panel</h2>
      <nav class="sidebar-links">
        <a href="parent_dashboard.php">Dashboard</a>
        <a href="#">My Child</a>
        <a href="attendance_history.php">Attendance</a>
        <a href="notifications.php">Notifications</a>
        <a href="#">Reports</a>
        <a href="#">Settings</a>
        <a href="../login/logout.php" class="logout">Logout</a>
      </nav>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
      <header class="header">
        <h1>Notifications</h1>
        <p>Here are the notifications from the staff and admin.</p>
      </header>

      <section class="notifications">
        <ul>
            <?php if (count($notifications) > 0): ?>
                <?php foreach ($notifications as $notification): ?>
                    <li class="<?= $notification['is_read'] ? 'read' : 'unread' ?>">
                    <span><?= htmlspecialchars($notification['message']) ?></span>
                            <span><?= htmlspecialchars($notification['message']) ?></span>
                        </a>
                        <span class="time"><?= htmlspecialchars($notification['date']) ?></span>
                    </li>
                <?php endforeach; ?>
            <?php else: ?>
                <li>No new notifications.</li>
            <?php endif; ?>
        </ul>
      </section>
    </main>
  </div>

</body>
</html>

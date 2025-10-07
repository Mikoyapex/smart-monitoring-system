<?php
session_start();

// Check if user is logged in and is a parent
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'parent') {
    header("Location: ../login/login.php");
    exit;
}

include('../includes/config.php');

$parent_id = $_SESSION['user_id'];

// Fetch children assigned to this parent
$sql = "SELECT student_id, name, grade, section, qr_code_path, created_at 
        FROM students 
        WHERE parent_id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $parent_id);
$stmt->execute();
$result = $stmt->get_result();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>My Children</title>
    <link rel="stylesheet" href="../assets/css/dashboard.css" />
</head>
<body>
    <div class="container">
        <!-- Sidebar -->
        <aside class="sidebar">
            <h2>Parent Panel</h2>
            <nav class="sidebar-links">
                <a href="parent_dashboard.php">Dashboard</a>
                <a href="my_children.php" class="active">My Children</a>
                <a href="profile.php">Profile</a>
                <a href="../login/logout.php">Logout</a>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <h2>My Children</h2>

            <?php if ($result->num_rows > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Grade</th>
                            <th>Section</th>
                            <th>QR Code</th>
                            <th>Registered On</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($child = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?= htmlspecialchars($child['student_id']) ?></td>
                                <td><?= htmlspecialchars($child['name']) ?></td>
                                <td><?= htmlspecialchars($child['grade']) ?></td>
                                <td><?= htmlspecialchars($child['section']) ?></td>
                                <td><img src="../qr/<?= htmlspecialchars(basename($child['qr_code_path'])) ?>" alt="QR Code" width="50"></td>
                                <td><?= date("F j, Y", strtotime($child['created_at'])) ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p>You have no children assigned yet.</p>
            <?php endif; ?>
        </main>
    </div>
</body>
</html>

<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login/login.html");
    exit;
}

include('../includes/config.php');

// Get the parent ID from the URL
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "Invalid parent ID.";
    exit;
}

$parent_id = $_GET['id'];

// Fetch parent info
$sql_parent = "SELECT * FROM users WHERE id = $parent_id AND role = 'parent'";
$result_parent = mysqli_query($conn, $sql_parent);

if (mysqli_num_rows($result_parent) == 0) {
    echo "Parent not found.";
    exit;
}

$parent = mysqli_fetch_assoc($result_parent);

// Fetch children
$sql_students = "SELECT * FROM students WHERE parent_id = $parent_id";
$result_students = mysqli_query($conn, $sql_students);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Parent Details</title>
    <link rel="stylesheet" href="../assets/css/dashboard.css">
    <style>
        .main-content {
            padding: 20px;
        }
        .parent-info {
            margin-bottom: 30px;
        }
        .parent-info h3 {
            margin-bottom: 10px;
        }
        .student-table {
            width: 100%;
            border-collapse: collapse;
            background-color: #fff;
        }
        .student-table th, .student-table td {
            padding: 12px;
            border: 1px solid #ddd;
        }
        .student-table th {
            background-color: #009879;
            color: #fff;
        }
    </style>
</head>
<body>
    <div class="container">
        <aside class="sidebar">
            <h2>Admin Panel</h2>
            <nav class="sidebar-links">
                <a href="admin_dashboard.php">Dashboard</a>
                <a href="manage_users.php">Manage Users</a>
                <a href="add_student.php">Add Student</a>
                <a href="view_students.php">View Students</a> 
                <a href="view_parents.php">View Parents</a>
                <a href="../login/logout.php" class="logout">Logout</a>
            </nav>
        </aside>

        <main class="main-content">
            <h2>Parent Details</h2>

            <div class="parent-info">
                <h3>Parent Information</h3>
                <p><strong>Name:</strong> <?= htmlspecialchars($parent['name']) ?></p>
                <p><strong>Email:</strong> <?= htmlspecialchars($parent['email']) ?></p>
                <p><strong>Phone:</strong> <?= htmlspecialchars($parent['phone']) ?></p>
            </div>

            <div class="children-info">
                <h3>Children</h3>
                <?php if (mysqli_num_rows($result_students) > 0): ?>
                    <table class="student-table">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Grade</th>
                                <th>Section</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($student = mysqli_fetch_assoc($result_students)): ?>
                                <tr>
                                    <td><?= htmlspecialchars($student['name']) ?></td>
                                    <td><?= htmlspecialchars($student['grade']) ?></td>
                                    <td><?= htmlspecialchars($student['section']) ?></td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p>No children assigned.</p>
                <?php endif; ?>
            </div>
        </main>
    </div>
</body>
</html>

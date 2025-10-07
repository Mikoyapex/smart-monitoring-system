<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login/login.html");
    exit;
}

include('../includes/config.php');

// Handle search query if submitted
$search = "";
if (isset($_GET['search'])) {
    $search = $_GET['search'];
    $sql = "SELECT students.student_id, students.name, students.grade, students.section, students.parent_id, 
                   users.name AS parent_name, students.qr_code_path, students.created_at
            FROM students 
            LEFT JOIN users ON students.parent_id = users.id
            WHERE students.name LIKE '%$search%' 
               OR students.grade LIKE '%$search%' 
               OR students.section LIKE '%$search%'";
} else {
    $sql = "SELECT students.student_id, students.name, students.grade, students.section, students.parent_id, 
                   users.name AS parent_name, students.qr_code_path, students.created_at
            FROM students 
            LEFT JOIN users ON students.parent_id = users.id";
}


$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Students</title>
    <link rel="stylesheet" href="../assets/css/dashboard.css">
    <style>
        .main-content {
            padding: 20px;
        }

        h2 {
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background-color: white;
        }

        th, td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        th {
            background-color: #009879;
            color: #fff;
        }

        tr:nth-child(even) {
            background-color: #f3f3f3;
        }

        tr:hover {
            background-color: #f1f1f1;
        }

        .action-btn {
            padding: 6px 12px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        .action-btn:hover {
            background-color: #0056b3;
        }

        .delete-btn {
            padding: 6px 12px;
            background-color: #dc3545;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        .delete-btn:hover {
            background-color: #c82333;
        }

        .search-container {
            margin-bottom: 20px;
        }

        .search-input {
            padding: 8px;
            width: 250px;
            border-radius: 4px;
            border: 1px solid #ddd;
        }

        .search-btn {
            padding: 8px 12px;
            background-color: #007bff;
            color: white;
            border: none;
            cursor: pointer;
            border-radius: 4px;
        }

        .search-btn:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Sidebar -->
        <aside class="sidebar">
            <h2>Admin Panel</h2>
            <nav class="sidebar-links">
                <a href="admin_dashboard.php">Dashboard</a>
                <a href="manage_users.php">Manage Users</a>
                <a href="add_student.php">Add Student</a>
                <a href="view_students.php">View Students</a> <!-- New link -->
                <a href="view_parents.php">View Parents</a> <!-- New link -->
                <a href="#">Reports</a>
                <a href="#">Settings</a>
                  <a href="../logout.php" class="logout">Logout</a>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <h2>View Students</h2>

            <!-- Search Bar -->
            <div class="search-container">
                <form method="GET">
                    <input type="text" name="search" class="search-input" value="<?= $search ?>" placeholder="Search by Name, Grade or Section">
                    <button type="submit" class="search-btn">Search</button>
                </form>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Grade</th>
                        <th>Section</th>
                        <th>Parent</th>
                        <th>QR Code</th>
                        <th>Time Created</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
    <?php if (mysqli_num_rows($result) > 0): ?>
        <?php while ($row = mysqli_fetch_assoc($result)): ?>
            <tr>
                <td><?= $row['student_id'];?></td>
                <td><?= $row['name'] ?></td>
                <td><?= $row['grade'] ?></td>
                <td><?= $row['section'] ?></td>
                <td><?= $row['parent_name'] ? $row['parent_name'] : 'No Parent Assigned' ?></td>
                <td><img src="../qr/<?= basename($row['qr_code_path']) ?>" alt="QR Code" width="50" height="50"></td>
                <td><?= date("F j, Y g:i A", strtotime($row['created_at'])) ?></td> <!-- Nicely formatted date -->
                <td>
                    <a href="edit_student.php?student_id=<?= $row['student_id']; ?>" class="action-btn">Edit</a>
                    <a href="delete_student.php?student_id=<?= $row['student_id']; ?>" class="delete-btn" onclick="return confirm('Are you sure you want to delete this student?')">Delete</a>
                </td>
            </tr>
        <?php endwhile; ?>
    <?php else: ?>
        <tr><td colspan="8">No students found.</td></tr>
    <?php endif; ?>
</tbody>

            </table>
        </main>
    </div>
</body>
</html>

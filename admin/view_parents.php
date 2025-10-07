<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login/login.html");
    exit;
}

include('../includes/config.php');

// Handle search input
$search = "";
if (isset($_GET['search'])) {
    $search = mysqli_real_escape_string($conn, $_GET['search']);
    $sql = "SELECT * FROM users 
            WHERE role = 'parent' 
            AND (name LIKE '%$search%' OR email LIKE '%$search%' OR phone LIKE '%$search%')";
} else {
    $sql = "SELECT * FROM users WHERE role = 'parent'";
}

$result = mysqli_query($conn, $sql);
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Parents</title>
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
        .search-input {
    padding: 8px;
    width: 250px;
    border-radius: 4px;
    border: 1px solid #ddd;
    margin-right: 10px;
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
                <a href="view_students.php">View Students</a> 
                <a href="view_parents.php">View Parents</a> <!-- New link -->
        <a href="#">Reports</a>
        <a href="#">Settings</a>
         <a href="../logout.php" class="logout">Logout</a>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <h2>View Parents</h2>
            <div class="search-container" style="margin-bottom: 20px;">
    <form method="GET">
        <input type="text" name="search" placeholder="Search by name, email, or phone" class="search-input" value="<?= htmlspecialchars($search) ?>">
        <button type="submit" class="search-btn">Search</button>
    </form>
</div>
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Parent Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Children</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($result) > 0): ?>
                        <?php while ($row = mysqli_fetch_assoc($result)): ?>
                            <?php
                            // Get the students associated with this parent
                            $parent_id = $row['id'];
                            $sql_students = "SELECT name FROM students WHERE parent_id = '$parent_id'";
                            $result_students = mysqli_query($conn, $sql_students);
                            $children = [];
                            while ($student = mysqli_fetch_assoc($result_students)) {
                                $children[] = $student['name'];
                            }
                            $children_list = implode(", ", $children);
                            ?>
                            <tr>
                                <td><?= $row['id'] ?></td>
                                <td><?= $row['name'] ?></td>
                                <td><?= $row['email'] ?></td>
                                <td><?= $row['phone'] ?></td>
                                <td><?= $children_list ? $children_list : 'No children assigned' ?></td>
                                <td>
    <a href="view_parent_details.php?id=<?= $row['id'] ?>" class="action-btn">View</a>
    <?php
   /* <a href="edit_parent.php?id=<?= $row['id'] ?>" class="action-btn" style="background-color: #28a745;">Edit</a> */
    ?>
    <a href="delete_parent.php?id=<?= $row['id'] ?>" class="action-btn" style="background-color: #dc3545;" onclick="return confirm('Are you sure you want to delete this parent?')">Delete</a>
</td>

                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="6">No parents found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </main>
    </div>
</body>
</html>

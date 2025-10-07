<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login/login.html");
    exit;
}

include('../includes/config.php');

// Initialize the search query if set
$search_query = '';
if (isset($_GET['search'])) {
    $search_query = $_GET['search'];
}

// Modify the SQL query to filter users based on the search query
$sql = "SELECT id, name, email, phone, role FROM users WHERE name LIKE '%$search_query%' OR email LIKE '%$search_query%'";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Manage Users</title>
  <link rel="stylesheet" href="../assets/css/dashboard.css"> <!-- your existing layout -->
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

    /* Style for the search bar */
    .search-bar {
      margin-bottom: 20px;
    }

    .search-bar input {
      padding: 10px;
      width: 200px;
      border: 1px solid #ccc;
      border-radius: 4px;
    }

    .search-bar button {
      padding: 10px;
      background-color: #28a745;
      color: white;
      border: none;
      border-radius: 4px;
      cursor: pointer;
    }

    .search-bar button:hover {
      background-color: #218838;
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
      <h2>Manage Users</h2>

      <!-- Search bar -->
      <div class="search-bar">
        <form method="GET" action="manage_users.php">
          <input type="text" name="search" placeholder="Search by name or email" value="<?= htmlspecialchars($search_query) ?>">
          <button type="submit">Search</button>
        </form>
      </div>

      <!-- Users Table -->
      <table>
        <thead>
          <tr>
            <th>#</th>
            <th>Full Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Role</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php if (mysqli_num_rows($result) > 0): ?>
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
              <tr>
                <td><?= $row['id'] ?></td>
                <td><?= $row['name'] ?></td>
                <td><?= $row['email'] ?></td>
                <td><?= $row['phone'] ?></td>
                <td><?= ucfirst($row['role']) ?></td>
                <td><button class="action-btn">Edit</button></td>
              </tr>
            <?php endwhile; ?>
          <?php else: ?>
            <tr><td colspan="6">No users found.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </main>
  </div>
</body>
</html>

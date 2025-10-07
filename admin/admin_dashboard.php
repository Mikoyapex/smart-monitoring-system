<?php
session_start();

// Check if the user is logged in and is an admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login/login.html");
    exit;
}

// Example Data (Replace with dynamic database queries)
$totalUsers = 500; // You can fetch this value from the database
$newReports = 120; // Replace with database query for new reports
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard - Smart Monitoring System</title>
  <link rel="stylesheet" href="../assets/css/dashboard.css">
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
      <header class="header">
        <h1>Welcome, <?php echo $_SESSION['name']; ?>!</h1>
        <p>Manage the system, users, and reports effectively.</p>
      </header>

      <!-- Dashboard Cards -->
      <section class="dashboard-cards">
        <div class="card">
          <h3>Total Users</h3>
          <p><?php echo $totalUsers; ?> users registered in the system.</p>
        </div>
        <div class="card">
          <h3>Reports</h3>
          <p><?php echo $newReports; ?> new reports awaiting your attention.</p>
        </div>
        <div class="card">
          <h3>Settings</h3>
          <p>Manage system settings and configurations.</p>
        </div>
      </section>

      <!-- Recent Activities -->
      <section class="recent-activities">
        <h2>Recent Activities</h2>
        <ul>
          <li>User JohnDoe reported an issue with the app.</li>
          <li>System update completed successfully.</li>
          <li>Staff member JaneDoe updated attendance records.</li>
        </ul>
      </section>
    </main>
  </div>

  <!-- Optional JavaScript -->
  <script src="../assets/js/dashboard.js"></script> <!-- If you have JS to improve interactivity -->
</body>
</html>

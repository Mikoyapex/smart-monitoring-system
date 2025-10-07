<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'parent') {
    header("Location: ../login/login.html");
    exit();
}

$parentName = $_SESSION['name'] ?? 'Parent';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Parent Dashboard - Smart Monitoring System</title>
  <style>
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
      font-family: Arial, sans-serif;
    }

    body {
      display: flex;
      height: 100vh;
      background-color: #f4f6f8;
    }

    .container {
      display: flex;
      width: 100%;
    }

    .sidebar {
      width: 250px;
      background-color: #2c3e50;
      color: #fff;
      padding: 20px;
    }

    .sidebar h2 {
      font-size: 24px;
      margin-bottom: 30px;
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

    .logout {
      color: #e74c3c;
    }

    .main-content {
      flex: 1;
      padding: 30px;
      overflow-y: auto;
    }

    .header h1 {
      font-size: 32px;
      margin-bottom: 10px;
    }

    .header p {
      font-size: 18px;
      color: #555;
      margin-bottom: 30px;
    }

    .dashboard-cards {
      display: flex;
      gap: 20px;
      flex-wrap: wrap;
      margin-bottom: 30px;
    }

    .card, .card-link {
      background-color: #fff;
      padding: 20px;
      border-radius: 8px;
      box-shadow: 0 2px 4px rgba(0,0,0,0.1);
      text-decoration: none;
      color: inherit;
      flex: 1;
      min-width: 250px;
      transition: transform 0.2s;
    }

    .card:hover {
      transform: translateY(-5px);
    }

    .card h3 {
      font-size: 20px;
      margin-bottom: 10px;
    }

    .card p {
      font-size: 16px;
      color: #666;
    }

    .report-section {
      background-color: #fff;
      padding: 20px;
      border-radius: 8px;
      box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }

    .report-section h2 {
      font-size: 24px;
      margin-bottom: 15px;
    }

    .report-section textarea {
      width: 100%;
      height: 100px;
      padding: 10px;
      border-radius: 4px;
      border: 1px solid #ccc;
      margin-bottom: 10px;
      resize: vertical;
    }

    .report-section button {
      background-color: #2c3e50;
      color: white;
      padding: 10px 20px;
      border: none;
      border-radius: 4px;
      cursor: pointer;
    }

    .report-section button:hover {
      background-color: #1a252f;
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
        <a href="my_children.php">My Children</a>
        <a href="attendance_history.php">Attendance</a>
        <a href="notifications.php">Notifications</a>
        <a href="#">Reports</a>
        <a href="#">Settings</a>
           <a href="../logout.php" class="logout">Logout</a>
      </nav>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
      <header class="header">
        <h1>Welcome, <?php echo htmlspecialchars($parentName); ?>!</h1>
        <p>Track and monitor your child's safety in real-time.</p>
      </header>

      <!-- Dashboard Cards -->
      <section class="dashboard-cards">
        <a href="./attendance_history.php" class="card-link">
          <div class="card">
            <h3>Attendance</h3>
            <p>Track check-in and check-out logs.</p>
          </div>
        </a>
        <div class="card" id="lastActivityCard" style="padding: 20px; background-color: #f5f5f5; border-radius: 10px; margin-bottom: 20px;">
    <h3>Last Activity</h3>
    <div id="activityContent">
        Loading...
    </div>
</div>

</div>

      </section>

      <!-- Report / Feedback -->
      <section class="report-section">
        <h2>Submit a Report or Feedback</h2>
        <form action="#" method="POST">
          <textarea placeholder="Write your message here..."></textarea>
          <button type="submit">Submit</button>
        </form>
      </section>
    </main>
  </div>
  <script>
function loadLastActivity() {
    const xhr = new XMLHttpRequest();
    xhr.open("GET", "fetch_last_activity.php", true);
    xhr.onload = function() {
        if (xhr.status === 200) {
            document.getElementById("activityContent").innerHTML = xhr.responseText;
        }
    };
    xhr.send();
}

// Initial load
loadLastActivity();

// Refresh every 30 seconds
setInterval(loadLastActivity, 2000);
</script>

</body>
</html>

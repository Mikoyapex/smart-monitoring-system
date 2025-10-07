<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'staff') {
    header("Location: ../login/login.html");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Staff Dashboard - Smart Monitoring System</title>
  <link rel="stylesheet" href="../assets/css/dashboard.css" />
  <script src="https://cdn.jsdelivr.net/npm/html5-qrcode/minified/html5-qrcode.min.js"></script>

</head>
<body>
  <div class="container">
    <!-- Sidebar -->
    <aside class="sidebar">
      <h2>Staff Panel</h2>
      <nav class="sidebar-links">
        <a href="staff_dashboard.php">Dashboard</a>
        <a href="attendance_logs.php">Attendance Logs</a> <!-- Added .php to the link -->
        <a href="../logout.php" class="logout">Logout</a>
      </nav>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
      <header class="header">
        <h1>Welcome, <?php echo $_SESSION['name']; ?>!</h1>
        <p>Scan student QR codes and manage attendance records.</p>
      </header>

      <!-- Dashboard Cards -->
      <section class="dashboard-cards">
        <div class="card">
          <a href="qr_scanner.html">
            <h3>QR Scanner</h3>
            <p>Scan and record check-ins/check-outs.</p>
          </a>
        </div>
        <div class="card">
          <a href="manual_input.html">
            <h3>Manual Attendance</h3>
            <p>Mark attendance manually if needed.</p>
          </a>
        </div>
      </section>
    </main>
  </div>
</body>
</html>

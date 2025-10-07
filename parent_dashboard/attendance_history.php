<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'parent') {
    header("Location: ../login/login.html");
    exit();
}

$parentId = $_SESSION['user_id'];  // Parent ID from session

// Include the database configuration
require_once('../includes/config.php');

// Query to fetch attendance data for the parent's child(ren)
$sql = "SELECT a.*, s.name AS student_name 
        FROM attendance_logs a
        JOIN students s ON a.student_id = s.student_id
        WHERE s.parent_id = ? 
        ORDER BY a.timestamp DESC";

// Prepare and bind
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $parentId);  // "i" indicates integer for parent_id
$stmt->execute();
$result = $stmt->get_result();

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Attendance History - Parent Dashboard</title>
  <style>
    * { box-sizing: border-box; font-family: Arial, sans-serif; margin: 0; padding: 0; }
    body { background-color: #f4f6f8; padding: 20px; }
    .container { max-width: 1200px; margin: 0 auto; }
    table { width: 100%; margin-top: 20px; border-collapse: collapse; }
    th, td { padding: 10px; text-align: left; border: 1px solid #ddd; }
    th { background-color: #2c3e50; color: #fff; }
    tr:nth-child(even) { background-color: #f9f9f9; }
    .header { font-size: 24px; margin-bottom: 20px; }
  </style>
</head>
<body>
  <div class="container">
    <div class="header">
      <h1>Attendance History</h1>
      <p>Below are the attendance records for your child/children.</p>
    </div>

    <table>
      <thead>
        <tr>
          <th>Date</th>
          <th>Student Name</th>
          <th>Check-in Time</th>
          <th>Check-out Time</th>
          <th>Status</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($record = $result->fetch_assoc()): ?>
          <tr>
            <td><?php echo htmlspecialchars(date('Y-m-d', strtotime($record['timestamp']))); ?></td>
            <td><?php echo htmlspecialchars($record['student_name']); ?></td>
            <td><?php echo htmlspecialchars($record['time_in']); ?></td>
            <td><?php echo htmlspecialchars($record['time_out']); ?></td>
            <td><?php echo htmlspecialchars($record['status']); ?></td>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</body>
</html>

<?php
$stmt->close();
$conn->close();
?>

<?php
session_start();
require_once '../includes/config.php'; // Adjusted path to the includes folder

// Optionally: Check if staff is logged in
// if (!isset($_SESSION['staff_id'])) {
//     header('Location: login.php');
//     exit;
// }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Attendance Logs</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
        }

        table {
            border-collapse: collapse;
            width: 100%;
            margin-top: 20px;
        }

        th, td {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: center;
        }

        th {
            background-color: #f2f2f2;
        }

        h2 {
            color: #333;
        }
    </style>
</head>
<body>

<h2>Attendance Logs</h2>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Student ID</th>
            <th>Staff ID</th>
            <th>Student Name</th> <!-- Added the column for the student's name -->
            <th>Time In</th>
            <th>Time Out</th>
            <th>Status</th>
            <th>Timestamp</th>
        </tr>
    </thead>
    <tbody>
        <?php
        // Fetch attendance logs from the database
        $query = "SELECT al.id, al.student_id, al.staff_id, al.time_in, al.time_out, al.status, al.timestamp, s.name AS student_name
                  FROM attendance_logs al
                  LEFT JOIN students s ON al.student_id = s.student_id
                  ORDER BY al.timestamp DESC";
        
        $result = $conn->query($query);

        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>{$row['id']}</td>";
                echo "<td>{$row['student_id']}</td>";
                echo "<td>{$row['staff_id']}</td>";
                echo "<td>{$row['student_name']}</td>"; // Display the student name
                echo "<td>" . ($row['time_in'] ?? '-') . "</td>";
                echo "<td>" . ($row['time_out'] ?? '-') . "</td>";
                echo "<td>{$row['status']}</td>";
                echo "<td>{$row['timestamp']}</td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='8'>No attendance logs found.</td></tr>";
        }
        ?>
    </tbody>
</table>

</body>
</html>

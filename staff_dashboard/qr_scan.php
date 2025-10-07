<?php
require_once '../includes/config.php'; // adjust the path if needed
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'staff') {
    die("Unauthorized access.");
}

$staff_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_id = $_POST['student_id']; // This could come from scanned QR or manual input

    // 1. Check if student already has an open attendance log (i.e., checked in but not out)
    $stmt = $conn->prepare("SELECT id FROM attendance_logs WHERE student_id = ? AND time_out IS NULL");
    $stmt->bind_param("i", $student_id);
    $stmt->execute();
    $result = $stmt->get_result();

    $status = '';
    if ($result->num_rows > 0) {
        // Student is already checked in — so now they're checking out
        $status = 'check-out';
        $row = $result->fetch_assoc();
        $log_id = $row['id'];

        // Update the existing record with time_out
        $stmt = $conn->prepare("UPDATE attendance_logs SET time_out = NOW(), status = 'check-out' WHERE id = ?");
        $stmt->bind_param("i", $log_id);
        $stmt->execute();
    } else {
        // Student is not checked in — so now they're checking in
        $status = 'check-in';

        // Insert a new attendance record
        $stmt = $conn->prepare("INSERT INTO attendance_logs (student_id, staff_id, time_in, status, timestamp) VALUES (?, ?, NOW(), 'check-in', NOW())");
        $stmt->bind_param("ii", $student_id, $staff_id);
        $stmt->execute();
    }

// 2. Fetch student's name and parent_id
$stmt = $conn->prepare("SELECT name, parent_id FROM students WHERE student_id = ?");
$stmt->bind_param("i", $student_id);
$stmt->execute();
$stmt->bind_result($student_name, $parent_id);
if ($stmt->fetch()) {
    $stmt->close();

    // 3. Prepare message and insert into notifications table
    if ($status === 'check-in') {
        $message = "Your child $student_name has checked in.";
    } else {
        $message = "Your child $student_name has checked out.";
    }

    $stmt = $conn->prepare("INSERT INTO notifications (parent_id, message, date, is_read) VALUES (?, ?, NOW(), 0)");
    $stmt->bind_param("is", $parent_id, $message);
    $stmt->execute();
    $stmt->close();

    echo "Attendance $status recorded for $student_name.";
} else {
    $stmt->close();
    echo "Error: QR code does not match any student in the database.";
}

}
?>

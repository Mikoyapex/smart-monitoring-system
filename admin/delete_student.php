<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login/login.html");
    exit;
}

include('../includes/config.php');

if (isset($_GET['student_id'])) {
    $student_id = $_GET['student_id'];

    $sql = "DELETE FROM students WHERE student_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $student_id);

    if ($stmt->execute()) {
        header("Location: view_students.php");
        exit;
    } else {
        echo "Error deleting student.";
    }
} else {
    echo "No student ID provided.";
}
?>

<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login/login.html");
    exit;
}

include('../includes/config.php');

// Check if student_id is passed in the URL
if (isset($_GET['student_id'])) {
    $student_id = $_GET['student_id'];

    // Fetch student data to populate the form
    $sql = "SELECT * FROM students WHERE student_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $student_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $student = $result->fetch_assoc();

    if (!$student) {
        echo "Student not found!";
        exit;
    }

    // Handle form submission to update student data
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $name = $_POST['name'];
        $grade = $_POST['grade'];
        $section = $_POST['section'];
        $parent_id = $_POST['parent_id'];

        // Update student data
        $update_sql = "UPDATE students SET name = ?, grade = ?, section = ?, parent_id = ? WHERE student_id = ?";
        $update_stmt = $conn->prepare($update_sql);
        $update_stmt->bind_param("sssii", $name, $grade, $section, $parent_id, $student_id);

        if ($update_stmt->execute()) {
            header("Location: view_students.php"); // Redirect to view students page after update
            exit;
        } else {
            echo "Error updating student.";
        }
    }
} else {
    echo "No student ID provided!";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Student</title>
    <link rel="stylesheet" href="../assets/css/dashboard.css">
    <style>
        .form-container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            max-width: 500px;
            margin: 20px auto;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        input, select {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
        }
        button {
            padding: 10px 15px;
            background-color: teal;
            color: white;
            border: none;
            cursor: pointer;
            border-radius: 5px;
        }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>Edit Student</h2>
        <form method="POST">
            <label>Full Name</label>
            <input type="text" name="name" value="<?= $student['name'] ?>" required>

            <label>Grade</label>
            <input type="text" name="grade" value="<?= $student['grade'] ?>" required>

            <label>Section</label>
            <input type="text" name="section" value="<?= $student['section'] ?>" required>

            <label>Parent ID</label>
            <input type="number" name="parent_id" value="<?= $student['parent_id'] ?>">

            <button type="submit">Update Student</button>
        </form>
    </div>
</body>
</html>

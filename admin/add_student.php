<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login/login.html");
    exit;
}

include '../includes/config.php';
include '../includes/phpqrcode/qrlib.php'; // Make sure this path is correct

$message = "";

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $grade = $_POST['grade'];
    $section = $_POST['section'];
    $parent_id = $_POST['parent_id']; // optional

    // Insert student into database
    $stmt = $conn->prepare("INSERT INTO students (name, grade, section, parent_id) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("sssi", $name, $grade, $section, $parent_id);

    if ($stmt->execute()) {
        // Get the inserted student ID
        $student_id = $stmt->insert_id;

        // Generate QR code with student ID
        $qr_text = $student_id; // Using student ID as the QR code content

        // Make sure the QR folder exists
        $qrDir = "../qr/";
        if (!is_dir($qrDir)) {
            mkdir($qrDir, 0755, true);
        }

        $qr_path = $qrDir . "student_" . $student_id . ".png";

        // Generate QR code image
        QRcode::png($qr_text, $qr_path);

        // Update the student's record with the generated QR code path
        $updateStmt = $conn->prepare("UPDATE students SET qr_code_path = ? WHERE student_id = ?");
        $updateStmt->bind_param("si", $qr_path, $student_id);
        $updateStmt->execute();

        $message = "✅ Student added successfully with QR code!";
    } else {
        $message = "❌ Error adding student.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Student</title>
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
        .message {
            margin-bottom: 10px;
            color: green;
        }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>Add Student</h2>
        <?php if ($message): ?>
            <p class="message"><?= $message ?></p>
        <?php endif; ?>
        <form method="POST">
            <label>Full Name</label>
            <input type="text" name="name" required>

            <label>Grade</label>
            <input type="text" name="grade" required>

            <label>Section</label>
            <input type="text" name="section" required>

            <label>Parent ID</label>
            <input type="number" name="parent_id" required>

            <button type="submit">Add Student</button>
        </form>
    </div>
</body>
</html>

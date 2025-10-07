<?php
// Include database configuration
include('../includes/config.php');

// Check if the student_id is provided
if (isset($_POST['student_id'])) {
    $student_id = $_POST['student_id'];

    // Fetch the student's name based on student_id
    $query = "SELECT name FROM students WHERE student_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $student_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // Fetch the student's name and return it
        $row = $result->fetch_assoc();
        echo $row['name']; // Return the student name
    } else {
        echo "No student found with the given ID."; // Error message if no student is found
    }

    // Close the prepared statement
    $stmt->close();
} else {
    echo "Error: Missing student ID.";
}

// Close the database connection
$conn->close();
?>

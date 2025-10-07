<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login/login.html");
    exit;
}

include('../includes/config.php');

// Check if the ID is set in the URL
if (isset($_GET['id'])) {
    $parent_id = $_GET['id'];

    // Start a transaction to ensure the process is atomic (delete the parent and students)
    mysqli_begin_transaction($conn);

    try {
        // Optionally delete students associated with this parent
        $sql_students = "UPDATE students SET parent_id = NULL WHERE parent_id = '$parent_id'";
        mysqli_query($conn, $sql_students);

        // Now, delete the parent from the users table
        $sql_delete_parent = "DELETE FROM users WHERE id = '$parent_id' AND role = 'parent'";
        mysqli_query($conn, $sql_delete_parent);

        // Commit the transaction
        mysqli_commit($conn);

        // Redirect back to the parent list with a success message
        header("Location: view_parents.php?message=Parent deleted successfully");
        exit;
    } catch (Exception $e) {
        // If something goes wrong, rollback the transaction
        mysqli_rollBack($conn);
        // Redirect back with an error message
        header("Location: view_parents.php?message=Error deleting parent: " . $e->getMessage());
        exit;
    }
} else {
    // If no ID is set in the URL, redirect back to the parent list
    header("Location: view_parents.php");
    exit;
}
?>

<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login/login.html");
    exit;
}

include('../includes/config.php');

if (isset($_GET['parent_id']) && !empty($_GET['parent_id'])) {
    $parent_id = $_GET['parent_id'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE id = ? AND role = 'parent'");
    $stmt->bind_param("i", $parent_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $parent = $result->fetch_assoc();
    } else {
        $error_message = "Parent not found.";
    }
    $stmt->close();
} else {
    $error_message = "Invalid parent ID.";
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';

    if (!empty($name) && !empty($email) && !empty($phone)) {
        $stmt = $conn->prepare("UPDATE users SET name = ?, email = ?, phone = ? WHERE id = ? AND role = 'parent'");
        $stmt->bind_param("sssi", $name, $email, $phone, $parent_id);

        if ($stmt->execute()) {
            header("Location: view_parents.php");
            exit;
        } else {
            $error_message = "Error updating parent details.";
        }
        $stmt->close();
    } else {
        $error_message = "All fields are required.";
    }
}
?>

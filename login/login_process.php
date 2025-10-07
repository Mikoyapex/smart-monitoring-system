<?php

session_start();
include("../includes/config.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];
    $login_type = $_POST['login_type']; // 👈 Role selected from dropdown

    $stmt = $conn->prepare("SELECT id, email, password, role, name FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        if (password_verify($password, $user['password'])) {
            // ✅ Check if user role matches the selected role
            if ($user['role'] !== $login_type) {
                echo "Access denied. Please select the correct role.";
                exit;
            }

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['name'] = $user['name'];

            switch ($user['role']) {
                case 'parent':
                    header("Location: ../parent_dashboard/parent_dashboard.php");
                    break;
                case 'admin':
                    header("Location: ../admin/admin_dashboard.php");
                    break;
                case 'staff':
                    header("Location: ../staff_dashboard/staff_dashboard.php");
                    break;
            }
        } else {
            echo "Incorrect password.";
        }
    } else {
        echo "No user found with that email.";
    }
}

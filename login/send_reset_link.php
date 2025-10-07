<?php
session_start();
include("../includes/config.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $resetMethod = $_POST['reset-method'];
    $token = bin2hex(random_bytes(50)); // Generate a random reset token
    $expiry = date('Y-m-d H:i:s', strtotime('+1 hour')); // Token expiry time (1 hour)

    if ($resetMethod == "email") {
        $email = $_POST['email'];

        // Check if email exists in the database
        $stmt = $conn->prepare("SELECT id, email FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            // Store the reset token and expiry in the database
            $stmt = $conn->prepare("UPDATE users SET reset_token = ?, token_expiry = ? WHERE id = ?");
            $stmt->bind_param("ssi", $token, $expiry, $user['id']);
            $stmt->execute();

            // Send email with the reset link
            $resetLink = "http://localhost/SmartMonitoringSystem/reset_password.php?token=$token";
            $subject = "Password Reset Request";
            $message = "To reset your password, please click on the following link: $resetLink";
            $headers = "From: noreply@smartmonitoring.com";
            mail($email, $subject, $message, $headers); // Send the reset email

            echo "A password reset link has been sent to your email.";
        } else {
            echo "No user found with that email.";
        }
    } elseif ($resetMethod == "phone") {
        $phone = $_POST['phone'];

        // Similar logic to check phone number (you can implement it in a similar way as email)
        // Also, integrate SMS API here to send the link to the phone number

        echo "Password reset link has been sent to your phone.";
    }
}
?>

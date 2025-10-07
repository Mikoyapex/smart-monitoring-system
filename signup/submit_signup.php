<?php
include('../includes/config.php'); // Make sure the connection is established

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get data from form
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
   // $role = $_POST['role'];
   $role = 'parent'; // ✅ manually assign default role


    // Insert the user into the users table
    $stmt = $conn->prepare("INSERT INTO users (name, email, phone, password, role) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $name, $email, $phone, $password, $role);

    if ($stmt->execute()) {
        // If user is a parent, insert the user_id to be used later
        if ($role == 'parent') {
            $parent_id = $stmt->insert_id; // Get the ID of the new parent

            // After the parent is created, you could add a new student record later on and associate it with the parent_id
            // Example: Add student logic goes here
        }

        echo "✅ Account created successfully!";
    } else {
        echo "❌ Error creating account: " . $stmt->error;
    }
    $stmt->close();
}
?>

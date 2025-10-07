<?php
session_start();
session_destroy();
header('Location: login/login.html'); // Adjust to login.html if needed
exit();
?>

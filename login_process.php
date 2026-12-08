<?php
session_start();

// Simulated user credentials
$valid_username = "admin";
$valid_password = "password123"; // Change this to your actual password

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Validate credentials
    if ($username === $valid_username && $password === $valid_password) {
        // Set session variable and redirect to the main page
        $_SESSION['username'] = $username;
        header("Location: index.php");
        exit();
    } else {
        // Redirect back to login with an error parameter
        header("Location: login.php?error=true");
        exit();
    }
}
?>
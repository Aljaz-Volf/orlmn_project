<?php
session_start();

// Hard-coded login for now
$correct_username = "admin";
$correct_password = "admin";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = $_POST["username"];
    $password = $_POST["password"];

    if ($username === $correct_username && $password === $correct_password) {
        // Login successful
        $_SESSION["admin_logged_in"] = true;
        header("Location: ../php_html/admin.html.php");
        exit;
    } else {
        // Login failed
        header("Location: admin_login.php?error=1");
        exit;
    }
}
?>

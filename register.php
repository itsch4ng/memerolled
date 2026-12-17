<?php 

include "db.php"; 

if ($_SERVER["REQUEST_METHOD"] == "POST") { 

    $fullname = trim($_POST["fullname"]);
    $username = trim($_POST["username"]);
    $email = trim($_POST["email"]);
    $password = $_POST["password"];
    $confirm_password = $_POST["confirm_password"]; 

    if (empty($fullname) || empty($username) || empty($email) || empty($password)) {
        die("Please fill in all required fields.");
    } 

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("Invalid email address.");
    } 

    if (strlen($password) < 6) {
        die("Password must contain at least 6 characters.");
    } 

    if ($password != $confirm_password) {
        die("Passwords do not match.");
    } 

    $hashed_password = password_hash($password, PASSWORD_DEFAULT); 

    $stmt = mysqli_prepare($conn, "INSERT INTO users (fullname, username, email, password) VALUES (?, ?, ?, ?)"); 

    mysqli_stmt_bind_param($stmt, "ssss", $fullname, $username, $email, $hashed_password); 

    if (mysqli_stmt_execute($stmt)) {
        echo "Account created successfully! <a href='index.php#login'>Login here</a>";
    } else {
        echo "Registration failed. Username or email may already exist.";
    } 

    mysqli_stmt_close($stmt);
} 

?>
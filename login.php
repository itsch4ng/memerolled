<?php 

session_start();
include "db.php"; 

if ($_SERVER["REQUEST_METHOD"] == "POST") { 

    $email = trim($_POST["email"]);
    $password = $_POST["password"]; 

    $stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE email = ?"); 

    mysqli_stmt_bind_param($stmt, "s", $email); 

    mysqli_stmt_execute($stmt); 

    $result = mysqli_stmt_get_result($stmt); 

    if (mysqli_num_rows($result) == 1) { 

        $user = mysqli_fetch_assoc($result); 

        if (password_verify($password, $user["password"])) { 

            session_regenerate_id(true); 

            $_SESSION["user_id"] = $user["id"];
            $_SESSION["username"] = $user["username"]; 

            header("Location: index.php");
            exit(); 

        } else {
            echo "Incorrect password.";
        } 

    } else {
        echo "Account not found.";
    } 

    mysqli_stmt_close($stmt);
} 

?>
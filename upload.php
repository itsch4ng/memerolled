<?php 

session_start();
include "db.php"; 

if (!isset($_SESSION["user_id"])) {
    die("Please login before uploading a meme.");
} 

if ($_SERVER["REQUEST_METHOD"] == "POST") { 

    $title = trim($_POST["title"]);
    $caption = trim($_POST["caption"]);
    $category = $_POST["category"];
    $user_id = $_SESSION["user_id"]; 

    if (empty($title) || empty($caption) || empty($category)) {
        die("Please complete all fields.");
    } 

    if (!isset($_FILES["meme_image"]) || $_FILES["meme_image"]["error"] != 0) {
        die("Please select a meme image.");
    } 

    $image = $_FILES["meme_image"]; 

    $allowed_types = ["image/jpeg", "image/png", "image/gif", "image/webp"]; 

    $image_info = getimagesize($image["tmp_name"]); 

    if ($image_info === false || !in_array($image_info["mime"], $allowed_types)) {
        die("Please upload a valid JPG, PNG, GIF or WEBP image.");
    } 

    if ($image["size"] > 5000000) {
        die("Image must not exceed 5MB.");
    } 

    $extension = image_type_to_extension($image_info[2], false);
    $filename = uniqid("meme_", true) . "." . $extension; 

    $destination = "uploads/" . $filename; 

    if (move_uploaded_file($image["tmp_name"], $destination)) { 

        $stmt = mysqli_prepare($conn, "INSERT INTO memes (user_id, title, caption, category, image) VALUES (?, ?, ?, ?, ?)"); 

        mysqli_stmt_bind_param($stmt, "issss", $user_id, $title, $caption, $category, $filename); 

        if (mysqli_stmt_execute($stmt)) { 

            echo "Meme uploaded successfully! <a href='index.php#memes'>View memes</a>"; 

        } else { 

            unlink($destination);
            echo "Meme upload failed."; 

        } 

        mysqli_stmt_close($stmt); 

    } else { 

        echo "Unable to save the uploaded image."; 

    }
} 

?>
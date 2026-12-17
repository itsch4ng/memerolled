<?php 

$conn = mysqli_connect("localhost", "root", "", "memerolled"); 

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
} 

?>
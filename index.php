<?php
session_start();
include "db.php"; 

$result = mysqli_query($conn, "SELECT memes.*, users.username FROM memes JOIN users ON memes.user_id = users.id ORDER BY memes.id DESC");
?> 

<!DOCTYPE html>
<html>
<head>
    <title>Meme-Rolled</title>
    <link rel="stylesheet" href="style.css">
</head> 

<body> 

<header>
    <h1>Meme-Rolled 😂</h1>
    <p>Your Daily Dose of Laughter!</p> 

    <nav>
        <a href="#home">Home</a>
        <a href="#memes">Latest Memes</a>
        <a href="#register">Register</a>
        <a href="#login">Login</a>
        <a href="#upload">Upload Meme</a> 

        <?php if (isset($_SESSION['user_id'])) { ?>
            <a href="logout.php">Logout</a>
        <?php } ?>
    </nav>
</header> 

<main> 

<section id="home">
    <h2>Welcome to Meme-Rolled!</h2>
    <p>Laugh, Share and Enjoy the Latest Memes.</p>
</section> 

<section id="memes">
    <h2>Latest Memes</h2> 

    <div class="meme-container"> 

        <?php while ($row = mysqli_fetch_assoc($result)) { ?> 

        <div class="meme-card"> 

            <img src="uploads/<?php echo htmlspecialchars($row['image']); ?>" alt="Meme"> 

            <h3><?php echo htmlspecialchars($row['title']); ?></h3> 

            <p><?php echo htmlspecialchars($row['caption']); ?></p> 

            <p>Category: <?php echo htmlspecialchars($row['category']); ?></p> 

            <small>Posted by: <?php echo htmlspecialchars($row['username']); ?></small> 

        </div> 

        <?php } ?> 

    </div>
</section> 

<section id="register">
    <h2>Create an Account</h2> 

    <form action="register.php" method="POST" id="registerForm"> 

        <label>Full Name</label>
        <input type="text" name="fullname" id="fullname" required> 

        <label>Username</label>
        <input type="text" name="username" id="username" required> 

        <label>Email Address</label>
        <input type="email" name="email" id="email" required> 

        <label>Password</label>
        <input type="password" name="password" id="password" required> 

        <label>Confirm Password</label>
        <input type="password" name="confirm_password" id="confirm_password" required> 

        <button type="submit">Create Account</button> 

        <p id="registerMessage"></p> 

    </form>
</section> 

<section id="login">
    <h2>Login</h2> 

    <form action="login.php" method="POST"> 

        <label>Email Address</label>
        <input type="email" name="email" required> 

        <label>Password</label>
        <input type="password" name="password" required> 

        <button type="submit">Login</button> 

    </form>
</section> 

<section id="upload">
    <h2>Share Your Meme</h2> 

    <?php if (isset($_SESSION['user_id'])) { ?> 

    <form action="upload.php" method="POST" enctype="multipart/form-data" id="uploadForm"> 

        <label>Meme Title</label>
        <input type="text" name="title" id="title" required> 

        <label>Meme Caption</label>
        <textarea name="caption" id="caption" required></textarea> 

        <label>Meme Category</label>
        <select name="category" id="category" required>
            <option value="">Select Category</option>
            <option value="Funny">Funny</option>
            <option value="School">School</option>
            <option value="Relationships">Relationships</option>
            <option value="Trending">Trending</option>
            <option value="Other">Other</option>
        </select> 

        <label>Choose Meme Image</label>
        <input type="file" name="meme_image" id="meme_image" accept="image/*" required> 

        <button type="submit">Upload Meme</button> 

        <p id="uploadMessage"></p> 

    </form> 

    <?php } else { ?> 

    <p>Please login first to upload a meme.</p> 

    <?php } ?> 

</section> 

</main> 

<footer>
    <p>&copy; 2026 Meme-Rolled. All Rights Reserved.</p>
</footer> 

<script src="script.js"></script> 

</body>
</html>
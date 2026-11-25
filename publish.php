<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>publish post</title>
    <?php require "includes/head.php"?>
    <link rel="stylesheet" href="assets/css/publish.css">
</head>
<body>
    <?php require "includes/nav.php"?>
    <?php if (isset($_SESSION["username"])): ?>
    <form action="actions/publish-process.php" method="post" class="publish-form">
        <h1>Publish</h1>
        <div>
            <label for="title">Title (Optional)</label>
            <input type="text" id="title" name="title" placeholder="title">
        </div>
        <div>
            <label for="content">Content</label>
            <textarea name="content" id="content" placeholder="content" required></textarea>
        </div>
        <button type="submit" class="style1">publish</button>
    </form>
    <?php else: ?>
    <a href="signup.php" class="publish-signup">signup now</a>
    <?php endif; ?>
</body>
</html>

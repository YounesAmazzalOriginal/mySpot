<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>publish post</title>

    <!-- css -->
    <link rel="stylesheet" href="assets/css/global.css">
    <link rel="stylesheet" href="assets/css/nav.css">
    <link rel="stylesheet" href="assets/css/publish.css">
</head>
<body>
    <?php require "includes/nav.php"?>
    <?php
        session_start();
    ?>
    <?php if (isset($_SESSION["username"])): ?>
    <form action="actions/publish-process.php" method="post">
        <label for="title">title</label>
        <br>
        <input type="text" id="title" name="title" placeholder="title" required>
        <br>
        <br>
        <label for="content">content</label>
        <br>
        <textarea name="content" id="content" required></textarea>
        <br>
        <button type="submit">publish</button>
    </form>
    <?php else: ?>
    <a href="signup.php">signup now</a>
    <?php endif; ?>
</body>
</html>

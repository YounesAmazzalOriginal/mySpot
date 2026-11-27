<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>signup</title>
    <?php require "includes/head.php"?>
    <link rel="stylesheet" href="assets/css/signup.css">
</head>
<body>
    <?php require "includes/nav.php"?>
    <form action="actions/signup-process.php" method="post" class="auth-form">
        <h1>Signup</h1>
        <div>
            <label for="username">username</label>
            <input type="text"
            placeholder="username"
            id="username"
            name="username"
            minlength="3"
            maxlength="50"
            oninvalid="this.setCustomValidity('Please enter a username with at least 3 characters.')"
            required
            >
        </div>
        <?php if (isset($_SESSION["username_exist"])): ?>
            <p class="error">Username aready exist</p>
            <?php unset($_SESSION["username_exist"]); ?>
        <?php endif; ?>
        <div>
            <label for="password">password</label>
            <input type="password"
            placeholder="password"
            id="password"
            name="password"
            name="password"
            minlength="8"
            oninvalid="this.setCustomValidity('Password must contain at least 8 characters.')"
            required>
        </div>
        <button type="submit" class="style1">signup</button>
    </form>
</body>
</html>
{

}
{

}

<?php require_once "actions/login-process.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>login</title>
    <?php require "includes/head.php"?>
    <link rel="stylesheet" href="assets/css/login.css">
</head>
<body>
    <?php require "includes/nav.php"?>
    <form action="actions/login-process.php" method="post" class="auth-form">
        <h1>Login</h1>
        <div>
            <label for="username">username</label>
            <input type="text" placeholder="username" id="username" name="username" required>
        </div>
        <div>
            <label for="password">password</label>
            <input type="password" placeholder="password" id="password" name="password" required>
            <?php if (isset($_SESSION["login_error"])): ?>
                <p class="error">Username or password is incorrect.</p>
                <?php unset($_SESSION["login_error"]); ?>
            <?php endif; ?>
        </div>
        <button type="submit" class="style1">login</button>
    </form>
</body>
</html>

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
    <form action="actions/login-process.php" method="post">
        <h1>Login</h1>
        <div>
            <label for="username">username</label>
            <input type="text" placeholder="username" id="username" name="username" require>
        </div>
        <div>
            <label for="password">password</label>
            <input type="password" placeholder="password" id="password" name="password" require>
        </div>
        <button type="submit">login</button>
    </form>
</body>
</html>

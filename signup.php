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
            <input type="text" placeholder="username" id="username" name="username" required>
        </div>
        <div>
            <label for="password">password</label>
            <input type="password" placeholder="password" id="password" name="password" required>
        </div>
        <button type="submit" class="style1">signup</button>
    </form>
</body>
</html>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>signup</title>
</head>
<body>
    <?php require "includes/nav.php"?>
    <form action="actions/signup-process.php" method="post">
        <label for="username">username</label>
        <input type="text" placeholder="username" id="username" name="username" require>
        <br>
        <label for="password">password</label>
        <input type="password" placeholder="password" id="password" name="password" require>
        <br>
        <button type="submit">signup</button>
    </form>
</body>
</html>

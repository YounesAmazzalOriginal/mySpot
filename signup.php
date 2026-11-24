<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>signup</title>

    <!-- css -->
    <link rel="stylesheet" href="assets/css/global.css">
    <link rel="stylesheet" href="assets/css/nav.css">
    <link rel="stylesheet" href="assets/css/signup.css">
</head>
<body>
    <?php require "includes/nav.php"?>
    <form action="actions/signup-process.php" method="post">
        <h1>Signup</h1>
        <div>
            <label for="username">username</label>
            <input type="text" placeholder="username" id="username" name="username" require>
        </div>
        <div>
            <label for="password">password</label>
            <input type="password" placeholder="password" id="password" name="password" require>
        </div>
        <button type="submit">signup</button>
    </form>
</body>
</html>

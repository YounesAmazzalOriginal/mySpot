<?php
    require_once "config/database.php";
    session_start();

    $sql  = "SELECT * FROM posts";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $posts = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php require "includes/nav.php"?>
    <?php if (isset($_SESSION["username"])): ?>
    <main>
        <?php foreach ($posts as $post): ?>
        <hr>
        <fieldset class="post">
            <h2><?php echo $post["title"] ?></h2>

            <div class="post-content">
                <?php echo $post["content"] ?>
            </div>
            <br><br>
            <span class="username"><?php echo "by @" . $post["username"] ?> <h5><?php echo $post["post_created_at"] ?></h5></span>
        </fieldset>
        <?php endforeach; ?>


        <?php else: ?>
        <?php foreach ($posts as $index => $post): ?>
        <?php if (! isset($_SESSION["username"]) && $index >= 1) {
                break;
            }
        ?>
        <hr>
        <fieldset class="post">
            <h2><?php echo htmlspecialchars($post["title"]); ?></h2>

            <div class="post-content">
                <?php echo nl2br(htmlspecialchars($post["content"])); ?>
            </div>
            <br>
            <span class="username">
                <?php echo "by @" . htmlspecialchars($post["username"]); ?>
            </span>
            <h5><?php echo htmlspecialchars($post["post_created_at"]); ?></h5>
        </fieldset>
        <?php endforeach; ?>
        <fieldset class="post">
            <p>Signup to see all posts</p>
        </fieldset>
        <?php endif; ?>
    </main>

</body>
</html>

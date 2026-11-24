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
    <title>index</title>

    <!-- css -->
    <link rel="stylesheet" href="assets/css/global.css">
    <link rel="stylesheet" href="assets/css/nav.css">
    <link rel="stylesheet" href="assets/css/index.css">
</head>
<body>
    <?php require "includes/nav.php"?>

    <?php if (isset($_SESSION["username"])): ?>
    <h1 class="greeting">
        Welcome <?php echo ucfirst(htmlspecialchars($_SESSION["username"])); ?>
    </h1>
    <?php endif; ?>

    <main>
        <?php if (isset($_SESSION["username"])): ?>
        <?php foreach ($posts as $post): ?>
        <?php if ($post["username"] == $_SESSION["username"]): ?>
        <fieldset class="post">
            <h2 class="title"><?php echo $post["title"] ?></h2>
            <div class="post-content">
                <?php echo $post["content"] ?>
            </div>
            <div class="infos">
                <span><?php echo "@" . htmlspecialchars($post["username"]) ?></span>
                <span><?php echo htmlspecialchars(date("Y/M/d", strtotime($post["post_created_at"]))) ?></span>
            </div>
            <!-- <button>Like <span>0</span></button> -->
            <form action="actions/delete-post.php" method="post">
                <input type="hidden" name="post_id" value="<?php echo $post["id_post"]; ?>">
                <button type="submit" class="options">Delete</button>
            </form>
        </fieldset>
        <?php else: ?>
        <fieldset class="post">
            <h2 class="title"><?php echo $post["title"] ?></h2>
            <div class="post-content">
                <?php echo $post["content"] ?>
            </div>
            <div class="infos">
                <span><?php echo "@" . htmlspecialchars($post["username"]) ?></span>
                <span class="username">at <?php echo $post["post_created_at"] ?></span>
            </div>
            <!-- <button>Like <span>0</span></button> -->
        </fieldset>
        <?php endif; ?>
        <?php endforeach; ?>


        <?php else: ?>
        <?php foreach ($posts as $index => $post): ?>
        <?php if (! isset($_SESSION["username"]) && $index >= 1) {
                break;
            }
        ?>
        <fieldset class="post">
            <h2 class="title"><?php echo htmlspecialchars($post["title"]); ?></h2>

            <div class="post-content">
                <?php echo nl2br(htmlspecialchars($post["content"])); ?>
            </div>
            <div class="infos">
                <span><?php echo "@" . htmlspecialchars($post["username"]) ?></span>
                <span class="username">at <?php echo $post["post_created_at"] ?></span>
            </div>
        </fieldset>
        <?php endforeach; ?>
        <fieldset class="post post-locked">
            <p>Signup to see all posts</p>
        </fieldset>
        <?php endif; ?>
    </main>

</body>
</html>

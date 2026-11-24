<?php
    require_once "config/database.php";
    session_start();

    if (isset($_SESSION["username"])) {
    $sql1 = "SELECT * FROM users WHERE username = ?";
    $stmt = $pdo->prepare($sql1);
    $stmt->execute([$_SESSION["username"]]);
    $user = $stmt->fetch();

    $sql2 = "SELECT * FROM posts WHERE username = ?";
    $stmt = $pdo->prepare($sql2);
    $stmt->execute([$_SESSION["username"]]);
    $posts = $stmt->fetchAll();
    }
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
    <link rel="stylesheet" href="assets/css/profile.css">
</head>
<body>
    <?php require "includes/nav.php"?>

    <main class="profile">
        <?php if (isset($_SESSION["username"])): ?>
        <section class="profile-header">
            <h1><?php echo htmlspecialchars($user["username"]) ?></h1>
            <p><?php echo htmlspecialchars($user["username"]) ?></p>
            <span><?php echo htmlspecialchars(date("Y/M/d H:i:s", strtotime($user["created_at"]))) ?></span>
            <span class="count">
                <?php
                    if (count($posts) == 1) {
                        echo count($posts) . " Post";
                    } else {
                        echo count($posts) . " Posts";
                    }
                ?>
            </span>
        </section>

        <section class="profile-posts">
            <h2>Posts</h2>

            <?php foreach ($posts as $post): ?>
            <article class="post">
                <h3><?php echo htmlspecialchars($post["title"]) ?></h3>
                <p><?php echo htmlspecialchars($post["content"]) ?></p>
                <span>@<?php echo htmlspecialchars($post["username"]) ?></span>
                <span><?php echo htmlspecialchars(date("Y/M/d", strtotime($post["post_created_at"]))) ?></span>
                <form action="actions/delete-post.php" method="post">
                    <input type="hidden" name="post_id" value="<?php echo $post["id_post"]; ?>">
                    <button type="submit" class="options">Delete</button>
                </form>
            </article>
            <?php endforeach; ?>

        </section>
        <?php endif; ?>
    </main>

</body>
</html>

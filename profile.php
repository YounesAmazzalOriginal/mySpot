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
    <title>profile</title>
    <?php require "includes/head.php"?>
    <link rel="stylesheet" href="assets/css/profile.css">
</head>
<body>
    <?php require "includes/nav.php"?>

    <main class="profile">
        <?php if (isset($_SESSION["username"])): ?>
        <section class="profile-header">
            <div class="profile-avatar">
                <?php echo htmlspecialchars(strtoupper(substr($user["username"], 0, 1))); ?>
            </div>
            <div class="profile-info">
                <h1><?php echo htmlspecialchars($user["username"]); ?></h1>
                <p class="profile-handle">@<?php echo htmlspecialchars($user["username"]); ?></p>
                <div class="profile-meta">
                    <span class="profile-joined">
                        Joined <?php echo htmlspecialchars(date("Y/M/d", strtotime($user["created_at"]))); ?>
                    </span>
                    <span class="count">
                        <?php echo count($posts) . (count($posts) == 1 ? " Post" : " Posts"); ?>
                    </span>
                </div>
            </div>
        </section>

        <section class="profile-posts">
            <h2>Posts</h2>

            <?php if (count($posts) === 0): ?>
                <p class="profile-empty">No posts yet.</p>
            <?php endif; ?>

            <?php foreach ($posts as $post): ?>
                <article class="post">
                    <h3><?php echo htmlspecialchars($post["title"]); ?></h3>
                    <time class="post-date" datetime="<?php echo htmlspecialchars($post["post_created_at"]); ?>">
                        <?php echo htmlspecialchars(date("Y/M/d H:i", strtotime($post["post_created_at"]))); ?>
                    </time>
                    <p><?php echo htmlspecialchars($post["content"]); ?></p>
                </article>
            <?php endforeach; ?>
        </section>
        <?php endif; ?>
    </main>

</body>
</html>

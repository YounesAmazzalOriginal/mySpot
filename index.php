<?php
    require_once "config/database.php";
    session_start();

    $sql1 = "SELECT * FROM posts";
    $stmt = $pdo->prepare($sql1);
    $stmt->execute();
    $posts = $stmt->fetchAll();

    $sql2 = "SELECT * FROM comments";
    $stmt = $pdo->prepare($sql2);
    $stmt->execute();
    $comments = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>index</title>
    <?php require "includes/head.php"?>
    <link rel="stylesheet" href="assets/css/index.css">
</head>
<body>
    <?php require "includes/nav.php"?>

    <?php if (isset($_SESSION["username"])): ?>
    <h1 class="greeting">
        Welcome <?php echo ucfirst(htmlspecialchars($_SESSION["username"])); ?>
    </h1>
    <?php endif; ?>

    <main class="feed">
        <article class="post">
            <header class="post-header">
                <h3 class="post-title">Post title</h3>
                <p class="post-author">@username</p>
            </header>

            <p class="post-content">This is my post content. Welcome to my social media!</p>

            <footer class="post-actions">
                <button type="button" class="post-comments-btn">2 comments</button>
            </footer>

            <section class="comments">
                <h4 class="comments-title">Comments</h4>

                <form action="" method="post" class="comment-form">
                    <input type="hidden" name="post_id" value="">
                    <input type="text" name="content" class="comment-input" placeholder="Write a comment...">
                    <button type="submit" class="comment-send">Send</button>
                </form>

                <ul class="comment-list">
                    <li class="comment">
                        <header class="comment-header">
                            <strong class="comment-author">@username</strong>
                            <time class="comment-date" datetime="2026-11-25">2026 Nov 25</time>
                        </header>

                        <p class="comment-text">Comment content</p>

                        <form action="" method="post" class="comment-delete-form">
                            <input type="hidden" name="id_comment" value="">
                            <button type="submit" class="comment-delete">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </form>
                    </li>
                </ul>
            </section>
        </article>
    </main>
</body>
</html>

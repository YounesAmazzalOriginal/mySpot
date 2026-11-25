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
        <?php foreach ($posts as $post): ?>
        <article class="post">
            <header class="post-header">
                <p class="post-author">@<?php echo $post["username"] ?></p>
                <h3 class="post-title"><?php echo $post["title"] ?></h3>
            </header>

            <p class="post-content"><?php echo $post["content"] ?></p>

            <footer class="post-actions">
                <button type="button" class="post-comments-btn">
                    <?php
                        $i = 0;
                        foreach ($comments as $comment) {
                            if ($comment["post_id"] == $post["id_post"]) {
                                $i++;
                            }
                        }
                        if ($i == 1) {
                            echo $i . " comment";
                        } else if ($i == 0) {
                            echo "No comment";
                        } else {
                            echo $i . " comments";
                        }
                    ?>
                </button>
            </footer>

            <section class="comments">
                <form action="actions/comments-process.php" method="post" class="comment-form">
                    <input type="hidden" name="post_id" value="<?php echo $post["id_post"]; ?>">
                    <input type="text" name="content" class="comment-input" placeholder="Write a comment...">
                    <button type="submit" class="comment-send">Send</button>
                </form>

                <ul class="comment-list">
                    <?php foreach ($comments as $comment): ?>
                    <?php if ($comment["post_id"] == $post["id_post"]): ?>
                    <li class="comment">
                        <header class="comment-header">
                            <strong class="comment-author">@<?php echo $comment["username"] ?></strong>
                            <time class="comment-date" datetime="2026-11-25"><?php echo $comment["comment_created_at"] ?></time>
                        </header>

                        <p class="comment-text"><?php echo $comment["content"] ?></p>

                        <form action="actions/delete-post.php" method="post" class="comment-delete-form">
                            <input type="hidden" name="id_comment" value="<?php echo $comment['id_comment']; ?>">
                            <button type="submit" class="comment-delete">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </form>
                    </li>
                    <?php endif; ?>
                    <?php endforeach; ?>
                </ul>
            </section>
        </article>
        <?php endforeach; ?>
    </main>
</body>
</html>

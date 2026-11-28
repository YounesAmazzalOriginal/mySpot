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

    $sql3 = "SELECT * FROM comment_responses";
    $stmt = $pdo->prepare($sql3);
    $stmt->execute();
    $responses = $stmt->fetchAll();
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

            <?php if (isset($_SESSION["username"]) && $post["username"] == $_SESSION["username"]): ?>
            <form action="actions/delete-post.php" method="post" class="delete-post">
                <input type="hidden" name="id_post" value="<?php echo $post['id_post']; ?>">
                <button type="submit" class="post-delete">
                    <i class="fa-solid fa-trash"></i>
                </button>
            </form>
            <?php endif; ?>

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
                    <?php if (isset($_SESSION["username"])): ?>
                    <input type="text" name="content" class="comment-input" placeholder="Write a comment...">
                    <button type="submit" class="comment-send style1">Send</button>
                    <?php endif; ?>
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


                        <?php if (isset($_SESSION["username"]) && $comment["username"] == $_SESSION["username"]): ?>
                        <form action="actions/delete-post.php" method="post" class="comment-delete-form">
                            <input type="hidden" name="id_comment" value="<?php echo $comment['id_comment']; ?>">
                            <button type="submit" class="comment-delete">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </form>
                        <?php endif; ?>
                        <!-- response -->
                        <?php if (isset($_SESSION["username"])): ?>
                        <form action="actions/comments-reply-process.php" method="post" class="reply-form">
                            <input type="hidden" name="id_comment" value="<?php echo $comment["id_comment"]; ?>">
                            <input type="text" name="content" class="comment-input" placeholder="Write a comment...">
                            <button type="submit" class="comment-reply-send style2">reply</button>
                        </form>
                        <?php endif; ?>
                        <div class="reply-list">
                            <?php foreach ($responses as $response): ?>
                            <?php if ($response["id_comment"] == $comment["id_comment"]): ?>
                            <div class="reply">
                                <strong class="reply-author">@<?php echo htmlspecialchars($response["username"]); ?></strong>
                                <span class="reply-to">reply to @<?php echo htmlspecialchars($comment["username"]); ?> :</span>
                                <span class="reply-text"><?php echo htmlspecialchars($response["content"]); ?></span>
                                <time class="reply-date"><?php echo htmlspecialchars($response["comment_created_at"]); ?></time>

                                <?php if (isset($_SESSION["username"]) && $response["username"] == $_SESSION["username"]): ?>
                                <form action="actions/delete-response.php" method="post" class="reply-delete-form">
                                    <input type="hidden" name="id_response" value="<?php echo $response['id_response']; ?>">
                                    <button type="submit" class="comment-delete">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </form>
                                <?php endif; ?>
                            </div>
                            <?php endif; ?>
                            <?php endforeach; ?>
                        </div>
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

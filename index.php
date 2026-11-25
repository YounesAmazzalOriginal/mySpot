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
        <?php foreach ($posts as $post): ?>
        <article class="post">
            <!-- Post header -->
            <div class="post-header">
                <h3><?php echo $post["title"] ?></h3>
                <span>@<?php echo $post["username"] ?></span>
            </div>

            <!-- Post content -->
            <div class="post-content">
                <p>This is my post content. Welcome to my social media!</p>
            </div>

            <!-- Post actions -->
            <div class="post-actions">
                <!-- <button type="button">Like (0)</button> -->
                <button type="button">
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
            </div>

            <!-- Comments section -->
            <section class="comments">

                <!-- Add comment -->
                <?php if (isset($_SESSION["username"])): ?>
                <form action="actions/comments-process.php" method="post" class="comment-form">
                    <input type="hidden" name="post_id" value="<?php echo $post['id_post']; ?>">
                    <input type="text" name="content" placeholder="Write a comment...">
                    <button type="submit">Send</button>
                </form>
                <?php endif; ?>

                <?php foreach ($comments as $comment): ?>
                <?php if ($comment["post_id"] == $post["id_post"]): ?>
                <div class="comment">
                    <div class="comment-header">
                        <strong>@<?php echo $comment["username"] ?></strong>
                        <span><?php echo htmlspecialchars(date("Y M d", strtotime($comment["comment_created_at"]))) ?></span>
                    </div>
                    <p><?php echo $comment["content"] ?></p>
                    <?php if (isset($_SESSION["username"]) && $comment["username"] == $_SESSION["username"]): ?>
                        <form action="actions/delete-comments-process.php" method="post">
                            <input type="hidden" name="id_comment" value="<?php echo $comment["id_comment"] ?>">
                            <button type="submit">Delete</button>
                        </form>
                    <?php endif; ?>
                </div>
                <?php endif; ?>
                <?php endforeach; ?>
            </section>
        </article>
        <?php endforeach; ?>
    </main>

</body>
</html>

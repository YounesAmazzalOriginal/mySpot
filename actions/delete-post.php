<?php
session_start();
require_once __DIR__ . "/../config/database.php";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_SESSION["username"])) {

    $post_id = $_POST["post_id"];

    $sql  = "DELETE FROM posts WHERE id_post = ? AND username = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$post_id, $_SESSION["username"]]);

    header("Location: ../index.php");
    exit;
}

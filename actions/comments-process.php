<?php
session_start();
require_once __DIR__ . "/../config/database.php";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_SESSION["username"])) {
    $content  = $_POST["content"];
    $username = $_SESSION["username"];
    $post_id  = $_POST["post_id"];

    $sql  = "INSERT INTO comments (content, username, post_id) VALUES (?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$content, $username, $post_id]);

    header("Location: ../index.php");
    exit;
}

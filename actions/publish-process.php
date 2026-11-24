<?php
require_once "../config/database.php";
session_start();
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_SESSION["username"])) {
    $title   = $_POST["title"];
    $content = $_POST["content"];

    $sql  = "INSERT INTO posts (title, content, username) VALUES (?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$title, $content, $_SESSION["username"]]);

    header("Location: ../index.php");
    exit;
}

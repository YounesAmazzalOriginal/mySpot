<?php
session_start();
require_once __DIR__ . "/../config/database.php";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_SESSION["username"])) {
    $content    = $_POST["content"];
    $username   = $_SESSION["username"];
    $id_comment = $_POST["id_comment"];

    $sql  = "INSERT INTO comment_responses (content, username, id_comment) VALUES (?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$content, $username, $id_comment]);

    header("Location: ../index.php");
    exit;
}

<?php
session_start();
require_once __DIR__ . "/../config/database.php";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_SESSION["username"])) {

    $id_post = $_POST["id_post"];

    $sql  = "DELETE FROM posts WHERE id_post = ? AND username = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id_post, $_SESSION["username"]]);

    header("Location: ../index.php");
    exit;
}

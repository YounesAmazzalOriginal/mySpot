<?php
require_once __DIR__ . "/../config/database.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_response = $_POST["id_response"];

    $sql  = "DELETE FROM comment_responses WHERE id_response = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id_response]);

    header("Location: ../index.php");
    exit;
}

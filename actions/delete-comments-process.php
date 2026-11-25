<?php
require_once __DIR__ . "/../config/database.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_comment = $_POST["id_comment"];

    $sql  = "DELETE FROM comments WHERE id_comment = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id_comment]);

    header("Location: ../index.php");
    exit;
}

<?php
session_start();
require_once __DIR__ . "/../config/database.php";
$username_or_pass_correct = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $password = $_POST["password"];

    $sql  = "SELECT * FROM users WHERE username = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$username]);
    // $user = $stmt->fetch();
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user["password"])) {
        $username_or_pass_correct = true;
        $_SESSION["username"]     = $username;

        header("Location: ../index.php");
        exit;

    } else {
        echo "username or password not correct";
    }
}

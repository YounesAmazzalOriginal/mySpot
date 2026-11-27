<?php
session_start();
require_once __DIR__ . "/../config/database.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"]);
    $password = $_POST["password"];

    if (strlen($username) < 3 || strlen($username) > 50) {
        exit("Please enter username with at least 3 characters.");
    }
    if (strlen($password) < 8) {
        exit("Password must contain at least 8 characters.");
    }

    $sql1 = "SELECT username FROM users WHERE username = ?";
    $stmt = $pdo->prepare($sql1);
    $stmt->execute([$username]);
    $users = $stmt->fetch();

    if ($users) {
        $_SESSION["username_exist"] = true;
        header("Location: ../signup.php");
        exit;
    }

    $sql2 = "INSERT INTO users (username, password) VALUES (?, ?)";
    $stmt = $pdo->prepare($sql2);
    $stmt->execute([$username, password_hash($password, PASSWORD_DEFAULT)]);
    $_SESSION["username"] = $username;

    header("Location: ../index.php");
    exit;
}

<?php

$dsn      = "mysql:host=localhost;port=3306;dbname=myspot;charset=utf8mb4";
$username = "root";
$pass     = "";

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $username, $pass, $options);
} catch (PDOException $e) {
    die("erreur :" . $e->getMessage());
}

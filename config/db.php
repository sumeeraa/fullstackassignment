<?php
// $host = "localhost";
// $db   = "np03cs4s240034";
// $user = "np03cs4s240034";
// $pass = "wC9yr5FOF7";

$host = "localhost";
$db   = "real_estate";
$user = "root";
$pass = "";

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$db;charset=utf8mb4",
        $user,
        $pass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );
} catch (PDOException $e) {
    die("DB connection failed");
}

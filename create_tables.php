<?php
require_once "config/db.php";

/* users table */
$pdo->exec("
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin','user') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)
");

/* properties table */
$pdo->exec("
CREATE TABLE IF NOT EXISTS properties (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    location VARCHAR(255) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    property_type VARCHAR(100),
    description TEXT,
    image VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)
");

/* create admin if missing */
$checkAdmin = $pdo->prepare("SELECT id FROM users WHERE username = ?");
$checkAdmin->execute(["admin"]);

if ($checkAdmin->rowCount() === 0) {
    $stmt = $pdo->prepare(
        "INSERT INTO users (username, password, role)
         VALUES (?, ?, 'admin')"
    );
    $stmt->execute([
        "admin",
        password_hash("admin123", PASSWORD_DEFAULT)
    ]);
}

/* create client if missing */
$checkClient = $pdo->prepare("SELECT id FROM users WHERE username = ?");
$checkClient->execute(["client"]);

if ($checkClient->rowCount() === 0) {
    $stmt = $pdo->prepare(
        "INSERT INTO users (username, password, role)
         VALUES (?, ?, 'user')"
    );
    $stmt->execute([
        "client",
        password_hash("client123", PASSWORD_DEFAULT)
    ]);
}

echo "OK — setup complete.<br>
Admin: admin / admin123<br>
Client: client / client123";

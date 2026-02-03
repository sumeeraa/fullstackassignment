<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Real Estate</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="container">
    <header>
        <h1>Real Estate Listings</h1>
        <p>Property management and market overview</p>

        <?php if (isset($_SESSION['user_id'])): ?>
        <div class="nav-actions">
            <a href="index.php">Listings</a>
            <a href="logout.php">Logout</a>
        </div>
        <?php endif; ?>
    </header>

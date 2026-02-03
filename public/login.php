<?php
require_once "../config/db.php";
session_start();

$error = "";

if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] === 'admin') {
        header("Location: index.php");
    } else {
        header("Location: ../client/index.php");
    }
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && password_ve`rify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = $user['role'];

        if ($user['role'] === 'admin') {
            header("Location: index.php");
        } else {
            header("Location: ../client/index.php");
        }
        exit;
    } else {
        $error = "Invalid username or password";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login · Nestify Real Estate</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="login-page">

<div class="auth-wrapper">
    <div class="auth-card enhanced">

        <div class="auth-brand">
            <div class="auth-logo">
                Nestify<span>Real Estate</span>
            </div>
            <p class="auth-tagline">
                Property management & listings platform
            </p>
        </div>

        <div class="auth-divider"></div>

        <h2 class="auth-title">Sign in to your account</h2>

        <?php if ($error): ?>
            <div class="auth-error">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form method="post">
            <label>
                Username
                <input name="username" required>
            </label>

            <label>
                Password
                <input type="password" name="password" required>
            </label>

            <button type="submit" class="auth-btn">
                Sign in
            </button>
        </form>

       
    </div>
</div>

</body>
</html>

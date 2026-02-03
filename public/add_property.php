<?php
require_once "../includes/auth.php";
require_once "../config/db.php";
require_once "../includes/csrf.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (!verify_csrf($_POST['csrf_token'])) {
        die("Invalid CSRF token");
    }

    $imageName = null;

    if (!empty($_FILES['image']['name'])) {
        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png'];

        if (!in_array($ext, $allowed)) {
            die("Invalid image type");
        }

        $imageName = uniqid() . "." . $ext;
        move_uploaded_file(
            $_FILES['image']['tmp_name'],
            "../assets/uploads/" . $imageName
        );
    }

    $stmt = $pdo->prepare(
        "INSERT INTO properties 
        (title, location, price, property_type, description, image)
        VALUES (?, ?, ?, ?, ?, ?)"
    );

    $stmt->execute([
        $_POST['title'],
        $_POST['location'],
        $_POST['price'],
        $_POST['property_type'],
        $_POST['description'],
        $imageName
    ]);

    header("Location: index.php");
    exit;
}

require_once "../includes/header.php";
?>

<h2>Add Property</h2>

<form method="post" enctype="multipart/form-data">
    <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">

    <input name="title" placeholder="Property title" required>
    <input name="location" placeholder="Location" required>
    <input name="price" type="number" step="0.01" placeholder="Price" required>
    <input name="property_type" placeholder="Type">
    <textarea name="description" placeholder="Description"></textarea>

    <input type="file" name="image" accept=".jpg,.jpeg,.png">

    <button type="submit">Save Property</button>
</form>

</div>
</body>
</html>

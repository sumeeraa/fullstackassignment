<?php
require_once "../includes/auth.php";
require_once "../config/db.php";
require_once "../includes/csrf.php";

// validate id
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid request");
}

$id = $_GET['id'];

// fetch property
$stmt = $pdo->prepare("SELECT * FROM properties WHERE id = ?");
$stmt->execute([$id]);
$property = $stmt->fetch();

if (!$property) {
    die("Property not found");
}

// handle update
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (!verify_csrf($_POST['csrf_token'])) {
        die("Invalid CSRF token");
    }

    $stmt = $pdo->prepare(
        "UPDATE properties 
         SET title = ?, location = ?, price = ?, property_type = ?, description = ?
         WHERE id = ?"
    );

    $stmt->execute([
        $_POST['title'],
        $_POST['location'],
        $_POST['price'],
        $_POST['property_type'],
        $_POST['description'],
        $id
    ]);

    header("Location: index.php");
    exit;
}

require_once "../includes/header.php";
?>

<h2>Edit Property</h2>

<div class="card">
    <form method="post">
        <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">

        <input
            type="text"
            name="title"
            value="<?= htmlspecialchars($property['title']) ?>"
            required
        >

        <input
            type="text"
            name="location"
            value="<?= htmlspecialchars($property['location']) ?>"
            required
        >

        <input
            type="number"
            name="price"
            step="0.01"
            value="<?= htmlspecialchars($property['price']) ?>"
            required
        >

        <input
            type="text"
            name="property_type"
            value="<?= htmlspecialchars($property['property_type']) ?>"
        >

        <textarea name="description"><?= htmlspecialchars($property['description']) ?></textarea>

        <button type="submit">Update Property</button>
    </form>
</div>

<?php require_once "../includes/footer.php"; ?>

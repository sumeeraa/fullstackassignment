<?php
require_once "../config/db.php";

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid property");
}

$stmt = $pdo->prepare("SELECT * FROM properties WHERE id = ?");
$stmt->execute([$_GET['id']]);
$property = $stmt->fetch();

if (!$property) {
    die("Property not found");
}

require_once "header.php";
?>

<div class="container">
    <a href="index.php" class="back-link">← Back to listings</a>

    <div class="property-detail">
        <div class="detail-image">
            <?php if ($property['image']): ?>
                <img src="../assets/uploads/<?= htmlspecialchars($property['image']) ?>">
            <?php endif; ?>
        </div>

        <div class="detail-body">
            <h1><?= htmlspecialchars($property['title']) ?></h1>
            <div class="detail-price"><?= number_format($property['price'], 2) ?></div>
            <div class="detail-location"><?= htmlspecialchars($property['location']) ?></div>
            <div class="detail-type"><?= htmlspecialchars($property['property_type']) ?></div>

            <p class="detail-desc">
                <?= nl2br(htmlspecialchars($property['description'])) ?>
            </p>
        </div>
    </div>
</div>

</body>
</html>

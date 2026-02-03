<?php
require_once "../config/db.php";

$q = "%" . ($_GET['q'] ?? "") . "%";

$stmt = $pdo->prepare(
    "SELECT * FROM properties
     WHERE title LIKE ? OR location LIKE ?
     ORDER BY created_at DESC"
);

$stmt->execute([$q, $q]);
$properties = $stmt->fetchAll();

foreach ($properties as $p):
?>
<a href="property.php?id=<?= $p['id'] ?>" class="property-card">
    <div class="property-image">
        <?php if ($p['image']): ?>
            <img src="../assets/uploads/<?= htmlspecialchars($p['image']) ?>">
        <?php else: ?>
            <div class="image-placeholder">No Image</div>
        <?php endif; ?>
    </div>

    <div class="property-body">
        <div class="property-price">
            <?= number_format($p['price'], 2) ?>
        </div>

        <h3 class="property-title">
            <?= htmlspecialchars($p['title']) ?>
        </h3>

        <div class="property-location">
            <?= htmlspecialchars($p['location']) ?>
        </div>

        <p class="property-desc clamp">
            <?= htmlspecialchars($p['description']) ?>
        </p>
    </div>
</a>
<?php endforeach; ?>

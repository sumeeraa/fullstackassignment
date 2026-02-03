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
<tr class="main-row">
    <td class="col-title"><?= htmlspecialchars($p['title']) ?></td>
    <td class="col-location"><?= htmlspecialchars($p['location']) ?></td>
    <td class="col-price"><?= htmlspecialchars($p['price']) ?></td>
    <td class="col-type"><?= htmlspecialchars($p['property_type']) ?></td>
    <td><span class="toggle-btn">▾</span></td>
</tr>

<tr class="expand-row">
    <td colspan="5">
        <div class="expand-content">
            <?php if ($p['image']): ?>
                <img src="../assets/uploads/<?= htmlspecialchars($p['image']) ?>">
            <?php endif; ?>

            <div class="expand-text">
                <?= nl2br(htmlspecialchars($p['description'])) ?>
            </div>
        </div>
    </td>
</tr>
<?php endforeach; ?>

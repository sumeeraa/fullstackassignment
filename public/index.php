<?php
require_once "../includes/auth.php";
require_once "../config/db.php";
require_once "../includes/header.php";

$stmt = $pdo->query("SELECT * FROM properties ORDER BY created_at DESC");
$properties = $stmt->fetchAll();
?>


<div class="top-controls">
    <div class="search-box">
        <div class="search-wrapper">
            <input type="text" id="search" placeholder="Search by title or location">
            <div id="autocomplete" class="autocomplete-box"></div>
        </div>
    </div>

    <div class="add-wrapper">
        <a href="add_property.php" class="add-btn">+ Add Property</a>
    </div>
</div>

<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>Property</th>
                <th>Location</th>
                <th>Price</th>
                <th>Type</th>
                <th></th>
            </tr>
        </thead>
        <tbody id="results">
        <?php foreach ($properties as $p): ?>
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

                            <div class="action-buttons">
                                <a href="edit_property.php?id=<?= $p['id'] ?>" class="btn btn-edit">Edit</a>
                                <a href="delete_property.php?id=<?= $p['id'] ?>"
                                   class="btn btn-delete"
                                   onclick="return confirm('Delete this property?')">Delete</a>
                            </div>
                        </div>
                    </div>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<script src="../assets/js/search.js"></script>

<script>
document.addEventListener("click", function (e) {
    if (e.target.classList.contains("toggle-btn")) {
        const row = e.target.closest("tr");
        const next = row.nextElementSibling;

        document.querySelectorAll(".expand-row").forEach(r => r.style.display = "none");
        document.querySelectorAll(".toggle-btn").forEach(b => b.textContent = "▾");

        if (next.style.display !== "table-row") {
            next.style.display = "table-row";
            e.target.textContent = "▴";
        }
    }
});
</script>

</div>
</body>
</html>

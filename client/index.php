<?php
require_once "../config/db.php";

$stmt = $pdo->query("SELECT * FROM properties ORDER BY created_at DESC");
$properties = $stmt->fetchAll();

require_once "header.php";
?>



<div class="container">

    <section class="client-title">
        <h2>Available Properties</h2>

        <div class="client-search">
            <div class="search-wrapper">
                <input
                    type="text"
                    id="client-search"
                    placeholder="Search by property name or location"
                >
                <div id="client-autocomplete" class="autocomplete-box"></div>
            </div>
        </div>
    </section>

    <div class="client-grid" id="client-results">
        <?php foreach ($properties as $p): ?>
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
    </div>

</div>

<script src="search.js"></script>
</body>
</html>

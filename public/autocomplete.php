<?php
require_once "../config/db.php";

$q = $_GET['q'] ?? '';

if (strlen($q) < 2) exit;

$stmt = $pdo->prepare(
    "SELECT title FROM properties WHERE title LIKE ? LIMIT 5"
);
$stmt->execute(["%$q%"]);

foreach ($stmt->fetchAll() as $row) {
    echo "<div class='suggestion'>".htmlspecialchars($row['title'])."</div>";
}

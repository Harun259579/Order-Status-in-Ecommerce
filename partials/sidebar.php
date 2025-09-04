<?php
$catStmt = $DB_con->query("SELECT id, category_name FROM categories ORDER BY category_name");
$categories = $catStmt->fetchAll(PDO::FETCH_ASSOC);
?>

<aside class="left-sidebar p-3">
    <div class="sticky-sidebar">
        <h5 class="mb-3">Filter by Category</h5>
        <div id="catBox">
            <?php foreach($categories as $c): ?>
                <div class="cat-item mb-2">
                    <a href="#" class="category-link d-block" data-id="<?= (int)$c['id'] ?>">
                        <i class="fas fa-angle-right mr-2 text-muted"></i> <!-- Icon here -->
                        <?= htmlspecialchars($c['category_name']) ?>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
        <button id="clearFilter" class="btn btn-sm btn-outline-secondary mt-2">See All</button>
    </div>
</aside>

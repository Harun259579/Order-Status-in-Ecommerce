<?php
require_once __DIR__.'/partials/header.php';
require_once __DIR__.'/partials/navbar.php';
require_once __DIR__.'/admin/dbConfig.php';

$q = $_GET['q'] ?? '';
$q = trim($q);

if ($q !== '') {
    // Search by product name
    $stmt = $DB_con->prepare("SELECT * FROM products WHERE product_name LIKE ?");
    $stmt->execute(['%' . $q . '%']);
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
} else {
    $products = [];
}

function productsThumb($row) {
	if (!empty($row['product_image']) && file_exists(__DIR__.'/admin/uploads/'.$row['product_image'])) {
		return "admin/uploads/".htmlspecialchars($row['product_image']);
	}
	return "assets/images/myImage.png";
}

?>

<div class="container mt-4">
    <h4>Search Results for "<strong><?= htmlspecialchars($q) ?></strong>"</h4>
    <hr>
    <div class="row">
        <?php if (empty($products)): ?>
            <div class="col-12">
                <div class="alert alert-warning">No products found!</div>
            </div>
        <?php else: ?>
            <?php foreach ($products as $p): ?>
                <?php $img = productsThumb($p); ?>
               <div class="col-sm-6 col-md-4 col-lg-3 mb-3">     
    <div class="product-card h-100">
        <img src="<?= $img ?>" alt="<?= $p['product_name'] ?>">
        <div class="p-body">
            <h6 class="mb-1"><?= $p['product_name'] ?></h6>
            <div class="text-muted small mb-2">
                <?= $p['category_name'] ?? '--'?>
            </div>

            <div class="d-flex justify-content-between align-items-center">
                <span class="font-weight-bold">Price: <?= (int)$p['selling_price']?>$</span>

                <?php if(!empty($_SESSION['user_id'])): ?>
                    <form method="post" action="cart_add.php" class="m-0">
                        <input type="hidden" name="product_id" value="<?= (int)$p['id'] ?>">
                        <button type="submit" class="btn btn-outline-primary btn-sm">Add to Cart</button>
                    </form>
                    <?php else: ?>
                        <button type="button" class="btn btn-warning login-alert-btn">Login to Add Cart</button>
                <?php endif; ?>
                
            </div>
            
        </div>
    </div>
</div>
            <?php endforeach ?>
        <?php endif ?>
    </div>
</div>

<?php require_once __DIR__.'/partials/footer.php'; ?>

<?php require_once __DIR__.'/partials/header.php'?>
<?php require_once __DIR__.'/partials/navbar.php'?>

<?php


if (isset($_GET['cat_id']) && is_numeric($_GET['cat_id'])) {
    $cat_id = (int) $_GET['cat_id'];
    $stmt = $DB_con->prepare("SELECT * FROM products WHERE category_id = ?");
    $stmt->execute([$cat_id]);
} else {
    
    $stmt = $DB_con->query("SELECT * FROM products");
}

$products = $stmt->fetchAll(PDO::FETCH_ASSOC);


function productsThumb($row)
{
	if(!empty($row['product_image']) && file_exists(__DIR__.'/admin/uploads/'.$row['product_image']))
	{
		return "admin/uploads/".htmlspecialchars($row['product_image']);
	}
	if($row['book_type'] == 'downloadable' && !empty($row['virtual_file']))
	{
		return "admin/uploads/pdf-icon.png";
	}

	return "assets/images/myImage.png";
}


ob_start();


?>

<!-- card akare dekano  --><div class="container mt-4">
    <div class="row">
        <?php if(!$products): ?>
            <div class="col-12">
                <div class="alert alert-info">No Products Found!</div>
            </div>
        <?php else: ?>
            <?php foreach($products as $p):
                $img = productsThumb($p);
            ?>
                <div class="col-sm-6 col-md-4 col-lg-3 mb-3">
                    <div class="card h-100">
                        <img src="<?= $img ?>" class="card-img-top img-fluid" alt="<?= htmlspecialchars($p['product_name']) ?>">
                        <div class="card-body d-flex flex-column h-100">
                            <h6 class="mb-1"><?= htmlspecialchars($p['product_name']) ?></h6>
                            <div class="text-muted small mb-2">
                                <?= htmlspecialchars($p['category'] ?? '--') ?>
                            </div>
                            <div class="mt-auto d-flex justify-content-between align-items-center">
                                <span class="font-weight-bold">Price: <?= (int)$p['selling_price']?>$</span><br>
                            </div>
                            <div>
                            	 <a href="#" class="btn btn-sm btn-primary disabled">Buy Now</a>
			                <a href="#" class="btn btn-sm btn-outline-primary ">Add to Cart</a>
                            	
                            </div>
                           
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<?php


echo ob_get_clean();
?>




<?php require_once __DIR__.'/partials/footer.php'?>
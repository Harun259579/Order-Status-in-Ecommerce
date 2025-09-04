<div class="sidebar bg-dark text-white p-3" style="width: 250px; height: 100vh; position: fixed;">
	
	<div class="text-center mb-3">
		<?php

			if(!isset($_SESSION)) session_start();
			require_once __DIR__.'/../dbConfig.php';
			$admin_id = $_SESSION['admin_logged_in'] ?? null;

			$adminPhoto = 'default.jpg';
			$adminName = 'Admin';

			if($admin_id)
			{
				$stmt = $DB_con->prepare("SELECT * FROM admins WHERE id =?");
				$stmt->execute([$admin_id]);
				$admin = $stmt->fetch(PDO::FETCH_ASSOC);

				if($admin)
				{
					$adminPhoto = !empty($admin['photo']) ? $admin['photo'] : 'default.jpg';
					$adminName = $admin['username'];
				}
			}		

		?>

		<img src="../uploads/admins/<?= htmlspecialchars($adminPhoto) ?>" alt="No photo found" class="rounded-circle" width="80" height="80">

		<h5 class="mt-2"><?= htmlspecialchars($adminName) ?></h5>
	</div>

	<h4 class="mb-3">Admin Panel</h4>

	<a href="index.php?page=dashboard" class="d-block mb-2 text-white">Dashboard</a>
	<a href="index.php?page=products" class="d-block mb-2 text-white">Products</a>
	<a href="index.php?page=categories" class="d-block mb-2 text-white">Categories</a>
	<a href="index.php?page=attributes" class="d-block mb-2 text-white">Attributes</a>
	<a href="index.php?page=coupons" class="d-block mb-2 text-white">Coupons</a>

	<div class="mb-2">
		<a href="#inventorySubmenu" data-toggle="collapse" class="dropdown-toggle d-block text-white">Inventory</a>

		<ul class="collapse list-unstyled pl-3" id="inventorySubmenu">
			<li>
				<a href="index.php?page=stock_in" class="text-white d-block py-1">Stock In</a>
			</li>
			<li>
				<a href="index.php?page=stock_out" class="text-white d-block py-1">Stock Out</a>
			</li>
			<li>
				<a href="index.php?page=stock_by_products" class="text-white d-block py-1">Stock by Products</a>
			</li>
			<li>
				<a href="index.php?page=inventory_report" class="text-white d-block py-1">Reports</a>
			</li>
		</ul>
	</div>
	<a href="index.php?page=orders" id="menuOrders" class="sidebar-link d-flex align-items-center"><span>Orders</span>
		<span id="orderBadge" class="badge badge-danger badge-pill" style="display: none; font-size: .70rem; line-height: 1; padding: .15rem .35rem;">0
		</span>		
	</a>
	<!--User Feedback-->
	<a href="index.php?page=feedback" class="d-block mb-2 text-white">
		User Feedback
		<span id="fbCount" class="badge badge-pill badge-danger" style="margin-left: 6px;">0</span>
	</a>
	<a href="index.php?page=admin_profile" class="d-block mb-2 text-white">Change Profile</a>
	<a href="logout.php" class="d-block text-white">Logout</a>
</div>


<script type="text/javascript">
	(function pollFedback(){

		$.ajax({

			url: 'ajax/feedback_count.php',
			method: 'get',
			dataType: 'json'
		}).done(function(d){

			$('#fbCount').text((d && d.count) ? d.count : 0);
		}).always(function(){
			setTimeout(pollFedback, 2000);
		});
	})();
</script>
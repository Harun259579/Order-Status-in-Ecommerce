<?php
include('dbConfig.php');
require_once('../config/class.user.php');
?>

<!DOCTYPE html>
<html>
<head>
	<title>Dashboard</title>
</head>
<body>

</body>
</html><!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link
  rel="stylesheet"
  href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
/>
  
</head>
<body>




  <div id="main">
            <header class="mb-3">
                <a href="#" class="burger-btn d-block d-xl-none">
                    <i class="bi bi-justify fs-3"></i>
                </a>
            </header>
            <div class="page-content">
                <section class="row">
                    <div class="col-12 col-lg-12">
                        <div class="row row mb-4">
                            <div class="col-6 col-lg-3 col-md-6">
                                <div class="card bg-primary text-white" style="height: 100px;">
                                    <div class="card-body px-3 py-4-5">
                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="stats-icon">
                                                    <i class="fas fa-box fa-3x"></i>
                                                </div>
                                            </div>
                                            <div class="col-md-8">
                                                <h4 class=" font-semibold">Products</h4>
<?php 
$user = new USER(); 
?>
<h6 class="font-extrabold mb-0">
  <?php echo $user->dataCount('products'); ?>
</h6>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6 col-lg-3 col-md-6">
                                <div class="card bg-dark text-white"  style="height: 100px;">
                                    <div class="card-body px-3 py-4-5">
                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="stats-icon">
                                                    <i class="fas fa-users fa-3x"></i>
                                                </div>
                                            </div>
                                            <div class="col-md-8">
                                                <h4 class=" font-semibold">Customers</h4>
<?php 
$user = new USER(); 
?>
<h6 class="font-extrabold mb-0">
  <?php echo $user->dataCount('users'); ?>
</h6>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6 col-lg-3 col-md-6">
                                <div class="card bg-dark text-white"  style="height: 100px;">
                                    <div class="card-body px-3 py-4-5">
                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="stats-icon">
                                                    <i class="fas fa-user-tie fa-3x"></i>
                                                </div>
                                            </div>
                                            <div class="col-md-8">
                                                <h4 class=" font-semibold">Employee</h4>
<?php 
$user = new USER(); 
?>
<h6 class="font-extrabold mb-0">
  <?php echo $user->dataCount('admins'); ?>
</h6>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6 col-lg-3 col-md-6">
                                <div class="card bg-primary text-white"  style="height: 100px;">
                                    <div class="card-body px-3 py-4-5">
                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="stats-icon">
                                                    <i class="fas fa-ticket-alt fa-3x"></i>
                                                </div>
                                            </div>
                                            <div class="col-md-8">
                                                <h4 class="font-semibold">Coupons</h4>
<?php 
$user = new USER(); 
?>
<h6 class="font-extrabold mb-0">
  <?php echo $user->dataCount('coupons'); ?>
</h6>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                 
                    <div class="col-12 col-lg-12">
                        <div class="row">
                            <div class="col-6 col-lg-3 col-md-6">
                                <div class="card bg-info text-white"  style="height: 100px;">
                                    <div class="card-body px-3 py-4-5">
                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="stats-icon">
                                                    <i class="fas fa-clipboard-list fa-3x"></i>
                                                </div>
                                            </div>
                                            <div class="col-md-8">
                                                <h4 class=" font-semibold">Pending Orders</h4>
  <?php 
$user = new USER(); 
?>
<h6 class="font-extrabold mb-0">
    <?php echo $user->dataCountWhere('orders', "status = 'pending'"); ?>
</h6>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-6 col-lg-3 col-md-6">
                                <div class="card bg-danger text-white"  style="height: 100px;">
                                    <div class="card-body px-3 py-4-5">
                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="stats-icon">
                                                    <i class="fas fa-times-circle fa-3x"></i>
                                                </div>
                                            </div>
                                            <div class="col-md-8">
                                                <h4 class="font-semibold">Cancel Orders</h4>
                                                 <?php 
$user = new USER(); 
?>
<h6 class="font-extrabold mb-0">
    <?php echo $user->dataCountWhere('orders', "status = 'canceled'"); ?>
</h6>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6 col-lg-3 col-md-6">
                                <div class="card bg-success text-white"  style="height: 100px;">
                                    <div class="card-body px-3 py-4-5">
                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="stats-icon">
                                                    <i class="fas fa-check-circle fa-3x"></i>
                                                </div>
                                            </div>
                                            <div class="col-md-8">
                                                <h4 class=" font-semibold">Completed Orders</h4>
                                             <?php 
$user = new USER(); 
?>
<h6 class="font-extrabold mb-0">
    <?php echo $user->dataCountWhere('orders', "status = 'completed'"); ?>
</h6>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6 col-lg-3 col-md-6">
                                <div class="card bg-info text-white" style="height: 100px;">
                                    <div class="card-body px-3 py-4-5">
                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="stats-icon">
                                                    <i class="fas fa-comment fa-3x"></i>
                                                </div>
                                            </div>
                                            <div class="col-md-8">
                                                <h4 class=" font-semibold">User Feedback</h4>
<?php 
$user = new USER(); 
?>
<h6 class="font-extrabold mb-0">
  <?php echo $user->dataCount('contact_message'); ?>
</h6>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </section>
            </div>

        </div>
    </div>
</body>
</html>

<?php
if (session_status() === PHP_SESSION_NONE) session_start();

$BASE = defined('BASE_URL') ? BASE_URL : ( (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' ? 'https' : 'http') . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost') . '/ecommerce' );

$isLoggedIn = !empty($_SESSION['user_id']);
$userName   = $_SESSION['user_name'] ?? 'Account';

$cartCount = 0;
try 
{
 
  require_once __DIR__ . '/../admin/dbConfig.php'; // [ADDED]
  if ($isLoggedIn && isset($DB_con)) 
  {
    $uid = (int)$_SESSION['user_id'];

    //open carts
    $st = $DB_con->prepare("SELECT id FROM carts WHERE user_id = ? AND status = 'open' LIMIT 1");
    $st->execute([$uid]);
    $cartId = $st->fetch(PDO::FETCH_ASSOC)['id'] ?? null;

    if ($cartId) 
    {
      $st = $DB_con->prepare("SELECT COALESCE(SUM(qty),0) AS c FROM cart_items WHERE cart_id = ?");
      $st->execute([$cartId]);
      $cartCount = (int)($st->fetch(PDO::FETCH_ASSOC)['c'] ?? 0);
    }
  } 
  else 
  {
   
    if (!empty($_SESSION['cart']) && is_array($_SESSION['cart'])) 
    {
      foreach ($_SESSION['cart'] as $q) $cartCount += (int)$q;
    }
  }
} 
catch (Throwable $e) 
{
  
}
$catStmt = $DB_con->query("SELECT id, category_name FROM categories ORDER BY category_name");
$category = $catStmt->fetchAll(PDO::FETCH_ASSOC);

?>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
  <a class="navbar-brand" href="<?= $BASE ?>/index.php">
    <i class="fas fa-store"></i> My Shop
  </a>
  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#topNav"
          aria-controls="topNav" aria-expanded="false" aria-label="Toggle nav">
    <span class="navbar-toggler-icon"></span>
  </button>

  <div class="collapse navbar-collapse" id="topNav">
    <ul class="navbar-nav mr-auto">
      <li class="nav-item"><a class="nav-link" href="<?= $BASE ?>/index.php">
        <i class="fas fa-home"></i> Home
      </a></li>
      

<li class="nav-item dropdown">
    <a class="nav-link dropdown-toggle" href="#" id="allProductsMenu" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
        <i class="fas fa-user"></i> All Products
    </a>
    <div class="dropdown-menu" aria-labelledby="allProductsMenu">
        
        <a class="dropdown-item" href="all_products_show.php">All Products</a>
        
        <?php
        if (!empty($category)) {
            foreach ($category as $rows) {
                echo '<a class="dropdown-item" href="all_products_show.php?cat_id=' . $rows['id'] . '">' 
                    . htmlspecialchars($rows['category_name']) . '</a>';
            }
        } else {
            echo '<a class="dropdown-item disabled" href="#">Category Not Found</a>';
        }
        ?>
    </div>
</li>


      <li class="nav-item"><a class="nav-link" href="<?= $BASE ?>/about.php">
         <i class="fas fa-info-circle"></i> About Us
      </a></li>
      <li class="nav-item"><a class="nav-link" href="<?= $BASE ?>/contact_us.php">
        <i class="fas fa-envelope"></i> Contact
      </a></li>
    </ul>


      <!-- Search Form -->
    <form class="form-inline my-2 my-lg-0 mr-3" action="<?= $BASE ?>/search.php" method="GET">
      <input class="form-control mr-sm-2" type="search" name="q" placeholder="Search products..." aria-label="Search">
      <button class="btn btn-outline-light my-2 my-sm-0" type="submit">
        <i class="fas fa-search"></i>
      </button>
    </form>

    <ul class="navbar-nav">
      <?php if($isLoggedIn): ?>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="accMenu" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
            <i class="fas fa-user"></i>
           <?= $userName ?>
          </a>
          <div class="dropdown-menu dropdown-menu-right" aria-labelledby="accMenu">
            <a class="dropdown-item" href="#"><i class="fas fa-user-circle"></i> My Profile</a>
            <div class="dropdown-divider"></div>
            <a class="dropdown-item" href="<?= $BASE ?>/auth/logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
          </div>
        </li>
      <?php else: ?>
        <li class="nav-item">
          <button class="btn btn-outline-light mr-2" data-toggle="modal" data-target="#loginModal"> <i class="fas fa-sign-in-alt"></i> Login</button>
        </li>
        <li class="nav-item">
          <button class="btn btn-primary" data-toggle="modal" data-target="#registerModal"><i class="fas fa-user-plus"></i> Register</button>
        </li>
      <?php endif; ?>

       <!--Cart Icon Added -->
      <li class="nav-item ml-2">
        <a class="nav-link position-relative" href="<?= $BASE ?>/cart.php" title="View Cart">
          <i class="fas fa-shopping-cart"></i>
          <span id="navCartCount" class="badge badge-pill badge-danger <?= ($cartCount > 0 ? '' : 'd-none') ?>" style="position: absolute; top: 2px; transform: translate(50%, -50%); font-size: 11px; min-width: 18px;">          
            <?= $cartCount ?>
          </span>
        </a>
      </li>
    </ul>
  </div>
</nav>
<?php if(!$isLoggedIn):?>
<!--Login Modal-->
<div class="modal fade" id="loginModal">
  <div class="modal-dialog modal-dialog-centered">
    <form class="modal-content" method="post" action="<?= $BASE ?>/auth/login.php">
      <div class="modal-header">
        <h5 class="modal-title" id="loginTitle">Login to your account</h5>
        <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
      </div>
      <div class="modal-body">
        <div class="form-group">
          <label>Email:</label>
          <input type="email" name="email" class="form-control" required autocomplete="email">
        </div>
        <div class="form-group">
          <label>Password:</label>
          <input type="password" name="password" class="form-control" required autocomplete="current-password">
        </div>
        <small>
          <a href="<?= $BASE ?>/auth/fpass.php">Forgot Password?</a>
        </small>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-link" data-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-dark">Login</button>
      </div>
    </form>
  </div>
</div>

<!-- Register Modal -->
<div class="modal fade" id="registerModal">
  <div class="modal-dialog modal-dialog-centered">
    <form class="modal-content" method="post" action="<?= $BASE ?>/auth/register.php">
      <div class="modal-header">
        <h5 class="modal-title" id="registerTitle">Create an Account</h5>
        <button type="button" class="close" data-dismiss="modal">
          <span>&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <div class="form-group">
          <label>Username:</label>
          <input type="text" name="username" class="form-control" required autocomplete="username">
        </div>

        <div class="form-group">
          <label>Email:</label>
          <input type="email" name="email" class=" form-control" required autocomplete="email">
        </div>
        <div class="form-group">
          <label>Password</label>
          <input type="password" name="password" class="form-control" required autocomplete="new-password" minlength="6">
        </div>

        <div class="form-group">
          <label>Confirm Password</label>
          <input type="password" name="cpassword" class="form-control" required autocomplete="new-password" minlength="6">
          <small class="text-muted">By creating an account, you agree to our terms.</small>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-link" data-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-primary">Register</button>
        </div>
      </div>
    </form>
  </div>
</div>
<?php endif; ?>


<!-- jQuery + Bootstrap -->
<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>

<script> 

  window.updateNavCartBadge = function(totalQty)
  {
    var badge = document.getElementById('navCartCount');
    if (!badge) return;
    badge.textContent = (parseInt(totalQty,10) || 0);
  };
</script>

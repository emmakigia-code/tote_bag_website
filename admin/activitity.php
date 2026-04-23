<?php
include($_SERVER['DOCUMENT_ROOT'] . "/tots/config/database.php");

$total_users = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$total_categories = $pdo->query("SELECT COUNT(*) FROM categories")->fetchColumn();
$total_products = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
$total_orders = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
?>

<div class="row" style="padding-top: 10vh;">

  <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6">
    <div class="card card-stats">
      <div class="card-header card-header-warning card-header-icon">
        <div class="card-icon"><i class="material-icons">content_copy</i></div>
        <p class="card-category">Total Users</p>
        <h3 class="card-title"><?php echo $total_users; ?></h3>
      </div>
    </div>
  </div>

  <div class="col-xl-3">
    <div class="card card-stats">
      <div class="card-header card-header-success card-header-icon">
        <div class="card-icon"><i class="material-icons">store</i></div>
        <p class="card-category">Categories</p>
        <h3 class="card-title"><?php echo $total_categories; ?></h3>
      </div>
    </div>
  </div>

  <div class="col-xl-3">
    <div class="card card-stats">
      <div class="card-header card-header-danger card-header-icon">
        <div class="card-icon"><i class="material-icons">shopping_cart</i></div>
        <p class="card-category">Products</p>
        <h3 class="card-title"><?php echo $total_products; ?></h3>
      </div>
    </div>
  </div>

  <div class="col-xl-3">
    <div class="card card-stats">
      <div class="card-header card-header-info card-header-icon">
        <div class="card-icon"><i class="material-icons">receipt</i></div>
        <p class="card-category">Orders</p>
        <h3 class="card-title"><?php echo $total_orders; ?></h3>
      </div>
    </div>
  </div>

</div>
<?php
require 'config/database.php';

$search = "";

if (isset($_GET['search']) && !empty(trim($_GET['search']))) {
    $search = trim($_GET['search']);

    $stmt = $pdo->prepare("SELECT * FROM products WHERE name LIKE :search");
    $stmt->execute([':search' => "%$search%"]);
} else {
    $stmt = $pdo->prepare("SELECT * FROM products");
    $stmt->execute();
}

$products = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Search Results</title>
    <link rel="stylesheet" href="assets/css/style.css">

    <style>
        .product-list {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            padding: 20px;
        }

        .product-card {
            border: 1px solid #ddd;
            border-radius: 10px;
            overflow: hidden;
            text-align: center;
            background: #fff;
        }

        .card-banner {
            height: 220px;
            background: #f5f5f5;
        }

        .product-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .card-content {
            padding: 10px;
        }

        .card-price {
            color: #e63946;
            font-weight: bold;
        }

        @media (max-width: 992px) {
            .product-list { grid-template-columns: repeat(2, 1fr); }
        }

        @media (max-width: 600px) {
            .product-list { grid-template-columns: 1fr; }
        }
    </style>
</head>

<body>

<section class="section product">
<div class="container">

<h2 class="h2 section-title">Products</h2>

<?php if (!empty($search)) { ?>
<p>Results for "<strong><?php echo htmlspecialchars($search); ?></strong>"</p>
<?php } ?>

<ul class="product-list">

<?php if (!empty($products)) { ?>

<?php foreach ($products as $product) { ?>

<li class="product-card">

<div class="card-banner">
<img src="assets/images/<?php echo trim($product['image']); ?>" class="product-img">
</div>

<div class="card-content">
<h3><?php echo htmlspecialchars($product['name']); ?></h3>
<p class="card-price">Ksh <?php echo $product['price']; ?></p>

<form action="add_to_cart.php" method="POST">
<input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
<button type="submit" class="add-to-cart">
        🛒 Add to Cart
    </button>
</form>

</div>

</li>

<?php } ?>

<?php } else { ?>

<p>No products found</p>

<?php } ?>

</ul>

</div>
</section>

</body>
</html>
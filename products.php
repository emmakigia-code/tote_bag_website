<?php
require_once 'config/database.php';

// Get filters
$search = $_GET['search'] ?? '';
$category = $_GET['category'] ?? null;

// Build query dynamically
$sql = "SELECT * FROM products WHERE 1";
$params = [];

if (!empty($search)) {
    $sql .= " AND (name LIKE ? OR description LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

if (!empty($category)) {
    $sql .= " AND category_id = ?";
    $params[] = $category;
}

$sql .= " ORDER BY created_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);

$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Products</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 0;
      background: #f9f9f9;
    }

    .container {
      width: 90%;
      margin: auto;
      padding: 20px 0;
    }

    h1 {
      text-align: center;
    }

    /* Search bar */
    .search-bar {
      display: flex;
      justify-content: center;
      margin-bottom: 20px;
    }

    .search-bar input {
      padding: 10px;
      width: 250px;
      border: 1px solid #ccc;
      border-radius: 5px 0 0 5px;
      outline: none;
    }

    .search-bar button {
      padding: 10px 15px;
      border: none;
      background: #000;
      color: #fff;
      cursor: pointer;
      border-radius: 0 5px 5px 0;
    }

    /* Product grid */
    .product-container {
      display: flex;
      flex-wrap: wrap;
      gap: 20px;
      justify-content: center;
    }

    .product-card {
      background: #fff;
      width: 250px;
      padding: 15px;
      border-radius: 10px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
      text-align: center;
    }

    .product-card img {
      width: 100%;
      height: 200px;
      object-fit: cover;
      border-radius: 8px;
    }

    .product-card h3 {
      margin: 10px 0 5px;
    }

    .product-card p {
      font-size: 14px;
      color: #555;
    }

    .price {
      font-weight: bold;
      margin: 10px 0;
    }

    .badge {
      display: inline-block;
      background: red;
      color: white;
      padding: 4px 8px;
      font-size: 12px;
      border-radius: 5px;
      margin-bottom: 8px;
    }

    .btn {
      display: inline-block;
      margin-top: 10px;
      padding: 8px 12px;
      background: orange;
      color: white;
      text-decoration: none;
      border-radius: 5px;
    }

    .btn:hover {
      background: #333;
    }

    .no-products {
      text-align: center;
      margin-top: 30px;
    }

  </style>
</head>
<body>

<div class="container">

  <h1>Our Products</h1>

  <!-- Search -->
  <form class="search-bar" method="GET">
    <input type="text" name="search" placeholder="Search products..." value="<?= htmlspecialchars($search); ?>">
    <button type="submit">Search</button>
  </form>

  <!-- Products -->
  <div class="product-container">

    <?php if (count($products) > 0): ?>

      <?php foreach ($products as $product): ?>

        <div class="product-card">

          <?php if ($product['is_special']): ?>
            <div class="badge">🔥 Special</div>
          <?php endif; ?>

          <img src="assets/images/<?= htmlspecialchars($product['image']); ?>" 
               alt="<?= htmlspecialchars($product['name']); ?>">

          <h3><?= htmlspecialchars($product['name']); ?></h3>

          <p><?= htmlspecialchars($product['description']); ?></p>

          <div class="price">Ksh <?= number_format($product['price']); ?></div>

          <a href="wishlist.php?add=<?= $product['id']; ?>" class="btn">
            Add to Wishlist
          </a>

        </div>

      <?php endforeach; ?>

    <?php else: ?>

      <div class="no-products">
        <p>No products found.</p>
      </div>

    <?php endif; ?>

  </div>

</div>

</body>
</html>
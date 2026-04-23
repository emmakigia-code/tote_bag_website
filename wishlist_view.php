<?php
session_start();
require_once 'config/database.php';

$wishlist = $_SESSION['wishlist'] ?? [];
$products = [];

if (!empty($wishlist)) {
    $ids = implode(',', $wishlist);
    $stmt = $pdo->query("SELECT * FROM products WHERE id IN ($ids)");
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>My Wishlist</title>

  <style>
    body {
      font-family: Arial;
      background: #f5f5f5;
      margin: 0;
    }

    .header {
      padding: 20px;
      background: #fff;
      border-bottom: 1px solid #ddd;
      text-align: center;
    }

    .header h1 {
      margin: 0;
    }

    .container {
      padding: 20px;
    }

    /* GRID */
    .grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
      gap: 20px;
    }

    /* CARD */
    .card {
      background: #fff;
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 4px 10px rgba(0,0,0,0.08);
      transition: 0.2s;
    }

    .card:hover {
      transform: translateY(-5px);
    }

    .card img {
      width: 100%;
      height: 180px;
      object-fit: cover;
    }

    .card-body {
      padding: 12px;
    }

    .card-body h3 {
      margin: 5px 0;
      font-size: 16px;
    }

    .price {
      color: #28a745;
      font-weight: bold;
      margin-bottom: 10px;
    }

    /* BUTTONS */
    .btn {
      display: inline-block;
      padding: 8px 10px;
      margin: 3px 0;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      font-size: 14px;
      width: 100%;
    }

    .cart-btn {
      background: black;
      color: #fff;
    }

    .remove-btn {
      background: red;
      color: #fff;
    }

    /* EMPTY STATE */
    .empty {
      text-align: center;
      padding: 60px;
      color: #777;
    }

    .empty h2 {
      margin-bottom: 10px;
    }
  </style>
</head>

<body>

<div class="header">
  <h1>❤️ My Wishlist</h1>
</div>

<div class="container">

<?php if (empty($products)): ?>

  <div class="empty">
    <h2>Your wishlist is empty</h2>
    <p>Add items you love ❤️</p>
    <a href="index.php">← Go Shopping</a>
  </div>

<?php else: ?>

  <div class="grid">

  <?php foreach ($products as $product): ?>

    <div class="card">

      <img src="assets/images/<?= $product['image']; ?>">

      <div class="card-body">

        <h3><?= htmlspecialchars($product['name']); ?></h3>

        <p class="price">Ksh <?= $product['price']; ?></p>

        <!-- ADD TO CART -->
       <button class="btn cart-btn"
  onclick="addToCart(<?= $product['id']; ?>)">
  🛒 Add to Cart
</button>

        <!-- REMOVE -->
        <button 
          class="btn remove-btn"
          onclick="removeFromWishlist(<?= $product['id']; ?>, this)">
          ❌ Remove
        </button>

      </div>

    </div>

  <?php endforeach; ?>

  </div>

<?php endif; ?>

</div>

<!-- JS -->
<script>
function removeFromWishlist(productId, btn) {
    fetch("wishlist_action.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/x-www-form-urlencoded"
        },
        body: "action=remove&product_id=" + productId
    })
    .then(res => res.json())
    .then(data => {
        document.getElementById("wishlist-count").innerText = data.count;

        btn.closest(".card").remove();

        // reload if empty
        if (data.count === 0) {
            location.reload();
        }
    });
}
</script>

</body>
</html>
<?php
require_once 'C:\xampp\htdocs\tots\config\database.php';

$user_id = 1;

$stmt = $pdo->prepare("
    SELECT products.* 
    FROM wishlist 
    JOIN products ON wishlist.product_id = products.id 
    WHERE wishlist.user_id = ?
");
$stmt->execute([$user_id]);

$items = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
<title>Wishlist</title>

<style>
body {
  margin: 0;
  font-family: Arial;
  background: #f5f5f5;
}

.header {
  padding: 30px;
  background: #fff;
  border-bottom: 1px solid #ddd;
}

.section {
  padding: 20px 30px;
}

.grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
  gap: 20px;
}

.card {
  background: #fff;
  border-radius: 10px;
  overflow: hidden;
  box-shadow: 0 2px 6px rgba(0,0,0,0.1);
}

.card img {
  width: 100%;
  height: 180px;
  object-fit: cover;
}

.card-body {
  padding: 10px;
}

.price {
  color: #28a745;
  font-weight: bold;
}

.remove {
  display: inline-block;
  margin-top: 8px;
  color: red;
}
</style>
</head>

<body>

<div class="header">
  <h1>🎁 My Wishlist</h1>
</div>

<div class="section">

<?php if (empty($items)): ?>
  <p>Your wishlist is empty.</p>
<?php else: ?>

<div class="grid">
<?php foreach ($items as $item): ?>
  <div class="card">
    <img src="images/<?php echo $item['image']; ?>">

    <div class="card-body">
      <h3><?php echo $item['name']; ?></h3>
      <p class="price">$<?php echo $item['price']; ?></p>

      <a class="remove" href="remove_wishlist.php?id=<?php echo $item['id']; ?>">
        ❌ Remove
      </a>
    </div>
  </div>
<?php endforeach; ?>
</div>

<?php endif; ?>

</div>

</body>
</html>
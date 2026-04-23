<?php
require_once 'C:\xampp\htdocs\tots\config\database.php';

$user_id = 1;
$product_id = $_GET['id'];

$stmt = $pdo->prepare("DELETE FROM wishlist WHERE user_id=? AND product_id=?");
$stmt->execute([$user_id, $product_id]);

header("Location: wishlist.php");
exit();
?>
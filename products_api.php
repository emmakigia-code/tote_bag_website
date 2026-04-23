<?php
require_once 'C:\xampp\htdocs\tots\config\database.php';

$stmt = $pdo->prepare("
    SELECT products.*, categories.type 
    FROM products 
    JOIN categories ON products.category_id = categories.id
");

$stmt->execute();
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($products);
?>
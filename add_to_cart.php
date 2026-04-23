<?php
session_start();
require_once 'config/database.php';

/* -----------------------------
   REQUIRE LOGIN
------------------------------*/
if (!isset($_SESSION['user'])) {
    $_SESSION['error'] = "Please login to add items to cart.";
    header("Location: login.php");
    exit();
}

/* -----------------------------
   INIT CART
------------------------------*/
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

/* -----------------------------
   ADD TO CART
------------------------------*/
if (isset($_POST['product_id'])) {

    $id = (int) $_POST['product_id'];

    // Get product from DB
    $stmt = $pdo->prepare("SELECT id, name, price, image FROM products WHERE id = ?");
    $stmt->execute([$id]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($product) {

        // If already in cart → increase quantity
        if (isset($_SESSION['cart'][$id])) {
            $_SESSION['cart'][$id]['quantity']++;
        } else {
            $_SESSION['cart'][$id] = [
                "id" => $product['id'],
                "name" => $product['name'],
                "price" => $product['price'],
                "image" => $product['image'],
                "quantity" => 1
            ];
        }
    }

    // Redirect back
    header("Location: " . $_SERVER['HTTP_REFERER']);
    exit();
}
?>
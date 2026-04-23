<?php
session_start();
require_once 'config/database.php';

/* -----------------------------
   REQUIRE LOGIN
------------------------------*/
if (!isset($_SESSION['user'])) {
    echo "login_required";
    exit();
}

/* -----------------------------
   GET USER ID
   (adjust depending on your login system)
------------------------------*/
$user_id = $_SESSION['user']['id'] ?? null;

if (!$user_id) {
    echo "error";
    exit();
}

/* -----------------------------
   VALIDATE PRODUCT
------------------------------*/
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!isset($_POST['product_id'])) {
        echo "error";
        exit();
    }

    $product_id = (int) $_POST['product_id'];

    /* -----------------------------
       CHECK IF EXISTS
    ------------------------------*/
    $check = $pdo->prepare("
        SELECT id 
        FROM wishlist 
        WHERE user_id = ? AND product_id = ?
    ");
    $check->execute([$user_id, $product_id]);

    if ($check->rowCount() == 0) {

        $insert = $pdo->prepare("
            INSERT INTO wishlist (user_id, product_id) 
            VALUES (?, ?)
        ");
        $insert->execute([$user_id, $product_id]);

        echo "added";

    } else {
        echo "exists";
    }
}
?>
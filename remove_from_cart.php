<?php
session_start();
require_once 'config/database.php';

$session_id = session_id();
$product_id = $_GET['id'];

$stmt = $conn->prepare("DELETE FROM cart WHERE session_id=? AND product_id=?");
$stmt->bind_param("si", $session_id, $product_id);
$stmt->execute();

header("Location: cart.php");
?>
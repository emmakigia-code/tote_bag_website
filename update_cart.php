<?php
session_start();

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

if (isset($_GET['action'], $_GET['id'])) {

    $id = $_GET['id'];

    if (isset($_SESSION['cart'][$id])) {

        switch ($_GET['action']) {

            case 'plus':
                $_SESSION['cart'][$id]['quantity']++;
                break;

            case 'minus':
                $_SESSION['cart'][$id]['quantity']--;
                if ($_SESSION['cart'][$id]['quantity'] <= 0) {
                    unset($_SESSION['cart'][$id]);
                }
                break;

            case 'remove':
                unset($_SESSION['cart'][$id]);
                break;
        }
    }
}

header("Location: cart.php");
exit();
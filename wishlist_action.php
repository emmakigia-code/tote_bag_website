<?php
session_start();

if (!isset($_SESSION['wishlist'])) {
    $_SESSION['wishlist'] = [];
}

$response = ['count' => count($_SESSION['wishlist'])];

if (isset($_POST['action']) && isset($_POST['product_id'])) {

    $id = (int) $_POST['product_id'];

    // ADD
    if ($_POST['action'] === 'add') {

        if (!in_array($id, $_SESSION['wishlist'])) {
            $_SESSION['wishlist'][] = $id;
        }

    }

    // REMOVE
    if ($_POST['action'] === 'remove') {

        $_SESSION['wishlist'] = array_values(array_filter(
            $_SESSION['wishlist'],
            fn($item) => $item != $id
        ));
    }

    $response['count'] = count($_SESSION['wishlist']);
}

echo json_encode($response);
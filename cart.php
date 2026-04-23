<?php
session_start();

$cart = $_SESSION['cart'] ?? [];
$total = 0;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Cart</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
        }

        .container {
            width: 80%;
            margin: auto;
            padding: 20px;
        }

        .cart-item {
            background: #fff;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 15px;
            margin-bottom: 15px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }

        .cart-item img {
            width: 80px;
            border-radius: 8px;
        }

        .info {
            flex: 1;
            margin-left: 15px;
        }

        .qty {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .btn {
            padding: 5px 10px;
            border: none;
            cursor: pointer;
            border-radius: 5px;
            text-decoration: none;
        }

        .plus { background: #4CAF50; color: white; }
        .minus { background: #ff9800; color: white; }
        .remove { background: #f44336; color: white; }

        .total {
            text-align: right;
            font-size: 20px;
            font-weight: bold;
            margin-top: 20px;
        }
    </style>
</head>

<body>

<div class="container">

<h2>Your Cart 🛒</h2>

<?php if (empty($cart)): ?>
    <p>Your cart is empty.</p>
<?php else: ?>

    <?php foreach ($cart as $id => $item): ?>

        <?php
            $subtotal = $item['price'] * $item['quantity'];
            $total += $subtotal;
        ?>

        <div class="cart-item">

            <img src="./assets/images/<?php echo $item['image']; ?>">

            <div class="info">
                <h3><?php echo $item['name']; ?></h3>
                <p>KES <?php echo $item['price']; ?></p>
                <p>Subtotal: KES <?php echo $subtotal; ?></p>
            </div>

            <div class="qty">

                <a class="btn minus" href="update_cart.php?action=minus&id=<?php echo $id; ?>">-</a>

                <strong><?php echo $item['quantity']; ?></strong>

                <a class="btn plus" href="update_cart.php?action=plus&id=<?php echo $id; ?>">+</a>

                <a class="btn remove" href="update_cart.php?action=remove&id=<?php echo $id; ?>">Remove</a>

            </div>

        </div>

    <?php endforeach; ?>

    <div class="total">
        Total: KES <?php echo $total; ?>
    </div>

<?php endif; ?>

</div>

</body>
</html>
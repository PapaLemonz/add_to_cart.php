<?php
session_start();
require 'db.php';

$cart = $_SESSION['cart'] ?? [];
$total = 0;

if (empty($cart)) {
    echo '<!DOCTYPE html>
<html>
<head>
    <title>Cart</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="empty-cart">Cart is empty</div>
    <a href="index.php">Continue Shopping</a>
</body>
</html>';
    exit;
}

// SECURE: Use prepared statements to prevent SQL injection
$ids = array_keys($cart);
$placeholders = implode(',', array_fill(0, count($ids), '?'));

$stmt = $conn->prepare("SELECT * FROM products WHERE id IN ($placeholders)");
$stmt->execute($ids);
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Cart</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <h2>Grocery Receipt 🛒</h2>

    <table>
        <tr>
            <th>Item</th>
            <th>Price (RM)</th>
            <th>Qty</th>
            <th>Subtotal</th>
            <th>Actions</th>
        </tr>

        <?php foreach ($products as $product): 
            $qty = $cart[$product['id']];
            $subtotal = $product['price'] * $qty;
            $total += $subtotal;
        ?>
        <tr>
            <td><?= htmlspecialchars($product['name']) ?></td>
            <td><?= number_format($product['price'], 2) ?></td>
            <td><?= $qty ?></td>
            <td><?= number_format($subtotal, 2) ?></td>
            <td>
                <div class="qty-controls">
                    <form method="POST" action="update_cart.php" style="display:inline;">
                        <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                        <input type="hidden" name="action" value="increase">
                        <button type="submit" class="qty-btn">+</button>
                    </form>
                    <form method="POST" action="update_cart.php" style="display:inline;">
                        <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                        <input type="hidden" name="action" value="decrease">
                        <button type="submit" class="qty-btn">-</button>
                    </form>
                    <form method="POST" action="update_cart.php" style="display:inline;">
                        <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                        <input type="hidden" name="action" value="remove">
                        <button type="submit" class="remove-btn">Remove</button>
                    </form>
                </div>
            </td>
        </tr>
        <?php endforeach; ?>

        <tr class="total-row">
            <td colspan="3"><b>Total</b></td>
            <td colspan="2"><b>RM <?= number_format($total, 2) ?></b></td>
        </tr>
    </table>

    <br>
    <a href="index.php">Continue Shopping</a>
</body>
</html>

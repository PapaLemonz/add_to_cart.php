<?php
session_start();
require 'db.php';

// Fetch products from DB
$stmt = $conn->query("SELECT * FROM products");
$products = $stmt->fetchAll();

// Get cart items for receipt display
$cart = $_SESSION['cart'] ?? [];
$cartTotal = 0;
$cartItems = [];

if (!empty($cart)) {
    $ids = array_keys($cart);
    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    $stmt = $conn->prepare("SELECT * FROM products WHERE id IN ($placeholders)");
    $stmt->execute($ids);
    $cartItems = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Grocery Store</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <h2>Select Item</h2>

    <?php foreach ($products as $product): ?>
        <form method="POST" action="add_to_cart.php" class="product-card">
            <div class="product-info">
                <div class="product-name"><?= htmlspecialchars($product['name']) ?></div>
                <div class="product-price">RM <?= number_format($product['price'], 2) ?></div>
            </div>
            <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
            <button type="submit">Add to Cart</button>
        </form>
    <?php endforeach; ?>

    <!-- Receipt Section - Always Visible -->
    <div class="receipt-section">
        <h2>🛒 Your Receipt</h2>
        
        <?php if (empty($cart)): ?>
            <div class="empty-cart">Cart is empty - Add items above</div>
        <?php else: ?>
            <table>
                <tr>
                    <th>Item</th>
                    <th>Price (RM)</th>
                    <th>Qty</th>
                    <th>Subtotal</th>
                    <th>Actions</th>
                </tr>

                <?php foreach ($cartItems as $item): 
                    $qty = $cart[$item['id']];
                    $subtotal = $item['price'] * $qty;
                    $cartTotal += $subtotal;
                ?>
                <tr>
                    <td><?= htmlspecialchars($item['name']) ?></td>
                    <td><?= number_format($item['price'], 2) ?></td>
                    <td><?= $qty ?></td>
                    <td><?= number_format($subtotal, 2) ?></td>
                    <td>
                        <div class="qty-controls">
                            <form method="POST" action="update_cart.php" style="display:inline;">
                                <input type="hidden" name="product_id" value="<?= $item['id'] ?>">
                                <input type="hidden" name="action" value="increase">
                                <button type="submit" class="qty-btn">+</button>
                            </form>
                            <form method="POST" action="update_cart.php" style="display:inline;">
                                <input type="hidden" name="product_id" value="<?= $item['id'] ?>">
                                <input type="hidden" name="action" value="decrease">
                                <button type="submit" class="qty-btn">-</button>
                            </form>
                            <form method="POST" action="update_cart.php" style="display:inline;">
                                <input type="hidden" name="product_id" value="<?= $item['id'] ?>">
                                <input type="hidden" name="action" value="remove">
                                <button type="submit" class="remove-btn">Remove</button>
                            </form>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>

                <tr class="total-row">
                    <td colspan="3"><b>Total</b></td>
                    <td colspan="2"><b>RM <?= number_format($cartTotal, 2) ?></b></td>
                </tr>
            </table>
        <?php endif; ?>
    </div>
</body>
</html>

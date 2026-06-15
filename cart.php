<?php
require_once 'config.php';

// Handle remove item
if (isset($_GET['remove'])) {
    $remove_id = (int)$_GET['remove'];
    if (isset($_SESSION['cart'])) {
        foreach ($_SESSION['cart'] as $key => $item) {
            if ($item['id'] == $remove_id) {
                unset($_SESSION['cart'][$key]);
                $_SESSION['cart'] = array_values($_SESSION['cart']);
                $_SESSION['message'] = "Item removed from cart";
                header("Location: cart.php");
                exit;
            }
        }
    }
}

// Handle update quantity
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update'])) {
    if (isset($_SESSION['cart'])) {
        foreach ($_POST['quantity'] as $key => $qty) {
            $qty = (int)$qty;
            if ($qty <= 0) {
                unset($_SESSION['cart'][$key]);
            } else {
                $_SESSION['cart'][$key]['quantity'] = $qty;
            }
        }
        $_SESSION['cart'] = array_values($_SESSION['cart']);
        $_SESSION['message'] = "Cart updated!";
        header("Location: cart.php");
        exit;
    }
}

// Handle clear cart
if (isset($_GET['clear'])) {
    unset($_SESSION['cart']);
    $_SESSION['message'] = "Cart cleared";
    header("Location: cart.php");
    exit;
}

// Calculate totals
 $cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
 $subtotal = 0;
foreach ($cart as $item) {
    $subtotal += $item['price'] * $item['quantity'];
}
 $delivery_fee = $subtotal > 0 ? 3.99 : 0;
 $total = $subtotal + $delivery_fee;

// Count cart items
 $cart_count = 0;
foreach ($cart as $item) {
    $cart_count += $item['quantity'];
}

// Get message and clear it
 $message = isset($_SESSION['message']) ? $_SESSION['message'] : '';
unset($_SESSION['message']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FoodGo - Your Cart</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <!-- Header -->
    <header class="header">
        <div class="container">
            <div class="header-content">
                <h1 class="logo">🍕 FoodGo</h1>
                <a href="index.php" class="cart-btn">← Back to Menu</a>
            </div>
        </div>
    </header>

    <!-- Message -->
    <?php if ($message): ?>
        <div class="alert alert-success"><?php echo htmlspecialchars($message); ?></div>
    <?php endif; ?>

    <!-- Cart Content -->
    <section class="cart-section">
        <div class="container">
            <h2 class="page-title">Your Cart</h2>

            <?php if (empty($cart)): ?>
                <div class="empty-cart">
                    <p>🛒 Your cart is empty</p>
                    <a href="index.php" class="btn">Browse Menu</a>
                </div>
            <?php else: ?>
                <form method="POST" action="cart.php">
                    <div class="cart-table">
                        <div class="cart-header">
                            <span>Item</span>
                            <span>Price</span>
                            <span>Qty</span>
                            <span>Subtotal</span>
                            <span>Action</span>
                        </div>

                        <?php foreach ($cart as $key => $item): ?>
                            <div class="cart-row">
                                <span class="cart-item-name"><?php echo htmlspecialchars($item['name']); ?></span>
                                <span>$<?php echo number_format($item['price'], 2); ?></span>
                                <span>
                                    <input type="number" name="quantity[<?php echo $key; ?>]"
                                           value="<?php echo $item['quantity']; ?>"
                                           min="1" max="20" class="qty-input">
                                </span>
                                <span>$<?php echo number_format($item['price'] * $item['quantity'], 2); ?></span>
                                <span>
                                    <a href="cart.php?remove=<?php echo $item['id']; ?>" class="remove-btn">✕</a>
                                </span>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="cart-actions">
                        <button type="submit" name="update" class="btn btn-outline">Update Cart</button>
                        <a href="cart.php?clear=1" class="btn btn-danger">Clear Cart</a>
                    </div>
                </form>

                <!-- Cart Summary -->
                <div class="cart-summary">
                    <div class="summary-row">
                        <span>Subtotal</span>
                        <span>$<?php echo number_format($subtotal, 2); ?></span>
                    </div>
                    <div class="summary-row">
                        <span>Delivery Fee</span>
                        <span>$<?php echo number_format($delivery_fee, 2); ?></span>
                    </div>
                    <div class="summary-row total">
                        <span>Total</span>
                        <span>$<?php echo number_format($total, 2); ?></span>
                    </div>
                    <a href="order.php" class="btn btn-primary btn-full">Proceed to Checkout</a>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <p>&copy; 2025 FoodGo. All rights reserved.</p>
        </div>
    </footer>

</body>
</html>
<?php
require_once 'config.php';

// Redirect if cart is empty
if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    header("Location: index.php");
    exit;
}

// Calculate totals
 $cart = $_SESSION['cart'];
 $subtotal = 0;
foreach ($cart as $item) {
    $subtotal += $item['price'] * $item['quantity'];
}
 $delivery_fee = 3.99;
 $total = $subtotal + $delivery_fee;

// Handle form submission
 $error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = trim($_POST['name'] ?? '');
    $phone   = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');

    // Validate inputs
    if (empty($name) || empty($phone) || empty($address)) {
        $error = 'Please fill in all fields';
    } elseif (strlen($phone) < 7) {
        $error = 'Please enter a valid phone number';
    } else {
        try {
            // Start transaction
            $pdo->beginTransaction();

            // Insert order
            $stmt = $pdo->prepare("
                INSERT INTO orders (customer_name, phone, address, total_amount)
                VALUES (?, ?, ?, ?)
            ");
            $stmt->execute([$name, $phone, $address, $total]);
            $order_id = $pdo->lastInsertId();

            // Insert order items
            $stmt = $pdo->prepare("
                INSERT INTO order_items (order_id, food_name, quantity, price, subtotal)
                VALUES (?, ?, ?, ?, ?)
            ");
            foreach ($cart as $item) {
                $item_subtotal = $item['price'] * $item['quantity'];
                $stmt->execute([
                    $order_id,
                    $item['name'],
                    $item['quantity'],
                    $item['price'],
                    $item_subtotal
                ]);
            }

            // Commit transaction
            $pdo->commit();

            // Store order ID in session
            $_SESSION['last_order_id'] = $order_id;

            // Clear cart
            unset($_SESSION['cart']);

            // Redirect to success page
            header("Location: success.php");
            exit;

        } catch (Exception $e) {
            $pdo->rollBack();
            $error = 'Something went wrong. Please try again.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FoodGo - Checkout</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <!-- Header -->
    <header class="header">
        <div class="container">
            <div class="header-content">
                <h1 class="logo">🍕 FoodGo</h1>
                <a href="cart.php" class="cart-btn">← Back to Cart</a>
            </div>
        </div>
    </header>

    <!-- Checkout Section -->
    <section class="checkout-section">
        <div class="container">
            <h2 class="page-title">Checkout</h2>

            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <div class="checkout-grid">
                <!-- Delivery Form -->
                <div class="checkout-form">
                    <h3>Delivery Details</h3>
                    <form method="POST" action="order.php">
                        <div class="form-group">
                            <label for="name">Full Name *</label>
                            <input type="text" id="name" name="name"
                                   value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>"
                                   placeholder="John Doe" required>
                        </div>

                        <div class="form-group">
                            <label for="phone">Phone Number *</label>
                            <input type="tel" id="phone" name="phone"
                                   value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>"
                                   placeholder="+1 234 567 890" required>
                        </div>

                        <div class="form-group">
                            <label for="address">Delivery Address *</label>
                            <textarea id="address" name="address" rows="3"
                                      placeholder="123 Main Street, City, ZIP"
                                      required><?php echo htmlspecialchars($_POST['address'] ?? ''); ?></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary btn-full">
                            Place Order — $<?php echo number_format($total, 2); ?>
                        </button>
                    </form>
                </div>

                <!-- Order Summary -->
                <div class="checkout-summary">
                    <h3>Order Summary</h3>
                    <?php foreach ($cart as $item): ?>
                        <div class="summary-item">
                            <span>
                                <?php echo htmlspecialchars($item['name']); ?>
                                <small>x<?php echo $item['quantity']; ?></small>
                            </span>
                            <span>$<?php echo number_format($item['price'] * $item['quantity'], 2); ?></span>
                        </div>
                    <?php endforeach; ?>

                    <hr>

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
                </div>
            </div>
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
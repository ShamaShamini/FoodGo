<?php
require_once 'config.php';

// Get order ID
 $order_id = isset($_SESSION['last_order_id']) ? $_SESSION['last_order_id'] : 0;
unset($_SESSION['last_order_id']);

// If no order ID, redirect to home
if (!$order_id) {
    header("Location: index.php");
    exit;
}

// Get order details
 $stmt = $pdo->prepare("
    SELECT o.*, oi.food_name, oi.quantity, oi.price, oi.subtotal
    FROM orders o
    JOIN order_items oi ON o.id = oi.order_id
    WHERE o.id = ?
    ORDER BY oi.id
");
 $stmt->execute([$order_id]);
 $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Separate order info and items
 $order = [
    'id'            => $rows[0]['id'],
    'customer_name' => $rows[0]['customer_name'],
    'phone'         => $rows[0]['phone'],
    'address'       => $rows[0]['address'],
    'total_amount'  => $rows[0]['total_amount'],
    'status'        => $rows[0]['status'],
    'created_at'    => $rows[0]['created_at']
];
 $items = $rows;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FoodGo - Order Confirmed</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <!-- Header -->
    <header class="header">
        <div class="container">
            <div class="header-content">
                <h1 class="logo">🍕 FoodGo</h1>
                <a href="index.php" class="cart-btn">Order More</a>
            </div>
        </div>
    </header>

    <!-- Success Section -->
    <section class="success-section">
        <div class="container">
            <div class="success-icon">✅</div>
            <h2>Order Placed Successfully!</h2>
            <p class="order-id">Order #<?php echo str_pad($order['id'], 5, '0', STR_PAD_LEFT); ?></p>

            <div class="success-details">
                <div class="detail-group">
                    <h4>Customer</h4>
                    <p><?php echo htmlspecialchars($order['customer_name']); ?></p>
                    <p><?php echo htmlspecialchars($order['phone']); ?></p>
                </div>
                <div class="detail-group">
                    <h4>Deliver To</h4>
                    <p><?php echo htmlspecialchars($order['address']); ?></p>
                </div>
                <div class="detail-group">
                    <h4>Status</h4>
                    <p class="status-badge"><?php echo htmlspecialchars($order['status']); ?></p>
                </div>
            </div>

            <div class="success-items">
                <h3>Items Ordered</h3>
                <?php foreach ($items as $item): ?>
                    <div class="success-item">
                        <span><?php echo htmlspecialchars($item['food_name']); ?> x<?php echo $item['quantity']; ?></span>
                        <span>$<?php echo number_format($item['subtotal'], 2); ?></span>
                    </div>
                <?php endforeach; ?>
                <div class="success-total">
                    <span>Total Paid</span>
                    <span>$<?php echo number_format($order['total_amount'], 2); ?></span>
                </div>
            </div>

            <a href="index.php" class="btn btn-primary">Continue Ordering</a>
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
<?php
require_once 'config.php';

// Handle add to cart
if (isset($_GET['add'])) {
    $food_id = (int)$_GET['add'];

    // Get food details from database
    $stmt = $pdo->prepare("SELECT * FROM menu WHERE id = ?");
    $stmt->execute([$food_id]);
    $food = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($food) {
        // Initialize cart if not exists
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }

        // Check if item already in cart
        $found = false;
        foreach ($_SESSION['cart'] as &$item) {
            if ($item['id'] == $food_id) {
                $item['quantity'] += 1;
                $found = true;
                break;
            }
        }
        unset($item);

        // If not found, add new item
        if (!$found) {
            $_SESSION['cart'][] = [
                'id'        => $food['id'],
                'name'      => $food['name'],
                'price'     => $food['price'],
                'quantity'  => 1
            ];
        }

        // Set success message
        $_SESSION['message'] = $food['name'] . " added to cart!";
        header("Location: index.php");
        exit;
    }
}

// Get all menu items grouped by category
 $stmt = $pdo->query("SELECT * FROM menu ORDER BY category, name");
 $all_foods = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Group foods by category
 $menu = [];
foreach ($all_foods as $food) {
    $menu[$food['category']][] = $food;
}

// Count cart items
 $cart_count = 0;
if (isset($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $cart_count += $item['quantity'];
    }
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
    <title>FoodGo - Order Food Online</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <!-- Header -->
    <header class="header">
        <div class="container">
            <div class="header-content">
                <h1 class="logo">🍕 FoodGo</h1>
                <a href="cart.php" class="cart-btn">
                    🛒 Cart
                    <?php if ($cart_count > 0): ?>
                        <span class="cart-badge"><?php echo $cart_count; ?></span>
                    <?php endif; ?>
                </a>
            </div>
        </div>
    </header>

    <!-- Success Message -->
    <?php if ($message): ?>
        <div class="alert alert-success">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>

    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <h2>Delicious Food,<br>Delivered Fast</h2>
            <p>Browse our menu and order your favorite meals</p>
        </div>
    </section>

    <!-- Menu Section -->
    <section class="menu-section">
        <div class="container">
            <?php foreach ($menu as $category => $foods): ?>
                <h2 class="category-title"><?php echo htmlspecialchars($category); ?></h2>
                <div class="food-grid">
                    <?php foreach ($foods as $food): ?>
                        <div class="food-card">
                            <div class="food-emoji">
                                <?php
                                    // Simple emoji based on category
                                    $emojis = [
                                        'Pizza' => '🍕', 'Burger' => '🍔',
                                        'Salad' => '🥗', 'Sides' => '🍟',
                                        'Drinks' => '🥤', 'Dessert' => '🍰'
                                    ];
                                    echo $emojis[$food['category']] ?? '🍽️';
                                ?>
                            </div>
                            <div class="food-info">
                                <h3><?php echo htmlspecialchars($food['name']); ?></h3>
                                <p><?php echo htmlspecialchars($food['description']); ?></p>
                                <div class="food-bottom">
                                    <span class="price">$<?php echo number_format($food['price'], 2); ?></span>
                                    <a href="index.php?add=<?php echo $food['id']; ?>" class="add-btn">+ Add</a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <p>&copy; 2024 FoodGo. All rights reserved.</p>
        </div>
    </footer>

</body>
</html>
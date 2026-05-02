<?php
require_once 'includes/db.php';
require_once 'includes/auth.php';
require_once 'includes/functions.php';

$stmt = $pdo->query("SELECT * FROM products ORDER BY created_at DESC LIMIT 8");
$featuredProducts = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>YIP Ecommerce - Home</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <div class="header-inner">
            <a href="index.php" class="logo">🛍️ YIP Commerce</a>
            <div class="nav-links">
                <a href="products.php">Shop</a>
                <a href="cart.php" class="cart-icon">
                    🛒
                    <span class="cart-count"><?php echo getCartCount($pdo); ?></span>
                </a>
                <?php if(isLoggedIn()): ?>
                    <span>Hi, <?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
                    <?php if(isAdmin()): ?>
                        <a href="admin/orders.php">Admin</a>
                    <?php endif; ?>
                    <a href="logout.php">Logout</a>
                <?php else: ?>
                    <a href="login.php">Login</a>
                    <a href="register.php">Register</a>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <div class="container">
        <div style="text-align: center; padding: 60px 0;">
            <h1 style="font-size: 48px; margin-bottom: 20px;">Welcome to YIP Commerce</h1>
            <p style="font-size: 18px; color: #666; margin-bottom: 30px;">Shop the best products at amazing prices</p>
            <a href="products.php" class="btn btn-primary">Shop Now →</a>
        </div>

        <h2 style="margin-bottom: 20px;">Featured Products</h2>
        <div class="product-grid">
            <?php foreach($featuredProducts as $product): ?>
            <div class="product-card">
                <div class="product-image">📦</div>
                <div class="product-info">
                    <h3 class="product-title"><?php echo htmlspecialchars($product['name']); ?></h3>
                    <p style="color: #666; font-size: 14px; margin: 8px 0;"><?php echo substr($product['description'], 0, 60); ?>...</p>
                    <div class="product-price">$<?php echo number_format($product['price'], 2); ?></div>
                    <a href="product-detail.php?id=<?php echo $product['id']; ?>" class="btn btn-primary" style="width: 100%; text-align: center;">View Details</a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</body>
</html>
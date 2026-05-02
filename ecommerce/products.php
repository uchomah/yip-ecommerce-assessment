<?php
require_once 'includes/db.php';
require_once 'includes/auth.php';
require_once 'includes/functions.php';

$search = $_GET['search'] ?? '';
$query = "SELECT * FROM products WHERE 1=1";
$params = [];

if ($search) {
    $query .= " AND (name LIKE ? OR description LIKE ?)";
    $params = ["%$search%", "%$search%"];
}

$query .= " ORDER BY created_at DESC";
$stmt = $pdo->prepare($query);
$stmt->execute($params);
$products = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Products - YIP Commerce</title>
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
        <div style="display: flex; justify-content: space-between; align-items: center; margin: 30px 0;">
            <h1>All Products</h1>
            <form method="GET" style="display: flex; gap: 10px;">
                <input type="text" name="search" placeholder="Search products..." value="<?php echo htmlspecialchars($search); ?>" style="padding: 8px 16px; border: 1px solid #ddd; border-radius: 8px;">
                <button type="submit" class="btn btn-primary">Search</button>
            </form>
        </div>

        <?php if(empty($products)): ?>
            <p>No products found.</p>
        <?php else: ?>
            <div class="product-grid">
                <?php foreach($products as $product): ?>
                <div class="product-card">
                    <div class="product-image">📦</div>
                    <div class="product-info">
                        <h3 class="product-title"><?php echo htmlspecialchars($product['name']); ?></h3>
                        <p style="color: #666; font-size: 14px;"><?php echo htmlspecialchars(substr($product['description'], 0, 60)); ?></p>
                        <div class="product-price">$<?php echo number_format($product['price'], 2); ?></div>
                        <form action="cart.php" method="POST" style="margin-top: 10px;">
                            <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                            <input type="hidden" name="quantity" value="1">
                            <button type="submit" name="add_to_cart" class="btn btn-primary" style="width: 100%;">Add to Cart</button>
                        </form>
                        <a href="product-detail.php?id=<?php echo $product['id']; ?>" style="text-align: center; display: block; margin-top: 8px; color: #4f46e5;">View Details</a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
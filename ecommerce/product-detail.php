<?php
require_once 'includes/db.php';
require_once 'includes/auth.php';
require_once 'includes/functions.php';

$id = $_GET['id'] ?? 0;
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

if (!$product) {
    header('Location: products.php');
    exit();
}

// Handle add to cart
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {
    $quantity = (int)$_POST['quantity'];
    
    if (isLoggedIn()) {
        $check = $pdo->prepare("SELECT id, quantity FROM cart WHERE user_id = ? AND product_id = ?");
        $check->execute([$_SESSION['user_id'], $id]);
        $existing = $check->fetch();
        
        if ($existing) {
            $newQty = $existing['quantity'] + $quantity;
            $update = $pdo->prepare("UPDATE cart SET quantity = ? WHERE id = ?");
            $update->execute([$newQty, $existing['id']]);
        } else {
            $insert = $pdo->prepare("INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, ?)");
            $insert->execute([$_SESSION['user_id'], $id, $quantity]);
        }
    } else {
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }
        if (isset($_SESSION['cart'][$id])) {
            $_SESSION['cart'][$id]['quantity'] += $quantity;
        } else {
            $_SESSION['cart'][$id] = ['product_id' => $id, 'quantity' => $quantity];
        }
    }
    
    header("Location: cart.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($product['name']); ?> - YIP Commerce</title>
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
        <div style="display: flex; gap: 40px; margin: 40px 0; flex-wrap: wrap;">
            <div style="flex: 1; min-width: 250px;">
                <div style="background: #e5e7eb; height: 300px; display: flex; align-items: center; justify-content: center; border-radius: 12px; font-size: 80px;">
                    📦
                </div>
            </div>
            <div style="flex: 1;">
                <h1 style="font-size: 32px; margin-bottom: 16px;"><?php echo htmlspecialchars($product['name']); ?></h1>
                <p style="color: #666; line-height: 1.6; margin-bottom: 20px;"><?php echo htmlspecialchars($product['description']); ?></p>
                <div style="font-size: 28px; font-weight: bold; color: #4f46e5; margin-bottom: 20px;">
                    $<?php echo number_format($product['price'], 2); ?>
                </div>
                <p style="margin-bottom: 20px;">Stock: <?php echo $product['stock']; ?> units</p>
                
                <form method="POST" style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
                    <input type="number" name="quantity" value="1" min="1" max="<?php echo $product['stock']; ?>" style="width: 80px; padding: 10px; border: 1px solid #ddd; border-radius: 8px;">
                    <button type="submit" name="add_to_cart" class="btn btn-primary" style="padding: 10px 30px;">Add to Cart</button>
                </form>
                
                <a href="products.php" style="display: inline-block; margin-top: 20px; color: #4f46e5;">← Back to Products</a>
            </div>
        </div>
    </div>
</body>
</html>
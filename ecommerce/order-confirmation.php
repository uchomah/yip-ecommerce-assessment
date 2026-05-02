<?php
require_once 'includes/db.php';
require_once 'includes/auth.php';
require_once 'includes/functions.php';

requireLogin();

$id = $_GET['id'] ?? 0;
$stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ? AND user_id = ?");
$stmt->execute([$id, $_SESSION['user_id']]);
$order = $stmt->fetch();

if (!$order) {
    header('Location: index.php');
    exit();
}

$stmt = $pdo->prepare("SELECT * FROM order_items WHERE order_id = ?");
$stmt->execute([$id]);
$items = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmation - YIP Commerce</title>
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
                    <span class="cart-count">0</span>
                </a>
                <span>Hi, <?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
                <a href="logout.php">Logout</a>
            </div>
        </div>
    </header>

    <div class="container">
        <div style="background: white; padding: 40px; border-radius: 12px; text-align: center; margin: 40px 0;">
            <div style="font-size: 60px;">✅</div>
            <h1 style="margin: 20px 0;">Thank You for Your Order!</h1>
            <p style="font-size: 18px; color: #666;">Order #: <?php echo $order['order_number']; ?></p>
            <p>We've received your order and will process it soon.</p>
            
            <div style="margin-top: 30px; text-align: left;">
                <h3>Order Details</h3>
                <table style="margin-top: 15px;">
                    <thead>
                        <tr><th>Product</th><th>Quantity</th><th>Price</th><th>Subtotal</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach($items as $item): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($item['product_name']); ?></td>
                            <td><?php echo $item['quantity']; ?></td>
                            <td>$<?php echo number_format($item['product_price'], 2); ?></td>
                            <td>$<?php echo number_format($item['subtotal'], 2); ?></td>
                        </tr>
                        <?php endforeach; ?>
                        <tr style="font-weight: bold;">
                            <td colspan="3" style="text-align: right;">Total:</td>
                            <td>$<?php echo number_format($order['total'], 2); ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>
            
            <a href="products.php" class="btn btn-primary" style="margin-top: 30px;">Continue Shopping</a>
        </div>
    </div>
</body>
</html>
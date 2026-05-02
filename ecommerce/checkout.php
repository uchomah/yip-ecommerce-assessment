<?php
require_once 'includes/db.php';
require_once 'includes/auth.php';
require_once 'includes/functions.php';

requireLogin();

$cartItems = getCartItems($pdo);
$cartTotal = getCartTotal($pdo);

if (empty($cartItems)) {
    header('Location: cart.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);
    
    $errors = [];
    if (empty($name)) $errors[] = "Name is required";
    if (empty($phone)) $errors[] = "Phone is required";
    if (empty($address)) $errors[] = "Address is required";
    
    if (empty($errors)) {
        $orderNumber = 'ORD-' . strtoupper(uniqid());
        
        try {
            $pdo->beginTransaction();
            
            // Insert order
            $stmt = $pdo->prepare("
                INSERT INTO orders (order_number, user_id, name, email, phone, address, total, status)
                VALUES (?, ?, ?, ?, ?, ?, ?, 'pending')
            ");
            $stmt->execute([
                $orderNumber,
                $_SESSION['user_id'],
                $name,
                $_SESSION['user_email'],
                $phone,
                $address,
                $cartTotal
            ]);
            
            $orderId = $pdo->lastInsertId();
            
            // Insert order items
            foreach ($cartItems as $item) {
                $subtotal = $item['price'] * $item['quantity'];
                $stmt = $pdo->prepare("
                    INSERT INTO order_items (order_id, product_name, product_price, quantity, subtotal)
                    VALUES (?, ?, ?, ?, ?)
                ");
                $stmt->execute([$orderId, $item['name'], $item['price'], $item['quantity'], $subtotal]);
                
                // Reduce stock
                $updateStock = $pdo->prepare("UPDATE products SET stock = stock - ? WHERE id = ?");
                $updateStock->execute([$item['quantity'], $item['product_id']]);
            }
            
            // Clear cart
            if (isLoggedIn()) {
                $delete = $pdo->prepare("DELETE FROM cart WHERE user_id = ?");
                $delete->execute([$_SESSION['user_id']]);
            } else {
                unset($_SESSION['cart']);
            }
            
            $pdo->commit();
            
            header("Location: order-confirmation.php?id=$orderId");
            exit();
            
        } catch (Exception $e) {
            $pdo->rollBack();
            $errors[] = "Something went wrong. Please try again.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - YIP Commerce</title>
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
                <span>Hi, <?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
                <a href="logout.php">Logout</a>
            </div>
        </div>
    </header>

    <div class="container">
        <div style="display: flex; gap: 40px; margin: 40px 0; flex-wrap: wrap;">
            <!-- Checkout Form -->
            <div style="flex: 1;">
                <div style="background: white; padding: 30px; border-radius: 12px;">
                    <h2>Shipping Information</h2>
                    
                    <?php if (!empty($errors)): ?>
                        <div class="alert alert-error">
                            <?php foreach($errors as $error): ?>
                                <p><?php echo $error; ?></p>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                    
                    <form method="POST">
                        <div class="form-group">
                            <label>Full Name</label>
                            <input type="text" name="name" value="<?php echo htmlspecialchars($_SESSION['user_name']); ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Email</label>
                            <input type="email" value="<?php echo htmlspecialchars($_SESSION['user_email']); ?>" disabled>
                        </div>
                        <div class="form-group">
                            <label>Phone Number</label>
                            <input type="tel" name="phone" required>
                        </div>
                        <div class="form-group">
                            <label>Shipping Address</label>
                            <textarea name="address" rows="3" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary" style="width: 100%; padding: 12px;">Place Order</button>
                    </form>
                </div>
            </div>
            
            <!-- Order Summary -->
            <div style="flex: 0.5; min-width: 280px;">
                <div style="background: white; padding: 30px; border-radius: 12px; position: sticky; top: 100px;">
                    <h3>Order Summary</h3>
                    <table style="margin-top: 15px;">
                        <?php foreach($cartItems as $item): ?>
                        <tr>
                            <td><?php echo $item['name']; ?> × <?php echo $item['quantity']; ?></td>
                            <td>$<?php echo number_format($item['price'] * $item['quantity'], 2); ?></td>
                        </tr>
                        <?php endforeach; ?>
                        <tr style="font-weight: bold; border-top: 2px solid #eee;">
                            <td>Total</td>
                            <td>$<?php echo number_format($cartTotal, 2); ?></td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
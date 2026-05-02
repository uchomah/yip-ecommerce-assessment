<?php
require_once 'includes/db.php';
require_once 'includes/auth.php';
require_once 'includes/functions.php';

// Handle add to cart
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {
    $product_id = (int)$_POST['product_id'];
    $quantity = (int)$_POST['quantity'];
    
    if (isLoggedIn()) {
        $check = $pdo->prepare("SELECT id, quantity FROM cart WHERE user_id = ? AND product_id = ?");
        $check->execute([$_SESSION['user_id'], $product_id]);
        $existing = $check->fetch();
        
        if ($existing) {
            $update = $pdo->prepare("UPDATE cart SET quantity = quantity + ? WHERE id = ?");
            $update->execute([$quantity, $existing['id']]);
        } else {
            $insert = $pdo->prepare("INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, ?)");
            $insert->execute([$_SESSION['user_id'], $product_id, $quantity]);
        }
    } else {
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }
        if (isset($_SESSION['cart'][$product_id])) {
            $_SESSION['cart'][$product_id]['quantity'] += $quantity;
        } else {
            $_SESSION['cart'][$product_id] = ['product_id' => $product_id, 'quantity' => $quantity];
        }
    }
    
    header('Location: cart.php');
    exit();
}

// Handle update cart
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_cart'])) {
    foreach ($_POST['quantity'] as $cart_id => $qty) {
        $qty = max(1, (int)$qty);
        
        if (isLoggedIn()) {
            $update = $pdo->prepare("UPDATE cart SET quantity = ? WHERE id = ? AND user_id = ?");
            $update->execute([$qty, $cart_id, $_SESSION['user_id']]);
        } else {
            foreach ($_SESSION['cart'] as $pid => &$item) {
                if ($item['product_id'] == $cart_id) {
                    $item['quantity'] = $qty;
                }
            }
        }
    }
    header('Location: cart.php');
    exit();
}

// Handle remove item
if (isset($_GET['remove'])) {
    if (isLoggedIn()) {
        $delete = $pdo->prepare("DELETE FROM cart WHERE id = ? AND user_id = ?");
        $delete->execute([$_GET['remove'], $_SESSION['user_id']]);
    } else {
        unset($_SESSION['cart'][$_GET['remove']]);
    }
    header('Location: cart.php');
    exit();
}

$cartItems = getCartItems($pdo);
$cartTotal = getCartTotal($pdo);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart - YIP Commerce</title>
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
        <h1 style="margin: 30px 0;">Shopping Cart</h1>
        
        <?php if(empty($cartItems)): ?>
            <div style="text-align: center; padding: 60px; background: white; border-radius: 12px;">
                <p style="font-size: 18px; color: #666;">Your cart is empty</p>
                <a href="products.php" class="btn btn-primary" style="margin-top: 20px;">Continue Shopping</a>
            </div>
        <?php else: ?>
            <form method="POST">
                <table>
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th>Subtotal</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($cartItems as $item): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($item['name']); ?></td>
                            <td>$<?php echo number_format($item['price'], 2); ?></td>
                            <td>
                                <input type="number" name="quantity[<?php echo $item['id']; ?>]" value="<?php echo $item['quantity']; ?>" min="1" style="width: 60px; padding: 5px;">
                            </td>
                            <td>$<?php echo number_format($item['price'] * $item['quantity'], 2); ?></td>
                            <td><a href="cart.php?remove=<?php echo $item['id']; ?>" class="btn btn-danger" style="padding: 5px 10px;">Remove</a></td>
                        </tr>
                        <?php endforeach; ?>
                        <tr style="font-weight: bold;">
                            <td colspan="3" style="text-align: right;">Total:</td>
                            <td>$<?php echo number_format($cartTotal, 2); ?></td>
                            <td></td>
                        </tr>
                    </tbody>
                </table>
                
                <div style="display: flex; gap: 10px; justify-content: space-between; margin-top: 20px;">
                    <button type="submit" name="update_cart" class="btn btn-secondary">Update Cart</button>
                    <a href="checkout.php" class="btn btn-primary">Proceed to Checkout</a>
                </div>
            </form>
        <?php endif; ?>
    </div>
</body>
</html>
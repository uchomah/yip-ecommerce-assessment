<?php
require_once '../includes/db.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

requireAdmin();

$stmt = $pdo->query("SELECT * FROM orders ORDER BY created_at DESC");
$orders = $stmt->fetchAll();

// Update order status
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $order_id = (int)$_POST['order_id'];
    $status = $_POST['status'];
    
    $update = $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?");
    $update->execute([$status, $order_id]);
    
    header('Location: orders.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Orders | YIP Commerce</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <header>
        <div class="header-inner">
            <a href="../index.php" class="logo">🛍️ YIP Commerce (Admin)</a>
            <div class="nav-links">
                <a href="../products.php">Shop</a>
                <a href="../cart.php">Cart</a>
                <span>Admin: <?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
                <a href="../logout.php">Logout</a>
            </div>
        </div>
    </header>

    <div class="container">
        <h1 style="margin: 30px 0;">Manage Orders</h1>
        
        <div style="background: white; border-radius: 12px; overflow: hidden;">
            <table>
                <thead>
                    <tr>
                        <th>Order #</th>
                        <th>Customer</th>
                        <th>Phone</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($orders as $order): 
                        $stmt = $pdo->prepare("SELECT * FROM order_items WHERE order_id = ?");
                        $stmt->execute([$order['id']]);
                        $items = $stmt->fetchAll();
                    ?>
                    <tr>
                        <td><strong><?php echo $order['order_number']; ?></strong>?</td>
                        <td><?php echo htmlspecialchars($order['name']); ?><br><small><?php echo $order['email']; ?></small>?</td>
                        <td><?php echo $order['phone']; ?>?</td>
                        <td>$<?php echo number_format($order['total'], 2); ?>?</td>
                        <td>
                            <form method="POST" style="display: inline-flex; gap: 5px;">
                                <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                <select name="status">
                                    <option value="pending" <?php echo $order['status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                    <option value="processing" <?php echo $order['status'] == 'processing' ? 'selected' : ''; ?>>Processing</option>
                                    <option value="shipped" <?php echo $order['status'] == 'shipped' ? 'selected' : ''; ?>>Shipped</option>
                                    <option value="delivered" <?php echo $order['status'] == 'delivered' ? 'selected' : ''; ?>>Delivered</option>
                                    <option value="cancelled" <?php echo $order['status'] == 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                                </select>
                                <button type="submit" name="update_status" class="btn btn-secondary" style="padding: 5px 10px;">Update</button>
                            </form>
                        ?</td>
                        <td><?php echo date('M d, Y', strtotime($order['created_at'])); ?>?</td>
                        <td>
                            <details>
                                <summary style="cursor: pointer;">View Items</summary>
                                <div style="margin-top: 10px;">
                                    <?php foreach($items as $item): ?>
                                    <p><?php echo $item['product_name']; ?> × <?php echo $item['quantity']; ?> - $<?php echo number_format($item['subtotal'], 2); ?></p>
                                    <?php endforeach; ?>
                                    <p><strong>Address:</strong> <?php echo htmlspecialchars($order['address']); ?></p>
                                </div>
                            </details>
                        ?</td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
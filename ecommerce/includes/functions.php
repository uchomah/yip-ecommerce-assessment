<?php
function getCartCount($pdo) {
    $cartCount = 0;
    
    if (isLoggedIn()) {
        $stmt = $pdo->prepare("SELECT SUM(quantity) as total FROM cart WHERE user_id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        $cartCount = $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;
    } elseif (isset($_SESSION['cart'])) {
        foreach ($_SESSION['cart'] as $item) {
            $cartCount += $item['quantity'];
        }
    }
    
    return $cartCount;
}

function getCartItems($pdo) {
    $items = [];
    
    if (isLoggedIn()) {
        $stmt = $pdo->prepare("
            SELECT c.*, p.name, p.price, p.image 
            FROM cart c 
            JOIN products p ON c.product_id = p.id 
            WHERE c.user_id = ?
        ");
        $stmt->execute([$_SESSION['user_id']]);
        $items = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } elseif (isset($_SESSION['cart'])) {
        foreach ($_SESSION['cart'] as $product_id => $item) {
            $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
            $stmt->execute([$product_id]);
            $product = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($product) {
                $item['name'] = $product['name'];
                $item['price'] = $product['price'];
                $item['image'] = $product['image'];
                $item['product_id'] = $product_id;
                $items[] = $item;
            }
        }
    }
    
    return $items;
}

function getCartTotal($pdo) {
    $total = 0;
    $items = getCartItems($pdo);
    
    foreach ($items as $item) {
        $total += $item['price'] * $item['quantity'];
    }
    
    return $total;
}
?>
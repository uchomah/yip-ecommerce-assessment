<?php
require_once 'includes/db.php';

$email = 'admin@yipecommerce.com';
$stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
$stmt->execute([$email]);
$user = $stmt->fetch();

echo "<h2>Admin Check Result:</h2>";
if ($user) {
    echo "✅ Admin user FOUND in database<br>";
    echo "Name: " . $user['name'] . "<br>";
    echo "Email: " . $user['email'] . "<br>";
    echo "is_admin value: " . $user['is_admin'] . "<br>";
    echo "Password hash: " . $user['password'] . "<br>";
    
    // Test password
    if (password_verify('admin123', $user['password'])) {
        echo "✅ Password 'admin123' is CORRECT!<br>";
    } else {
        echo "❌ Password 'admin123' is WRONG<br>";
    }
} else {
    echo "❌ Admin user NOT found in database<br>";
    echo "Please run the INSERT query in phpMyAdmin";
}
<?php
require_once 'includes/db.php';

// First, check if admin exists
$email = 'admin@yipecommerce.com';
$newPassword = 'admin123';
$hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);

// Check if admin exists
$stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
$stmt->execute([$email]);
$admin = $stmt->fetch();

if ($admin) {
    // Update existing admin with correct password
    $update = $pdo->prepare("UPDATE users SET password = ?, is_admin = 1 WHERE email = ?");
    $update->execute([$hashedPassword, $email]);
    echo "✅ Admin password UPDATED successfully!<br>";
} else {
    // Create new admin
    $insert = $pdo->prepare("INSERT INTO users (name, email, password, is_admin) VALUES (?, ?, ?, 1)");
    $insert->execute(['Admin User', $email, $hashedPassword]);
    echo "✅ Admin user CREATED successfully!<br>";
}

echo "<br>";
echo "<strong>Login Credentials:</strong><br>";
echo "Email: admin@yipecommerce.com<br>";
echo "Password: admin123<br>";
echo "<br>";
echo "<a href='login.php'>Go to Login Page</a>";
?>
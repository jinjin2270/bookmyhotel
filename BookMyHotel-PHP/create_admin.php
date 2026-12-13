<?php
require_once __DIR__ . '/config/database.php';

$name = 'Admin User';
$email = 'admin@bookmyhotel.com';
$password = password_hash('admin123', PASSWORD_DEFAULT);

try {
    // Delete existing
    $stmt = $pdo->prepare("DELETE FROM users WHERE email = ?");
    $stmt->execute([$email]);
    
    // Insert new admin
    $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, 'admin')");
    $stmt->execute([$name, $email, $password]);
    
    echo "Admin created successfully!<br>";
    echo "Email: admin@bookmyhotel.com<br>";
    echo "Password: admin123";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>
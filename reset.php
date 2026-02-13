<?php
require_once 'config.php';

// Delete all products and re-insert defaults
$conn->query("DELETE FROM order_items");
$conn->query("DELETE FROM orders");
$conn->query("DELETE FROM products");

// Reset auto increment
$conn->query("ALTER TABLE products AUTO_INCREMENT = 1");
$conn->query("ALTER TABLE orders AUTO_INCREMENT = 1");

// Insert default products
$defaults = [
    "('Wireless Headphones', 79.99, 'electronics', 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=300&h=300&fit=crop', 4.5, 50, 'Premium wireless headphones with noise cancellation and 30-hour battery life.')",
    "('Smart Watch Pro', 199.99, 'electronics', 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=300&h=300&fit=crop', 4.8, 30, 'Advanced smartwatch with health monitoring, GPS, and 7-day battery.')",
    "('Bluetooth Mouse', 49.99, 'electronics', 'https://images.unsplash.com/photo-1527864550417-7fd91fc51a46?w=300&h=300&fit=crop', 4.3, 100, 'Smooth Bluetooth mouse with ergonomic grip and long battery.')",
    "('Mechanical Keyboard', 129.99, 'electronics', 'https://images.unsplash.com/photo-1511467687858-23d96c32e4ae?w=300&h=300&fit=crop', 4.7, 45, 'RGB mechanical keyboard with tactile switches and programmable keys.')",
    "('Cotton T-Shirt', 24.99, 'clothing', 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=300&h=300&fit=crop', 4.2, 200, 'Comfortable 100% organic cotton t-shirt.')",
    "('Denim Jacket', 89.99, 'clothing', 'https://images.unsplash.com/photo-1551028719-00167b16eac5?w=300&h=300&fit=crop', 4.6, 60, 'Classic denim jacket with modern fit and vintage wash.')",
    "('Running Shoes', 119.99, 'sports', 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=300&h=300&fit=crop', 4.9, 80, 'Lightweight running shoes with responsive cushioning.')",
    "('Yoga Mat', 34.99, 'sports', 'https://images.unsplash.com/photo-1601925260368-ae2f83cf8b7f?w=300&h=300&fit=crop', 4.4, 150, 'Non-slip yoga mat with carrying strap.')",
    "('Plant Pot Set', 29.99, 'home', 'https://images.unsplash.com/photo-1485955900006-10f4d324d411?w=300&h=300&fit=crop', 4.5, 90, 'Set of 3 ceramic plant pots with drainage holes.')",
    "('LED Desk Lamp', 44.99, 'home', 'https://images.unsplash.com/photo-1507473885765-e6ed057f782c?w=300&h=300&fit=crop', 4.6, 70, 'Adjustable LED desk lamp with touch controls.')"
];

$sql = "INSERT INTO products (name, price, category, image, rating, stock, description) VALUES " . implode(",", $defaults);
$conn->query($sql);

echo json_encode(["success" => true, "message" => "Reset to defaults done!"]);

$conn->close();
?>
<?php
require_once 'config.php';

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        // Get all orders with items
        $result = $conn->query("SELECT * FROM orders ORDER BY id DESC");
        $orders = [];

        while ($order = $result->fetch_assoc()) {
            $order['id'] = (int)$order['id'];
            $order['total'] = (float)$order['total'];

            // Get items for this order
            $oid = $order['id'];
            $itemsResult = $conn->query("SELECT * FROM order_items WHERE order_id = $oid");
            $items = [];
            while ($item = $itemsResult->fetch_assoc()) {
                $item['id'] = (int)$item['id'];
                $item['product_id'] = (int)$item['product_id'];
                $item['price'] = (float)$item['price'];
                $item['quantity'] = (int)$item['quantity'];
                $items[] = $item;
            }
            $order['items'] = $items;
            $orders[] = $order;
        }

        echo json_encode($orders);
        break;

    case 'POST':
        // Place new order
        $data = json_decode(file_get_contents("php://input"), true);

        $name = $conn->real_escape_string($data['customer']['name']);
        $email = $conn->real_escape_string($data['customer']['email']);
        $address = $conn->real_escape_string($data['customer']['address']);
        $total = (float)$data['total'];
        $items = $data['items'];

        // Check stock first
        foreach ($items as $item) {
            $pid = (int)$item['productId'];
            $qty = (int)$item['quantity'];
            $result = $conn->query("SELECT stock, name FROM products WHERE id=$pid");
            $product = $result->fetch_assoc();

            if (!$product || (int)$product['stock'] < $qty) {
                echo json_encode(["success" => false, "message" => "Insufficient stock for: " . ($product['name'] ?? 'Unknown')]);
                exit();
            }
        }

        // Insert order
        $sql = "INSERT INTO orders (customer_name, customer_email, customer_address, total) 
                VALUES ('$name', '$email', '$address', $total)";

        if ($conn->query($sql)) {
            $orderId = $conn->insert_id;

            // Insert order items & reduce stock
            foreach ($items as $item) {
                $pid = (int)$item['productId'];
                $pname = $conn->real_escape_string($item['name']);
                $price = (float)$item['price'];
                $qty = (int)$item['quantity'];
                $img = $conn->real_escape_string($item['image']);

                $conn->query("INSERT INTO order_items (order_id, product_id, product_name, price, quantity, image) 
                              VALUES ($orderId, $pid, '$pname', $price, $qty, '$img')");

                // Reduce stock
                $conn->query("UPDATE products SET stock = stock - $qty WHERE id = $pid");
            }

            echo json_encode(["success" => true, "orderId" => $orderId, "message" => "Order placed!"]);
        } else {
            echo json_encode(["success" => false, "message" => "Failed to place order"]);
        }
        break;
}

$conn->close();
?>
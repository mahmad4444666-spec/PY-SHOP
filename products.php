<?php
require_once 'config.php';

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        // Get all products or filter by category/search
        $category = $_GET['category'] ?? 'all';
        $search = $_GET['search'] ?? '';

        $sql = "SELECT * FROM products WHERE 1=1";

        if ($category !== 'all') {
            $cat = $conn->real_escape_string($category);
            $sql .= " AND category = '$cat'";
        }

        if (!empty($search)) {
            $s = $conn->real_escape_string($search);
            $sql .= " AND name LIKE '%$s%'";
        }

        $sql .= " ORDER BY id DESC";
        $result = $conn->query($sql);
        $products = [];

        while ($row = $result->fetch_assoc()) {
            $row['id'] = (int)$row['id'];
            $row['price'] = (float)$row['price'];
            $row['rating'] = (float)$row['rating'];
            $row['stock'] = (int)$row['stock'];
            $products[] = $row;
        }

        echo json_encode($products);
        break;

    case 'POST':
        // Add new product
        $data = json_decode(file_get_contents("php://input"), true);

        $name = $conn->real_escape_string($data['name']);
        $price = (float)$data['price'];
        $category = $conn->real_escape_string($data['category']);
        $image = $conn->real_escape_string($data['image']);
        $rating = (float)$data['rating'];
        $stock = (int)$data['stock'];
        $description = $conn->real_escape_string($data['description']);

        $sql = "INSERT INTO products (name, price, category, image, rating, stock, description) 
                VALUES ('$name', $price, '$category', '$image', $rating, $stock, '$description')";

        if ($conn->query($sql)) {
            echo json_encode(["success" => true, "id" => $conn->insert_id, "message" => "Product added"]);
        } else {
            echo json_encode(["success" => false, "message" => "Failed to add product"]);
        }
        break;

    case 'PUT':
        // Update product
        $data = json_decode(file_get_contents("php://input"), true);

        $id = (int)$data['id'];
        $name = $conn->real_escape_string($data['name']);
        $price = (float)$data['price'];
        $category = $conn->real_escape_string($data['category']);
        $image = $conn->real_escape_string($data['image']);
        $rating = (float)$data['rating'];
        $stock = (int)$data['stock'];
        $description = $conn->real_escape_string($data['description']);

        $sql = "UPDATE products SET 
                name='$name', price=$price, category='$category', 
                image='$image', rating=$rating, stock=$stock, 
                description='$description' 
                WHERE id=$id";

        if ($conn->query($sql)) {
            echo json_encode(["success" => true, "message" => "Product updated"]);
        } else {
            echo json_encode(["success" => false, "message" => "Failed to update"]);
        }
        break;

    case 'DELETE':
        // Delete product
        $id = (int)($_GET['id'] ?? 0);

        if ($id > 0) {
            $conn->query("DELETE FROM products WHERE id=$id");
            echo json_encode(["success" => true, "message" => "Product deleted"]);
        } else {
            echo json_encode(["success" => false, "message" => "Invalid ID"]);
        }
        break;
}

$conn->close();
?>
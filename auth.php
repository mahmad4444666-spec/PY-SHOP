<?php
require_once 'config.php';

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'POST') {
    $data = json_decode(file_get_contents("php://input"), true);
    $username = $conn->real_escape_string($data['username'] ?? '');
    $password = $data['password'] ?? '';

    if (empty($username) || empty($password)) {
        echo json_encode(["success" => false, "message" => "Username and password required"]);
        exit();
    }

    // Simple check — hardcoded admin/112233
    if ($username === 'admin' && $password === '112233') {
        echo json_encode(["success" => true, "message" => "Login successful", "username" => "admin"]);
    } else {
        echo json_encode(["success" => false, "message" => "Invalid credentials"]);
    }
}

$conn->close();
?>